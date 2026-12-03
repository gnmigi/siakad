@extends('core-themes.core-backpage')

@section('custom-css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .badge-preset-prestasi { background-color: #206bc4; color: #fff; }
    .badge-preset-tahfidz { background-color: #2fb344; color: #fff; }
    .badge-preset-keluarga_asatidz { background-color: #4299e1; color: #fff; }
    .badge-preset-kurang_mampu { background-color: #f59f00; color: #fff; }
    .badge-preset-yayasan { background-color: #6f42c1; color: #fff; }
    .badge-preset-lainnya { background-color: #6c757d; color: #fff; }

    /* Select2 Bootstrap 5 & Tabler Theme Compatibility */
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid var(--tblr-border-color, #2b3c58) !important;
        font-size: 0.875rem !important;
        min-height: 42px !important;
        border-radius: 4px !important;
        background-color: var(--tblr-bg-surface, #1b2434) !important;
        color: var(--tblr-body-color, #ffffff) !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple {
        padding: 6px 10px !important;
        min-height: 48px !important;
        background-color: var(--tblr-bg-surface, #1b2434) !important;
        border: 1px solid var(--tblr-border-color, #2b3c58) !important;
        border-radius: 6px !important;
        cursor: text !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        padding: 0 !important;
        margin: 0 !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        background-color: #206bc4 !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        color: #fff !important;
        font-size: 0.825rem !important;
        font-weight: 500 !important;
        padding: 4px 10px !important;
        border-radius: 4px !important;
        margin: 2px 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.15) !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff !important;
        margin-right: 6px !important;
        font-weight: bold !important;
        border: none !important;
        background: transparent !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ffc9c9 !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search.select2-search--inline {
        flex: 1 1 200px !important;
        min-width: 180px !important;
        margin: 2px 0 !important;
        display: flex !important;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search__field {
        width: 100% !important;
        min-width: 180px !important;
        height: 34px !important;
        line-height: 24px !important;
        color: var(--tblr-body-color, #ffffff) !important;
        font-size: 0.875rem !important;
        margin: 0 !important;
        padding: 4px 8px !important;
        background: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: #206bc4 !important;
        box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.25) !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: var(--tblr-border-color, #2b3c58) !important;
        background-color: var(--tblr-bg-surface, #1b2434) !important;
        z-index: 1060 !important;
        box-shadow: 0 10px 25px rgba(0,0,0,.35) !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown .select2-search__field {
        background-color: var(--tblr-bg-surface-secondary, #151d2a) !important;
        border: 1px solid var(--tblr-border-color, #2b3c58) !important;
        color: var(--tblr-body-color, #ffffff) !important;
        border-radius: 4px !important;
        padding: 6px 12px !important;
    }
    .select2-container--bootstrap-5 .select2-results__option {
        color: var(--tblr-body-color, #ffffff) !important;
        font-size: 0.875rem !important;
        padding: 8px 12px !important;
        border-bottom: 1px solid rgba(255,255,255,0.05) !important;
    }
    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: #206bc4 !important;
        color: #fff !important;
    }
    .select2-container--bootstrap-5 .select2-results__option[aria-selected=true] {
        background-color: rgba(32, 107, 196, 0.25) !important;
        color: #58a6ff !important;
    }
    [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection {
        background-color: #1b2434 !important;
        border-color: #2b3c58 !important;
        color: #fff !important;
    }
    [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-dropdown {
        background-color: #1b2434 !important;
        border-color: #2b3c58 !important;
    }
    [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-dropdown .select2-search__field {
        background-color: #151d2a !important;
        border-color: #2b3c58 !important;
        color: #fff !important;
    }

    /* Clean, spacious Action Buttons */
    .beasiswa-actions-wrap {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
    }
    .beasiswa-btn-action {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        max-width: 32px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 6px !important;
        border: 1px solid transparent !important;
        transition: all 0.2s ease !important;
        cursor: pointer;
    }
    .beasiswa-btn-action .icon {
        width: 16px !important;
        height: 16px !important;
        margin: 0 !important; /* Overrides Tabler negative margin which caused border overlap */
    }
    /* Edit (Amber) */
    .beasiswa-btn-edit {
        background-color: rgba(245, 159, 0, 0.12) !important;
        color: #f59f00 !important;
        border-color: rgba(245, 159, 0, 0.35) !important;
    }
    .beasiswa-btn-edit:hover {
        background-color: #f59f00 !important;
        color: #ffffff !important;
        border-color: #f59f00 !important;
    }
    /* Status Toggle */
    .beasiswa-btn-status-active {
        background-color: rgba(108, 117, 125, 0.12) !important;
        color: #adb5bd !important;
        border-color: rgba(108, 117, 125, 0.35) !important;
    }
    .beasiswa-btn-status-active:hover {
        background-color: #6c757d !important;
        color: #ffffff !important;
        border-color: #6c757d !important;
    }
    .beasiswa-btn-status-inactive {
        background-color: rgba(47, 179, 68, 0.12) !important;
        color: #2fb344 !important;
        border-color: rgba(47, 179, 68, 0.35) !important;
    }
    .beasiswa-btn-status-inactive:hover {
        background-color: #2fb344 !important;
        color: #ffffff !important;
        border-color: #2fb344 !important;
    }
    /* Delete (Red) */
    .beasiswa-btn-delete {
        background-color: rgba(214, 57, 57, 0.12) !important;
        color: #d63939 !important;
        border-color: rgba(214, 57, 57, 0.35) !important;
    }
    .beasiswa-btn-delete:hover {
        background-color: #d63939 !important;
        color: #ffffff !important;
        border-color: #d63939 !important;
    }
</style>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <!-- Stat Cards -->
    <div class="col-12">
        <div class="row row-cards">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                        <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">{{ $totalBeasiswa }} Total Penerima</div>
                                <div class="text-secondary">Seluruh data beasiswa</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-success text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M9 12l2 2l4 -4" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">{{ $activeBeasiswa }} Aktif</div>
                                <div class="text-secondary">Beasiswa sedang berlaku</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-info text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 15m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M10 7h4" />
                                        <path d="M10 18v 1a2 2 0 0 0 2 2h0a2 2 0 0 0 2 -2v-1" />
                                        <path d="M12 3v4" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">{{ $fullBeasiswa }} Beasiswa Penuh (100%)</div>
                                <div class="text-secondary">Bebas biaya 100%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-warning text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M17 17m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="M7 7m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="M6 18l12 -12" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">{{ $partialBeasiswa }} Beasiswa Parsial</div>
                                <div class="text-secondary">Potongan sebagian (e.g. 50%)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Daftar Penerima Beasiswa</h3>
                    <p class="card-subtitle text-muted mb-0">Kelola mahasiswa penerima beasiswa, potongan biaya kuliah, dan masa berlaku.</p>
                </div>
                <div class="card-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBeasiswa">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Tambah Beasiswa Mahasantri
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="card-body border-bottom py-3">
                <form method="GET" action="{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIM..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="preset" class="form-select" onchange="this.form.submit()">
                            <option value="all">Semua Kategori Preset</option>
                            @foreach($presets as $key => $label)
                                <option value="{{ $key }}" {{ request('preset') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="all">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.index') }}" class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>Mahasantri</th>
                            <th>Kategori Preset</th>
                            <th>Keterangan Internal (Admin)</th>
                            <th>Besaran Potongan</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beasiswas as $item)
                        <tr>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">{{ $item->mahasiswa->name ?? 'N/A' }}</div>
                                        <div class="text-secondary small">
                                            NIM: {{ $item->mahasiswa->numb_nim ?: ($item->mahasiswa->nim ?: '-') }} | 
                                            {{ $item->mahasiswa->prodi->name ?? '-' }} (Sem {{ $item->mahasiswa->semester ?? '-' }})
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = 'badge-preset-' . $item->kategori_preset;
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ $item->preset_label }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $item->nama_beasiswa_internal }}</div>
                                <div class="text-muted small">
                                    <i class="fas fa-eye text-primary me-1" title="Label di Mahasantri"></i>
                                    Tampil di Mhs: <em>"{{ $item->label_publik ?: 'Beasiswa' }}"</em>
                                </div>
                            </td>
                            <td>
                                @if($item->jenis_potongan === 'percentage')
                                    @if((float)$item->nilai_potongan >= 100)
                                        <span class="badge bg-success-lt fw-bold fs-6">100% (Gratis Penuh)</span>
                                    @else
                                        <span class="badge bg-warning-lt fw-bold fs-6">{{ (int)$item->nilai_potongan }}% Diskon</span>
                                    @endif
                                @else
                                    <span class="badge bg-info-lt fw-bold fs-6">Rp {{ number_format($item->nilai_potongan, 0, ',', '.') }}</span>
                                @endif
                                <div class="text-muted small mt-1">Cakupan: {{ strtoupper($item->cakupan_tagihan) }}</div>
                            </td>
                            <td>
                                <div class="text-secondary">
                                    Semester {{ $item->berlaku_mulai_semester }} s.d. {{ $item->berlaku_sampai_semester }}
                                </div>
                                @if($item->berlaku_sampai_tanggal)
                                    <div class="small text-muted">s.d. {{ \Carbon\Carbon::parse($item->berlaku_sampai_tanggal)->format('d/m/Y') }}</div>
                                @endif
                            </td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="beasiswa-actions-wrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary apply-bills-btn py-1 px-3 d-inline-flex align-items-center gap-1" 
                                            data-id="{{ $item->id }}" 
                                            data-name="{{ $item->mahasiswa->name ?? '' }}"
                                            title="Terapkan potongan ke tagihan yang belum dibayar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="15" height="15" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 !important;">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                        </svg>
                                        <span>Terapkan</span>
                                    </button>
                                    <button type="button" class="beasiswa-btn-action beasiswa-btn-edit edit-beasiswa-btn"
                                            data-beasiswa='@json($item)'
                                            title="Edit data beasiswa">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                            <path d="M13.5 6.5l4 4" />
                                        </svg>
                                    </button>
                                    <form action="{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.toggle-status', $item->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit" class="beasiswa-btn-action {{ $item->is_active ? 'beasiswa-btn-status-active' : 'beasiswa-btn-status-inactive' }}" title="{{ $item->is_active ? 'Nonaktifkan Beasiswa' : 'Aktifkan Beasiswa' }}">
                                            @if($item->is_active)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <circle cx="12" cy="12" r="9" />
                                                    <line x1="5.7" y1="5.7" x2="18.3" y2="18.3" />
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M5 12l5 5l10 -10" />
                                                </svg>
                                            @endif
                                        </button>
                                    </form>
                                    <form action="{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus beasiswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="beasiswa-btn-action beasiswa-btn-delete" title="Hapus Beasiswa">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <line x1="4" y1="7" x2="20" y2="7" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary mb-2" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                                </svg>
                                <div>Belum ada data mahasiswa penerima beasiswa.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($beasiswas->hasPages())
            <div class="card-footer d-flex align-items-center">
                {{ $beasiswas->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tambah Beasiswa -->
<div class="modal modal-blur fade" id="modalTambahBeasiswa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                            <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                        </svg>
                        Tambah Beasiswa Mahasantri
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Mahasiswa Search & Multi-Select with Quick Bulk Filter -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label required fw-bold mb-0">Pilih Mahasantri Penerima</label>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-pill btn-outline-primary py-1 px-3" id="btnToggleBulkFilter">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.828 4.828a2 2 0 0 0 -.586 1.414v4.172l-4 -2v-2.172a2 2 0 0 0 -.586 -1.414l-4.828 -4.828a2 2 0 0 1 -.586 -1.414v-2.172z" />
                                    </svg>
                                    Pilih Cepat per Prodi/Kelas
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 d-none" id="btnClearSelectedMhs">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                    Kosongkan
                                </button>
                            </div>
                        </div>

                        <!-- Select2 Multi-Select Element -->
                        <select name="mahasiswa_ids[]" id="tambah_mahasiswa_id" class="form-select" multiple="multiple" style="width: 100%;" required>
                        </select>

                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                                Ketik <strong>Nama</strong> atau <strong>NIM</strong> untuk mencari instan (bisa pilih banyak sekaligus).
                            </small>
                            <span class="badge bg-primary-lt fw-bold" id="selectedMhsCount">0 mahasantri dipilih</span>
                        </div>

                        <!-- Panel Filter Cepat Massal (Collapsible) -->
                        <div class="card mt-2 d-none shadow-sm" id="panelBulkFilter" style="border: 1px dashed #206bc4; background: rgba(32, 107, 196, 0.05);">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-bold text-primary small">
                                        <i class="fas fa-layer-group me-1"></i> Pilih Sekaligus per Kriteria Prodi / Kelas
                                    </div>
                                    <button type="button" class="btn-close btn-sm" id="btnCloseBulkFilter" aria-label="Close"></button>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <label class="form-label small mb-1">Program Studi</label>
                                        <select id="bulk_filter_prodi" class="form-select form-select-sm">
                                            <option value="">-- Semua Prodi --</option>
                                            @foreach($prodis ?? [] as $pr)
                                                <option value="{{ $pr->id }}">{{ $pr->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Kelas</label>
                                        <select id="bulk_filter_kelas" class="form-select form-select-sm">
                                            <option value="">-- Semua Kelas --</option>
                                            @foreach($kelasList ?? [] as $kl)
                                                <option value="{{ $kl->id }}">{{ $kl->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Semester</label>
                                        <select id="bulk_filter_semester" class="form-select form-select-sm">
                                            <option value="">-- Semua --</option>
                                            @for($s = 1; $s <= 8; $s++)
                                                <option value="{{ $s }}">Sem {{ $s }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex justify-content-end">
                                    <button type="button" class="btn btn-sm btn-info" id="btnApplyBulkFilter">
                                        <i class="fas fa-plus-circle me-1"></i> Masukkan Semua Mahasantri yang Cocok
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Kategori Preset -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label required fw-bold">Kategori Preset</label>
                            <select name="kategori_preset" id="tambah_kategori_preset" class="form-select" required onchange="presetChanged(this, 'tambah_nama_beasiswa_internal')">
                                <option value="prestasi">🎓 Beasiswa Prestasi</option>
                                <option value="tahfidz">🕌 Beasiswa Tahfidz Al-Qur'an</option>
                                <option value="keluarga_asatidz">👨‍👩‍👧‍👦 Beasiswa Keluarga Asatidz & Karyawan</option>
                                <option value="kurang_mampu">🤝 Beasiswa Kurang Mampu / Yatim Dhuafa</option>
                                <option value="yayasan">🏛️ Beasiswa Yayasan / Mitra Donatur</option>
                                <option value="lainnya">✍️ Lainnya / Khusus</option>
                            </select>
                        </div>

                        <!-- Nilai Potongan -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label required fw-bold">Besaran Potongan Beasiswa</label>
                            <div class="input-group">
                                <input type="number" name="nilai_potongan" class="form-control" value="100" min="1" max="100" required>
                                <select name="jenis_potongan" class="form-select" style="max-width: 100px;">
                                    <option value="percentage" selected>%</option>
                                    <option value="nominal">Rp</option>
                                </select>
                            </div>
                            <small class="text-muted">Masukkan 100 untuk beasiswa penuh (gratis total), atau 50 untuk potongan 50%.</small>
                        </div>
                    </div>

                    <!-- Keterangan Internal Admin -->
                    <div class="mb-3">
                        <label class="form-label required fw-bold">
                            Keterangan Lengkap Internal (Admin & Keuangan)
                        </label>
                        <input type="text" name="nama_beasiswa_internal" id="tambah_nama_beasiswa_internal" class="form-control" placeholder="Contoh: Beasiswa Prestasi Akademik - SK Yayasan No. 10/2026" value="Beasiswa Prestasi" required>
                        <small class="text-muted">Keterangan ini <strong>hanya terlihat oleh Admin dan Keuangan</strong> (misal: rincian SK, alasan, donatur).</small>
                    </div>

                    <!-- Label Publik Mahasiswa -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Label Tampilan untuk Mahasantri (Portal & Invoice)
                        </label>
                        <input type="text" name="label_publik" class="form-control" value="Beasiswa" placeholder="Beasiswa">
                        <small class="text-info">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-info me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                <path d="M12 12l0 2.5" />
                            </svg>
                            <strong>Privasi Mahasantri:</strong> Di portal mahasantri hanya akan tertulis label ini (tanpa embel-embel "kurang mampu" dll).
                        </small>
                    </div>

                    <div class="row">
                        <!-- Cakupan Tagihan -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Cakupan Tagihan</label>
                            <select name="cakupan_tagihan" class="form-select" required>
                                <option value="all" selected>Semua Tagihan (SPP & Registrasi)</option>
                                <option value="spp">Hanya SPP / Per Semester</option>
                                <option value="registrasi">Hanya Registrasi Awal</option>
                            </select>
                        </div>

                        <!-- Mulai Semester -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Berlaku Mulai Semester</label>
                            <input type="number" name="berlaku_mulai_semester" class="form-control" value="1" min="1" max="14" required>
                        </div>

                        <!-- Sampai Semester -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Sampai Semester</label>
                            <input type="number" name="berlaku_sampai_semester" class="form-control" value="8" min="1" max="14" required>
                            <small class="text-muted">Semester 8 = sampai lulus normal.</small>
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan (Internal)</label>
                        <textarea name="catatan_internal" class="form-control" rows="2" placeholder="Catatan syarat IPK minimal, nomor berkas, rekomendasi dll..."></textarea>
                    </div>

                    <!-- Checkbox Langsung Terapkan -->
                    <div class="mb-2">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="apply_to_bills" value="1" checked>
                            <span class="form-check-label fw-bold">Langsung sesuaikan potongan ke tagihan aktif mahasiswa ini yang belum dibayar</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M14 4l0 4l-6 0l0 -4" />
                        </svg>
                        Simpan Data Beasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Beasiswa -->
<div class="modal modal-blur fade" id="modalEditBeasiswa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="formEditBeasiswa" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                            <path d="M13.5 6.5l4 4" />
                        </svg>
                        Edit Beasiswa Mahasantri
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2" id="edit_mhs_info">
                        Mahasiswa: <strong id="edit_mhs_name">-</strong> (<span id="edit_mhs_nim">-</span>)
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required fw-bold">Kategori Preset</label>
                            <select name="kategori_preset" id="edit_kategori_preset" class="form-select" required>
                                <option value="prestasi">🎓 Beasiswa Prestasi</option>
                                <option value="tahfidz">🕌 Beasiswa Tahfidz Al-Qur'an</option>
                                <option value="keluarga_asatidz">👨‍👩‍👧‍👦 Beasiswa Keluarga Asatidz & Karyawan</option>
                                <option value="kurang_mampu">🤝 Beasiswa Kurang Mampu / Yatim Dhuafa</option>
                                <option value="yayasan">🏛️ Beasiswa Yayasan / Mitra Donatur</option>
                                <option value="lainnya">✍️ Lainnya / Khusus</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required fw-bold">Besaran Potongan</label>
                            <div class="input-group">
                                <input type="number" name="nilai_potongan" id="edit_nilai_potongan" class="form-control" required>
                                <select name="jenis_potongan" id="edit_jenis_potongan" class="form-select" style="max-width: 100px;">
                                    <option value="percentage">%</option>
                                    <option value="nominal">Rp</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required fw-bold">Keterangan Lengkap Internal (Admin)</label>
                        <input type="text" name="nama_beasiswa_internal" id="edit_nama_beasiswa_internal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Label Tampilan untuk Mahasantri</label>
                        <input type="text" name="label_publik" id="edit_label_publik" class="form-control" value="Beasiswa">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Cakupan Tagihan</label>
                            <select name="cakupan_tagihan" id="edit_cakupan_tagihan" class="form-select" required>
                                <option value="all">Semua Tagihan</option>
                                <option value="spp">Hanya SPP / Per Semester</option>
                                <option value="registrasi">Hanya Registrasi Awal</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Mulai Semester</label>
                            <input type="number" name="berlaku_mulai_semester" id="edit_berlaku_mulai_semester" class="form-control" min="1" max="14" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-bold">Sampai Semester</label>
                            <input type="number" name="berlaku_sampai_semester" id="edit_berlaku_sampai_semester" class="form-control" min="1" max="14" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="catatan_internal" id="edit_catatan_internal" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="apply_to_bills" value="1">
                            <span class="form-check-label">Terapkan perubahan potongan ini ke tagihan aktif yang belum dibayar</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M14 4l0 4l-6 0l0 -4" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function presetChanged(selectElem, targetInputId) {
    let preset = selectElem.value;
    let target = document.getElementById(targetInputId);
    let defaults = {
        'prestasi': 'Beasiswa Prestasi Akademik',
        'tahfidz': 'Beasiswa Tahfidz Al-Qur\'an',
        'keluarga_asatidz': 'Beasiswa Keluarga Asatidz & Karyawan',
        'kurang_mampu': 'Beasiswa Kurang Mampu / Yatim Dhuafa',
        'yayasan': 'Beasiswa Yayasan Al-Amin',
        'lainnya': 'Beasiswa Khusus'
    };
    if (target && defaults[preset]) {
        target.value = defaults[preset];
    }
}

$(document).ready(function() {
    let searchUrl = "{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.search-mahasiswa') }}";
    let $mhsSelect = $('#tambah_mahasiswa_id');

    // Inisialisasi Select2 dengan AJAX Search (Live Search)
    $mhsSelect.select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#modalTambahBeasiswa'),
        placeholder: 'Ketik Nama atau NIM mahasantri untuk mencari...',
        allowClear: true,
        closeOnSelect: false, // Mempermudah memilih beberapa mahasantri sekaligus tanpa dropdown tertutup
        ajax: {
            url: searchUrl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    term: params.term || '',
                    limit: 30
                };
            },
            processResults: function (data) {
                return {
                    results: data.results || data
                };
            },
            cache: true
        },
        templateResult: function(item) {
            if (!item.id) return item.text;
            return $(`
                <div class="py-1">
                    <div class="fw-bold text-primary">${item.name}</div>
                    <div class="small text-muted d-flex align-items-center gap-1 mt-1">
                        <span class="badge bg-secondary-lt">NIM: ${item.nim}</span>
                        <span>${item.prodi} ${item.kelas ? ' • ' + item.kelas : ''} (Sem ${item.semester})</span>
                    </div>
                </div>
            `);
        },
        templateSelection: function(item) {
            if (!item.id) return item.text;
            if (item.name) {
                return item.name + (item.nim && item.nim !== 'Tanpa NIM' ? ' (' + item.nim + ')' : '');
            }
            return item.text || item.id;
        },
        minimumInputLength: 0
    });

    // Auto-clear input ketikan saat memilih mahasantri agar tidak perlu hapus manual
    $mhsSelect.on('select2:select', function(e) {
        let $select = $(this);
        setTimeout(function() {
            let $search = $select.siblings('.select2-container').find('.select2-search__field');
            $search.val('').trigger('input');
        }, 30);
    });

    // Update counter badge mahasantri terpilih
    $mhsSelect.on('change', function() {
        let count = ($(this).val() || []).length;
        $('#selectedMhsCount').text(count + ' mahasantri dipilih');
        if (count > 0) {
            $('#btnClearSelectedMhs').removeClass('d-none');
            $('#selectedMhsCount').removeClass('bg-primary-lt').addClass('bg-primary text-white');
        } else {
            $('#btnClearSelectedMhs').addClass('d-none');
            $('#selectedMhsCount').removeClass('bg-primary text-white').addClass('bg-primary-lt');
        }
    });

    // Tombol kosongkan pilihan
    $('#btnClearSelectedMhs').on('click', function() {
        $mhsSelect.empty().val(null).trigger('change');
    });

    // Toggle Panel Filter Cepat Massal
    $('#btnToggleBulkFilter').on('click', function() {
        $('#panelBulkFilter').toggleClass('d-none');
    });
    $('#btnCloseBulkFilter').on('click', function() {
        $('#panelBulkFilter').addClass('d-none');
    });

    // Terapkan Filter Cepat Massal
    $('#btnApplyBulkFilter').on('click', function() {
        let prodiId = $('#bulk_filter_prodi').val();
        let kelasId = $('#bulk_filter_kelas').val();
        let semester = $('#bulk_filter_semester').val();

        if (!prodiId && !kelasId && !semester) {
            Swal.fire('Perhatian', 'Pilih minimal salah satu kriteria (Prodi, Kelas, atau Semester) untuk filter.', 'warning');
            return;
        }

        let btn = $(this);
        let origText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Mencari...');

        fetch(`${searchUrl}?prodi_id=${prodiId}&kelas_id=${kelasId}&semester=${semester}&limit=500`)
            .then(res => res.json())
            .then(data => {
                let list = data.results || data;
                if (!list || list.length === 0) {
                    Swal.fire('Info', 'Tidak ditemukan mahasantri yang cocok dengan kriteria filter tersebut.', 'info');
                    return;
                }

                let currentVals = $mhsSelect.val() || [];
                let addedCount = 0;

                list.forEach(item => {
                    let idStr = item.id.toString();
                    if (!currentVals.includes(idStr)) {
                        let label = item.name ? (item.name + (item.nim && item.nim !== 'Tanpa NIM' ? ' (' + item.nim + ')' : '')) : (item.text || 'Mahasantri #' + item.id);
                        let newOption = new Option(label, item.id, true, true);
                        $(newOption).data('data', item);
                        $mhsSelect.append(newOption);
                        currentVals.push(idStr);
                        addedCount++;
                    }
                });

                $mhsSelect.val(currentVals).trigger('change');
                $('#panelBulkFilter').addClass('d-none');

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Memilih!',
                    text: `${addedCount} mahasantri berhasil dimasukkan ke daftar pilihan.`,
                    timer: 2000,
                    showConfirmButton: false
                });
            })
            .catch(err => {
                Swal.fire('Error', 'Gagal memuat data mahasantri: ' + err.message, 'error');
            })
            .finally(() => {
                btn.prop('disabled', false).html(origText);
            });
    });

    // Tangani focus keyboard Select2 di dalam Bootstrap 5 Modal dan reset saat ditutup
    $('#modalTambahBeasiswa').on('shown.bs.modal', function () {
        $(this).removeAttr('tabindex');
    }).on('hidden.bs.modal', function () {
        $mhsSelect.empty().val(null).trigger('change');
        $('#panelBulkFilter').addClass('d-none');
    });

    // Edit Beasiswa Modal Populate
    $('.edit-beasiswa-btn').on('click', function() {
        let data = $(this).data('beasiswa');
        let updateUrl = "{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.update', ':id') }}";
        $('#formEditBeasiswa').attr('action', updateUrl.replace(':id', data.id));

        $('#edit_mhs_name').text(data.mahasiswa ? data.mahasiswa.name : '-');
        $('#edit_mhs_nim').text(data.mahasiswa ? (data.mahasiswa.numb_nim || data.mahasiswa.nim || '-') : '-');
        $('#edit_kategori_preset').val(data.kategori_preset);
        $('#edit_nilai_potongan').val(parseInt(data.nilai_potongan));
        $('#edit_jenis_potongan').val(data.jenis_potongan);
        $('#edit_nama_beasiswa_internal').val(data.nama_beasiswa_internal);
        $('#edit_label_publik').val(data.label_publik || 'Beasiswa');
        $('#edit_cakupan_tagihan').val(data.cakupan_tagihan);
        $('#edit_berlaku_mulai_semester').val(data.berlaku_mulai_semester);
        $('#edit_berlaku_sampai_semester').val(data.berlaku_sampai_semester);
        $('#edit_catatan_internal').val(data.catatan_internal);

        $('#modalEditBeasiswa').modal('show');
    });

    // Apply to unpaid bills button
    $('.apply-bills-btn').on('click', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let url = "{{ route((isset($spref) ? $spref : '') . 'keuangan.beasiswa.apply-to-bills', ':id') }}";

        Swal.fire({
            title: 'Terapkan Potongan Beasiswa?',
            text: `Apakah Anda ingin menerapkan potongan beasiswa ini ke semua tagihan aktif milik ${name} yang belum dibayar?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Terapkan Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                fetch(url.replace(':id', id), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                })
                .catch(err => Swal.fire('Error!', err.message, 'error'));
            }
        });
    });
});
</script>
@endsection
