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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->string('floor')->nullable();
            $table->unsignedBigInteger('rent_price')->default(0);
            $table->string('status')->default('vacant'); // vacant|occupied|maintenance
            $table->json('facilities')->nullable();
            $table->text('note')->nullable();
            // Angka meteran awal saat kamar disetup, dipakai sebagai previous_value
            // untuk pembacaan pertama kamar ini.
            $table->unsignedBigInteger('initial_meter_value')->default(0);
            $table->timestamps();

            $table->unique(['property_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
