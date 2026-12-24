<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskReminder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskReminderController extends Controller
{
    public function show(Task $task): JsonResponse
    {
        $reminder = TaskReminder::where('task_id', $task->id)->first();

        return response()->json([
            'data' => $reminder,
        ], 200);
    }

    public function storeOrUpdate(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'reminder_type' => 'required|in:1_hour_before,3_hours_before,1_day_before,custom',
            'remind_at'     => 'required_if:reminder_type,custom|nullable|date|after:now',
        ]);

        if (!$task->deadline && $validated['reminder_type'] !== 'custom') {
            return response()->json([
                'message' => 'Tugas ini belum memiliki deadline.',
            ], 422);
        }

        $remindAt = $this->calculateReminderTime(
            $validated['reminder_type'],
            $task->deadline,
            $validated['remind_at'] ?? null
        );

        if ($remindAt->isPast()) {
            return response()->json([
                'message' => 'Waktu pengingat yang dihitung sudah terlewat.',
            ], 422);
        }

        $reminder = TaskReminder::updateOrCreate(
            ['task_id' => $task->id],
            [
                'reminder_type' => $validated['reminder_type'],
                'remind_at'     => $remindAt,
                'is_sent'       => false,
            ]
        );

        return response()->json([
            'message' => 'Jadwal pengingat berhasil disimpan.',
            'data'    => $reminder,
        ], 200);
    }

    public function destroy(Task $task): JsonResponse
    {
        TaskReminder::where('task_id', $task->id)->delete();

        return response()->json([
            'message' => 'Pengingat berhasil dihapus.',
        ], 200);
    }

    private function calculateReminderTime(string $reminderType, $deadline, ?string $customTime): Carbon
    {
        if ($reminderType === 'custom') {
            return Carbon::parse($customTime);
        }

        $deadlineCarbon = Carbon::parse($deadline);

        return match ($reminderType) {
            '1_hour_before'  => $deadlineCarbon->copy()->subHour(),
            '3_hours_before' => $deadlineCarbon->copy()->subHours(3),
            '1_day_before'   => $deadlineCarbon->copy()->subDay(),
        };
    }
}
