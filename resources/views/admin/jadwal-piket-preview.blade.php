@extends('layouts.app')

@section('title', 'Preview Jadwal Piket')
@section('page_title', 'Preview Jadwal Piket')

@section('content')
<div class="header-toolbar flex justify-between items-center mb-6">
    <h2>Preview Jadwal Piket</h2>
    <span style="margin-bottom: 20px; display: inline-block;">Bulan {{ \App\Models\JadwalPiket::bulanList()[$bulan] ?? $bulan }} - Pekan {{ $pekan }}</span>
</div>

<div class="toolbar flex justify-between items-center mb-5">
    {{-- Toolbar removed as per user request --}}
</div>

<div class="jadwal-container">
    <div class="jadwal-row">
        @foreach ($jadwal as $hari => $list)
            <div class="card">
                <h3 class="card-title">{{ $hari }}</h3>
                <div class="table-container">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th>Tempat Piket</th>
                                <th>Nama Santri</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($list->groupBy('tempat') as $tempat => $anggota)
                                @foreach ($anggota as $i => $j)
                                    <tr>
                                        @if ($i === 0)
                                            <td rowspan="{{ $anggota->count() }}">{{ $tempat }}</td>
                                        @endif
                                        <td>{{ optional($j->student)->name ?? '-' }}</td>
                                        <td>
                                            <span class="status-badge {{ $j->status === 'Belum Piket' ? 'status-pending' : 'status-done' }}">
                                                {{ $j->status === 'Belum Piket' ? 'Belum Piket' : 'Sudah Piket' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
    @if ($jadwal->isEmpty())
        <p class="empty-text">Belum ada jadwal piket untuk periode ini.</p>
    @endif
</div>

<div style="margin-top:20px; text-align: center;">
    <a href="{{ route('admin.jadwal-piket.cetak', ['bulan' => $bulan, 'pekan' => $pekan]) }}" class="btn-primary">Download PDF</a>
    <a href="{{ route('admin.jadwal-piket.index', ['bulan' => $bulan, 'pekan' => $pekan]) }}" class="btn-secondary">Kembali ke Jadwal</a>
</div>
@endsection

@section('styles')
<style>
    /* ========== Global Reset ========== */
    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background: #f8fafc;
        margin: 0;
        padding: 20px;
        color: #374151;
    }

    h2 {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #111827;
    }

    span {
        font-size: 15px;
        color: #6b7280;
    }

    /* ========== Cards ========== */
    .card {
        background: #fff;
        padding: 16px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .card-title {
        font-size: 18px;
        margin-bottom: 12px;
        font-weight: 600;
        color: #1f2937;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 6px;
    }

    /* ========== Tables ========== */
    .table-container {
        overflow-x: auto;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        border-radius: 8px;
        overflow: hidden;
    }

    .styled-table thead {
        background: #f1f5f9;
    }

    .styled-table th,
    .styled-table td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        text-align: left;
    }

    .styled-table th {
        font-weight: 600;
        color: #374151;
        background: #f9fafb;
    }

    .styled-table tbody tr:nth-child(even) {
        background: #fdfdfd;
    }

    /* ========== Status Badge ========== */
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fbbf24;
    }
    .status-done {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #10b981;
    }

    /* ========== Empty Text ========== */
    .empty-text {
        text-align: center;
        font-size: 15px;
        color: #6b7280;
        margin-top: 30px;
    }

    /* ========== Buttons ========== */
    .btn-primary,
    .btn-secondary {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        text-align: center;
        min-width: 160px;
        white-space: nowrap;
        margin: 0 8px;
    }

    .btn-primary {
        background: #3b82f6;
        color: #fff;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #6b7280;
        color: #fff;
    }

    .btn-secondary:hover {
        background: #4b5563;
        transform: translateY(-1px);
    }

    /* ========== Responsive ========== */
    @media (max-width: 768px) {
        body {
            padding: 10px;
        }

        .header-toolbar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        /* Mobile: 1 table per row */
        .jadwal-row {
            display: grid !important;
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }

        .card {
            min-width: 100% !important;
            max-width: 100% !important;
        }

        .styled-table th,
        .styled-table td {
            padding: 8px;
            font-size: 13px;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            min-width: unset;
            margin: 5px 0;
        }
    }

    /* Desktop: 2 tables per row */
    @media (min-width: 769px) {
        .jadwal-row {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 20px !important;
        }

        .card {
            min-width: 300px !important;
            max-width: 100% !important;
        }
    }
</style>
@endsection

@section('scripts')
{{-- Removed applyFilter script as filters are removed --}}
@endsection
