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
            $table->timestamp('tanggal_rusak')->nullable()->after('biaya_pemeliharaan');
            $table->timestamp('tanggal_mulai_perbaikan')->nullable()->after('tanggal_rusak');
            $table->timestamp('tanggal_selesai_perbaikan')->nullable()->after('tanggal_mulai_perbaikan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['tanggal_rusak', 'tanggal_mulai_perbaikan', 'tanggal_selesai_perbaikan']);
        });
    }
};
