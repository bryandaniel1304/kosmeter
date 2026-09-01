<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('period_label'); // "2026-08"
            $table->unsignedBigInteger('reading_value');
            $table->unsignedBigInteger('previous_value');
            // usage_value dihitung sistem: reading_value - previous_value. Tidak pernah diinput manual.
            $table->unsignedBigInteger('usage_value');
            $table->string('photo_path')->nullable();
            $table->dateTime('read_at');
            $table->string('source')->default('manual'); // manual|ocr|iot (disiapkan untuk fase 2)
            $table->boolean('is_flagged')->default(false);
            $table->string('flag_reason')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['room_id', 'period_label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meter_readings');
    }
};
