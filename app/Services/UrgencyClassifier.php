<?php

namespace App\Services;

use App\Enums\UrgencyLevel;
use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Menentukan urgensi efektif sebuah tugas (F2-01).
 *
 * Aturan:
 * - Level dasar = pilihan user (kolom tasks.urgency_level).
 * - Auto-escalate ke High jika deadline kurang dari 24 jam lagi
 *   atau sudah lewat (overdue).
 * - Tugas yang sudah selesai (Done) tidak di-escalate.
 *
 * Hasil escalate dihitung saat dibaca, tidak disimpan ke database,
 * supaya pilihan asli user tetap utuh.
 */
class UrgencyClassifier
{
    public const ESCALATE_HOURS = 24;

    public function effectiveLevel(
        UrgencyLevel|string|null $baseLevel,
        ?DateTimeInterface $deadline,
        bool $isDone = false,
        ?DateTimeInterface $now = null,
    ): UrgencyLevel {
        $base = $this->normalize($baseLevel);

        if ($isDone || $deadline === null) {
            return $base;
        }

        return $this->isEscalated($deadline, $now) ? UrgencyLevel::High : $base;
    }

    /**
     * Versi SQL dari effectiveLevel(), untuk sorting, filter, dan statistik di database.
     *
     * @return array{0: string, 1: array<int, string>} [ekspresi SQL, bindings]
     */
    public static function effectiveLevelSql(?DateTimeInterface $now = null): array
    {
        $limit = ($now ? CarbonImmutable::instance($now) : CarbonImmutable::now())
            ->addHours(self::ESCALATE_HOURS)
            ->format('Y-m-d H:i:s');

        return [
            'CASE WHEN (status IS NULL OR status <> ?) AND deadline IS NOT NULL AND deadline < ? THEN ? ELSE urgency_level END',
            ['done', $limit, UrgencyLevel::High->value],
        ];
    }

    /** True jika deadline < 24 jam lagi atau sudah lewat. */
    public function isEscalated(DateTimeInterface $deadline, ?DateTimeInterface $now = null): bool
    {
        $now = $now ? CarbonImmutable::instance($now) : CarbonImmutable::now();
        $limit = $now->addHours(self::ESCALATE_HOURS);

        return CarbonImmutable::instance($deadline)->lessThan($limit);
    }

    /** True jika deadline sudah lewat. */
    public function isOverdue(DateTimeInterface $deadline, ?DateTimeInterface $now = null): bool
    {
        $now = $now ? CarbonImmutable::instance($now) : CarbonImmutable::now();

        return CarbonImmutable::instance($deadline)->lessThan($now);
    }

    /** Nilai kosong atau tidak dikenal dianggap Medium. */
    private function normalize(UrgencyLevel|string|null $level): UrgencyLevel
    {
        if ($level instanceof UrgencyLevel) {
            return $level;
        }

        return UrgencyLevel::tryFrom((string) $level) ?? UrgencyLevel::default();
    }
}
