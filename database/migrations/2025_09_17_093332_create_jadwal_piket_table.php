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
        Schema::create('jadwal_piket', function (Blueprint $table) {
            $table->id();

            // Periode jadwal: bulan (1-12), pekan (1-5)
            $table->unsignedTinyInteger('bulan')->default(1);
            $table->unsignedTinyInteger('pekan')->default(1);

            // Hari piket (Senin, Selasa, dst.)
            $table->string('hari', 20);

            // Lokasi/Tempat piket (contoh: Dapur, Kamar Mandi, Aula, dll.)
            $table->string('tempat', 100);

            // Relasi ke tabel students
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // Status piket: enum dengan default 'Belum Piket'
            $table->enum('status', ['Belum Piket', 'Sudah Piket'])
                  ->default('Belum Piket');

            $table->timestamps();

            // Index untuk mempercepat filter & pencarian
            $table->index(['bulan', 'pekan']);
            $table->index(['hari', 'tempat']);

            // Cegah duplikat: 1 student tidak bisa piket di tempat & hari yang sama dalam 1 periode
            $table->unique(
                ['bulan', 'pekan', 'hari', 'tempat', 'student_id'],
                'jadwal_unik_per_periode'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_piket');
    }
};
