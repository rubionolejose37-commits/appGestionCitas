<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description');
            $table->string('duration', 100);
            
            // Relación con diagnósticos y médicos
            $table->foreignId('id_diagnosis')->references('id')->on('diagnoses')->onDelete('cascade');
            $table->foreignId('id_doctor')->references('id')->on('doctors')->onDelete('cascade');
            
            $table->string('status', 50);
            $table->string('administration_frequency', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};