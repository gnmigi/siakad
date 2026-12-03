@extends('central.backpage.core-backpage-dosen')

@section('custom-css')
<style>
    /* Tema Ma'had Aly Maal Amin - Ustadz Modern Academic Elegance */
    .ustadz-hero-card {
        background: linear-gradient(135deg, #064e3b 0%, #0f766e 45%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 1.75rem 2rem;
        box-shadow: 0 12px 28px -5px rgba(15, 118, 110, 0.4);
        margin-bottom: 1.75rem;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .ustadz-hero-card::before {
        content: "";
        position: absolute;
        top: -50px;
        right: -30px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .ustadz-hero-card::after {
        content: "";
        position: absolute;
        right: -40px;
        bottom: -50px;
        width: 260px;
        height: 260px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    .hero-subpill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 500;
        background: rgba(0, 0, 0, 0.3) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }
    .hero-chip-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 9999px;
        font-size: 0.775rem;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        backdrop-filter: blur(4px);
    }
    .profile-avatar-hero {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
    }

    /* Modern Surface Cards */
    .dosen-card {
        background: var(--tblr-card-bg, #ffffff);
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        transition: all 0.25s ease;
        color: var(--tblr-body-color);
        position: relative;
        overflow: hidden;
        width: 100% !important;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
    }
    .dosen-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: rgba(15, 118, 110, 0.3);
    }
    .dosen-card-header {
        background: transparent;
        border-bottom: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.08));
        padding: 1rem 1.25rem;
    }

    .stats-icon-squircle {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }
    .icon-emerald { background: linear-gradient(135deg, #10b981, #047857); }
    .icon-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .icon-cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); }

    .stats-number {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.2;
        margin-top: 0.25rem;
        margin-bottom: 0.15rem;
    }
    .stats-label {
        color: var(--tblr-muted, #64748b);
        font-size: 0.825rem;
        font-weight: 500;
    }

    .arabic-text-gold {
        font-family: 'Amiri', 'Traditional Arabic', serif;
        color: #fde047 !important;
        letter-spacing: 0.5px;
    }

    /* Action Tiles */
    .quick-action-tile-dosen {
        background: var(--tblr-card-bg, #ffffff);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 14px;
        padding: 0.85rem 1rem;
        text-decoration: none;
        color: var(--tblr-body-color, #334155);
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .quick-action-tile-dosen:hover {
        transform: translateY(-2px);
        border-color: #0f766e;
        box-shadow: 0 6px 18px rgba(15, 118, 110, 0.15);
        color: #0f766e;
    }
    .quick-action-tile-dosen .action-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    /* Mahasantri Bimbingan Cards */
    .bimbingan-santri-card {
        background: var(--tblr-card-bg, #ffffff);
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 14px;
        transition: all 0.25s ease;
    }
    .bimbingan-santri-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        border-color: #0d9488;
    }
    .santri-name {
        color: #0f766e;
        font-weight: 700;
        font-size: 14px;
    }
    .santri-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .santri-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 13px;
    }
    .bimbingan-scroll-container {
        max-height: 480px;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        padding-right: 4px;
    }
    .bimbingan-scroll-container::-webkit-scrollbar {
        width: 6px;
    }
    .bimbingan-scroll-container::-webkit-scrollbar-thumb {
        background: rgba(15, 118, 110, 0.3);
        border-radius: 4px;
    }

    .list-group-item-mahad {
        border: none;
        border-radius: 10px;
        margin-bottom: 8px;
        background: rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
        color: var(--tblr-body-color);
        padding: 10px 14px;
    }
    .list-group-item-mahad:hover {
        background: rgba(15, 118, 110, 0.08);
    }

    /* Dark Mode High-Contrast Overrides */
    [data-bs-theme="dark"] .dosen-card,
    [data-bs-theme="dark"] .bimbingan-santri-card,
    [data-bs-theme="dark"] .quick-action-tile-dosen {
        background: #182234 !important;
        border-color: #283548 !important;
        color: #f8fafc !important;
    }
    [data-bs-theme="dark"] .dosen-card:hover,
    [data-bs-theme="dark"] .bimbingan-santri-card:hover,
    [data-bs-theme="dark"] .quick-action-tile-dosen:hover {
        border-color: #0d9488 !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
    }
    [data-bs-theme="dark"] .dosen-card-header {
        border-bottom-color: #283548 !important;
    }
    [data-bs-theme="dark"] .stats-label,
    [data-bs-theme="dark"] .santri-label {
        color: #94a3b8 !important;
    }
    [data-bs-theme="dark"] .santri-name {
        color: #34d399 !important;
    }
    [data-bs-theme="dark"] .santri-value {
        color: #f8fafc !important;
    }
    [data-bs-theme="dark"] .text-muted {
        color: #94a3b8 !important;
    }
    [data-bs-theme="dark"] .list-group-item-mahad {
        background: rgba(255, 255, 255, 0.03) !important;
        border-color: #283548 !important;
        color: #f1f5f9 !important;
    }
    [data-bs-theme="dark"] .bimbingan-scroll-container::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
    }

    @media (max-width: 767.98px) {
        .ustadz-hero-card {
            padding: 1.25rem 1rem;
            border-radius: 14px;
            margin-bottom: 1rem;
        }
        .profile-avatar-hero {
            width: 68px;
            height: 68px;
        }
    }
</style>
@endsection

@section('content')
    <div class="page-header d-print-none mb-3">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="arabic-text-gold small mb-1" style="font-size: 1rem;">
                        بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم
                    </div>
                    <h1 class="page-title fw-bold d-flex align-items-center gap-2">
                        <i class="fas fa-chalkboard-teacher text-teal"></i>
                        <span>Dashboard Ustadz</span>
                    </h1>
                </div>
                <div class="col-auto">
                    <div class="text-end">
                        <div class="h5 mb-0 fw-bold text-teal">{{ now()->locale('id')->translatedFormat('l') }}</div>
                        <div class="text-muted small">{{ now()->locale('id')->translatedFormat('d F Y') }} &bull; {{ now()->locale('id')->translatedFormat('H:i') }} WIB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            <!-- Welcome Hero Card (Matching Risalah Ilmiah Aesthetics) -->
            <div class="welcome-hero-card ustadz-hero-card">
                <div class="row align-items-center g-3">
                    <div class="col-md-auto text-center text-md-start">
                        <div class="position-relative d-inline-block">
                            @php
                                $dosenAvatar = $user->photo ? (Str::startsWith($user->photo, 'http') ? $user->photo : asset('storage/images/profile/' . $user->photo)) : asset('storage/images/profile/default.jpg');
                            @endphp
                            <img src="{{ $dosenAvatar }}" 
                                 alt="{{ $user->name }}" 
                                 class="profile-avatar-hero"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0f766e&color=fff&size=128';">
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle" style="width: 16px; height: 16px;" title="Ustadz Aktif"></span>
                        </div>
                    </div>
                    <div class="col-md text-center text-md-start">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                            <span class="hero-subpill">
                                <i class="fas fa-chalkboard-teacher text-warning"></i> Portal Asatidz Ma'had Aly
                            </span>
                            <span class="hero-chip-badge">
                                <i class="fas fa-calendar-alt text-info"></i> {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                            </span>
                            @if($user->nidn || $user->nip)
                            <span class="hero-chip-badge d-none d-sm-inline-flex">
                                <i class="fas fa-id-badge text-success"></i> NIDN/NIP: {{ $user->nidn ?: $user->nip }}
                            </span>
                            @endif
                        </div>
                        <div class="arabic-text-gold mb-1" style="font-size: 1.15rem;">
                            السَّلاَمُ عَلَيْكُمْ وَرَحْمَةُ اللهِ وَبَرَكَاتُهُ
                        </div>
                        <h2 class="h1 mb-1 text-white fw-bold hero-title" style="letter-spacing: -0.02em;">
                            {{ $user->title_front ? $user->title_front . ' ' : '' }}{{ $user->name }}{{ $user->title_behind ? ' ' . $user->title_behind : '' }}
                        </h2>
                        <p class="mb-0 text-white text-opacity-85 small" style="max-width: 680px;">
                            <span class="arabic-text-gold fw-semibold">بارك الله فيكم</span> &bull; Semoga Allah Subhanahu wa Ta'ala melimpahkan keberkahan, kemudahan, dan taufiq dalam membimbing mahasantri serta menyampaikan risalah keilmuan hari ini.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stats Cards Row (4 Modern Cards) -->
            <div class="row g-3 mb-4">
                <!-- 1. Mata Kuliah Diampu -->
                <div class="col-sm-6 col-lg-3">
                    <div class="dosen-card h-100 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="stats-icon-squircle icon-emerald">
                                    <i class="fas fa-book"></i>
                                </div>
                                <span class="badge bg-green-lt fw-semibold">{{ $mata_kuliah_diampu->count() }} Mata Kuliah</span>
                            </div>
                            <div class="stats-number text-success">{{ $mata_kuliah_diampu->count() }}</div>
                            <div class="stats-label mb-2">Mata Kuliah Diampu</div>
                            
                            @if($mata_kuliah_diampu->count() > 0)
                                <div class="list-group list-group-flush mt-2" style="max-height: 110px; overflow-y: auto;">
                                    @foreach($mata_kuliah_diampu as $mk)
                                    <div class="list-group-item list-group-item-mahad px-2 py-1 mb-1 border-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="small text-truncate me-1" title="{{ $mk->name }}">{{ $mk->name }}</span>
                                            @if($mk->dosen1_id == $user->id)
                                                <span class="badge bg-success-lt small" style="font-size: 9px;">Utama</span>
                                            @elseif($mk->dosen2_id == $user->id)
                                                <span class="badge bg-warning-lt small" style="font-size: 9px;">Dospem 1</span>
                                            @else
                                                <span class="badge bg-info-lt small" style="font-size: 9px;">Dospem 2</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted small py-2">Belum ada mata kuliah yang diampu semester ini.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. Total Mahasantri & KRS -->
                <div class="col-sm-6 col-lg-3">
                    <div class="dosen-card h-100 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="stats-icon-squircle icon-blue">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <span class="badge bg-blue-lt fw-semibold">Prodi Aktif</span>
                            </div>
                            <div class="stats-number text-primary">{{ $total_mahasantri }}</div>
                            <div class="stats-label mb-3">Total Mahasantri</div>

                            <div class="row g-2 text-center mb-2">
                                <div class="col-6">
                                    <div class="fw-bold text-success" style="font-size: 1.1rem;">{{ $total_mahasantri_sudah_krs }}</div>
                                    <small class="text-muted" style="font-size: 10px;">Sudah KRS</small>
                                </div>
                                <div class="col-6">
                                    <div class="fw-bold text-warning" style="font-size: 1.1rem;">{{ $total_mahasantri_belum_krs }}</div>
                                    <small class="text-muted" style="font-size: 10px;">Belum KRS</small>
                                </div>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 9999px;">
                                <div class="progress-bar bg-success" style="width: {{ $total_mahasantri > 0 ? ($total_mahasantri_sudah_krs / $total_mahasantri) * 100 : 0 }}%"></div>
                                <div class="progress-bar bg-warning" style="width: {{ $total_mahasantri > 0 ? ($total_mahasantri_belum_krs / $total_mahasantri) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Nilai Pending -->
                <div class="col-sm-6 col-lg-3">
                    <div class="dosen-card h-100 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="stats-icon-squircle icon-amber">
                                    <i class="fas fa-edit"></i>
                                </div>
                                @if($tugas_pending > 0)
                                    <span class="badge bg-warning-lt fw-semibold">Perlu Input</span>
                                @else
                                    <span class="badge bg-success-lt fw-semibold">Tuntas</span>
                                @endif
                            </div>
                            <div class="stats-number text-warning">{{ $tugas_pending }}</div>
                            <div class="stats-label mb-2">Nilai Mahasantri Pending</div>
                            <div class="progress mb-2" style="height: 6px; border-radius: 9999px;">
                                <div class="progress-bar bg-warning" style="width: {{ $progress_tugas }}%"></div>
                            </div>
                            <p class="text-muted small m-0" style="font-size: 11px; line-height: 1.35;">
                                Santri yang sudah terdaftar KRS namun belum memiliki nilai akhir.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. Jadwal Hari Ini -->
                <div class="col-sm-6 col-lg-3">
                    <div class="dosen-card h-100 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="stats-icon-squircle icon-cyan">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <span class="badge bg-cyan-lt fw-semibold">{{ now()->locale('id')->translatedFormat('l') }}</span>
                            </div>
                            <div class="stats-number text-info">{{ $jadwal_hari_ini->count() }}</div>
                            <div class="stats-label mb-2">Sesi Mengajar Hari Ini</div>
                            <div class="progress mb-2" style="height: 6px; border-radius: 9999px;">
                                <div class="progress-bar bg-info" style="width: {{ $progress_jadwal }}%"></div>
                            </div>
                            <p class="text-muted small m-0" style="font-size: 11px; line-height: 1.35;">
                                @if($jadwal_hari_ini->count() > 0)
                                    Terdapat {{ $jadwal_hari_ini->count() }} jadwal tatap muka/kelas aktif hari ini.
                                @else
                                    Tidak ada jadwal mengajar terjadwal untuk hari ini.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Section -->
            <div class="dosen-card mb-4 p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="card-title m-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Aksi & Menu Cepat Ustadz
                    </h3>
                    <span class="badge bg-teal-lt small">Pintasan Layanan</span>
                </div>
                <div class="row g-2">
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.profile-render') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-secondary-lt text-secondary">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <span class="text-truncate">Profil Ustadz</span>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.absensi-render') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-cyan-lt text-cyan">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <span class="text-truncate">Presensi Kuliah</span>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.mata-kuliah-render') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-green-lt text-success">
                                <i class="fas fa-book-reader"></i>
                            </div>
                            <span class="text-truncate">Mata Kuliah</span>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.nilai.input-render') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-warning-lt text-warning">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <span class="text-truncate">Input Nilai</span>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.nilai.rekap-render') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-purple-lt text-purple">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <span class="text-truncate">Rekap Nilai</span>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <a href="{{ route('dosen.risalah.perwalian') }}" class="quick-action-tile-dosen">
                            <div class="action-icon-box bg-teal-lt text-teal">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <span class="text-truncate">Perwalian / TA</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mahasiswa Bimbingan (Dosen Penasehat) -->
            @if(isset($user->mahasiswaBimbingan) && $user->mahasiswaBimbingan->count() > 0)
            <div class="dosen-card mb-4">
                <div class="dosen-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title fw-bold m-0 d-flex align-items-center">
                            <i class="fas fa-user-friends text-teal me-2"></i>
                            Mahasantri Bimbingan (Dosen Penasehat)
                        </h3>
                        <span class="badge bg-teal-lt ms-2 fw-semibold" id="mhs-bimbingan-counter">{{ $user->mahasiswaBimbingan->count() }} Santri</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="filter-mhs-bimbingan" class="form-control form-control-sm" placeholder="Cari nama, NIM, prodi..." style="min-width: 220px; border-radius: 8px;">
                        </div>
                        <a href="{{ route('dosen.risalah.perwalian') }}" class="btn btn-sm btn-outline-teal d-none d-sm-inline-flex align-items-center gap-1" title="Buka Halaman Perwalian">
                            <i class="fas fa-external-link-alt"></i>
                            Perwalian
                        </a>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="bimbingan-scroll-container">
                        <div class="row g-3" id="mhs-bimbingan-grid">
                            @foreach($user->mahasiswaBimbingan as $mahasiswa)
                            <div class="col-md-6 col-lg-4 bimbingan-item-col" data-search="{{ strtolower($mahasiswa->name . ' ' . $mahasiswa->nim . ' ' . ($mahasiswa->prodi->name ?? '') . ' ' . ($mahasiswa->kelas->name ?? '')) }}">
                                <div class="card bimbingan-santri-card h-100">
                                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center mb-3">
                                                <img src="{{ $mahasiswa->photo ?: asset('storage/images/profile/default.jpg') }}" 
                                                     alt="Photo {{ $mahasiswa->name }}" 
                                                     class="rounded-circle me-3" width="48" height="48" 
                                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($mahasiswa->name) }}&background=0f766e&color=fff';"
                                                     style="object-fit: cover; border: 2px solid var(--mahad-primary-light);">
                                                <div class="flex-fill text-truncate">
                                                    <div class="santri-name text-truncate" title="{{ $mahasiswa->name }}">{{ $mahasiswa->name }}</div>
                                                    <small class="santri-nim d-block">{{ $mahasiswa->nim }}</small>
                                                </div>
                                            </div>
                                            <div class="row text-center g-2 mb-2">
                                                <div class="col-6">
                                                    <div class="santri-label">Program Studi</div>
                                                    <div class="santri-value text-truncate" title="{{ $mahasiswa->prodi->name ?? '-' }}">{{ $mahasiswa->prodi->name ?? '-' }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="santri-label">Kelas</div>
                                                    <div class="santri-value text-truncate" title="{{ $mahasiswa->kelas->name ?? '-' }}">{{ $mahasiswa->kelas->name ?? '-' }}</div>
                                                </div>
                                            </div>
                                            <div class="row text-center g-2 mb-3">
                                                <div class="col-6">
                                                    <div class="santri-label">Semester</div>
                                                    <div class="santri-value">{{ $mahasiswa->semester ?? '-' }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="santri-label">Status</div>
                                                    <div>
                                                        <span class="badge bg-green-lt fw-semibold">{{ $mahasiswa->type ?: 'Mahasantri Aktif' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 pt-2 border-top">
                                            @if($mahasiswa->phone)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $mahasiswa->phone) }}" 
                                               class="btn btn-outline-success btn-sm flex-fill d-flex align-items-center justify-content-center gap-1" target="_blank" title="WhatsApp">
                                                <i class="fab fa-whatsapp"></i> Chat WA
                                            </a>
                                            @endif
                                            @if($mahasiswa->email)
                                            <a href="mailto:{{ $mahasiswa->email }}" 
                                               class="btn btn-outline-primary btn-sm flex-fill d-flex align-items-center justify-content-center gap-1" title="Kirim Email">
                                                <i class="fas fa-envelope"></i> Email
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div id="empty-mhs-search" class="text-center py-5 text-muted" style="display: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-search-off mb-2 opacity-50" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 3l18 18" />
                                <path d="M8.611 8.611a5.5 5.5 0 0 0 7.778 7.778m1.78 -2.21a5.5 5.5 0 0 0 -7.348 -7.348" />
                                <path d="M20.2 20.2l-3.3 -3.3" />
                            </svg>
                            <div class="fw-semibold">Tidak ada santri bimbingan yang cocok</div>
                            <small class="text-secondary">Coba ubah kata kunci pencarian nama atau NIM.</small>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const searchInput = document.getElementById('filter-mhs-bimbingan');
                    const items = document.querySelectorAll('.bimbingan-item-col');
                    const emptyState = document.getElementById('empty-mhs-search');
                    const counter = document.getElementById('mhs-bimbingan-counter');
                    const totalCount = items.length;

                    if (searchInput) {
                        searchInput.addEventListener('input', function(e) {
                            const val = e.target.value.toLowerCase().trim();
                            let matched = 0;
                            items.forEach(function(item) {
                                const searchData = item.getAttribute('data-search') || '';
                                if (!val || searchData.includes(val)) {
                                    item.style.display = '';
                                    matched++;
                                } else {
                                    item.style.display = 'none';
                                }
                            });

                            if (emptyState) {
                                emptyState.style.display = (matched === 0) ? 'block' : 'none';
                            }
                            if (counter) {
                                counter.textContent = val ? `${matched} Ditemukan` : `${totalCount} Santri`;
                            }
                        });
                    }
                });
            </script>
            @endif

            <!-- Recent Activities -->
            <div class="row row-deck g-3">
                <div class="col-12 col-lg-6 mb-3">
                    <div class="card dosen-card h-100 w-100">
                        <div class="dosen-card-header d-flex align-items-center justify-content-between">
                            <h3 class="card-title fw-bold m-0 d-flex align-items-center">
                                <i class="fas fa-calendar-day text-teal me-2"></i>
                                Jadwal Mengajar Hari Ini
                            </h3>
                            <span class="badge bg-teal-lt small">Hari Ini</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column flex-fill">
                            @if($jadwal_hari_ini->count() > 0)
                                <div class="list-group list-group-flush mb-3">
                                    @foreach($jadwal_hari_ini as $jadwal)
                                    <div class="list-group-item list-group-item-mahad mb-2 p-3 rounded-3">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="badge bg-teal text-white">{{ $jadwal->jam_mulai ?? '08:00' }}</span>
                                            </div>
                                            <div class="col text-truncate">
                                                <strong class="d-block text-truncate">{{ $jadwal->mataKuliah->name ?? 'Mata Kuliah' }}</strong>
                                                <div class="text-muted small">
                                                    {{ $jadwal->ruang->nama ?? 'Ruang' }} - 
                                                    @if(isset($jadwal->kelas) && $jadwal->kelas->count() > 0)
                                                        {{ $jadwal->kelas->first()->nama }}
                                                    @else
                                                        Kelas
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3" style="background: rgba(15, 118, 110, 0.1); border: 1px dashed rgba(15, 118, 110, 0.35);">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="stats-icon-squircle icon-teal d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="fas fa-calendar-check text-teal"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-teal" style="font-size: 0.95rem;">Tidak Ada Jadwal Mengajar Hari Ini</div>
                                            <small class="text-muted">Nikmati waktu istirahat atau persiapan materi perkuliahan Anda.</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-teal-lt small d-none d-md-inline-block">Bebas Sesi</span>
                                </div>
                            @endif

                            <!-- Mata Kuliah Diampu Section (Fills the space gracefully) -->
                            @if(isset($mata_kuliah_diampu) && $mata_kuliah_diampu->count() > 0)
                                <div class="d-flex align-items-center justify-content-between mb-2.5 pt-2 border-top border-secondary border-opacity-10">
                                    <span class="text-uppercase small fw-bold text-muted d-flex align-items-center gap-1" style="letter-spacing: 0.5px; font-size: 11px;">
                                        <i class="fas fa-book-reader text-teal"></i> Mata Kuliah Diampu ({{ $mata_kuliah_diampu->count() }})
                                    </span>
                                    <a href="{{ route('dosen.mata-kuliah-render') }}" class="small text-teal text-decoration-none fw-semibold">
                                        Lihat Semua <i class="fas fa-chevron-right ms-1" style="font-size: 10px;"></i>
                                    </a>
                                </div>

                                <div class="list-group list-group-flush" style="max-height: 420px; overflow-y: auto;">
                                    @foreach($mata_kuliah_diampu as $mk)
                                    <div class="list-group-item list-group-item-mahad mb-2 p-3 rounded-3">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-teal text-white fw-bold px-2 py-1">{{ $mk->code ?? 'MK' }}</span>
                                                <div>
                                                    <strong class="d-block text-truncate" style="max-width: 100%;">{{ $mk->name }}</strong>
                                                    <div class="text-muted small">
                                                        Semester {{ $mk->semester ?? '-' }} &bull; {{ $mk->bsks ?? 0 }} SKS
                                                        @if(isset($mk->programStudi) && $mk->programStudi)
                                                            &bull; {{ $mk->programStudi->name }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <a href="{{ route('dosen.nilai.input-render') }}?mata_kuliah_id={{ $mk->id }}" 
                                                    class="btn btn-sm btn-outline-teal d-inline-flex align-items-center gap-1" title="Input Nilai">
                                                    <i class="fas fa-edit"></i>
                                                    <span>Nilai</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <div class="card dosen-card h-100 w-100">
                        <div class="dosen-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div>
                                <h3 class="card-title fw-bold m-0 d-flex align-items-center">
                                    <i class="fas fa-tasks text-warning me-2"></i>
                                    Nilai Pending Review
                                </h3>
                                <div class="text-muted small mt-1">
                                    Mahasiswa KRS yang belum diinput nilai akhir
                                </div>
                            </div>
                            <div>
                                <select class="form-select form-select-sm" id="filterMataKuliah" aria-label="Filter Mata Kuliah" style="min-width: 170px; border-radius: 8px;">
                                    <option value="">Semua Mata Kuliah</option>
                                    @foreach($mata_kuliah_diampu as $mk)
                                        <option value="{{ $mk->id }}">{{ $mk->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column flex-fill">
                            @if($tugas_terbaru->count() > 0)
                                <div class="list-group list-group-flush" style="max-height: 480px; overflow-y: auto;">
                                    @foreach($tugas_terbaru as $tugas)
                                    <div class="list-group-item list-group-item-mahad mb-2 p-3 rounded-3">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-warning-lt text-warning fw-semibold px-2 py-1">Pending</span>
                                                <strong class="text-teal fs-6">{{ $tugas->mataKuliah->name ?? 'Mata Kuliah' }}</strong>
                                                @if(isset($tugas->mataKuliah->code) && $tugas->mataKuliah->code)
                                                    <span class="badge bg-secondary-lt small">{{ $tugas->mataKuliah->code }}</span>
                                                @endif
                                            </div>
                                            <a href="{{ route('dosen.nilai.input-render') }}?mata_kuliah_id={{ $tugas->mataKuliah->id ?? '' }}&mahasiswa_id={{ $tugas->mahasantri->id ?? '' }}" 
                                               class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 shadow-sm">
                                                <i class="fas fa-edit"></i>
                                                <span>Input Nilai</span>
                                            </a>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center justify-content-between text-muted small gap-2 pt-2 border-top border-secondary border-opacity-10">
                                            <div>
                                                <i class="fas fa-user-graduate me-1 text-teal"></i>
                                                <strong class="text-reset">{{ $tugas->mahasantri->name ?? 'Mahasantri' }}</strong>
                                                @if(isset($tugas->mahasantri->nim) && $tugas->mahasantri->nim)
                                                    <span class="text-muted ms-1">&bull; NIM: {{ $tugas->mahasantri->nim }}</span>
                                                @endif
                                            </div>
                                            @if(isset($tugas->kelas_info) && $tugas->kelas_info)
                                            <div>
                                                <i class="fas fa-chalkboard me-1 text-info"></i>
                                                {{ $tugas->kelas_info }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                    @if($tugas_pending > $tugas_terbaru->count())
                                    <div class="text-center py-2 text-muted small">
                                        <i class="fas fa-info-circle me-1 text-secondary"></i>
                                        Menampilkan {{ $tugas_terbaru->count() }} dari {{ $tugas_pending }} mahasiswa yang belum diinput nilai.
                                    </div>
                                    @endif
                                </div>
                            @elseif($tugas_pending > 0)
                                <div class="text-center py-4">
                                    <div class="text-warning mb-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mb-2 opacity-75">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14,2 14,8 20,8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10,9 9,9 8,9"></polyline>
                                        </svg>
                                        <div class="fw-bold">{{ $tugas_pending }} mahasiswa belum diinput nilai</div>
                                        <small class="text-muted">Mahasiswa sudah mengambil mata kuliah (KRS) tapi belum ada nilai akhir yang diinput.</small>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('dosen.nilai.input-render') }}" class="btn btn-warning btn-sm shadow-sm">
                                            <i class="fas fa-edit me-1"></i>
                                            Input Nilai Sekarang
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="mb-3">
                                            <polyline points="20,6 9,17 4,12"></polyline>
                                        </svg>
                                        <div>Semua nilai KHS sudah diinput</div>
                                        <small class="arabic-text">بارك الله فيكم</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter Mata Kuliah
    const filterSelect = document.getElementById('filterMataKuliah');
    const tugasItems = filterSelect ? filterSelect.closest('.card').querySelectorAll('.list-group-item-mahad') : [];
    
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            const selectedMataKuliahName = this.options[this.selectedIndex].text;
            let visibleCount = 0;
            
            console.log('Filter selected:', selectedMataKuliahName); // Debug
            
            tugasItems.forEach(function(item) {
                const mataKuliahElement = item.querySelector('.text-primary');
                if (mataKuliahElement) {
                    const mataKuliahName = mataKuliahElement.textContent.trim();
                    console.log('Checking:', mataKuliahName, 'against:', selectedMataKuliahName); // Debug
                    
                    // Show all if "Semua Mata Kuliah" selected, or if names match
                    if (selectedMataKuliahName === 'Semua Mata Kuliah' || mataKuliahName === selectedMataKuliahName) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
            
            console.log('Visible count:', visibleCount); // Debug
            
            // Update counter jika ada
            const debugInfo = document.querySelector('.alert-info small');
            if (debugInfo) {
                if (selectedMataKuliahName === 'Semua Mata Kuliah') {
                    debugInfo.innerHTML = debugInfo.innerHTML.replace(
                        /- Tugas Terbaru Count: \d+ \(filtered\)/,
                        `- Tugas Terbaru Count: ${visibleCount}`
                    );
                } else {
                    debugInfo.innerHTML = debugInfo.innerHTML.replace(
                        /- Tugas Terbaru Count: \d+/,
                        `- Tugas Terbaru Count: ${visibleCount} (filtered)`
                    );
                }
            }
        });
    }
    
    
    // Progress Indicator untuk setiap mata kuliah
    function updateProgressIndicators() {
        const mataKuliahCards = document.querySelectorAll('.list-group-item-mahad');
        const mataKuliahProgress = {};
        
        // Hitung progress per mata kuliah
        mataKuliahCards.forEach(function(card) {
            const mataKuliahElement = card.querySelector('.text-primary');
            if (mataKuliahElement) {
                const mataKuliahName = mataKuliahElement.textContent.trim();
                if (!mataKuliahProgress[mataKuliahName]) {
                    mataKuliahProgress[mataKuliahName] = {
                        pending: 0,
                        total: 0
                    };
                }
                mataKuliahProgress[mataKuliahName].pending++;
                mataKuliahProgress[mataKuliahName].total++;
            }
        });
        
        // Update progress di mata kuliah diampu
        const mataKuliahItems = document.querySelector('.icon-mata-kuliah')?.closest('.card')?.querySelectorAll('.list-group-item-mahad') || [];
        mataKuliahItems.forEach(function(item) {
            const mataKuliahName = item.querySelector('span').textContent.trim();
            if (mataKuliahProgress[mataKuliahName]) {
                const progress = mataKuliahProgress[mataKuliahName];
                const percentage = Math.round((progress.pending / progress.total) * 100);
                
                // Tambahkan progress bar mini
                if (!item.querySelector('.progress-mini')) {
                    const progressBar = document.createElement('div');
                    progressBar.className = 'progress progress-mini mt-1';
                    progressBar.style.height = '4px';
                    progressBar.innerHTML = `
                        <div class="progress-bar bg-warning" style="width: ${percentage}%" title="${progress.pending} pending dari ${progress.total} mahasiswa"></div>
                    `;
                    item.appendChild(progressBar);
                }
            }
        });
    }
    
    // Jalankan fungsi-fungsi
    updateProgressIndicators();
});
</script>
@endsection
