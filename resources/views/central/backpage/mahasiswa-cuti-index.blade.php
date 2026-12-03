@extends('central.backpage.core-backpage-mahasiswa')

@section('custom-css')
<style>
    .cuti-hero-card {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 20px -5px rgba(2, 132, 199, 0.3);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .cuti-hero-card::after {
        content: "";
        position: absolute;
        right: -25px;
        bottom: -25px;
        width: 190px;
        height: 190px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
    }
    .cuti-info-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.825rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .cuti-rule-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 0.925rem;
    }
    .status-badge-pending {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #d97706 !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
    }
    .status-badge-approved {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #059669 !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
    }
    .status-badge-rejected {
        background-color: rgba(239, 68, 68, 0.15) !important;
        color: #dc2626 !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
    }
    .status-badge-cancelled {
        background-color: rgba(100, 116, 139, 0.15) !important;
        color: #64748b !important;
        border: 1px solid rgba(100, 116, 139, 0.3) !important;
    }
    [data-bs-theme="dark"] .status-badge-pending {
        color: #fbbf24 !important;
    }
    [data-bs-theme="dark"] .status-badge-approved {
        color: #34d399 !important;
    }
    [data-bs-theme="dark"] .status-badge-rejected {
        color: #f87171 !important;
    }
    [data-bs-theme="dark"] .table-cuti-row:hover {
        background-color: rgba(255, 255, 255, 0.03);
    }
</style>
@endsection

