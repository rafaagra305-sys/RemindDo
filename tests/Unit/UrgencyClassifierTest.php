<?php

namespace Tests\Unit;

use App\Enums\UrgencyLevel;
use App\Services\UrgencyClassifier;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class UrgencyClassifierTest extends TestCase
{
    private UrgencyClassifier $classifier;
    private CarbonImmutable $now;

    protected function setUp(): void
    {
        parent::setUp();
        $this->classifier = new UrgencyClassifier();
        $this->now = CarbonImmutable::parse('2026-12-20 10:00:00');
    }

    public function test_tanpa_deadline_memakai_level_dasar(): void
    {
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Low, null, false, $this->now);
        $this->assertSame(UrgencyLevel::Low, $result);
    }

    public function test_deadline_masih_jauh_tidak_escalate(): void
    {
        $deadline = $this->now->addDays(3);
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Medium, $deadline, false, $this->now);
        $this->assertSame(UrgencyLevel::Medium, $result);
    }

    public function test_deadline_kurang_dari_24_jam_escalate_ke_high(): void
    {
        $deadline = $this->now->addHours(23);
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Low, $deadline, false, $this->now);
        $this->assertSame(UrgencyLevel::High, $result);
    }

    public function test_deadline_tepat_24_jam_tidak_escalate(): void
    {
        $deadline = $this->now->addHours(24);
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Low, $deadline, false, $this->now);
        $this->assertSame(UrgencyLevel::Low, $result);
    }

    public function test_overdue_escalate_ke_high(): void
    {
        $deadline = $this->now->subHour();
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Low, $deadline, false, $this->now);
        $this->assertSame(UrgencyLevel::High, $result);
        $this->assertTrue($this->classifier->isOverdue($deadline, $this->now));
    }

    public function test_tugas_selesai_tidak_escalate(): void
    {
        $deadline = $this->now->addHour();
        $result = $this->classifier->effectiveLevel(UrgencyLevel::Low, $deadline, true, $this->now);
        $this->assertSame(UrgencyLevel::Low, $result);
    }

    public function test_nilai_string_dan_kosong_dinormalisasi(): void
    {
        $far = $this->now->addDays(5);
        $this->assertSame(UrgencyLevel::High, $this->classifier->effectiveLevel('high', $far, false, $this->now));
        $this->assertSame(UrgencyLevel::Medium, $this->classifier->effectiveLevel(null, $far, false, $this->now));
        $this->assertSame(UrgencyLevel::Medium, $this->classifier->effectiveLevel('ngawur', $far, false, $this->now));
    }

    public function test_enum_label_warna_dan_urutan(): void
    {
        $this->assertSame('Tinggi', UrgencyLevel::High->label());
        $this->assertSame('red', UrgencyLevel::High->color());
        $this->assertSame(['high', 'medium', 'low'], UrgencyLevel::values());
        $this->assertLessThan(UrgencyLevel::Low->rank(), UrgencyLevel::High->rank());
    }
}
