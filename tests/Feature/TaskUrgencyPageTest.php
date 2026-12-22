<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskUrgencyPageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2026-12-10 10:00:00'); // semua deadline > 24 jam lagi, jadi tidak ada auto-escalate
        $this->user = User::factory()->create();

        $this->makeTask('Rendah dekat', 'low', '2026-12-21 08:00:00');
        $this->makeTask('Tinggi jauh', 'high', '2026-12-30 08:00:00');
        $this->makeTask('Tinggi dekat', 'high', '2026-12-22 08:00:00');
        $this->makeTask('Tinggi selesai', 'high', '2026-12-20 08:00:00', 'done');
    }

    private function makeTask(string $title, string $urgency, string $deadline, string $status = 'todo'): void
    {
        Task::create([
            'user_id' => $this->user->id,
            'title' => $title,
            'urgency_level' => $urgency,
            'status' => $status,
            'deadline' => $deadline,
        ]);
    }

    public function test_daftar_diurutkan_urgensi_lalu_deadline_dan_selesai_di_bawah(): void
    {
        $this->actingAs($this->user)->get('/tasks')
            ->assertOk()
            ->assertSeeInOrder(['Tinggi dekat', 'Tinggi jauh', 'Rendah dekat', 'Tinggi selesai']);
    }

    public function test_filter_urgensi_hanya_menampilkan_level_itu(): void
    {
        $this->actingAs($this->user)->get('/tasks?urgency=low')
            ->assertOk()
            ->assertSee('Rendah dekat')
            ->assertDontSee('Tinggi dekat');
    }

    public function test_tampilan_board_mengelompokkan_per_urgensi(): void
    {
        $this->actingAs($this->user)->get('/tasks?view=board')
            ->assertOk()
            ->assertSeeInOrder(['urgency-col-high', 'Tinggi dekat', 'urgency-col-medium', 'Tidak ada tugas.', 'urgency-col-low', 'Rendah dekat'], false);
    }

    public function test_form_tambah_memakai_dropdown_urgensi_dan_tersimpan(): void
    {
        $this->actingAs($this->user)->get('/tasks/create')
            ->assertOk()
            ->assertSee('<option value="medium" selected>', false);

        $this->actingAs($this->user)->post('/tasks', [
            'title' => 'Tugas baru',
            'urgency_level' => 'high',
            'deadline' => '2026-12-25 10:00',
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', ['title' => 'Tugas baru', 'urgency_level' => 'high']);
    }

    public function test_form_edit_memilih_urgensi_tugas(): void
    {
        $task = Task::where('title', 'Rendah dekat')->first();

        $this->actingAs($this->user)->get("/tasks/{$task->id}/edit")
            ->assertOk()
            ->assertSee('<option value="low" selected>', false);
    }

    public function test_tugas_kurang_dari_24_jam_tampil_tinggi_dan_masuk_filter_tinggi(): void
    {
        $this->makeTask('Rendah mepet', 'low', '2026-12-10 15:00:00');

        $this->actingAs($this->user)->get('/tasks?urgency=high')
            ->assertOk()
            ->assertSeeInOrder(['Rendah mepet', 'Tinggi', 'Naik otomatis', 'Tinggi dekat']);

        $this->actingAs($this->user)->get('/tasks?urgency=low')
            ->assertDontSee('Rendah mepet');
    }
}
