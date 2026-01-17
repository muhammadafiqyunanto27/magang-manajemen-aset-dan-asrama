@extends('layouts.app')

@section('title', 'Aset Dihapus')
@section('page_title', 'Aset Dihapus Asrama')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h1>Aset Dihapus</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola aset yang telah dihapus dan pulihkan jika diperlukan.</p>

<!-- Filter Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header" style="display:flex; align-items:center; justify-content:space-between;">
        <h3 class="card-title">
            <i class="ri-filter-3-line" style="margin-right:8px;"></i>
            Filter Aset Dihapus
        </h3>
    </div>
    <div class="card-body" style="padding: 16px 20px;">
        <form method="GET" action="{{ route('admin.aset-dihapus.index') }}">
            <div class="filter-row" style="grid-template-columns: 2fr 1fr 1fr; gap: 12px; align-items: end;">
                <div class="input-with-button">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama asset..." value="{{ $search ?? '' }}" />
                    <button class="btn btn-primary" type="submit" title="Cari" style="height: 38px;">
                        <i class="ri-search-line"></i>
                    </button>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Bulan & Tahun</label>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                        <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="{{ $tahun ?? '' }}" min="2000" max="2100" style="height: 38px;">
                        <input type="number" name="bulan" class="form-control" placeholder="Bulan" value="{{ $bulan ?? '' }}" min="1" max="12" style="height: 38px;">
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Data Table Card -->
<div class="card">
    <div class="card-header" style="display:flex; align-items:center; justify-content:space-between;">
        <h3 class="card-title">
            <i class="fas fa-trash-alt mr-2"></i>
            Daftar Aset Dihapus
        </h3>
        <div>
            <button class="btn btn-danger" type="button" onclick="bulkDeleteConfirm()" title="Hapus Permanen (Filter)" style="height: 38px;">
                <i class="ri-delete-bin-6-line"></i>
                <span style="margin-left:6px;">Hapus Permanen (Filter)</span>
            </button>
        </div>
    </div>
    <div class="card-body" style="padding: 12px 20px;">
        <div class="table-container">
        <table class="styled-table compact-table">
                <thead>
                    <tr>
                        <th>Nama Asset</th>
                        <th class="kode-column">Kode Asset</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Harga Asset</th>
                        <th>Kondisi</th>
                        <th>Biaya Pemeliharaan</th>
                        <th>Alasan Hapus</th>
                        <th>Dihapus Pada</th>
                        <th class="action-column">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $asset)
                    <tr>
                        <td>{{ $asset->nama_asset }}</td>
                        <td>{{ $asset->kode_aset ?? '-' }}</td>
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
                        <td>{{ $asset->alasan_hapus ?? '-' }}</td>
                        <td>{{ $asset->deleted_at ? $asset->deleted_at->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <button type="button" class="btn-detail-small" onclick="showDetail({{ $asset->id }})" title="Detail">
                                    <i class="ri-eye-line"></i>
                                </button>
                                <form method="POST" action="{{ url('/admin/data-aset/restore/'.$asset->id) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-return-small" title="Pulihkan">
                                        <i class="ri-refresh-line"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.aset-dihapus.force', $asset->id) }}" style="display:inline;" onsubmit="return confirm('Hapus permanen aset ini? Tindakan tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-small" title="Hapus Permanen">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center empty-state">
                            <i class="fas fa-trash-alt"></i>
                            <span>Belum ada aset yang dihapus.</span>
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

<!-- Detail Modal -->
<div id="modalDetail" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none;">
            <h2 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-delete-bin-6-line"></i>
                Detail Aset Dihapus
            </h2>
            <button type="button" class="close-btn" onclick="closeDetailModal()" style="color: white;">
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

@endsection

@section('styles')
<style>
    /* Compact Tables */
    .compact-table {
        font-size: 13px;
    }

.compact-table th,
.compact-table td {
    padding: 6px 6px;
    vertical-align: middle;
}

.compact-table th:last-child,
.compact-table td:last-child {
    width: 88px;
    white-space: nowrap;
    padding-left: 1px;
    padding-right: 1px;
    text-align: center;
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
    }

.btn-detail-small,
.btn-edit-small,
.btn-delete-small,
.btn-return-small {
    width: 36px !important;
    height: 28px !important;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px !important;
    padding: 0;
    transition: all 0.2s ease;
    text-align: center;
}

    .btn-detail-small {
        background: #06b6d4;
        color: white;
    }

    .btn-detail-small:hover {
        background: #0891b2;
    }

    .btn-edit-small {
        background: #f59e0b;
        color: white;
    }

    .btn-edit-small:hover {
        background: #d97706;
    }

    .btn-delete-small {
        background: #ef4444;
        color: white;
    }

    .btn-delete-small:hover {
        background: #dc2626;
    }

    .btn-return-small {
        background: #10b981;
        color: white;
    }

    .btn-return-small:hover {
        background: #059669;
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

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .asset-detail-card {
        background: white;
    }

    .detail-header {
        padding: 20px;
        margin: -25px -25px 20px -25px;
    }

    .detail-title {
        font-size: 24px;
        font-weight: 700;
        color: white;
        margin: 0 0 8px 0;
    }

    .detail-subtitle {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.9);
        margin: 0;
    }

    .detail-sections {
        display: grid;
        gap: 20px;
    }

    .detail-section {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        transition: all 0.2s ease;
    }

    .detail-section:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .section-title {
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0 0 12px 0;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
    }

    .badge-info {
        background: #dbeafe;
        color: #1e40af;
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

    function showDetail(id) {
        const modal = document.getElementById('modalDetail');
        const detailContent = document.getElementById('detailContent');
        
        modal.style.display = 'block';
        detailContent.innerHTML = '<div class="loading-spinner" style="text-align: center; padding: 40px;"><i class="ri-loader-4-line" style="font-size: 32px; animation: spin 1s linear infinite;"></i><p>Memuat data...</p></div>';
        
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
                    kondisiBadge = '<span class="badge badge-info">Sudah Diperbaiki</span>';
                } else {
                    kondisiBadge = '<span class="badge badge-secondary">' + (asset.kondisi || '-') + '</span>';
                }

                detailContent.innerHTML = `
                    <div class="asset-detail-card">
                        <div class="detail-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                            <h3 class="detail-title">${asset.nama_asset}</h3>
                            <p class="detail-subtitle">Kode: ${asset.kode_aset || '-'}</p>
                        </div>
                        
                        <div class="detail-sections">
                            <div class="detail-section">
                                <h4 class="section-title">Informasi Dasar</h4>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Kode Aset</span>
                                        <span class="detail-value">${asset.kode_aset || '-'}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Tanggal Pengadaan</span>
                                        <span class="detail-value">${asset.tanggal_pengadaan || '-'}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Harga Satuan</span>
                                        <span class="detail-value">Rp ${new Intl.NumberFormat('id-ID').format(asset.harga_satuan || 0)}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Kondisi</span>
                                        <span class="detail-value">${kondisiBadge}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Deskripsi</span>
                                        <span class="detail-value">${asset.deskripsi || '-'}</span>
                                    </div>
                                </div>
                            </div>

                            ${asset.kondisi === 'rusak' || asset.deskripsi_kerusakan || asset.tanggal_rusak ? `
                            <div class="detail-section">
                                <h4 class="section-title">Informasi Kerusakan</h4>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Tanggal Rusak</span>
                                        <span class="detail-value">${asset.tanggal_rusak || '-'}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Deskripsi Kerusakan</span>
                                        <span class="detail-value">${asset.deskripsi_kerusakan || '-'}</span>
                                    </div>
                                </div>
                            </div>
                            ` : ''}

                            ${asset.kondisi === 'pemeliharaan' || asset.kondisi === 'sudah diperbaiki' || asset.deskripsi_pemeliharaan || asset.biaya_pemeliharaan ? `
                            <div class="detail-section">
                                <h4 class="section-title">Informasi Pemeliharaan</h4>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Biaya Pemeliharaan</span>
                                        <span class="detail-value">Rp ${new Intl.NumberFormat('id-ID').format(asset.biaya_pemeliharaan || 0)}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Tanggal Mulai</span>
                                        <span class="detail-value">${asset.tanggal_mulai_perbaikan || '-'}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Tanggal Selesai</span>
                                        <span class="detail-value">${asset.tanggal_selesai_perbaikan || '-'}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Deskripsi Pemeliharaan</span>
                                        <span class="detail-value">${asset.deskripsi_pemeliharaan || '-'}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Tindakan</span>
                                        <span class="detail-value">${asset.tindakan || '-'}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Keterangan</span>
                                        <span class="detail-value">${asset.keterangan || '-'}</span>
                                    </div>
                                </div>
                            </div>
                            ` : ''}

                            <div class="detail-section">
                                <h4 class="section-title">Informasi Penghapusan</h4>
                                <div class="detail-grid">
                                    <div class="detail-item">
                                        <span class="detail-label">Dihapus Pada</span>
                                        <span class="detail-value">${asset.deleted_at || '-'}</span>
                                    </div>
                                    <div class="detail-item full-width">
                                        <span class="detail-label">Alasan Hapus</span>
                                        <span class="detail-value">${asset.alasan_hapus || '-'}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            })
            .catch(error => {
                console.error('Error:', error);
                detailContent.innerHTML = '<div style="text-align: center; padding: 40px; color: #ef4444;"><i class="ri-error-warning-line" style="font-size: 32px;"></i><p>Gagal memuat data</p></div>';
            });
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('modalDetail');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    function bulkDeleteConfirm() {
        Swal.fire({
            title: 'Hapus permanen semua aset sesuai filter?',
            text: 'Tindakan tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus semuanya',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.aset-dihapus.force.bulk') }}';

                // CSRF
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);

                // Method DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                // Preserve current filters from URL
                const params = new URLSearchParams(window.location.search);
                params.forEach((value, key) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endsection
