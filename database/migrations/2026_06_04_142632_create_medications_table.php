<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('dosage', 100);
            $table->string('frequency', 100);
            $table->string('duration', 100);
            
            // Relación con tratamientos
            $table->foreignId('id_treatment')->references('id')->on('treatments')->onDelete('cascade');
            
            $table->string('provider', 150);
            $table->text('side_effects');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medications');
    }
};