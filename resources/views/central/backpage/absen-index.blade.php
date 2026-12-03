@extends(Auth::guard('dosen')->check() ? 'central.backpage.core-backpage-dosen' : 'core-themes.core-backpage')

@section('custom-css')
    <style>
        /* Ustadz Hero Welcome Card */
        .ustadz-hero-card {
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 45%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 28px -5px rgba(15, 118, 110, 0.4);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .ustadz-hero-card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -30px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .hero-subpill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 500;
            background: rgba(0, 0, 0, 0.3) !important;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            color: #ffffff !important;
        }
        .hero-clock-badge {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.65rem 1.25rem;
            border-radius: 14px;
            background: rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-width: 170px;
            max-width: 100%;
        }
        @media (max-width: 575.98px) {
            .hero-clock-badge {
                width: 100%;
                max-width: 280px;
            }
        }
        .time-display-hero {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 1.1;
            color: #fde047;
            font-variant-numeric: tabular-nums;
        }
        .date-display-hero {
            font-size: 0.775rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* Modern Surface Cards */
        .dosen-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            transition: all 0.25s ease;
            color: var(--tblr-body-color);
            overflow: hidden;
        }
        .dosen-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.09);
        }
        .dosen-card-header {
            background: transparent;
            border-bottom: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.08));
            padding: 1rem 1.25rem;
        }

        .photo-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
        }

        /* Dark Mode High-Contrast Overrides */
        [data-bs-theme="dark"] .dosen-card {
            background: #182234 !important;
            border-color: #283548 !important;
            color: #f8fafc !important;
        }
        [data-bs-theme="dark"] .dosen-card-header {
            border-bottom-color: #283548 !important;
        }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background: #111a28 !important;
            border-color: #283548 !important;
            color: #f8fafc !important;
        }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            border-color: #0f766e !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.25) !important;
        }
    </style>
