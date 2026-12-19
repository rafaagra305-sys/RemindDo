<?php

namespace Tests\Feature;

use Tests\TestCase;

class UrgencyBoardTest extends TestCase
{
    public function test_board_mengelompokkan_tugas_per_urgensi(): void
    {
        $tasks = [
            ['judul' => 'Laporan praktikum', 'urgency_level' => 'high', 'deadline' => '2026-12-21 08:00:00'],
            ['judul' => 'Baca jurnal', 'urgency_level' => 'low', 'deadline' => null],
            ['judul' => 'Revisi BPMN', 'urgency_level' => 'high', 'deadline' => '2026-12-22 08:00:00'],
        ];

        $this->blade('<x-urgency-board :tasks="$tasks" />', ['tasks' => $tasks])
            // Urutan kolom: Tinggi, lalu tugas-tugasnya, lalu Sedang (kosong), lalu Rendah.
            ->assertSeeInOrder(['Tinggi', '2 tugas', 'Laporan praktikum', 'Revisi BPMN', 'Sedang', '0 tugas', 'Tidak ada tugas.', 'Rendah', '1 tugas', 'Baca jurnal'])
            ->assertSee('21 Dec 2026, 08:00');
    }

    public function test_board_kosong_menampilkan_tiga_kolom_kosong(): void
    {
        $view = $this->blade('<x-urgency-board :tasks="[]" />');

        $view->assertSeeInOrder(['Tinggi', 'Sedang', 'Rendah']);
        $this->assertSame(3, substr_count((string) $view, 'Tidak ada tugas.'));
    }
}
