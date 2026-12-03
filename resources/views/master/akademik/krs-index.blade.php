@extends('core-themes.core-backpage')

@section('custom-css')
<link rel="stylesheet" href="{{ asset('dist/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" href="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.min.css') }}">

<style>
    /* ==========================================
       1. LAYOUT & RESPONSIVE FIXES
       ========================================== */
    .nav-tabs {
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 1rem;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
    }
    
    .nav-tabs .nav-item {
        flex-shrink: 0;
    }
    
    .nav-tabs .nav-link {
        border: 1px solid transparent;
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        white-space: nowrap;
    }
    
    .nav-tabs .nav-link.active {
        color: #495057;
        background-color: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: #e9ecef #e9ecef #dee2e6;
        isolation: isolate;
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-top: 1rem;
    }
    
    .table th,
    .table td {
        vertical-align: middle;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
    }
    
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    [data-bs-theme="dark"] .table thead th {
        background-color: #2d3748 !important;
        color: #e2e8f0 !important;
        border-color: #4a5568 !important;
    }
    
    [data-bs-theme="light"] .table thead th {
        background-color: #f8f9fa !important;
        color: #495057 !important;
        border-color: #dee2e6 !important;
    }
    
    [data-bs-theme="dark"] .table td .text-secondary small {
        color: #a0aec0 !important;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .nav-tabs {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .nav-tabs .nav-link {
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .table th,
        .table td {
            padding: 0.5rem;
            font-size: 0.875rem;
        }
    }
    
    .tab-content {
        margin-top: 0;
    }
    
    .btn-list .btn {
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .btn-list .btn:last-child {
        margin-right: 0;
    }

    /* ==========================================
       2. FIX WARNA TEKS TAB & LABEL DI DARK MODE 
       ========================================== */
    [data-bs-theme="dark"] .nav-tabs .nav-link {
        color: #a0aec0 !important; 
    }
    
    [data-bs-theme="dark"] .nav-tabs .nav-link:hover {
        color: #f8f9fa !important; 
    }
    
    [data-bs-theme="dark"] .nav-tabs .nav-link.active {
        color: #ffffff !important; 
        background-color: #1e293b !important; 
        border-color: #334155 #334155 transparent !important;
    }

    [data-bs-theme="dark"] .dataTables_wrapper label {
        color: #e2e8f0 !important;
    }
    
    [data-bs-theme="dark"] .dataTables_info {
        color: #a0aec0 !important;
    }

    .nav-tabs .nav-link .badge {
        color: #ffffff !important;
    }

    /* ==========================================
       3. FIX WARNA TEKS TAB DI LIGHT MODE 
       ========================================== */
    [data-bs-theme="light"] .nav-tabs .nav-link.active,
    html:not([data-bs-theme="dark"]) .nav-tabs .nav-link.active {
        color: #1e293b !important; 
    }

    [data-bs-theme="light"] .nav-tabs .nav-link,
    html:not([data-bs-theme="dark"]) .nav-tabs .nav-link {
        color: #64748b !important; 
    }

    /* ==========================================
       4. FIX DROPDOWN EXPORT (HANYA UNTUK TOMBOL EXPORT)
       ========================================== */
    
    /* Batasi hanya untuk dropdown di dalam .card-actions agar tidak merusak sidebar */
    .card-actions .dropdown-menu {
        background-color: #ffffff !important; 
        border: 1px solid rgba(0,0,0,.15) !important;
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
        z-index: 9999 !important;
    }

    /* Pastikan warna teks gelap di Light Mode khusus area ini */
    [data-bs-theme="light"] .card-actions .dropdown-menu .dropdown-item,
    html:not([data-bs-theme="dark"]) .card-actions .dropdown-menu .dropdown-item {
        color: #1e293b !important; 
    }

    /* Hover effect untuk Light Mode */
    .card-actions .dropdown-menu .dropdown-item:hover,
    .card-actions .dropdown-menu .dropdown-item:focus {
        background-color: #f8f9fa !important;
        color: #1e293b !important;
    }

    /* Dark Mode Dropdown Fix khusus tombol export */
    [data-bs-theme="dark"] .card-actions .dropdown-menu {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }
    
    [data-bs-theme="dark"] .card-actions .dropdown-menu .dropdown-item {
        color: #e2e8f0 !important;
    }

    /* Hover effect untuk Dark Mode */
    [data-bs-theme="dark"] .card-actions .dropdown-menu .dropdown-item:hover,
    [data-bs-theme="dark"] .card-actions .dropdown-menu .dropdown-item:focus {
        background-color: #334155 !important;
        color: #ffffff !important;
    }
    
    /* Jika ada class text-white dari bawaan tema, netralkan */
    .card-actions .dropdown-menu .dropdown-item.text-white {
        color: inherit !important;
    }

    /* ==========================================
       5. FIX & STYLING MODAL KUNCI KRS
       ========================================== */
    #modalToggleLockKrs .alert {
        display: block !important;
        border-radius: 8px;
    }

    #modalToggleLockKrs .alert .alert-message {
        flex: 1 1 auto;
        line-height: 1.5;
    }

    .semester-grid-container {
        border-radius: 8px;
        padding: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(0, 0, 0, 0.15);
    }

    [data-bs-theme="light"] .semester-grid-container,
    html:not([data-bs-theme="dark"]) .semester-grid-container {
        background: #f8fafc;
        border-color: #e2e8f0;
    }

    .semester-select-tile {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        width: 100% !important;
        padding: 9px 8px !important;
        margin: 0 !important;
        border-radius: 6px !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        background-color: rgba(255, 255, 255, 0.04) !important;
        color: #94a3b8 !important;
        cursor: pointer !important;
        transition: all 0.15s ease-in-out !important;
        user-select: none !important;
        box-sizing: border-box !important;
    }

    [data-bs-theme="light"] .semester-select-tile,
    html:not([data-bs-theme="dark"]) .semester-select-tile {
        border-color: #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #475569 !important;
    }

    .semester-select-tile:hover {
        border-color: #f59f00 !important;
        color: #f59f00 !important;
    }

    .semester-select-tile.is-active {
        border-color: #f59f00 !important;
        background-color: rgba(245, 159, 0, 0.15) !important;
        color: #f59f00 !important;
        font-weight: 700 !important;
        box-shadow: 0 0 0 1px #f59f00 inset !important;
    }

    [data-bs-theme="light"] .semester-select-tile.is-active,
    html:not([data-bs-theme="dark"]) .semester-select-tile.is-active {
        border-color: #d97706 !important;
        background-color: #fffbeb !important;
        color: #b45309 !important;
        box-shadow: 0 0 0 1px #d97706 inset !important;
    }

    .semester-select-tile .semester-checkbox {
        float: none !important;
        margin: 0 !important;
        position: static !important;
        flex-shrink: 0 !important;
        width: 16px !important;
        height: 16px !important;
        cursor: pointer !important;
        accent-color: #f59f00 !important;
    }

    .semester-select-tile .semester-text {
        font-size: 0.85rem !important;
        letter-spacing: -0.01em !important;
        line-height: 1 !important;
        white-space: nowrap !important;
    }

    /* ==========================================
       MODAL EXPORT ABSENSI (DARK & LIGHT MODE)
       ========================================== */
    .export-format-title {
        font-size: 0.95rem;
        font-weight: 700;
        margin-bottom: 3px;
        color: #0f172a;
        transition: color 0.15s ease-in-out;
    }
    .export-format-desc {
        font-size: 0.8rem;
        line-height: 1.45;
        color: #64748b;
        transition: color 0.15s ease-in-out;
    }

    /* Light mode styling */
    [data-bs-theme="light"] .export-format-title,
    html:not([data-bs-theme="dark"]) .export-format-title {
        color: #0f172a !important;
    }
    [data-bs-theme="light"] .export-format-desc,
    html:not([data-bs-theme="dark"]) .export-format-desc {
        color: #64748b !important;
    }

    /* Dark mode styling */
    [data-bs-theme="dark"] .export-format-title,
    .theme-dark .export-format-title,
    body.theme-dark .export-format-title {
        color: #f8fafc !important;
    }
    [data-bs-theme="dark"] .export-format-desc,
    .theme-dark .export-format-desc,
    body.theme-dark .export-format-desc {
        color: #94a3b8 !important;
    }

    /* Format selection card styling */
    #modalExportAbsensiKrs .form-selectgroup-label {
        border-radius: 8px !important;
        border: 1px solid rgba(0, 0, 0, 0.12) !important;
        background-color: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    #modalExportAbsensiKrs .form-selectgroup-input:checked + .form-selectgroup-label {
        border-color: #206bc4 !important;
        background-color: rgba(32, 107, 196, 0.05) !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .form-selectgroup-label,
    .theme-dark #modalExportAbsensiKrs .form-selectgroup-label {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .form-selectgroup-label:hover,
    .theme-dark #modalExportAbsensiKrs .form-selectgroup-label:hover {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .form-selectgroup-input:checked + .form-selectgroup-label,
    .theme-dark #modalExportAbsensiKrs .form-selectgroup-input:checked + .form-selectgroup-label {
        border-color: #38bdf8 !important;
        background-color: rgba(56, 189, 248, 0.12) !important;
        box-shadow: 0 0 0 1px #38bdf8 !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .form-selectgroup-input:checked + .form-selectgroup-label .export-format-title,
    .theme-dark #modalExportAbsensiKrs .form-selectgroup-input:checked + .form-selectgroup-label .export-format-title {
        color: #38bdf8 !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .text-muted,
    .theme-dark #modalExportAbsensiKrs .text-muted {
        color: #94a3b8 !important;
    }

    [data-bs-theme="dark"] #modalExportAbsensiKrs .link-secondary,
    .theme-dark #modalExportAbsensiKrs .link-secondary {
        color: #cbd5e1 !important;
    }
    [data-bs-theme="dark"] #modalExportAbsensiKrs .link-secondary:hover,
    .theme-dark #modalExportAbsensiKrs .link-secondary:hover {
        color: #ffffff !important;
    }

    /* Responsive Header & Action Buttons on Mobile */
    @media (max-width: 767.98px) {
        .krs-card-header {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
            padding: 1rem !important;
        }
        .krs-card-header .card-title {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .krs-card-header .card-title .badge {
            margin-left: 0 !important;
        }
        .krs-card-header .card-actions {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
        }
        .krs-card-header .card-actions .btn-list {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            gap: 8px !important;
        }
        .krs-card-header .card-actions .btn-list > .btn,
        .krs-card-header .card-actions .btn-list > .dropdown,
        .krs-card-header .card-actions .btn-list > form {
            width: 100% !important;
        }
        .krs-card-header .card-actions .btn-list .dropdown .btn {
            width: 100% !important;
            text-align: center !important;
        }
    }

    /* Badge Contrast Fix in Dark Mode */
    .badge.bg-success, [data-bs-theme="dark"] .badge.bg-success, .theme-dark .badge.bg-success {
        background-color: #16a34a !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<div class="row row-deck row-cards">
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
                                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12l2 2l4 -4" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ $totalKrs }} Total KRS
                                </div>
                                <div class="text-secondary">
                                    Semua KRS mahasiswa
                                </div>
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
                                        <path d="M12 9v4" />
                                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ $pendingApproval }} Menunggu Persetujuan
                                </div>
                                <div class="text-secondary">
                                    KRS yang disubmit mahasiswa
                                </div>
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
                                        <path d="M5 12l5 5l10 -10" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ $approved }} Disetujui
                                </div>
                                <div class="text-secondary">
                                    KRS yang sudah disetujui
                                </div>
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
                                <span class="bg-danger text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ $rejected }} Ditolak
                                </div>
                                <div class="text-secondary">
                                    KRS yang ditolak
                                </div>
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
                                <span class="bg-secondary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M8 8a3.5 3 0 0 1 3.5 -3h1a3.5 3 0 0 1 3.5 3a3 3 0 0 1 1 3v1a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-1a3 3 0 0 1 1 -3" />
                                        <path d="M12 17v1a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2v-1" />
                                        <path d="M12 12v5" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    {{ $draft }} Draft
                                </div>
                                <div class="text-secondary">
                                    KRS belum disubmit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header krs-card-header">
                <h3 class="card-title">
                    Manajemen KRS Mahasantri
                    @if(isset($webs) && $webs->isKrsLocked())
                        <span class="badge bg-danger ms-2" title="{{ $webs->getLockedSemestersLabel() }}">
                            <i class="fas fa-lock me-1"></i> Pengisian KRS Dikunci: {{ $webs->getLockedSemestersLabel() }}
                        </span>
                    @else
                        <span class="badge bg-success text-white ms-2"><i class="fas fa-lock-open me-1"></i> Pengisian KRS Terbuka</span>
                    @endif
                </h3>
                <div class="card-actions">
                    <div class="btn-list">
                        @if(isset($webs) && $webs->isKrsLocked())
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalToggleLockKrs">
                                <i class="fas fa-sliders-h me-1"></i> Atur Kunci KRS ({{ $webs->getLockedSemestersLabel() }})
                            </button>
                            <form action="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-toggle-lock') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="lock_status" value="0">
                                <button type="submit" class="btn btn-outline-success" onclick="return confirm('Buka kembali akses pengisian KRS untuk seluruh semester?')">
                                    <i class="fas fa-lock-open me-1"></i> Buka Kunci
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalToggleLockKrs">
                                <i class="fas fa-lock me-1"></i> Kunci Pengisian KRS
                            </button>
                        @endif

                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkApprovalModal" {{ $pendingApproval == 0 ? 'disabled' : '' }}>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                            Setujui Massal
                            <span class="badge bg-white text-primary ms-2" id="selectedCountBadge" style="display: none;">0</span>
                        </button>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    <path d="M9 15l2 2l4 -4" />
                                </svg>
                                Export Excel
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="exportDropdown" style="z-index: 1060;">
                                <li>
                                    <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#modalExportAbsensiKrs">
                                        <i class="fas fa-clipboard-list text-primary me-2"></i> Rekap KRS
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-export', ['type' => 'all']) }}">
                                        <i class="fas fa-file-excel text-success me-2"></i> Semua Data (Gabung 1 Sheet)
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-export', ['type' => 'kelas']) }}">
                                        <i class="fas fa-users text-primary me-2"></i> Ringkasan per Kelas (Multi-Sheet)
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-export', ['type' => 'semester']) }}">
                                        <i class="fas fa-calendar-alt text-info me-2"></i> Ringkasan per Semester (Multi-Sheet)
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-export', ['type' => 'matkul']) }}">
                                        <i class="fas fa-book-open text-warning me-2"></i> Detail per Mata Kuliah (Multi-Sheet)
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column">
                    <ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a href="#tabs-all" class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab">
                                <span class="d-none d-sm-inline">Semua</span>
                                <span class="d-sm-none">All</span>
                                <span class="badge bg-primary ms-1">{{ $totalKrs }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#tabs-pending" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                                <span class="d-none d-sm-inline">Menunggu Persetujuan</span>
                                <span class="d-sm-none">Pending</span>
                                <span class="badge bg-warning ms-1">{{ $pendingApproval }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#tabs-approved" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                                <span class="d-none d-sm-inline">Disetujui</span>
                                <span class="d-sm-none">Approved</span>
                                <span class="badge bg-success ms-1">{{ $approved }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#tabs-rejected" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                                <span class="d-none d-sm-inline">Ditolak</span>
                                <span class="d-sm-none">Rejected</span>
                                <span class="badge bg-danger ms-1">{{ $rejected }}</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="#tabs-draft" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab">
                                <span class="d-none d-sm-inline">Draft</span>
                                <span class="d-sm-none">Draft</span>
                                <span class="badge bg-secondary ms-1">{{ $draft }}</span>
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane active show" id="tabs-all" role="tabpanel">
                            <div class="table-responsive">
                                @include('master.akademik.partials.krs-table', ['krsData' => $krsAll, 'showBulkActions' => true])
                            </div>
                        </div>
                        <div class="tab-pane" id="tabs-pending" role="tabpanel">
                            <div class="table-responsive">
                                @include('master.akademik.partials.krs-table', ['krsData' => $krsSubmitted, 'showBulkActions' => true])
                            </div>
                        </div>
                        <div class="tab-pane" id="tabs-approved" role="tabpanel">
                            <div class="table-responsive">
                                @include('master.akademik.partials.krs-table', ['krsData' => $krsApproved, 'showBulkActions' => false])
                            </div>
                        </div>
                        <div class="tab-pane" id="tabs-rejected" role="tabpanel">
                            <div class="table-responsive">
                                @include('master.akademik.partials.krs-table', ['krsData' => $krsRejected, 'showBulkActions' => false])
                            </div>
                        </div>
                        <div class="tab-pane" id="tabs-draft" role="tabpanel">
                            @if($draft > 0)
                            <style>
                                .krs-draft-banner {
                                    background: rgba(245, 159, 0, 0.1);
                                    border: 1px solid rgba(245, 159, 0, 0.3);
                                }
                                .krs-draft-title {
                                    color: #b45309;
                                }
                                [data-bs-theme="dark"] .krs-draft-title,
                                body.theme-dark .krs-draft-title {
                                    color: #ffc107 !important;
                                }
                                .krs-draft-desc {
                                    color: var(--tblr-body-color, #2d3748);
                                    opacity: 0.9;
                                }
                                [data-bs-theme="dark"] .krs-draft-banner,
                                body.theme-dark .krs-draft-banner {
                                    background: rgba(245, 159, 0, 0.14) !important;
                                    border-color: rgba(245, 159, 0, 0.4) !important;
                                }
                            </style>
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-3 rounded krs-draft-banner">
                                <div class="d-flex align-items-center mb-2 mb-md-0">
                                    <span class="badge bg-warning text-dark me-3 p-2 shadow-sm" style="font-size: 1.25rem;">
                                        <i class="fas fa-file-signature"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold krs-draft-title" style="font-size: 1rem; letter-spacing: 0.2px;">
                                            {{ $draft }} Mahasantri Memiliki KRS Berstatus Draft
                                        </div>
                                        <div class="small krs-draft-desc">
                                            Santri telah memilih mata kuliah namun belum menekan 'Ajukan KRS'. Anda dapat mengirimkan pengingat notifikasi/email atau langsung membantu men-submitkan KRS mereka.
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-warning shadow-sm" id="btnRemindAllDraft">
                                        <i class="fas fa-bullhorn me-1"></i> Ingatkan Semua Santri
                                    </button>
                                    <button type="button" class="btn btn-success shadow-sm" id="btnBulkSubmitDraft">
                                        <i class="fas fa-paper-plane me-1"></i> Submitkan Semua Draft
                                    </button>
                                </div>
                            </div>
                            @endif
                            <div class="table-responsive">
                                @include('master.akademik.partials.krs-table', ['krsData' => $krsDraft, 'showBulkActions' => false])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="bulkApprovalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Setujui KRS Terpilih?</div>
                <div>Apakah Anda yakin ingin menyetujui semua KRS yang dipilih?</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmBulkApproval">Ya, Setujui</button>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="rejectionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="rejectionForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Tolak KRS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="rejection_reason" rows="4" placeholder="Masukkan alasan penolakan KRS..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak KRS</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KUNCI / ATUR PENGISIAN KRS --}}
<div class="modal modal-blur fade" id="modalToggleLockKrs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-toggle-lock') }}" method="POST">
                @csrf
                <input type="hidden" name="lock_status" value="1">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-lock text-warning me-2"></i> Pengaturan Kunci Pengisian KRS Mahasantri
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @php
                        $isCurrentlyLocked = isset($webs) && $webs->isKrsLocked();
                        $currentLockedSemesters = isset($webs) ? $webs->getLockedSemesters() : [];
                        $isAllLocked = empty($currentLockedSemesters);
                    @endphp

                    @if($isCurrentlyLocked)
                        <div class="alert alert-warning mb-3">
                            <div class="d-flex align-items-start gap-2">
                                <i class="fas fa-info-circle text-warning mt-1 flex-shrink-0"></i>
                                <div class="alert-message">
                                    Saat ini KRS sedang dikunci untuk: <strong>{{ $webs->getLockedSemestersLabel() }}</strong>. Anda dapat mengubah pilihan semester di bawah atau membuka kunci.
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning mb-3">
                            <div class="d-flex align-items-start gap-2">
                                <i class="fas fa-exclamation-triangle text-warning mt-1 flex-shrink-0"></i>
                                <div class="alert-message">
                                    Mahasantri pada semester yang dikunci <strong>tidak dapat membuat, mengedit, atau mensubmit KRS</strong>. Mahasantri hanya dapat melihat riwayat KRS mereka.
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold m-0">Pilih Semester yang Dikunci</label>
                            <label class="d-flex align-items-center gap-2 m-0 cursor-pointer user-select-none" for="checkAllSemesters">
                                <input class="form-check-input m-0" type="checkbox" id="checkAllSemesters" name="lock_all_semesters" value="1" {{ $isAllLocked ? 'checked' : '' }} style="cursor: pointer; float: none !important; accent-color: #f59f00;">
                                <span class="fw-normal small text-secondary">Kunci Semua Semester</span>
                            </label>
                        </div>
                        
                        <div class="semester-grid-container">
                            <div class="row g-2">
                                @for($s = 1; $s <= 8; $s++)
                                    @php
                                        $isChecked = $isAllLocked || in_array($s, $currentLockedSemesters, true);
                                    @endphp
                                    <div class="col-6 col-sm-3">
                                        <label class="semester-select-tile {{ $isChecked ? 'is-active' : '' }}" for="smt_{{ $s }}">
                                            <input class="semester-checkbox" type="checkbox" name="locked_semesters[]" value="{{ $s }}" id="smt_{{ $s }}" {{ $isChecked ? 'checked' : '' }}>
                                            <span class="semester-text">Semester {{ $s }}</span>
                                        </label>
                                    </div>
                                @endfor
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">Centang semester yang ingin dinonaktifkan pengisian KRS-nya.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pesan Pemberitahuan untuk Mahasantri</label>
                        <textarea class="form-control" name="lock_message" rows="3" placeholder="Masukkan pesan pemberitahuan...">{{ isset($webs) ? $webs->getKrsLockMessage() : 'Silahkan tunggu sampai pemberitahuan bisa isi KRS.' }}</textarea>
                        <small class="text-muted">Pesan ini akan tampil di layar mahasantri saat pengisian KRS pada semesternya dikunci.</small>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                    <div class="d-flex gap-2">
                        @if($isCurrentlyLocked)
                            <button type="button" class="btn btn-outline-success" onclick="document.getElementById('formUnlockAll').submit();">
                                <i class="fas fa-lock-open me-1"></i> Buka Kunci Semua
                            </button>
                        @endif
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i> Simpan Pengaturan Kunci
                        </button>
                    </div>
                </div>
            </form>
            @if($isCurrentlyLocked)
                <form id="formUnlockAll" action="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-toggle-lock') }}" method="POST" style="display: none;">
                    @csrf
                    <input type="hidden" name="lock_status" value="0">
                </form>
            @endif
        </div>
    </div>
</div>

{{-- MODAL EXPORT REKAP KRS UNTUK ABSENSI KELAS --}}
<div class="modal modal-blur fade" id="modalExportAbsensiKrs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route((isset($spref) ? $spref : '') . 'akademik.krs-export-absensi') }}" method="GET">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-clipboard-list me-2"></i> Export Rekap KRS
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-start gap-2 mb-3 py-2 px-3">
                        <i class="fas fa-shield-alt text-info mt-1 flex-shrink-0 fs-5"></i>
                        <div class="small">
                            <strong>Prinsip Filter Ketat:</strong> Sistem hanya merekap pengisian KRS <strong>terbaru / mutakhir</strong> masing-masing mahasiswa. Riwayat semester masa lalu (misal semester 1-4) otomatis diabaikan sehingga nama mahasiswa tidak dobel.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">1. Format Lembar Excel <span class="text-danger">*</span></label>
                        <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column gap-2">
                            <label class="form-selectgroup-item flex-fill">
                                <input type="radio" name="format" value="presensi_14" class="form-selectgroup-input" checked>
                                <div class="form-selectgroup-label d-flex align-items-center p-3 text-start">
                                    <div class="me-3">
                                        <span class="form-selectgroup-check"></span>
                                    </div>
                                    <div>
                                        <div class="export-format-title">
                                            <i class="fas fa-calendar-check text-success me-1"></i> Format Resmi Absensi Kampus (14 Pertemuan)
                                        </div>
                                        <div class="export-format-desc">
                                            Template standar siap cetak: Lengkap dengan Kop Ma'had Aly, info Dosen/Mata Kuliah/Kelas, kolom 1 s/d 14, dan % Hadir.
                                        </div>
                                    </div>
                                </div>
                            </label>
                            <label class="form-selectgroup-item flex-fill">
                                <input type="radio" name="format" value="daftar_peserta" class="form-selectgroup-input">
                                <div class="form-selectgroup-label d-flex align-items-center p-3 text-start">
                                    <div class="me-3">
                                        <span class="form-selectgroup-check"></span>
                                    </div>
                                    <div>
                                        <div class="export-format-title">
                                            <i class="fas fa-list-ol text-primary me-1"></i> Daftar Peserta Kelas Sederhana
                                        </div>
                                        <div class="export-format-desc">
                                            Data mahasiswa, NIM, L/P, Kelas, Semester KRS, Total SKS, Status KRS, dan Tahun Akademik.
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">2. Filter Semester</label>
                            <select name="semester" class="form-select">
                                <option value="all" selected>Semua Semester (KRS Terbaru Mahasiswa)</option>
                                @for($sem = 1; $sem <= 8; $sem++)
                                    <option value="{{ $sem }}">Khusus Semester {{ $sem }}</option>
                                @endfor
                            </select>
                            <small class="text-muted">Pilih semester jika hanya ingin kelas semester tertentu.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">3. Filter Kelas</label>
                            <select name="kelas_id" class="form-select">
                                <option value="all" selected>Semua Kelas (1 Sheet per Kelas)</option>
                                @if(isset($kelasList) && $kelasList->isNotEmpty())
                                    @foreach($kelasList as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <small class="text-muted">Setiap kelas akan dibuatkan tab Sheet terpisah di Excel.</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">4. Tahun Akademik</label>
                            <select name="tahun_akademik_id" class="form-select">
                                <option value="all">Semua Tahun Akademik</option>
                                @if(isset($tahunAkademikList) && $tahunAkademikList->isNotEmpty())
                                    @foreach($tahunAkademikList as $taka)
                                        <option value="{{ $taka->id }}" {{ (isset($activeTahunAkademik) && $activeTahunAkademik->id == $taka->id) ? 'selected' : '' }}>
                                            {{ $taka->name }} {{ (strtolower($taka->status ?? '') === 'aktif') ? '(Aktif)' : '' }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">5. Status KRS</label>
                            <select name="status_krs" class="form-select">
                                <option value="approved_submitted" selected>Disetujui (Approved) & Submitted</option>
                                <option value="approved_only">Hanya Disetujui (Approved)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i> Download Rekap KRS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('dist/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('dist/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>

<script>
$(document).ready(function() {
    // 1. Inisialisasi DataTables
    $('.table').each(function() {
        var currentTable = $(this);

        // Mencari posisi kolom yang punya class 'sort-tanggal'
        var dateColumnIndex = currentTable.find('thead th.sort-tanggal').index();

        // Jika ketemu, set agar urut terbaru (desc), jika tidak ada tetap kosong
        var initialOrder = (dateColumnIndex > -1) ? [[ dateColumnIndex, "desc" ]] : [];

        currentTable.DataTable({
            "pageLength": 10,
            "ordering": true,
            "order": initialOrder,
            "language": {
                "search": "Cari data:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari total _TOTAL_ data",
                "emptyTable": '<div class="empty"><div class="empty-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clipboard-off text-secondary" width="64" height="64" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5.575 5.597a2 2 0 0 0 -.575 1.403v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2m0 -4v-8a2 2 0 0 0 -2 -2h-2" /><path d="M9 5a2 2 0 0 1 2 -2h2a2 2 0 1 1 0 4h-2" /><path d="M3 3l18 18" /></svg></div><p class="empty-title">Tidak ada data KRS</p><p class="empty-subtitle text-secondary">Belum ada KRS yang tersedia untuk ditampilkan.</p></div>',
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });

    // Tab pertama (#tabs-all) sudah memiliki class .active.show dari HTML server,
    // sehingga tidak perlu setTimeout klik ulang & forced reflow columns.adjust() saat awal load.

    // ==========================================
    // FITUR DRAG TO SELECT CHECKBOX
    // ==========================================
    let isDragging = false;
    let dragCheckState = false;

    // 1. Saat klik mouse ditahan pada checkbox
    $(document).on('mousedown', '.bulk-approval-checkbox', function(e) {
        isDragging = true;
        dragCheckState = !$(this).prop('checked');
    });

    // 2. Saat mouse digeser melewati area kolom yang ada checkbox-nya
    $(document).on('mouseenter', 'td:has(.bulk-approval-checkbox)', function(e) {
        if (isDragging) {
            let checkbox = $(this).find('.bulk-approval-checkbox');
            checkbox.prop('checked', dragCheckState);
            checkbox.trigger('change');
        }
    });

    // 3. Saat klik mouse dilepas di mana saja di layar
    $(window).on('mouseup', function() {
        isDragging = false;
    });
    // ==========================================

    const bulkApprovalBtn = document.querySelector('[data-bs-target="#bulkApprovalModal"]');
    const confirmBulkApprovalBtn = document.getElementById('confirmBulkApproval');

    // 2. Fungsi sakti untuk mengecek checkbox di SELURUH HALAMAN DataTables
    function updateBulkApprovalButton() {
        let activeTable = $('.tab-pane.active .table').DataTable();
        let checkedBoxes = $('input[type="checkbox"].bulk-approval-checkbox:checked', activeTable.cells().nodes());
        let count = checkedBoxes.length;
        
        let badge = $('#selectedCountBadge'); 
        
        if (count > 0) {
            if (bulkApprovalBtn) bulkApprovalBtn.disabled = false;
            badge.text(count).show();
        } else {
            if (bulkApprovalBtn) bulkApprovalBtn.disabled = true;
            badge.hide();
        }
    }

    // 3. Event ketika "Select All" diklik
    $(document).on('change', '.select-all-krs', function() {
        let isChecked = $(this).prop('checked');
        let currentTable = $(this).closest('table').DataTable();
        
        $('input[type="checkbox"].bulk-approval-checkbox', currentTable.cells().nodes()).prop('checked', isChecked);
        updateBulkApprovalButton();
    });

    // 4. Event ketika checkbox individual diklik
    $(document).on('change', '.bulk-approval-checkbox', function() {
        updateBulkApprovalButton();
    });

    // 5. Reset tombol kalau user pindah Tab & Paksa DataTables Render Ulang
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        updateBulkApprovalButton();
    });

    // 6. Eksekusi pengiriman data (Bulk Approve)
    if (confirmBulkApprovalBtn) {
        confirmBulkApprovalBtn.addEventListener('click', function() {
            let activeTable = $('.tab-pane.active .table').DataTable();
            let checkedBoxes = $('input[type="checkbox"].bulk-approval-checkbox:checked', activeTable.cells().nodes());
        
        let krsIds = [];
        checkedBoxes.each(function() {
            krsIds.push($(this).val());
        });
        
        if (krsIds.length > 0) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route((isset($spref) ? $spref : "") . "akademik.krs-bulk-approve") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            krsIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'krs_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        }
        });
    }

    // 7. Modal Penolakan (Reject)
    const rejectionForm = document.getElementById('rejectionForm');
    
    $(document).on('click', '.reject-krs-btn', function() {
        const krsId = $(this).data('krs-id');
        let urlTolak = "{{ route((isset($spref) ? $spref : '') . 'akademik.krs-reject', ':id') }}";
        rejectionForm.action = urlTolak.replace(':id', krsId);
    });

    // 8. Pengaturan Checkbox Kunci KRS per Semester
    function updateSemesterTileState() {
        $('.semester-checkbox').each(function() {
            var isChecked = $(this).is(':checked');
            $(this).closest('.semester-select-tile').toggleClass('is-active', isChecked);
        });
    }

    $(document).on('change', '#checkAllSemesters', function() {
        var isChecked = $(this).is(':checked');
        $('.semester-checkbox').prop('checked', isChecked);
        updateSemesterTileState();
    });

    $(document).on('change', '.semester-checkbox', function() {
        $(this).closest('.semester-select-tile').toggleClass('is-active', $(this).is(':checked'));
        const total = $('.semester-checkbox').length;
        const checked = $('.semester-checkbox:checked').length;
        $('#checkAllSemesters').prop('checked', total === checked);
    });

    // Helper safeSwal agar tidak pernah error jika Swal belum terload
    function safeSwal(opts) {
        if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
            return Swal.fire(opts);
        }
        // Fallback native dialog jika SweetAlert tidak terdeteksi
        const cleanMsg = (opts.title ? opts.title + '\n\n' : '') + 
                         (opts.html ? opts.html.replace(/<br\s*[\/]?>/gi, '\n').replace(/<[^>]*>/g, '') : (opts.text || ''));
        if (opts.showCancelButton) {
            const confirmed = window.confirm(cleanMsg);
            return Promise.resolve({ isConfirmed: confirmed });
        } else {
            window.alert(cleanMsg);
            return Promise.resolve({ isConfirmed: true });
        }
    }

    // 9. Handlers Pengingat & Submit KRS Draft
    $(document).on('click', '.btn-remind-krs', function(e) {
        e.preventDefault();
        const btn = $(this);
        const url = btn.data('url');
        const name = btn.data('name');
        const sks = btn.data('sks');
        const email = btn.data('email');

        safeSwal({
            title: 'Kirim Pengingat KRS?',
            html: `Kirim pengingat ajukan KRS kepada <strong>${name}</strong> (${sks} SKS)?<br><br><small class="text-muted">Notifikasi akan dikirim ke portal mahasantri ${email ? 'dan email (' + email + ')' : '(santri belum set email di profil)'}.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59f00',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-bell me-1"></i> Ya, Kirim Pengingat',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Mengirim...');
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Terkirim');
                        safeSwal({
                            icon: 'success',
                            title: 'Pengingat Terkirim!',
                            text: res.message || 'Pengingat berhasil dikirim ke mahasantri.'
                        });
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-bell me-1"></i> Ingatkan');
                        safeSwal({
                            icon: 'error',
                            title: 'Gagal',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.btn-force-submit-krs', function(e) {
        e.preventDefault();
        const btn = $(this);
        const url = btn.data('url');
        const name = btn.data('name');
        const sks = btn.data('sks');

        safeSwal({
            title: 'Bantu Ajukan (Submit) KRS?',
            html: `Anda akan mengajukan KRS milik <strong>${name}</strong> sejumlah <strong>${sks} SKS</strong>.<br><br>Status KRS akan langsung berubah dari <strong>Draft</strong> menjadi <strong>Menunggu Persetujuan</strong>.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Ya, Submitkan Sekarang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...');
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        safeSwal({
                            icon: 'success',
                            title: 'KRS Berhasil Disubmit!',
                            text: res.message || 'Status KRS kini Menunggu Persetujuan.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Submitkan');
                        safeSwal({
                            icon: 'error',
                            title: 'Gagal',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '#btnRemindAllDraft', function(e) {
        e.preventDefault();
        const url = '{{ route((isset($spref) ? $spref : "") . "akademik.krs-bulk-remind-draft") }}';
        
        safeSwal({
            title: 'Ingatkan Semua Santri (Draft)?',
            html: 'Kirim notifikasi portal dan email pengingat serentak ke seluruh mahasantri yang KRS-nya masih berstatus Draft?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f59f00',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-bullhorn me-1"></i> Ya, Ingatkan Semua',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                if (typeof Swal !== 'undefined' && typeof Swal.showLoading === 'function') {
                    Swal.fire({
                        title: 'Mengirim Pengingat...',
                        html: 'Mohon tunggu, sedang memproses pengiriman notifikasi & email.',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        safeSwal({
                            icon: 'success',
                            title: 'Selesai!',
                            text: res.message || 'Pengingat berhasil dikirim ke mahasantri.'
                        });
                    },
                    error: function(xhr) {
                        safeSwal({
                            icon: 'error',
                            title: 'Gagal',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '#btnBulkSubmitDraft', function(e) {
        e.preventDefault();
        const url = '{{ route((isset($spref) ? $spref : "") . "akademik.krs-bulk-submit-draft") }}';
        
        safeSwal({
            title: 'Submitkan Semua KRS Draft?',
            html: 'Seluruh KRS berstatus Draft yang sudah memilih mata kuliah akan langsung diajukan serentak menjadi <strong>Menunggu Persetujuan</strong>.<br><br>Lanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2fb344',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Ya, Submitkan Semua',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                if (typeof Swal !== 'undefined' && typeof Swal.showLoading === 'function') {
                    Swal.fire({
                        title: 'Memproses KRS...',
                        html: 'Mohon tunggu, sedang mengajukan KRS draft.',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        safeSwal({
                            icon: 'success',
                            title: 'Berhasil Diajukan!',
                            text: res.message || 'KRS draft berhasil disubmit.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        safeSwal({
                            icon: 'error',
                            title: 'Gagal',
                            text: (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.'
                        });
                    }
                });
            }
        });
    });

}); 
</script>
@endsection