@section('content')
<div class="container-xl">
    <!-- PAGE HEADER -->
    <div class="page-header d-print-none mb-4">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Layanan Akademik Mahasantri</div>
                <h2 class="page-title fw-bold">Pengajuan Cuti Akademik</h2>
            </div>
            <div class="col-auto ms-auto">
                <span class="badge bg-blue-lt px-3 py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                        <path d="M16 3l0 4" /><path d="M8 3l0 4" /><path d="M4 11l16 0" /><path d="M8 15h2v2h-2z" />
                    </svg>
                    T.A: {{ $tahunAkademik->name ?? '-' }} ({{ $tahunAkademik->semester ?? '-' }})
                </span>
            </div>
        </div>
    </div>

    <!-- HERO BANNER -->
    <div class="cuti-hero-card">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($activeCuti)
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
                            ⏸ Sedang Cuti Semester {{ $activeCuti->semester }}
                        </span>
                    @elseif($pendingCuti)
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
                            ⏳ Pengajuan Menunggu Persetujuan
                        </span>
                    @else
                        <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill">
                            ✓ Mahasantri Aktif
                        </span>
                    @endif
                    <span class="cuti-info-pill">
                        Sisa Kuota Cuti: {{ max(0, 2 - $totalCutiDisetujui) }} Semester (Maks 2 Sem.)
                    </span>
                    <span class="cuti-info-pill">
                        Semester Saat Ini: {{ $mahasiswa->semester }}
                    </span>
                </div>
                <h2 class="text-white fw-bold mb-2">Permohonan Izin Berhenti Sementara (Cuti)</h2>
                <p class="text-white-50 mb-3" style="max-width: 640px;">
                    Cuti akademik adalah hak mahasantri untuk menghentikan perkuliahan sementara waktu dengan izin resmi pimpinan. 
                    Selama masa cuti yang disetujui, Anda dibebaskan dari tagihan SPP semester berjalan dan masa cuti tidak dihitung sebagai masa studi terpakai.
                </p>
                <div class="row text-white-75 g-2">
                    <div class="col-md-6">
                        <div class="cuti-rule-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0 mt-1"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Minimal telah menempuh 1 semester perkuliahan.</span>
                        </div>
                        <div class="cuti-rule-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0 mt-1"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Maksimal cuti akumulatif 2 semester selama masa studi.</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cuti-rule-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0 mt-1"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Bebas beban tagihan SPP perkuliahan semester cuti.</span>
                        </div>
                        <div class="cuti-rule-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0 mt-1"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Wajib lapor / Her-registrasi sebelum semester baru dimulai.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.85;">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M13 21h-7a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" />
                    <path d="M16 3v4" />
                    <path d="M8 3v4" />
                    <path d="M4 11h16" />
                    <path d="M17 17v5" />
                    <path d="M21 17v5" />
                </svg>
            </div>
        </div>
    </div>

    <!-- MAIN GRID -->
    <div class="row row-cards">
        <!-- FORM PENGAJUAN -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h3 class="card-title fw-bold mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" /><path d="M5 12l14 0" />
                        </svg>
                        Formulir Pengajuan Cuti
                    </h3>
                </div>
                <div class="card-body">
                    @if($activeCuti)
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
                            <div>
                                <h4 class="alert-title fw-bold mb-1">Status Cuti Aktif</h4>
                                <div class="text-muted small">
                                    Anda saat ini sedang berstatus <strong>Cuti Akademik</strong> pada Semester {{ $activeCuti->semester }} ({{ $activeCuti->tahunAkademik->name ?? '-' }}).
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('mahasiswa.cuti.download-surat', $activeCuti->id) }}" target="_blank" class="btn btn-sm btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 11l5 5l5 -5" /><path d="M12 4l0 12" /></svg>
                                        Unduh SK Izin Cuti (PDF)
                                    </a>
                                </div>
                            </div>
                        </div>
                    @elseif($pendingCuti)
                        <div class="alert alert-info" role="alert">
                            <div class="d-flex align-items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2 flex-shrink-0 mt-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7l0 5l3 3" /></svg>
                                <div class="flex-grow-1">
                                    <h4 class="alert-title fw-bold mb-1">Permohonan Sedang Diproses</h4>
                                    <div class="text-muted small mb-2">
                                        Pengajuan cuti Anda untuk <strong>Semester {{ $pendingCuti->semester }}</strong> (Kategori: {{ $pendingCuti->kategori_alasan }}) sedang dalam antrean verifikasi BAAK/Kaprodi.
                                    </div>
                                    <form id="cancel-cuti-form" action="{{ route('mahasiswa.cuti.batalkan', $pendingCuti->id) }}" method="POST" onsubmit="return confirmBatalCuti(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                                            Batalkan Permohonan Ini
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @elseif(($mahasiswa->semester ?? 1) <= 1)
                        <div class="alert alert-secondary text-center py-4" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2" width="36" height="36" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4" /><path d="M12 17h.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
                            <h4 class="fw-bold mb-1">Belum Memenuhi Syarat Minimal Cuti</h4>
                            <p class="text-muted small mb-0">
                                Sesuai pedoman akademik perguruan tinggi, mahasantri Semester 1 (tingkat pertama) belum diperkenankan mengajukan cuti akademik. Anda dapat mengajukan cuti setelah menyelesaikan semester pertama perkuliahan.
                            </p>
                        </div>
                    @elseif($totalCutiDisetujui >= 2)
                        <div class="alert alert-danger text-center py-4" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-danger mb-2" width="36" height="36" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="5.7" y1="5.7" x2="18.3" y2="18.3" /></svg>
                            <h4 class="fw-bold mb-1">Batas Maksimal Cuti Tercapai</h4>
                            <p class="text-muted small mb-0">
                                Anda telah menggunakan jatah maksimal cuti akademik sebanyak <strong>2 semester</strong>. Silakan hubungi Bagian Administrasi Akademik jika memiliki kendala khusus.
                            </p>
                        </div>
                    @else
                        <!-- FORM AKTIF -->
                        <form action="{{ route('mahasiswa.cuti.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label required fw-semibold">Semester yang Diajukan Cuti</label>
                                <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                    @php
                                        $currSem = (int)($mahasiswa->semester ?? 2);
                                        $nextSem = $currSem + 1;
                                    @endphp
                                    <option value="{{ $currSem }}" selected>Semester {{ $currSem }} (Semester Berjalan)</option>
                                    @if($nextSem <= 14)
                                        <option value="{{ $nextSem }}">Semester {{ $nextSem }} (Semester Berikutnya)</option>
                                    @endif
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Pilih semester perkuliahan yang ingin Anda ambil cuti.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required fw-semibold">Kategori Alasan Cuti</label>
                                <select name="kategori_alasan" class="form-select @error('kategori_alasan') is-invalid @enderror" required>
                                    <option value="" disabled selected>-- Pilih Kategori Alasan --</option>
                                    <option value="Sakit / Pemulihan Medis" {{ old('kategori_alasan') == 'Sakit / Pemulihan Medis' ? 'selected' : '' }}>Sakit / Pemulihan Medis</option>
                                    <option value="Kendala Finansial / Bekerja Sementara" {{ old('kategori_alasan') == 'Kendala Finansial / Bekerja Sementara' ? 'selected' : '' }}>Kendala Finansial / Bekerja Sementara</option>
                                    <option value="Tugas / Khidmah Pondok Pesantren" {{ old('kategori_alasan') == 'Tugas / Khidmah Pondok Pesantren' ? 'selected' : '' }}>Tugas / Khidmah Pondok Pesantren</option>
                                    <option value="Alasan Keluarga Mendesak" {{ old('kategori_alasan') == 'Alasan Keluarga Mendesak' ? 'selected' : '' }}>Alasan Keluarga Mendesak</option>
                                    <option value="Lainnya" {{ old('kategori_alasan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('kategori_alasan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required fw-semibold">Penjelasan Rinci Alasan Permohonan</label>
                                <textarea name="alasan" rows="4" class="form-control @error('alasan') is-invalid @enderror" placeholder="Jelaskan secara singkat dan jelas alasan permohonan cuti akademik Anda..." required>{{ old('alasan') }}</textarea>
                                @error('alasan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Penjelasan minimal 10 karakter.</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Berkas Dokumen Pendukung 
                                    <span class="text-muted fw-normal">(Opsional / Dianjurkan)</span>
                                </label>
                                <input type="file" name="file_pendukung" class="form-control @error('file_pendukung') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                                @error('file_pendukung')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">Surat dokter, surat persetujuan wali, atau surat tugas. Format: PDF, JPG, PNG (Maks. 2MB).</small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary fw-bold py-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 14l11 -11" />
                                        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                                    </svg>
                                    Kirim Pengajuan Cuti
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- RIWAYAT PENGAJUAN -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h3 class="card-title fw-bold mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 8l0 4l2 2" />
                            <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5" />
                        </svg>
                        Riwayat Pengajuan Cuti Anda
                    </h3>
                    <span class="badge bg-secondary-lt">{{ $history->count() }} Pengajuan</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped">
                        <thead>
                            <tr>
                                <th>Semester & Periode</th>
                                <th>Alasan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $item)
                                <tr class="table-cuti-row">
                                    <td>
                                        <div class="fw-bold">Semester {{ $item->semester }}</div>
                                        <div class="text-muted small">
                                            {{ $item->tahunAkademik->name ?? '-' }} ({{ $item->tahunAkademik->semester ?? '-' }})
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            Diajukan: {{ $item->created_at->translatedFormat('d M Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 220px;" title="{{ $item->kategori_alasan }}">
                                            {{ $item->kategori_alasan }}
                                        </div>
                                        <div class="text-muted small text-truncate" style="max-width: 220px;" title="{{ $item->alasan }}">
                                            {{ $item->alasan }}
                                        </div>
                                        @if($item->file_pendukung)
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $item->file_pendukung) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none" style="font-size: 0.75rem;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /></svg>
                                                    Lihat Berkas
                                                </a>
                                            </div>
                                        @endif
                                        @if($item->catatan_admin)
                                            <div class="text-danger small mt-1" style="font-size: 0.775rem;">
                                                <em>Catatan: {{ $item->catatan_admin }}</em>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status === 'pending')
                                            <span class="badge status-badge-pending px-2 py-1 rounded-pill">
                                                ⏳ Menunggu
                                            </span>
                                        @elseif($item->status === 'disetujui')
                                            <span class="badge status-badge-approved px-2 py-1 rounded-pill">
                                                ✓ Disetujui
                                            </span>
                                        @elseif($item->status === 'ditolak')
                                            <span class="badge status-badge-rejected px-2 py-1 rounded-pill">
                                                ✕ Ditolak
                                            </span>
                                        @elseif($item->status === 'dibatalkan')
                                            <span class="badge status-badge-cancelled px-2 py-1 rounded-pill">
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($item->status === 'disetujui')
                                            <a href="{{ route('mahasiswa.cuti.download-surat', $item->id) }}" target="_blank" class="btn btn-sm btn-success" title="Unduh SK Izin Cuti Resmi (PDF)">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 11l5 5l5 -5" /><path d="M12 4l0 12" /></svg>
                                                <span class="d-none d-sm-inline ms-1">SK PDF</span>
                                            </a>
                                        @elseif($item->status === 'pending')
                                            <form action="{{ route('mahasiswa.cuti.batalkan', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirmBatalCuti(event)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan permohonan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                                                    <span class="d-none d-sm-inline ms-1">Batal</span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M9 12h6" /></svg>
                                        <div class="fw-semibold">Belum Ada Riwayat Pengajuan Cuti</div>
                                        <div class="small">Jika memiliki kendala perkuliahan, gunakan formulir di samping untuk mengajukan cuti.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script>
    function confirmBatalCuti(e) {
        if (!confirm('Apakah Anda yakin ingin membatalkan permohonan cuti ini?')) {
            e.preventDefault();
            return false;
        }
        return true;
    }
</script>
@endsection
