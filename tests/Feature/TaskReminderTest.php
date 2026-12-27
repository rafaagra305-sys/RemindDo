<?php

namespace Tests\Feature;

use App\Mail\TaskReminderMail;
use App\Models\Task;
use App\Models\TaskReminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task_with_reminder(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title'         => 'Presentasi PAW',
            'description'   => 'Siapkan demo RemindDo',
            'urgency_level' => 'high',
            'deadline'      => now()->addDays(2)->format('Y-m-d\TH:i'),
            'reminder_type' => '1_day_before',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title'   => 'Presentasi PAW',
        ]);

        $this->assertDatabaseHas('task_reminders', [
            'reminder_type' => '1_day_before',
            'is_sent'       => false,
        ]);
    }

    public function test_scheduler_sends_due_reminder_only_once(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::create([
            'user_id'       => $user->id,
            'title'         => 'Kumpulkan Laporan',
            'urgency_level' => 'high',
            'status'        => 'todo',
            'deadline'      => now()->addHours(2),
        ]);

        $reminder = TaskReminder::create([
            'task_id'       => $task->id,
            'reminder_type' => 'custom',
            'remind_at'     => now()->subMinute(),
            'is_sent'       => false,
        ]);

        // Eksekusi pertama: harus mengirim email & ubah is_sent = true
        $this->artisan('reminders:send')->assertExitCode(0);

        Mail::assertSent(TaskReminderMail::class, 1);
        $this->assertTrue($reminder->fresh()->is_sent);

        // Eksekusi kedua (idempotency): tidak boleh mengirim email dobel
        $this->artisan('reminders:send')->assertExitCode(0);

        Mail::assertSent(TaskReminderMail::class, 1);
    }

    public function test_scheduler_skips_completed_tasks(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::create([
            'user_id'       => $user->id,
            'title'         => 'Tugas Sudah Beres',
            'urgency_level' => 'low',
            'status'        => 'done',
            'deadline'      => now()->addHour(),
        ]);

        TaskReminder::create([
            'task_id'       => $task->id,
            'reminder_type' => 'custom',
            'remind_at'     => now()->subMinute(),
            'is_sent'       => false,
        ]);

        $this->artisan('reminders:send')->assertExitCode(0);

        Mail::assertNothingSent();
    }

    public function test_api_rejects_past_reminder_time(): void
    {
        $user = User::factory()->create();
        $task = Task::create([
            'user_id'       => $user->id,
            'title'         => 'Deadline Mepet',
            'urgency_level' => 'medium',
            'status'        => 'todo',
            'deadline'      => now()->addHours(2),
        ]);

        $response = $this->postJson("/api/tasks/{$task->id}/reminder", [
            'reminder_type' => '1_day_before',
        ]);

        $response->assertStatus(422);
    }
    public function test_user_can_update_notification_preferences(): void
    {
        $user = User::factory()->create([
            'email_notifications_enabled' => true,
            'default_reminder_type'       => null,
        ]);

        $response = $this->actingAs($user)->patch(route('settings.notifications.update'), [
            'email_notifications_enabled' => false,
            'default_reminder_type'       => '3_hours_before',
        ]);

        $response->assertRedirect();

        $this->assertFalse($user->fresh()->email_notifications_enabled);
        $this->assertSame('3_hours_before', $user->fresh()->default_reminder_type);
    }

    public function test_scheduler_skips_users_with_disabled_notifications(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email_notifications_enabled' => false,
        ]);

        $task = Task::create([
            'user_id'       => $user->id,
            'title'         => 'Tugas User Mute Notif',
            'urgency_level' => 'high',
            'status'        => 'todo',
            'deadline'      => now()->addHour(),
        ]);

        TaskReminder::create([
            'task_id'       => $task->id,
            'reminder_type' => 'custom',
            'remind_at'     => now()->subMinute(),
            'is_sent'       => false,
        ]);

        $this->artisan('reminders:send')->assertExitCode(0);

        Mail::assertNothingSent();
    }
}
