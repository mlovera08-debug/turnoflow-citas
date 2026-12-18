<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 24)->unique();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->foreignId('specialist_id')->constrained('specialists')->restrictOnDelete();
            $table->string('client_name');
            $table->string('client_email');
            $table->string('client_phone', 40)->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('status', 32)->default('pending');
            $table->string('cancelled_reason')->nullable();
            $table->timestamps();

            $table->index(['specialist_id', 'starts_at', 'ends_at', 'status']);
            $table->index('client_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
