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
        Schema::table('assets', function (Blueprint $table) {
            $table->integer('jumlah_perbaikan')->nullable()->after('biaya_pemeliharaan');
            $table->text('deskripsi_kerusakan')->nullable()->after('jumlah_perbaikan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['jumlah_perbaikan', 'deskripsi_kerusakan']);
        });
    }
};
