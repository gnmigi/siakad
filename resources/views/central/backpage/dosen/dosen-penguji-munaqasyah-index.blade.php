@extends('central.backpage.core-backpage-dosen')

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
    [data-bs-theme="dark"] .form-control {
        background-color: #101623 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
        color: #f8fafc !important;
    }
    html[data-bs-theme="dark"] .table thead th,
    [data-bs-theme="dark"] .table thead th {
        background-color: rgba(255, 255, 255, 0.03) !important;
        color: #94a3b8 !important;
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
    .btn-purple {
        background-color: #7c3aed;
        color: #ffffff;
    }
    .btn-purple:hover {
        background-color: #6d28d9;
        color: #ffffff;
    }

    @media (max-width: 767.98px) {
        .page-header .row {
            row-gap: 0.75rem;
        }
        .page-header .col-auto.ms-auto {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .badge.bg-purple-lt {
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
                <div class="page-pretitle text-muted">Dewan Penguji Munaqasyah</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-graduation-cap text-purple me-2"></i>Jadwal & Penilaian Sidang Munaqasyah
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-purple-lt px-3 py-2 fs-6">
                    <i class="fas fa-calendar-alt me-1"></i>Total Agenda Sidang: {{ $jadwalSidang->count() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Info Penguji -->
    <div class="alert alert-purple d-flex align-items-center mb-4 shadow-sm" role="alert">
        <i class="fas fa-balance-scale fs-2 text-purple me-3"></i>
        <div>
            <h4 class="alert-title fw-bold mb-1">Lembar Penilaian Digital Dewan Penguji</h4>
            <div class="text-muted">
                Halaman ini memuat jadwal seminar proposal dan sidang munaqasyah di mana Anda ditugaskan sebagai Dewan Penguji. Penilaian dihitung otomatis berdasarkan rubrik khas Ma'had Aly: Metodologi (20%), Penguasaan Kitab/Materi (40%), Kaidah Bahasa (25%), dan Adab Santri (15%).
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3">
            <h3 class="card-title fw-bold m-0">Jadwal Sidang & Ujian Risalah</h3>
        </div>
        @if($jadwalSidang->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-calendar-check fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-0">Belum ada agenda jadwal sidang munaqasyah yang ditugaskan kepada Anda.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Jenis Sidang</th>
                            <th>Mahasantri</th>
                            <th>Judul Risalah</th>
                            <th>Waktu & Ruangan</th>
                            <th>Status Penilaian Anda</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwalSidang as $sidang)
                            @php
                                $nilaiSaya = $sidang->penilaians->firstWhere('dosen_id', $dosen->id);
                            @endphp
                            <tr>
                                <td>
                                    @if($sidang->jenis_sidang === 'sempro')
                                        <span class="badge bg-primary-lt px-2 py-1"><i class="fas fa-chalkboard-teacher me-1"></i>Seminar Proposal</span>
                                    @else
                                        <span class="badge bg-teal-lt px-2 py-1"><i class="fas fa-award me-1"></i>Sidang Munaqasyah</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $sidang->tugasAkhir->mahasiswa->name ?? '-' }}</div>
                                    <div class="text-muted small">NIM: {{ $sidang->tugasAkhir->mahasiswa->numb_nim ?? '-' }}</div>
                                    <div class="text-muted small">{{ $sidang->tugasAkhir->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                                </td>
                                <td style="max-width: 280px;">
                                    <div class="fw-bold mb-1">{{ $sidang->tugasAkhir->judul ?? '-' }}</div>
                                    {!! $sidang->status_badge !!}
                                </td>
                                <td class="text-nowrap small">
                                    <div><i class="fas fa-calendar-day text-secondary me-1"></i>{{ $sidang->tanggal_sidang ? $sidang->tanggal_sidang->format('d/m/Y') : 'TBA' }}</div>
                                    <div><i class="fas fa-clock text-secondary me-1"></i>{{ $sidang->jam_mulai ? $sidang->jam_mulai . ' - ' . $sidang->jam_selesai : '-' }}</div>
                                    <div><i class="fas fa-door-open text-secondary me-1"></i>{{ $sidang->ruang->nama_ruang ?? ($sidang->ruangan_nama ?? 'TBA') }}</div>
                                </td>
                                <td>
                                    @if($nilaiSaya && $nilaiSaya->is_locked)
                                        <span class="badge bg-success-lt px-2 py-1">
                                            <i class="fas fa-lock me-1"></i>Nilai: {{ $nilaiSaya->nilai_total }} (Terkunci)
                                        </span>
                                    @else
                                        <span class="badge bg-warning-lt px-2 py-1">
                                            <i class="fas fa-edit me-1"></i>Belum Dinilai
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-purple" data-bs-toggle="modal" data-bs-target="#modalNilai{{ $sidang->id }}">
                                        <i class="fas fa-calculator me-1"></i>Input / Review Nilai
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL INPUT NILAI RUBRIK DIGITAL -->
                            <div class="modal fade" id="modalNilai{{ $sidang->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('dosen.risalah.penguji.simpan-nilai', $sidang->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <div>
                                                    <h5 class="modal-title fw-bold m-0">Lembar Penilaian Sidang Munaqasyah</h5>
                                                    <div class="text-muted small">Mahasantri: {{ $sidang->tugasAkhir->mahasiswa->name }} ({{ $sidang->tugasAkhir->mahasiswa->numb_nim }})</div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="p-2 border-box-preview mb-3 small">
                                                    <strong>Judul Risalah:</strong> {{ $sidang->tugasAkhir->judul }}
                                                </div>

                                                @if($sidang->tugasAkhir->berkas_laporan_akhir)
                                                    <div class="mb-3">
                                                        <a href="{{ asset('storage/' . $sidang->tugasAkhir->berkas_laporan_akhir) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-file-pdf me-1"></i>Buka Berkas Naskah Lengkap Santri
                                                        </a>
                                                    </div>
                                                @endif

                                                <h5 class="fw-bold mb-3">Rubrik Penilaian Ma'had Aly (Skala 0 - 100)</h5>

                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label required fw-bold small">
                                                            1. Metodologi & Sistematika (Bobot 20%)
                                                        </label>
                                                        <input type="number" step="0.01" min="0" max="100" name="nilai_metodologi" class="form-control" placeholder="0 - 100" value="{{ $nilaiSaya->nilai_metodologi ?? '' }}" required>
                                                        <div class="form-text small">Kesesuaian metode penelitian & struktur bab.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label required fw-bold small">
                                                            2. Penguasaan Materi & Maraji' Kitab (Bobot 40%)
                                                        </label>
                                                        <input type="number" step="0.01" min="0" max="100" name="nilai_penguasaan_materi" class="form-control" placeholder="0 - 100" value="{{ $nilaiSaya->nilai_penguasaan_materi ?? '' }}" required>
                                                        <div class="form-text small">Kedalaman dalil, kutipan kitab mu'tabarah, & istinbath hukum.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label required fw-bold small">
                                                            3. Kaidah Bahasa Arab / Indonesia (Bobot 25%)
                                                        </label>
                                                        <input type="number" step="0.01" min="0" max="100" name="nilai_penyajian_bahasa" class="form-control" placeholder="0 - 100" value="{{ $nilaiSaya->nilai_penyajian_bahasa ?? '' }}" required>
                                                        <div class="form-text small">Tata bahasa, retorika presentasi, & kaidah imla'/nahwu.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label required fw-bold small">
                                                            4. Adab & Sikap Ilmiah Santri (Bobot 15%)
                                                        </label>
                                                        <input type="number" step="0.01" min="0" max="100" name="nilai_adab_sikap" class="form-control" placeholder="0 - 100" value="{{ $nilaiSaya->nilai_adab_sikap ?? '' }}" required>
                                                        <div class="form-text small">Adab terhadap masyayikh, ketenangan, & kejujuran ilmiah.</div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-bold small">Catatan Revisi & Masukan Penguji</label>
                                                        <textarea name="catatan_revisi" rows="3" class="form-control" placeholder="Tuliskan catatan perbaikan halaman/bab yang harus direvisi santri...">{{ $nilaiSaya->catatan_revisi ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-purple fw-bold">
                                                    <i class="fas fa-save me-1"></i>Simpan & Kunci Nilai Munaqasyah
                                                </button>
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
    </div>
</div>
@endsection
