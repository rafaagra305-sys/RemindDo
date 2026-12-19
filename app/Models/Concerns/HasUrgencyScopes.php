<?php

namespace App\Models\Concerns;

use App\Enums\UrgencyLevel;
use Illuminate\Database\Eloquent\Builder;

/**
 * Scope sorting & filter urgensi (F2-02).
 * Pasang di model Task: use \App\Models\Concerns\HasUrgencyScopes;
 * Butuh kolom: urgency_level (high/medium/low) dan deadline.
 */
trait HasUrgencyScopes
{
    /** Urutkan Tinggi, Sedang, Rendah, lalu deadline terdekat. Tugas tanpa deadline di akhir. */
    public function scopeOrderByUrgency(Builder $query): Builder
    {
        return $query
            ->orderByRaw(
                'CASE urgency_level WHEN ? THEN 1 WHEN ? THEN 2 WHEN ? THEN 3 ELSE 4 END',
                [UrgencyLevel::High->value, UrgencyLevel::Medium->value, UrgencyLevel::Low->value]
            )
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline');
    }

    /** Filter satu level urgensi. Nilai kosong atau tidak dikenal berarti tanpa filter. */
    public function scopeFilterUrgency(Builder $query, UrgencyLevel|string|null $level): Builder
    {
        $level = $level instanceof UrgencyLevel ? $level : UrgencyLevel::tryFrom((string) $level);

        return $level ? $query->where('urgency_level', $level->value) : $query;
    }
}
