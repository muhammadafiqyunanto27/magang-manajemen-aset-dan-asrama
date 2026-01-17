@extends('layouts.app')

@section('title', 'Persetujuan Asset')
@section('page_title', 'Persetujuan Asset Pengajuan')

@section('content')
<!-- Header -->
<div class="header-toolbar">
    <h1>Persetujuan Asset</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola persetujuan pengajuan asset asrama.</p>

<!-- Filter Toolbar -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Data Persetujuan Asset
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
        </div>
    </div>
</div>

    <!-- Ringkasan Total Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-coins mr-2"></i>
                Ringkasan Total Persetujuan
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
                            <button type="button" class="btn-info" title="Detail" onclick="showDetail({{ $asset->id }})">
                                <i class="ri-eye-line"></i>
                            </button>
                            @if($asset->status == 'pengajuan')
                                <form action="{{ route('admin.persetujuan-asset.approve', $asset->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-info" title="Setujui">
                                        <i class="ri-check-line"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.persetujuan-asset.reject', $asset->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-danger" title="Tolak">
                                        <i class="ri-close-line"></i>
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

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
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

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }
    }

    @media (max-width: 480px) {
        .toolbar-content {
            gap: 8px;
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

    // Apply filter search/tahun/bulan/tanggal
    function applyFilter() {
        const search = document.getElementById('search').value;
        const tahun = document.getElementById('tahun').value;
        const bulan = document.getElementById('bulan').value;
        const tanggal = document.getElementById('tanggal').value;
        let url = "{{ route('admin.persetujuan-asset.index') }}";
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

    function showDetail(id) {
        // Create and show modal
        const existing = document.getElementById('modalDetail');
        if (!existing) {
            const modal = document.createElement('div');
            modal.id = 'modalDetail';
            modal.className = 'modal';
            modal.innerHTML = `
            <div class="modal-content" style="max-width: 800px;">
                <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); color: white; border: none;">
                    <h2 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                        <i class="ri-eye-line"></i>
                        Detail Asset Pengajuan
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
            </div>`;
            document.body.appendChild(modal);
        }
        document.getElementById('modalDetail').style.display = 'block';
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
                        <h3 class="detail-title" style="color:white; margin:0 0 8px 0;">${asset.nama_asset || '-'}</h3>
                        <p class="detail-subtitle" style="color: rgba(255,255,255,.9); margin:0;">Kode: ${asset.kode_aset || '-'}</p>
                    </div>
                    <div class="detail-section" style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
                        <h4 class="section-title" style="font-size:12px; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.5px; margin:0 0 12px 0; padding-bottom:8px; border-bottom:2px solid #e5e7eb;">Informasi Pengajuan</h4>
                        <div class="detail-grid" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
                            <div class="detail-item"><span class="detail-label">Nama Asset</span><span class="detail-value">${asset.nama_asset || '-'}</span></div>
                            <div class="detail-item"><span class="detail-label">Kode Asset</span><span class="detail-value">${asset.kode_aset || '-'}</span></div>
                            <div class="detail-item"><span class="detail-label">Harga Asset</span><span class="detail-value">Rp ${new Intl.NumberFormat('id-ID').format(asset.harga_satuan || 0)}</span></div>
                            <div class="detail-item"><span class="detail-label">Tanggal Diajukan</span><span class="detail-value">${asset.tanggal_pengajuan || '-'}</span></div>
                            <div class="detail-item full-width"><span class="detail-label">Deskripsi Asset</span><span class="detail-value">${asset.deskripsi || '-'}</span></div>
                        </div>
                    </div>
                </div>`;

                document.getElementById('detailContent').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('detailContent').innerHTML = '<div style="text-align: center; padding: 40px; color: #ef4444;"><i class="ri-error-warning-line" style="font-size: 32px;"></i><p>Gagal memuat data</p></div>';
        });
    }

    function closeDetailModal() {
        const modal = document.getElementById('modalDetail');
        if (modal) modal.style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('modalDetail');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

        // Modal styles for scrollable content
        const styleEl = document.createElement('style');
        styleEl.textContent = `
            .modal { display:none; position:fixed; z-index:1050; left:0; top:0; width:100%; height:100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px); }
            .modal-content { background:#fff; margin:5% auto; padding:0; border-radius:12px; width:90%; max-width:800px; box-shadow:0 25px 50px -12px rgba(0,0,0,.25); }
            .modal-header { padding:20px 25px; border-bottom:1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center; }
            .modal-body { padding:25px; max-height:60vh; overflow-y:auto; }
            .close-btn { background:none; border:none; font-size:24px; cursor:pointer; color:#fff; padding:0; width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:6px; }
            @media (max-width: 768px) { .modal-content { width:95%; margin:10% auto; } .modal-body { max-height:70vh; } }
        `;
        document.head.appendChild(styleEl);
</script>
@endsection
