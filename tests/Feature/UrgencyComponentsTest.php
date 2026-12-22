<?php

namespace Tests\Feature;

use App\Enums\UrgencyLevel;
use Tests\TestCase;

class UrgencyComponentsTest extends TestCase
{
    public function test_badge_menampilkan_label_dan_warna_sesuai_level(): void
    {
        $this->blade('<x-urgency-badge level="high" />')
            ->assertSee('Tinggi')
            ->assertSee('text-bg-danger', false);

        $this->blade('<x-urgency-badge :level="$level" />', ['level' => UrgencyLevel::Low])
            ->assertSee('Rendah')
            ->assertSee('text-bg-success', false);
    }

    public function test_badge_tanpa_level_tampil_sedang(): void
    {
        $this->blade('<x-urgency-badge />')
            ->assertSee('Sedang')
            ->assertSee('text-bg-warning', false);
    }

    public function test_dropdown_berisi_tiga_pilihan_dan_menandai_yang_dipilih(): void
    {
        $this->withViewErrors([]);

        $this->blade('<x-urgency-select selected="low" />')
            ->assertSeeInOrder(['Tinggi', 'Sedang', 'Rendah'])
            ->assertSee('name="urgency_level"', false)
            ->assertSee('<option value="low" selected>', false);
    }

    public function test_dropdown_default_memilih_sedang(): void
    {
        $this->withViewErrors([]);

        $this->blade('<x-urgency-select />')
            ->assertSee('<option value="medium" selected>', false);
    }
}
