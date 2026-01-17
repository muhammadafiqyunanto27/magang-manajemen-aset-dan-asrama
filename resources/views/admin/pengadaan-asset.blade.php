@extends('layouts.app')

@section('title', 'Pengadaan Asset')
@section('page_title', 'Pengadaan Asset Pengajuan')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h1>Pengajuan Asset</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola pengajuan asset asrama.</p>

<!-- Filter Toolbar -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Data Pengajuan Asset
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

            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Tambah Pengajuan -->
                <button class="btn btn-success" onclick="openModal('modalAdd')" title="Tambah Pengajuan">
                    <i class="ri-add-line"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Total Card -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-coins mr-2"></i>
            Ringkasan Total Pengajuan
        </h3>
    </div>
    <div style="padding: 20px;">
        <div class="d-flex align-items-center" style="gap: 24px; flex-wrap: wrap;">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="filter-label">Status Filter:</span>
                <span class="code-badge">{{ ($search||$tahun||$bulan||$tanggal) ? 'Filter aktif' : 'Semua' }}</span>
            </div>
            <div class="d-flex" style="gap: 24px; flex-wrap: wrap;">
                <div>
                    <div class="badge badge-success" style="margin-bottom:4px;">Pengajuan</div>
                    <div class="price-text">Rp {{ number_format($totalPengajuan ?? 0, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="badge badge-danger" style="margin-bottom:4px;">Ditolak</div>
                    <div class="price-text" style="color:#b91c1c;">Rp {{ number_format($totalDitolak ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-check-circle mr-2"></i>
            Daftar Pengajuan Asset Menunggu Persetujuan
        </h3>
    </div>
    <div class="table-container">
        <table class="styled-table compact-table">
            <thead>
                <tr>
                    <th>Nama Asset</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Harga Asset</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assets as $asset)
                <tr>
                    <td>{{ $asset->nama_asset }}</td>
                    <td>{{ $asset->tanggal_pengajuan ? $asset->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
                    <td><span class="price-text">Rp {{ number_format($asset->harga_satuan, 0, ',', '.') }}</span></td>
                    <td>
                        <span class="badge badge-warning">
                            {{ ucfirst($asset->status) }}
                        </span>
                    </td>
                    <td>
<div class="action-buttons">
    @if($asset->status == 'ditolak')
        <button class="btn-edit-small" onclick="editAsset({{ $asset->id }})" title="Edit">
            <i class="ri-edit-2-line"></i>
        </button>
        <form action="{{ route('admin.pengadaan-asset.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pengajuan ini?')" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete-small" title="Hapus">
                <i class="ri-delete-bin-6-line"></i>
            </button>
        </form>
        <form action="{{ route('admin.pengadaan-asset.ajukanLagi', $asset->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-return-small" title="Ajukan Lagi">
                <i class="ri-refresh-line"></i>
            </button>
        </form>
    @else
        <button class="btn-edit-small" onclick="editAsset({{ $asset->id }})" title="Edit">
            <i class="ri-edit-2-line"></i>
        </button>
        <form action="{{ route('admin.pengadaan-asset.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pengajuan ini?')" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete-small" title="Hapus">
                <i class="ri-delete-bin-6-line"></i>
            </button>
        </form>
    @endif
</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center empty-state">
                        <i class="fas fa-check-circle"></i>
                        <span>Belum ada asset yang perlu disetujui.</span>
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

<!-- Modal Add/Edit Asset -->
<div id="modalAdd" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Tambah Pengajuan Asset</h3>
            <span class="close-btn" onclick="closeModal('modalAdd')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="formAsset" method="POST" action="{{ route('admin.pengadaan-asset.store') }}">
                @csrf
                <input type="hidden" name="_method" id="method" value="POST">
                <input type="hidden" name="id" id="assetId">
                <div class="field-group">
                    <label>Kode Aset</label>
                    <input type="text" name="kode_aset" id="kode_aset" required>
                </div>
                <div class="field-group">
                    <label>Nama Asset</label>
                    <input type="text" name="nama_asset" id="nama_asset" required>
                </div>
                <div class="field-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Deskripsi asset (opsional)"></textarea>
                </div>
                <div class="field-group">
                    <label>Harga Asset (Rp)</label>
                    <input type="text" name="harga_satuan" id="harga_satuan" pattern="[0-9]*" inputmode="numeric" required>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="submit" form="formAsset" class="btn-primary">Simpan</button>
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

.compact-table th:nth-child(5),
.compact-table td:nth-child(5) {
    width: 88px;
    max-width: 88px;
    white-space: nowrap;
    padding-left: 2px;
    padding-right: 2px;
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
        grid-template-columns: repeat(2, 1fr);
        gap: 4px;
        justify-items: center;
        align-items: center;
    }

.btn-edit-small,
.btn-delete-small,
.btn-return-small {
    width: 36px;
    height: 26px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px; /* icon size */
    padding: 0;
    transition: all 0.2s ease;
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
    // Modal open/close helpers
    function openModal(id) {
        document.getElementById(id).style.display = 'block';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
        // Reset form
        document.getElementById('formAsset').reset();
        document.getElementById('method').value = 'POST';
        document.getElementById('assetId').value = '';
        document.getElementById('modalTitle').textContent = 'Tambah Pengajuan Asset';
        document.getElementById('formAsset').action = '{{ route("admin.pengadaan-asset.store") }}';
    }

    // Edit asset function
    function editAsset(id) {
        fetch(`{{ route('admin.pengadaan-asset.edit', ':id') }}`.replace(':id', id))
            .then(response => response.json())
            .then(data => {
                document.getElementById('kode_aset').value = data.kode_aset;
                document.getElementById('nama_asset').value = data.nama_asset;
                document.getElementById('deskripsi').value = data.deskripsi || '';
                // Normalize harga to integer string (remove trailing decimals)
                try {
                    const hargaNum = Number(data.harga_satuan);
                    document.getElementById('harga_satuan').value = Number.isFinite(hargaNum)
                        ? Math.round(hargaNum).toString()
                        : (data.harga_satuan || '').toString().replace(/\D/g, '');
                } catch (e) {
                    document.getElementById('harga_satuan').value = (data.harga_satuan || '').toString().replace(/\D/g, '');
                }
                document.getElementById('assetId').value = data.id;
                document.getElementById('method').value = 'PUT';
                document.getElementById('modalTitle').textContent = 'Edit Pengajuan Asset';
                document.getElementById('formAsset').action = `{{ route('admin.pengadaan-asset.update', ':id') }}`.replace(':id', id);
                openModal('modalAdd');
            })
            .catch(error => {
                console.error('Error fetching asset data:', error);
                alert('Gagal memuat data asset untuk edit.');
            });
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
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

    // Apply filter search/tahun/bulan/tanggal
    function applyFilter() {
        const search = document.getElementById('search').value;
        const tahun = document.getElementById('tahun').value;
        const bulan = document.getElementById('bulan').value;
        const tanggal = document.getElementById('tanggal').value;
        let url = "{{ route('admin.pengadaan-asset.index') }}";
        const params = [];
        if (search) params.push('search=' + encodeURIComponent(search));
        if (tahun) params.push('tahun=' + tahun);
        if (bulan) params.push('bulan=' + bulan);
        if (tanggal) params.push('tanggal=' + tanggal);
        if (params.length > 0) {
            url += '?' + params.join('&');
        }
        window.location.href = url;
    }
</script>
@endsection
