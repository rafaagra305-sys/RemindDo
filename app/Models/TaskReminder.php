<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskReminder extends Model
{
    use HasFactory;

    protected $table = 'task_reminders';

    protected $fillable = [
        'task_id',
        'waktu_kirim',
        'tipe_offset',
        'status_kirim',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }
}
