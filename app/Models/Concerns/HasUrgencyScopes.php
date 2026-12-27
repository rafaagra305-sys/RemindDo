<?php

namespace App\Models\Concerns;

use App\Enums\UrgencyLevel;
use App\Services\UrgencyClassifier;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;

/**
 * Scope sorting & filter urgensi (F2-02).
 * Pasang di model Task: use \App\Models\Concerns\HasUrgencyScopes;
 * Butuh kolom: urgency_level (high/medium/low), status, dan deadline.
 * Memakai urgensi efektif: tugas belum selesai dengan deadline < 24 jam dihitung Tinggi.
 */
trait HasUrgencyScopes
{
    /** Urutkan Tinggi, Sedang, Rendah, lalu deadline terdekat. Tugas tanpa deadline di akhir. */
    public function scopeOrderByUrgency(Builder $query, ?DateTimeInterface $now = null): Builder
    {
        [$level, $bindings] = UrgencyClassifier::effectiveLevelSql($now);

        return $query
            ->orderByRaw(
                "CASE ({$level}) WHEN ? THEN 1 WHEN ? THEN 2 WHEN ? THEN 3 ELSE 4 END",
                [...$bindings, UrgencyLevel::High->value, UrgencyLevel::Medium->value, UrgencyLevel::Low->value]
            )
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline');
    }

    /** Filter satu level urgensi. Nilai kosong atau tidak dikenal berarti tanpa filter. */
    public function scopeFilterUrgency(Builder $query, UrgencyLevel|string|null $level, ?DateTimeInterface $now = null): Builder
    {
        $level = $level instanceof UrgencyLevel ? $level : UrgencyLevel::tryFrom((string) $level);

        if (! $level) {
            return $query;
        }

        [$effective, $bindings] = UrgencyClassifier::effectiveLevelSql($now);

        return $query->whereRaw("({$effective}) = ?", [...$bindings, $level->value]);
    }
}
