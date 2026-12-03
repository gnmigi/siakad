@extends('central.backpage.core-backpage-mahasiswa')

@section('custom-css')
<style>
    .risalah-hero-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 25px -5px rgba(15, 118, 110, 0.3);
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .risalah-hero-card::after {
        content: "";
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 220px;
        height: 220px;
        background: rgba(255, 255, 255, 0.07);
        border-radius: 50%;
        pointer-events: none;
    }
    .hero-subpill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 0.825rem;
        font-weight: 500;
        background: rgba(0, 0, 0, 0.25) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }
    .badge-pill-soft {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 0.825rem;
        font-weight: 500;
        background: rgba(0, 0, 0, 0.25) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }
    .hero-status-box {
        background: rgba(0, 0, 0, 0.25) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 12px;
        padding: 1rem;
        text-align: left;
    }
    .tier-step-card {
        background: var(--tblr-card-bg, #ffffff);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 12px;
        padding: 1.25rem;
        color: var(--tblr-body-color, #1e293b);
        transition: all 0.2s ease-in-out;
    }
    .tier-step-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -4px rgba(0,0,0,0.1);
    }
    .tier-step-card.active {
        border-color: #0d9488;
        background: rgba(13, 148, 136, 0.06);
    }
    .tier-step-card.approved {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.08);
    }
    .risalah-panel-box {
        background: var(--tblr-bg-surface-secondary, #f8fafc);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 8px;
        color: var(--tblr-body-color, #334155);
    }
    .arabic-text {
        font-family: 'Amiri', 'Traditional Arabic', 'Scheherazade New', serif;
        direction: rtl;
        font-size: 1.25rem;
        line-height: 1.8;
    }

    /* DARK MODE ENGINE: Force correct dark palettes on html & body */
    html[data-bs-theme="dark"],
    [data-bs-theme="dark"],
    body.theme-dark,
    .theme-dark {
        --tblr-card-bg: #182234;
        --tblr-card-cap-bg: #1c273c;
    }

    html[data-bs-theme="dark"] .card,
    [data-bs-theme="dark"] .card,
    body.theme-dark .card,
    .theme-dark .card {
        background-color: #182234 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
    }

    html[data-bs-theme="dark"] .card-header,
    [data-bs-theme="dark"] .card-header,
    body.theme-dark .card-header,
    .theme-dark .card-header {
        background-color: #1c273c !important;
        background: #1c273c !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }

    html[data-bs-theme="dark"] .card-title,
    [data-bs-theme="dark"] .card-title,
    body.theme-dark .card-title,
    .theme-dark .card-title {
        color: #ffffff !important;
    }

    html[data-bs-theme="dark"] .risalah-panel-box,
    [data-bs-theme="dark"] .risalah-panel-box,
    body.theme-dark .risalah-panel-box,
    .theme-dark .risalah-panel-box {
        background: rgba(255, 255, 255, 0.04) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #cbd5e1 !important;
    }

    html[data-bs-theme="dark"] .tier-step-card,
    [data-bs-theme="dark"] .tier-step-card,
    body.theme-dark .tier-step-card,
    .theme-dark .tier-step-card {
        background: #182234 !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #f1f5f9 !important;
    }

    html[data-bs-theme="dark"] .tier-step-card.active,
    [data-bs-theme="dark"] .tier-step-card.active,
    body.theme-dark .tier-step-card.active,
    .theme-dark .tier-step-card.active {
        background: rgba(13, 148, 136, 0.18) !important;
        border-color: #14b8a6 !important;
    }

    html[data-bs-theme="dark"] .tier-step-card.approved,
    [data-bs-theme="dark"] .tier-step-card.approved,
    body.theme-dark .tier-step-card.approved,
    .theme-dark .tier-step-card.approved {
        background: rgba(16, 185, 129, 0.18) !important;
        border-color: #10b981 !important;
    }

    html[data-bs-theme="dark"] .form-control,
    html[data-bs-theme="dark"] .form-select,
    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select,
    body.theme-dark .form-control,
    body.theme-dark .form-select {
        background-color: #101623 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
        color: #f8fafc !important;
    }

    html[data-bs-theme="dark"] .form-control:focus,
    html[data-bs-theme="dark"] .form-select:focus,
    [data-bs-theme="dark"] .form-control:focus,
    [data-bs-theme="dark"] .form-select:focus {
        border-color: #0d9488 !important;
        box-shadow: 0 0 0 0.2rem rgba(13, 148, 136, 0.25) !important;
    }

    html[data-bs-theme="dark"] .form-control::placeholder,
    [data-bs-theme="dark"] .form-control::placeholder {
        color: #64748b !important;
    }

    html[data-bs-theme="dark"] .form-control::file-selector-button,
    [data-bs-theme="dark"] .form-control::file-selector-button {
        background-color: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }

    html[data-bs-theme="dark"] .form-label,
    [data-bs-theme="dark"] .form-label,
    body.theme-dark .form-label {
        color: #e2e8f0 !important;
    }

    html[data-bs-theme="dark"] .form-text,
    [data-bs-theme="dark"] .form-text,
    body.theme-dark .form-text {
        color: #94a3b8 !important;
    }

    html[data-bs-theme="dark"] .modal-header,
    [data-bs-theme="dark"] .modal-header,
    body.theme-dark .modal-header {
        background-color: #1c273c !important;
        border-bottom-color: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
    }

    html[data-bs-theme="dark"] .modal-content,
    [data-bs-theme="dark"] .modal-content,
    body.theme-dark .modal-content {
        background-color: #131b29 !important;
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    html[data-bs-theme="dark"] .alert-warning,
    [data-bs-theme="dark"] .alert-warning {
        background-color: rgba(245, 158, 11, 0.12) !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        color: #fde68a !important;
    }

    html[data-bs-theme="dark"] .alert-warning .alert-title,
    [data-bs-theme="dark"] .alert-warning .alert-title {
        color: #fbbf24 !important;
    }

    html[data-bs-theme="dark"] .alert-warning .text-secondary,
    [data-bs-theme="dark"] .alert-warning .text-secondary {
        color: #cbd5e1 !important;
    }

    html[data-bs-theme="dark"] .table,
    [data-bs-theme="dark"] .table {
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html[data-bs-theme="dark"] .table thead th,
    [data-bs-theme="dark"] .table thead th {
        background-color: rgba(255, 255, 255, 0.03) !important;
        color: #94a3b8 !important;
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
    }

    html[data-bs-theme="dark"] .table td,
    [data-bs-theme="dark"] .table td {
        border-bottom-color: rgba(255, 255, 255, 0.06) !important;
        color: #cbd5e1 !important;
    }

    html[data-bs-theme="dark"] .nav-tabs .nav-link,
    [data-bs-theme="dark"] .nav-tabs .nav-link {
        color: #94a3b8 !important;
    }

    html[data-bs-theme="dark"] .nav-tabs .nav-link.active,
    [data-bs-theme="dark"] .nav-tabs .nav-link.active {
        color: #14b8a6 !important;
        background-color: #182234 !important;
        border-color: rgba(255, 255, 255, 0.1) rgba(255, 255, 255, 0.1) transparent !important;
    }

    /* Live Similarity & Pustaka Judul Styles (Light & Dark Mode) */
    .similarity-title {
        color: #1e293b;
        font-weight: 600;
    }
    .similarity-card-footer {
        background-color: #f8fafc;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
    }
    .pustaka-card-title {
        color: #0f172a;
    }

    html[data-bs-theme="dark"] .similarity-box-card,
    [data-bs-theme="dark"] .similarity-box-card,
    body.theme-dark .similarity-box-card {
        background-color: #151e2e !important;
        border-color: rgba(245, 158, 11, 0.35) !important;
    }
    html[data-bs-theme="dark"] .similarity-title,
    [data-bs-theme="dark"] .similarity-title,
    body.theme-dark .similarity-title {
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] .similarity-item-row,
    [data-bs-theme="dark"] .similarity-item-row,
    body.theme-dark .similarity-item-row {
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
    }
    html[data-bs-theme="dark"] .similarity-card-footer,
    [data-bs-theme="dark"] .similarity-card-footer,
    body.theme-dark .similarity-card-footer {
        background-color: rgba(255, 255, 255, 0.03) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    html[data-bs-theme="dark"] .pustaka-card-item,
    [data-bs-theme="dark"] .pustaka-card-item,
    body.theme-dark .pustaka-card-item {
        background-color: #16202f !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    html[data-bs-theme="dark"] .pustaka-card-title,
    [data-bs-theme="dark"] .pustaka-card-title,
    body.theme-dark .pustaka-card-title {
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] #modalPustakaJudul .modal-header,
    [data-bs-theme="dark"] #modalPustakaJudul .modal-header,
    body.theme-dark #modalPustakaJudul .modal-header {
        background-color: #1a2436 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    html[data-bs-theme="dark"] #modalPustakaJudul .modal-content,
    [data-bs-theme="dark"] #modalPustakaJudul .modal-content,
    body.theme-dark #modalPustakaJudul .modal-content {
        background-color: #111827 !important;
    }

    .btn-responsive-mobile {
        white-space: normal !important;
        word-wrap: break-word !important;
        overflow-wrap: anywhere !important;
        max-width: 100% !important;
        line-height: 1.35 !important;
        text-align: center !important;
        display: inline-flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.35rem;
    }

    @media (max-width: 1199.98px) {
        .risalah-hero-card .col-lg-5,
        .risalah-hero-card .col-lg-4 {
            width: 100%;
        }
        .btn-responsive-mobile {
            width: 100% !important;
        }
    }

    /* MOBILE RESPONSIVE OPTIMIZATIONS (Max Width 767.98px) */
    @media (max-width: 767.98px) {
        .risalah-hero-card {
            padding: 1.25rem 1rem !important;
            border-radius: 12px !important;
            margin-bottom: 1.25rem !important;
        }
        .risalah-hero-card h2.display-6 {
            font-size: 1.35rem !important;
            line-height: 1.3 !important;
        }
        .risalah-hero-card p {
            font-size: 0.85rem !important;
            margin-bottom: 1rem !important;
        }
        .badge-pill-soft,
        .hero-subpill {
            width: 100% !important;
            font-size: 0.8rem !important;
            padding: 8px 12px !important;
            justify-content: flex-start !important;
        }
        .hero-status-box {
            margin-top: 1rem !important;
            padding: 0.85rem !important;
        }
        .tier-step-card {
            padding: 1rem !important;
            margin-bottom: 0.5rem;
        }
        .btn-responsive-mobile {
            width: 100% !important;
            max-width: 100% !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            align-items: center !important;
            text-align: center !important;
            padding: 0.75rem 0.75rem !important;
            font-size: 0.85rem !important;
            line-height: 1.35 !important;
            box-sizing: border-box !important;
        }
        .page-header {
            margin-top: 0.5rem !important;
            margin-bottom: 1rem !important;
        }
        .page-header .page-title {
            font-size: 1.25rem !important;
        }
        #formPengajuan .card-body {
            padding: 1rem !important;
            overflow-x: hidden !important;
        }
        .nav-tabs .nav-item {
            flex: 1 1 100%;
        }
        .nav-tabs .nav-link {
            padding: 0.65rem 0.75rem;
            font-size: 0.85rem;
        }
        .alert {
            padding: 1rem !important;
        }
        .alert .fa-exclamation-triangle {
            font-size: 1.5rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container-xl">
    <!-- Page Header -->
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Portal Akademik Mahasantri</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-scroll text-teal me-2"></i>Risalah Ilmiah & Sidang Munaqasyah
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-teal-lt px-3 py-2 fs-6">
                    <i class="fas fa-calendar-check me-1"></i>Semester Aktif: {{ $tahunAkademik->nama_tahun ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Hero Card -->
    <div class="risalah-hero-card">
        <div class="row align-items-center position-relative" style="z-index: 1;">
            <div class="col-lg-7 col-xl-8">
                <div class="hero-subpill mb-3">
                    <i class="fas fa-graduation-cap"></i> Tahap Akhir Studi Mahasantri Ma'had Aly
                </div>
                <h2 class="display-6 fw-bold text-white mb-2">
                    {{ $tugasAkhir ? $tugasAkhir->status_label : 'Pengajuan Risalah Ilmiah' }}
                </h2>
                <p class="text-white text-opacity-80 mb-3" style="max-width: 620px;">
                    @if($tugasAkhir)
                        Progres risalah ilmiah Anda saat ini tercatat di sistem. Pantau verifikasi 3-tier, lakukan bimbingan berkala, dan daftarkan diri pada sidang munaqasyah setelah mendapat persetujuan ustadz pembimbing.
                    @else
                        Ajukan usulan judul risalah ilmiah / skripsi Anda untuk mendapatkan verifikasi berjenjang dari Dosen Penasehat Akademik (DPA), Bagian Fakultas, dan Kaprodi.
                    @endif
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-pill-soft">
                        <i class="fas fa-check-circle text-teal me-1"></i>SKS Lulus: <strong>{{ $totalSksLulus }} SKS</strong> (Syarat: {{ $minSksSyarat }} SKS)
                    </span>
                    <span class="badge-pill-soft">
                        <i class="fas fa-user-tie text-warning me-1"></i>DPA: {{ $dpa->nama_dosen ?? 'Belum Ditentukan' }}
                    </span>
                </div>
            </div>
            <div class="col-lg-5 col-xl-4 text-lg-end mt-3 mt-lg-0">
                @if($tugasAkhir)
                    <div class="hero-status-box">
                        <div class="small text-white text-opacity-75">Status Verifikasi Judul</div>
                        <div class="fw-bold fs-4 text-white mb-2">
                            @if($tugasAkhir->isFullyApproved())
                                <span class="text-success"><i class="fas fa-check-double me-1"></i>Sah Disetujui</span>
                            @elseif($tugasAkhir->status === 'ditolak')
                                <span class="text-danger"><i class="fas fa-times-circle me-1"></i>Ditolak</span>
                            @else
                                <span class="text-warning"><i class="fas fa-clock me-1"></i>Dalam Proses Review</span>
                            @endif
                        </div>
                        <div class="small text-white text-opacity-80">
                            <strong>Dospem 1:</strong> {{ $tugasAkhir->pembimbing1->nama_dosen ?? 'Menunggu Plotting' }}<br>
                            <strong>Dospem 2:</strong> {{ $tugasAkhir->pembimbing2->nama_dosen ?? 'Menunggu Plotting' }}
                        </div>
                    </div>
                @else
                    @if($isEligibleSks)
                        <a href="#formPengajuan" class="btn btn-light btn-lg text-teal fw-bold shadow-sm btn-responsive-mobile">
                            <i class="fas fa-plus-circle me-2"></i>Ajukan Judul Sekarang
                        </a>
                    @else
                        <button type="button" class="btn btn-secondary btn-lg opacity-75 shadow-sm btn-responsive-mobile" disabled title="SKS Belum Memenuhi (Minimal {{ $minSksSyarat }} SKS)">
                            <i class="fas fa-lock me-2"></i>SKS Belum Memenuhi ({{ $totalSksLulus }}/{{ $minSksSyarat }})
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Alert Cek Kelayakan SKS -->
    @if(!$isEligibleSks && !$tugasAkhir)
        <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm" role="alert" style="border-left: 5px solid #dc2626; background: rgba(220, 38, 38, 0.08);">
            <i class="fas fa-lock fs-1 text-danger me-3"></i>
            <div>
                <h4 class="alert-title fw-bold text-danger mb-1">Akses Pengajuan Judul Terkunci (SKS Belum Memenuhi Syarat)</h4>
                <div class="text-secondary">
                    Total SKS yang Anda tempuh & lulus saat ini adalah <strong>{{ $totalSksLulus }} SKS</strong> dari batas minimal yang diwajibkan <strong>{{ $minSksSyarat }} SKS</strong> (Kurang <strong>{{ $minSksSyarat - $totalSksLulus }} SKS</strong>). 
                    Anda dapat melihat panduan dan pustaka judul terdahulu, namun <strong>tidak dapat mengisi formulir atau mengajukan usulan judul risalah</strong> sampai syarat SKS terpenuhi. Silakan hubungi Dosen Penasehat Akademik (DPA) atau BAAK jika ada nilai yang belum masuk.
                </div>
            </div>
        </div>
    @endif

    @if($tugasAkhir)
        <!-- TRACKING VERIFIKASI 3-TIER -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <h3 class="card-title fw-bold m-0">
                    <i class="fas fa-tasks text-teal me-2"></i>Alur Verifikasi Berjenjang Usulan Judul
                </h3>
                @if($tugasAkhir->status === 'diajukan' && !$tugasAkhir->acc_dpa && !$tugasAkhir->acc_fakultas)
                    <form action="{{ route('mahasiswa.tugas-akhir.batalkan', $tugasAkhir->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan judul ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash-alt me-1"></i>Batalkan Pengajuan
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Step 1: DPA -->
                    <div class="col-md-4">
                        <div class="tier-step-card {{ $tugasAkhir->acc_dpa ? 'approved' : 'active' }}">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge {{ $tugasAkhir->acc_dpa ? 'bg-success' : 'bg-warning' }} text-white">
                                    Tahap 1
                                </span>
                                @if($tugasAkhir->acc_dpa)
                                    <span class="text-success fw-bold small"><i class="fas fa-check-circle me-1"></i>ACC DPA</span>
                                @else
                                    <span class="text-warning fw-bold small"><i class="fas fa-clock me-1"></i>Menunggu</span>
                                @endif
                            </div>
                            <h4 class="fw-bold mb-1">Dosen Penasehat (DPA)</h4>
                            <div class="text-muted small mb-2">
                                {{ $dpa->nama_dosen ?? 'Dosen Penasehat Akademik' }}
                            </div>
                            <p class="small text-secondary mb-0">
                                @if($tugasAkhir->acc_dpa)
                                    <i class="fas fa-calendar-alt me-1"></i>Disetujui: {{ $tugasAkhir->acc_dpa_at ? $tugasAkhir->acc_dpa_at->format('d/m/Y H:i') : '-' }}<br>
                                    @if($tugasAkhir->acc_dpa_catatan)
                                        <em>"{{ $tugasAkhir->acc_dpa_catatan }}"</em>
                                    @endif
                                @else
                                    Menunggu review awal kelayakan risalah santri perwalian.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Step 2: Fakultas / BAAK -->
                    <div class="col-md-4">
                        <div class="tier-step-card {{ $tugasAkhir->acc_fakultas ? 'approved' : ($tugasAkhir->acc_dpa ? 'active' : '') }}">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge {{ $tugasAkhir->acc_fakultas ? 'bg-success' : 'bg-secondary' }} text-white">
                                    Tahap 2
                                </span>
                                @if($tugasAkhir->acc_fakultas)
                                    <span class="text-success fw-bold small"><i class="fas fa-check-circle me-1"></i>ACC Fakultas</span>
                                @else
                                    <span class="text-muted fw-bold small"><i class="fas fa-hourglass-start me-1"></i>Pemeriksaan</span>
                                @endif
                            </div>
                            <h4 class="fw-bold mb-1">Fakultas / BAAK</h4>
                            <div class="text-muted small mb-2">
                                {{ $tugasAkhir->accFakultasUser->name ?? 'Staf Pelayanan Akademik' }}
                            </div>
                            <p class="small text-secondary mb-0">
                                @if($tugasAkhir->acc_fakultas)
                                    <i class="fas fa-calendar-alt me-1"></i>Diverifikasi: {{ $tugasAkhir->acc_fakultas_at ? $tugasAkhir->acc_fakultas_at->format('d/m/Y H:i') : '-' }}<br>
                                    @if($tugasAkhir->acc_fakultas_catatan)
                                        <em>"{{ $tugasAkhir->acc_fakultas_catatan }}"</em>
                                    @endif
                                @else
                                    Verifikasi syarat administratif, SKS, dan status akademik.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Kaprodi -->
                    <div class="col-md-4">
                        <div class="tier-step-card {{ $tugasAkhir->acc_kaprodi ? 'approved' : ($tugasAkhir->isFullyApproved() ? 'approved' : '') }}">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge {{ $tugasAkhir->acc_kaprodi ? 'bg-success' : ($tugasAkhir->isFullyApproved() ? 'bg-teal' : 'bg-secondary') }} text-white">
                                    Tahap 3
                                </span>
                                @if($tugasAkhir->acc_kaprodi)
                                    <span class="text-success fw-bold small"><i class="fas fa-check-circle me-1"></i>ACC Kaprodi</span>
                                @elseif($tugasAkhir->isFullyApproved())
                                    <span class="text-teal fw-bold small"><i class="fas fa-check me-1"></i>Sah (DPA+Fakultas)</span>
                                @else
                                    <span class="text-muted fw-bold small"><i class="fas fa-hourglass-start me-1"></i>Pengesahan</span>
                                @endif
                            </div>
                            <h4 class="fw-bold mb-1">Ketua Program Studi</h4>
                            <div class="text-muted small mb-2">
                                {{ $tugasAkhir->accKaprodiDosen->nama_dosen ?? 'Kaprodi Takhasus' }}
                            </div>
                            <p class="small text-secondary mb-0">
                                @if($tugasAkhir->acc_kaprodi)
                                    <i class="fas fa-calendar-alt me-1"></i>Disahkan: {{ $tugasAkhir->acc_kaprodi_at ? $tugasAkhir->acc_kaprodi_at->format('d/m/Y H:i') : '-' }}<br>
                                    @if($tugasAkhir->acc_kaprodi_catatan)
                                        <em>"{{ $tugasAkhir->acc_kaprodi_catatan }}"</em>
                                    @endif
                                @else
                                    Pengesahan takhasus dan penetapan Dosen Pembimbing resmi.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NAV TABS UTAMA: DETAIL JUDUL, LOGBOOK BIMBINGAN, & SIDANG -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header border-bottom">
                <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                    <li class="nav-item">
                        <a href="#tab-detail" class="nav-link active" data-bs-toggle="tab">
                            <i class="fas fa-info-circle me-2"></i>Detail Usulan Risalah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-bimbingan" class="nav-link {{ !$tugasAkhir->isFullyApproved() ? 'disabled' : '' }}" data-bs-toggle="tab">
                            <i class="fas fa-comments me-2"></i>Logbook Bimbingan
                            <span class="badge bg-teal ms-2">{{ $tugasAkhir->bimbingans->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#tab-sidang" class="nav-link {{ !$tugasAkhir->isFullyApproved() ? 'disabled' : '' }}" data-bs-toggle="tab">
                            <i class="fas fa-user-graduate me-2"></i>Seminar & Sidang Munaqasyah
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body tab-content">
                <!-- TAB 1: DETAIL USULAN -->
                <div class="tab-pane active show" id="tab-detail">
                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="fw-bold mb-2">{{ $tugasAkhir->judul }}</h3>
                            @if($tugasAkhir->judul_arab)
                                <div class="p-3 risalah-panel-box mb-3">
                                    <div class="small text-muted mb-1">Judul Risalah (Bahasa Arab):</div>
                                    <div class="arabic-text">{{ $tugasAkhir->judul_arab }}</div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="fw-bold text-muted small text-uppercase">Ringkasan / Latar Belakang Masalah:</label>
                                <div class="p-3 risalah-panel-box lh-lg mt-1">
                                    {!! nl2br(e($tugasAkhir->abstrak)) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 border-start-lg mt-3 mt-lg-0">
                            <h4 class="fw-bold mb-3">Informasi Risalah</h4>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="text-muted">Bidang Kajian:</span>
                                    <span class="fw-bold">{{ $tugasAkhir->bidang_kajian ?? 'Umum / Takhasus' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="text-muted">Tahun Akademik:</span>
                                    <span class="fw-bold">{{ $tugasAkhir->tahunAkademik->nama_tahun ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="text-muted">Tanggal Diajukan:</span>
                                    <span class="fw-bold">{{ $tugasAkhir->created_at->format('d M Y') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="text-muted">Dospem I (Materi):</span>
                                    <span class="fw-bold text-teal">{{ $tugasAkhir->pembimbing1->nama_dosen ?? 'Belum Ditunjuk' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="text-muted">Dospem II (Metodologi):</span>
                                    <span class="fw-bold text-teal">{{ $tugasAkhir->pembimbing2->nama_dosen ?? 'Belum Ditunjuk' }}</span>
                                </li>
                            </ul>

                            @if($tugasAkhir->berkas_proposal)
                                <a href="{{ asset('storage/' . $tugasAkhir->berkas_proposal) }}" target="_blank" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-file-pdf me-2"></i>Unduh Berkas Proposal PDF
                                </a>
                            @endif

                            <div class="card bg-light-lt border p-3 mt-2">
                                <div class="fw-bold small text-dark mb-2">
                                    <i class="fas fa-print me-1 text-teal"></i>Cetak Berkas Pendaftaran & Persetujuan:
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('mahasiswa.tugas-akhir.cetak-lembar-persetujuan', ['jenis' => 'sempro']) }}" target="_blank" class="btn btn-sm btn-outline-primary text-start">
                                        <i class="fas fa-file-signature me-1"></i>Lembar Persetujuan Sempro (PDF)
                                    </a>
                                    <a href="{{ route('mahasiswa.tugas-akhir.cetak-lembar-persetujuan', ['jenis' => 'munaqasyah']) }}" target="_blank" class="btn btn-sm btn-outline-primary text-start">
                                        <i class="fas fa-file-signature me-1"></i>Lembar Persetujuan Munaqasyah (PDF)
                                    </a>
                                    <a href="{{ route('mahasiswa.tugas-akhir.cetak-formulir-pendaftaran', ['jenis' => 'sempro']) }}" target="_blank" class="btn btn-sm btn-outline-secondary text-start">
                                        <i class="fas fa-file-alt me-1"></i>Formulir Pendaftaran Sempro (PDF)
                                    </a>
                                    <a href="{{ route('mahasiswa.tugas-akhir.cetak-formulir-pendaftaran', ['jenis' => 'munaqasyah']) }}" target="_blank" class="btn btn-sm btn-outline-secondary text-start">
                                        <i class="fas fa-file-alt me-1"></i>Formulir Pendaftaran Munaqasyah (PDF)
                                    </a>
                                    <a href="{{ route('mahasiswa.tugas-akhir.cetak-kartu-bimbingan') }}" target="_blank" class="btn btn-sm btn-outline-teal text-start">
                                        <i class="fas fa-clipboard-list me-1"></i>Kartu Kendali Bimbingan / Logbook (PDF)
                                    </a>
                                </div>
                                <small class="text-muted mt-2 d-block" style="font-size: 8pt;">
                                    *Cetak berkas di atas untuk dimintakan tanda tangan basah ustadz pembimbing jika diperlukan secara fisik.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: LOGBOOK BIMBINGAN -->
                <div class="tab-pane" id="tab-bimbingan">
                    <div class="alert alert-info py-2 px-3 mb-3 small d-flex align-items-center">
                        <i class="fas fa-info-circle fs-4 text-info me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Bimbingan Tatap Muka / Tulis Tangan:</strong> Anda dan Ustadz Pembimbing dapat berkonsultasi secara langsung (offline). Cukup cetak <strong>Kartu Kendali Bimbingan Fisik</strong> di bawah untuk ditulis tangan dan diparaf langsung oleh pembimbing. Pencatatan logbook di web ini bersifat <em>opsional</em> dan tidak wajib di-ACC web untuk maju sidang.
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h4 class="fw-bold m-0">Catatan Bimbingan Risalah</h4>
                            <p class="text-muted small m-0">Riwayat sesi konsultasi naskah bersama dosen pembimbing.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('mahasiswa.tugas-akhir.cetak-kartu-bimbingan') }}" target="_blank" class="btn btn-outline-teal fw-bold btn-responsive-mobile">
                                <i class="fas fa-print me-1"></i>Cetak Kartu Kendali Fisik
                            </a>
                            <button type="button" class="btn btn-teal btn-responsive-mobile" data-bs-toggle="modal" data-bs-target="#modalBimbingan">
                                <i class="fas fa-plus me-1"></i>Catat Bimbingan Digital
                            </button>
                        </div>
                    </div>

                    @if($tugasAkhir->bimbingans->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-clipboard-list fa-3x mb-3 text-secondary opacity-50"></i>
                            <p class="mb-0">Belum ada riwayat bimbingan. Klik tombol di atas untuk mencatat konsultasi Anda.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-vcenter table-hover card-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Dosen Pembimbing</th>
                                        <th>Tahap Konsultasi</th>
                                        <th>Uraian Materi</th>
                                        <th>Catatan & Respon Dosen</th>
                                        <th>Status</th>
                                        <th>Berkas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tugasAkhir->bimbingans as $bimbingan)
                                        <tr>
                                            <td class="text-nowrap fw-bold">{{ $bimbingan->tanggal_bimbingan ? $bimbingan->tanggal_bimbingan->format('d/m/Y') : '-' }}</td>
                                            <td>{{ $bimbingan->dosen->nama_dosen ?? '-' }}</td>
                                            <td><span class="badge bg-blue-lt">{{ $bimbingan->tahap_label }}</span></td>
                                            <td style="max-width: 250px;">{{ $bimbingan->uraian_materi }}</td>
                                            <td style="max-width: 250px;">
                                                @if($bimbingan->catatan_dosen)
                                                    <span>{{ $bimbingan->catatan_dosen }}</span>
                                                @else
                                                    <span class="text-muted fst-italic small">Belum ada catatan</span>
                                                @endif
                                            </td>
                                            <td>{!! $bimbingan->status_badge !!}</td>
                                            <td class="text-nowrap">
                                                @if($bimbingan->berkas_mahasiswa)
                                                    <a href="{{ asset('storage/' . $bimbingan->berkas_mahasiswa) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Berkas Naskah Mahasiswa">
                                                        <i class="fas fa-file-download"></i>
                                                    </a>
                                                @endif
                                                @if($bimbingan->berkas_koreksi_dosen)
                                                    <a href="{{ asset('storage/' . $bimbingan->berkas_koreksi_dosen) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Berkas Koreksi Dosen">
                                                        <i class="fas fa-file-signature"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- TAB 3: SEMINAR & SIDANG MUNAQASYAH -->
                <div class="tab-pane" id="tab-sidang">
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="card h-100 border">
                                <div class="card-header">
                                    <h4 class="card-title fw-bold m-0">
                                        <i class="fas fa-chalkboard-teacher text-primary me-2"></i>1. Seminar Proposal (Sempro)
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small">Tahap pemaparan proposal risalah di hadapan dewan penguji untuk memvalidasi metodologi dan rencana kajian.</p>
                                    @php $sempro = $tugasAkhir->sempro; @endphp
                                    @if($sempro)
                                        <div class="p-3 risalah-panel-box mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fw-bold">Status Sempro:</span>
                                                {!! $sempro->status_badge !!}
                                            </div>
                                            <div class="small text-muted">
                                                <strong>Tanggal Sidang:</strong> {{ $sempro->tanggal_sidang ? $sempro->tanggal_sidang->format('d M Y') : 'Menunggu Jadwal' }}<br>
                                                <strong>Waktu:</strong> {{ $sempro->jam_mulai ? $sempro->jam_mulai . ' - ' . $sempro->jam_selesai : '-' }}<br>
                                                <strong>Ruangan:</strong> {{ $sempro->ruang->nama_ruang ?? ($sempro->ruangan_nama ?? 'TBA') }}
                                            </div>
                                        </div>
                                    @else
                                        @if($tugasAkhir->isFullyApproved())
                                            <div class="d-flex flex-column gap-2">
                                                <button type="button" class="btn btn-primary w-100 btn-responsive-mobile fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDaftarSempro">
                                                    <i class="fas fa-paper-plane me-2"></i>Daftar Seminar Proposal
                                                </button>
                                                <div class="small">
                                                    @if($tugasAkhir->acc_sempro_complete)
                                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i>ACC Digital Pembimbing Terverifikasi.</span>
                                                    @else
                                                        <span class="text-muted"><i class="fas fa-info-circle text-info me-1"></i><strong>Jalur Fleksibel / Fisik:</strong> Belum ada ACC di web? Anda tetap bisa mendaftar dengan melampirkan foto/scan Lembar Persetujuan Pembimbing (tanda tangan basah).</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="alert alert-warning py-2 small mb-0">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Judul risalah Anda harus disahkan terlebih dahulu sebelum dapat mendaftar Sempro.
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="card h-100 border">
                                <div class="card-header">
                                    <h4 class="card-title fw-bold m-0">
                                        <i class="fas fa-graduation-cap text-teal me-2"></i>2. Sidang Munaqasyah (Ujian Akhir)
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small">Ujian terbuka/tertutup risalah ilmiah di hadapan majelis munaqasyah sebagai syarat kelulusan Ma'had Aly.</p>
                                    @php $munaqasyah = $tugasAkhir->munaqasyah; @endphp
                                    @if($munaqasyah)
                                        <div class="p-3 risalah-panel-box mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fw-bold">Status Munaqasyah:</span>
                                                {!! $munaqasyah->status_badge !!}
                                            </div>
                                            <div class="small text-muted">
                                                <strong>Tanggal Munaqasyah:</strong> {{ $munaqasyah->tanggal_sidang ? $munaqasyah->tanggal_sidang->format('d M Y') : 'Menunggu Jadwal BAAK' }}<br>
                                                <strong>Waktu:</strong> {{ $munaqasyah->jam_mulai ? $munaqasyah->jam_mulai . ' - ' . $munaqasyah->jam_selesai : '-' }}<br>
                                                <strong>Ruang Sidang:</strong> {{ $munaqasyah->ruang->nama_ruang ?? ($munaqasyah->ruangan_nama ?? 'TBA') }}
                                            </div>
                                            @if($munaqasyah->nilai_rata_rata)
                                                <div class="mt-2 pt-2 border-top">
                                                    <strong>Nilai Rata-rata Munaqasyah:</strong>
                                                    <span class="badge bg-teal fs-6 ms-1">{{ $munaqasyah->nilai_rata_rata }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        @if($tugasAkhir->isFullyApproved())
                                            <div class="d-flex flex-column gap-2">
                                                <button type="button" class="btn btn-teal w-100 btn-responsive-mobile fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalDaftarMunaqasyah">
                                                    <i class="fas fa-award me-2"></i>Daftar Sidang Munaqasyah
                                                </button>
                                                <div class="small">
                                                    @if($tugasAkhir->acc_munaqasyah_complete)
                                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i>ACC Digital Pembimbing Terverifikasi.</span>
                                                    @else
                                                        <span class="text-muted"><i class="fas fa-info-circle text-info me-1"></i><strong>Jalur Fleksibel / Fisik:</strong> Belum ada ACC di web? Anda tetap bisa mendaftar dengan melampirkan foto/scan Lembar Persetujuan Sidang / Kartu Bimbingan (tanda tangan basah).</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="alert alert-warning py-2 small mb-0">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Judul risalah Anda harus disahkan terlebih dahulu sebelum dapat mendaftar Munaqasyah.
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- FORM PENGAJUAN JUDUL BARU -->
        <div class="card shadow-sm border-0 mb-4" id="formPengajuan">
            <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h3 class="card-title fw-bold m-0 d-flex flex-wrap align-items-center gap-2" style="min-width: 0; flex: 1 1 auto;">
                    <span class="d-inline-flex align-items-center"><i class="fas fa-file-signature text-teal me-2"></i>Formulir Usulan Judul Risalah Ilmiah Baru</span>
                    @if(!$isEligibleSks)
                        <span class="badge bg-danger text-white text-wrap" style="max-width: 100%;"><i class="fas fa-lock me-1"></i>Terkunci (SKS Belum Cukup)</span>
                    @endif
                </h3>
                <button type="button" class="btn btn-sm btn-outline-info shadow-sm flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalPustakaJudul">
                    <i class="fas fa-book-reader me-1"></i>Jelajahi Pustaka Judul Terdahulu
                </button>
            </div>
            <div class="card-body p-3 p-md-4">
                @if(!$isEligibleSks)
                    <div class="p-3 mb-4 rounded-3 text-white d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; min-width: 48px; background: rgba(255, 255, 255, 0.18);">
                            <i class="fas fa-lock fs-3 text-white"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5">Formulir Pengajuan Terkunci</div>
                            <div class="small text-white text-opacity-90">
                                Anda belum dapat mengisi judul atau mengajukan risalah karena total SKS lulus Anda saat ini (<strong>{{ $totalSksLulus }} SKS</strong>) belum memenuhi batas minimal (<strong>{{ $minSksSyarat }} SKS</strong>). Silakan selesaikan perkuliahan dan hubungi DPA Anda.
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.tugas-akhir.ajukan-judul') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <fieldset {{ !$isEligibleSks ? 'disabled' : '' }}>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label required fw-bold">Judul Risalah (Bahasa Indonesia / Latin)</label>
                                <div class="position-relative">
                                    <input type="text" name="judul" id="inputJudulRisalah" class="form-control @error('judul') is-invalid @enderror" placeholder="{{ !$isEligibleSks ? 'Formulir terkunci (SKS belum mencukupi minimal ' . $minSksSyarat . ' SKS)' : 'Contoh: Analisis Istinbath Hukum Fiqh Muamalah Terhadap Transaksi...' }}" value="{{ old('judul') }}" required autocomplete="off" {{ !$isEligibleSks ? 'disabled' : '' }}>
                                    <div id="similaritySpinner" class="spinner-border spinner-border-sm text-teal position-absolute end-0 top-50 translate-middle-y me-3 d-none" role="status"></div>
                                </div>
                                <div class="form-text text-muted small">
                                    <i class="fas fa-robot me-1 text-teal"></i>Sistem otomatis mengecek kemiripan dengan bank judul risalah yang pernah diajukan sebelumnya.
                                </div>
                                @error('judul')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <!-- SIMILARITY DETECTION CONTAINER -->
                                <div id="similarityResultBox" class="mt-2 d-none"></div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Judul Risalah (Bahasa Arab / Jika Ada)</label>
                                <input type="text" name="judul_arab" class="form-control arabic-text @error('judul_arab') is-invalid @enderror" placeholder="عنوان البحث باللغة العربية ..." value="{{ old('judul_arab') }}" {{ !$isEligibleSks ? 'disabled' : '' }}>
                                <div class="form-text text-muted">Boleh dikosongkan jika judul sepenuhnya dalam bahasa Indonesia/Latin.</div>
                                @error('judul_arab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ALASAN KEBARUAN / NOVELTY -->
                            <div class="col-md-12" id="boxAlasanKebaruan">
                                <label class="form-label fw-bold text-primary">
                                    <i class="fas fa-lightbulb me-1"></i>Penjelasan Kebaruan Masalah / Novelty
                                    <span class="badge bg-primary-lt ms-1">Disarankan jika mengangkat topik lama</span>
                                </label>
                                <textarea name="alasan_kebaruan" id="textareaAlasanKebaruan" rows="3" class="form-control @error('alasan_kebaruan') is-invalid @enderror" placeholder="Jelaskan apa perbedaan fokus rumusan masalah, lokus objek kajian, kitab rujukan baru, atau konteks kontemporer dibanding risalah lama yang pernah ditulis..." {{ !$isEligibleSks ? 'disabled' : '' }}>{{ old('alasan_kebaruan') }}</textarea>
                                <div class="form-text text-muted small">
                                    Jika topik ini pernah dibahas di tahun-tahun terdahulu, tuliskan alasan mengapa rumusan masalah baru ini perlu diteliti kembali agar disetujui oleh DPA dan Kaprodi.
                                </div>
                                @error('alasan_kebaruan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Bidang Kajian / Takhasus</label>
                                <input type="text" name="bidang_kajian" class="form-control" placeholder="Contoh: Fiqh / Ushul Fiqh / Hadits / Muamalah" value="{{ old('bidang_kajian') }}" {{ !$isEligibleSks ? 'disabled' : '' }}>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Unggah Berkas Draft Proposal (PDF, Maks 15MB)</label>
                                <input type="file" name="berkas_proposal" class="form-control @error('berkas_proposal') is-invalid @enderror" accept=".pdf" {{ !$isEligibleSks ? 'disabled' : '' }}>
                                @error('berkas_proposal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label required fw-bold">Ringkasan Latar Belakang & Rumusan Masalah</label>
                                <textarea name="abstrak" rows="5" class="form-control @error('abstrak') is-invalid @enderror" placeholder="Uraikan urgensi topik, maraji' utama kitab yang digunakan, serta rumusan masalah penelitian secara singkat..." required {{ !$isEligibleSks ? 'disabled' : '' }}>{{ old('abstrak') }}</textarea>
                                @error('abstrak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 d-grid d-md-flex justify-content-md-end pt-3">
                                @if($isEligibleSks)
                                    <button type="submit" class="btn btn-teal btn-lg px-4 fw-bold btn-responsive-mobile">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Usulan Judul ke DPA & Fakultas
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary btn-lg px-3 fw-bold btn-responsive-mobile" disabled title="SKS Belum Memenuhi Syarat Minimal" style="max-width: 100%; white-space: normal;">
                                        <i class="fas fa-lock me-2"></i>Akses Pengajuan Terkunci (Kurang {{ $minSksSyarat - $totalSksLulus }} SKS)
                                    </button>
                                @endif
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- MODAL INPUT LOGBOOK BIMBINGAN -->
@if($tugasAkhir && $tugasAkhir->isFullyApproved())
<div class="modal fade" id="modalBimbingan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('mahasiswa.tugas-akhir.bimbingan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Catat Konsultasi Bimbingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required fw-bold">Pilih Dosen Pembimbing</label>
                        <select name="dosen_id" class="form-select" required>
                            @if($tugasAkhir->pembimbing1)
                                <option value="{{ $tugasAkhir->pembimbing1->id }}">Pembimbing I: {{ $tugasAkhir->pembimbing1->nama_dosen }}</option>
                            @endif
                            @if($tugasAkhir->pembimbing2)
                                <option value="{{ $tugasAkhir->pembimbing2->id }}">Pembimbing II: {{ $tugasAkhir->pembimbing2->nama_dosen }}</option>
                            @endif
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label required fw-bold">Tanggal Bimbingan</label>
                            <input type="date" name="tanggal_bimbingan" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label required fw-bold">Tahap Bimbingan</label>
                            <select name="tahap" class="form-select" required>
                                <option value="proposal">Draft Proposal</option>
                                <option value="bab_1_3">Bab I - III (Metodologi)</option>
                                <option value="bab_4_5">Bab IV - V (Pembahasan)</option>
                                <option value="naskah_lengkap">Naskah Lengkap</option>
                                <option value="revisi_sidang">Revisi Pasca Sidang</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required fw-bold">Topik / Uraian yang Dikonsultasikan</label>
                        <textarea name="uraian_materi" rows="4" class="form-control" placeholder="Contoh: Konsultasi rujukan kitab Fathul Qorib pada bab 2, perbaikan rumusan masalah..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Unggah Draft Naskah (PDF/Docx - Opsional)</label>
                        <input type="file" name="berkas_mahasiswa" class="form-control" accept=".pdf,.doc,.docx">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-teal fw-bold">Simpan Logbook</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DAFTAR SEMPRO -->
<div class="modal fade" id="modalDaftarSempro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('mahasiswa.tugas-akhir.daftar-sidang') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jenis_sidang" value="sempro">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Pendaftaran Seminar Proposal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($tugasAkhir->acc_sempro_complete)
                        <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3 small">
                            <i class="fas fa-check-circle me-2 fs-5"></i>
                            <div><strong>ACC Digital Aktif:</strong> Ustadz pembimbing telah menyetujui naskah proposal Anda di sistem. Cukup unggah draf naskah proposal PDF.</div>
                        </div>
                    @else
                        <div class="alert alert-info py-2 px-3 mb-3 small">
                            <i class="fas fa-info-circle me-1"></i><strong>Jalur Berkas Fisik:</strong> Karena belum ada centang ACC digital di web, Anda <strong>wajib melampirkan foto/scan Lembar Rekomendasi/Persetujuan Pembimbing</strong> bertanda tangan basah di bawah.
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label required fw-bold">Berkas Naskah Proposal Lengkap (PDF, Maks 25MB)</label>
                        <input type="file" name="berkas_naskah" class="form-control" accept=".pdf" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Lembar Persetujuan Pembimbing / Kartu Bimbingan (PDF/Gambar {{ $tugasAkhir->acc_sempro_complete ? '- Opsional' : '- Wajib (Jalur Fisik)' }})
                        </label>
                        <input type="file" name="berkas_persetujuan" class="form-control" accept=".pdf,image/*" {{ $tugasAkhir->acc_sempro_complete ? '' : 'required' }}>
                        <small class="form-text text-muted">Unggah lembar paraf / persetujuan pembimbing jika ada tanda tangan basah fisik.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Ajukan Pendaftaran Sempro</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DAFTAR MUNAQASYAH -->
<div class="modal fade" id="modalDaftarMunaqasyah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('mahasiswa.tugas-akhir.daftar-sidang') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="jenis_sidang" value="munaqasyah">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Pendaftaran Sidang Munaqasyah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($tugasAkhir->acc_munaqasyah_complete)
                        <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-3 small">
                            <i class="fas fa-check-circle me-2 fs-5"></i>
                            <div><strong>ACC Digital Aktif:</strong> Ustadz pembimbing telah menyetujui naskah risalah final Anda di sistem. Cukup unggah naskah risalah lengkap PDF.</div>
                        </div>
                    @else
                        <div class="alert alert-info py-2 px-3 mb-3 small">
                            <i class="fas fa-info-circle me-1"></i><strong>Jalur Berkas Fisik:</strong> Karena belum ada centang ACC digital di web, Anda <strong>wajib melampirkan foto/scan Lembar Persetujuan Sidang / Kartu Bimbingan</strong> bertanda tangan basah di bawah.
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label required fw-bold">Berkas Naskah Risalah Lengkap (PDF, Maks 25MB)</label>
                        <input type="file" name="berkas_naskah" class="form-control" accept=".pdf" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Lembar Persetujuan Sidang / Kartu Bimbingan (PDF/Gambar {{ $tugasAkhir->acc_munaqasyah_complete ? '- Opsional' : '- Wajib (Jalur Fisik)' }})
                        </label>
                        <input type="file" name="berkas_persetujuan" class="form-control" accept=".pdf,image/*" {{ $tugasAkhir->acc_munaqasyah_complete ? '' : 'required' }}>
                        <small class="form-text text-muted">Unggah scan formulir pendaftaran / lembar persetujuan sidang bertanda tangan basah pembimbing.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal fw-bold">Daftar Sidang Munaqasyah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- MODAL PUSTAKA & BANK JUDUL RISALAH -->
<div class="modal fade" id="modalPustakaJudul" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-teal">
                        <i class="fas fa-book-reader me-2"></i>Pustaka & Bank Judul Risalah Ilmiah
                    </h5>
                    <small class="text-muted">Jelajahi karya risalah mahasantri dan alumni terdahulu sebagai inspirasi literatur.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-4">
                    <div class="col-md-9">
                        <div class="input-icon">
                            <span class="input-icon-addon"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="pustakaSearchInput" class="form-control" placeholder="Cari kata kunci topik, nama santri, atau judul risalah...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="btnRefreshPustaka" class="btn btn-outline-teal w-100 fw-bold">
                            <i class="fas fa-sync-alt me-1"></i>Muat Ulang
                        </button>
                    </div>
                </div>

                <div id="pustakaLoading" class="text-center py-5 d-none">
                    <div class="spinner-border text-teal mb-2" role="status"></div>
                    <div class="text-muted small">Mencari judul dalam arsip pustaka...</div>
                </div>

                <div id="pustakaContainer" class="row g-3">
                    <!-- Dynamic Items via AJAX -->
                </div>

                <div id="pustakaEmpty" class="text-center py-5 d-none text-muted">
                    <i class="fas fa-search fa-3x mb-3 text-secondary opacity-50"></i>
                    <p class="mb-0">Tidak ditemukan judul risalah yang cocok dengan kata kunci pencarian.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Retensi tab aktif saat reload halaman (Mahasantri)
    const tabStorageKey = 'activeTab_' + window.location.pathname;
    const tabTriggerEls = document.querySelectorAll('ul.card-header-tabs a[data-bs-toggle="tab"]');
    
    function activateMhsTab(hash) {
        if (!hash) return;
        const targetTab = document.querySelector('ul.card-header-tabs a[href="' + hash + '"]:not(.disabled)');
        if (targetTab) {
            tabTriggerEls.forEach(el => el.classList.remove('active'));
            targetTab.classList.add('active');

            document.querySelectorAll('.tab-content > .tab-pane').forEach(el => el.classList.remove('active', 'show'));
            const pane = document.querySelector(hash);
            if (pane) pane.classList.add('active', 'show');

            if (window.bootstrap && bootstrap.Tab) {
                try {
                    bootstrap.Tab.getOrCreateInstance(targetTab).show();
                } catch (e) {}
            }
        }
    }

    tabTriggerEls.forEach(function (tabEl) {
        const saveMhsTab = function () {
            const targetHash = tabEl.getAttribute('href');
            if (targetHash && !tabEl.classList.contains('disabled')) {
                localStorage.setItem(tabStorageKey, targetHash);
                history.replaceState(null, null, targetHash);
            }
        };
        tabEl.addEventListener('click', saveMhsTab);
        tabEl.addEventListener('shown.bs.tab', saveMhsTab);
    });

    const currentHash = window.location.hash || localStorage.getItem(tabStorageKey);
    if (currentHash) {
        activateMhsTab(currentHash);
    }

    // 2. Live Title Similarity Checker (Pencegahan Duplikasi & Peringatan Judul Lampau)
    const inputJudul = document.getElementById('inputJudulRisalah');
    const resultBox = document.getElementById('similarityResultBox');
    const spinner = document.getElementById('similaritySpinner');
    let similarityDebounce = null;

    if (inputJudul && resultBox) {
        inputJudul.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(similarityDebounce);

            if (query.length < 5) {
                resultBox.classList.add('d-none');
                resultBox.innerHTML = '';
                return;
            }

            if (spinner) spinner.classList.remove('d-none');

            similarityDebounce = setTimeout(function() {
                fetch(`{{ route('mahasiswa.tugas-akhir.cek-kemiripan') }}?judul=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (spinner) spinner.classList.add('d-none');
                        resultBox.classList.remove('d-none');

                        if (!data.matches || data.matches.length === 0) {
                            resultBox.innerHTML = `
                                <div class="alert alert-success d-flex align-items-center py-2 px-3 mb-0 small border-0 shadow-sm">
                                    <i class="fas fa-check-circle me-2 fs-5 text-success"></i>
                                    <div><strong>Judul Terlihat Unik:</strong> Belum terdeteksi kesamaan signifikan dengan risalah yang ada di database kampus.</div>
                                </div>
                            `;
                        } else {
                            let listHtml = '';
                            let hasOld = false;

                            data.matches.forEach(m => {
                                if (m.is_old) hasOld = true;
                                const badgeColor = m.is_old ? 'bg-teal-lt text-teal' : 'bg-warning-lt text-warning';
                                const badgeLabel = m.is_old ? `Topik ${m.years_old} Tahun Lalu (Boleh Diangkat Ulang)` : 'Risalah Baru / Aktif';

                                listHtml += `
                                    <div class="p-2 border-bottom similarity-item-row">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <strong class="similarity-title small">${m.judul}</strong>
                                            <span class="badge ${badgeColor} text-nowrap">${badgeLabel}</span>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <span class="me-2"><i class="fas fa-user-graduate me-1"></i>${m.penulis} (${m.prodi})</span>
                                            <span class="me-2"><i class="fas fa-calendar me-1"></i>${m.tahun}</span>
                                            <span class="badge bg-secondary-lt">Kemiripan: ~${m.score}%</span>
                                        </div>
                                    </div>
                                `;
                            });

                            let noteKebaruan = hasOld 
                                ? `<div class="small text-teal"><i class="fas fa-info-circle me-1"></i>Topik terdahulu diizinkan untuk diangkat kembali jika Anda mengisi <strong>Penjelasan Kebaruan Masalah / Novelty</strong> di bawah.</div>`
                                : `<div class="small text-warning"><i class="fas fa-exclamation-triangle me-1"></i>Pastikan rumusan masalah Anda berbeda dan tidak terjadi duplikasi topik dengan mahasantri di atas.</div>`;

                            resultBox.innerHTML = `
                                <div class="card border border-warning shadow-sm similarity-box-card">
                                    <div class="card-header bg-warning-lt py-2 px-3 d-flex justify-content-between align-items-center">
                                        <div class="fw-bold text-warning small">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Ditemukan ${data.matches.length} Judul Serupa di Database:
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        ${listHtml}
                                    </div>
                                    <div class="card-footer similarity-card-footer py-2 px-3">
                                        ${noteKebaruan}
                                    </div>
                                </div>
                            `;
                        }
                    })
                    .catch(() => {
                        if (spinner) spinner.classList.add('d-none');
                    });
            }, 450);
        });
    }

    // 3. Modal Pustaka Judul Risalah (Search & Browse)
    const modalPustaka = document.getElementById('modalPustakaJudul');
    const pustakaContainer = document.getElementById('pustakaContainer');
    const pustakaSearch = document.getElementById('pustakaSearchInput');
    const pustakaLoading = document.getElementById('pustakaLoading');
    const pustakaEmpty = document.getElementById('pustakaEmpty');
    let pustakaDebounce = null;

    function loadPustaka(query = '') {
        if (!pustakaContainer) return;
        pustakaContainer.innerHTML = '';
        if (pustakaEmpty) pustakaEmpty.classList.add('d-none');
        if (pustakaLoading) pustakaLoading.classList.remove('d-none');

        fetch(`{{ route('mahasiswa.tugas-akhir.pustaka-judul') }}?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                if (pustakaLoading) pustakaLoading.classList.add('d-none');
                if (!data.items || data.items.length === 0) {
                    if (pustakaEmpty) pustakaEmpty.classList.remove('d-none');
                    return;
                }

                let cards = '';
                data.items.forEach(item => {
                    const santriName = item.penulis || (item.mahasiswa ? item.mahasiswa.name : 'Santri');
                    const prodiName = item.prodi || (item.mahasiswa && item.mahasiswa.program_studi ? (item.mahasiswa.program_studi.name || item.mahasiswa.program_studi.nama_program_studi) : 'Takhasus');
                    const tahun = item.tahun || (item.tahun_akademik ? item.tahun_akademik.name : '-');
                    const dospem = item.dospem || (item.pembimbing1 ? item.pembimbing1.name : '-');

                    cards += `
                        <div class="col-md-6">
                            <div class="card card-stacked h-100 shadow-sm border-0 pustaka-card-item">
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-teal-lt small">${prodiName}</span>
                                            <span class="badge bg-secondary-lt small">${tahun}</span>
                                        </div>
                                        <h4 class="fw-bold pustaka-card-title mb-1">${item.judul}</h4>
                                        ${item.judul_arab ? `<div class="arabic-text small text-muted mb-2">${item.judul_arab}</div>` : ''}
                                        ${item.abstrak ? `<p class="text-muted small mb-3">${item.abstrak.length > 120 ? item.abstrak.substring(0, 120) + '...' : item.abstrak}</p>` : ''}
                                    </div>
                                    <div class="border-top pt-2 mt-2 text-muted small d-flex justify-content-between">
                                        <span><i class="fas fa-user-edit me-1"></i>${santriName}</span>
                                        <span><i class="fas fa-chalkboard-teacher me-1"></i>${dospem}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                pustakaContainer.innerHTML = cards;
            })
            .catch(() => {
                if (pustakaLoading) pustakaLoading.classList.add('d-none');
            });
    }

    if (modalPustaka) {
        modalPustaka.addEventListener('shown.bs.modal', function () {
            loadPustaka('');
        });
    }

    if (pustakaSearch) {
        pustakaSearch.addEventListener('input', function() {
            clearTimeout(pustakaDebounce);
            const val = this.value;
            pustakaDebounce = setTimeout(() => {
                loadPustaka(val);
            }, 350);
        });
    }

    const btnRefreshPustaka = document.getElementById('btnRefreshPustaka');
    if (btnRefreshPustaka) {
        btnRefreshPustaka.addEventListener('click', function() {
            if (pustakaSearch) pustakaSearch.value = '';
            loadPustaka('');
        });
    }
});
</script>
@endsection
