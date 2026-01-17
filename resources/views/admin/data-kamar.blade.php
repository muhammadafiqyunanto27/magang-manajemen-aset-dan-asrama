@extends('layouts.app')

@section('title', 'Data Kamar dan Penghuni')
@section('page_title', 'Data Kamar dan Penghuni Asrama')

@section('content')

<!-- Header -->
<div class="header-toolbar">
    <h1>Data Kamar & Penghuni</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola data kamar dan penghuni asrama.</p>

<!-- Filter Toolbar -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Filter Data Kamar</h3>
    </div>
    <div style="padding: 20px;">
        <div class="toolbar-wrapper">
            <!-- Top Row: Search + Button + Period Filter -->
            <div class="top-row">
                <div class="search-wrapper">
                    <i class="ri-search-line search-icon"></i>
                    <input type="text" id="q" name="q" value="{{ $q ?? '' }}" class="form-control search-input" placeholder="Cari santri atau nama kamar...">
                </div>
                
                <button type="button" onclick="applySearchFilter()" class="btn-search" title="Cari">
                    <i class="ri-search-line"></i>
                    <span>Cari</span>
                </button>

                <div class="periode-inputs">
                    <input type="number" id="periode_start" name="periode_start" value="{{ $periode_start ?? date('Y') }}" class="form-control" placeholder="Tahun" onchange="applyPeriodeFilter()">
                    <span class="separator">-</span>
                    <input type="number" id="periode_end" name="periode_end" value="{{ $periode_end ?? date('Y') + 1 }}" class="form-control" placeholder="Tahun" onchange="applyPeriodeFilter()">
                </div>
            </div>

            <!-- Bottom Row: Actions -->
            <div class="bottom-row">
                <form id="resetForm" method="POST" action="{{ route('admin.data-kamar.reset') }}" class="inline-form">
                    @csrf
                    <input type="hidden" name="periode_start" value="{{ $periode_start ?? date('Y') }}">
                    <input type="hidden" name="periode_end" value="{{ $periode_end ?? date('Y') + 1 }}">
                    <button type="submit" class="btn-reset" onclick="return confirm('Yakin reset data kamar dan penghuni untuk periode {{ $periode_start ?? date('Y') }} - {{ $periode_end ?? date('Y') + 1 }}?')" title="Reset Periode">
                        <i class="ri-refresh-line"></i>
                        <span>Reset</span>
                    </button>
                </form>

                <button class="btn-add" onclick="openModal('modalStep1')" title="Tambah Data Kamar & Penghuni">
                    <i class="ri-add-line"></i>
                    <span>Tambah Kamar</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-bed mr-2"></i> Daftar Kamar & Penghuni</h3>
    </div>
    <div class="table-container">
        @forelse ($kamars as $kamar)
            @php
                $penghuni_list = App\Models\KamarPenghuni::getPenghuniByKamar($kamar->nama_kamar, $periode_start, $periode_end);
            @endphp

            <div class="kamar-block card mb-3">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="room-header">
                        <div style="display:inline-block; margin-right:10px;"><i class="fas fa-door-closed"></i></div>
                        <strong style="font-size:15px;">{{ $kamar->nama_kamar }}</strong>
                        <span style="margin-left:12px;" class="badge badge-info">Kapasitas: {{ $kamar->kapasitas }}</span>
                        <span style="margin-left:8px;" class="periode-badge">{{ $periode_start }}/{{ $periode_end }}</span>
                    </div>
                    <div class="room-actions action-buttons">
                        <a class="btn-action btn-detail" href="{{ route('admin.data-kamar.preview', ['nama_kamar' => $kamar->nama_kamar, 'periode_start' => $periode_start, 'periode_end' => $periode_end, 'q' => $q ?? null]) }}" title="Preview PDF" aria-label="Preview PDF">
                            <i class="ri-file-pdf-line"></i>
                        </a>
                        <button class="btn-action btn-edit" onclick="editKamar('{{ $kamar->nama_kamar }}', {{ $periode_start }}, {{ $periode_end }})" title="Edit Kamar" aria-label="Edit Kamar">
                            <i class="ri-edit-2-line"></i>
                        </button>
                        <form action="{{ route('admin.data-kamar.kamar.destroy') }}" method="POST" onsubmit="return confirm('Yakin hapus kamar {{ $kamar->nama_kamar }} dan semua penghuninya?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="nama_kamar" value="{{ $kamar->nama_kamar }}">
                            <input type="hidden" name="periode_start" value="{{ $periode_start }}">
                            <input type="hidden" name="periode_end" value="{{ $periode_end }}">
                            <button type="submit" class="btn-action btn-danger" title="Hapus Kamar" aria-label="Hapus Kamar">
                                <i class="ri-delete-bin-6-line"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-container" style="padding: 12px 20px;">
                    <table class="styled-table compact-table inner-table" style="width:100%; margin:0;">
                        <thead>
                            <tr>
                                <th>Nama Santri</th>
                                <th>Jabatan</th>
                                <th>Kelas</th>
                                <th>Asal Daerah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($penghuni_list->count() > 0)
                                @foreach ($penghuni_list as $penghuni)
                                    <tr>
                                        <td>
                                            {{ $penghuni->student->name }}
                                            <small style="color:#374151; margin-left:8px; font-weight:600;">({{ ucfirst($penghuni->status_jabatan ?? 'anggota') }})</small>
                                        </td>
                                        <td><span class="badge badge-secondary">{{ ucfirst($penghuni->status_jabatan ?? 'anggota') }}</span></td>
                                        <td><span class="badge badge-primary">{{ $penghuni->student->kelas ?? '-' }}</span></td>
                                        <td>{{ $penghuni->student->asal_daerah ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center" style="color: #6b7280; font-style: italic;">Belum ada penghuni</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center empty-state">
                <i class="fas fa-bed"></i>
                <div>Belum ada data kamar untuk periode ini.</div>
            </div>
        @endforelse
    </div>

    @if(isset($kamars) && method_exists($kamars, 'hasPages') && $kamars->hasPages())
    <div style="padding: 20px; border-top: 1px solid #e5e7eb;">
        {{ $kamars->links() }}
    </div>
    @endif
</div>

<!-- Modal Step 1 -->
<div id="modalStep1" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalStep1Title">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalStep1Title" class="modal-title">Step 1: Jumlah Kamar & Anggota per Kamar</h3>
            <button class="close-btn" aria-label="Tutup" onclick="closeModal('modalStep1')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formStep1" onsubmit="return nextStep1(event)">
                @csrf
                <div class="field-group">
                    <label>Periode Mulai (Tahun)</label>
                    <input type="number" id="periode_start_input" name="periode_start" min="2000" max="2100" value="{{ $periode_start ?? date('Y') }}" required>
                </div>
                <div class="field-group">
                    <label>Periode Akhir (Tahun)</label>
                    <input type="number" id="periode_end_input" name="periode_end" min="2000" max="2100" value="{{ $periode_end ?? date('Y') + 1 }}" required>
                </div>
                <div class="field-group">
                    <label>Jumlah Kamar</label>
                    <input type="number" id="jumlah_kamar" name="jumlah_kamar" min="1" required>
                </div>
                <div class="field-group">
                    <label>Jumlah Anggota per Kamar</label>
                    <input type="number" id="jumlah_anggota_per_kamar" name="jumlah_anggota_per_kamar" min="1" required>
                </div>
            </form>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-modal-secondary" onclick="closeModal('modalStep1')">
                <i class="ri-close-line"></i>
                <span>Batal</span>
            </button>
            <button type="submit" form="formStep1" class="btn-modal-primary">
                <span>Lanjut</span>
                <i class="ri-arrow-right-line"></i>
            </button>
        </div>
    </div>
</div>

<!-- Modal Step 2 -->
<div id="modalStep2" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalStep2Title">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalStep2Title" class="modal-title">Step 2: Nama Kamar</h3>
            <button class="close-btn" aria-label="Tutup" onclick="closeModal('modalStep2')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formStep2" onsubmit="return nextStep2(event)">
                <div id="namaKamarFields"></div>
            </form>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-modal-secondary" onclick="prevStep2()">
                <i class="ri-arrow-left-line"></i>
                <span>Kembali</span>
            </button>
            <button type="submit" form="formStep2" class="btn-modal-primary">
                <span>Lanjut</span>
                <i class="ri-arrow-right-line"></i>
            </button>
        </div>
    </div>
</div>

<!-- Modal Step 3 -->
<div id="modalStep3" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalStep3Title">
    <div class="modal-content modal-step3">
        <div class="modal-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none;">
            <h3 id="modalStep3Title" class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-group-line"></i>
                Step 3: Pilih Penghuni per Kamar
            </h3>
            <button class="close-btn" aria-label="Tutup" onclick="closeModal('modalStep3')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="formStep3" method="POST" action="{{ route('admin.data-kamar.store') }}">
                @csrf
                <input type="hidden" name="periode_start" id="final_periode_start">
                <input type="hidden" name="periode_end" id="final_periode_end">
                <input type="hidden" name="jumlah_kamar" id="final_jumlah_kamar">
                <input type="hidden" name="jumlah_anggota_per_kamar" id="final_jumlah_anggota_per_kamar">
                <div id="namaKamarHiddenFields"></div>
                <div id="anggotaFields"></div>
            </form>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-modal-secondary" onclick="prevStep3()">
                <i class="ri-arrow-left-line"></i>
                <span>Kembali</span>
            </button>
            <button type="submit" form="formStep3" class="btn-modal-success">
                <i class="ri-save-line"></i>
                <span>Simpan</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Edit Kamar -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none;">
            <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-edit-2-line"></i>
                Edit Kamar
            </h3>
            <button class="close-btn" onclick="closeModal('modalEdit')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="formEdit" method="POST" action="{{ route('admin.data-kamar.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="nama_kamar_lama" id="edit_nama_kamar_lama">
                <input type="hidden" name="periode_start" id="edit_periode_start">
                <input type="hidden" name="periode_end" id="edit_periode_end">
                <div class="field-group">
                    <label for="edit_nama_kamar_baru">Nama Kamar</label>
                    <input type="text" id="edit_nama_kamar_baru" name="nama_kamar_baru" required>
                </div>
                <div class="field-group">
                    <label for="edit_kapasitas">Kapasitas</label>
                    <input type="number" id="edit_kapasitas" name="kapasitas" min="1" required>
                </div>
                <div id="editAnggotaFields"></div>
            </form>
        </div>
        <div class="modal-actions">
            <button class="btn-modal-secondary" onclick="closeModal('modalEdit')">
                <i class="ri-close-line"></i>
                <span>Batal</span>
            </button>
            <button class="btn-modal-success" form="formEdit">
                <i class="ri-save-line"></i>
                <span>Simpan</span>
            </button>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Add Tom Select CSS for searchable selects */
    @import url('https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css');

    /* Compact Tables */
    .compact-table { font-size: 13px; }

    .compact-table th,
    .compact-table td {
        padding: 6px 6px;
        vertical-align: middle;
    }

    .compact-table th:nth-child(4),
    .compact-table td:nth-child(4) {
        width: fit-content;
        max-width: 90px;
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

    /* Empty State */
    .empty-state { padding: 30px; color: #6b7280; font-style: italic; text-align: center; }
    .empty-state i { display: block; font-size: 24px; margin-bottom: 8px; opacity: 0.3; }

    /* Card Header - More Compact */
    .card-header { background: linear-gradient(135deg, #f8fafc, #e2e8f0); border-bottom: 1px solid #e5e7eb; padding: 12px 20px; }
    .card-title { display: flex; align-items: center; color: #1f2937; font-size: 16px; font-weight: 600; margin: 0; }

    /* Toolbar Wrapper */
    .toolbar-wrapper {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .top-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bottom-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .periode-inputs {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .periode-inputs .form-control {
        width: 100px;
        padding: 10px 12px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    .periode-inputs .separator {
        color: #6b7280;
        font-weight: 600;
        font-size: 14px;
    }

    .search-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-icon {
        position: absolute;
        left: 12px;
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
    }

    .search-input {
        padding: 10px 12px 10px 40px !important;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        width: 320px;
        transition: all 0.2s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-search {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        white-space: nowrap;
    }

    .btn-reset:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        white-space: nowrap;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .inline-form {
        display: inline-block;
        margin: 0;
    }

    /* Card Body - compact */
    .card { margin-bottom: 20px; }
    .table-container { max-height: 400px; overflow-y: auto; }

    /* Action Buttons */
    .action-buttons { display: flex; gap: 4px; flex-wrap: wrap; }

    /* Icon-only action buttons (consistent sizing) */
    .action-buttons {
        display: grid;
        grid-template-columns: repeat(3, 36px);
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
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        flex-shrink: 0;
        color: #fff;
    }
    .btn-action:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
    .btn-action i { font-size: 16px !important; }
    .btn-detail { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .btn-edit { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .btn-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }

    /* Primary buttons (toolbar) */
    .btn-primary { display:inline-flex; align-items:center; gap:8px; padding:12px 24px; border-radius:10px; background:linear-gradient(135deg,#3b82f6,#1d4ed8); color:white; }

    /* Modal styling (Add / Edit modals) */
    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        inset: 0; /* top/right/bottom/left */
        background-color: rgba(0,0,0,0.5);
        backdrop-filter: blur(4px);
        padding: 24px;
        box-sizing: border-box;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
    }

    .modal-content {
        background: linear-gradient(180deg, #ffffff 0%, #fbfbff 100%);
        border-radius: 14px;
        width: 100%;
        max-width: 820px;
        box-shadow: 0 20px 40px rgba(2,6,23,0.18), 0 2px 6px rgba(2,6,23,0.06);
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 80px);
        overflow: hidden;
        border: 1px solid rgba(15,23,42,0.06);
    }

    .modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: transparent;
    }

    .modal-title { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0; }

    .modal-body {
        padding: 20px 26px;
        overflow-y: auto;
        max-height: calc(100vh - 220px);
    }

    .modal-actions {
        padding: 18px 24px;
        border-top: 1px solid #eef2f7;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f9fafb;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #6b7280;
        padding: 6px;
        border-radius: 8px;
        transition: color 0.15s, background 0.15s, transform 0.08s;
    }

    .close-btn:hover { color: #111827; background: #f3f4f6; transform: translateY(-1px); }

    /* Modal Button Styles */
    .btn-modal-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-modal-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
    }

    .btn-modal-success {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-modal-success:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
    }

    .btn-modal-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        border: 2px solid #e5e7eb;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        color: #6b7280;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .btn-modal-secondary:hover {
        background: #f9fafb;
        border-color: #d1d5db;
        color: #374151;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Form fields inside modal */
    .field-group { margin-bottom: 16px; }
    .field-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; font-size: 13px; }
    
    /* Larger label for room member fields in Step 3 */
    #anggotaFields .field-group label { 
        font-size: 15px; 
        font-weight: 700; 
        color: #1f2937; 
        margin-bottom: 12px;
        padding: 10px 14px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-radius: 8px;
        border-left: 4px solid #3b82f6;
    }

    /* Modal Step 3 specific styling */
    .modal-step3 {
        max-width: 900px;
        max-height: calc(100vh - 60px);
    }

    .modal-step3 .modal-body {
        max-height: calc(100vh - 180px);
        padding: 24px 28px;
    }

    #anggotaFields .field-group {
        background: white;
        padding: 18px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }
    .field-group input[type="text"],
    .field-group input[type="number"],
    .field-group select,
    .field-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
        transition: box-shadow 0.15s, border-color 0.15s;
    }

    .field-group input:focus, .field-group select:focus, .field-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59,130,246,0.12);
    }

    /* Tom Select styling for better readability */
    #anggotaFields .ts-control,
    #anggotaFields .ts-dropdown {
        font-size: 15px;
        line-height: 1.6;
    }

    #anggotaFields .ts-control .item,
    #anggotaFields .ts-dropdown .option {
        padding: 10px 12px;
        font-size: 15px;
        color: #1f2937;
        font-weight: 500;
    }

    #anggotaFields .ts-dropdown .option {
        line-height: 1.5;
        padding: 12px 14px;
    }

    #anggotaFields .ts-dropdown .option:hover {
        background-color: #eff6ff;
    }

    #anggotaFields .ts-control {
        min-height: 46px;
        padding: 8px 12px;
    }

    /* Style untuk wrapper select student di Step 3 */
    #anggotaFields .field-group > div > div {
        background: #f9fafb;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    /* Modal Step 3 specific - increased height and better layout */
    .modal-step3 {
        max-width: 920px !important;
        max-height: calc(100vh - 50px) !important;
    }

    .modal-step3 .modal-body {
        max-height: calc(100vh - 170px) !important;
        padding: 26px 30px;
    }

    #anggotaFields .field-group {
        background: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: box-shadow 0.2s ease;
    }

    #anggotaFields .field-group:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    #anggotaFields .field-group label {
        font-size: 16px !important;
        font-weight: 700 !important;
        color: #1f2937 !important;
        margin-bottom: 16px !important;
        padding: 12px 16px !important;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%) !important;
        border-radius: 8px !important;
        border-left: 4px solid #3b82f6 !important;
        display: block !important;
    }

    /* Pagination styles (if used) */
    .pagination { display:flex; justify-content:center; align-items:center; gap:4px; margin-top:20px; padding:20px 0; }

    @media (max-width: 768px) {
        .compact-table { font-size: 11px; }
        .compact-table th, .compact-table td { padding: 6px 8px; }
        .card { margin-bottom: 16px; }
        .modal-content { max-width: 95%; }
        .modal { padding: 20px 10px; }

        .top-row,
        .bottom-row {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input {
            width: 100%;
        }

        .periode-inputs {
            width: 100%;
            flex-wrap: wrap;
        }

        .btn-search,
        .btn-reset,
        .btn-add {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<script>
    // global registry for TomSelect instances on this page
    window._tomSelectInstances = window._tomSelectInstances || [];
    // master santri list used to rebuild options (value, text)
    window._santriList = window._santriList || @json($santri->map(function($s){ return ['id' => $s->id, 'text' => $s->name . ' - ' . $s->kelas . ' - ' . $s->asal_daerah]; }));
    // list of student IDs already assigned for the currently selected periode (will be excluded from pick lists)
    window._assignedSantri = window._assignedSantri || @json(App\Models\KamarPenghuni::periode($periode_start, $periode_end)->pluck('student_id')->unique()->values());
    // temporary exceptions (e.g. when editing a kamar, allow those penghuni to remain selectable)
    window._tempAllowed = window._tempAllowed || [];

    // debounce wrapper to avoid re-entrant rebuilds while TomSelect handles events
    window._refreshTomSelectTimer = null;
    function refreshTomSelectOptions() {
        if (window._refreshTomSelectTimer) clearTimeout(window._refreshTomSelectTimer);
        window._refreshTomSelectTimer = setTimeout(() => {
            // set flag to avoid reacting to change events while we rebuild
            window._refreshing = true;
            try {
                // collect all currently selected values
                const selected = new Set();
                window._tomSelectInstances.forEach(inst => {
                    try {
                        if (!inst || typeof inst.getValue !== 'function') return;
                        const val = inst.getValue();
                        if (Array.isArray(val)) val.forEach(v => { if (v) selected.add(String(v)); });
                        else if (val) selected.add(String(val));
                    } catch(e) { /* ignore */ }
                });

                // For each instance, rebuild its underlying <select> options (DOM) then recreate TomSelect
                const newInstances = [];
                // sets for assigned and temporary allowed ids
                const assignedSet = new Set((window._assignedSantri || []).map(String));
                const tempAllowedSet = new Set((window._tempAllowed || []).map(String));

                window._tomSelectInstances.forEach(oldInst => {
                    try {
                        const sel = oldInst && oldInst.__select ? oldInst.__select : null;
                        const cur = (oldInst && typeof oldInst.getValue === 'function') ? oldInst.getValue() : null;
                        if (!sel) return;

                        // destroy old instance
                        try { if (oldInst && typeof oldInst.destroy === 'function') oldInst.destroy(); } catch(e) {}

                        // rebuild DOM options from master list excluding those selected elsewhere
                        // and excluding those already assigned for this periode, but keep the current value
                        // and any temporarily allowed ids (used when editing a kamar)
                        let html = '<option value="">-- Pilih Santri --</option>';
                        window._santriList.forEach(s => {
                            const sid = String(s.id);
                            const keepBecauseCurrent = (String(s.id) === String(cur));
                            const allowedTemp = tempAllowedSet.has(sid);
                            const alreadySelected = selected.has(sid);
                            const alreadyAssigned = assignedSet.has(sid);
                            if (keepBecauseCurrent || allowedTemp || (!alreadySelected && !alreadyAssigned)) {
                                html += `<option value="${s.id}">${s.text}</option>`;
                            }
                        });
                        sel.innerHTML = html;

                        // recreate TomSelect instance
                        const newTs = new TomSelect(sel, { plugins: ['dropdown_input'], maxOptions: 100, allowEmptyOption: true });
                        newTs.__select = sel;
                        sel.tomselect = newTs;
                        newInstances.push(newTs);
                        // restore value
                        if (cur && typeof newTs.setValue === 'function') newTs.setValue(cur);
                        // attach change listener
                        sel.addEventListener('change', () => { if (!window._refreshing) refreshTomSelectOptions(); });
                    } catch(e) { console.warn('rebuild instance err', e); }
                });

                // replace registry
                window._tomSelectInstances = newInstances;
            } catch (err) { console.warn('refreshTomSelectOptions err', err); }
            // clear refreshing flag after short delay to avoid race
            setTimeout(() => { window._refreshing = false; }, 40);
        }, 60);
    }
    // Search filter (only updates search param)
    function applySearchFilter() {
        const start = document.getElementById('periode_start').value;
        const end = document.getElementById('periode_end').value;
        const q = document.getElementById('q') ? document.getElementById('q').value : '';
        const url = new URL(window.location.href);
        url.searchParams.set('periode_start', start);
        url.searchParams.set('periode_end', end);
        if (q) { url.searchParams.set('q', q); } else { url.searchParams.delete('q'); }
        window.location.href = url.toString();
    }

    // Periode filter (auto-triggered on change)
    function applyPeriodeFilter() {
        const start = document.getElementById('periode_start').value;
        const end = document.getElementById('periode_end').value;
        const q = document.getElementById('q') ? document.getElementById('q').value : '';
        const url = new URL(window.location.href);
        url.searchParams.set('periode_start', start);
        url.searchParams.set('periode_end', end);
        if (q) { url.searchParams.set('q', q); } else { url.searchParams.delete('q'); }
        window.location.href = url.toString();
    }

    // Legacy support (if called elsewhere)
    function applyFilter() {
        applySearchFilter();
    }

    // Simple modal management with scroll lock and focus handling
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        // focus first input if present
        setTimeout(() => {
            const first = modal.querySelector('input, select, textarea, button');
            if (first) first.focus();
        }, 50);
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.style.display = 'none';
        // restore scroll only if no other modal open
        const openAny = Array.from(document.querySelectorAll('.modal')).some(m => m.style.display === 'flex');
        if (!openAny) document.body.style.overflow = '';

        // lightweight reset for step forms when closing the modal
        if (id === 'modalStep1') {
            document.getElementById('formStep1').reset();
        }
        if (id === 'modalStep2') {
            // keep inputs, but allow reopening
        }
        if (id === 'modalStep3') {
            // clear generated fields to avoid duplicates next time
            document.getElementById('namaKamarHiddenFields').innerHTML = '';
            document.getElementById('anggotaFields').innerHTML = '';
        }
        if (id === 'modalEdit') {
            // clear edit fields
            const form = document.getElementById('formEdit'); if (form) form.reset();
            document.getElementById('editAnggotaFields').innerHTML = '';
            // clear temporary allowed list used during edit
            window._tempAllowed = [];
            try { refreshTomSelectOptions(); } catch(e) {}
        }
    }

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const open = Array.from(document.querySelectorAll('.modal')).find(m => m.style.display === 'flex');
            if (open) {
                open.style.display = 'none';
                const openAny = Array.from(document.querySelectorAll('.modal')).some(m => m.style.display === 'flex');
                if (!openAny) document.body.style.overflow = '';
            }
        }
    });

    function nextStep1(event) {
        event.preventDefault();
        const jumlahKamar = parseInt(document.getElementById('jumlah_kamar').value || 0, 10);
        const jumlahAnggota = parseInt(document.getElementById('jumlah_anggota_per_kamar').value || 0, 10);
        const periodeStart = document.getElementById('periode_start_input').value;
        const periodeEnd = document.getElementById('periode_end_input').value;
        if (isNaN(jumlahKamar) || isNaN(jumlahAnggota) || jumlahKamar < 1 || jumlahAnggota < 1) { alert('Jumlah kamar dan anggota harus minimal 1'); return false; }
        const container = document.getElementById('namaKamarFields'); container.innerHTML = '';
        for (let i = 0; i < jumlahKamar; i++) {
            const div = document.createElement('div'); div.classList.add('field-group');
            const label = document.createElement('label'); label.textContent = `Nama Kamar ${i+1}`;
            const input = document.createElement('input'); input.type = 'text'; input.name = 'nama_kamar[]'; input.required = true;
            div.appendChild(label); div.appendChild(input);
            container.appendChild(div);
        }
        document.getElementById('final_periode_start').value = periodeStart;
        document.getElementById('final_periode_end').value = periodeEnd;
        document.getElementById('final_jumlah_kamar').value = jumlahKamar;
        document.getElementById('final_jumlah_anggota_per_kamar').value = jumlahAnggota;
        closeModal('modalStep1'); openModal('modalStep2');
        // focus first name field
        setTimeout(() => { const f = document.querySelector('#namaKamarFields input'); if (f) f.focus(); }, 80);
        return false;
    }

    function nextStep2(event) {
        event.preventDefault();
        const jumlahKamar = parseInt(document.getElementById('final_jumlah_kamar').value || 0, 10);
        const jumlahAnggota = parseInt(document.getElementById('final_jumlah_anggota_per_kamar').value || 0, 10);
        const namaKamarInputs = document.querySelectorAll('#namaKamarFields input[name="nama_kamar[]"]');
        const namaKamarValues = Array.from(namaKamarInputs).map(input => input.value.trim());
        if (namaKamarValues.some(v => v === '')) { alert('Semua nama kamar harus diisi'); return false; }
        const hiddenContainer = document.getElementById('namaKamarHiddenFields'); hiddenContainer.innerHTML = '';
        namaKamarValues.forEach((nama) => { const hiddenInput = document.createElement('input'); hiddenInput.type = 'hidden'; hiddenInput.name = 'nama_kamar[]'; hiddenInput.value = nama; hiddenContainer.appendChild(hiddenInput); });
        const container = document.getElementById('anggotaFields');
        // destroy any existing TomSelect instances inside the container and from registry
        Array.from(container.querySelectorAll('select')).forEach(s => {
            if (s.tomselect) {
                try { s.tomselect.destroy(); } catch(e) {}
                // remove from global registry
                window._tomSelectInstances = window._tomSelectInstances.filter(x => x !== s.tomselect);
                delete s.tomselect;
            }
        });
        container.innerHTML = '';
        for (let i = 0; i < jumlahKamar; i++) {
            const div = document.createElement('div'); div.classList.add('field-group');
            const lbl = document.createElement('label'); lbl.textContent = `Anggota Kamar ${namaKamarValues[i] || (i + 1)}`;
            div.appendChild(lbl);
            for (let j = 0; j < jumlahAnggota; j++) {
                // wrapper for student select + status select (vertical layout)
                const wrap = document.createElement('div'); wrap.style.marginBottom = '16px';

                const select = document.createElement('select'); select.name = `anggota[${i}][]`; select.required = true; select.classList.add('searchable-select');
                select.style.marginBottom = '8px';
                // populate options from server-side list
                select.innerHTML = `
                    <option value="">-- Pilih Santri --</option>
                    @foreach ($santri as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} - {{ $s->kelas }} - {{ $s->asal_daerah }}</option>
                    @endforeach
                `;

                // status select below student select (full width)
                const statusSelect = document.createElement('select');
                statusSelect.name = `anggota_status[${i}][]`;
                statusSelect.style.width = '100%';
                statusSelect.style.fontSize = '14px';
                statusSelect.style.padding = '10px 12px';
                statusSelect.innerHTML = `
                    <option value="anggota">Anggota</option>
                    <option value="ketua">Ketua</option>
                    <option value="wakil">Wakil</option>
                `;

                wrap.appendChild(select);
                wrap.appendChild(statusSelect);
                div.appendChild(wrap);

                // initialize Tom Select on the newly created select
                setTimeout(() => {
                    try {
                        const ts = new TomSelect(select, { plugins: ['dropdown_input'], maxOptions: 100, allowEmptyOption: true });
                        // keep reference for updates and original select
                        ts.__select = select;
                        select.tomselect = ts;
                        window._tomSelectInstances.push(ts);
                        // listen to changes to update availability
                        select.addEventListener('change', () => { if (!window._refreshing) refreshTomSelectOptions(); });
                    } catch(e) { console.warn('TomSelect init failed', e); }
                }, 10);
            }
            container.appendChild(div);
        }
        // allow internal scrolling and focus first select
        // refresh tomselect options so duplicates are disabled
        setTimeout(() => { try { refreshTomSelectOptions(); } catch(e) {} }, 50);
        closeModal('modalStep2'); openModal('modalStep3');
        setTimeout(() => { const s = document.querySelector('#anggotaFields select'); if (s) s.focus(); }, 120);
        return false;
    }

    function prevStep2() { closeModal('modalStep2'); openModal('modalStep1'); }
    function prevStep3() { closeModal('modalStep3'); openModal('modalStep2'); }

    function editKamar(namaKamar, periodeStart, periodeEnd) {
        fetch(`{{ route('admin.data-kamar.get-data') }}?nama_kamar=${encodeURIComponent(namaKamar)}&periode_start=${periodeStart}&periode_end=${periodeEnd}`)
            .then(r => { if(!r.ok) throw new Error('Network response was not ok'); return r.json(); })
            .then(data => {
                if (data.error) { alert('Error: ' + data.error); return; }
                // populate edit form
                document.getElementById('edit_nama_kamar_lama').value = data.nama_kamar;
                document.getElementById('edit_nama_kamar_baru').value = data.nama_kamar;
                document.getElementById('edit_kapasitas').value = data.kapasitas;
                // set periode so controller knows which period to update
                const eps = document.getElementById('edit_periode_start');
                const epe = document.getElementById('edit_periode_end');
                if (eps) eps.value = periodeStart;
                if (epe) epe.value = periodeEnd;
                const container = document.getElementById('editAnggotaFields');
                // destroy existing tomselect instances
                Array.from(container.querySelectorAll('select')).forEach(s => {
                    if (s.tomselect) {
                        try { s.tomselect.destroy(); } catch(e) {}
                        window._tomSelectInstances = window._tomSelectInstances.filter(x => x !== s.tomselect);
                        delete s.tomselect;
                    }
                });
                container.innerHTML = '';
                // during edit allow all currently assigned santri (so user can pick students from other rooms)
                window._tempAllowed = (window._assignedSantri || []).map(function(id){ return String(id); });
                const div = document.createElement('div'); div.classList.add('field-group');
                const lbl = document.createElement('label'); lbl.textContent = 'Penghuni Kamar (pilih ulang)'; div.appendChild(lbl);
                const santriData = @json($santri);
                for (let j = 0; j < data.kapasitas; j++) {
                    // wrapper: student select + status select
                    const wrap = document.createElement('div'); wrap.style.display = 'flex'; wrap.style.gap = '8px'; wrap.style.alignItems = 'center'; wrap.style.marginBottom = '8px';

                    const select = document.createElement('select'); select.name = `anggota[]`; select.required = true; select.classList.add('searchable-select');
                    let optionsHtml = '<option value="">-- Pilih Santri --</option>';
                    santriData.forEach(s => {
                        const selected = data.penghuni && data.penghuni[j] && data.penghuni[j].id == s.id ? 'selected' : '';
                        optionsHtml += `<option value="${s.id}" ${selected}>${s.name} - ${s.kelas} - ${s.asal_daerah}</option>`;
                    });
                    select.innerHTML = optionsHtml;

                    const statusSelect = document.createElement('select');
                    statusSelect.name = `anggota_status[]`;
                    statusSelect.style.width = '160px';
                    const statusVal = (data.penghuni && data.penghuni[j] && data.penghuni[j].status) ? data.penghuni[j].status : 'anggota';
                    statusSelect.innerHTML = `
                        <option value="anggota" ${statusVal === 'anggota' ? 'selected' : ''}>Anggota</option>
                        <option value="ketua" ${statusVal === 'ketua' ? 'selected' : ''}>Ketua</option>
                        <option value="wakil" ${statusVal === 'wakil' ? 'selected' : ''}>Wakil</option>
                    `;

                    wrap.appendChild(select);
                    wrap.appendChild(statusSelect);
                    div.appendChild(wrap);

                    setTimeout(() => {
                        try {
                            const ts = new TomSelect(select, { plugins: ['dropdown_input'], maxOptions: 100, allowEmptyOption: true });
                            ts.__select = select;
                            select.tomselect = ts;
                            window._tomSelectInstances.push(ts);
                            select.addEventListener('change', () => { if (!window._refreshing) refreshTomSelectOptions(); });
                        } catch(e) { console.warn('TomSelect init failed', e); }
                    }, 10);
                }
                container.appendChild(div);
                // refresh tomselect availability for edit modal
                setTimeout(() => { try { refreshTomSelectOptions(); } catch(e) {} }, 40);
                openModal('modalEdit');
            })
            .catch(err => { console.error(err); alert('Gagal memuat data kamar untuk edit: ' + err.message); });
    }

    // clicking outside modal content closes only top-level modal
    document.addEventListener('click', function(e){
        const target = e.target;
        if (target.classList && target.classList.contains('modal')) {
            // close that modal
            target.style.display = 'none';
            const openAny = Array.from(document.querySelectorAll('.modal')).some(m => m.style.display === 'flex');
            if (!openAny) document.body.style.overflow = '';
        }
    });

    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', confirmButtonText: 'OK' });
    @endif

    @if ($errors->any())
        Swal.fire({ icon: 'error', title: 'Error!', html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>', confirmButtonText: 'OK' });
    @endif
</script>
@endsection
