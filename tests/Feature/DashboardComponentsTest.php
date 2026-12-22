<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardComponentsTest extends TestCase
{
    public function test_kpi_menampilkan_empat_kartu(): void
    {
        $stats = ['total' => 7, 'selesai' => 3, 'aktif' => 4, 'overdue' => 1];

        $this->blade('<x-dashboard-kpi :stats="$stats" />', ['stats' => $stats])
            ->assertSeeInOrder(['Total Tugas', '7', 'Aktif', '4', 'Selesai', '3', 'Overdue', '1']);
    }

    public function test_daftar_mendesak_menandai_terlambat_dan_hari_ini(): void
    {
        $tasks = [
            ['title' => 'Laporan SAP', 'urgency_level' => 'low', 'deadline' => '2026-12-19 08:00:00'],
            ['title' => 'Revisi BPMN', 'urgency_level' => 'high', 'deadline' => '2026-12-20 21:00:00'],
        ];

        $this->blade(
            '<x-dashboard-urgent-list :tasks="$tasks" now="2026-12-20 10:00:00" />',
            ['tasks' => $tasks]
        )->assertSeeInOrder(['Laporan SAP', 'Terlambat', 'Rendah', 'Revisi BPMN', 'Hari ini', 'Tinggi']);
    }

    public function test_daftar_mendesak_kosong(): void
    {
        $this->blade('<x-dashboard-urgent-list :tasks="[]" />')
            ->assertSee('Tidak ada tugas mendesak.');
    }
}
