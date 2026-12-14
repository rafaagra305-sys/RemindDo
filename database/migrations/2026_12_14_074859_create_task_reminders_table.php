<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            $table->enum('reminder_type', ['1_hour_before', '3_hours_before', '1_day_before', 'custom']);
            $table->dateTime('remind_at');
            $table->boolean('is_sent')->default(false);
            $table->timestamps();

            $table->index(['is_sent', 'remind_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_reminders');
    }
};
