@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h2>Dashboard Admin</h2>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Ringkasan manajemen aset & asrama.</p>

<!-- Statistik Cards -->
<div class="stats-grid mb-4">
    <div class="stat-card stat-primary">
        <div class="stat-icon">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="stat-content">
            <h3>Total Aset</h3>
            <p>{{ $total_assets }}</p>
        </div>
    </div>
    <div class="stat-card stat-success">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3>Aset Baik</h3>
            <p>{{ $assets_baik }}</p>
        </div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-icon">
            <i class="fas fa-tools"></i>
        </div>
        <div class="stat-content">
            <h3>Pemeliharaan</h3>
            <p>{{ $assets_pemeliharaan }}</p>
        </div>
    </div>
    <div class="stat-card stat-danger">
        <div class="stat-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <h3>Aset Rusak</h3>
            <p>{{ $assets_rusak }}</p>
        </div>
    </div>
</div>

<!-- Jadwal Piket Hari Ini -->
<div class="card mb-3">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-calendar-day mr-2"></i>
            Jadwal Piket Hari Ini ({{ $today_label }})
            <span style="margin-left:8px;" class="badge badge-info">{{ $today_range_label }}</span>
        </h4>
    </div>
    <div class="table-container">
        <table class="styled-table compact-table">
            <thead>
                <tr>
                    <th>Tempat</th>
                    <th>Nama Santri</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($today_jadwal as $jadwal)
                <tr>
                    <td>{{ $jadwal->tempat }}</td>
                    <td>
                        <div class="user-info">
                            <div class="user-avatar-small">
                                {{ substr($jadwal->student->name, 0, 1) }}
                            </div>
                            {{ $jadwal->student->name }}
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $jadwal->status === 'Sudah Piket' ? 'badge-success' : 'badge-secondary' }}">{{ $jadwal->status }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <span>Tidak ada jadwal piket hari ini.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Data Kamar -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-bed mr-2"></i> Daftar Kamar & Penghuni</h3>
    </div>
    <div class="table-container">
        @forelse ($kamars as $kamar)
            @php
                $penghuni_list = App\Models\KamarPenghuni::getPenghuniByKamar($kamar->nama_kamar, $periode_start, $periode_end);
            @endphp

            <div class="kamar-block card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="room-header">
                        <div style="display:inline-block; margin-right:10px;"><i class="fas fa-door-closed"></i></div>
                        <strong style="font-size:15px;">{{ $kamar->nama_kamar }}</strong>
                        <span style="margin-left:12px;" class="badge badge-info">Kapasitas: {{ $kamar->kapasitas }}</span>
                        <span style="margin-left:8px;" class="periode-badge">{{ $periode_start }}/{{ $periode_end }}</span>
                    </div>
                    {{-- actions removed on dashboard: editing/deleting only in full Data Kamar page --}}
                </div>

                <div class="table-container" style="padding: 12px 20px;">
                    <table class="styled-table compact-table inner-table" style="width:100%; margin:0;">
                        <thead>
                            <tr>
                                <th>Nama Santri</th>
                                <th>Jabatan</th>
                                <th>Kelas</th>
                                <th>Asal Daerah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($penghuni_list->count() > 0)
                                @foreach ($penghuni_list as $penghuni)
                                    <tr>
                                        <td>
                                            {{ $penghuni->student->name }}
                                            <small style="color:#374151; margin-left:8px; font-weight:600;">({{ ucfirst($penghuni->status_jabatan ?? 'anggota') }})</small>
                                        </td>
                                        <td><span class="badge badge-secondary">{{ ucfirst($penghuni->status_jabatan ?? 'anggota') }}</span></td>
                                        <td><span class="badge badge-primary">{{ $penghuni->student->kelas ?? '-' }}</span></td>
                                        <td>{{ $penghuni->student->asal_daerah ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center" style="color: #6b7280; font-style: italic;">Belum ada penghuni</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center empty-state">
                <i class="fas fa-bed"></i>
                <div>Belum ada data kamar untuk periode ini.</div>
            </div>
        @endforelse
    </div>

    @if(isset($kamars) && method_exists($kamars, 'hasPages') && $kamars->hasPages())
    <div style="padding: 20px; border-top: 1px solid #e5e7eb;">
        {{ $kamars->links() }}
    </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    /* Stats Grid - More Compact */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }

    .stat-primary { border-left-color: #3b82f6; }
    .stat-success { border-left-color: #10b981; }
    .stat-warning { border-left-color: #f59e0b; }
    .stat-danger { border-left-color: #ef4444; }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
    }

    .stat-primary .stat-icon { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .stat-success .stat-icon { background: linear-gradient(135deg, #10b981, #047857); }
    .stat-warning .stat-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-danger .stat-icon { background: linear-gradient(135deg, #ef4444, #dc2626); }

    .stat-content h3 {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-content p {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        line-height: 1;
    }

    /* Compact Tables */
    .compact-table {
        font-size: 13px;
    }

    .compact-table th,
    .compact-table td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .compact-table th {
        font-size: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
    }

    /* User Info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-avatar-small {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 11px;
    }

    /* Room Info */
    .room-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .room-icon-small {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    /* Badges - More Compact */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge-info {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-primary {
        background: #e0e7ff;
        color: #3730a3;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .periode-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        background: #fef3c7;
        color: #92400e;
    }

    /* Empty State */
    .empty-state {
        padding: 30px;
        color: #6b7280;
        font-style: italic;
        text-align: center;
    }

    .empty-state i {
        display: block;
        font-size: 24px;
        margin-bottom: 8px;
        opacity: 0.3;
    }

    /* Card Header - More Compact */
    .card-header {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        border-bottom: 1px solid #e5e7eb;
        padding: 12px 20px;
    }

    .card-title {
        display: flex;
        align-items: center;
        color: #1f2937;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .card-title i {
        color: #6b7280;
    }

    /* Card Body - More Compact */
    .card {
        margin-bottom: 20px;
    }

    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-content p {
            font-size: 20px;
        }

        .compact-table {
            font-size: 11px;
        }

        .compact-table th,
        .compact-table td {
            padding: 6px 8px;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
