@extends('core-themes.core-backpage')

@section('custom-css')
<style>
    html[data-bs-theme="dark"] .card,
    [data-bs-theme="dark"] .card {
        background-color: #182234 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
    }
    html[data-bs-theme="dark"] .card-header,
    [data-bs-theme="dark"] .card-header {
        background-color: #1c273c !important;
        border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] .modal-content,
    [data-bs-theme="dark"] .modal-content {
        background-color: #131b29 !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #f1f5f9 !important;
    }
    html[data-bs-theme="dark"] .modal-header,
    [data-bs-theme="dark"] .modal-header {
        background-color: #1c273c !important;
        border-bottom-color: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] .form-control,
    html[data-bs-theme="dark"] .form-select,
    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select {
        background-color: #101623 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] .table thead th,
    [data-bs-theme="dark"] .table thead th,
    html[data-bs-theme="dark"] .table-light th,
    [data-bs-theme="dark"] .table-light th,
    html[data-bs-theme="dark"] .table-light,
    [data-bs-theme="dark"] .table-light {
        background-color: #1a2333 !important;
        color: #94a3b8 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    #risalah-table-container {
        transition: opacity 0.2s ease-in-out;
    }
    .pagination {
        margin: 0 !important;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .pagination .page-item .page-link {
        border-radius: 6px !important;
        padding: 0.35rem 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        border: 1px solid #dee2e6;
        background-color: #ffffff;
        color: #206bc4;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        transition: all 0.15s ease;
    }
    .pagination .page-item.active .page-link {
        background-color: #206bc4 !important;
        border-color: #206bc4 !important;
        color: #ffffff !important;
        font-weight: 700;
    }
    .pagination .page-item.disabled .page-link {
        color: #adb5bd !important;
        background-color: transparent !important;
        border-color: #dee2e6 !important;
        opacity: 0.6;
    }
    [data-bs-theme="dark"] .pagination .page-item .page-link,
    .theme-dark .pagination .page-item .page-link,
    body[data-bs-theme="dark"] .pagination .page-item .page-link {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    [data-bs-theme="dark"] .pagination .page-item.active .page-link,
    .theme-dark .pagination .page-item.active .page-link,
    body[data-bs-theme="dark"] .pagination .page-item.active .page-link {
        background-color: #206bc4 !important;
        border-color: #206bc4 !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .pagination .page-item.disabled .page-link,
    .theme-dark .pagination .page-item.disabled .page-link,
    body[data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
        background-color: #0f172a !important;
        border-color: #1e293b !important;
        color: #475569 !important;
        opacity: 0.5;
    }
    html[data-bs-theme="dark"] .border-box-preview,
    [data-bs-theme="dark"] .border-box-preview {
        background-color: rgba(255, 255, 255, 0.04) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #f1f5f9 !important;
    }
    .border-box-preview {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
    }

    @media (max-width: 767.98px) {
        .page-header .row {
            row-gap: 0.75rem;
        }
        .page-header .col-auto.ms-auto {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .badge.bg-teal-lt {
            width: 100%;
            justify-content: center;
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
                <div class="page-pretitle text-muted">Biro Administrasi Akademik & Kemahasiswaan (BAAK)</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-scroll text-teal me-2"></i>Manajemen Risalah Ilmiah & Sidang Munaqasyah
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none d-flex flex-wrap gap-2 align-items-center">
                <button type="button" class="btn btn-outline-teal fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSettingSksRisalah">
                    <i class="fas fa-sliders-h me-1"></i>Syarat SKS: <strong class="ms-1">{{ $webs->min_sks_risalah ?? 100 }} SKS</strong>
                </button>
                <button type="button" class="btn btn-teal fw-bold" data-bs-toggle="modal" data-bs-target="#modalAutoPlotDospem">
                    <i class="fas fa-random me-1"></i>Plot Dospem Otomatis (Merata)
                </button>
                <span class="badge bg-teal-lt px-3 py-2 fs-6">
                    <i class="fas fa-calendar-check me-1"></i>Semester: {{ $tahunAkademik->nama_tahun ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form id="filter-risalah-form" action="{{ route('akademik.risalah-ilmiah-render') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Pencarian Mahasantri / Judul</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" id="filter-search" class="form-control" placeholder="Cari nama, NIM, atau judul risalah..." value="{{ request('search') }}" autocomplete="off">
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Filter Program Studi</label>
                    <select name="prodi_id" id="filter-prodi" class="form-select">
                        <option value="">-- Semua Program Studi --</option>
                        @foreach($programStudis as $prodi)
                            <option value="{{ $prodi->id }}" {{ request('prodi_id') == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama_program_studi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Filter Status Risalah</label>
                    <select name="status" id="filter-status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Judul Disetujui</option>
                        <option value="bimbingan" {{ request('status') === 'bimbingan' ? 'selected' : '' }}>Tahap Bimbingan</option>
                        <option value="sempro" {{ request('status') === 'sempro' ? 'selected' : '' }}>Seminar Proposal</option>
                        <option value="munaqasyah" {{ request('status') === 'munaqasyah' ? 'selected' : '' }}>Sidang Munaqasyah</option>
                        <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-teal w-100 fw-bold">
                        <span id="filter-spinner" class="spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                        <i class="fas fa-filter me-1" id="filter-icon"></i>Filter
                    </button>
                    <button type="button" id="btn-reset-filter" class="btn btn-outline-secondary" title="Reset Semua Filter">
                        <i class="fas fa-redo"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABS: DAFTAR RISALAH & JADWAL SIDANG -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                <li class="nav-item">
                    <a href="#tab-semua-risalah" class="nav-link active fw-bold" data-bs-toggle="tab">
                        <i class="fas fa-list me-2"></i>Daftar Seluruh Risalah
                        <span class="badge bg-teal ms-2" id="badge-total-risalah">{{ $risalahList->total() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#tab-sidang-munaqasyah" class="nav-link fw-bold" data-bs-toggle="tab">
                        <i class="fas fa-gavel me-2"></i>Antrean & Penjadwalan Sidang
                        <span class="badge bg-primary ms-2">{{ $sidangAntrean->count() }}</span>
                    </a>
                </li>
            </ul>
            <div class="ms-auto d-flex flex-wrap gap-2 align-items-center py-2 pe-3">
                <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBulkJadwalSidang">
                    <i class="fas fa-calendar-alt me-1"></i>Jadwalkan Massal (Gelombang)
                </button>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-danger dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-file-pdf me-1"></i>Ekspor Jadwal PDF
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <a class="dropdown-item" href="{{ route('akademik.sidang-export-pdf', ['jenis' => 'sempro']) }}" target="_blank">
                                <i class="fas fa-file-pdf text-danger me-2"></i>Jadwal Seminar Proposal (Sempro)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('akademik.sidang-export-pdf', ['jenis' => 'munaqasyah']) }}" target="_blank">
                                <i class="fas fa-file-pdf text-teal me-2"></i>Jadwal Sidang Munaqasyah
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body tab-content p-0">
            <!-- TAB 1: DAFTAR RISALAH -->
            <div class="tab-pane active show" id="tab-semua-risalah">
                <div id="risalah-table-container">
                    @include('master.akademik.risalah-ilmiah-table')
                </div>
            </div>

            <!-- TAB 2: ANTREAN & PENJADWALAN SIDANG -->
            <div class="tab-pane" id="tab-sidang-munaqasyah">
                @if($sidangAntrean->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3 text-secondary opacity-50"></i>
                        <p class="mb-0">Belum ada antrean pendaftaran seminar proposal atau sidang munaqasyah.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-vcenter table-hover card-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis Sidang</th>
                                    <th>Mahasantri</th>
                                    <th>Judul Risalah</th>
                                    <th>Jadwal & Ruang</th>
                                    <th>Dewan Penguji</th>
                                    <th>Status Sidang</th>
                                    <th class="text-center">Aksi BAAK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sidangAntrean as $s)
                                    <tr>
                                        <td>
                                            @if($s->jenis_sidang === 'sempro')
                                                <span class="badge bg-primary-lt px-2 py-1"><i class="fas fa-chalkboard-teacher me-1"></i>Sempro</span>
                                            @else
                                                <span class="badge bg-teal-lt px-2 py-1"><i class="fas fa-graduation-cap me-1"></i>Munaqasyah</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $s->tugasAkhir->mahasiswa->name ?? '-' }}</div>
                                            <div class="text-muted small">NIM: {{ $s->tugasAkhir->mahasiswa->numb_nim ?? '-' }}</div>
                                        </td>
                                        <td style="max-width: 280px;">
                                            <div class="fw-bold mb-1">{{ $s->tugasAkhir->judul ?? '-' }}</div>
                                            <div class="d-flex flex-wrap gap-1 mt-1">
                                                @php
                                                    $naskahFile = $s->berkas_naskah ?: ($s->tugasAkhir->berkas_laporan_akhir ?: $s->tugasAkhir->berkas_proposal);
                                                @endphp
                                                @if($naskahFile)
                                                    <a href="{{ asset('storage/' . $naskahFile) }}" target="_blank" class="btn btn-sm btn-outline-info py-0 px-2" style="font-size: 8pt;">
                                                        <i class="fas fa-file-pdf me-1"></i>Naskah PDF
                                                    </a>
                                                @endif
                                                @if($s->berkas_persetujuan)
                                                    <a href="{{ asset('storage/' . $s->berkas_persetujuan) }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size: 8pt;" title="Lihat Bukti Lembar ACC Pembimbing">
                                                        <i class="fas fa-file-signature me-1"></i>Lembar ACC
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="small">
                                            @if($s->tanggal_sidang)
                                                <div><i class="fas fa-calendar-day text-secondary me-1"></i>{{ $s->tanggal_sidang->format('d/m/Y') }}</div>
                                                <div><i class="fas fa-clock text-secondary me-1"></i>{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</div>
                                                <div><i class="fas fa-door-open text-secondary me-1"></i>{{ $s->ruang->nama_ruang ?? ($s->ruangan_nama ?? 'TBA') }}</div>
                                            @else
                                                <span class="text-warning fw-bold"><i class="fas fa-clock me-1"></i>Belum Dijadwalkan</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            @php
                                                $ketuaRow = $s->ketuaSidang ?? $s->tugasAkhir->pembimbing1 ?? null;
                                                $sekreRow = $s->sekretarisSidang ?? $s->tugasAkhir->pembimbing2 ?? null;
                                            @endphp
                                            @if($s->jenis_sidang === 'munaqasyah')
                                                <div><strong>Ketua:</strong> {{ $ketuaRow->nama_dosen ?? '-' }}</div>
                                                <div><strong>Sekre:</strong> {{ $sekreRow->nama_dosen ?? '-' }}</div>
                                                <div><strong>Penguji:</strong> {{ $s->penguji1->nama_dosen ?? 'Menunggu penetapan' }}</div>
                                            @else
                                                <div><strong>Penguji:</strong> {{ $s->penguji1->nama_dosen ?? 'Menunggu penetapan' }}</div>
                                                @if($s->sekretaris_sidang_id)
                                                    <div><strong>Notulis:</strong> {{ $s->sekretarisSidang->nama_dosen }}</div>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {!! $s->status_badge !!}
                                            @if($s->nilai_rata_rata)
                                                <div class="small fw-bold mt-1">Nilai: {{ $s->nilai_rata_rata }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <div class="d-inline-flex flex-wrap gap-1 align-items-center justify-content-center">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalJadwalSidang{{ $s->id }}" title="Atur Jadwal & Penguji">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                                                        <path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" />
                                                    </svg>Jadwalkan
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalSelesaiSidang{{ $s->id }}" title="Ubah Status Kelulusan Sidang">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M5 5a5 5 0 0 1 7 0a5 5 0 0 0 7 0v9a5 5 0 0 1 -7 0a5 5 0 0 0 -7 0v-9z" />
                                                        <path d="M5 21v-7" />
                                                    </svg>Status
                                                </button>
                                                @if($s->status === 'lulus' || $s->status === 'lulus_revisi')
                                                    <a href="{{ route('akademik.sidang-berita-acara-pdf', $s->id) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Cetak Berita Acara PDF">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                            <path d="M9 15l2 2l4 -4" />
                                                        </svg>Berita Acara
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- MODAL JADWALKAN SIDANG -->
                                    <div class="modal fade" id="modalJadwalSidang{{ $s->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="{{ route('akademik.sidang-jadwalkan', $s->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Penjadwalan & Dewan Penguji {{ $s->jenis_label }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="row g-3 mb-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label required fw-bold small">Tanggal Sidang</label>
                                                                <input type="date" name="tanggal_sidang" class="form-control" value="{{ $s->tanggal_sidang ? $s->tanggal_sidang->format('Y-m-d') : date('Y-m-d') }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label required fw-bold small">Jam Mulai</label>
                                                                <input type="time" name="jam_mulai" class="form-control" value="{{ $s->jam_mulai ?? '09:00' }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label required fw-bold small">Jam Selesai</label>
                                                                <input type="time" name="jam_selesai" class="form-control" value="{{ $s->jam_selesai ?? '11:00' }}" required>
                                                            </div>
                                                        </div>

                                                        <div class="row g-3 mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold small">Ruang Kuliah / Sidang</label>
                                                                <select name="ruang_id" class="form-select">
                                                                    <option value="">-- Pilih Ruangan Kampus --</option>
                                                                    @foreach($ruangs as $r)
                                                                        <option value="{{ $r->id }}" {{ $s->ruang_id == $r->id ? 'selected' : '' }}>
                                                                            {{ $r->nama_ruang }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold small">Nama Ruangan Manual / Aula / Online</label>
                                                                <input type="text" name="ruangan_nama" class="form-control" placeholder="Contoh: Aula Masyayikh / Zoom Meeting" value="{{ $s->ruangan_nama }}">
                                                            </div>
                                                        </div>

                                                        <hr>
                                                        @if($s->jenis_sidang === 'sempro')
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <h5 class="fw-bold m-0"><i class="fas fa-user-check text-primary me-2"></i>Dosen Penguji & Notulis Seminar Proposal</h5>
                                                                <span class="badge bg-primary-lt">Format Ringkas Sempro</span>
                                                            </div>
                                                            <p class="text-muted small mb-3">Seminar Proposal cukup diuji oleh Dosen Penguji Utama (Narasumber / Pembimbing) dan 1 orang Notulis/Sekretaris (opsional).</p>
                                                        @else
                                                            <h5 class="fw-bold mb-3">Susunan Dewan Penguji Munaqasyah</h5>
                                                        @endif

                                                        @if($s->jenis_sidang === 'sempro')
                                                            <div class="row g-3 mb-3">
                                                                <div class="col-md-7">
                                                                    <label class="form-label required fw-bold small">Dosen Penguji Sempro (Narasumber Utama)</label>
                                                                    <select name="penguji_1_id" class="form-select" required>
                                                                        <option value="">-- Pilih Dosen Penguji Sempro --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ ($s->penguji_1_id == $d->id || (!$s->penguji_1_id && $s->tugasAkhir->pembimbing_1_id == $d->id)) ? 'selected' : '' }}>
                                                                                {{ $d->nama_dosen }} {{ $s->tugasAkhir->pembimbing_1_id == $d->id ? '(Dospem 1)' : '' }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-5">
                                                                    <label class="form-label fw-bold small">Notulis / Sekretaris (Opsional)</label>
                                                                    <select name="sekretaris_sidang_id" class="form-select">
                                                                        <option value="">-- Tanpa Notulis Khusus --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ $s->sekretaris_sidang_id == $d->id ? 'selected' : '' }}>{{ $d->nama_dosen }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="row g-3 mb-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-bold small">Ketua Sidang</label>
                                                                    <select name="ketua_sidang_id" class="form-select" required>
                                                                        <option value="">-- Pilih Ketua Sidang --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ $s->ketua_sidang_id == $d->id ? 'selected' : '' }}>{{ $d->nama_dosen }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-bold small">Sekretaris Sidang</label>
                                                                    <select name="sekretaris_sidang_id" class="form-select" required>
                                                                        <option value="">-- Pilih Sekretaris Sidang --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ $s->sekretaris_sidang_id == $d->id ? 'selected' : '' }}>{{ $d->nama_dosen }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label required fw-bold small">Penguji I (Utama / Maraji' Kitab)</label>
                                                                    <select name="penguji_1_id" class="form-select" required>
                                                                        <option value="">-- Pilih Penguji I --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ $s->penguji_1_id == $d->id ? 'selected' : '' }}>{{ $d->nama_dosen }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-bold small">Penguji II (Metodologi / Bahasa)</label>
                                                                    <select name="penguji_2_id" class="form-select">
                                                                        <option value="">-- Pilih Penguji II (Opsional) --</option>
                                                                        @foreach($dosens as $d)
                                                                            <option value="{{ $d->id }}" {{ $s->penguji_2_id == $d->id ? 'selected' : '' }}>{{ $d->nama_dosen }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-primary fw-bold">Simpan & Terbitkan Jadwal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MODAL STATUS HASIL SIDANG -->
                                    <div class="modal fade" id="modalSelesaiSidang{{ $s->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-md modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="{{ route('akademik.sidang-selesai', $s->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Hasil Keputusan {{ $s->jenis_label }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label required fw-bold">Keputusan Dewan Penguji:</label>
                                                            <select name="status" class="form-select" required>
                                                                <option value="lulus" {{ $s->status === 'lulus' ? 'selected' : '' }}>Lulus Tanpa Revisi</option>
                                                                <option value="lulus_revisi" {{ $s->status === 'lulus_revisi' ? 'selected' : '' }}>Lulus dengan Revisi</option>
                                                                <option value="mengulang" {{ $s->status === 'mengulang' ? 'selected' : '' }}>Tidak Lulus / Mengulang Sidang</option>
                                                                <option value="batal" {{ $s->status === 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Batas Waktu Revisi (Jika Ada Revisi):</label>
                                                            <input type="date" name="batas_waktu_revisi" class="form-control" value="{{ $s->batas_waktu_revisi ? $s->batas_waktu_revisi->format('Y-m-d') : '' }}">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Catatan Dewan Penguji / Berita Acara:</label>
                                                            <textarea name="catatan_sidang" rows="3" class="form-control" placeholder="Rangkuman hasil keputusan majelis sidang...">{{ $s->catatan_sidang }}</textarea>
                                                        </div>

                                                        @if($s->jenis_sidang === 'munaqasyah')
                                                            <div class="border rounded p-3 mb-2 bg-light-lt">
                                                                <div class="form-check form-switch mb-2">
                                                                    <input class="form-check-input" type="checkbox" name="set_alumni" value="1" id="checkAlumni{{ $s->id }}" {{ ($s->tugasAkhir->mahasiswa && ($s->tugasAkhir->mahasiswa->raw_type == 3 || $s->tugasAkhir->mahasiswa->type == 'Mahasantri Alumni')) ? 'checked' : '' }}>
                                                                    <label class="form-check-label fw-bold text-success" for="checkAlumni{{ $s->id }}">
                                                                        <i class="fas fa-user-graduate me-1"></i>Tetapkan Mahasantri Sebagai ALUMNI (Yudisium)
                                                                    </label>
                                                                </div>
                                                                <div class="small text-muted mb-2">
                                                                    Jika dicentang saat dinyatakan lulus, akun mahasantri otomatis beralih menjadi <strong>Alumni</strong> di sistem akademik.
                                                                </div>
                                                                <div class="row g-2">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold">Tanggal Kelulusan / SK:</label>
                                                                        <input type="date" name="graduation_date" class="form-control form-control-sm" value="{{ $s->tugasAkhir->mahasiswa && $s->tugasAkhir->mahasiswa->graduated_at ? $s->tugasAkhir->mahasiswa->graduated_at->format('Y-m-d') : date('Y-m-d') }}">
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold">Catatan / No. SK Yudisium:</label>
                                                                        <input type="text" name="graduation_note" class="form-control form-control-sm" placeholder="Contoh: SK Yudisium No..." value="{{ $s->tugasAkhir->mahasiswa->graduation_note ?? '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-success fw-bold">Simpan Keputusan Sidang</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div> <!-- End tab-pane tab-sidang-munaqasyah -->
        </div> <!-- End card-body tab-content -->
    </div> <!-- End card -->

    <!-- MODAL PENGATURAN SYARAT MINIMAL SKS RISALAH -->
    <div class="modal fade" id="modalSettingSksRisalah" tabindex="-1" aria-hidden="true" style="z-index: 1065;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('akademik.risalah-update-min-sks') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-sliders-h me-2 text-teal"></i>Pengaturan Syarat Minimal SKS Risalah
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info border-0 shadow-sm mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Mahasiswa yang total SKS lulusnya di bawah angka ini <strong>tidak dapat mengisi judul atau mengajukan risalah</strong>. Akses formulir pengajuan mereka akan terkunci secara otomatis.
                        </div>
                        <div class="mb-3">
                            <label class="form-label required fw-bold">Ambang Batas Minimal SKS Lulus</label>
                            <div class="input-group">
                                <input type="number" name="min_sks_risalah" class="form-control form-control-lg fw-bold text-center" value="{{ $webs->min_sks_risalah ?? 100 }}" min="0" max="250" required>
                                <span class="input-group-text fw-bold">SKS</span>
                            </div>
                            <small class="form-text text-muted mt-2">Standar akademik program sarjana / takhasus umumnya berkisar antara 100 - 120 SKS.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal fw-bold">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PLOT DOSPEM OTOMATIS (MERATA & BERKEADILAN) -->
    <div class="modal fade" id="modalAutoPlotDospem" tabindex="-1" aria-hidden="true" style="z-index: 1065;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('akademik.risalah-plot-dospem-auto') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-random me-2 text-teal"></i>Plot Dosen Pembimbing Otomatis (Merata & Berkeadilan)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info border-0 shadow-sm mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-balance-scale fa-lg me-2 text-info"></i>
                                <strong class="fs-6">Sistem Pembagian Merata & Berkeadilan (Fair Round-Robin)</strong>
                            </div>
                            <small class="d-block text-muted">
                                Sistem akan membagikan pengajuan risalah santri secara acak dan seimbang kepada dosen-dosen yang dicentang. BAAK tetap memiliki hak penuh untuk mengedit/override dosen pembimbing santri secara manual kapan saja.
                            </small>
                        </div>

                        <!-- 1. Target Risalah -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">1. Target Risalah Santri:</label>
                            <div class="d-flex flex-column gap-2">
                                <label class="p-3 border rounded-3 cursor-pointer mb-0 d-flex align-items-start gap-3">
                                    <input class="form-check-input mt-1 flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" type="radio" name="target_mode" value="tanpa_dospem" checked>
                                    <div>
                                        <strong class="d-block mb-1">Hanya Risalah yang Belum Memiliki Dosen Pembimbing</strong>
                                        <div class="text-muted small">Plotting bagi santri yang belum ditetapkan pembimbingnya.</div>
                                    </div>
                                </label>
                                <label class="p-3 border rounded-3 cursor-pointer mb-0 d-flex align-items-start gap-3">
                                    <input class="form-check-input mt-1 flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" type="radio" name="target_mode" value="semua_disetujui">
                                    <div>
                                        <strong class="d-block mb-1">Seluruh Risalah yang Disetujui / Lolos Verifikasi</strong>
                                        <div class="text-muted small">Membagi ulang seluruh usulan risalah yang sudah berstatus disetujui atau lolos verifikasi Fakultas/DPA.</div>
                                    </div>
                                </label>
                            </div>
                            <div class="mt-2">
                                <label class="form-label small text-muted">Batasi Program Studi (Opsional):</label>
                                <select name="prodi_id" class="form-select">
                                    <option value="">-- Semua Program Studi --</option>
                                    @foreach($programStudis as $prodi)
                                        <option value="{{ $prodi->id }}">{{ $prodi->nama_program_studi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- 2. Pilih Dosen Pembimbing I (Materi) -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">2. Pilih Dosen yang Berhak Jadi Pembimbing I (Materi):</label>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('.check-p1').prop('checked', true)">Pilih Semua</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="$('.check-p1').prop('checked', false)">Batal Semua</button>
                                </div>
                            </div>
                            <div class="border rounded p-2 overflow-auto" style="max-height: 180px;">
                                @foreach($dosens as $d)
                                    <label class="p-2 rounded-3 d-flex align-items-center justify-content-between border mb-1 cursor-pointer">
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="checkbox" name="pembimbing_1_ids[]" value="{{ $d->id }}" class="form-check-input check-p1 flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" checked>
                                            <div>
                                                <div class="fw-bold">{{ $d->nama_dosen }}</div>
                                                <div class="text-muted small">{{ $d->nidn ?? $d->nip ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- 3. Pilih Dosen Pembimbing II (Metodologi/Bahasa) -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">3. Pilih Dosen yang Berhak Jadi Pembimbing II (Opsional):</label>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('.check-p2').prop('checked', true)">Pilih Semua</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="$('.check-p2').prop('checked', false)">Batal Semua</button>
                                </div>
                            </div>
                            <div class="border rounded p-2 overflow-auto" style="max-height: 180px;">
                                @foreach($dosens as $d)
                                    <label class="p-2 rounded-3 d-flex align-items-center justify-content-between border mb-1 cursor-pointer">
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="checkbox" name="pembimbing_2_ids[]" value="{{ $d->id }}" class="form-check-input check-p2 flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" checked>
                                            <div>
                                                <div class="fw-bold">{{ $d->nama_dosen }}</div>
                                                <div class="text-muted small">{{ $d->nidn ?? $d->nip ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-shield-alt text-teal me-1"></i>Sistem otomatis memastikan Pembimbing II tidak akan sama dengan Pembimbing I untuk setiap santri. Kosongkan jika hanya ingin menetapkan Pembimbing I.
                            </small>
                        </div>

                        <!-- 4. Metode Distribusi -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">4. Metode Pengacakan:</label>
                            <div class="d-flex gap-4">
                                <label class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="distribution_method" value="random" checked>
                                    <span class="form-check-label"><strong>Acak Proporsional (Randomized Round-Robin)</strong></span>
                                </label>
                                <label class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="distribution_method" value="sequential">
                                    <span class="form-check-label">Urut Berdasarkan ID/Tanggal Pengajuan</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal fw-bold">
                            <i class="fas fa-play me-1"></i>Mulai Plotting Dospem Merata
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PENJADWALAN GELOMBANG MASSAL (BATCH SCHEDULER & RANDOMIZE PENGUJI) -->
    <div class="modal fade" id="modalBulkJadwalSidang" tabindex="-1" aria-hidden="true" style="z-index: 1065;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <form action="{{ route('akademik.sidang-bulk-jadwalkan') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-layer-group me-2"></i>Penjadwalan Massal (Gelombang / Batch)
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info d-flex align-items-center mb-3">
                            <i class="fas fa-info-circle fs-3 me-3 text-info"></i>
                            <div class="small">
                                Fitur ini akan <strong>menjadwalkan seluruh antrean pendaftaran sekaligus</strong> secara berurutan waktu (bergiliran sesi) dan <strong>memplot Dosen Penguji secara acak berkeadilan</strong> dari bank dosen terpilih, serta otomatis mencegah dosen pembimbing menjadi penguji mahasantri bimbingannya sendiri.
                            </div>
                        </div>

                        <!-- 1. Tipe Gelombang Sidang -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required fw-bold">1. Jenis Gelombang Sidang:</label>
                                <select name="jenis_sidang" class="form-select" required>
                                    <option value="sempro">Seminar Proposal (Sempro)</option>
                                    <option value="munaqasyah">Sidang Munaqasyah Akhir</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required fw-bold">2. Tanggal Pelaksanaan:</label>
                                <input type="date" name="tanggal_sidang" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <!-- 2. Waktu & Durasi Sesi Bergiliran -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label required fw-bold small">Jam Mulai Sesi Pertama:</label>
                                <input type="time" name="jam_mulai_gelombang" class="form-control" value="08:30" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label required fw-bold small">Durasi per Mahasantri:</label>
                                <div class="input-group">
                                    <input type="number" name="durasi_menit" class="form-control" value="45" min="20" max="180" required>
                                    <span class="input-group-text">Menit</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Ruangan Kuliah / Sidang:</label>
                                <select name="ruang_id" class="form-select">
                                    <option value="">-- Pilih Ruang Kampus --</option>
                                    @foreach($ruangs as $r)
                                        <option value="{{ $r->id }}">{{ $r->nama_ruang }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Ruangan Manual / Aula / Keterangan (Opsional):</label>
                            <input type="text" name="ruangan_nama" class="form-control" placeholder="Contoh: Gedung Rektorat Lt. 2 / Aula Syekh Samman">
                        </div>

                        <!-- 3. Pimpinan Majelis Sidang Munaqasyah -->
                        <div class="border rounded p-3 mb-3 bg-light-lt">
                            <div class="fw-bold text-dark mb-1">
                                <i class="fas fa-users-cog me-1 text-primary"></i>Pimpinan Majelis Sidang Munaqasyah:
                            </div>
                            <div class="text-muted small mb-2">Pilih konfigurasi Ketua & Sekretaris Majelis Sidang (Otomatis dari Dosen Pembimbing atau Dosen Pejabat Sidang Tetap):</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Ketua Sidang Munaqasyah:</label>
                                    <select name="ketua_sidang_mode" class="form-select form-select-sm" onchange="document.getElementById('customKetuaBox').classList.toggle('d-none', this.value !== 'custom')">
                                        <option value="dospem_1" selected>Otomatis Dospem I Santri (Rekomendasi)</option>
                                        <option value="custom">Pilih Dosen Tetap untuk Seluruh Gelombang...</option>
                                    </select>
                                    <div id="customKetuaBox" class="mt-2 d-none">
                                        <select name="ketua_sidang_custom_id" class="form-select form-select-sm">
                                            <option value="">-- Pilih Dosen Ketua Sidang --</option>
                                            @foreach($dosens as $d)
                                                <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Sekretaris Sidang / Notulis:</label>
                                    <select name="sekretaris_sidang_mode" class="form-select form-select-sm" onchange="document.getElementById('customSekreBox').classList.toggle('d-none', this.value !== 'custom')">
                                        <option value="dospem_2" selected>Otomatis Dospem II Santri (Rekomendasi)</option>
                                        <option value="custom">Pilih Dosen Tetap untuk Seluruh Gelombang...</option>
                                    </select>
                                    <div id="customSekreBox" class="mt-2 d-none">
                                        <select name="sekretaris_sidang_custom_id" class="form-select form-select-sm">
                                            <option value="">-- Pilih Dosen Sekretaris Sidang --</option>
                                            @foreach($dosens as $d)
                                                <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Bank Dosen Penguji Acak -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">3. Pilih Bank Dosen Penguji (Akan Diacak Adil & Terhindar Dospem Sendiri):</label>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('.check-penguji-bulk').prop('checked', true)">Pilih Semua</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="$('.check-penguji-bulk').prop('checked', false)">Batal Semua</button>
                                </div>
                            </div>
                            <div class="border rounded p-2 overflow-auto" style="max-height: 180px;">
                                @foreach($dosens as $d)
                                    <label class="p-2 rounded-3 d-flex align-items-center justify-content-between border mb-1 cursor-pointer">
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="checkbox" name="dosen_penguji_ids[]" value="{{ $d->id }}" class="form-check-input check-penguji-bulk flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" checked>
                                            <div>
                                                <div class="fw-bold">{{ $d->nama_dosen }}</div>
                                                <div class="text-muted small">{{ $d->nidn ?? $d->nip ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold">
                            <i class="fas fa-play me-1"></i>Eksekusi Penjadwalan Gelombang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-risalah-form');
    const tableContainer = document.getElementById('risalah-table-container');
    const spinner = document.getElementById('filter-spinner');
    const filterIcon = document.getElementById('filter-icon');
    const badgeTotal = document.getElementById('badge-total-risalah');
    const filterUrl = "{{ route('akademik.risalah-ilmiah-render') }}";
    let searchDebounce = null;

    function applyFilter(targetUrl = null) {
        if (!filterForm || !tableContainer) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        const fetchUrl = targetUrl ? targetUrl : (filterUrl + '?' + params.toString());

        // Tampilkan indikator loading dan transisi halus
        if (spinner) spinner.classList.remove('d-none');
        if (filterIcon) filterIcon.classList.add('d-none');
        tableContainer.style.opacity = '0.45';
        tableContainer.style.pointerEvents = 'none';

        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal memuat data dari server');
            return response.json();
        })
        .then(data => {
            tableContainer.innerHTML = data.html;
            if (badgeTotal && typeof data.total !== 'undefined') {
                badgeTotal.textContent = data.total;
            }
            window.history.replaceState(null, '', fetchUrl);
        })
        .catch(err => {
            console.error('Filter AJAX error:', err);
        })
        .finally(() => {
            tableContainer.style.opacity = '1';
            tableContainer.style.pointerEvents = 'auto';
            if (spinner) spinner.classList.add('d-none');
            if (filterIcon) filterIcon.classList.remove('d-none');
        });
    }

    // 1. Live change pada dropdown Program Studi & Status Risalah
    ['filter-prodi', 'filter-status'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                applyFilter();
            });
        }
    });

    // 2. Live search saat mengetik (debounce 300ms)
    const searchInput = document.getElementById('filter-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(function() {
                applyFilter();
            }, 300);
        });
    }

    // 3. Tangani submit form (misal saat tekan enter di keyboard)
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilter();
        });
    }

    // 4. Reset button (kembalikan input ke default dan refresh list realtime)
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const searchEl = document.getElementById('filter-search');
            const prodiEl = document.getElementById('filter-prodi');
            const statusEl = document.getElementById('filter-status');
            if (searchEl) searchEl.value = '';
            if (prodiEl) prodiEl.value = '';
            if (statusEl) statusEl.value = '';
            applyFilter();
        });
    }

    // 5. AJAX Pagination tanpa reload halaman
    tableContainer.addEventListener('click', function(e) {
        const link = e.target.closest('.pagination a');
        if (link && link.href) {
            e.preventDefault();
            applyFilter(link.href);
        }
    });

    // 6. Retensi tab aktif saat reload halaman & pasca submit aksi (Admin)
    const tabStorageKey = 'activeTab_' + window.location.pathname;
    const tabTriggerEls = document.querySelectorAll('ul.card-header-tabs a[data-bs-toggle="tab"]');
    
    function switchTabTo(hash) {
        if (!hash) return;
        const targetTab = document.querySelector('ul.card-header-tabs a[href="' + hash + '"]');
        if (targetTab) {
            tabTriggerEls.forEach(el => el.classList.remove('active'));
            targetTab.classList.add('active');

            document.querySelectorAll('.tab-content > .tab-pane').forEach(el => {
                el.classList.remove('active', 'show');
            });
            const targetPane = document.querySelector(hash);
            if (targetPane) {
                targetPane.classList.add('active', 'show');
            }

            if (window.bootstrap && bootstrap.Tab) {
                try {
                    bootstrap.Tab.getOrCreateInstance(targetTab).show();
                } catch (err) {}
            }
        }
    }

    tabTriggerEls.forEach(function (tabEl) {
        const saveTab = function () {
            const targetHash = tabEl.getAttribute('href');
            if (targetHash) {
                localStorage.setItem(tabStorageKey, targetHash);
                history.replaceState(null, null, targetHash);
            }
        };
        tabEl.addEventListener('click', saveTab);
        tabEl.addEventListener('shown.bs.tab', saveTab);
    });

    const activeHashOnLoad = window.location.hash || localStorage.getItem(tabStorageKey);
    if (activeHashOnLoad) {
        switchTabTo(activeHashOnLoad);
    }
});
</script>
@endsection

