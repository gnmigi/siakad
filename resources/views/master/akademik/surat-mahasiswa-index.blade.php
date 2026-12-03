@extends('core-themes.core-backpage')

@section('custom-css')
<style>
    .surat-admin-card {
        border-radius: 12px;
    }

    /* Dark Mode Visibility Fixes */
    [data-bs-theme="dark"] .card-title,
    [data-bs-theme="dark"] .font-weight-medium,
    [data-bs-theme="dark"] .page-title,
    [data-bs-theme="dark"] .stat-number,
    [data-bs-theme="dark"] .text-dark {
        color: #f8fafc !important;
    }

    [data-bs-theme="dark"] .text-muted {
        color: #94a3b8 !important;
    }

    [data-bs-theme="dark"] .surat-nomor-badge {
        background-color: rgba(56, 189, 248, 0.15) !important;
        color: #38bdf8 !important;
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
    }

    [data-bs-theme="dark"] .surat-student-name {
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<div class="row row-deck row-cards mb-4">
    <div class="col-12">
        <div class="row row-cards">
            <!-- STAT 1: Total Surat -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-primary text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                        <path d="M9 17h6" />
                                        <path d="M9 13h6" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium stat-number text-body fw-bold">
                                    {{ \App\Models\Akademik\SuratMahasiswa::count() }} Surat
                                </div>
                                <div class="text-muted small">
                                    Total Surat Diterbitkan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STAT 2: Surat Aktif Kuliah -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-success text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 12l2 2l4 -4" />
                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium stat-number text-body fw-bold">
                                    {{ \App\Models\Akademik\SuratMahasiswa::where('jenis_surat', 'aktif_kuliah')->count() }} Dokumen
                                </div>
                                <div class="text-muted small">
                                    Surat Aktif Kuliah
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STAT 3: Mahasiswa Terlayani -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="bg-info text-white avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium stat-number text-body fw-bold">
                                    {{ \App\Models\Akademik\SuratMahasiswa::distinct('mahasiswa_id')->count('mahasiswa_id') }} Mahasiswa
                                </div>
                                <div class="text-muted small">
                                    Mahasiswa Terlayani Mandiri
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card surat-admin-card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title fw-bold mb-0">Arsip Penerbitan Surat Mahasiswa</h3>
            <p class="text-muted small mb-0">Daftar surat resmi yang diterbitkan secara digital melalui portal mahasiswa</p>
        </div>
        <div id="filter-spinner" class="d-none">
            <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
            <span class="text-muted small ms-1">Menyaring data...</span>
        </div>
    </div>

    <!-- Filter Bar Realtime AJAX -->
    <div class="card-body border-bottom py-3">
        <form id="surat-filter-form" action="{{ route('akademik.surat-mahasiswa-render') }}" method="GET" class="row g-2 align-items-end">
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
            <div class="col-12 col-sm-6 col-md-2">
                <label class="form-label small text-muted mb-1">Tahun Akademik</label>
                <select name="tahun_akademik_id" id="filter-taka" class="form-select form-select-sm">
                    <option value="">Semua Tahun Akademik</option>
                    @foreach($tahunAkademiks as $ta)
                        <option value="{{ $ta->id }}" {{ ($selectedTaka ?? '') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->name }} ({{ $ta->type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Keperluan -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small text-muted mb-1">Keperluan Penggunaan</label>
                <select name="keperluan" id="filter-keperluan" class="form-select form-select-sm">
                    <option value="">Semua Keperluan</option>
                    <option value="Tunjangan Gaji" {{ str_contains($selectedKeperluan ?? '', 'Tunjangan') ? 'selected' : '' }}>Tunjangan Gaji Orang Tua</option>
                    <option value="BPJS" {{ str_contains($selectedKeperluan ?? '', 'BPJS') ? 'selected' : '' }}>BPJS Kesehatan & Asuransi</option>
                    <option value="Beasiswa" {{ str_contains($selectedKeperluan ?? '', 'Beasiswa') ? 'selected' : '' }}>Syarat Pendaftaran Beasiswa</option>
                    <option value="Magang" {{ str_contains($selectedKeperluan ?? '', 'Magang') ? 'selected' : '' }}>Syarat Magang / Praktik Kerja</option>
                    <option value="Paspor" {{ str_contains($selectedKeperluan ?? '', 'Paspor') ? 'selected' : '' }}>Pembuatan / Perpanjangan Paspor</option>
                </select>
            </div>

            <!-- Input Pencarian -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small text-muted mb-1">Pencarian</label>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="10" r="7" />
                            <line x1="21" y1="21" x2="15" y2="15" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="filter-search" class="form-control form-control-sm" placeholder="Ketik NIM, Nama, No Surat..." value="{{ $search }}" autocomplete="off">
                </div>
            </div>

            <!-- Tombol Reset Filter -->
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-secondary w-100" title="Reset Semua Filter">
                    Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Container Tabel Realtime AJAX -->
    <div id="surat-table-container">
        @include('master.akademik.surat-mahasiswa-table')
    </div>
</div>

<script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('surat-filter-form');
    const tableContainer = document.getElementById('surat-table-container');
    const spinner = document.getElementById('filter-spinner');
    const filterUrl = "{{ route('akademik.surat-mahasiswa-render') }}";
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

    // Event listener ganti dropdown prodi, taka, keperluan
    ['filter-prodi', 'filter-taka', 'filter-keperluan'].forEach(id => {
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

    // Cegah full-page submit saat tekan Enter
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
            document.getElementById('filter-prodi').value = '';
            document.getElementById('filter-taka').value = '';
            document.getElementById('filter-keperluan').value = '';
            document.getElementById('filter-search').value = '';
            applyFilter();
        });
    }

    // Real-time pagination click via event delegation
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
});
</script>
@endsection
