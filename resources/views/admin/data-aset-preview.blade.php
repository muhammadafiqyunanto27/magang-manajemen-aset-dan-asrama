@extends('layouts.app')

@section('title', 'Preview Data Aset')
@section('page_title', 'Preview Data Aset')

@section('content')
<div class="header-toolbar flex justify-between items-center mb-4">
    <h2>Preview Data Aset</h2>
    <span>Halo, {{ Auth::user()->name ?? 'User' }}</span>
</div>

{{-- Filter Info --}}
@if($search || $tahun || $bulan || $tanggal || $kondisi)
<div class="filter-info mb-4">
    <strong>Filter Aktif:</strong>
    @if($search) Pencarian: "{{ $search }}" @endif
    @if($tahun) Tahun: {{ $tahun }} @endif
    @if($bulan) Bulan: {{ \App\Models\JadwalPiket::bulanList()[$bulan] ?? $bulan }} @endif
    @if($tanggal) Tanggal: {{ $tanggal }} @endif
    @if($kondisi) Kondisi: {{ ucfirst($kondisi) }} @endif
</div>
@endif

<div class="table-section">
    <div class="table-card">
        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Nama Asset</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Harga Asset</th>
                        <th>Kondisi</th>
                        <th>Biaya Pemeliharaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                    <tr>
                        <td>{{ $asset->nama_asset }}</td>
                        <td>{{ $asset->tanggal_pengadaan ? $asset->tanggal_pengadaan->format('d/m/Y') : '-' }}</td>
                        <td>Rp {{ number_format($asset->harga_satuan, 0, ',', '.') }}</td>
                        <td>
                            @if($asset->kondisi == 'sudah diperbaiki')
                                Sudah Diperbaiki
                            @elseif($asset->kondisi == 'baik' && $asset->biaya_pemeliharaan)
                                Selesai diperbaiki (kondisi baik)
                            @else
                                {{ ucfirst($asset->kondisi ?? '-') }}
                            @endif
                        </td>
                        <td>
                            @if($asset->biaya_pemeliharaan)
                                Rp {{ number_format($asset->biaya_pemeliharaan, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">Belum ada data aset.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:20px; text-align: center;">
    <a href="{{ route('admin.data-aset.cetak', [
        'search' => $search ?? '',
        'tahun' => $tahun ?? '',
        'bulan' => $bulan ?? '',
        'tanggal' => $tanggal ?? '',
        'kondisi' => $kondisi ?? ''
    ]) }}" class="btn-primary">Download PDF</a>
    <a href="{{ route('admin.data-aset.index', [
        'search' => $search ?? '',
        'tahun' => $tahun ?? '',
        'bulan' => $bulan ?? '',
        'tanggal' => $tanggal ?? '',
        'kondisi' => $kondisi ?? ''
    ]) }}" class="btn-secondary">Kembali ke Data Aset</a>
</div>

@endsection

@section('styles')
<style>
    /* ========== Global Styles ========== */
    .header-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .header-toolbar h2 {
        font-size: 30px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #111827;
    }

    .header-toolbar span {
        font-size: 15px;
        color: #6b7280;
    }

    .filter-info {
        background: #f3f4f6;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 14px;
        color: #374151;
    }

    /* ========== Tables ========== */
    .table-section {
        margin-top: 20px;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .table-container {
        overflow-x: auto;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .styled-table thead {
        background: #f1f5f9;
    }

    .styled-table th,
    .styled-table td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        text-align: left;
        vertical-align: middle;
    }

    .styled-table th {
        font-weight: 600;
        color: #374151;
        background: #f9fafb;
    }

    .styled-table tbody tr:nth-child(even) {
        background: #fdfdfd;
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

    /* ========== Empty State ========== */
    .empty-state {
        text-align: center;
        color: #6b7280;
        font-style: italic;
        padding: 40px;
    }

    /* ========== Responsive ========== */
    @media (max-width: 768px) {
        .header-toolbar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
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
</style>
@endsection
