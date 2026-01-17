@extends('layouts.app')

@section('title', 'Pemeliharaan Aset')
@section('page_title', 'Pemeliharaan Aset Asrama')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h1>Pemeliharaan Aset</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola aset yang sedang dalam proses pemeliharaan.</p>

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-tools mr-2"></i>
            Daftar Aset Pemeliharaan
        </h3>
    </div>
    <div class="table-container">
        <table class="styled-table compact-table">
                <thead>
                    <tr>
                        <th>Kode Asset</th>
                        <th>Nama Asset</th>
                        <th>Harga Asset</th>
                        <th>Biaya Pemeliharaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                    <tr>
                        <td><span class="badge badge-secondary">{{ $asset->kode_aset ?? '-' }}</span></td>
                        <td>{{ $asset->nama_asset }}</td>
                        <td><span class="price-text">Rp {{ number_format($asset->harga_satuan ?? 0, 0, ',', '.') }}</span></td>
                        <td><span class="price-text">Rp {{ number_format($asset->biaya_pemeliharaan ?? 0, 0, ',', '.') }}</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-detail" onclick="showDetail({{ $asset->id }})" title="Detail">
                                    <i class="ri-eye-line"></i>
                                </button>
                                <button class="btn-action btn-edit" onclick="editAsset({{ $asset->id }})" title="Edit Biaya">
                                    <i class="ri-edit-2-line"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center empty-state">
                            <i class="fas fa-tools"></i>
                            <span>Belum ada aset yang sedang dalam pemeliharaan.</span>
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

