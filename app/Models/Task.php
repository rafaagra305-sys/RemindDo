<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasUrgencyScopes;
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
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
