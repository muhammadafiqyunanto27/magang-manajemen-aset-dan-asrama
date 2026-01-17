@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="page-title">Dashboard Super Admin</h1>
        <p class="welcome-text">Selamat datang, Super Admin 👋</p>
    </div>

    <!-- Statistik -->
    <div class="stats-grid">
        <div class="card">
            <h3>Total Aset</h3>
            <p>120</p>
        </div>
        <div class="card">
            <h3>Jenis Aset</h3>
            <p>8</p>
        </div>
        <div class="card">
            <h3>Kamar Asrama</h3>
            <p>25</p>
        </div>
        <div class="card">
            <h3>Penghuni Asrama</h3>
            <p>320</p>
        </div>
        <div class="card warning">
            <h3>Pelanggaran Aktif</h3>
            <p>15</p>
        </div>
    </div>

    <!-- Grafik -->
    <div class="chart-section">
        <h2>Grafik & Statistik</h2>
        <div class="chart-placeholder">[Grafik Placeholder]</div>
    </div>

    <!-- Aktivitas -->
    <div class="activity-section">
        <h2>Aktivitas Terbaru</h2>
        <ul>
            <li>Admin menambahkan aset baru "Laptop Dell".</li>
            <li>Santri pindah kamar dari B-12 ke C-03.</li>
            <li>Pengajuan perbaikan AC diterima.</li>
        </ul>
    </div>

    <!-- Aksi Cepat -->
    <div class="quick-actions">
        <h2>Aksi Cepat</h2>
        <button class="btn">Tambah User</button>
        <button class="btn">Tambah Aset</button>
        <button class="btn">Buat Laporan</button>
    </div>
</div>
@endsection
