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
    html[data-bs-theme="dark"] .form-select,
    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select {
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

    @media (max-width: 767.98px) {
        .page-header .row {
            row-gap: 0.75rem;
        }
        .page-header .col-auto.ms-auto {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .badge.bg-primary-lt {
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
                <div class="page-pretitle text-muted">Ketua Program Studi (Kaprodi)</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-crown text-primary me-2"></i>Pengesahan Risalah & Plotting Pembimbing
                </h2>
                <div class="text-muted small mt-1">Program Studi: <strong>{{ $prodi->name ?? '-' }}</strong></div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-primary-lt px-3 py-2 fs-6">
                    <i class="fas fa-scroll me-1"></i>Total Risalah Prodi: {{ $risalahProdi->count() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Info Kaprodi -->
    <div class="alert alert-primary d-flex align-items-center mb-4 shadow-sm" role="alert">
        <i class="fas fa-tasks fs-2 text-primary me-3"></i>
        <div>
            <h4 class="alert-title fw-bold mb-1">Kewenangan Kaprodi</h4>
            <div class="text-muted">
                Sebagai Kaprodi, Anda bertugas mengesahkan judul risalah santri di prodi Anda, menyelaraskan dengan takhasus keilmuan, dan <strong>menetapkan Dosen Pembimbing I (Materi/Kitab) & Pembimbing II (Metodologi/Bahasa)</strong>.
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3">
            <h3 class="card-title fw-bold m-0">Daftar Usulan Risalah Mahasantri Prodi {{ $prodi->name ?? '' }}</h3>
        </div>
        @if($risalahProdi->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-graduation-cap fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-0">Belum ada usulan judul risalah dari mahasantri di program studi ini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Mahasantri</th>
                            <th>Judul Risalah</th>
                            <th>Status Verifikasi 3-Tier</th>
                            <th>Dosen Pembimbing Resmi</th>
                            <th>Status Risalah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risalahProdi as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->mahasiswa->name ?? '-' }}</div>
                                    <div class="text-muted small">NIM: {{ $item->mahasiswa->numb_nim ?? '-' }}</div>
                                </td>
                                <td style="max-width: 300px;">
                                    <div class="fw-bold mb-1">{{ $item->judul }}</div>
                                    <span class="badge bg-blue-lt small">{{ $item->bidang_kajian ?? 'Takhasus' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1 small">
                                        <div>
                                            <strong>DPA:</strong>
                                            @if($item->acc_dpa)
                                                <span class="text-success"><i class="fas fa-check-circle"></i> ACC</span>
                                            @else
                                                <span class="text-warning"><i class="fas fa-clock"></i> Belum</span>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>Fakultas:</strong>
                                            @if($item->acc_fakultas)
                                                <span class="text-success"><i class="fas fa-check-circle"></i> ACC</span>
                                            @else
                                                <span class="text-muted"><i class="fas fa-hourglass-start"></i> Belum</span>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>Kaprodi:</strong>
                                            @if($item->acc_kaprodi)
                                                <span class="text-success"><i class="fas fa-check-circle"></i> Sah Disahkan</span>
                                            @else
                                                <span class="text-muted">Menunggu</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <strong>P1:</strong> {{ $item->pembimbing1->nama_dosen ?? 'Belum Ditunjuk' }}<br>
                                        <strong>P2:</strong> {{ $item->pembimbing2->nama_dosen ?? 'Belum Ditunjuk' }}
                                    </div>
                                </td>
                                <td>{!! $item->status_badge !!}</td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalPlotKaprodi{{ $item->id }}">
                                        <i class="fas fa-user-plus me-1"></i>Verifikasi & Plot Pembimbing
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL PLOT PEMBIMBING KAPRODI -->
                            <div class="modal fade" id="modalPlotKaprodi{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('dosen.risalah.kaprodi.acc-plot', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Pengesahan Judul & Penetapan Pembimbing</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="text-muted small">Mahasantri:</label>
                                                    <div class="fw-bold fs-5">{{ $item->mahasiswa->name }} ({{ $item->mahasiswa->numb_nim }})</div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">Judul Risalah:</label>
                                                    <div class="p-2 border-box-preview fw-bold">{{ $item->judul }}</div>
                                                    @if($item->judul_arab)
                                                        <div class="text-secondary small mt-1" style="direction: rtl;">{{ $item->judul_arab }}</div>
                                                    @endif
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">Ringkasan Masalah:</label>
                                                    <div class="p-2 border-box-preview text-secondary small" style="max-height: 120px; overflow-y: auto;">
                                                        {{ $item->abstrak }}
                                                    </div>
                                                </div>

                                                <hr>

                                                <div class="mb-3">
                                                    <label class="form-label required fw-bold">Keputusan Kaprodi:</label>
                                                    <div class="d-flex gap-4">
                                                        <label class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status_acc" value="setuju" {{ $item->acc_kaprodi ? 'checked' : 'checked' }} required>
                                                            <span class="form-check-label text-success fw-bold">
                                                                <i class="fas fa-check-circle me-1"></i>Sahkan Judul & Tetapkan Dospem
                                                            </span>
                                                        </label>
                                                        <label class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status_acc" value="tolak" {{ $item->status === 'ditolak' ? 'checked' : '' }} required>
                                                            <span class="form-check-label text-danger fw-bold">
                                                                <i class="fas fa-times-circle me-1"></i>Tolak Usulan Judul
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label required fw-bold">Dosen Pembimbing I (Substansi/Kitab)</label>
                                                        <select name="pembimbing_1_id" class="form-select select2" required>
                                                            <option value="">-- Pilih Dosen Pembimbing I --</option>
                                                            @foreach($dosens as $d)
                                                                <option value="{{ $d->id }}" {{ $item->pembimbing_1_id == $d->id ? 'selected' : '' }}>
                                                                    {{ $d->nama_dosen }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold">Dosen Pembimbing II (Metodologi/Bahasa)</label>
                                                        <select name="pembimbing_2_id" class="form-select select2">
                                                            <option value="">-- Pilih Dosen Pembimbing II (Opsional) --</option>
                                                            @foreach($dosens as $d)
                                                                <option value="{{ $d->id }}" {{ $item->pembimbing_2_id == $d->id ? 'selected' : '' }}>
                                                                    {{ $d->nama_dosen }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Catatan Arahan Kaprodi:</label>
                                                    <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan untuk santri dan pembimbing...">{{ $item->acc_kaprodi_catatan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-primary fw-bold">Simpan & Sahkan Risalah</button>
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
