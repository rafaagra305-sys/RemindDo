<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboard_menampilkan_statistik_dan_tugas_mendesak_milik_user(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->travelTo('2026-12-20 10:00:00');

        Task::create(['user_id' => $user->id, 'title' => 'Laporan SAP', 'urgency_level' => 'high', 'status' => 'todo', 'deadline' => '2026-12-19 08:00:00']);
        Task::create(['user_id' => $user->id, 'title' => 'Baca jurnal', 'urgency_level' => 'low', 'status' => 'todo', 'deadline' => '2026-12-28 08:00:00']);
        Task::create(['user_id' => $user->id, 'title' => 'Sudah beres', 'urgency_level' => 'medium', 'status' => 'done', 'deadline' => '2026-12-20 08:00:00']);
        Task::create(['user_id' => $other->id, 'title' => 'Tugas orang lain', 'urgency_level' => 'high', 'status' => 'todo', 'deadline' => '2026-12-19 08:00:00']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Total Tugas', '3', 'Aktif', '2', 'Selesai', '1', 'Overdue', '1'])
            ->assertSee('Distribusi Urgensi')
            ->assertSee('chart.umd.min.js', false)
            ->assertSee('Laporan SAP')
            ->assertSee('Terlambat')
            ->assertDontSee('Baca jurnal')
            ->assertDontSee('Tugas orang lain');
    }

    public function test_daftar_mendesak_menampilkan_pengingat_email_berikutnya(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $this->travelTo('2026-12-20 10:00:00');

        $withReminder = Task::create(['user_id' => $user->id, 'title' => 'Ada pengingat', 'urgency_level' => 'high', 'status' => 'todo', 'deadline' => '2026-12-20 20:00:00']);
        Task::create(['user_id' => $user->id, 'title' => 'Tanpa pengingat', 'urgency_level' => 'low', 'status' => 'todo', 'deadline' => '2026-12-20 21:00:00']);

        DB::table('task_reminders')->insert([
            // terkirim dan sudah lewat: diabaikan
            ['task_id' => $withReminder->id, 'reminder_type' => 'custom', 'remind_at' => '2026-12-20 08:00:00', 'is_sent' => true],
            // yang paling dekat dan belum terkirim: ditampilkan
            ['task_id' => $withReminder->id, 'reminder_type' => '3_hours_before', 'remind_at' => '2026-12-20 17:00:00', 'is_sent' => false],
            ['task_id' => $withReminder->id, 'reminder_type' => '1_hour_before', 'remind_at' => '2026-12-20 19:00:00', 'is_sent' => false],
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Ada pengingat', 'Pengingat email: 20 Dec 2026, 17:00', 'Tanpa pengingat', 'Belum ada pengingat email']);
    }
}
