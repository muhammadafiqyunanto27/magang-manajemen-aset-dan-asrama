@extends('layouts.app')

@section('title', 'Data Asset')
@section('page_title', 'Data Asset')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h1>Data Asset</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola data asset.</p>

<!-- Filter Toolbar -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Data Asset
        </h3>
    </div>
    <div style="padding: 20px;">
        <div class="d-flex justify-content-between align-items-center gap-3" style="flex-wrap: wrap;">
            <div class="d-flex align-items-center gap-3" style="flex-wrap: wrap;">
                <!-- Search Input -->
                <div class="form-group mb-0">
                    <input type="text" id="search" name="search" placeholder="Cari nama asset..."
                           value="{{ $search ?? '' }}" class="form-control" style="width: 200px;">
                </div>
                <button type="button" onclick="applyFilter()" class="btn btn-primary" title="Cari">
                    <i class="ri-search-line"></i>
                </button>

                <!-- Dropdown Tahun -->
                <select id="tahun" name="tahun" onchange="applyFilter()" class="form-control" style="width: 120px;">
                    <option value="">Tahun</option>
                    @for ($year = date('Y'); $year >= 2020; $year--)
                        <option value="{{ $year }}" {{ isset($tahun) && $tahun == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>

                <!-- Dropdown Bulan -->
                <select id="bulan" name="bulan" onchange="applyFilter()" class="form-control" style="width: 120px;">
                    <option value="">Bulan</option>
                    @foreach ([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ] as $key => $nama)
                        <option value="{{ $key }}" {{ isset($bulan) && $bulan == $key ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>

                <!-- Input Tanggal -->
                <input type="number" id="tanggal" name="tanggal" placeholder="Tanggal" min="1" max="31"
                       value="{{ $tanggal ?? '' }}" onchange="applyFilter()" class="form-control" style="width: 100px;">

                <!-- Dropdown Kondisi -->
                <select id="kondisi" name="kondisi" onchange="applyFilter()" class="form-control" style="width: 150px;">
                    <option value="">Kondisi</option>
                    <option value="baik" {{ isset($kondisi) && $kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ isset($kondisi) && $kondisi == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="pemeliharaan" {{ isset($kondisi) && $kondisi == 'pemeliharaan' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                    <option value="sudah diperbaiki" {{ isset($kondisi) && $kondisi == 'sudah diperbaiki' ? 'selected' : '' }}>Sudah Diperbaiki</option>
                </select>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Preview PDF -->
                <a href="{{ route('admin.data-aset.preview', [
                    'search' => $search ?? '',
                    'tahun' => $tahun ?? '',
                    'bulan' => $bulan ?? '',
                    'tanggal' => $tanggal ?? '',
                    'kondisi' => $kondisi ?? ''
                ]) }}" class="btn btn-info" title="Preview PDF" style="display:inline-flex;align-items:center;justify-content:center;width:auto;height:38px;padding:0 16px;gap:8px;">
                    <i class="ri-file-pdf-line"></i>
                    <span>Preview PDF</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Total Card -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-coins mr-2"></i>
            Ringkasan Total Harga Asset
        </h3>
    </div>
    <div style="padding: 20px;">
        <div class="d-flex align-items-center" style="gap: 24px; flex-wrap: wrap;">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="filter-label">Status Filter:</span>
                <span class="code-badge">{{ ($search||$tahun||$bulan||$tanggal||$kondisi) ? 'Filter aktif' : 'Semua' }}</span>
            </div>
            <div class="d-flex" style="gap: 24px; flex-wrap: wrap;">
                <div>
                    <div class="badge badge-success" style="margin-bottom:4px;">Total Harga Asset</div>
                    <div class="price-text">Rp {{ number_format($totalHargaAsset ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-database mr-2"></i>
            Daftar Aset
        </h3>
    </div>
    <div class="table-container">
        <table class="styled-table compact-table">
            <thead>
                <tr>
                    <th><i class="fas fa-tag mr-2"></i>Nama Asset</th>
                    <th><i class="fas fa-barcode mr-2"></i>Kode Asset</th>
                    <th><i class="fas fa-calendar mr-2"></i>Tanggal Pengajuan</th>
                    <th><i class="fas fa-money-bill mr-2"></i>Harga Asset</th>
                    <th><i class="fas fa-info-circle mr-2"></i>Kondisi</th>
                    <th><i class="fas fa-wrench mr-2"></i>Biaya Pemeliharaan</th>
                    <th><i class="fas fa-cogs mr-2"></i>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assets as $asset)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="asset-icon">
                                <i class="fas fa-cube"></i>
                            </div>
                            <strong>{{ $asset->nama_asset }}</strong>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-secondary">{{ $asset->kode_aset ?? '-' }}</span>
                    </td>
                    <td>{{ $asset->tanggal_pengadaan ? $asset->tanggal_pengadaan->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="price-tag">Rp {{ number_format($asset->harga_satuan, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        @php
                            $kondisiClass = 'badge-secondary';
                            $kondisiText = ucfirst($asset->kondisi ?? '-');
                            
                            if($asset->kondisi == 'baik') {
                                $kondisiClass = 'badge-success';
                            } elseif($asset->kondisi == 'rusak') {
                                $kondisiClass = 'badge-danger';
                            } elseif($asset->kondisi == 'pemeliharaan') {
                                $kondisiClass = 'badge-warning';
                                $kondisiText = 'Sedang Diperbaiki';
                            } elseif($asset->kondisi == 'sudah diperbaiki') {
                                $kondisiClass = 'badge-info';
                                $kondisiText = 'Sudah Diperbaiki';
                            }
                        @endphp
                        <span class="badge {{ $kondisiClass }}">{{ $kondisiText }}</span>
                    </td>
                    <td>
                        @if($asset->biaya_pemeliharaan)
                            <span class="maintenance-cost">Rp {{ number_format($asset->biaya_pemeliharaan, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
<div class="action-buttons">
    <button class="btn-action btn-detail" onclick="showAssetDetail({{ $asset->id }})" title="Detail">
        <i class="ri-eye-line"></i>
    </button>
    <button class="btn-action btn-edit" onclick="editAsset({{ $asset->id }})" title="Edit">
        <i class="ri-edit-2-line"></i>
    </button>
    <a href="{{ route('admin.data-aset.print-label', $asset->id) }}" class="btn-action btn-print" title="Print Label" target="_blank">
        <i class="ri-printer-line"></i>
    </a>
    <button class="btn-action btn-delete" onclick="openDeleteModal({{ $asset->id }})" title="Hapus">
        <i class="ri-delete-bin-6-line"></i>
    </button>
</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 40px; color: #6b7280; font-style: italic;">
                        <i class="fas fa-inbox fa-2x mb-3" style="display: block; opacity: 0.3;"></i>
                        Belum ada data aset.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($assets->hasPages())
    <div style="padding: 20px; border-top: 1px solid #e5e7eb;">
        {{ $assets->links() }}
    </div>
    @endif
</div>

<!-- Modal Edit Asset -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Kondisi Aset</h3>
            <span class="close-btn" onclick="closeModal('modalEdit')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="editAssetId">
                <div class="field-group">
                    <label>Kondisi</label>
                    <select name="kondisi" id="editKondisi" required class="form-control">
                        <option value="rusak">Rusak</option>
                        <option value="pemeliharaan">Sedang Diperbaiki</option>
                        <option value="sudah diperbaiki">Sudah Diperbaiki</option>
                    </select>
                </div>
                <div class="field-group" id="tanggalRusakGroup" style="display:none;">
                    <label>Tanggal Kerusakan</label>
                    <input type="datetime-local" name="tanggal_rusak" id="editTanggalRusak" class="form-control">
                </div>
                <div class="field-group" id="descriptionGroup" style="display:none;">
                    <label>Deskripsi Kerusakan</label>
                    <textarea name="deskripsi_kerusakan" id="editDeskripsiKerusakan" rows="3" class="form-control" placeholder="Jelaskan kerusakan asset..."></textarea>
                </div>
                <div class="field-group" id="maintenanceDescriptionGroup" style="display:none;">
                    <label>Deskripsi Pemeliharaan</label>
                    <textarea name="deskripsi_pemeliharaan" id="editDeskripsiPemeliharaan" rows="3" class="form-control" placeholder="Jelaskan pemeliharaan yang dilakukan..."></textarea>
                </div>
                <div class="field-group" id="tindakanGroup" style="display:none;">
                    <label>Tindakan</label>
                    <textarea name="tindakan" id="editTindakan" rows="3" class="form-control" placeholder="Jelaskan tindakan yang dilakukan..."></textarea>
                </div>
                <div class="field-group" id="biayaPemeliharaanGroup" style="display:none;">
                    <label>Biaya Pemeliharaan (Rp)</label>
                    <input type="number" name="biaya_pemeliharaan" id="editBiayaPemeliharaan" class="form-control" min="0" placeholder="0">
                </div>
                <div class="field-group" id="keteranganGroup" style="display:none;">
                    <label>Keterangan</label>
                    <textarea name="keterangan" id="editKeterangan" rows="3" class="form-control" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeModal('modalEdit')" title="Batal">
                <i class="ri-close-line"></i>
                <span>Batal</span>
            </button>
            <button type="submit" form="formEdit" class="btn-primary" title="Simpan">
                <i class="ri-save-line"></i>
                <span>Simpan</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Detail Asset -->
<div id="modalDetail" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Detail Aset</h3>
            <span class="close-btn" onclick="closeModal('modalDetail')">&times;</span>
        </div>
        <div class="modal-body">
            <div id="assetDetailContent">
                <!-- Asset details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Delete Asset -->
<div id="modalDelete" class="modal">
    <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none;">
            <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-delete-bin-6-line"></i>
                Hapus Aset
            </h3>
            <button type="button" class="close-btn" onclick="closeModal('modalDelete')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <form id="formDelete" method="POST">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" id="deleteAssetId">
            <div class="modal-body">
                <div class="field-group" style="margin-bottom: 0;">
                    <label>Alasan Hapus</label>
                    <textarea name="alasan_hapus" id="deleteAlasan" rows="4" required class="form-control" placeholder="Masukkan alasan penghapusan aset..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalDelete')" title="Batal">
                    <i class="ri-close-line"></i>
                    <span>Batal</span>
                </button>
                <button type="submit" class="btn-danger" title="Hapus">
                    <i class="ri-delete-bin-6-line"></i>
                    <span>Hapus</span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Compact Tables */
    .compact-table {
        font-size: 13px;
    }

    .compact-table th,
    .compact-table td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .compact-table th:last-child,
    .compact-table td:last-child {
        width: 160px;
        min-width: 160px;
        max-width: 160px;
        text-align: center;
        padding-left: 4px;
        padding-right: 4px;
    }

    .compact-table th {
        font-size: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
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

    .badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-danger {
        background: #fecaca;
        color: #991b1b;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .code-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        background: #e0e7ff;
        color: #3730a3;
        font-family: monospace;
    }

    .price-text {
        font-weight: 600;
        color: #059669;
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

    /* Toolbar Content */
    .toolbar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Buttons */
    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        gap: 8px;
        background: #10b981;
        color: white;
    }

    .btn-add:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    /* Action Buttons */
    .action-buttons {
        display: grid;
        grid-template-columns: repeat(4, 36px);
        gap: 4px;
        justify-content: center;
        align-items: center;
    }

    .btn-action {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 0;
        width: 36px !important;
        height: 28px !important;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 16px !important;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .btn-action i {
        font-size: 16px !important;
    }

    .btn-text {
        display: inline;
    }

    .btn-detail {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
    }

    .btn-print {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .btn-print:hover {
        background: linear-gradient(135deg, #059669, #047857);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
    }

    .btn-info {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        gap: 8px;
        background: #06b6d4;
        color: white;
    }

    .btn-info:hover {
        background: #0891b2;
    }

    .btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        gap: 8px;
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 8px;
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
        transform: translateY(-2px);
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: white;
        margin: 5% auto;
        padding: 0;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        padding: 20px 25px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .modal-body {
        padding: 25px;
        max-height: 60vh;
        overflow-y: auto;
    }

    .modal-footer {
        padding: 20px 25px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #6b7280;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .close-btn:hover {
        background: #f3f4f6;
        color: #1f2937;
    }

    /* Form Elements */
    .field-group {
        margin-bottom: 24px;
    }

    .field-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: #374151;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .field-group input,
    .field-group textarea {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #ffffff;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .field-group input:focus,
    .field-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15), inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transform: translateY(-1px);
    }

    .field-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    /* Button Primary */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 8px;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
    }

    /* Filter Grid Styles */
    .filter-grid {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .filter-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 15px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-with-button {
        display: flex;
        gap: 8px;
        align-items: stretch;
    }

    .input-with-button .form-control {
        flex: 1;
    }

    .input-with-button .btn {
        white-space: nowrap;
        padding: 12px 16px;
    }

    .action-group {
        display: flex;
        justify-content: flex-end;
        align-items: flex-end;
    }

    .action-group .btn {
        height: fit-content;
    }

    /* Pagination Styles */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 4px;
        margin-top: 20px;
        padding: 20px 0;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 8px 12px;
        margin: 0 2px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        background-color: #ffffff;
        color: #6b7280;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .page-link:hover {
        background-color: #f8fafc;
        color: #374151;
        border-color: #d1d5db;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .page-item.disabled .page-link {
        background-color: #f9fafb;
        color: #d1d5db;
        border-color: #f3f4f6;
        cursor: not-allowed;
    }

    .page-item:first-child .page-link,
    .page-item:last-child .page-link {
        font-weight: 600;
        background-color: #f8fafc;
        border-color: #e5e7eb;
    }

    .page-item:first-child .page-link:hover,
    .page-item:last-child .page-link:hover {
        background-color: #e5e7eb;
        color: #374151;
    }

    /* Asset Detail Card Styles */
    .asset-detail-card {
        padding: 0;
    }

    .detail-header {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
        margin: -25px -25px 20px -25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .asset-name {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        color: white;
    }

    .asset-condition {
        display: inline-flex;
        align-items: center;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .condition-baik {
        background: #d1fae5;
        color: #065f46;
    }

    .condition-rusak {
        background: #fecaca;
        color: #991b1b;
    }

    .condition-pemeliharaan {
        background: #fef3c7;
        color: #92400e;
    }

    .condition-sudah-diperbaiki {
        background: #dbeafe;
        color: #1e40af;
    }

    .condition-unknown {
        background: #f3f4f6;
        color: #6b7280;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .detail-section {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px;
        transition: all 0.3s ease;
    }

    .detail-section:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #4f46e5;
        margin: 0 0 16px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid #e0e7ff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 18px;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border-radius: 2px;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 16px;
        padding: 10px 0;
        border-bottom: 1px solid #e5e7eb;
        align-items: start;
    }

    .detail-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-row .label {
        font-weight: 600;
        color: #374151;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .detail-row .value {
        color: #1f2937;
        font-size: 14px;
        word-wrap: break-word;
        line-height: 1.6;
    }

    .riwayat-item {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .riwayat-item:last-child {
        margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .detail-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .asset-name {
            font-size: 18px;
        }

        .detail-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .detail-row .label {
            font-size: 12px;
        }

        .detail-row .value {
            font-size: 13px;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .compact-table {
            font-size: 11px;
        }

        .compact-table th,
        .compact-table td {
            padding: 6px 8px;
        }

        .toolbar-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .filter-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .action-group {
            justify-content: flex-start;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 2px;
        }

        .page-link {
            min-width: 36px;
            height: 36px;
            padding: 6px 10px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .toolbar-content {
            gap: 8px;
        }

        .btn-add {
            padding: 8px 12px;
            font-size: 13px;
        }

        .input-with-button {
            flex-direction: column;
        }

        .input-with-button .btn {
            align-self: flex-end;
            width: fit-content;
        }

        .pagination {
            justify-content: space-between;
            gap: 1px;
        }

        .page-link {
            min-width: 32px;
            height: 32px;
            padding: 4px 8px;
            font-size: 12px;
        }
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'block';
    }
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
        if (id === 'modalEdit') {
            document.getElementById('formEdit').reset();
            document.getElementById('biayaPemeliharaanGroup').style.display = 'none';
        } else if (id === 'modalDelete') {
            document.getElementById('formDelete').reset();
        } else if (id === 'modalDetail') {
            document.getElementById('assetDetailContent').innerHTML = '';
        }
    }

    function editAsset(id) {
        fetch(`{{ route('admin.data-aset.edit', ':id') }}`.replace(':id', id))
            .then(response => response.json())
            .then(data => {
                document.getElementById('editAssetId').value = data.id;
                document.getElementById('editKondisi').value = data.kondisi || 'rusak';
                document.getElementById('editDeskripsiKerusakan').value = data.deskripsi_kerusakan || '';
                document.getElementById('editDeskripsiPemeliharaan').value = data.deskripsi_pemeliharaan || '';
                document.getElementById('editTindakan').value = data.tindakan || '';
                document.getElementById('editBiayaPemeliharaan').value = data.biaya_pemeliharaan || '';
                document.getElementById('editKeterangan').value = data.keterangan || '';
                // Set tanggal_rusak if available
                if (data.tanggal_rusak) {
                    const tanggalRusak = new Date(data.tanggal_rusak);
                    const formattedTanggalRusak = tanggalRusak.toISOString().slice(0, 16);
                    document.getElementById('editTanggalRusak').value = formattedTanggalRusak;
                } else {
                    document.getElementById('editTanggalRusak').value = '';
                }
                document.getElementById('formEdit').action = `{{ route('admin.data-aset.update', ':id') }}`.replace(':id', id);
                toggleBiayaPemeliharaan();
                openModal('modalEdit');
            })
            .catch(error => {
                console.error('Error fetching asset data:', error);
                alert('Gagal memuat data aset untuk edit.');
            });
    }

    function showAssetDetail(id) {
        fetch(`{{ route('admin.data-aset.show', ':id') }}`.replace(':id', id))
            .then(response => response.json())
            .then(data => {
                let riwayatHtml = '';
                if (data.riwayat && data.riwayat.length > 0) {
                    riwayatHtml = `
                        <div class="detail-section">
                            <h5 class="section-title">Riwayat Perbaikan</h5>
                            ${data.riwayat.map(item => `
                                <div class="riwayat-item">
                                    <div class="detail-row">
                                        <span class="label">Tanggal:</span>
                                        <span class="value">${new Date(item.tanggal).toLocaleDateString('id-ID')}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">Kondisi:</span>
                                        <span class="value">${item.kondisi.charAt(0).toUpperCase() + item.kondisi.slice(1)}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">Biaya:</span>
                                        <span class="value">${item.biaya ? 'Rp ' + new Intl.NumberFormat('id-ID').format(item.biaya) : '-'}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">Deskripsi:</span>
                                        <span class="value">${item.deskripsi || '-'}</span>
                                    </div>
                                </div>
                            `).join('<hr style="margin: 10px 0; border: 0; border-top: 1px solid #e5e7eb;">')}
                        </div>
                    `;
                }

                const content = `
                    <div class="asset-detail-card">
                        <div class="detail-header">
                            <h4 class="asset-name">${data.nama_asset}</h4>
                            <span class="asset-condition condition-${data.kondisi ? data.kondisi.replace(/\s+/g, '-').toLowerCase() : 'unknown'}">
                                ${data.kondisi ? data.kondisi.charAt(0).toUpperCase() + data.kondisi.slice(1) : 'Tidak Diketahui'}
                            </span>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-section">
                                <h5 class="section-title">Informasi Asset</h5>
                                <div class="detail-row">
                                    <span class="label">Kode Asset:</span>
                                    <span class="value">${data.kode_aset || '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Nama Asset:</span>
                                    <span class="value">${data.nama_asset || '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Deskripsi Asset:</span>
                                    <span class="value">${data.deskripsi || '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Harga Satuan:</span>
                                    <span class="value">Rp ${new Intl.NumberFormat('id-ID').format(data.harga_satuan)}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h5 class="section-title">Informasi Pengadaan</h5>
                                <div class="detail-row">
                                    <span class="label">Pengajuan Pada:</span>
                                    <span class="value">${data.tanggal_pengajuan ? new Date(data.tanggal_pengajuan).toLocaleString('id-ID') : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Di ACC Pada:</span>
                                    <span class="value">${data.tanggal_disetujui ? new Date(data.tanggal_disetujui).toLocaleString('id-ID') : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Status:</span>
                                    <span class="value">${data.status ? data.status.charAt(0).toUpperCase() + data.status.slice(1) : '-'}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h5 class="section-title">Informasi Kondisi</h5>
                                <div class="detail-row">
                                    <span class="label">Kondisi:</span>
                                    <span class="value">${data.kondisi ? data.kondisi.charAt(0).toUpperCase() + data.kondisi.slice(1) : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Tanggal Kerusakan:</span>
                                    <span class="value">${data.tanggal_rusak ? new Date(data.tanggal_rusak).toLocaleString('id-ID') : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Deskripsi Kerusakan:</span>
                                    <span class="value">${data.deskripsi_kerusakan || '-'}</span>
                                </div>
                            </div>

                            <div class="detail-section">
                                <h5 class="section-title">Informasi Pemeliharaan</h5>
                                <div class="detail-row">
                                    <span class="label">Tanggal Mulai Perbaikan:</span>
                                    <span class="value">${data.tanggal_mulai_perbaikan ? new Date(data.tanggal_mulai_perbaikan).toLocaleString('id-ID') : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Tanggal Selesai Perbaikan:</span>
                                    <span class="value">${data.tanggal_selesai_perbaikan ? new Date(data.tanggal_selesai_perbaikan).toLocaleString('id-ID') : '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Deskripsi Pemeliharaan:</span>
                                    <span class="value">${data.deskripsi_pemeliharaan || '-'}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Biaya Pemeliharaan:</span>
                                    <span class="value">${data.biaya_pemeliharaan ? 'Rp ' + new Intl.NumberFormat('id-ID').format(data.biaya_pemeliharaan) : '-'}</span>
                                </div>
                            </div>

                            ${data.alasan_hapus ? `
                            <div class="detail-section">
                                <h5 class="section-title">Informasi Penghapusan</h5>
                                <div class="detail-row">
                                    <span class="label">Alasan Hapus:</span>
                                    <span class="value">${data.alasan_hapus}</span>
                                </div>
                            </div>
                            ` : ''}

                            ${riwayatHtml}
                        </div>
                    </div>
                `;
                document.getElementById('assetDetailContent').innerHTML = content;
                openModal('modalDetail');
            })
            .catch(error => {
                console.error('Error fetching asset detail:', error);
                alert('Gagal memuat detail aset.');
            });
    }

    function openDeleteModal(id) {
        document.getElementById('deleteAssetId').value = id;
        document.getElementById('formDelete').action = `{{ route('admin.data-aset.softDelete', ':id') }}`.replace(':id', id);
        openModal('modalDelete');
    }

    document.getElementById('editKondisi').addEventListener('change', toggleBiayaPemeliharaan);

    function toggleBiayaPemeliharaan() {
        const kondisi = document.getElementById('editKondisi').value;
        const biayaGroup = document.getElementById('biayaPemeliharaanGroup');
        const descriptionGroup = document.getElementById('descriptionGroup');
        const tanggalRusakGroup = document.getElementById('tanggalRusakGroup');
        const maintenanceDescriptionGroup = document.getElementById('maintenanceDescriptionGroup');
        const tindakanGroup = document.getElementById('tindakanGroup');
        const keteranganGroup = document.getElementById('keteranganGroup');

        // Reset all fields
        descriptionGroup.style.display = 'none';
        tanggalRusakGroup.style.display = 'none';
        maintenanceDescriptionGroup.style.display = 'none';
        tindakanGroup.style.display = 'none';
        biayaGroup.style.display = 'none';
        keteranganGroup.style.display = 'none';
        
        document.getElementById('editDeskripsiKerusakan').required = false;
        document.getElementById('editDeskripsiPemeliharaan').required = false;
        document.getElementById('editTindakan').required = false;
        document.getElementById('editBiayaPemeliharaan').required = false;
        document.getElementById('editKeterangan').required = false;

        if (kondisi === 'rusak') {
            descriptionGroup.style.display = 'block';
            tanggalRusakGroup.style.display = 'block';
            document.getElementById('editDeskripsiKerusakan').required = true;
        } else if (kondisi === 'pemeliharaan' || kondisi === 'sudah diperbaiki') {
            maintenanceDescriptionGroup.style.display = 'block';
            tindakanGroup.style.display = 'block';
            biayaGroup.style.display = 'block';
            keteranganGroup.style.display = 'block';
            document.getElementById('editDeskripsiPemeliharaan').required = true;
            document.getElementById('editTindakan').required = true;
            document.getElementById('editBiayaPemeliharaan').required = true;
            document.getElementById('editKeterangan').required = true;
        }
    }

    // Apply filter search/tahun/bulan/tanggal
    function applyFilter() {
        const search = document.getElementById('search').value;
        const tahun = document.getElementById('tahun').value;
        const bulan = document.getElementById('bulan').value;
        const tanggal = document.getElementById('tanggal').value;
        const kondisi = document.getElementById('kondisi').value;
        let url = "{{ route('admin.data-aset.index') }}";
        const params = [];
        if (search) params.push('search=' + encodeURIComponent(search));
        if (tahun) params.push('tahun=' + tahun);
        if (bulan) params.push('bulan=' + bulan);
        if (tanggal) params.push('tanggal=' + tanggal);
        if (kondisi) params.push('kondisi=' + kondisi);
        if (params.length > 0) {
            url += '?' + params.join('&');
        }
        window.location.href = url;
    }

    @if (session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        confirmButtonText: 'OK'
    });
    @endif

    @if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: 'Ada kesalahan dalam input.',
        confirmButtonText: 'OK'
    });
    @endif
</script>
@endsection
