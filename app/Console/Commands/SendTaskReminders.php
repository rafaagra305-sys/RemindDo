<?php

namespace App\Console\Commands;

use App\Mail\TaskReminderMail;
use App\Models\TaskReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTaskReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Kirim email pengingat untuk tugas yang jadwal remindernya sudah tiba';

    public function handle(): int
    {
        $reminders = TaskReminder::with(['task.user'])
            ->where('is_sent', false)
            ->where('remind_at', '<=', now())
            ->whereHas('task', function ($query) {
                $query->where('status', '!=', 'done');
            })
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('Tidak ada pengingat yang perlu dikirim saat ini.');
            return self::SUCCESS;
        }

        foreach ($reminders as $reminder) {
            $task = $reminder->task;
            $user = $task?->user;

            if (!$task || !$user || !$user->email) {
                continue;
            }

            try {
                Mail::to($user->email)->send(new TaskReminderMail(
                    userName: $user->name,
                    taskTitle: $task->title,
                    urgency: $task->urgency_level,
                    deadline: $task->deadline->format('d F Y, H:i') . ' WIB',
                    taskUrl: route('tasks.index'),
                    description: $task->description ?? 'Tidak ada deskripsi tambahan.'
                ));

                $reminder->update([
                    'is_sent' => true,
                ]);

                $this->info("Berhasil kirim reminder ke {$user->email} untuk tugas: {$task->title}");
            } catch (\Throwable $e) {
                Log::error("Gagal kirim reminder ID {$reminder->id}: " . $e->getMessage());
                $this->error("Gagal kirim ke {$user->email}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