<!-- Modal Detail Asset -->
<div id="modalDetail" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white; border: none;">
            <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-eye-line"></i>
                Detail Asset Pemeliharaan
            </h3>
            <button type="button" class="close-btn" onclick="closeModal('modalDetail')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <div class="modal-body" id="detailContent">
            <div class="loading-spinner" style="text-align: center; padding: 40px;">
                <i class="ri-loader-4-line" style="font-size: 32px; animation: spin 1s linear infinite;"></i>
                <p>Memuat data...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Biaya Pemeliharaan -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none;">
            <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-edit-2-line"></i>
                Edit Biaya Pemeliharaan
            </h3>
            <button type="button" class="close-btn" onclick="closeModal('modalEdit')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editAssetId">
            <div class="modal-body">
                <div class="field-group">
                    <label>Biaya Pemeliharaan (Rp)</label>
                    <input type="number" name="biaya_pemeliharaan" id="editBiayaPemeliharaan" min="0" step="0.01" required class="form-control">
                </div>
                <div class="field-group" style="margin-bottom: 0;">
                    <label>Status Akhir</label>
                    <select name="kondisi" id="editKondisi" required class="form-control">
                        <option value="rusak">Tidak jadi diperbaiki (kembali ke rusak)</option>
                        <option value="sudah diperbaiki">Sudah diperbaiki</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEdit')" title="Batal">
                    <i class="ri-close-line"></i>
                    <span>Batal</span>
                </button>
                <button type="submit" class="btn-primary" title="Simpan">
                    <i class="ri-save-line"></i>
                    <span>Simpan</span>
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
    width: 90px;
    min-width: 90px;
    max-width: 90px;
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
        grid-template-columns: repeat(2, 36px);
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
    .field-group textarea,
    .field-group select {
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
    .field-group textarea:focus,
    .field-group select:focus {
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

    .badge-secondary {
        background: #e5e7eb;
        color: #374151;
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
        } else if (id === 'modalDetail') {
            document.getElementById('detailContent').innerHTML = '';
        }
    }

    function showDetail(id) {
        openModal('modalDetail');
        document.getElementById('detailContent').innerHTML = '<div class="loading-spinner" style="text-align: center; padding: 40px;"><i class="ri-loader-4-line" style="font-size: 32px; animation: spin 1s linear infinite;"></i><p>Memuat data...</p></div>';

        fetch(`/admin/data-aset/${id}`)
            .then(response => response.json())
            .then(asset => {
                let kondisiBadge = '';
                if (asset.kondisi === 'baik') {
                    kondisiBadge = '<span class="badge badge-success">Baik</span>';
                } else if (asset.kondisi === 'rusak') {
                    kondisiBadge = '<span class="badge badge-danger">Rusak</span>';
                } else if (asset.kondisi === 'pemeliharaan') {
                    kondisiBadge = '<span class="badge badge-warning">Pemeliharaan</span>';
                } else if (asset.kondisi === 'sudah diperbaiki') {
                    kondisiBadge = '<span class="badge badge-success">Sudah Diperbaiki</span>';
                } else {
                    kondisiBadge = '<span class="badge">' + (asset.kondisi || '-') + '</span>';
                }

                const html = `
                <div class="asset-detail-card">
                    <div class="detail-header" style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); margin: -25px -25px 20px -25px; padding: 20px;">
                        <h3 class="detail-title" style="color:white; margin:0 0 8px 0;">${asset.nama_asset}</h3>
                        <p class="detail-subtitle" style="color: rgba(255,255,255,.9); margin:0;">Kode: ${asset.kode_aset || '-'}</p>
                    </div>
                    <div class="detail-sections" style="display:grid; gap:20px;">
                        <div class="detail-section" style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
                            <h4 class="section-title" style="font-size:12px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin:0 0 12px 0; padding-bottom:8px; border-bottom:2px solid #e5e7eb;">Informasi Dasar</h4>
                            <div class="detail-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Kode Asset</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.kode_aset || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Nama Asset</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.nama_asset || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Harga Satuan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">Rp ${new Intl.NumberFormat('id-ID').format(asset.harga_satuan || 0)}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Kondisi</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${kondisiBadge}</span></div>
                                <div class="detail-item" style="grid-column: 1 / -1;"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Deskripsi</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.deskripsi || '-'}</span></div>
                            </div>
                        </div>

                        <div class="detail-section" style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
                            <h4 class="section-title" style="font-size:12px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin:0 0 12px 0; padding-bottom:8px; border-bottom:2px solid #e5e7eb;">Informasi Pengadaan</h4>
                            <div class="detail-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Pengajuan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_pengajuan || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Disetujui</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_disetujui || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Pengadaan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_pengadaan || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Status</span><span class="detail-value" style="color:#1f2937; font-size:14px;"><span class="badge badge-success">${asset.status || '-'}</span></span></div>
                            </div>
                        </div>

                        ${asset.kondisi === 'rusak' || asset.deskripsi_kerusakan || asset.tanggal_rusak ? `
                        <div class="detail-section" style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
                            <h4 class="section-title" style="font-size:12px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin:0 0 12px 0; padding-bottom:8px; border-bottom:2px solid #e5e7eb;">Informasi Kerusakan</h4>
                            <div class="detail-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Rusak</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_rusak || '-'}</span></div>
                                <div class="detail-item" style="grid-column: 1 / -1;"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Deskripsi Kerusakan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.deskripsi_kerusakan || '-'}</span></div>
                            </div>
                        </div>` : ''}

                        ${asset.kondisi === 'pemeliharaan' || asset.kondisi === 'sudah diperbaiki' || asset.deskripsi_pemeliharaan || asset.biaya_pemeliharaan ? `
                        <div class="detail-section" style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
                            <h4 class="section-title" style="font-size:12px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin:0 0 12px 0; padding-bottom:8px; border-bottom:2px solid #e5e7eb;">Informasi Pemeliharaan</h4>
                            <div class="detail-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Biaya Pemeliharaan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">Rp ${new Intl.NumberFormat('id-ID').format(asset.biaya_pemeliharaan || 0)}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Mulai</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_mulai_perbaikan || '-'}</span></div>
                                <div class="detail-item"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tanggal Selesai</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tanggal_selesai_perbaikan || '-'}</span></div>
                                <div class="detail-item" style="grid-column: 1 / -1;"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Deskripsi Pemeliharaan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.deskripsi_pemeliharaan || '-'}</span></div>
                                <div class="detail-item" style="grid-column: 1 / -1;"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Tindakan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.tindakan || '-'}</span></div>
                                <div class="detail-item" style="grid-column: 1 / -1;"><span class="detail-label" style="font-weight:600; color:#374151; font-size:12px;">Keterangan</span><span class="detail-value" style="color:#1f2937; font-size:14px;">${asset.keterangan || '-'}</span></div>
                            </div>
                        </div>` : ''}
                    </div>
                </div>`;

                document.getElementById('detailContent').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('detailContent').innerHTML = '<div style="text-align: center; padding: 40px; color: #ef4444;"><i class="ri-error-warning-line" style="font-size: 32px;"></i><p>Gagal memuat data</p></div>';
        });
    }

    function editAsset(id) {
        fetch(`{{ route('admin.pemeliharaan.edit', ':id') }}`.replace(':id', id))
            .then(response => response.json())
            .then(data => {
                document.getElementById('editAssetId').value = data.id;
                document.getElementById('editBiayaPemeliharaan').value = data.biaya_pemeliharaan || '';
                document.getElementById('formEdit').action = `{{ route('admin.pemeliharaan.update', ':id') }}`.replace(':id', id);
                openModal('modalEdit');
            })
            .catch(error => {
                console.error('Error fetching asset data:', error);
                alert('Gagal memuat data aset untuk edit.');
            });
    }

    window.onclick = function(event) {
        const modalDetail = document.getElementById('modalDetail');
        const modalEdit = document.getElementById('modalEdit');
        if (event.target == modalDetail) {
            closeModal('modalDetail');
        }
        if (event.target == modalEdit) {
            closeModal('modalEdit');
        }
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
