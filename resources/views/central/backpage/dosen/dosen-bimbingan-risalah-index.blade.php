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
    html[data-bs-theme="dark"] .alert-teal,
    [data-bs-theme="dark"] .alert-teal {
        background-color: rgba(15, 118, 110, 0.15) !important;
        border: 1px solid rgba(15, 118, 110, 0.3) !important;
        color: #99f6e4 !important;
    }
    html[data-bs-theme="dark"] .alert-teal .alert-title,
    [data-bs-theme="dark"] .alert-teal .alert-title {
        color: #5eead4 !important;
    }
    html[data-bs-theme="dark"] .alert-teal .text-muted,
    [data-bs-theme="dark"] .alert-teal .text-muted {
        color: #ccfbf1 !important;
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
                <div class="page-pretitle text-muted">Dosen Pembimbing Skripsi / Risalah Ilmiah</div>
                <h2 class="page-title fw-bold">
                    <i class="fas fa-book-reader text-teal me-2"></i>Bimbingan Risalah Mahasantri
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-teal-lt px-3 py-2 fs-6">
                    <i class="fas fa-user-graduate me-1"></i>Total Santri Dibimbing: {{ $santriBimbingan->count() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Info Dospem -->
    <div class="alert alert-teal d-flex align-items-center mb-4 shadow-sm" role="alert">
        <i class="fas fa-chalkboard-teacher fs-2 text-teal me-3"></i>
        <div>
            <h4 class="alert-title fw-bold mb-1">Ruang Bimbingan & Konsultasi Naskah</h4>
            <div class="text-muted">
                Halaman ini menampilkan mahasantri yang resmi dibimbing oleh Anda (sebagai Pembimbing I maupun Pembimbing II). Anda dapat memeriksa catatan logbook santri, mengunggah naskah koreksi, serta memberikan ACC maju Seminar Proposal dan Sidang Munaqasyah.
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header py-3">
            <h3 class="card-title fw-bold m-0">Daftar Mahasantri Bimbingan Risalah</h3>
        </div>
        @if($santriBimbingan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-user-friends fa-3x mb-3 text-secondary opacity-50"></i>
                <p class="mb-0">Saat ini belum ada mahasantri yang di-plot sebagai bimbingan risalah Anda.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-vcenter table-hover card-table">
                    <thead>
                        <tr>
                            <th>Mahasantri</th>
                            <th>Judul Risalah</th>
                            <th>Peran Anda</th>
                            <th>Progres Bimbingan</th>
                            <th>Rekomendasi Sidang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($santriBimbingan as $item)
                            @php
                                $isP1 = $item->pembimbing_1_id == $dosen->id;
                                $isP2 = $item->pembimbing_2_id == $dosen->id;
                                $accSemproSaya = $isP1 ? $item->acc_sempro_pembimbing_1 : $item->acc_sempro_pembimbing_2;
                                $accMunaqasyahSaya = $isP1 ? $item->acc_munaqasyah_pembimbing_1 : $item->acc_munaqasyah_pembimbing_2;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->mahasiswa->name ?? '-' }}</div>
                                    <div class="text-muted small">NIM: {{ $item->mahasiswa->numb_nim ?? '-' }}</div>
                                    <div class="text-muted small">{{ $item->mahasiswa->programStudi->nama_program_studi ?? '-' }}</div>
                                </td>
                                <td style="max-width: 320px;">
                                    <div class="fw-bold mb-1">{{ $item->judul }}</div>
                                    {!! $item->status_badge !!}
                                </td>
                                <td>
                                    @if($isP1)
                                        <span class="badge bg-purple-lt px-2 py-1"><i class="fas fa-star me-1"></i>Pembimbing I (Materi)</span>
                                    @elseif($isP2)
                                        <span class="badge bg-blue-lt px-2 py-1"><i class="fas fa-pen-nib me-1"></i>Pembimbing II (Metodologi)</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-teal">{{ $item->bimbingans->count() }} Konsultasi</span>
                                    @if($item->bimbingans->where('status', 'menunggu')->count() > 0)
                                        <div class="badge bg-danger mt-1">
                                            {{ $item->bimbingans->where('status', 'menunggu')->count() }} Menunggu Respon
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        <strong>Sempro:</strong>
                                        @if($accSemproSaya)
                                            <span class="text-success"><i class="fas fa-check-circle"></i> ACC</span>
                                        @else
                                            <span class="text-muted">Belum</span>
                                        @endif
                                    </div>
                                    <div class="small">
                                        <strong>Munaqasyah:</strong>
                                        @if($accMunaqasyahSaya)
                                            <span class="text-success"><i class="fas fa-check-circle"></i> ACC</span>
                                        @else
                                            <span class="text-muted">Belum</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#modalBimbinganDosen{{ $item->id }}">
                                        <i class="fas fa-comments me-1"></i>Kelola Bimbingan
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL KELOLA LOGBOOK & ACC SIDANG -->
                            <div class="modal fade" id="modalBimbinganDosen{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <div>
                                                <h5 class="modal-title fw-bold m-0">Riwayat Bimbingan: {{ $item->mahasiswa->name }}</h5>
                                                <div class="text-muted small">NIM: {{ $item->mahasiswa->numb_nim }} | {{ $item->judul }}</div>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <!-- ACC SIDANG BUTTONS -->
                                            <div class="p-3 border rounded-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                                <div>
                                                    <h5 class="fw-bold mb-1">Rekomendasi Kelayakan Sidang</h5>
                                                    <div class="text-muted small">Berikan persetujuan jika naskah santri sudah memenuhi standar ilmiah untuk diujikan.</div>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    @if(!$accSemproSaya)
                                                        <form action="{{ route('dosen.risalah.bimbingan.acc-sidang', $item->id) }}" method="POST" class="form-acc-sidang" data-title="Beri ACC Seminar Proposal?" data-text="Apakah Anda yakin proposal santri {{ $item->mahasiswa->name ?? '' }} sudah memenuhi standar kelayakan untuk diseminarkan?" data-confirm="Ya, Berikan ACC Sempro" data-color="#206bc4">
                                                            @csrf
                                                            <input type="hidden" name="jenis_sidang" value="sempro">
                                                            <button type="submit" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-check-circle me-1"></i>Beri ACC Sempro
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-success px-3 py-2"><i class="fas fa-check-double me-1"></i>Sempro Telah Di-ACC</span>
                                                    @endif

                                                    @if(!$accMunaqasyahSaya)
                                                        <form action="{{ route('dosen.risalah.bimbingan.acc-sidang', $item->id) }}" method="POST" class="form-acc-sidang" data-title="Beri ACC Sidang Munaqasyah?" data-text="Apakah Anda yakin naskah risalah santri {{ $item->mahasiswa->name ?? '' }} sudah selesai dibimbing dan siap diujikan di majelis munaqasyah?" data-confirm="Ya, Berikan ACC Munaqasyah" data-color="#0ca678">
                                                            @csrf
                                                            <input type="hidden" name="jenis_sidang" value="munaqasyah">
                                                            <button type="submit" class="btn btn-sm btn-teal">
                                                                <i class="fas fa-award me-1"></i>Beri ACC Munaqasyah
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="badge bg-teal px-3 py-2"><i class="fas fa-check-double me-1"></i>Munaqasyah Telah Di-ACC</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <h5 class="fw-bold mb-3">Daftar Konsultasi Logbook Santri</h5>
                                            @if($item->bimbingans->isEmpty())
                                                <div class="text-center py-4 text-muted">
                                                    <p class="mb-0">Santri belum menginputkan catatan logbook bimbingan.</p>
                                                </div>
                                            @else
                                                <div class="table-responsive">
                                                    <table class="table table-vcenter table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Tanggal</th>
                                                                <th>Tahap</th>
                                                                <th>Materi Dikonsultasikan</th>
                                                                <th>Draft Santri</th>
                                                                <th>Respon / Catatan Anda</th>
                                                                <th>Status</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($item->bimbingans as $b)
                                                                <tr>
                                                                    <td class="text-nowrap">{{ $b->tanggal_bimbingan ? $b->tanggal_bimbingan->format('d/m/Y') : '-' }}</td>
                                                                    <td><span class="badge bg-blue-lt">{{ $b->tahap_label }}</span></td>
                                                                    <td style="max-width: 250px;">{{ $b->uraian_materi }}</td>
                                                                    <td>
                                                                        @if($b->berkas_mahasiswa)
                                                                            <a href="{{ asset('storage/' . $b->berkas_mahasiswa) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                                <i class="fas fa-download me-1"></i>Unduh Draft
                                                                            </a>
                                                                        @else
                                                                            <span class="text-muted small">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td style="max-width: 250px;">
                                                                        {{ $b->catatan_dosen ?? 'Belum ada respon' }}
                                                                        @if($b->berkas_koreksi_dosen)
                                                                            <div class="mt-1">
                                                                                <a href="{{ asset('storage/' . $b->berkas_koreksi_dosen) }}" target="_blank" class="text-teal small">
                                                                                    <i class="fas fa-file-signature me-1"></i>File Coretan Dosen
                                                                                </a>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                    <td>{!! $b->status_badge !!}</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-sm btn-outline-teal text-nowrap" data-bs-toggle="collapse" data-bs-target="#formRespon{{ $b->id }}">
                                                                            <i class="fas fa-edit me-1"></i>Beri Respon
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr class="collapse" id="formRespon{{ $b->id }}">
                                                                    <td colspan="7" class="p-3" style="background: rgba(255, 255, 255, 0.04);">
                                                                        <form action="{{ route('dosen.risalah.bimbingan.respon', $b->id) }}" method="POST" enctype="multipart/form-data">
                                                                            @csrf
                                                                            <div class="row g-2">
                                                                                <div class="col-md-3">
                                                                                    <label class="form-label required fw-bold small">Status Konsultasi</label>
                                                                                    <select name="status" class="form-select form-select-sm" required>
                                                                                        <option value="disetujui" {{ $b->status === 'disetujui' ? 'selected' : '' }}>ACC / Lanjut Bab Berikutnya</option>
                                                                                        <option value="revisi" {{ $b->status === 'revisi' ? 'selected' : '' }}>Perlu Perbaikan / Revisi</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-5">
                                                                                    <label class="form-label required fw-bold small">Catatan & Arahan Koreksi</label>
                                                                                    <input type="text" name="catatan_dosen" class="form-control form-control-sm" placeholder="Tuliskan arahan perbaikan..." value="{{ $b->catatan_dosen }}" required>
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <label class="form-label fw-bold small">Unggah File Koreksi (PDF)</label>
                                                                                    <input type="file" name="berkas_koreksi" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                                                                                </div>
                                                                                <div class="col-md-1 d-flex align-items-end">
                                                                                    <button type="submit" class="btn btn-sm btn-teal w-100">Simpan</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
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
 
@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. SweetAlert2 Confirmation untuk ACC Sidang Dosen
    document.querySelectorAll('.form-acc-sidang').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const title = this.dataset.title || 'Konfirmasi ACC';
            const text = this.dataset.text || 'Apakah Anda yakin ingin menyetujui tahap ini?';
            const confirmBtnText = this.dataset.confirm || 'Ya, Setujui';
            const confirmBtnColor = this.dataset.color || '#206bc4';

            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmBtnColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmBtnText,
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // 2. Persistent Tab: Menjaga tab tetap aktif saat reload halaman
    const tabKey = 'activeTab_' + window.location.pathname;
    const triggerTabList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tab"], [data-bs-toggle="tabs"] a, .nav-tabs a'));
    
    function activateDosenTab(targetId) {
        if (!targetId) return;
        const activeTabTrigger = document.querySelector(`[href="${targetId}"], [data-bs-target="${targetId}"]`);
        if (activeTabTrigger) {
            triggerTabList.forEach(el => el.classList.remove('active'));
            activeTabTrigger.classList.add('active');

            document.querySelectorAll('.tab-content > .tab-pane').forEach(el => el.classList.remove('active', 'show'));
            const pane = document.querySelector(targetId);
            if (pane) pane.classList.add('active', 'show');

            if (window.bootstrap && window.bootstrap.Tab) {
                try {
                    bootstrap.Tab.getOrCreateInstance(activeTabTrigger).show();
                } catch (e) {}
            }
        }
    }

    const savedTab = window.location.hash || localStorage.getItem(tabKey);
    if (savedTab) {
        activateDosenTab(savedTab);
    }

    // Simpan tab yang diklik pengguna
    triggerTabList.forEach(triggerEl => {
        const saveDosenTab = function(event) {
            const targetId = triggerEl.getAttribute('href') || triggerEl.getAttribute('data-bs-target');
            if (targetId) {
                localStorage.setItem(tabKey, targetId);
                history.replaceState(null, null, targetId);
            }
        };
        triggerEl.addEventListener('click', saveDosenTab);
        triggerEl.addEventListener('shown.bs.tab', saveDosenTab);
    });
});
</script>
@endsection
