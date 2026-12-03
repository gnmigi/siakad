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
    html[data-bs-theme="dark"] .border,
    [data-bs-theme="dark"] .border {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    @media (max-width: 767.98px) {
        .page-header .row {
            row-gap: 0.75rem;
        }
        .page-header .col-auto.ms-auto {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .badge.bg-warning-lt {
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
                <div class="page-pretitle text-muted">Bimbingan Perwalian Akademik (DPA)</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-user-check text-warning me-2"></i>Rekomendasi Usulan Judul Risalah Santri
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-warning-lt px-3 py-2 fs-6">
                    <i class="fas fa-users me-1"></i>Total Usulan: {{ $usulanJudul->count() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Info DPA -->
    <div class="alert alert-info d-flex align-items-center mb-4 shadow-sm" role="alert">
        <i class="fas fa-info-circle fs-2 text-info me-3"></i>
        <div>
            <h4 class="alert-title fw-bold mb-1">Peran Dosen Penasehat Akademik (DPA)</h4>
            <div class="text-muted">
                Sebagai DPA, Anda memverifikasi kelayakan awal usulan judul risalah santri perwalian Anda. Pastikan santri telah memenuhi kesiapan akademik sebelum judul diteruskan ke tahap verifikasi Fakultas dan Kaprodi.
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3">
            <h3 class="card-title fw-bold m-0">Daftar Pengajuan Judul Santri Perwalian</h3>
        </div>
        @if($usulanJudul->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-0">Belum ada mahasantri perwalian Anda yang mengajukan usulan judul risalah.</p>
            </div>
        @else
            <!-- Desktop / Tablet Table View -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Mahasantri</th>
                            <th>Judul Risalah</th>
                            <th>Bidang Kajian</th>
                            <th>Status Rekomendasi DPA</th>
                            <th>Status Sistem</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usulanJudul as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->mahasiswa->name ?? '-' }}</div>
                                    <div class="text-muted small">NIM: {{ $item->mahasiswa->numb_nim ?? '-' }}</div>
                                    <div class="text-muted small">{{ $item->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                                </td>
                                <td style="max-width: 320px;">
                                    <div class="fw-bold mb-1">{{ $item->judul }}</div>
                                    @if($item->judul_arab)
                                        <div class="text-secondary small" style="direction: rtl;">{{ $item->judul_arab }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-blue-lt">{{ $item->bidang_kajian ?? 'Umum' }}</span>
                                </td>
                                <td>
                                    @if($item->acc_dpa)
                                        <span class="badge bg-success-lt px-2 py-1"><i class="fas fa-check-circle me-1"></i>Direkomendasikan (ACC)</span>
                                        <div class="small text-muted mt-1">{{ $item->acc_dpa_at ? $item->acc_dpa_at->format('d/m/Y') : '' }}</div>
                                    @elseif($item->status === 'ditolak')
                                        <span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-times-circle me-1"></i>Ditolak</span>
                                    @else
                                        <span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu Rekomendasi</span>
                                    @endif
                                </td>
                                <td>{!! $item->status_badge !!}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalDetailDpa{{ $item->id }}">
                                        <i class="fas fa-eye me-1"></i>Detail & Verifikasi
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (No Horizontal Scrollbar) -->
            <div class="d-md-none p-3">
                @foreach($usulanJudul as $item)
                <div class="card mb-3 p-3 border shadow-none" style="background: rgba(255, 255, 255, 0.03); border-radius: 14px;">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <strong class="d-block text-teal fs-6">{{ $item->mahasiswa->name ?? '-' }}</strong>
                            <small class="text-muted">NIM: {{ $item->mahasiswa->numb_nim ?? '-' }} &bull; {{ $item->mahasiswa->programStudi->nama_program_studi ?? '-' }}</small>
                        </div>
                        <span class="badge bg-blue-lt flex-shrink-0">{{ $item->bidang_kajian ?? 'Umum' }}</span>
                    </div>
                    <div class="mb-3">
                        <div class="fw-semibold text-reset mb-1">{{ $item->judul }}</div>
                        @if($item->judul_arab)
                            <div class="text-secondary small" style="direction: rtl;">{{ $item->judul_arab }}</div>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top border-secondary border-opacity-10">
                        <div>
                            @if($item->acc_dpa)
                                <span class="badge bg-success-lt px-2 py-1"><i class="fas fa-check-circle me-1"></i>ACC DPA</span>
                            @elseif($item->status === 'ditolak')
                                <span class="badge bg-danger-lt px-2 py-1"><i class="fas fa-times-circle me-1"></i>Ditolak</span>
                            @else
                                <span class="badge bg-warning-lt px-2 py-1"><i class="fas fa-clock me-1"></i>Menunggu</span>
                            @endif
                            <span class="ms-1">{!! $item->status_badge !!}</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalDetailDpa{{ $item->id }}">
                            <i class="fas fa-eye me-1"></i>Detail & Verifikasi
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            @foreach($usulanJudul as $item)

                            <!-- MODAL DETAIL & ACC DPA -->
                            <div class="modal fade" id="modalDetailDpa{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('dosen.risalah.perwalian.acc', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Verifikasi Usulan Judul Santri</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <label class="text-muted small">Mahasantri:</label>
                                                        <div class="fw-bold">{{ $item->mahasiswa->name }} ({{ $item->mahasiswa->numb_nim }})</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="text-muted small">Program Studi:</label>
                                                        <div class="fw-bold">{{ $item->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">Judul Risalah (Latin):</label>
                                                    <div class="p-2 border rounded fw-bold">{{ $item->judul }}</div>
                                                </div>

                                                @if($item->judul_arab)
                                                    <div class="mb-3">
                                                        <label class="text-muted small">Judul Risalah (Bahasa Arab):</label>
                                                        <div class="p-2 border rounded fs-5 text-end" style="direction: rtl;">{{ $item->judul_arab }}</div>
                                                    </div>
                                                @endif

                                                <div class="mb-3">
                                                    <label class="text-muted small">Ringkasan Latar Belakang & Rumusan Masalah:</label>
                                                    <div class="p-3 border rounded text-secondary" style="max-height: 180px; overflow-y: auto;">
                                                        {!! nl2br(e($item->abstrak)) !!}
                                                    </div>
                                                </div>

                                                @if($item->berkas_proposal)
                                                    <div class="mb-3">
                                                        <a href="{{ asset('storage/' . $item->berkas_proposal) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-file-pdf me-1"></i>Buka Draft Proposal PDF Santri
                                                        </a>
                                                    </div>
                                                @endif

                                                <hr>

                                                <div class="mb-3">
                                                    <label class="form-label required fw-bold">Keputusan Rekomendasi DPA:</label>
                                                    <div class="d-flex gap-4">
                                                        <label class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status_acc" value="setuju" {{ $item->acc_dpa ? 'checked' : '' }} required>
                                                            <span class="form-check-label text-success fw-bold">
                                                                <i class="fas fa-check-circle me-1"></i>Rekomendasikan / ACC Judul
                                                            </span>
                                                        </label>
                                                        <label class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status_acc" value="tolak" {{ $item->status === 'ditolak' ? 'checked' : '' }} required>
                                                            <span class="form-check-label text-danger fw-bold">
                                                                <i class="fas fa-times-circle me-1"></i>Tolak / Perlu Ganti Topik
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Catatan / Arahan DPA untuk Santri & Kaprodi:</label>
                                                    <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Judul layak dilanjutkan, disarankan memperdalam rujukan kitab Al-Umm bab Jinayah...">{{ $item->acc_dpa_catatan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-primary fw-bold">Simpan Rekomendasi DPA</button>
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
