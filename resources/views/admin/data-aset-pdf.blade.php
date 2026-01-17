<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Aset</title>
    <style>
    /* ========== Global Reset ========== */
    body {
        font-family: DejaVu Sans, sans-serif;
        background: #fff;
        margin: 20px;
        color: #374151;
        font-size: 12px;
    }

    h2 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #111827;
        text-align: center;
    }

    .filter-info {
        font-size: 13px;
        color: #6b7280;
        text-align: center;
        margin-bottom: 20px;
    }

    /* ========== Tables ========== */
    .table-container {
        width: 100%;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .styled-table thead {
        background: #f1f5f9;
    }

    .styled-table th,
    .styled-table td {
        border: 1px solid #e5e7eb;
        padding: 8px 10px;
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
    </style>
</head>
<body>
    <h2>Data Aset Asrama</h2>
    @if($search || $tahun || $bulan || $tanggal || $kondisi)
    <p class="filter-info">
        Filter:
        @if($search) Pencarian: "{{ $search }}" @endif
        @if($tahun) Tahun: {{ $tahun }} @endif
        @if($bulan) Bulan: {{ \App\Models\JadwalPiket::bulanList()[$bulan] ?? $bulan }} @endif
        @if($tanggal) Tanggal: {{ $tanggal }} @endif
        @if($kondisi) Kondisi: {{ ucfirst($kondisi) }} @endif
    </p>
    @endif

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
                    <td colspan="5">Belum ada data aset.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
