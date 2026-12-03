 @extends('central.backpage.core-backpage-mahasiswa')

@section('custom-css')
    <style>
        /* Modern Academic Hero Card (Matching Risalah Ilmiah Style) */
        .welcome-hero-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 1.75rem 2rem;
            box-shadow: 0 12px 28px -5px rgba(15, 118, 110, 0.35);
            margin-bottom: 1.75rem;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .welcome-hero-card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -30px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .welcome-hero-card::after {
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
            background: rgba(0, 0, 0, 0.28) !important;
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

        /* Modern Glass & Surface Cards */
        .stats-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: 16px;
            padding: 1.25rem 1.25rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            transition: all 0.25s ease;
            color: var(--tblr-body-color);
            position: relative;
            overflow: hidden;
        }
        .stats-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: rgba(15, 118, 110, 0.3);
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
        .icon-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .icon-emerald { background: linear-gradient(135deg, #10b981, #047857); }
        .icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .icon-cyan { background: linear-gradient(135deg, #06b6d4, #0891b2); }
        .icon-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
        .icon-rose { background: linear-gradient(135deg, #f43f5e, #be123c); }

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

        .payment-stats-card {
            display: flex;
            align-items: center;
            padding: 1.15rem 1.25rem;
        }

        .info-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: 16px;
            padding: 1.4rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            margin-bottom: 1.5rem;
            color: var(--tblr-body-color);
        }

        /* Modern Quick Action Tiles */
        .quick-action-tile {
            background: var(--tblr-card-bg, #ffffff);
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            border-radius: 14px;
            padding: 0.95rem 0.75rem;
            text-decoration: none;
            color: var(--tblr-body-color, #334155);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: 100%;
            position: relative;
        }
        .quick-action-tile:hover {
            transform: translateY(-3px);
            border-color: #0f766e;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.15);
            color: #0f766e;
        }
        .quick-action-badge-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.45rem;
            transition: transform 0.25s ease;
        }
        .quick-action-tile:hover .quick-action-badge-icon {
            transform: scale(1.1);
        }
        .quick-action-text {
            font-size: 0.825rem;
            font-weight: 600;
        }

        /* Beasiswa Pill Badge */
        .beasiswa-pill {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.35rem;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50rem;
            padding: 0.45rem 1.1rem;
            color: #ffffff;
            font-size: 0.85rem;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .beasiswa-pill-highlight {
            color: #fde047;
            font-weight: 700;
        }

        /* Dark Mode High-Contrast Overrides */
        [data-bs-theme="dark"] .stats-card,
        [data-bs-theme="dark"] .info-card,
        [data-bs-theme="dark"] .quick-action-tile {
            background: #182234 !important;
            border-color: #283548 !important;
            color: #f8fafc !important;
        }
        [data-bs-theme="dark"] .stats-card:hover,
        [data-bs-theme="dark"] .quick-action-tile:hover {
            border-color: #0d9488 !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45) !important;
        }
        [data-bs-theme="dark"] .stats-label {
            color: #94a3b8 !important;
        }
        [data-bs-theme="dark"] .quick-action-tile {
            color: #e2e8f0 !important;
        }
        [data-bs-theme="dark"] .quick-action-tile:hover {
            color: #2dd4bf !important;
        }
        [data-bs-theme="dark"] .table td {
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }

        @media (max-width: 767.98px) {
            .welcome-hero-card {
                padding: 1.25rem 1rem;
                border-radius: 14px;
                margin-bottom: 1rem;
            }
            .profile-avatar-hero {
                width: 68px;
                height: 68px;
            }
            .stats-card {
                padding: 0.85rem 0.85rem;
                border-radius: 12px;
            }
            .stats-icon-squircle {
                width: 38px;
                height: 38px;
                font-size: 1rem;
                border-radius: 10px;
            }
            .stats-number {
                font-size: 1.25rem;
            }
            .quick-action-tile {
                padding: 0.75rem 0.5rem;
            }
            .quick-action-badge-icon {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }
            .quick-action-text {
                font-size: 0.75rem;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Alert if Account is Frozen (Dibekukan) or in Dispensation -->
    @if($mahasiswa->isTerminal())
        <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm" role="alert" style="border-radius: 12px;">
            <i class="fas fa-lock fa-2x me-3 text-danger"></i>
            <div>
                <h4 class="alert-heading mb-1 fw-bold text-danger"><i class="fas fa-lock me-1"></i> Akun Mahasantri Dibekukan</h4>
                <p class="mb-0">Akses ke pengisian KRS, KHS, dan layanan akademik tertentu sedang dikunci sementara karena administrasi/tunggakan pembayaran SPP. Silakan hubungi bagian keuangan untuk konfirmasi pelunasan atau pengajuan dispensasi.</p>
                @if($mahasiswa->termination_reason)
                    <small class="d-block mt-1"><strong>Alasan:</strong> {{ $mahasiswa->termination_reason }}</small>
                @endif
            </div>
        </div>
    @elseif($mahasiswa->hasActiveDispensation())
        <div class="alert alert-warning d-flex align-items-center mb-4 shadow-sm" role="alert" style="border-radius: 12px;">
            <i class="fas fa-handshake fa-2x me-3 text-warning"></i>
            <div>
                <h4 class="alert-heading mb-1 fw-bold text-warning"><i class="fas fa-handshake me-1"></i> Masa Dispensasi Aktif</h4>
                <p class="mb-0">Anda diberikan akses sementara hingga batas tanggal perjanjian pelunasan: <strong>{{ $mahasiswa->dispensation_until ? $mahasiswa->dispensation_until->format('d/m/Y') : '-' }}</strong> (sisa {{ $mahasiswa->getDispensationDaysRemaining() }} hari). Mohon segera menyelesaikan kewajiban pembayaran agar akun tidak dibekukan.</p>
            </div>
        </div>
    @endif

    <!-- Welcome Section (Elevated Academic Hero) -->
    <div class="welcome-hero-card">
        <div class="row align-items-center g-3">
            <div class="col-md-auto text-center text-md-start">
                <div class="position-relative d-inline-block">
                    @php
                        $userAvatar = ($mahasiswa && $mahasiswa->photo) ? (Str::startsWith($mahasiswa->photo, 'http') ? $mahasiswa->photo : asset('storage/' . $mahasiswa->photo)) : asset('storage/images/profile/default.jpg');
                    @endphp
                    <img src="{{ $userAvatar }}" 
                         alt="{{ $mahasiswa->name }}" 
                         class="profile-avatar-hero"
                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($mahasiswa->name) }}&background=0f766e&color=fff';">
                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle" style="width: 16px; height: 16px;" title="Akun Mahasantri Aktif"></span>
                </div>
            </div>
            <div class="col-md text-center text-md-start">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                    <span class="hero-subpill">
                        <i class="fas fa-graduation-cap text-warning"></i> Portal Mahasantri Ma'had Aly
                    </span>
                    <span class="hero-chip-badge">
                        <i class="fas fa-calendar-alt text-info"></i> Semester {{ $mahasiswa->semester ?? '1' }}
                    </span>
                    <span class="hero-chip-badge">
                        <i class="fas fa-id-card text-success"></i> NIM: {{ $mahasiswa->numb_nim ?? $mahasiswa->nim ?? '-' }}
                    </span>
                    @if($mahasiswa->prodi)
                    <span class="hero-chip-badge d-none d-sm-inline-flex">
                        <i class="fas fa-book-reader text-warning"></i> {{ $mahasiswa->prodi->name }}
                    </span>
                    @endif
                </div>
                <h1 class="mb-1 text-white fw-bold hero-title" style="letter-spacing: -0.02em;">
                    Ahlan wa Sahlan, {{ $mahasiswa->name }}!
                </h1>
                <p class="mb-2 text-white text-opacity-85 small" style="max-width: 650px;">
                    Semangat menuntut ilmu di Ma'had Aly Ma'al Amin. Pantau jadwal perkuliahan, nilai akademik, tagihan administrasi, dan risalah ilmiah Anda.
                </p>
                @if($mahasiswa->hasActiveBeasiswa())
                    @php
                        $activeB = $mahasiswa->getActiveBeasiswa();
                    @endphp
                    <div class="mt-2 pt-1">
                        <span class="beasiswa-pill">
                            <i class="fas fa-award text-warning me-1"></i>
                            Penerima {{ $activeB->label_publik ?: 'Beasiswa' }}
                            &bull; 
                            <strong class="beasiswa-pill-highlight">
                                @if((float)$activeB->nilai_potongan >= 100)
                                    Bebas Biaya Kuliah 100%
                                @else
                                    Potongan Biaya {{ (int)$activeB->nilai_potongan }}%
                                @endif
                            </strong>
                            <span class="opacity-75 ms-1">(Semester {{ $activeB->berlaku_mulai_semester }} s.d. {{ $activeB->berlaku_sampai_semester }})</span>
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 1 (Academic Status) -->
    <div class="row g-2 g-md-3 mb-2 mb-md-4">
        <div class="col-md-3 col-6">
            <div class="stats-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stats-icon-squircle icon-blue">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="badge bg-blue-lt">Semester</span>
                </div>
                <div class="stats-number text-primary">{{ $mahasiswa->semester ?? 0 }}</div>
                <div class="stats-label">Semester Aktif</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stats-icon-squircle icon-emerald">
                        <i class="fas fa-book"></i>
                    </div>
                    <span class="badge bg-green-lt">Perkuliahan</span>
                </div>
                <div class="stats-number text-success">{{ $stats['mata_kuliah'] ?? 0 }}</div>
                <div class="stats-label">Mata Kuliah Diambil</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stats-icon-squircle icon-amber">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <span class="badge bg-warning-lt">Evaluasi</span>
                </div>
                <div class="stats-number text-warning">{{ $stats['tugas_pending'] ?? 0 }}</div>
                <div class="stats-label">Tugas Pending</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stats-icon-squircle icon-cyan">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <span class="badge bg-cyan-lt">Presensi</span>
                </div>
                <div class="stats-number text-info">{{ $stats['kehadiran'] ?? 0 }}%</div>
                <div class="stats-label">Kehadiran Kuliah</div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 2 (Payment / Financial Overview) -->
    <div class="row g-2 g-md-3 mb-3 mb-md-4">
        <div class="col-md-4 col-12">
            <div class="stats-card payment-stats-card h-100">
                <div class="stats-icon-squircle icon-purple me-3">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="stats-content-wrapper overflow-hidden flex-fill">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stats-label text-truncate">Total Tagihan</div>
                        <span class="badge bg-purple-lt small">{{ $stats['total_tagihan'] ?? 0 }} Tagihan</span>
                    </div>
                    <div class="stats-number text-purple text-truncate">{{ $stats['total_tagihan'] ?? 0 }} Item</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stats-card payment-stats-card h-100">
                <div class="stats-icon-squircle icon-rose me-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stats-content-wrapper overflow-hidden flex-fill">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stats-label text-truncate">Tagihan Pending</div>
                        @if(($stats['tagihan_pending'] ?? 0) > 0)
                            <span class="badge bg-danger-lt small">Perlu Bayar</span>
                        @else
                            <span class="badge bg-success-lt small">Lunas</span>
                        @endif
                    </div>
                    <div class="stats-number text-danger text-truncate">Rp {{ number_format($stats['tagihan_pending'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stats-card payment-stats-card h-100">
                <div class="stats-icon-squircle icon-emerald me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-content-wrapper overflow-hidden flex-fill">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="stats-label text-truncate">Total Terbayar</div>
                        <span class="badge bg-success-lt small">Terverifikasi</span>
                    </div>
                    <div class="stats-number text-success text-truncate">Rp {{ number_format($stats['total_paid'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions - Mobile First (Elevated Tiles) -->
    <div class="row mb-3 mb-md-4 d-md-none">
        <div class="col-12">
            <div class="info-card p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h4 card-title m-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Aksi Cepat
                    </h2>
                    <span class="badge bg-teal-lt small">Pintasan Layanan</span>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.krs.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-blue-lt text-primary">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="quick-action-text">KRS</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.khs.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-purple-lt text-purple">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="quick-action-text">KHS</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.tugas-akhir.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-teal-lt text-teal">
                                <i class="fas fa-feather-alt"></i>
                            </div>
                            <div class="quick-action-text">Risalah</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.transkrip.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-warning-lt text-warning">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="quick-action-text">Transkrip</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.payment.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-green-lt text-success">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <div class="quick-action-text">Keuangan</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ route('mahasiswa.profile-render') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-secondary-lt text-secondary">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="quick-action-text">Profil</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-md-8">
            <div class="info-card">
                <h2 class="h3 card-title mb-3">
                    <i class="fas fa-user-graduate me-2 text-primary"></i>
                    Informasi Akademik
                </h2>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">NIM</td>
                                <td><strong>{{ $mahasiswa->numb_nim ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Program Studi</td>
                                <td><strong>{{ $mahasiswa->prodi->name ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kelas</td>
                                <td><strong>{{ $mahasiswa->kelas->name ?? '-' }}</strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">Tahun Akademik</td>
                                <td><strong>{{ $mahasiswa->kelas->taka->name ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Semester</td>
                                <td><strong>{{ $mahasiswa->semester ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td class="status-container">
                                    <span class="badge-status badge-active">
                                        {{ $mahasiswa->type }}
                                    </span>
                                    @if($mahasiswa->hasActiveDispensation())
                                        <span class="badge bg-warning text-dark ms-1">
                                            <i class="fas fa-handshake me-1"></i>Dispensasi
                                        </span>
                                    @elseif($mahasiswa->isTerminal())
                                        <span class="badge bg-danger text-white ms-1">
                                            <i class="fas fa-lock me-1"></i>Dibekukan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Dosen Penasehat Information -->
            <div class="info-card">
                <h2 class="h3 card-title mb-3">
                    <i class="fas fa-chalkboard-teacher me-2 text-success"></i>
                    Dosen Penasehat
                </h2>
                @if($mahasiswa->dosenPenasehat)
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <img src="{{ $mahasiswa->dosenPenasehat->photo ?: asset('storage/images/profile/default.jpg') }}" 
                                 alt="Dosen Penasehat" 
                                 class="rounded-circle shadow-sm" width="80" height="80" 
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($mahasiswa->dosenPenasehat->name) }}&background=0f766e&color=fff';"
                                 style="object-fit: cover; border: 3px solid #10b981;">
                        </div>
                        <div class="col-md-9">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" width="30%">Nama</td>
                                    <td><strong>{{ $mahasiswa->dosenPenasehat->name }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">NIDN/NIP</td>
                                    <td><strong>{{ $mahasiswa->dosenPenasehat->nidn ?? $mahasiswa->dosenPenasehat->nip ?? '-' }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email</td>
                                    <td><strong>{{ $mahasiswa->dosenPenasehat->email ?? '-' }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">No. Telepon</td>
                                    <td><strong>{{ $mahasiswa->dosenPenasehat->phone ?? '-' }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <div>
                                <strong>Informasi:</strong> Anda dapat menghubungi dosen penasehat untuk konsultasi akademik, 
                                bimbingan studi, atau diskusi terkait perkuliahan dan pengembangan karir.
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-times fa-3x text-muted mb-3"></i>
                        <h3 class="h5 text-muted">Belum Ada Dosen Penasehat</h3>
                        <p class="text-muted mb-0">
                            Anda belum memiliki dosen penasehat yang ditugaskan. 
                            Silakan hubungi bagian akademik untuk informasi lebih lanjut.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Recent Activities -->
            <div class="info-card">
                <h2 class="h3 card-title mb-3">
                    <i class="fas fa-clock me-2 text-info"></i>
                    Aktivitas Terbaru
                </h2>
                <div class="list-group list-group-flush">
                    @forelse($recentActivities ?? [] as $act)
                        <div class="list-group-item d-flex align-items-center px-0">
                            <div class="me-3">
                                <span class="avatar avatar-sm {{ $act['color'] ?? 'bg-primary text-white' }} rounded d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 0.9rem;">
                                    <i class="{{ $act['icon'] ?? 'fas fa-info-circle' }}"></i>
                                </span>
                            </div>
                            <div class="flex-fill">
                                <div class="font-weight-medium text-truncate" style="max-width: 320px;">{{ $act['title'] }}</div>
                                <div class="text-muted small">{{ $act['time'] }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-info-circle me-1"></i> Belum ada aktivitas terbaru yang tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Actions - Desktop -->
        <div class="col-md-4">
            <div class="info-card d-none d-md-block p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h4 card-title m-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Aksi Cepat
                    </h2>
                    <span class="badge bg-teal-lt small">Pintasan</span>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.krs.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-blue-lt text-primary">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="quick-action-text">KRS Online</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.khs.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-purple-lt text-purple">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="quick-action-text">KHS & Nilai</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.tugas-akhir.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-teal-lt text-teal">
                                <i class="fas fa-feather-alt"></i>
                            </div>
                            <div class="quick-action-text">Risalah Ilmiah</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.transkrip.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-warning-lt text-warning">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="quick-action-text">Transkrip</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.payment.index') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-green-lt text-success">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <div class="quick-action-text">Keuangan & SPP</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('mahasiswa.profile-render') }}" class="quick-action-tile">
                            <div class="quick-action-badge-icon bg-secondary-lt text-secondary">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="quick-action-text">Profil Mahasantri</div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Tagihan -->
            <div class="info-card">
                <h2 class="h3 card-title mb-3">
                    <i class="fas fa-file-invoice-dollar me-2 text-warning"></i>
                    Tagihan Terbaru
                    <a href="{{ route('mahasiswa.payment.index') }}" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="fas fa-eye me-1"></i>Lihat Semua
                    </a>
                </h2>
                <div class="list-group list-group-flush">
                    @if(isset($recentTagihan) && count($recentTagihan) > 0)
                        @foreach($recentTagihan as $tagihan)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="font-weight-medium">{{ $tagihan->desc ?? 'Tagihan Kuliah' }}</div>
                                    <div class="text-muted small">
                                        <i class="fas fa-money-bill-wave me-1"></i>
                                        Rp {{ number_format($tagihan->amount ?? 0, 0, ',', '.') }}
                                    </div>
                                    <div class="text-muted small">
                                        <i class="fas fa-hashtag me-1"></i>
                                        {{ $tagihan->code }}
                                    </div>
                                    @if($tagihan->due_date)
                                        <div class="text-muted small">
                                            <i class="fas fa-calendar me-1"></i>
                                            Jatuh tempo: {{ \Carbon\Carbon::parse($tagihan->due_date)->format('d M Y') }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('mahasiswa.payment.create', $tagihan->id) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-credit-card me-1"></i>Bayar
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="list-group-item">
                            <div class="text-muted text-center">
                                <i class="fas fa-check-circle me-1"></i>
                                Tidak ada tagihan pending
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Announcements -->
            <div class="info-card">
                <h2 class="h3 card-title mb-3">
                    <i class="fas fa-bullhorn me-2 text-danger"></i>
                    Pengumuman
                </h2>
                <div class="list-group list-group-flush">
                    @if(isset($announcements) && count($announcements) > 0)
                        @foreach($announcements as $announcement)
                            <a href="{{ route('root.viewPengumuman', $announcement->slug) }}" class="list-group-item list-group-item-action text-reset text-decoration-none">
                                <div class="font-weight-medium text-primary">{{ $announcement->name }}</div>
                                <div class="text-muted small">{{ Str::limit(strip_tags($announcement->content), 100) }}</div>
                                <div class="text-muted small mt-1">
                                    <i class="fas fa-clock me-1"></i>{{ $announcement->created_at->diffForHumans() }}
                                    @if($announcement->kategori)
                                        <span class="badge bg-primary ms-2">{{ $announcement->kategori->name }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="list-group-item">
                            <div class="text-muted text-center">
                                <i class="fas fa-info-circle me-1"></i>
                                Belum ada pengumuman terbaru
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add some interactive effects
            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Auto refresh every 5 minutes
            setTimeout(() => {
                location.reload();
            }, 300000);
        });
    </script>
@endsection
