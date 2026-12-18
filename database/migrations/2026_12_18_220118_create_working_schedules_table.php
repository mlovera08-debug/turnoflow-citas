<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('working_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialist_id')->constrained('specialists')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->string('start_time', 5);
            $table->string('end_time', 5);
            $table->string('break_start', 5)->nullable();
            $table->string('break_end', 5)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['specialist_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('working_schedules');
    }
};
