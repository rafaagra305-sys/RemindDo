<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\UrgencyLevel;
use App\Models\Concerns\HasUrgencyScopes;
use App\Services\UrgencyClassifier;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory, HasUrgencyScopes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'urgency_level',
        'status',
        'deadline',
        'completed_at',
        'attachment_path',
        'attachment_name',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /** Urgensi yang ditampilkan: naik ke Tinggi jika belum selesai dan deadline < 24 jam. */
    public function getEffectiveUrgencyAttribute(): UrgencyLevel
    {
        return app(UrgencyClassifier::class)
            ->effectiveLevel($this->urgency_level, $this->deadline, $this->status === 'done');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reminder()
    {
        return $this->hasOne(TaskReminder::class, 'task_id');
    }
}
