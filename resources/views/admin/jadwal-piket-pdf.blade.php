<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Piket</title>
    <style>
    /* ========== Global Reset ========== */
    body {
        font-family: DejaVu Sans, sans-serif;
        background: #f8fafc;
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

    .period-info {
        font-size: 13px;
        color: #6b7280;
        text-align: center;
        margin-bottom: 20px;
    }

    /* ========== Cards ========== */
    .card {
        background: #fff;
        padding: 12px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .card-title {
        font-size: 16px;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1f2937;
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 4px;
        text-align: center;
    }

    /* ========== Tables ========== */
    .table-container {
        overflow-x: auto;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        border-radius: 8px;
        overflow: hidden;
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

    /* ========== Status Badge ========== */
    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 8px;
        font-size: 10px;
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

    /* ========== Container ========== */
    .jadwal-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    </style>
</head>
<body>
    <h2>Jadwal Piket Santri</h2>
    <p class="period-info">Bulan {{ \App\Models\JadwalPiket::bulanList()[$bulan] ?? $bulan }} - Pekan {{ $pekan }}</p>

    <div class="jadwal-container">
        <table style="width: 100%; border-collapse: separate; border-spacing: 15px 20px;">
            @foreach ($jadwal->chunk(2) as $chunk)
                <tr>
                    @foreach ($chunk as $hari => $list)
                        <td style="vertical-align: top; width: 50%;">
                            <div class="card">
                                <h3 class="card-title">{{ $hari }}</h3>
                                <div class="table-container">
                                    <table class="styled-table">
                                        <thead>
                                            <tr>
                                                <th>Tempat Piket</th>
                                                <th>Nama Santri</th>
                                                <th style="width: 80px;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($list->groupBy('tempat') as $tempat => $anggota)
                                                @foreach ($anggota as $i => $jadwalItem)
                                                    <tr>
                                                        @if ($i === 0)
                                                            <td rowspan="{{ $anggota->count() }}">{{ $tempat }}</td>
                                                        @endif
                                                        <td>{{ optional($jadwalItem->student)->name ?? '-' }}</td>
                                                        <td style="text-align: center;">
                                                            <span class="status-badge {{ $jadwalItem->status === 'Belum Piket' ? 'status-pending' : 'status-done' }}">
                                                                {{ $jadwalItem->status === 'Belum Piket' ? 'Belum' : 'Sudah' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    @endforeach
                    @if ($chunk->count() < 2)
                        <td style="width: 50%;"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
