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
            $table->dateTime('appointment_date');
            $table->string('reason', 255);
            
            // Llaves foráneas personalizadas apuntando a 'patients' y 'doctors'
            $table->foreignId('id_patients')->references('id')->on('patients')->onDelete('cascade');
            $table->foreignId('id_doctors')->references('id')->on('doctors')->onDelete('cascade');
            
            $table->string('status', 50);
            $table->text('notes')->nullable();
            $table->string('room', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};