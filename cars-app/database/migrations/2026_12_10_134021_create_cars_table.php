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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturer_id')
                ->constrained('manufacturers')
                ->restrictOnDelete();
            $table->foreignId('car_model_id')
                ->constrained('car_models')
                ->restrictOnDelete();
            $table->integer('year');
            $table->integer('mileage');
            $table->string('engine', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
