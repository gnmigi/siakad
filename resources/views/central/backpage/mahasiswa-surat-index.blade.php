@extends('central.backpage.core-backpage-mahasiswa')

@section('custom-css')
<style>
    .surat-hero-card {
        background: linear-gradient(135deg, #059669 0%, #0f766e 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 20px -5px rgba(5, 150, 105, 0.3);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .surat-hero-card::after {
        content: "";
        position: absolute;
        right: -20px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
    }
    .feature-check-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    .surat-preview-box {
        background-color: var(--tblr-bg-surface-secondary, rgba(0, 0, 0, 0.03));
        border: 1px solid var(--tblr-border-color, #e2e8f0);
        border-radius: 8px;
    }

    [data-bs-theme="dark"] .surat-preview-box {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    [data-bs-theme="dark"] .surat-nomor-badge {
        background-color: rgba(56, 189, 248, 0.15) !important;
        color: #38bdf8 !important;
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
    }
</style>
@endsection

@section('content')
<div class="container-xl">
    <!-- PAGE HEADER -->
    <div class="page-header d-print-none mb-4">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle text-muted">Layanan Administrasi Mandiri</div>
                <h2 class="page-title fw-bold">Surat Keterangan Aktif Kuliah</h2>
            </div>
        </div>
    </div>

    <!-- HERO BANNER -->
    <div class="surat-hero-card">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-white text-success fw-bold px-3 py-2 rounded-pill">
                        ✓ Mahasiswa Aktif
                    </span>
                    <span class="text-white-50 small">Semester {{ $mahasiswa->semester }} &bull; {{ $tahunAkademik->name ?? 'Tahun Berjalan' }}</span>
                </div>
                <h2 class="text-white fw-bold mb-2">Unduh Surat Keterangan Resmi</h2>
                <p class="text-white-50 mb-3" style="max-width: 600px;">
                    Surat Keterangan Aktif Kuliah diterbitkan secara digital dengan nomor surat resmi dan dilengkapi 
                    <strong>QR-Code Tanda Tangan Elektronik</strong> yang dapat diverifikasi keasliannya oleh instansi luar.
                </p>
                <div class="row text-white-75 g-2">
                    <div class="col-sm-6">
                        <div class="feature-check-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Tunjangan Gaji Orang Tua (PNS/Swasta)</span>
                        </div>
                        <div class="feature-check-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Syarat Pendaftaran Beasiswa</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-check-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>BPJS Kesehatan & Asuransi Keluarga</span>
                        </div>
                        <div class="feature-check-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-warning"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Pembuatan / Perpanjangan Paspor</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.9;">
                    <path d="M14 2H6a2 2 0 0 0 -2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        <!-- FORM GENERATE SURAT -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h3 class="card-title fw-bold mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <polyline points="7 11 12 16 17 11" />
                            <line x1="12" y1="4" x2="12" y2="16" />
                        </svg>
                        Formulir Penerbitan Surat
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('mahasiswa.surat.download-aktif-kuliah') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Keperluan Penggunaan <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" name="keperluan_select" id="keperluan_select" onchange="toggleCustomKeperluan(this.value)" required>
                                <option value="Tunjangan Gaji Orang Tua (PNS / TNI / POLRI / Swasta)">Tunjangan Gaji Orang Tua (PNS / TNI / POLRI / Swasta)</option>
                                <option value="Persyaratan Pengajuan Beasiswa">Persyaratan Pengajuan Beasiswa</option>
                                <option value="Pengurusan BPJS Kesehatan / Asuransi Keluarga">Pengurusan BPJS Kesehatan / Asuransi Keluarga</option>
                                <option value="Pembuatan / Perpanjangan Paspor / Visa">Pembuatan / Perpanjangan Paspor / Visa</option>
                                <option value="Syarat Magang / Praktik Kerja / Penelitian">Syarat Magang / Praktik Kerja / Penelitian</option>
                                <option value="CUSTOM">-- Tulis Keperluan Lainnya --</option>
                            </select>
                        </div>

                        <div class="mb-4" id="custom_keperluan_div" style="display: none;">
                            <label class="form-label fw-bold">Tulis Keperluan Spesifik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="keperluan_custom" id="keperluan_custom" placeholder="Contoh: Pengajuan Beasiswa Pemerintah Daerah">
                        </div>

                        <input type="hidden" name="keperluan" id="final_keperluan" value="Tunjangan Gaji Orang Tua (PNS / TNI / POLRI / Swasta)">

                        <div class="surat-preview-box p-3 mb-4 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Nama:</span>
                                <span class="fw-bold">{{ $mahasiswa->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">NIM:</span>
                                <span class="fw-bold font-monospace">{{ $mahasiswa->numb_nim ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Prodi:</span>
                                <span class="fw-bold">{{ $mahasiswa->programStudi->title ?? ($mahasiswa->programStudi->name ?? '-') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Status:</span>
                                <span class="badge bg-success-lt fw-bold">Aktif Kuliah</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <polyline points="7 11 12 16 17 11" />
                                <line x1="12" y1="4" x2="12" y2="16" />
                            </svg>
                            Unduh Surat Aktif Kuliah (PDF)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIWAYAT PENERBITAN SURAT -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <polyline points="12 8 12 12 14 14" />
                            <path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5" />
                        </svg>
                        Riwayat Penerbitan Surat
                    </h3>
                    <span class="badge bg-secondary-lt">{{ count($history) }} Dokumen</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-hover">
                        <thead>
                            <tr>
                                <th>Nomor Surat</th>
                                <th>Keperluan</th>
                                <th>Semester</th>
                                <th>Tgl Terbit</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-blue-lt font-monospace px-2 py-1 surat-nomor-badge">{{ $item->nomor_surat }}</span>
                                        <div class="text-muted small mt-1">Unduhan: {{ $item->download_count }}x</div>
                                    </td>
                                    <td>
                                        <span class="small fw-medium">{{ Str::limit($item->keperluan ?? 'Surat Aktif Kuliah', 30) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-blue-lt">Sem. {{ $item->semester }}</span>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('mahasiswa.surat.redownload', $item->id) }}" class="btn btn-sm btn-outline-success" title="Unduh Ulang PDF">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                    <polyline points="7 11 12 16 17 11" />
                                                    <line x1="12" y1="4" x2="12" y2="16" />
                                                </svg>
                                                PDF
                                            </a>
                                            <a href="{{ $item->verification_url }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Cek Halaman Verifikasi QR">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M10 14a3.5 3.5 0 0 0 5 0l4 -4a3.5 3.5 0 0 0 -5 -5l-.5 .5" />
                                                    <path d="M14 10a3.5 3.5 0 0 0 -5 0l-4 4a3.5 3.5 0 0 0 5 5l.5 -.5" />
                                                </svg>
                                                Cek QR
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-muted mb-2" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        </svg>
                                        <p class="mb-0">Belum ada riwayat surat yang diunduh.</p>
                                        <small>Gunakan formulir di sebelah kiri untuk mengunduh surat pertama Anda.</small>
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

<script>
function toggleCustomKeperluan(val) {
    var div = document.getElementById('custom_keperluan_div');
    var customInput = document.getElementById('keperluan_custom');
    var finalInput = document.getElementById('final_keperluan');

    if (val === 'CUSTOM') {
        div.style.display = 'block';
        customInput.required = true;
        customInput.focus();
        finalInput.value = customInput.value;
    } else {
        div.style.display = 'none';
        customInput.required = false;
        finalInput.value = val;
    }
}

document.getElementById('keperluan_custom').addEventListener('input', function() {
    document.getElementById('final_keperluan').value = this.value;
});
</script>
@endsection
