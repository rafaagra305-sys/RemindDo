<?php

namespace App\Services;

use App\Enums\UrgencyLevel;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Statistik ringkasan tugas untuk dashboard (F6-01).
 *
 * Pemakaian: (new DashboardStats)->summary(Task::where('user_id', auth()->id()));
 * Butuh kolom: status, deadline, urgency_level.
 */
class DashboardStats
{
    /** Nilai kolom status untuk tugas selesai. Samakan dengan migration Orang 1. */
    public const DONE_STATUS = 'Done';

    /**
     * @return array{total:int, selesai:int, aktif:int, overdue:int, per_urgensi:array{high:int, medium:int, low:int}}
     */
    public function summary(Builder $tasks, ?DateTimeInterface $now = null): array
    {
        $now = ($now ?? now())->format('Y-m-d H:i:s');

        $row = (clone $tasks)->toBase()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as selesai', [self::DONE_STATUS])
            ->selectRaw(
                'SUM(CASE WHEN (status IS NULL OR status <> ?) AND deadline IS NOT NULL AND deadline < ? THEN 1 ELSE 0 END) as overdue',
                [self::DONE_STATUS, $now]
            )
            ->first();

        $perLevel = (clone $tasks)->toBase()
            ->select('urgency_level', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('urgency_level')
            ->pluck('jumlah', 'urgency_level');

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
}
