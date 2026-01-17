@extends('layouts.app')

@section('title', 'Preview Data Kamar')
@section('page_title', 'Preview Data Kamar')

@section('content')
<div class="header-toolbar flex justify-between items-center mb-4">
    <h2>Preview Kamar: {{ $nama_kamar }}</h2>
    <span>Periode: {{ $periode_start }} / {{ $periode_end }}</span>
</div>

<div class="table-section">
    <div class="table-card">
        <div class="table-container">
            <table class="styled-table">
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
                        <td colspan="4" class="empty-state">Belum ada penghuni.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:20px; text-align:center;">
    <a href="{{ route('admin.data-kamar.cetak', [
        'nama_kamar' => $nama_kamar,
        'periode_start' => $periode_start,
        'periode_end' => $periode_end,
    ]) }}" class="btn-primary">
        Download PDF
    </a>
    <a href="{{ route('admin.data-kamar.index', [
        'periode_start' => $periode_start,
        'periode_end' => $periode_end,
        'q' => request('q')
    ]) }}" class="btn-secondary">Kembali</a>
</div>
@endsection

@section('styles')
<style>
.header-toolbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
.header-toolbar h2 { font-size: 26px; font-weight: 600; color:#111827; margin:0; }
.header-toolbar span { font-size: 14px; color:#6b7280; }

.table-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; }
.table-container { overflow-x:auto; }
.styled-table { width: 100%; border-collapse: collapse; font-size: 14px; }
.styled-table th, .styled-table td { border:1px solid #e5e7eb; padding:10px 12px; text-align:left; }
.styled-table th { background:#f9fafb; color:#374151; font-weight:600; }
.styled-table tbody tr:nth-child(even) { background:#fdfdfd; }
.empty-state { text-align:center; color:#6b7280; font-style:italic; padding:40px; }

.btn-primary, .btn-secondary { display:inline-block; padding:12px 20px; border-radius:8px; font-size:14px; font-weight:500; text-decoration:none; border:none; cursor:pointer; transition: all .2s ease; margin:0 8px; }
.btn-primary { background:#3b82f6; color:#fff; }
.btn-primary:hover { background:#2563eb; transform: translateY(-1px); }
.btn-secondary { background:#6b7280; color:#fff; }
.btn-secondary:hover { background:#4b5563; transform: translateY(-1px); }
</style>
@endsection
