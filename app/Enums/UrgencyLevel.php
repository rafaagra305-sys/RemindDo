<?php

namespace App\Enums;

/**
 * Level urgensi tugas (F2-01).
 * Nilai string-nya disimpan di kolom tasks.urgency_level.
 */
enum UrgencyLevel: string
{
    case High = 'high';
    case Medium = 'medium';
    case Low = 'low';

    /** Level default saat user tidak memilih. */
    public static function default(): self
    {
        return self::Medium;
    }

    /** Label untuk ditampilkan di UI. */
    public function label(): string
    {
        return match ($this) {
            self::High => 'Tinggi',
            self::Medium => 'Sedang',
            self::Low => 'Rendah',
        };
    }

    /** Warna badge (F2-03): Merah=Tinggi, Kuning=Sedang, Hijau=Rendah. */
    public function color(): string
    {
        return match ($this) {
            self::High => 'red',
            self::Medium => 'yellow',
            self::Low => 'green',
        };
    }

    /** Urutan sorting (F2-02): angka kecil tampil lebih dulu. */
    public function rank(): int
    {
        return match ($this) {
            self::High => 1,
            self::Medium => 2,
            self::Low => 3,
        };
    }

    /** Daftar nilai valid, untuk validasi request: Rule::in(UrgencyLevel::values()). */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
