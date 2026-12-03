@extends('central.backpage.core-backpage-dosen')

@section('custom-css')
<link rel="stylesheet" href="{{ asset('dist/assets/extensions/flatpickr/flatpickr.min.css') }}">
<style>
[data-bs-theme="dark"] .form-label { color: #f8fafc !important; }
[data-bs-theme="dark"] .badge-nim { background-color: #334155 !important; color: #f8fafc !important; }
.form-check-label { white-space: normal; line-height: 1.4; }

/* Nama Mahasantri Wrap */
.nama-mhs-wrap {
    white-space: normal !important;
    word-break: break-word;
    min-width: 120px;
}
.select-absen-mobile {
    min-width: 105px;
    max-width: 125px;
}

/* ==========================================================
   WARNA-WARNI DROPDOWN ABSENSI (SEPERTI BADGE)
   ========================================================== */
select.absen-hadir { background-color: #2fb344 !important; color: white !important; border-color: #2fb344 !important; }
select.absen-sakit { background-color: #206bc4 !important; color: white !important; border-color: #206bc4 !important; }
select.absen-izin { background-color: #f59f00 !important; color: white !important; border-color: #f59f00 !important; }
select.absen-alpa { background-color: #d63939 !important; color: white !important; border-color: #d63939 !important; }
select.absen-kosong { background-color: #ffffff; color: #1e293b; }

select.select-absen-mobile option { background-color: #ffffff; color: #1e293b; font-weight: bold; }
[data-bs-theme="dark"] select.select-absen-mobile option { background-color: #1e293b; color: #f8fafc; }

/* ==========================================
   CSS UNTUK MODE BUTA WARNA (AKSESIBILITAS)
   ========================================== */
body.colorblind-mode select.absen-hadir { background-color: transparent !important; color: #000 !important; border: 2px solid #000 !important; }
body.colorblind-mode select.absen-sakit { background-color: transparent !important; color: #000 !important; border: 2px dashed #000 !important; }
body.colorblind-mode select.absen-izin { background-color: transparent !important; color: #000 !important; border: 2px dotted #000 !important; }
body.colorblind-mode select.absen-alpa { background-color: #000 !important; color: #fff !important; border: 2px solid #000 !important; }

[data-bs-theme="dark"] body.colorblind-mode select.absen-hadir, 
[data-bs-theme="dark"] body.colorblind-mode select.absen-sakit, 
[data-bs-theme="dark"] body.colorblind-mode select.absen-izin { color: #fff !important; border-color: #fff !important; }
[data-bs-theme="dark"] body.colorblind-mode select.absen-alpa { background-color: #fff !important; color: #000 !important; border-color: #fff !important; }

/* ==========================================================
   TOMBOL SIMPAN MELAYANG UNIVERSAL
   ========================================================== */
.action-bar-sticky {
    position: sticky;
    bottom: 0;
    z-index: 1020;
    background-color: #ffffff !important; 
    border-top: 2px solid #e2e8f0 !important; 
    box-shadow: 0 -10px 20px rgba(0, 0, 0, 0.08); 
    margin-left: -1.25rem;
    margin-right: -1.25rem;
    margin-bottom: -1.25rem;
    padding: 0.85rem 1.25rem !important;
}
.action-bar-sticky .text-azure-dynamic {
    color: #1e293b !important;
}
[data-bs-theme="dark"] .action-bar-sticky {
    background-color: #1e293b !important; 
    border-top-color: #334155 !important;
    box-shadow: 0 -10px 20px rgba(0, 0, 0, 0.6);
}
[data-bs-theme="dark"] .action-bar-sticky .text-azure-dynamic {
    color: #f8fafc !important;
}

/* ==========================================================
   FITUR KHUSUS ASISTEN DOSEN (RAPID ATTENDANCE SUITE)
   ========================================================== */
.asdos-banner {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(16, 185, 129, 0.08) 100%);
    border: 1px dashed rgba(37, 99, 235, 0.3);
    border-radius: 8px;
    padding: 10px 14px;
}
[data-bs-theme="dark"] .asdos-banner {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(16, 185, 129, 0.15) 100%);
    border-color: rgba(96, 165, 250, 0.3);
}

.asdos-toolbar-panel {
    background-color: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
[data-bs-theme="dark"] .asdos-toolbar-panel {
    background-color: #141f2d !important;
    border-bottom-color: rgba(255, 255, 255, 0.08) !important;
}

/* Filter Pills */
.filter-pills-scroll {
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 2px;
}
.filter-pill-btn {
    border-radius: 9999px;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 4px 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
[data-bs-theme="dark"] .filter-pill-btn {
    background: #182433;
    border-color: rgba(255, 255, 255, 0.12);
    color: #94a3b8;
}
.filter-pill-btn:hover {
    border-color: #3b82f6;
    color: #3b82f6;
}
.filter-pill-btn.active {
    background-color: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
}
.filter-pill-btn.active .pill-count {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}
.pill-count {
    display: inline-block;
    padding: 0px 6px;
    font-size: 0.7rem;
    border-radius: 9999px;
    background: rgba(0, 0, 0, 0.08);
}
[data-bs-theme="dark"] .pill-count {
    background: rgba(255, 255, 255, 0.12);
}

/* Batch Action Bar */
.batch-action-bar {
    border-radius: 8px;
    background-color: #f1f5f9;
    border: 1px solid #e2e8f0;
}
[data-bs-theme="dark"] .batch-action-bar {
    background-color: #182433 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}

/* Checkbox sentuhan mobile */
.mhs-check-wrap {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    width: 32px;
    height: 32px;
    border-radius: 6px;
}
.mhs-check-wrap:hover {
    background: rgba(37, 99, 235, 0.1);
}
.mhs-check-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
    margin: 0 !important;
}

/* Highlight flash saat status di-set massal */
@keyframes rowUpdatedFlash {
    0% { background-color: rgba(37, 99, 235, 0.25); }
    100% { background-color: transparent; }
}
.row-flash-active {
    animation: rowUpdatedFlash 0.75s ease-out;
}

/* Segmented Button Metode Perkuliahan */
.metode-btn-group .btn {
    font-size: 0.85rem;
    padding: 6px 12px;
    font-weight: 600;
}
.mhs-table-container tbody tr {
    content-visibility: auto;
    contain-intrinsic-size: auto 54px;
}

/* Flatpickr Kalender Indonesia & Dark Mode */
.flatpickr-tanggal-indo + .form-control[readonly] {
    cursor: pointer;
    background-color: var(--tblr-bg-forms, #ffffff);
}
[data-bs-theme="dark"] .flatpickr-tanggal-indo + .form-control[readonly] {
    background-color: #151f2c !important;
    color: #f8fafc !important;
}
[data-bs-theme="dark"] .flatpickr-calendar {
    background: #1e293b !important;
    border-color: #334155 !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45) !important;
    color: #f8fafc !important;
}
[data-bs-theme="dark"] .flatpickr-calendar.arrowTop:before,
[data-bs-theme="dark"] .flatpickr-calendar.arrowTop:after {
    border-bottom-color: #1e293b !important;
}
[data-bs-theme="dark"] .flatpickr-calendar.arrowBottom:before,
[data-bs-theme="dark"] .flatpickr-calendar.arrowBottom:after {
    border-top-color: #1e293b !important;
}
[data-bs-theme="dark"] .flatpickr-months .flatpickr-month,
[data-bs-theme="dark"] .flatpickr-current-month .flatpickr-monthDropdown-months,
[data-bs-theme="dark"] .flatpickr-current-month input.cur-year,
[data-bs-theme="dark"] span.flatpickr-weekday {
    color: #e2e8f0 !important;
    fill: #e2e8f0 !important;
    background: transparent !important;
}
[data-bs-theme="dark"] .flatpickr-current-month .flatpickr-monthDropdown-months option {
    background: #1e293b;
    color: #f8fafc;
}
[data-bs-theme="dark"] .flatpickr-months .flatpickr-prev-month,
[data-bs-theme="dark"] .flatpickr-months .flatpickr-next-month {
    color: #cbd5e1 !important;
    fill: #cbd5e1 !important;
}
[data-bs-theme="dark"] .flatpickr-months .flatpickr-prev-month svg,
[data-bs-theme="dark"] .flatpickr-months .flatpickr-next-month svg {
    fill: #cbd5e1 !important;
}
[data-bs-theme="dark"] .flatpickr-day {
    color: #e2e8f0 !important;
}
[data-bs-theme="dark"] .flatpickr-day.prevMonthDay,
[data-bs-theme="dark"] .flatpickr-day.nextMonthDay {
    color: #64748b !important;
}
[data-bs-theme="dark"] .flatpickr-day:hover,
[data-bs-theme="dark"] .flatpickr-day:focus {
    background: #334155 !important;
    border-color: #334155 !important;
}
[data-bs-theme="dark"] .flatpickr-day.today {
    border-color: #60a5fa !important;
}
[data-bs-theme="dark"] .flatpickr-day.selected {
    background: #206bc4 !important;
    border-color: #206bc4 !important;
    color: #ffffff !important;
}
</style>
@endsection

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-start align-items-md-center">
            <div class="col-12 col-md">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb">
                        @if($isAsdos)
                            <li class="breadcrumb-item"><a href="{{ route('asdos.dashboard-render') }}">Dashboard Asdos</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dosen.absensi-kelas.index') }}">Daftar Mata Kuliah</a></li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route('dosen.absensi-kelas.index') }}">Daftar Mata Kuliah</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">Absensi Kelas</li>
                    </ol>
                </nav>
                <div class="page-pretitle">{{ $menus }}</div>
                <h2 class="page-title"><i class="fas fa-user-check me-2 text-primary"></i>{{ $pages }}</h2>
            </div>
            
            <div class="col-12 col-md-auto ms-md-auto d-print-none">
                <div class="d-flex flex-column align-items-start align-items-md-end gap-3">
                    <div class="form-check form-switch mb-0 mt-2 mt-md-0">
                        <input class="form-check-input" type="checkbox" id="colorblindToggle">
                        <label class="form-check-label fw-bold" for="colorblindToggle">Mode Aksesibilitas</label>
                    </div>
                    
                    <div class="btn-list flex-column flex-sm-row w-100">
                        @if($isAsdos)
                            <a href="{{ route('asdos.rekap-tugas') }}" class="btn btn-outline-primary shadow-sm w-100 w-sm-auto">
                                <i class="fas fa-calendar-check me-1"></i> Rekap Tugas Asdos
                            </a>
                        @endif
                        <a href="{{ route('dosen.absensi-kelas.rekap', ['mata_kuliah_id' => $mataKuliah->id]) }}" class="btn btn-info shadow-sm w-100 w-sm-auto">
                            <i class="fas fa-chart-line me-1"></i> Lihat Rekap
                        </a>
                        <a href="{{ route('dosen.absensi-kelas.index') }}" class="btn btn-outline-secondary shadow-sm w-100 w-sm-auto">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible"><div class="d-flex"><div><i class="fas fa-check-circle me-2"></i></div><div>{{ session('success') }}</div></div><a class="btn-close" data-bs-dismiss="alert"></a></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible"><div class="d-flex"><div><i class="fas fa-exclamation-triangle me-2"></i></div><div>{{ session('error') }}</div></div><a class="btn-close" data-bs-dismiss="alert"></a></div>
        @endif



        <div id="absensiDynamicWrapper" data-meeting-groups="{{ json_encode($meetingGroups ?? []) }}" style="transition: opacity 0.15s ease;">
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary-lt d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                <h3 class="card-title mb-0"><strong>Mata Kuliah:</strong> {{ $mataKuliah->name }}</h3>
                <span class="badge bg-primary text-white fs-5">Semester {{ $mataKuliah->semester ?? '-' }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @if($groupedMahasiswa->isNotEmpty())
                    <div class="col-md-6">
                        <label class="form-label required text-primary" for="kelasSelector">Pilih Kelas</label>
                        <select class="form-select border-primary text-primary fw-bold" id="kelasSelector">
                            @php $dropdownIndex = 0; @endphp
                            @foreach($groupedMahasiswa as $kelompok => $mahasiswas)
                                <option value="kelas-{{ $dropdownIndex }}"
                                        data-kelompok="{{ $kelompok }}"
                                        {{ ($selectedKelompok ?? '') === $kelompok ? 'selected' : '' }}>
                                    {{ $kelompok }} ({{ count($mahasiswas) }} Mahasantri)
                                </option>
                                @php $dropdownIndex++; @endphp
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="{{ $groupedMahasiswa->isNotEmpty() ? 'col-md-6' : 'col-12' }}">
                        <label class="form-label required" for="pertemuanSelector">Pilih Pertemuan</label>
                        <select class="form-select" id="pertemuanSelector">
                             @for($i = 1; $i <= 14; $i++)
                                @php
                                    $savedGroups = $meetingGroups[$i] ?? [];
                                    $activeClean = $selectedKelompokClean ?? '';
                                    $isSelectedClassSaved = false;
                                    foreach ($savedGroups as $g) {
                                        if ($activeClean !== '' && explode(' (', $g)[0] === $activeClean) {
                                            $isSelectedClassSaved = true;
                                            break;
                                        }
                                    }
                                    $statusText = $isSelectedClassSaved ? ' (Sudah Diabsen)' : '';
                                @endphp
                                <option value="{{ $i }}" {{ $pertemuan_ke == $i ? 'selected' : '' }}>
                                    Pertemuan ke - {{ $i }}{{ $statusText }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="col-12 mt-3 pt-3 border-top">
                        <label class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="krsOnlyToggle" {{ isset($krs_only) && $krs_only ? 'checked' : '' }}>
                            <span class="form-check-label text-primary fw-bold">Hanya Tampilkan Mahasantri KRS Aktif</span>
                        </label>
                        <small class="text-muted d-block mt-1">Jika dinyalakan, mahasantri draft KRS tidak muncul.</small>
                    </div>
                </div>
            </div>
        </div>

        @if($groupedMahasiswa->isNotEmpty())
        <div class="card mb-4 shadow-sm" id="kelasContainers">
            @php $contentIndex = 0; @endphp
            @foreach($groupedMahasiswa as $kelompok => $mahasiswas)
            @php
                $cntAll = count($mahasiswas);
                $cntHadir = 0; $cntSakit = 0; $cntIzin = 0; $cntAlpa = 0;
                foreach ($mahasiswas as $_m) {
                    $_st = $_m->status_absen ?: 'Hadir';
                    if ($_st === 'Hadir') $cntHadir++;
                    elseif ($_st === 'Sakit') $cntSakit++;
                    elseif ($_st === 'Izin') $cntIzin++;
                    elseif ($_st === 'Alpa') $cntAlpa++;
                }
            @endphp

            <div class="kelas-form-container" id="kelas-{{ $contentIndex }}" data-index="{{ $contentIndex }}" data-kelompok="{{ $kelompok }}" style="{{ ($selectedKelompok ?? '') === $kelompok ? '' : 'display: none;' }}">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h3 class="card-title text-primary mb-0"><i class="fas fa-users me-2"></i> Absensi: <strong>{{ $kelompok }}</strong></h3>
                    <span class="badge bg-secondary-lt fs-6">{{ count($mahasiswas) }} Mahasantri</span>
                </div>

                <form action="{{ route('dosen.absensi-kelas.store') }}" method="POST" id="form-absensi-{{ $contentIndex }}">
                    @csrf
                    <input type="hidden" name="mata_kuliah_id" value="{{ $mataKuliah->id }}">
                    <input type="hidden" name="pertemuan_ke" value="{{ $pertemuan_ke }}">
                    <input type="hidden" name="kelompok" value="{{ $kelompok }}">
                    <input type="hidden" name="krs_only" value="{{ isset($krs_only) && $krs_only ? 1 : 0 }}">

                    @php 
                        $pertemuanTab = $pertemuans[$kelompok] ?? null; 
                        $currentMetode = old('metode', $pertemuanTab->metode ?? 'Offline');
                        $isRegulerB = stripos($kelompok, 'REG B') !== false || stripos($kelompok, 'REGULER B') !== false;
                    @endphp

                    @if($isRegulerB)
                        <div class="alert alert-warning mb-0 rounded-0 border-start-0 border-end-0 border-top-0 d-flex align-items-center gap-2">
                            <i class="fas fa-exclamation-triangle flex-shrink-0"></i>
                            <div class="small">
                                <strong>Perhatian Kelas Khusus ({{ $kelompok }}):</strong> Pastikan Anda memang berniat mengisi absensi untuk kelas <strong>Reguler B</strong> dan bukan Reguler A.
                            </div>
                        </div>
                    @endif

                    <div class="p-3 border-bottom bg-body">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-lg-2">
                                <label class="form-label required">Tanggal Pertemuan</label>
                                @php
                                    $rawTanggal = old('tanggal', $pertemuanTab->tanggal ?? date('Y-m-d'));
                                    $isoTanggal = $rawTanggal ? \Carbon\Carbon::parse($rawTanggal)->format('Y-m-d') : date('Y-m-d');
                                @endphp
                                <div class="input-icon">
                                    <input type="text"
                                           name="tanggal"
                                           class="form-control flatpickr-tanggal-indo"
                                           value="{{ $isoTanggal }}"
                                           placeholder="dd/mm/yyyy"
                                           autocomplete="off"
                                           required>
                                    <span class="input-icon-addon">
                                        <i class="far fa-calendar-alt"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- PENGATURAN METODE PERKULIAHAN (OFFLINE / ONLINE / TUGAS) -->
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label required">Metode Pertemuan</label>
                                <div class="btn-group w-100 metode-btn-group" role="group">
                                    <input type="radio" class="btn-check" name="metode" id="metode_offline_{{ $contentIndex }}" value="Offline" {{ $currentMetode === 'Offline' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="metode_offline_{{ $contentIndex }}" title="Perkuliahan Tatap Muka di Kelas">
                                        <i class="fas fa-chalkboard-teacher me-1"></i> Offline
                                    </label>

                                    <input type="radio" class="btn-check" name="metode" id="metode_online_{{ $contentIndex }}" value="Online" {{ $currentMetode === 'Online' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-azure" for="metode_online_{{ $contentIndex }}" title="Perkuliahan Daring">
                                        <i class="fas fa-video me-1"></i> Online
                                    </label>

                                    <input type="radio" class="btn-check" name="metode" id="metode_tugas_{{ $contentIndex }}" value="Tugas" {{ $currentMetode === 'Tugas' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-warning" for="metode_tugas_{{ $contentIndex }}" title="Penugasan Mandiri / Terstruktur">
                                        <i class="fas fa-tasks me-1"></i> Tugas
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-2">
                                <label class="form-label">Topik / Materi</label>
                                <input type="text" name="materi" class="form-control" placeholder="Materi khusus kelas ini" value="{{ old('materi', $pertemuanTab->materi ?? '') }}">
                            </div>

                            @php
                                $hasOldForTab = old('kelompok') === $kelompok;
                                $dosenUtamaId = $mataKuliah->dosen1_id ?? null;
                                $existingDosenId = $pertemuanTab->dosen_id ?? null;
                                $existingAsdosId = $pertemuanTab->asdos_id ?? null;
                                $existingIsPengganti = (bool)($pertemuanTab->is_dosen_pengganti ?? false);

                                // Deteksi data lama: jika dosen_id adalah akun asdos dan bukan ditandai sebagai pengganti
                                if (!$existingIsPengganti && $pertemuanTab && $pertemuanTab->dosen && (int)$pertemuanTab->dosen->raw_type === 2) {
                                    $existingAsdosId = $pertemuanTab->dosen_id;
                                    $existingDosenId = $dosenUtamaId;
                                }

                                $assignedDosenIds = array_filter([
                                    $mataKuliah->dosen1_id ?? null,
                                    $mataKuliah->dosen2_id ?? null,
                                    $mataKuliah->dosen3_id ?? null,
                                ]);

                                if (!$existingIsPengganti && $existingDosenId && !in_array($existingDosenId, $assignedDosenIds)) {
                                    $existingIsPengganti = true;
                                }

                                $isPenggantiActive = $hasOldForTab ? (bool)old('is_dosen_pengganti') : $existingIsPengganti;
                                if (empty($assignedDosenIds) && !$hasOldForTab) {
                                    $isPenggantiActive = true;
                                }

                                $finalDosenId = $hasOldForTab ? old('dosen_id', $dosenUtamaId) : ($existingDosenId ?: $dosenUtamaId);
                                $finalDosenPenggantiId = $hasOldForTab ? old('dosen_pengganti_id') : ($existingIsPengganti ? $existingDosenId : '');
                                $finalAsdosId = $hasOldForTab ? old('asdos_id') : ($existingAsdosId ?: ($isAsdos ? Auth::guard('dosen')->id() : ''));
                            @endphp

                            <div class="col-12 col-sm-6 col-lg-3">
                                <label class="form-label text-primary fw-bold">
                                    <i class="fas fa-chalkboard-teacher me-1"></i>
                                    <span id="label_dosen_{{ $contentIndex }}">{{ $isPenggantiActive ? 'Dosen Pengganti' : 'Dosen Pengampu' }}</span>
                                </label>

                                <select name="dosen_id"
                                        id="dosen_utama_select_{{ $contentIndex }}"
                                        class="form-select border-primary {{ $isPenggantiActive ? 'd-none' : '' }}"
                                        {{ $isPenggantiActive ? 'disabled' : 'required' }}>
                                    @if(isset($mataKuliah))
                                        @if($mataKuliah->dosen1)
                                            <option value="{{ $mataKuliah->dosen1->id }}" {{ $finalDosenId == $mataKuliah->dosen1->id ? 'selected' : '' }}>
                                                {{ $mataKuliah->dosen1->name }} (Utama)
                                            </option>
                                        @endif
                                        @if($mataKuliah->dosen2)
                                            <option value="{{ $mataKuliah->dosen2->id }}" {{ $finalDosenId == $mataKuliah->dosen2->id ? 'selected' : '' }}>
                                                {{ $mataKuliah->dosen2->name }} (Dosen 2)
                                            </option>
                                        @endif
                                        @if($mataKuliah->dosen3)
                                            <option value="{{ $mataKuliah->dosen3->id }}" {{ $finalDosenId == $mataKuliah->dosen3->id ? 'selected' : '' }}>
                                                {{ $mataKuliah->dosen3->name }} (Dosen 3)
                                            </option>
                                        @endif
                                    @endif
                                </select>

                                <select name="dosen_pengganti_id"
                                        id="dosen_pengganti_select_{{ $contentIndex }}"
                                        class="form-select border-warning {{ $isPenggantiActive ? '' : 'd-none' }}"
                                        {{ $isPenggantiActive ? 'required' : 'disabled' }}>
                                    <option value="">-- Pilih Dosen Pengganti --</option>
                                    @if(isset($dosenPenggantiList) && $dosenPenggantiList->isNotEmpty())
                                        <optgroup label="Dosen Aktif">
                                            @foreach($dosenPenggantiList as $dp)
                                                <option value="{{ $dp->id }}" {{ $finalDosenPenggantiId == $dp->id ? 'selected' : '' }}>
                                                    {{ $dp->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                    @if(isset($asistenDosenList) && $asistenDosenList->isNotEmpty())
                                        <optgroup label="Asisten Dosen (Pengganti)">
                                            @foreach($asistenDosenList as $ad)
                                                <option value="{{ $ad->id }}" {{ $finalDosenPenggantiId == $ad->id ? 'selected' : '' }}>
                                                    {{ $ad->name }} (Asdos)
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>

                                <div class="form-check form-switch mt-2 mb-0">
                                    <input class="form-check-input toggle-dosen-pengganti"
                                           type="checkbox"
                                           name="is_dosen_pengganti"
                                           value="1"
                                           id="toggle_pengganti_{{ $contentIndex }}"
                                           data-index="{{ $contentIndex }}"
                                           {{ $isPenggantiActive ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold {{ $isPenggantiActive ? 'text-warning' : 'text-muted' }}"
                                           id="toggle_pengganti_label_{{ $contentIndex }}"
                                           for="toggle_pengganti_{{ $contentIndex }}">
                                        <i class="fas fa-exchange-alt me-1"></i>Digantikan dosen lain
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-2">
                                <label class="form-label text-primary fw-bold">
                                    <i class="fas fa-user-shield me-1"></i> Asisten Dosen
                                </label>
                                <select name="asdos_id" class="form-select">
                                    <option value="">-- Tanpa Asdos --</option>
                                    @if(isset($asistenDosenList) && $asistenDosenList->isNotEmpty())
                                        @foreach($asistenDosenList as $asdos)
                                            <option value="{{ $asdos->id }}" {{ $finalAsdosId == $asdos->id ? 'selected' : '' }}>
                                                {{ $asdos->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    @if($isAsdos)
                    <!-- ======================================================= -->
                    <!-- TOOLBAR KHUSUS ASISTEN DOSEN: PENCARIAN & TANDAIN CEPAT -->
                    <!-- ======================================================= -->
                    <div class="asdos-toolbar-panel p-2 p-md-3">
                        <!-- Baris 1: Live Pencarian & Tombol Shortcut Semua Hadir -->
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col">
                                <div class="input-icon">
                                    <span class="input-icon-addon">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control form-control-sm mhs-search-box" 
                                           data-index="{{ $contentIndex }}" 
                                           placeholder="Cari nama atau NIM mahasantri...">
                                </div>
                            </div>
                            <div class="col-auto">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-success btn-mark-all-hadir fw-bold" 
                                        data-index="{{ $contentIndex }}" 
                                        title="Ubah semua mahasantri kelas ini langsung menjadi Hadir">
                                    <i class="fas fa-check-double me-1"></i><span class="d-none d-sm-inline">Semua </span>Hadir
                                </button>
                            </div>
                        </div>

                        <!-- Baris 2: Filter Status Pills (Real-time live filter) -->
                        <div class="filter-pills-scroll mb-2">
                            <div class="d-flex align-items-center gap-1 filter-pills-container" data-index="{{ $contentIndex }}">
                                <button type="button" class="filter-pill-btn active" data-filter="all" data-index="{{ $contentIndex }}">
                                    Semua <span class="pill-count count-all-{{ $contentIndex }}">{{ $cntAll }}</span>
                                </button>
                                <button type="button" class="filter-pill-btn" data-filter="Hadir" data-index="{{ $contentIndex }}">
                                    Hadir <span class="pill-count count-hadir-{{ $contentIndex }}">{{ $cntHadir }}</span>
                                </button>
                                <button type="button" class="filter-pill-btn" data-filter="Sakit" data-index="{{ $contentIndex }}">
                                    Sakit <span class="pill-count count-sakit-{{ $contentIndex }}">{{ $cntSakit }}</span>
                                </button>
                                <button type="button" class="filter-pill-btn" data-filter="Izin" data-index="{{ $contentIndex }}">
                                    Izin <span class="pill-count count-izin-{{ $contentIndex }}">{{ $cntIzin }}</span>
                                </button>
                                <button type="button" class="filter-pill-btn" data-filter="Alpa" data-index="{{ $contentIndex }}">
                                    Alpa <span class="pill-count count-alpa-{{ $contentIndex }}">{{ $cntAlpa }}</span>
                                </button>
                                <button type="button" class="filter-pill-btn" data-filter="selected" data-index="{{ $contentIndex }}">
                                    Terpilih <span class="pill-count count-selected-{{ $contentIndex }}">0</span>
                                </button>
                            </div>
                        </div>

                        <!-- Baris 3: Panel Tandain Cepat Terpilih (Layout Stabil: Posisi Tombol Tidak Pernah Berpindah) -->
                        <div class="batch-action-bar p-2 mb-1">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-check mb-0">
                                    <input type="checkbox" class="form-check-input check-all-master" data-index="{{ $contentIndex }}">
                                    <span class="form-check-label fw-bold small text-primary">
                                        Pilih Semua Mahasantri
                                    </span>
                                </label>
                                <span class="badge bg-secondary-lt select-counter-badge-{{ $contentIndex }} fw-bold" style="font-size: 0.75rem;">
                                    0 Dipilih
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-1 w-100">
                                <button type="button" class="btn btn-sm btn-success flex-fill py-1 px-1 btn-apply-batch fw-semibold" data-status="Hadir" data-index="{{ $contentIndex }}" title="Set status terpilih menjadi Hadir">
                                    <i class="fas fa-check me-1"></i>Hadir
                                </button>
                                <button type="button" class="btn btn-sm btn-primary flex-fill py-1 px-1 btn-apply-batch fw-semibold" data-status="Sakit" data-index="{{ $contentIndex }}" title="Set status terpilih menjadi Sakit">
                                    <i class="fas fa-heartbeat me-1"></i>Sakit
                                </button>
                                <button type="button" class="btn btn-sm btn-warning text-dark flex-fill py-1 px-1 btn-apply-batch fw-semibold" data-status="Izin" data-index="{{ $contentIndex }}" title="Set status terpilih menjadi Izin">
                                    <i class="fas fa-envelope-open-text me-1"></i>Izin
                                </button>
                                <button type="button" class="btn btn-sm btn-danger flex-fill py-1 px-1 btn-apply-batch fw-semibold" data-status="Alpa" data-index="{{ $contentIndex }}" title="Set status terpilih menjadi Alpa">
                                    <i class="fas fa-times me-1"></i>Alpa
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- TABEL ABSENSI MAHASANTRI -->
                    <div class="table-responsive">
                        <table class="table table-vcenter table-striped table-hover mb-0 mhs-table-container" id="table-container-{{ $contentIndex }}">
                            <thead>
                                <tr>
                                    @if($isAsdos)
                                    <th style="width: 44px;" class="text-center px-1">
                                        <div class="mhs-check-wrap" title="Pilih Semua Mahasantri">
                                            <input type="checkbox" class="form-check-input mhs-check-input check-all-tablehead" data-index="{{ $contentIndex }}">
                                        </div>
                                    </th>
                                    @endif
                                    <th class="w-1 text-center {{ $isAsdos ? 'd-none d-sm-table-cell' : '' }}">No</th>
                                    <th>Mahasantri</th>
                                    <th class="text-center" style="width: 125px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mahasiswas as $index => $mhs)
                                @php
                                    $currStatus = $mhs->status_absen ?: 'Hadir';
                                @endphp
                                <tr class="mhs-item-row" 
                                    id="row-{{ $contentIndex }}-{{ $mhs->id }}"
                                    data-id="{{ $mhs->id }}"
                                    data-name="{{ strtolower($mhs->name) }}"
                                    data-nim="{{ strtolower($mhs->nim) }}"
                                    data-status="{{ $currStatus }}"
                                    data-index="{{ $contentIndex }}">
                                    
                                    @if($isAsdos)
                                    <td class="text-center px-1">
                                        <div class="mhs-check-wrap">
                                            <input type="checkbox" 
                                                   class="form-check-input mhs-check-input row-mhs-checkbox" 
                                                   data-id="{{ $mhs->id }}" 
                                                   data-index="{{ $contentIndex }}">
                                        </div>
                                    </td>
                                    @endif

                                    <td class="text-center {{ $isAsdos ? 'd-none d-sm-table-cell text-muted small' : '' }}">
                                        {{ $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="fw-bold nama-mhs-wrap">{{ $mhs->name }}</div>
                                        <div class="mt-1"><span class="badge bg-secondary text-white badge-nim">{{ $mhs->nim }}</span></div>
                                    </td>
                                    <td class="text-end text-sm-center">
                                        @php $statusClass = 'absen-' . strtolower($currStatus); @endphp
                                        <select name="absensi[{{ $mhs->id }}]" 
                                                class="form-select form-select-sm select-absen-mobile fw-bold status-select {{ $statusClass }}" 
                                                data-id="{{ $mhs->id }}"
                                                data-index="{{ $contentIndex }}"
                                                onchange="handleSelectChange(this)">
                                            <option value="" disabled {{ !$mhs->status_absen ? 'selected' : '' }}>Pilih...</option>
                                            <option value="Hadir" {{ $currStatus == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="Sakit" {{ $currStatus == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="Izin" {{ $currStatus == 'Izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="Alpa" {{ $currStatus == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-center py-4 text-muted d-none empty-search-placeholder-{{ $contentIndex }}">
                            <i class="fas fa-search fs-2 mb-2 d-block text-secondary"></i>
                            Tidak ada mahasantri yang cocok dengan filter pencarian.
                        </div>
                    </div>
                    
                    <!-- BOTTOM FLOATING ACTION BAR -->
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 action-bar-sticky">
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2">
                            <label class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="sync_nilai" value="1" checked>
                                <span class="form-check-label fw-bold text-azure-dynamic">Sinkronkan Nilai Keaktifan</span>
                            </label>

                            <!-- RINGKASAN LIVE STATUS PRESENSI -->
                            <div class="d-flex align-items-center gap-1 ms-sm-2 flex-wrap" id="statusSummary-{{ $contentIndex }}">
                                <span class="badge bg-success text-white" title="Total Hadir"><span class="badge-count-hadir-{{ $contentIndex }}">{{ $cntHadir }}</span> Hadir</span>
                                <span class="badge bg-primary text-white" title="Total Sakit"><span class="badge-count-sakit-{{ $contentIndex }}">{{ $cntSakit }}</span> Sakit</span>
                                <span class="badge bg-warning text-dark" title="Total Izin"><span class="badge-count-izin-{{ $contentIndex }}">{{ $cntIzin }}</span> Izin</span>
                                <span class="badge bg-danger text-white" title="Total Alpa"><span class="badge-count-alpa-{{ $contentIndex }}">{{ $cntAlpa }}</span> Alpa</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 w-md-auto">
                            <i class="fas fa-save me-2"></i> Simpan Absen Kelas Ini
                        </button>
                    </div>
                </form>
            </div>
            
            @php $contentIndex++; @endphp
            @endforeach
        </div>
        @else
        <div class="card mb-3">
            <div class="card-body text-center py-5 text-muted">
                <i class="fas fa-user-slash fa-3x mb-3"></i>
                <h4>Tidak ada data mahasantri.</h4>
            </div>
        </div>
        @endif
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('dist/assets/extensions/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('dist/assets/extensions/flatpickr/l10n/id.js') }}"></script>
<script>
    // 1. State & Realtime Loader (sinkron antara Pilih Pertemuan, Pilih Kelas, dan Filter KRS)
    let absensiFetchController = null;

    function buildAbsensiUrl(overrides = {}) {
        const url = new URL(window.location.href);
        const pertemuanSel = document.getElementById('pertemuanSelector');
        const kelasSel = document.getElementById('kelasSelector');
        const krsToggle = document.getElementById('krsOnlyToggle');

        const pertemuanVal = overrides.pertemuan_ke !== undefined
            ? overrides.pertemuan_ke
            : (pertemuanSel ? pertemuanSel.value : (url.searchParams.get('pertemuan_ke') || '1'));

        let kelompokVal = overrides.kelompok;
        if (kelompokVal === undefined) {
            if (kelasSel && kelasSel.selectedOptions && kelasSel.selectedOptions[0]) {
                kelompokVal = kelasSel.selectedOptions[0].dataset.kelompok || '';
            } else {
                kelompokVal = url.searchParams.get('kelompok') || '';
            }
        }

        const krsVal = overrides.krs_only !== undefined
            ? overrides.krs_only
            : (krsToggle ? (krsToggle.checked ? '1' : '0') : (url.searchParams.get('krs_only') || '0'));

        url.searchParams.set('pertemuan_ke', pertemuanVal);
        url.searchParams.set('krs_only', krsVal);
        if (kelompokVal) {
            url.searchParams.set('kelompok', kelompokVal);
        } else {
            url.searchParams.delete('kelompok');
        }
        return url.toString();
    }

    function getMeetingGroupsMap() {
        const wrapper = document.getElementById('absensiDynamicWrapper');
        if (!wrapper) return {};
        try {
            return JSON.parse(wrapper.getAttribute('data-meeting-groups') || '{}');
        } catch (e) {
            return {};
        }
    }

    function updatePertemuanDropdownForClass(kelompokVal) {
        const pertemuanSel = document.getElementById('pertemuanSelector');
        if (!pertemuanSel) return null;

        const cleanKel = (kelompokVal || '').split(' (')[0];
        const meetingGroups = getMeetingGroupsMap();
        let nextUnrecorded = null;
        let optionsHtml = '';

        for (let i = 1; i <= 14; i++) {
            const savedList = meetingGroups[String(i)] || meetingGroups[i] || [];
            const isSaved = cleanKel !== '' && savedList.some(g => String(g).split(' (')[0] === cleanKel);
            if (!isSaved && nextUnrecorded === null) {
                nextUnrecorded = String(i);
            }
            const label = 'Pertemuan ke - ' + i + (isSaved ? ' (Sudah Diabsen)' : '');
            optionsHtml += `<option value="${i}">${label}</option>`;
        }

        const targetPertemuan = nextUnrecorded || '14';
        pertemuanSel.innerHTML = optionsHtml;
        pertemuanSel.value = targetPertemuan;
        return targetPertemuan;
    }

    function reloadAbsensiDynamicArea(urlStr, pushHistory = true) {
        const wrapper = document.getElementById('absensiDynamicWrapper');
        if (!wrapper) {
            window.location.href = urlStr;
            return;
        }

        if (absensiFetchController) {
            absensiFetchController.abort();
        }
        absensiFetchController = new AbortController();

        wrapper.style.opacity = '0.55';
        wrapper.style.pointerEvents = 'none';

        fetch(urlStr, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: absensiFetchController.signal
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error');
            return res.text();
        })
        .then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newWrapper = doc.getElementById('absensiDynamicWrapper');
            if (!newWrapper) {
                window.location.href = urlStr;
                return;
            }

            wrapper.setAttribute('data-meeting-groups', newWrapper.getAttribute('data-meeting-groups') || '{}');
            wrapper.innerHTML = newWrapper.innerHTML;
            if (pushHistory) {
                window.history.pushState(null, '', urlStr);
            }
            bindAbsensiDynamicArea();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Reload absensi realtime error:', err);
                window.location.href = urlStr;
            }
        })
        .finally(() => {
            wrapper.style.opacity = '1';
            wrapper.style.pointerEvents = 'auto';
        });
    }

    // 2. Fungsi Ubah Warna Dropdown Select
    function updateSelectColor(selectElement) {
        selectElement.classList.remove('absen-hadir', 'absen-sakit', 'absen-izin', 'absen-alpa', 'absen-kosong');
        const value = selectElement.value;
        if (value === 'Hadir') {
            selectElement.classList.add('absen-hadir');
        } else if (value === 'Sakit') {
            selectElement.classList.add('absen-sakit');
        } else if (value === 'Izin') {
            selectElement.classList.add('absen-izin');
        } else if (value === 'Alpa') {
            selectElement.classList.add('absen-alpa');
        } else {
            selectElement.classList.add('absen-kosong');
        }
    }

    // Handle perubahan individual status
    function handleSelectChange(selectElement) {
        updateSelectColor(selectElement);
        const row = selectElement.closest('.mhs-item-row');
        if (row) {
            row.setAttribute('data-status', selectElement.value);
        }
        const index = selectElement.getAttribute('data-index');
        updateCounters(index);
    }

    // 3. Hitung Counter Status Realtime per Tab Kelas
    function updateCounters(index) {
        const rows = document.querySelectorAll(`.mhs-item-row[data-index="${index}"]`);
        let total = rows.length;
        let hadir = 0, sakit = 0, izin = 0, alpa = 0, selected = 0;

        rows.forEach(row => {
            const select = row.querySelector('.status-select');
            const val = select ? select.value : '';
            if (val === 'Hadir') hadir++;
            else if (val === 'Sakit') sakit++;
            else if (val === 'Izin') izin++;
            else if (val === 'Alpa') alpa++;

            const chk = row.querySelector('.row-mhs-checkbox');
            if (chk && chk.checked) selected++;
        });

        // Update Pill Counts
        const countAll = document.querySelector(`.count-all-${index}`);
        if (countAll) countAll.textContent = total;
        const countHadir = document.querySelector(`.count-hadir-${index}`);
        if (countHadir) countHadir.textContent = hadir;
        const countSakit = document.querySelector(`.count-sakit-${index}`);
        if (countSakit) countSakit.textContent = sakit;
        const countIzin = document.querySelector(`.count-izin-${index}`);
        if (countIzin) countIzin.textContent = izin;
        const countAlpa = document.querySelector(`.count-alpa-${index}`);
        if (countAlpa) countAlpa.textContent = alpa;
        const countSel = document.querySelector(`.count-selected-${index}`);
        if (countSel) countSel.textContent = selected;

        // Update Bottom Bar Badges
        const bHadir = document.querySelector(`.badge-count-hadir-${index}`);
        if (bHadir) bHadir.textContent = hadir;
        const bSakit = document.querySelector(`.badge-count-sakit-${index}`);
        if (bSakit) bSakit.textContent = sakit;
        const bIzin = document.querySelector(`.badge-count-izin-${index}`);
        if (bIzin) bIzin.textContent = izin;
        const bAlpa = document.querySelector(`.badge-count-alpa-${index}`);
        if (bAlpa) bAlpa.textContent = alpa;

        // Update Label Select Counter Badge (Posisi statis tanpa layout shift)
        const masterChk = document.querySelector(`.check-all-master[data-index="${index}"]`);
        const theadChk = document.querySelector(`.check-all-tablehead[data-index="${index}"]`);

        const badgeElem = document.querySelector(`.select-counter-badge-${index}`);
        if (badgeElem) {
            badgeElem.textContent = `${selected} Dipilih`;
            if (selected > 0) {
                badgeElem.className = `badge bg-primary text-white select-counter-badge-${index} fw-bold`;
            } else {
                badgeElem.className = `badge bg-secondary-lt select-counter-badge-${index} fw-bold`;
            }
        }

        if (masterChk) masterChk.checked = (selected > 0 && selected === total);
        if (theadChk) theadChk.checked = (selected > 0 && selected === total);
    }

    // 4. Inisialisasi Fitur Dinamis & Khusus Asdos (Realtime Dropdown, Search, Filter, Tandai Cepat)
    function bindAbsensiDynamicArea() {
        const pertemuanSelector = document.getElementById('pertemuanSelector');
        const kelasSelector = document.getElementById('kelasSelector');
        const krsOnlyToggle = document.getElementById('krsOnlyToggle');

        if (pertemuanSelector) {
            pertemuanSelector.addEventListener('change', function() {
                reloadAbsensiDynamicArea(buildAbsensiUrl({ pertemuan_ke: this.value }), true);
            });
        }

        if (krsOnlyToggle) {
            krsOnlyToggle.addEventListener('change', function() {
                reloadAbsensiDynamicArea(buildAbsensiUrl({ krs_only: this.checked ? '1' : '0' }), true);
            });
        }

        if (kelasSelector) {
            kelasSelector.addEventListener('change', function() {
                document.querySelectorAll('.kelas-form-container').forEach(el => el.style.display = 'none');
                const target = document.getElementById(this.value);
                if (target) target.style.display = 'block';

                const selectedOpt = this.selectedOptions && this.selectedOptions[0];
                const kelompokVal = selectedOpt ? (selectedOpt.dataset.kelompok || '') : '';
                const previousPertemuan = pertemuanSelector ? pertemuanSelector.value : '1';
                const targetPertemuan = updatePertemuanDropdownForClass(kelompokVal) || previousPertemuan;
                const nextUrl = buildAbsensiUrl({ kelompok: kelompokVal, pertemuan_ke: targetPertemuan });

                if (targetPertemuan !== previousPertemuan) {
                    reloadAbsensiDynamicArea(nextUrl, true);
                } else {
                    window.history.replaceState(null, '', nextUrl);
                }
            });
        }

        // B. State filter per tab
        const tabFilters = {};

        function applyFilterAndSearch(index) {
            const searchInput = document.querySelector(`.mhs-search-box[data-index="${index}"]`);
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            const activeFilter = tabFilters[index] || 'all';

            const rows = document.querySelectorAll(`.mhs-item-row[data-index="${index}"]`);
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const nim = row.getAttribute('data-nim') || '';
                const status = row.getAttribute('data-status') || '';
                const chk = row.querySelector('.row-mhs-checkbox');
                const isChecked = chk ? chk.checked : false;

                // Cek kriteria pencarian
                const matchSearch = !q || name.includes(q) || nim.includes(q);

                // Cek kriteria status pill
                let matchStatus = true;
                if (activeFilter === 'selected') {
                    matchStatus = isChecked;
                } else if (activeFilter !== 'all') {
                    matchStatus = (status === activeFilter);
                }

                if (matchSearch && matchStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const emptyPlaceholder = document.querySelector(`.empty-search-placeholder-${index}`);
            if (emptyPlaceholder) {
                emptyPlaceholder.classList.toggle('d-none', visibleCount > 0);
            }
        }

        // C. Event Pencarian Live
        document.querySelectorAll('.mhs-search-box').forEach(input => {
            input.addEventListener('input', function() {
                const index = this.getAttribute('data-index');
                applyFilterAndSearch(index);
            });
        });

        // D. Event Filter Pills (Semua, Hadir, Sakit, Izin, Alpa, Terpilih)
        document.querySelectorAll('.filter-pill-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const filter = this.getAttribute('data-filter');

                // Ubah active button di container tab ini
                document.querySelectorAll(`.filter-pill-btn[data-index="${index}"]`).forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                tabFilters[index] = filter;
                applyFilterAndSearch(index);
            });
        });

        // E. Event Checkbox Master ("Pilih Semua")
        function toggleCheckAll(index, isChecked) {
            const rows = document.querySelectorAll(`.mhs-item-row[data-index="${index}"]`);
            rows.forEach(row => {
                // Hanya centang baris yang saat ini terlihat sesuai filter/search (atau jika filter 'all' semua dicentang)
                if (row.style.display !== 'none') {
                    const chk = row.querySelector('.row-mhs-checkbox');
                    if (chk) chk.checked = isChecked;
                }
            });
            updateCounters(index);
        }

        document.querySelectorAll('.check-all-master, .check-all-tablehead').forEach(masterChk => {
            masterChk.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                toggleCheckAll(index, this.checked);
            });
        });

        // F. Event Checkbox Individual Row
        document.querySelectorAll('.row-mhs-checkbox').forEach(chk => {
            chk.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                updateCounters(index);
                // Jika sedang di mode filter 'terpilih', refresh tampilan
                if (tabFilters[index] === 'selected') {
                    applyFilterAndSearch(index);
                }
            });
        });

        // G. Fitur Tandai Cepat (Batch Actions: Set Hadir, Sakit, Izin, Alpa)
        document.querySelectorAll('.btn-apply-batch').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const targetStatus = this.getAttribute('data-status');
                const checkedRows = document.querySelectorAll(`.mhs-item-row[data-index="${index}"] .row-mhs-checkbox:checked`);

                if (checkedRows.length === 0) {
                    alert('Silakan pilih / centang setidaknya 1 mahasantri terlebih dahulu untuk menandai secara serentak.');
                    return;
                }

                checkedRows.forEach(chk => {
                    const row = chk.closest('.mhs-item-row');
                    if (row) {
                        const select = row.querySelector('.status-select');
                        if (select) {
                            select.value = targetStatus;
                            updateSelectColor(select);
                            row.setAttribute('data-status', targetStatus);
                            
                            // Visual feedback: flash efek
                            row.classList.remove('row-flash-active');
                            void row.offsetWidth; // Trigger reflow
                            row.classList.add('row-flash-active');
                        }
                    }
                });

                updateCounters(index);
                applyFilterAndSearch(index);
            });
        });

        // H. Fitur Shortcut 1-Klik: "Semua Hadir"
        document.querySelectorAll('.btn-mark-all-hadir').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const rows = document.querySelectorAll(`.mhs-item-row[data-index="${index}"]`);

                rows.forEach(row => {
                    const select = row.querySelector('.status-select');
                    if (select) {
                        select.value = 'Hadir';
                        updateSelectColor(select);
                        row.setAttribute('data-status', 'Hadir');
                    }
                });

                updateCounters(index);
                applyFilterAndSearch(index);
            });
        });

        // I. Toggle Dosen Pengganti per Tab Kelas
        document.querySelectorAll('.toggle-dosen-pengganti').forEach(chk => {
            chk.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                const utamaSelect = document.getElementById(`dosen_utama_select_${index}`);
                const penggantiSelect = document.getElementById(`dosen_pengganti_select_${index}`);
                const labelDosen = document.getElementById(`label_dosen_${index}`);
                const labelToggle = document.getElementById(`toggle_pengganti_label_${index}`);
                const isPengganti = this.checked;

                if (utamaSelect) {
                    utamaSelect.classList.toggle('d-none', isPengganti);
                    utamaSelect.disabled = isPengganti;
                    utamaSelect.required = !isPengganti;
                }
                if (penggantiSelect) {
                    penggantiSelect.classList.toggle('d-none', !isPengganti);
                    penggantiSelect.disabled = !isPengganti;
                    penggantiSelect.required = isPengganti;
                }
                if (labelDosen) {
                    labelDosen.textContent = isPengganti ? 'Dosen Pengganti' : 'Dosen Pengampu';
                }
                if (labelToggle) {
                    labelToggle.classList.toggle('text-warning', isPengganti);
                    labelToggle.classList.toggle('text-muted', !isPengganti);
                }
            });
        });

        // K. Kalender Indonesia (tampilan dd/mm/yyyy, nilai form tetap Y-m-d)
        if (typeof flatpickr !== 'undefined') {
            flatpickr('#absensiDynamicWrapper .flatpickr-tanggal-indo', {
                locale: 'id',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                altInputClass: 'form-control',
                allowInput: false,
                disableMobile: true
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        bindAbsensiDynamicArea();

        // J. Mode Aksesibilitas (Buta Warna) — terikat sekali di luar container dinamis
        const toggle = document.getElementById('colorblindToggle');
        if (toggle) {
            if (localStorage.getItem('colorblindMode') === 'true') { 
                document.body.classList.add('colorblind-mode'); 
                toggle.checked = true; 
            }
            toggle.addEventListener('change', function() {
                if (this.checked) { 
                    document.body.classList.add('colorblind-mode'); 
                    localStorage.setItem('colorblindMode', 'true'); 
                } else { 
                    document.body.classList.remove('colorblind-mode'); 
                    localStorage.setItem('colorblindMode', 'false'); 
                }
            });
        }

        window.addEventListener('popstate', function() {
            reloadAbsensiDynamicArea(window.location.href, false);
        });
    });
</script>
@endsection
