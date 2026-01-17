<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar_penghuni', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kamar');
            $table->integer('kapasitas');
            $table->year('periode_start');
            $table->year('periode_end');
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->timestamps();

            // Index untuk filter periode
            $table->index(['periode_start', 'periode_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_penghuni');
    }
};
