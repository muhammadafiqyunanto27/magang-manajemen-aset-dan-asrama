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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_asset');
            $table->date('tanggal_pengajuan');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('harga_total', 15, 2);
            $table->enum('status', ['pengajuan', 'disetujui', 'ditolak'])->default('pengajuan');
            $table->date('tanggal_pengadaan')->nullable();
            $table->enum('kondisi', ['baik', 'rusak', 'pemeliharaan', 'sudah diperbaiki'])->nullable();
            $table->decimal('biaya_pemeliharaan', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
