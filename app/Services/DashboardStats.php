<?php

namespace App\Services;

use App\Enums\UrgencyLevel;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Statistik ringkasan tugas untuk dashboard (F6-01).
 *
 * Pemakaian: (new DashboardStats)->summary(Task::where('user_id', auth()->id()));
 * Butuh kolom: status, deadline, urgency_level.
 */
class DashboardStats
{
    /** Nilai kolom status untuk tugas selesai. Sesuai enum status di migration tasks (todo, in_progress, done). */
    public const DONE_STATUS = 'done';

    /**
     * @return array{total:int, selesai:int, aktif:int, overdue:int, per_urgensi:array{high:int, medium:int, low:int}}
     */
    public function summary(Builder $tasks, ?DateTimeInterface $now = null): array
    {
        $nowAt = $now ?? now();
        $now = $nowAt->format('Y-m-d H:i:s');

        $row = (clone $tasks)->toBase()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as selesai', [self::DONE_STATUS])
            ->selectRaw(
                'SUM(CASE WHEN (status IS NULL OR status <> ?) AND deadline IS NOT NULL AND deadline < ? THEN 1 ELSE 0 END) as overdue',
                [self::DONE_STATUS, $now]
            )
            ->first();

        // Per urgensi efektif, sama dengan badge yang dilihat user.
        [$effective, $bindings] = UrgencyClassifier::effectiveLevelSql($nowAt);
        $perLevel = (clone $tasks)->toBase()
            ->selectRaw("({$effective}) as level, COUNT(*) as jumlah", $bindings)
            ->groupBy('level')
            ->pluck('jumlah', 'level');

        $total = (int) ($row->total ?? 0);
        $selesai = (int) ($row->selesai ?? 0);

        return [
            'total' => $total,
            'selesai' => $selesai,
            'aktif' => $total - $selesai,
            'overdue' => (int) ($row->overdue ?? 0),
            'per_urgensi' => collect(UrgencyLevel::cases())
                ->mapWithKeys(fn (UrgencyLevel $level) => [$level->value => (int) ($perLevel[$level->value] ?? 0)])
                ->all(),
        ];
    }

    /** Tugas belum selesai yang deadline-nya hari ini atau sudah lewat, terdekat dulu (F6-02). */
    public function urgentTasks(Builder $tasks, ?DateTimeInterface $now = null, int $limit = 5): Collection
    {
        $endOfToday = Carbon::instance($now ?? now())->endOfDay()->format('Y-m-d H:i:s');

        return (clone $tasks)
            ->where(fn ($q) => $q->whereNull('status')->orWhere('status', '<>', self::DONE_STATUS))
            ->whereNotNull('deadline')
            ->where('deadline', '<=', $endOfToday)
            ->orderBy('deadline')
            ->limit($limit)
            ->get();
    }

    /**
     * Jadwal pengingat email berikutnya per tugas (F6-04), dari tabel task_reminders milik Orang 3.
     * Hanya pengingat yang belum terkirim dan belum lewat.
     *
     * @return \Illuminate\Support\Collection<int, string> [task_id => remind_at]
     */
    public function nextReminders(iterable $taskIds, ?DateTimeInterface $now = null): \Illuminate\Support\Collection
    {
        $ids = collect($taskIds)->all();

        if ($ids === []) {
            return collect();
        }

        return DB::table('task_reminders')
            ->whereIn('task_id', $ids)
            ->where('is_sent', false)
            ->where('remind_at', '>=', ($now ?? now())->format('Y-m-d H:i:s'))
            ->groupBy('task_id')
            ->selectRaw('task_id, MIN(remind_at) as next_at')
            ->pluck('next_at', 'task_id');
    }
}
