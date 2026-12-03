@extends('core-themes.core-backpage')

@section('custom-css')
<style>
    .cuti-admin-card {
        border-radius: 12px;
        border: 1px solid var(--tblr-border-color, #e2e8f0);
    }
    .stat-number {
        font-size: 1.5rem;
        letter-spacing: -0.02em;
    }
    [data-bs-theme="dark"] .cuti-admin-card {
        border-color: rgba(255, 255, 255, 0.1) !important;
        background-color: var(--tblr-bg-surface) !important;
    }
    [data-bs-theme="dark"] .stat-card-highlight {
        background-color: rgba(255, 255, 255, 0.03) !important;
    }
</style>
@endsection

@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row align-items-center">
        <div class="col">
            <div class="page-pretitle text-muted">Pelayanan & Administrasi Akademik</div>
            <h2 class="page-title fw-bold">Manajemen Cuti Akademik Mahasantri</h2>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-primary-lt px-3 py-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M13 21h-7a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" />
                    <path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" />
                    <path d="M17 17v5" /><path d="M21 17v5" />
                </svg>
                BAAK / Akademik
            </span>
        </div>
    </div>
</div>

<!-- STATISTIK RINGKASAN -->
<div class="row row-cards mb-4">
    <!-- STAT 1: Menunggu Verifikasi -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm shadow-sm stat-card-highlight">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-warning text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" /><polyline points="12 7 12 12 15 15" />
                            </svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium stat-number text-body fw-bold">
                            {{ $countPending }} Permohonan
                        </div>
                        <div class="text-muted small">
                            Menunggu Verifikasi BAAK
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STAT 2: Disetujui -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm shadow-sm stat-card-highlight">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-success text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium stat-number text-body fw-bold">
                            {{ $countDisetujui }} Cuti
                        </div>
                        <div class="text-muted small">
                            Telah Diterbitkan SK Resmi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STAT 3: Ditolak -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm shadow-sm stat-card-highlight">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-danger text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium stat-number text-body fw-bold">
                            {{ $countDitolak }} Permohonan
                        </div>
                        <div class="text-muted small">
                            Ditolak / Belum Memenuhi Syarat
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STAT 4: Total Pengajuan -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm shadow-sm stat-card-highlight">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-primary text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            </svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium stat-number text-body fw-bold">
                            {{ $cutis->total() }} Total
                        </div>
                        <div class="text-muted small">
                            Seluruh Arsip Permohonan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card cuti-admin-card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title fw-bold mb-0">Daftar Pengajuan Cuti Akademik</h3>
            <p class="text-muted small mb-0">Kelola persetujuan, penolakan, dan penerbitan Surat Keputusan (SK) Cuti Mahasantri</p>
        </div>
        <div id="filter-spinner" class="d-none">
            <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
            <span class="text-muted small ms-1">Menyaring data...</span>
        </div>
    </div>

    <!-- Filter Bar Realtime AJAX -->
    <div class="card-body border-bottom py-3">
        <form id="cuti-filter-form" action="{{ route('akademik.cuti-mahasiswa-render') }}" method="GET" class="row g-2 align-items-end">
            <!-- Filter Status -->
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small text-muted mb-1">Status Cuti</label>
                <select name="status" id="filter-status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>⏳ Menunggu Verifikasi</option>
                    <option value="disetujui" {{ ($status ?? '') == 'disetujui' ? 'selected' : '' }}>✓ Disetujui</option>
                    <option value="ditolak" {{ ($status ?? '') == 'ditolak' ? 'selected' : '' }}>✕ Ditolak</option>
                    <option value="dibatalkan" {{ ($status ?? '') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan Mahasantri</option>
                </select>
            </div>

            <!-- Filter Program Studi -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small text-muted mb-1">Program Studi</label>
                <select name="prodi_id" id="filter-prodi" class="form-select form-select-sm">
                    <option value="">Semua Program Studi</option>
                    @foreach($prodis as $p)
                        <option value="{{ $p->id }}" {{ ($selectedProdi ?? '') == $p->id ? 'selected' : '' }}>
                            {{ $p->title }} - {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tahun Akademik -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small text-muted mb-1">Tahun Akademik</label>
                <select name="tahun_akademik_id" id="filter-taka" class="form-select form-select-sm">
                    <option value="">Semua Tahun Akademik</option>
                    @foreach($tahunAkademiks as $ta)
                        <option value="{{ $ta->id }}" {{ ($selectedTaka ?? '') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->name }} ({{ $ta->semester ?? $ta->type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Input Pencarian -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small text-muted mb-1">Pencarian</label>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="filter-search" class="form-control form-control-sm" placeholder="Ketik Nama, NIM, No SK..." value="{{ $search }}" autocomplete="off">
                </div>
            </div>

            <!-- Tombol Reset Filter -->
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
                    Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Container Tabel Realtime AJAX -->
    <div id="cuti-table-container">
        @include('master.akademik.cuti-mahasiswa-table')
    </div>
</div>

<!-- MODAL PERSETUJUAN CUTI -->
<div class="modal fade" id="modal-setujui-cuti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-setujui-cuti" method="POST" action="">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                        Persetujuan Cuti Akademik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 mb-3">
                        Apakah Anda yakin ingin menyetujui permohonan cuti untuk:
                        <div class="fw-bold mt-1" id="approve-student-name">-</div>
                        <div class="small text-muted" id="approve-student-info">-</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Admin / Dispensasi (Opsional)</label>
                        <input type="text" name="catatan_admin" class="form-control" placeholder="Contoh: Disetujui resmi untuk 1 semester.">
                        <small class="form-hint text-muted">Nomor SK resmi akan digenerate otomatis beserta QR Code keabsahan.</small>
                    </div>
                    <div class="text-muted small">
                        <strong>Konsekuensi Persetujuan:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Tagihan SPP semester berjalan yang belum terbayar akan dibatalkan otomatis.</li>
                            <li>Akses pengisian KRS mahasiswa bersangkutan dinonaktifkan untuk semester cuti ini.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success fw-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                        Setujui & Terbitkan SK
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PENOLAKAN CUTI -->
<div class="modal fade" id="modal-tolak-cuti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-tolak-cuti" method="POST" action="">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                        Penolakan Cuti Akademik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning py-2 mb-3">
                        Menolak permohonan cuti untuk mahasantri:
                        <div class="fw-bold mt-1" id="reject-student-name">-</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required fw-semibold">Alasan Penolakan</label>
                        <textarea name="catatan_admin" rows="3" class="form-control" placeholder="Jelaskan alasan mengapa permohonan cuti ini tidak dapat disetujui..." required></textarea>
                        <small class="form-hint">Alasan ini akan dapat dilihat langsung oleh mahasantri bersangkutan pada riwayat portalnya.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">
                        Tolak Permohonan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('cuti-filter-form');
    const tableContainer = document.getElementById('cuti-table-container');
    const spinner = document.getElementById('filter-spinner');
    const filterUrl = "{{ route('akademik.cuti-mahasiswa-render') }}";
    let searchDebounce = null;

    function applyFilter(targetUrl = null) {
        if (!filterForm || !tableContainer) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        const fetchUrl = targetUrl ? targetUrl : (filterUrl + '?' + params.toString());

        if (spinner) spinner.classList.remove('d-none');
        tableContainer.style.opacity = '0.35';
        tableContainer.style.pointerEvents = 'none';

        fetch(fetchUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal memuat data dari server');
            return response.text();
        })
        .then(html => {
            tableContainer.innerHTML = html;
            window.history.replaceState(null, '', fetchUrl);
        })
        .catch(err => {
            console.error('Filter AJAX error:', err);
        })
        .finally(() => {
            tableContainer.style.opacity = '1';
            tableContainer.style.pointerEvents = 'auto';
            if (spinner) spinner.classList.add('d-none');
        });
    }

    // Event listener ganti dropdown status, prodi, taka
    ['filter-status', 'filter-prodi', 'filter-taka'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                applyFilter();
            });
        }
    });

    // Event listener live search input (debounce 300ms)
    const searchInput = document.getElementById('filter-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(function() {
                applyFilter();
            }, 300);
        });
    }

    // Cegah submit bawaan form
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilter();
        });
    }

    // Tombol Reset Filter
    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('filter-status').value = '';
            document.getElementById('filter-prodi').value = '';
            document.getElementById('filter-taka').value = '';
            document.getElementById('filter-search').value = '';
            applyFilter();
        });
    }

    // Real-time pagination click
    tableContainer.addEventListener('click', function(e) {
        const link = e.target.closest('.pagination a');
        if (link && link.href) {
            e.preventDefault();
            applyFilter(link.href);
            window.scrollTo({
                top: tableContainer.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });

    // Modal Trigger: Setujui Cuti (Event Delegation)
    document.addEventListener('click', function(e) {
        const btnApprove = e.target.closest('.btn-approve-cuti');
        if (btnApprove) {
            const id = btnApprove.dataset.id;
            const nama = btnApprove.dataset.nama;
            const nim = btnApprove.dataset.nim;
            const sem = btnApprove.dataset.semester;

            document.getElementById('approve-student-name').innerText = nama;
            document.getElementById('approve-student-info').innerText = 'NIM: ' + nim + ' | Semester ' + sem;

            const form = document.getElementById('form-setujui-cuti');
            form.action = "{{ url('panel/akademik/cuti-mahasiswa') }}/" + id + "/setujui";

            const modal = new bootstrap.Modal(document.getElementById('modal-setujui-cuti'));
            modal.show();
        }

        const btnReject = e.target.closest('.btn-reject-cuti');
        if (btnReject) {
            const id = btnReject.dataset.id;
            const nama = btnReject.dataset.nama;

            document.getElementById('reject-student-name').innerText = nama;

            const form = document.getElementById('form-tolak-cuti');
            form.action = "{{ url('panel/akademik/cuti-mahasiswa') }}/" + id + "/tolak";

            const modal = new bootstrap.Modal(document.getElementById('modal-tolak-cuti'));
            modal.show();
        }
    });
});
</script>
@endsection
