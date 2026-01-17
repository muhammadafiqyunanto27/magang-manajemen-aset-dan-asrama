<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\JadwalPiketController;
use App\Http\Controllers\DataKamarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Superadmin
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('superadmin.dashboard');
    })->name('dashboard');
});

// Dashboard & fitur Admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Jadwal Piket
    Route::get('/jadwal-piket', [JadwalPiketController::class, 'index'])->name('jadwal-piket.index');
    Route::post('/jadwal-piket', [JadwalPiketController::class, 'store'])->name('jadwal-piket.store');
    Route::post('/jadwal-piket/generate', [JadwalPiketController::class, 'generate'])->name('jadwal-piket.generate');
    Route::patch('/jadwal-piket/{jadwalPiket}/toggle', [JadwalPiketController::class, 'toggle'])->name('jadwal-piket.toggle-status');
    Route::put('/jadwal-piket/{jadwalPiket}', [JadwalPiketController::class, 'update'])->name('jadwal-piket.update');
    Route::delete('/jadwal-piket/{jadwalPiket}', [JadwalPiketController::class, 'destroy'])->name('jadwal-piket.destroy');

    // Reset semua jadwal piket (POST biar aman)
    Route::post('/jadwal-piket/reset', [JadwalPiketController::class, 'reset'])->name('jadwal-piket.reset');

    // Cetak jadwal ke PDF
    Route::get('/jadwal-piket/preview', [JadwalPiketController::class, 'preview'])->name('jadwal-piket.preview');
    Route::get('/jadwal-piket/cetak', [JadwalPiketController::class, 'cetak'])->name('jadwal-piket.cetak');

    // Data Students
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');

    // Students (public route)
    Route::get('/students-data', [StudentController::class, 'index'])->name('students.data');

    // Data Kamar dan Penghuni
    Route::get('/data-kamar', [DataKamarController::class, 'index'])->name('data-kamar.index');
    Route::get('/data-kamar/get-data', [DataKamarController::class, 'getKamarData'])->name('data-kamar.get-data');
    Route::get('/data-kamar/preview', [DataKamarController::class, 'preview'])->name('data-kamar.preview');
    Route::get('/data-kamar/cetak', [DataKamarController::class, 'cetak'])->name('data-kamar.cetak');
    Route::post('/data-kamar/store', [DataKamarController::class, 'store'])->name('data-kamar.store');
    Route::put('/data-kamar/update', [DataKamarController::class, 'update'])->name('data-kamar.update');
    Route::post('/data-kamar/reset', [DataKamarController::class, 'reset'])->name('data-kamar.reset');
    Route::delete('/data-kamar/penghuni', [DataKamarController::class, 'destroyPenghuni'])->name('data-kamar.penghuni.destroy');
    Route::delete('/data-kamar/kamar', [DataKamarController::class, 'destroyKamar'])->name('data-kamar.kamar.destroy');

    // Pengadaan Asset
    Route::resource('/pengadaan-asset', \App\Http\Controllers\PengadaanAssetController::class);
    Route::post('/pengadaan-asset/{id}/ajukan-lagi', [\App\Http\Controllers\PengadaanAssetController::class, 'ajukanLagi'])->name('pengadaan-asset.ajukanLagi');
    

    // Persetujuan Asset
    Route::resource('/persetujuan-asset', \App\Http\Controllers\PersetujuanAssetController::class);
    Route::post('/persetujuan-asset/{id}/approve', [\App\Http\Controllers\PersetujuanAssetController::class, 'approve'])->name('persetujuan-asset.approve');
    Route::post('/persetujuan-asset/{id}/reject', [\App\Http\Controllers\PersetujuanAssetController::class, 'reject'])->name('persetujuan-asset.reject');

    // Data Aset - Preview dan cetak routes harus di atas resource route
    Route::get('/data-aset/preview', [\App\Http\Controllers\DataAsetController::class, 'preview'])->name('data-aset.preview');
    Route::get('/data-aset/cetak', [\App\Http\Controllers\DataAsetController::class, 'cetak'])->name('data-aset.cetak');
    
    // Data Aset Resource
    Route::resource('/data-aset', \App\Http\Controllers\DataAsetController::class);
    Route::get('/data-aset/{id}/print-label', [\App\Http\Controllers\DataAsetController::class, 'printLabel'])->name('data-aset.print-label');
    Route::delete('/data-aset/{id}/soft-delete', [\App\Http\Controllers\DataAsetController::class, 'softDelete'])->name('data-aset.softDelete');
    Route::get('/aset-dihapus', [\App\Http\Controllers\DataAsetController::class, 'deleted'])->name('aset-dihapus.index');
    Route::delete('/aset-dihapus/{id}/force', [\App\Http\Controllers\DataAsetController::class, 'forceDelete'])->name('aset-dihapus.force');
    Route::delete('/aset-dihapus/force/bulk', [\App\Http\Controllers\DataAsetController::class, 'bulkForceDelete'])->name('aset-dihapus.force.bulk');
    Route::patch('/data-aset/restore/{id}', [\App\Http\Controllers\DataAsetController::class, 'restore'])->name('data-aset.restore');

    // Kerusakan
    Route::resource('/kerusakan', \App\Http\Controllers\KerusakanController::class);

    // Pemeliharaan
    Route::resource('/pemeliharaan', \App\Http\Controllers\PemeliharaanController::class);
});
