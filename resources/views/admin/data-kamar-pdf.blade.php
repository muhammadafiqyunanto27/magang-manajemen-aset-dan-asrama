<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar - {{ $nama_kamar }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; background:#fff; margin:20px; color:#374151; font-size:12px; }
        h2 { font-size:18px; font-weight:600; margin-bottom:10px; color:#111827; text-align:center; }
        .meta { font-size:12px; color:#6b7280; text-align:center; margin-bottom:16px; }
        table { width:100%; border-collapse: collapse; font-size:12px; }
        th, td { border:1px solid #e5e7eb; padding:8px 10px; text-align:left; }
        th { background:#f9fafb; color:#374151; font-weight:600; }
        tbody tr:nth-child(even) { background:#fdfdfd; }
    </style>
</head>
<body>
    <h2>Data Kamar: {{ $nama_kamar }}</h2>
    <div class="meta">Periode: {{ $periode_start }} / {{ $periode_end }} &nbsp;&nbsp; | &nbsp;&nbsp; Kapasitas: {{ $kapasitas }}</div>
    <table>
        <thead>
            <tr>
                <th>Nama Santri</th>
                <th>Jabatan</th>
                <th>Kelas</th>
                <th>Asal Daerah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penghuni as $row)
            <tr>
                <td>{{ $row->student->name ?? '-' }}</td>
                <td>{{ ucfirst($row->status_jabatan ?? 'anggota') }}</td>
                <td>{{ $row->student->kelas ?? '-' }}</td>
                <td>{{ $row->student->asal_daerah ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Belum ada penghuni.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
