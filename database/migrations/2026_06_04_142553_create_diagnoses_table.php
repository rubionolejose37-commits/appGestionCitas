<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->text('description');
            $table->dateTime('diagnosis_date');
            
            // Llaves foráneas personalizadas
            $table->foreignId('id_patient')->references('id')->on('patients')->onDelete('cascade');
            $table->foreignId('id_doctor')->references('id')->on('doctors')->onDelete('cascade');
            
            $table->string('severity', 50);
            $table->text('recommendations');
            $table->string('diagnosis_type', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};