@endsection

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                </div>
                <div>{{ session('success') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 8l0 4" /><path d="M12 16l.01 0" /></svg>
                </div>
                <div>{{ session('error') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <!-- Welcome Hero Card (Islamic Academic Theme) -->
    <div class="row mb-3 mb-md-4">
        <div class="col-12">
            <div class="welcome-hero-card ustadz-hero-card p-3 p-md-4">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-sm-auto text-center text-sm-start">
                        <div class="position-relative d-inline-block">
                            <img src="{{ $user->photo ? (Str::startsWith($user->photo, 'http') ? $user->photo : asset('storage/images/profile/' . $user->photo)) : asset('storage/images/profile/default.jpg') }}" 
                                 alt="{{ $user->name }}" 
                                 class="profile-avatar-hero"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0f766e&color=fff';"
                                 style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,0.85); box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle" style="width: 14px; height: 14px;" title="Online"></span>
                        </div>
                    </div>
                    <div class="col-12 col-sm text-center text-sm-start">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-2">
                            <span class="hero-subpill">
                                <i class="fas fa-calendar-check text-warning"></i> Presensi Kehadiran Ustadz
                            </span>
                        </div>
                        <h2 class="mb-1 text-white fw-bold hero-title fs-3" style="letter-spacing: -0.02em;">
                            Ahlan wa Sahlan, {{ $user->name }}!
                        </h2>
                        <p class="mb-0 text-white text-opacity-85 small">
                            Silakan lakukan absensi kehadiran & kepulangan sesuai dengan jadwal tugas pengajaran Anda hari ini.
                        </p>
                    </div>
                    <div class="col-12 col-md-auto text-center text-md-end mt-2 mt-md-0">
                        <div class="hero-clock-badge mx-auto">
                            <div class="time-display-hero" id="current-time">00:00:00</div>
                            <div class="date-display-hero text-white text-opacity-90 mt-1" id="current-date">{{ date('l, d F Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forms Row -->
    <div class="row g-3 mb-4">
        <!-- 1. Absen Masuk -->
        <div class="col-md-6">
            <div class="dosen-card h-100">
                <div class="dosen-card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold m-0 d-flex align-items-center">
                        <i class="fas fa-sign-in-alt text-teal me-2"></i>
                        Absen Masuk
                    </h5>
                    <span class="badge bg-teal-lt small">Presensi Awal</span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route($spref . 'absensi-handle') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Absensi</label>
                            <select name="type" class="form-select type-select" required>
                                <option value="0">Absen Regular</option>
                                <option value="1">Absen Lembur</option>
                                <option value="2">Absen Sakit</option>
                                <option value="3">Keperluan Berobat</option>
                                <option value="4">Masuk Telat</option>
                                <option value="5">Pulang Awal</option>
                                <option value="6">Keperluan Pribadi</option>
                                <option value="7">Cuti Tahunan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Waktu Masuk</label>
                            <input type="time" name="time_in" class="form-control" value="{{ date('H:i') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Selfie</label>
                            <input type="file" name="photo_in" class="form-control" accept="image/*" required>
                            <small class="text-muted d-block mt-1">Pastikan wajah Anda terlihat jelas dalam foto.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="desc" class="form-control" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-semibold text-white d-flex align-items-center justify-content-center gap-2 shadow-sm" style="background: linear-gradient(135deg, #0f766e, #0d9488); border: none;">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Simpan Absen Masuk</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. Absen Pulang -->
        <div class="col-md-6">
            <div class="dosen-card h-100">
                <div class="dosen-card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold m-0 d-flex align-items-center">
                        <i class="fas fa-sign-out-alt text-warning me-2"></i>
                        Absen Pulang
                    </h5>
                    <span class="badge bg-warning-lt small">Presensi Akhir</span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route($spref . 'absensi-update', ['code' => 'CODE']) }}" method="POST" enctype="multipart/form-data" id="checkout-form">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Waktu Pulang</label>
                            <input type="time" name="time_out" class="form-control" value="{{ date('H:i') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Selfie</label>
                            <input type="file" name="photo_out" class="form-control" accept="image/*" required>
                            <small class="text-muted d-block mt-1">Pastikan wajah Anda terlihat jelas dalam foto.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="desc" class="form-control" rows="3" placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold text-dark d-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Simpan Absen Pulang</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Absensi Card -->
    <div class="row">
        <div class="col-12">
            <div class="dosen-card">
                <div class="dosen-card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold m-0 d-flex align-items-center">
                        <i class="fas fa-history text-teal me-2"></i>
                        Riwayat Absensi Hari Ini
                    </h5>
                    <span class="badge bg-teal-lt small">{{ count($absensi) }} Catatan</span>
                </div>
                <div class="card-body p-0">
                    <!-- Desktop Table View -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-vcenter table-hover card-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Masuk</th>
                                    <th>Pulang</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($absensi as $item)
                                    <tr>
                                        <td><code>{{ $item->code }}</code></td>
                                        <td>
                                            @switch($item->type)
                                                @case(0) <span class="badge bg-primary-lt">Regular</span> @break
                                                @case(1) <span class="badge bg-warning-lt">Lembur</span> @break
                                                @case(2) <span class="badge bg-danger-lt">Sakit</span> @break
                                                @case(3) <span class="badge bg-info-lt">Berobat</span> @break
                                                @case(4) <span class="badge bg-warning-lt">Telat</span> @break
                                                @case(6) <span class="badge bg-secondary-lt">Pribadi</span> @break
                                                @default <span class="badge bg-primary-lt">Regular</span>
                                            @endswitch
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($item->date)) }}</td>
                                        <td><span class="badge bg-green-lt">{{ $item->time_in }}</span></td>
                                        <td>{{ $item->time_out ? $item->time_out : '-' }}</td>
                                        <td>
                                            @switch($item->status)
                                                @case(0) <span class="badge bg-success text-white">Auto Approve</span> @break
                                                @case(1) <span class="badge bg-warning text-dark">Pending</span> @break
                                                @case(2) <span class="badge bg-success text-white">Accepted</span> @break
                                                @case(3) <span class="badge bg-danger text-white">Declined</span> @break
                                            @endswitch
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-list justify-content-center">
                                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#photoModal{{ $item->id }}" title="Lihat Foto">
                                                    <i class="fas fa-image me-1"></i> Foto
                                                </button>
                                                @if(!$item->time_out)
                                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="setCheckoutCode('{{ $item->code }}')" title="Catat Waktu Pulang">
                                                        <i class="fas fa-sign-out-alt me-1"></i> Pulang
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat absensi hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card List View (No Horizontal Scrollbar) -->
                    <div class="d-md-none p-3">
                        @forelse ($absensi as $item)
                            <div class="card mb-3 p-3 border shadow-none" style="background: rgba(255, 255, 255, 0.03); border-radius: 12px;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <code>{{ $item->code }}</code>
                                    <div>
                                        @switch($item->type)
                                            @case(0) <span class="badge bg-primary-lt">Regular</span> @break
                                            @case(1) <span class="badge bg-warning-lt">Lembur</span> @break
                                            @case(2) <span class="badge bg-danger-lt">Sakit</span> @break
                                            @case(3) <span class="badge bg-info-lt">Berobat</span> @break
                                            @case(4) <span class="badge bg-warning-lt">Telat</span> @break
                                            @case(6) <span class="badge bg-secondary-lt">Pribadi</span> @break
                                            @default <span class="badge bg-primary-lt">Regular</span>
                                        @endswitch
                                    </div>
                                </div>
                                <div class="row g-2 mb-2 text-center">
                                    <div class="col-6">
                                        <div class="text-muted small">Waktu Masuk</div>
                                        <div class="fw-bold text-success">{{ $item->time_in }}</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted small">Waktu Pulang</div>
                                        <div class="fw-bold text-warning">{{ $item->time_out ?: '-' }}</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-10">
                                    <div>
                                        @switch($item->status)
                                            @case(0) <span class="badge bg-success-lt">Auto Approve</span> @break
                                            @case(1) <span class="badge bg-warning-lt">Pending</span> @break
                                            @case(2) <span class="badge bg-success-lt">Accepted</span> @break
                                            @case(3) <span class="badge bg-danger-lt">Declined</span> @break
                                        @endswitch
                                    </div>
                                    <div class="btn-list">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#photoModal{{ $item->id }}">
                                            <i class="fas fa-image"></i>
                                        </button>
                                        @if(!$item->time_out)
                                            <button type="button" class="btn btn-sm btn-outline-success" onclick="setCheckoutCode('{{ $item->code }}')">
                                                <i class="fas fa-sign-out-alt me-1"></i> Pulang
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">Belum ada riwayat absensi hari ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($absensi as $item)
        <div class="modal modal-blur fade" id="photoModal{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Foto Absensi <span class="badge bg-primary ms-2">{{ $item->code }}</span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body bg-light">
                        <div class="row">
                            <div class="col-md-6 text-center mb-3 mb-md-0">
                                <h6>Absen Masuk <span class="text-muted">({{ $item->time_in }})</span></h6>
                                <div class="bg-white p-2 rounded shadow-sm">
                                    <a href="{{ asset('storage/images/absensi/' . $item->photo_in) }}" target="_blank" title="Klik untuk lihat resolusi penuh">
                                        <img src="{{ asset('storage/images/absensi/' . $item->photo_in) }}" class="img-fluid rounded border zoom-hover" style="max-height: 400px; width: 100%; object-fit: contain; background: #000;" alt="Absensi Masuk">
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6 text-center">
                                <h6>Absen Pulang <span class="text-muted">({{ $item->time_out ?? 'Belum Absen' }})</span></h6>
                                <div class="bg-white p-2 rounded shadow-sm h-100 d-flex flex-column justify-content-center">
                                    @if($item->photo_out)
                                        <a href="{{ asset('storage/images/absensi/' . $item->photo_out) }}" target="_blank" title="Klik untuk lihat resolusi penuh">
                                            <img src="{{ asset('storage/images/absensi/' . $item->photo_out) }}" class="img-fluid rounded border zoom-hover" style="max-height: 400px; width: 100%; object-fit: contain; background: #000;" alt="Absensi Pulang">
                                        </a>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center border border-dashed rounded bg-light" style="min-height: 200px;">
                                            <div class="text-muted">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock mb-2 d-block mx-auto" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                                    <path d="M12 7v5l3 3" />
                                                </svg>
                                                Belum absen pulang
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@section('custom-js')
    <script>
        // Update time display
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const timeElement = document.getElementById('current-time');
            if(timeElement) timeElement.textContent = timeString;
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Preview image before upload
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.createElement('img');
                        preview.src = e.target.result;
                        preview.className = 'photo-preview mt-2 shadow-sm border';
                        const parent = this.parentElement;
                        const existingPreview = parent.querySelector('.photo-preview');
                        if (existingPreview) {
                            parent.removeChild(existingPreview);
                        }
                        parent.appendChild(preview);
                    }.bind(this);
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });

        // Handle check-out form
        function setCheckoutCode(code) {
            const form = document.getElementById('checkout-form');
            if(!form) return;
            
            const action = form.getAttribute('action').replace('CODE', code);
            form.setAttribute('action', action);
            
            // Enable the form elements
            form.querySelectorAll('input, select, textarea, button').forEach(element => {
                element.disabled = false;
            });
            
            // Auto scroll to checkout form
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Highlight the card temporarily
            const card = form.closest('.card');
            card.style.boxShadow = '0 0 0 3px #28a745';
            setTimeout(() => { card.style.boxShadow = ''; }, 2000);
        }

        // Disable check-out form by default
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkout-form');
            if(form) {
                form.querySelectorAll('input, select, textarea, button').forEach(element => {
                    element.disabled = true;
                });
            }
        });
    </script>
@endsection