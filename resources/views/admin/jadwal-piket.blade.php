@extends('layouts.app')

@section('title', 'Jadwal Piket')
@section('page_title', 'Jadwal Piket Asrama')

@section('content')
<div class="header-toolbar">
    <h1>Jadwal Piket</h1>
    <span>{{ now()->format('d F Y') }}</span>
</div>

<p class="mb-3" style="color: #6b7280; font-size: 14px;">Kelola jadwal piket asrama.</p>

<!-- Filter Toolbar -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Jadwal Piket
        </h3>
    </div>
    <div style="padding: 20px;">
        <div class="d-flex justify-content-between align-items-center gap-3" style="flex-wrap: wrap;">
            <div class="d-flex align-items-center gap-3" style="flex-wrap: wrap;">
                {{-- Search Filter --}}
                <div class="search-filter-wrapper">
                    <i class="ri-search-line search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari nama santri..." oninput="filterTable()">
                </div>

                {{-- Dropdown Bulan --}}
                <select id="bulan" name="bulan" onchange="applyFilter()" class="form-control filter-select">
                    <option value="">-- Pilih Bulan --</option>
                    @foreach (\App\Models\JadwalPiket::bulanList() as $key => $nama)
                        <option value="{{ $key }}" {{ isset($bulan) && $bulan == $key ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>

                {{-- Dropdown Pekan --}}
                <select id="pekan" name="pekan" onchange="applyFilter()" class="form-control filter-select">
                    <option value="">-- Pilih Pekan --</option>
                    @foreach (\App\Models\JadwalPiket::pekanList() as $key => $nama)
                        <option value="{{ $key }}" {{ isset($pekan) && $pekan == $key ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
                <div id="filter_range" class="text-muted" style="font-size:12px; margin-top:4px;"></div>
            </div>

            <div class="d-flex align-items-center gap-2 toolbar-actions">
                <button class="btn-toolbar btn-toolbar-primary" onclick="openGenerateModal('auto')" title="Generate Otomatis">
                    <i class="ri-flashlight-line"></i>
                    <span>Generate</span>
                </button>
                <button class="btn-toolbar btn-toolbar-secondary" onclick="openGenerateModal('manual')" title="Create Manual">
                    <i class="ri-edit-box-line"></i>
                    <span>Manual</span>
                </button>

                {{-- Reset Jadwal --}}
                <form action="{{ route('admin.jadwal-piket.reset') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $bulan ?? date('n') }}">
                    <input type="hidden" name="pekan" value="{{ $pekan ?? 1 }}">
                    <button type="submit" class="btn-toolbar btn-toolbar-danger" onclick="return confirm('Yakin reset jadwal untuk periode terpilih?')" title="Reset Jadwal">
                        <i class="ri-refresh-line"></i>
                        <span>Reset</span>
                    </button>
                </form>

                {{-- Preview PDF --}}
                <a href="{{ route('admin.jadwal-piket.preview', ['bulan' => $bulan ?? date('n'), 'pekan' => $pekan ?? 1]) }}" class="btn-toolbar btn-toolbar-info" title="Preview PDF">
                    <i class="ri-file-pdf-line"></i>
                    <span>Preview</span>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="jadwal-container">
    @forelse ($jadwal->chunk(2) as $chunk)
        <div class="jadwal-row flex flex-wrap gap-5 mb-5">
            @foreach ($chunk as $hari => $list)
                <div class="card">
                    <h3 class="card-title">{{ $hari }}</h3>
                    <div class="table-container">
                        <table class="styled-table compact-table">
                            <thead>
                                <tr>
                                    <th>Tempat Piket</th>
                                    <th>Nama Student</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list->groupBy('tempat') as $tempat => $anggota)
                                    @foreach ($anggota as $i => $j)
                                        <tr>
                                            @if ($i === 0)
                                                <td rowspan="{{ $anggota->count() }}">{{ $tempat }}</td>
                                            @endif
                                            <td>{{ $j->student->name }}</td>
                                            <td>
                                                <button id="status-btn-{{ $j->id }}" class="status-badge {{ $j->status === 'Belum Piket' ? 'status-pending' : 'status-done' }}" onclick="toggleStatus({{ $j->id }})" title="Klik untuk ubah status">
                                                    <i class="ri-{{ $j->status === 'Belum Piket' ? 'time-line' : 'checkbox-circle-line' }}"></i>
                                                    <span>{{ $j->status === 'Belum Piket' ? 'Belum' : 'Sudah' }}</span>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn-action btn-action-edit" data-id="{{ $j->id }}" data-hari="{{ $j->hari }}" data-tempat="{{ $j->tempat }}" data-santri="{{ $j->student_id }}" data-status="{{ $j->status }}" data-bulan="{{ $j->bulan }}" data-pekan="{{ $j->pekan }}" onclick="openEditModalFromButton(this)" title="Edit Jadwal" aria-label="Edit Jadwal">
                                                        <i class="ri-edit-2-line"></i>
                                                    </button>

                                                    <form action="{{ route('admin.jadwal-piket.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jadwal ini?')" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-action btn-action-delete" title="Hapus Jadwal" aria-label="Hapus Jadwal">
                                                            <i class="ri-delete-bin-6-line"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <p class="empty-text">Belum ada jadwal piket yang dibuat.</p>
    @endforelse
</div>

{{-- Generate Modals (Otomatis & Manual Step 1-3 Sama) --}}
<form id="generateForm" method="POST" action="{{ route('admin.jadwal-piket.generate') }}">
    @csrf
    <input type="hidden" id="generate_mode" name="is_manual" value="0">
    <div id="modalStep1" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader1" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none;">
                <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                    <i id="modalIcon1" class="ri-flashlight-line"></i>
                    <span id="modalTitle1">Generate Otomatis - Step 1</span>
                </h3>
                <button class="close-btn" type="button" onclick="closeModal('modalStep1')" style="color: white;">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="field-group">
                    <label>Bulan</label>
                    <select id="gen_bulan" name="bulan" required>
                        @foreach (\App\Models\JadwalPiket::bulanList() as $key => $nama)
                            <option value="{{ $key }}" {{ $key == date('n') ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-group">
                    <label>Pekan</label>
                    <select id="gen_pekan" name="pekan" required>
                        @foreach (\App\Models\JadwalPiket::pekanList() as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                    <div id="gen_range" class="text-muted" style="font-size:12px; margin-top:4px;"></div>
                </div>
                <div class="field-group">
                    <label>Jumlah Hari</label>
                    <input type="number" name="jumlah_hari" id="jumlah_hari" min="1" max="7" required>
                </div>
                <div class="field-group">
                    <label>Jumlah Tempat</label>
                    <input type="number" name="jumlah_tempat" id="jumlah_tempat" min="1" required>
                </div>
                <div class="field-group">
                    <label>Jumlah Anggota per Tempat</label>
                    <input type="number" name="jumlah_anggota" id="jumlah_anggota" min="1" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" onclick="closeModal('modalStep1')">
                    <i class="ri-close-line"></i>
                    <span>Batal</span>
                </button>
                <button type="button" class="btn-modal-primary" onclick="nextModalStep(2)">
                    <i class="ri-arrow-right-line"></i>
                    <span>Lanjut</span>
                </button>
            </div>
        </div>
    </div>

    <div id="modalStep2" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader2" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none;">
                <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                    <i class="ri-calendar-check-line"></i>
                    <span id="modalTitle2">Generate Otomatis - Step 2</span>
                </h3>
                <button class="close-btn" type="button" onclick="closeModal('modalStep2')" style="color: white;">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body" id="daysFields"></div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" onclick="prevModalStep(1)">
                    <i class="ri-arrow-left-line"></i>
                    <span>Kembali</span>
                </button>
                <button type="button" class="btn-modal-primary" onclick="nextModalStep(3)">
                    <i class="ri-arrow-right-line"></i>
                    <span>Lanjut</span>
                </button>
            </div>
        </div>
    </div>

    <div id="modalStep3" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader3" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none;">
                <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                    <i class="ri-home-office-line"></i>
                    <span id="modalTitle3">Generate Otomatis - Step 3</span>
                </h3>
                <button class="close-btn" type="button" onclick="closeModal('modalStep3')" style="color: white;">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body" id="placesFields"></div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" onclick="prevModalStep(2)">
                    <i class="ri-arrow-left-line"></i>
                    <span>Kembali</span>
                </button>
                <button type="button" id="btnStep3Action" class="btn-modal-success" onclick="handleStep3Action()">
                    <i class="ri-save-line"></i>
                    <span id="btnStep3Text">Simpan Jadwal</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Step 4: Pilih Santri per Tempat (Hanya untuk mode manual) --}}
    <div id="modalStep4" class="modal">
        <div class="modal-content modal-step-large">
            <div class="modal-header" id="modalHeader4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
                <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                    <i class="ri-group-line"></i>
                    <span id="modalTitle4">Manual - Step 4: Pilih Santri</span>
                </h3>
                <button class="close-btn" type="button" onclick="closeModal('modalStep4')" style="color: white;">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body" id="santriFields"></div>
            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" onclick="prevModalStep(3)">
                    <i class="ri-arrow-left-line"></i>
                    <span>Kembali</span>
                </button>
                <button type="submit" class="btn-modal-success">
                    <i class="ri-save-line"></i>
                    <span>Simpan Jadwal Manual</span>
                </button>
            </div>
        </div>
    </div>
</form>

{{-- Edit modal --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none;">
            <h3 class="modal-title" style="color: white; display: flex; align-items: center; gap: 10px;">
                <i class="ri-edit-2-line"></i>
                Edit Jadwal Piket
            </h3>
            <button class="close-btn" type="button" onclick="closeModal('editModal')" style="color: white;">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="field-group">
                    <label>Bulan</label>
                    <select id="edit_bulan" name="bulan">
                        @foreach(\App\Models\JadwalPiket::bulanList() as $k => $n)
                            <option value="{{ $k }}">{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-group">
                    <label>Pekan</label>
                    <select id="edit_pekan" name="pekan">
                        @foreach(\App\Models\JadwalPiket::pekanList() as $k => $n)
                            <option value="{{ $k }}">{{ $n }}</option>
                        @endforeach
                    </select>
                    <div id="edit_range" class="text-muted" style="font-size:12px; margin-top:6px; color: #6b7280;"></div>
                </div>
                <div class="field-group">
                    <label>Hari</label>
                    <select id="edit_hari" name="hari">
                        @foreach(\App\Models\JadwalPiket::hariList() as $hari)
                            <option value="{{ $hari }}">{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-group">
                    <label>Tempat</label>
                    <input id="edit_tempat" name="tempat" type="text" required>
                </div>
                <div class="field-group">
                    <label>Student</label>
                    <select id="edit_santri_id" name="santri_id" required>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-group">
                    <label>Status</label>
                    <select id="edit_status" name="status" required>
                        <option>Belum Piket</option>
                        <option>Sudah Piket</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-modal-secondary" onclick="closeModal('editModal')">
                <i class="ri-close-line"></i>
                <span>Batal</span>
            </button>
            <button form="editForm" type="submit" class="btn-modal-success">
                <i class="ri-save-line"></i>
                <span>Update</span>
            </button>
        </div>
    </div>
</div>

@endsection

@section('styles')
    @include('admin._styles')
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <style>
    /* Compact table */
    .compact-table { font-size: 13px; }
    .compact-table th, .compact-table td { padding: 8px 10px; vertical-align: middle; }
    .compact-table th { font-size: 13px; font-weight: 600; background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; }

    /* Toolbar action buttons */
    .toolbar-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn-toolbar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        color: white;
    }
    .btn-toolbar-primary { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3); }
    .btn-toolbar-primary:hover { background: linear-gradient(135deg, #2563eb, #1d4ed8); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4); }
    .btn-toolbar-secondary { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3); }
    .btn-toolbar-secondary:hover { background: linear-gradient(135deg, #059669, #047857); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.4); }
    .btn-toolbar-danger { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3); }
    .btn-toolbar-danger:hover { background: linear-gradient(135deg, #dc2626, #b91c1c); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4); }
    .btn-toolbar-info { background: linear-gradient(135deg, #06b6d4, #0891b2); box-shadow: 0 2px 6px rgba(6, 182, 212, 0.3); }
    .btn-toolbar-info:hover { background: linear-gradient(135deg, #0891b2, #0e7490); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(6, 182, 212, 0.4); color: white; }

    /* Action buttons - icon only */
    .action-buttons { display: flex; gap: 6px; justify-content: center; }
    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: all 0.2s ease;
        color: white;
    }
    .btn-action-edit { background: #f59e0b; }
    .btn-action-edit:hover { background: #d97706; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(245, 158, 11, 0.3); }
    .btn-action-delete { background: #ef4444; }
    .btn-action-delete:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3); }

    /* Status badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .status-pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #fbbf24;
    }
    .status-pending:hover {
        background: linear-gradient(135deg, #fde68a, #fcd34d);
        transform: scale(1.05);
        box-shadow: 0 2px 6px rgba(251, 191, 36, 0.3);
    }
    .status-done {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #10b981;
    }
    .status-done:hover {
        background: linear-gradient(135deg, #a7f3d0, #6ee7b7);
        transform: scale(1.05);
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
    }

    /* Modal button styles */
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
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        color: #374151;
        border: 2px solid #e5e7eb;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .btn-modal-secondary:hover {
        background: #f9fafb;
        border-color: #d1d5db;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .modal-actions {
        padding: 18px 24px;
        border-top: 1px solid #eef2f7;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f9fafb;
    }

    /* Modal form styling */
    .modal-content {
        background: linear-gradient(180deg, #ffffff 0%, #fbfbff 100%);
        border-radius: 14px;
        width: 100%;
        max-width: 600px;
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
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .modal-body {
        padding: 24px 28px;
        overflow-y: auto;
        max-height: calc(100vh - 220px);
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

    .close-btn:hover {
        color: #111827;
        background: #f3f4f6;
        transform: translateY(-1px);
    }

    /* Form fields */
    .field-group {
        margin-bottom: 18px;
    }

    .field-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #374151;
        font-size: 14px;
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
        background: white;
    }

    .field-group input:focus,
    .field-group select:focus,
    .field-group textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59,130,246,0.12);
    }

    .field-group input::placeholder {
        color: #9ca3af;
        font-size: 13px;
    }

    /* Large modal for step 4 */
    .modal-step-large {
        max-width: 900px !important;
        max-height: calc(100vh - 50px) !important;
    }

    .modal-step-large .modal-body {
        max-height: calc(100vh - 170px) !important;
        padding: 26px 30px;
    }

    .santri-assignment-group {
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Tom Select Custom Styling for Step 4 */
    .santri-select-step4 + .ts-wrapper .ts-control {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
    }
    .santri-select-step4 + .ts-wrapper .ts-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    .santri-select-step4 + .ts-wrapper .ts-dropdown {
        border: 1px solid #10b981;
        border-radius: 6px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .santri-select-step4 + .ts-wrapper .ts-dropdown .option {
        padding: 10px 12px;
    }
    .santri-select-step4 + .ts-wrapper .ts-dropdown .option.active {
        background: #d1fae5;
        color: #065f46;
    }
    .santri-select-step4 + .ts-wrapper .ts-dropdown-content .no-results {
        padding: 10px 12px;
        color: #6b7280;
        text-align: center;
    }

    .card { background: #fff; padding: 16px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .table-container { max-height: 400px; overflow-y: auto; }
    .filter-select { min-width: 120px !important; width: 120px !important; }
    
    /* Search Filter Styling */
    .search-filter-wrapper {
        position: relative;
        min-width: 250px;
    }
    .search-filter-wrapper .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
        z-index: 1;
    }
    .search-input {
        padding-left: 40px !important;
        padding-right: 12px !important;
        height: 38px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s ease;
        width: 100%;
    }
    .search-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .search-input::placeholder {
        color: #9ca3af;
    }
    </style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<script>
    // Helpers: calculate and display date ranges for selected pekan
    function daysInMonth(year, month1to12){ return new Date(year, month1to12, 0).getDate(); }
    function formatIndo(date){ return date.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' }); }
    function indoDayName(date){ const names=['Ahad','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; return names[date.getDay()]; }
    function formatDayDateIndo(date){ return `${indoDayName(date)}, ${date.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' })}`; }
    function getWeekRange(year, month1to12, pekan){
        if(!year || !month1to12 || !pekan) return null;
        const dim = daysInMonth(year, Number(month1to12));
        const startDay = (Number(pekan)-1)*7 + 1;
        if(startDay > dim) return null;
        const endDay = Math.min(Number(pekan)*7, dim);
        const start = new Date(year, Number(month1to12)-1, startDay);
        const end = new Date(year, Number(month1to12)-1, endDay);
        return { start, end };
    }
    function updateRangeFor(bulanElId, pekanElId, targetElId){
        const bulanEl = document.getElementById(bulanElId);
        const pekanEl = document.getElementById(pekanElId);
        const target = document.getElementById(targetElId);
        if(!target) return;
        if(!bulanEl || !pekanEl || !bulanEl.value || !pekanEl.value){ target.textContent = ''; return; }
        const year = new Date().getFullYear();
        const range = getWeekRange(year, bulanEl.value, pekanEl.value);
        if(!range){ target.textContent = ''; return; }
        target.textContent = `Pekan ${pekanEl.value}: ${formatDayDateIndo(range.start)} – ${formatDayDateIndo(range.end)}`;
    }

    let currentMode = 'auto'; // 'auto' or 'manual'
    
    function openGenerateModal(mode) {
        currentMode = mode;
        currentStep = 1;
        
        // Set hidden input
        document.getElementById('generate_mode').value = mode === 'manual' ? '1' : '0';
        
        // Update modal styling and titles based on mode
        const colors = mode === 'manual' 
            ? { gradient: 'linear-gradient(135deg, #10b981 0%, #059669 100%)', icon: 'ri-edit-box-line' }
            : { gradient: 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)', icon: 'ri-flashlight-line' };
        
        const modeText = mode === 'manual' ? 'Manual' : 'Generate Otomatis';
        
        // Update all modal headers
        for (let i = 1; i <= 4; i++) {
            const header = document.getElementById('modalHeader' + i);
            const title = document.getElementById('modalTitle' + i);
            const icon = document.getElementById('modalIcon' + i);
            if (header) header.style.background = colors.gradient;
            if (icon && i === 1) icon.className = colors.icon;
            if (title) {
                if (i === 1) title.textContent = modeText + ' - Step 1: Periode';
                if (i === 2) title.textContent = modeText + ' - Step 2: Pilih Hari';
                if (i === 3) title.textContent = modeText + ' - Step 3: Nama Tempat';
                if (i === 4) title.textContent = modeText + ' - Step 4: Pilih Santri';
            }
        }
        
        // Update button step 3
        const btnStep3 = document.getElementById('btnStep3Action');
        const btnStep3Text = document.getElementById('btnStep3Text');
        if (mode === 'manual') {
            btnStep3Text.textContent = 'Lanjut';
            btnStep3.querySelector('i').className = 'ri-arrow-right-line';
        } else {
            btnStep3Text.textContent = 'Simpan Jadwal';
            btnStep3.querySelector('i').className = 'ri-save-line';
        }
        
        // Open modal step 1
        openModal('modalStep1');
        updateRangeFor('gen_bulan','gen_pekan','gen_range');
    }
    
    function openModal(id) {
        const m = document.getElementById(id); if(!m) return; m.style.display = 'flex'; document.body.style.overflow='hidden';
        if(id === 'modalStep1') { currentStep = 1; document.getElementById('modalStep2').style.display = 'none'; document.getElementById('modalStep3').style.display = 'none'; if(document.getElementById('modalStep4')) document.getElementById('modalStep4').style.display = 'none'; }
    }
    function closeModal(id) { 
        const m = document.getElementById(id); if(!m) return; m.style.display = 'none'; 
        const openAny = Array.from(document.querySelectorAll('.modal')).some(x=>x.style.display==='flex'); 
        if(!openAny) document.body.style.overflow=''; 
        if(['modalStep1','modalStep2','modalStep3','modalStep4'].includes(id)) document.getElementById('generateForm').reset();
    }

    let currentStep = 1;
    const hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Ahad'];
    const santriList = @json($students);

    function handleStep3Action() {
        if (currentMode === 'manual') {
            nextModalStep(4); // Lanjut ke step 4 untuk manual
        } else {
            // Submit form untuk otomatis
            document.getElementById('generateForm').submit();
        }
    }
    
    function nextModalStep(step) {
        if (step === 2) {
            const jumlahHari = document.getElementById('jumlah_hari').value;
            const jumlahTempat = document.getElementById('jumlah_tempat').value;
            const jumlahAnggota = document.getElementById('jumlah_anggota').value;
            if (!jumlahHari || !jumlahTempat || !jumlahAnggota) { alert('Harap isi semua field di Step 1'); return; }
            const daysFields = document.getElementById('daysFields'); daysFields.innerHTML = '';
            for (let i=0;i<jumlahHari;i++){ const div=document.createElement('div'); div.className='field-group'; const lbl=document.createElement('label'); lbl.textContent='Hari '+(i+1); const sel=document.createElement('select'); sel.name='hari_custom[]'; sel.required=true; hariList.forEach(h=>{ const opt=document.createElement('option'); opt.value=h; opt.text=h; sel.appendChild(opt); }); div.appendChild(lbl); div.appendChild(sel); daysFields.appendChild(div); }
        } else if (step === 3) {
            const hariFields = document.querySelectorAll('#daysFields select'); let hariValid = true; hariFields.forEach(f=>{ if(!f.value) hariValid=false; }); if(!hariValid){ alert('Harap pilih semua hari di Step 2'); return; }
            const jumlahTempat = document.getElementById('jumlah_tempat').value; const placesFields = document.getElementById('placesFields'); placesFields.innerHTML=''; for(let i=0;i<jumlahTempat;i++){ const div=document.createElement('div'); div.className='field-group'; const lbl=document.createElement('label'); lbl.textContent='Tempat '+(i+1); const input=document.createElement('input'); input.type='text'; input.name='tempat_custom[]'; input.placeholder='Nama Tempat'; input.required=true; div.appendChild(lbl); div.appendChild(input); placesFields.appendChild(div); }
        } else if (step === 4 && currentMode === 'manual') {
            // Generate step 4 for manual selection
            const tempatFields = document.querySelectorAll('#placesFields input'); 
            let tempatValid = true; 
            tempatFields.forEach(f=>{ if(!f.value.trim()) tempatValid=false; }); 
            if(!tempatValid){ alert('Harap isi semua nama tempat di Step 3'); return; }
            
            const jumlahHari = document.getElementById('jumlah_hari').value;
            const jumlahTempat = document.getElementById('jumlah_tempat').value;
            const jumlahAnggota = document.getElementById('jumlah_anggota').value;
            const hariCustom = Array.from(document.querySelectorAll('#daysFields select')).map(s => s.value);
            const tempatCustom = Array.from(document.querySelectorAll('#placesFields input')).map(i => i.value);
            
            const santriFields = document.getElementById('santriFields');
            santriFields.innerHTML = '';
            
            hariCustom.forEach((hari, hariIdx) => {
                tempatCustom.forEach((tempat, tempatIdx) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'santri-assignment-group';
                    
                    const header = document.createElement('div');
                    header.className = 'assignment-header';
                    header.innerHTML = `<strong>${hari}</strong> - ${tempat}`;
                    wrapper.appendChild(header);
                    
                    for (let a = 0; a < jumlahAnggota; a++) {
                        const fieldDiv = document.createElement('div');
                        fieldDiv.className = 'field-group';
                        const label = document.createElement('label');
                        label.textContent = `Santri ${a + 1}`;
                        fieldDiv.appendChild(label);
                        
                        const select = document.createElement('select');
                        select.name = `santri_manual[${hariIdx}][${tempatIdx}][]`;
                        select.required = true;
                        select.className = 'santri-select-step4';
                        
                        const emptyOpt = document.createElement('option');
                        emptyOpt.value = '';
                        emptyOpt.textContent = '-- Pilih Santri --';
                        select.appendChild(emptyOpt);
                        
                        santriList.forEach(santri => {
                            const opt = document.createElement('option');
                            opt.value = santri.id;
                            opt.textContent = santri.name;
                            select.appendChild(opt);
                        });
                        fieldDiv.appendChild(select);
                        wrapper.appendChild(fieldDiv);
                    }
                    santriFields.appendChild(wrapper);
                });
            });
            
            // Inisialisasi Tom Select untuk semua dropdown santri
            setTimeout(() => {
                document.querySelectorAll('.santri-select-step4').forEach(select => {
                    const tomSelect = new TomSelect(select, {
                        placeholder: '-- Pilih Santri --',
                        allowEmptyOption: true,
                        maxOptions: null,
                        plugins: ['clear_button'],
                        render: {
                            no_results: function(data, escape) {
                                return '<div class="no-results">Santri tidak ditemukan</div>';
                            }
                        },
                        onInitialize: function() {
                            // Prevent form submit on Enter key
                            this.control_input.addEventListener('keydown', function(e) {
                                if (e.key === 'Enter') {
                                    e.preventDefault();
                                    e.stopPropagation();
                                }
                            });
                        }
                    });
                });
            }, 100);
        }
        document.getElementById('modalStep'+currentStep).style.display='none'; currentStep=step; document.getElementById('modalStep'+currentStep).style.display='flex';
    }
    function prevModalStep(step) { document.getElementById('modalStep'+currentStep).style.display='none'; currentStep=step; document.getElementById('modalStep'+currentStep).style.display='flex'; }

    function toggleStatus(id) {
        fetch("{{ url('admin/jadwal-piket') }}/"+id+"/toggle",{ method:'PATCH', headers:{ 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept':'application/json','Content-Type':'application/json' } })
        .then(res=>{ if(!res.ok) return res.text().then(t=>{ throw new Error('Network response error: '+res.status+' - '+t); }); return res.json(); })
        .then(data=>{ if(data.success){ const btn=document.getElementById('status-btn-'+id); if(data.status==='Sudah Piket'){ btn.classList.remove('status-pending'); btn.classList.add('status-done'); btn.innerHTML='<i class="ri-checkbox-circle-line"></i><span>Sudah</span>'; } else { btn.classList.remove('status-done'); btn.classList.add('status-pending'); btn.innerHTML='<i class="ri-time-line"></i><span>Belum</span>'; } } else { alert('Gagal mengubah status: '+(data.message||'Unknown')); } })
        .catch(e=>{ console.error(e); alert('Gagal mengubah status piket: '+e.message); });
    }

    function applyFilter(){ const bulan=document.getElementById('bulan').value; const pekan=document.getElementById('pekan').value; let url='{{ route('admin.jadwal-piket.index') }}'; const params=[]; if(bulan) params.push('bulan='+bulan); if(pekan) params.push('pekan='+pekan); if(params.length) url+='?'+params.join('&'); window.location.href=url; }

    function openEditModalFromButton(btn){ const form=document.getElementById('editForm'); const routeUrl = "{{ route('admin.jadwal-piket.update', ':id') }}"; form.action = routeUrl.replace(':id', btn.dataset.id); document.getElementById('edit_bulan').value = btn.dataset.bulan || ''; document.getElementById('edit_pekan').value = btn.dataset.pekan || ''; document.getElementById('edit_hari').value = btn.dataset.hari || ''; document.getElementById('edit_tempat').value = btn.dataset.tempat || ''; document.getElementById('edit_santri_id').value = btn.dataset.santri || ''; document.getElementById('edit_status').value = btn.dataset.status || ''; openModal('editModal'); updateRangeFor('edit_bulan','edit_pekan','edit_range'); }

    document.getElementById('generateForm')?.addEventListener('submit', function(e){ const tempatFields=document.querySelectorAll('#placesFields input'); let tempatValid=true; tempatFields.forEach(f=>{ if(!f.value.trim()) tempatValid=false; }); if(!tempatValid){ e.preventDefault(); alert('Harap isi semua nama tempat di Step 3'); return false; } });

    // Prevent Enter key from submitting form in Tom Select inputs
    document.getElementById('generateForm')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.classList.contains('ts-control')) {
            e.preventDefault();
            return false;
        }
    });

    // Filter toolbar range binding
    document.getElementById('bulan')?.addEventListener('change', ()=> updateRangeFor('bulan','pekan','filter_range'));
    document.getElementById('pekan')?.addEventListener('change', ()=> updateRangeFor('bulan','pekan','filter_range'));
    // Initialize filter range on load
    updateRangeFor('bulan','pekan','filter_range');

    // Generate modal range binding
    document.getElementById('gen_bulan')?.addEventListener('change', ()=> updateRangeFor('gen_bulan','gen_pekan','gen_range'));
    document.getElementById('gen_pekan')?.addEventListener('change', ()=> updateRangeFor('gen_bulan','gen_pekan','gen_range'));
    // Manual modal range binding
    document.getElementById('manual_bulan')?.addEventListener('change', ()=> updateRangeFor('manual_bulan','manual_pekan','manual_range'));
    document.getElementById('manual_pekan')?.addEventListener('change', ()=> updateRangeFor('manual_bulan','manual_pekan','manual_range'));
    // Edit modal range binding
    document.getElementById('edit_bulan')?.addEventListener('change', ()=> updateRangeFor('edit_bulan','edit_pekan','edit_range'));
    document.getElementById('edit_pekan')?.addEventListener('change', ()=> updateRangeFor('edit_bulan','edit_pekan','edit_range'));

    @if (session('success'))
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', confirmButtonText: 'OK' });
    @endif

    @if ($errors->any())
    Swal.fire({ icon: 'error', title: 'Error!', text: 'Ada kesalahan dalam input.', confirmButtonText: 'OK' });
    @endif

    // Filter table by search input
    function filterTable() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.jadwal-container .card');
        
        cards.forEach(card => {
            const tbody = card.querySelector('tbody');
            if (!tbody) return;

            const rows = Array.from(tbody.querySelectorAll('tr'));
            let visibleRowsByTempat = {};
            
            rows.forEach(row => {
                const nameCell = row.cells[1]; // Kolom nama santri
                const tempatCell = row.querySelector('td[rowspan]');
                
                if (nameCell) {
                    const name = nameCell.textContent.toLowerCase();
                    const isVisible = name.includes(searchValue);
                    
                    // Get tempat for this row
                    let tempat = '';
                    if (tempatCell) {
                        tempat = tempatCell.textContent.trim();
                    } else {
                        // Find tempat from previous visible row with rowspan
                        let prevRow = row.previousElementSibling;
                        while (prevRow && !tempat) {
                            const prevTempatCell = prevRow.querySelector('td[rowspan]');
                            if (prevTempatCell && prevRow.style.display !== 'none') {
                                tempat = prevTempatCell.textContent.trim();
                            }
                            prevRow = prevRow.previousElementSibling;
                        }
                    }
                    
                    row.style.display = isVisible ? '' : 'none';
                    
                    if (isVisible && tempat) {
                        if (!visibleRowsByTempat[tempat]) {
                            visibleRowsByTempat[tempat] = [];
                        }
                        visibleRowsByTempat[tempat].push(row);
                    }
                }
            });

            // Update rowspan for each tempat
            rows.forEach(row => {
                const tempatCell = row.querySelector('td[rowspan]');
                if (tempatCell) {
                    const tempat = tempatCell.textContent.trim();
                    const visibleRows = visibleRowsByTempat[tempat] || [];
                    
                    if (visibleRows.length > 0 && visibleRows[0] === row) {
                        tempatCell.rowSpan = visibleRows.length;
                    } else if (visibleRows.length === 0) {
                        tempatCell.rowSpan = 1;
                    }
                }
            });
        });
    }
</script>
@endsection
