<?php

namespace App\Console\Commands;

use App\Mail\TaskReminderMail;
use App\Models\TaskReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTaskReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Kirim email pengingat untuk tugas yang sudah memasuki jadwal remind_at';

    public function handle(): int
    {
        $reminders = TaskReminder::with('task.user')
            ->where('is_sent', false)
            ->where('remind_at', '<=', now())
            ->whereHas('task', function ($query) {
                $query->where('status', '!=', 'done')
                    ->whereHas('user', function ($userQuery) {
                        $userQuery->where('email_notifications_enabled', true);
                    });
            })
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('Tidak ada pengingat yang perlu dikirim saat ini.');
            return self::SUCCESS;
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($reminders as $reminder) {
            $task = $reminder->task;
            $user = $task?->user;

            if (!$task || !$user || empty($user->email)) {
                Log::warning('Pengingat dilewati karena data tugas/email user tidak lengkap.', [
                    'reminder_id' => $reminder->id,
                    'task_id'     => $reminder->task_id,
                ]);
                continue;
            }

            try {
                $deadlineFormatted = Carbon::parse($task->deadline)->format('d M Y, H:i') . ' WIB';
                $taskUrl = route('tasks.index');

                // Coba kirim maksimal 3 kali dengan jeda 500ms jika SMTP gagal sementara
                retry(3, function () use ($user, $task, $deadlineFormatted, $taskUrl) {
                    Mail::to($user->email)->send(new TaskReminderMail(
                        $user->name,
                        $task->title,
                        $task->urgency_level ?? 'medium',
                        $deadlineFormatted,
                        $taskUrl,
                        $task->description
                    ));
                }, 500);

                $reminder->update(['is_sent' => true]);
                $sentCount++;

                Log::info('Email pengingat berhasil dikirim.', [
                    'reminder_id' => $reminder->id,
                    'task_id'     => $task->id,
                    'email'       => $user->email,
                ]);
            } catch (Throwable $e) {
                $failedCount++;

                Log::error('Gagal mengirim email pengingat setelah 3 kali percobaan.', [
                    'reminder_id' => $reminder->id,
                    'task_id'     => $task->id,
                    'email'       => $user->email,
                    'error'       => $e->getMessage(),
                ]);

                $this->error("Gagal kirim reminder #{$reminder->id}: {$e->getMessage()}");
            }
        }

        $this->info("Selesai. Terkirim: {$sentCount}, Gagal: {$failedCount}.");

        return self::SUCCESS;
    }
}
