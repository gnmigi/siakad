@extends('core-themes.core-backpage')

@section('custom-css')
    <style>
        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            border-radius: 10px;
        }

        .card-header {
            background: none;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.25rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-card h3 {
            color: white;
            margin-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
        }

        .badge {
            padding: 0.45em 0.7em;
            font-weight: 500;
        }

        .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #000 !important;
        }

        .badge.bg-info {
            background-color: #0dcaf0 !important;
            color: #000 !important;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid rgba(0,0,0,0.12);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        /* Modern Pill Pagination */
        .pagination {
            margin: 0 !important;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pagination .page-item .page-link {
            border-radius: 6px !important;
            padding: 0.35rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid #dee2e6;
            background-color: #ffffff;
            color: #206bc4;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            transition: all 0.15s ease;
        }

        .pagination .page-item.active .page-link {
            background-color: #206bc4 !important;
            border-color: #206bc4 !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        .pagination .page-item.disabled .page-link {
            color: #adb5bd !important;
            background-color: transparent !important;
            border-color: #dee2e6 !important;
            opacity: 0.6;
        }

        /* Dark Mode Pagination overrides */
        [data-bs-theme="dark"] .pagination .page-item .page-link,
        .theme-dark .pagination .page-item .page-link,
        body[data-bs-theme="dark"] .pagination .page-item .page-link {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .pagination .page-item.active .page-link,
        .theme-dark .pagination .page-item.active .page-link,
        body[data-bs-theme="dark"] .pagination .page-item.active .page-link {
            background-color: #206bc4 !important;
            border-color: #206bc4 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .pagination .page-item.disabled .page-link,
        .theme-dark .pagination .page-item.disabled .page-link,
        body[data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
            background-color: #0f172a !important;
            border-color: #1e293b !important;
            color: #475569 !important;
            opacity: 0.5;
        }

        /* Perfect circular images for profile photos */
        .profile-image {
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 2px solid #e9ecef;
        }

        .profile-image-small {
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 2px solid #e9ecef;
        }

        .hover-bg-dosen:hover {
            background-color: rgba(67, 94, 190, 0.06);
        }

        /* Dark Mode Overrides */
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
        html[data-bs-theme="dark"] .card-footer,
        [data-bs-theme="dark"] .card-footer {
            background-color: #1c273c !important;
            border-top-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-bs-theme="dark"] .modal-content,
        [data-bs-theme="dark"] .modal-content {
            background-color: #131b29 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #f1f5f9 !important;
        }
        html[data-bs-theme="dark"] .table,
        [data-bs-theme="dark"] .table {
            color: #f1f5f9 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-bs-theme="dark"] .table th,
        [data-bs-theme="dark"] .table th {
            background-color: #1a2333 !important;
            color: #94a3b8 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-bs-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-select,
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #101623 !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            color: #f8fafc !important;
        }
        html[data-bs-theme="dark"] .pagination .page-link,
        [data-bs-theme="dark"] .pagination .page-link {
            background-color: #101623 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #cbd5e1 !important;
        }
        html[data-bs-theme="dark"] .pagination .page-item.active .page-link,
        [data-bs-theme="dark"] .pagination .page-item.active .page-link {
            background-color: #206bc4 !important;
            border-color: #206bc4 !important;
            color: #fff !important;
        }
        html[data-bs-theme="dark"] .border,
        [data-bs-theme="dark"] .border,
        html[data-bs-theme="dark"] .border-bottom,
        [data-bs-theme="dark"] .border-bottom {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        html[data-bs-theme="dark"] .hover-bg-dosen:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <!-- Statistics -->
        <div class="col-12 mb-4">
            <div class="stats-card shadow-sm">
                <h3><i class="fas fa-chalkboard-teacher me-2"></i>Statistik Dosen Penasehat</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number">{{ $stats['total_mahasiswa'] }}</span>
                        <span class="stat-label">Total Mahasiswa</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $stats['mahasiswa_dengan_penasehat'] }}</span>
                        <span class="stat-label">Dengan Penasehat</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $stats['mahasiswa_tanpa_penasehat'] }}</span>
                        <span class="stat-label">Tanpa Penasehat</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">{{ $stats['total_dosen_penasehat'] }}</span>
                        <span class="stat-label">Dosen Penasehat</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $pages }}</h4>
                        <p class="text-muted small mb-0">Kelola dan plotting penugasan dosen penasehat akademik untuk mahasantri</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-teal fw-bold" data-bs-toggle="modal" data-bs-target="#autoDistributeModal">
                            <i class="fas fa-random me-1"></i>Distribusi Otomatis (Plot Merata)
                        </button>
                        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#bulkAssignModal">
                            <i class="fas fa-users me-1"></i>Penugasan Massal
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Toolbar (Prodi, Semester, Kelas, Status, Search) -->
                    <div class="row g-2 mb-3 align-items-end">
                        <div class="col-12 col-md-3 col-sm-6">
                            <label class="form-label small fw-bold text-muted mb-1">Program Studi</label>
                            <select class="form-select" id="filterProdi">
                                <option value="">Semua Program Studi</option>
                                @foreach($prodis as $prodi)
                                    <option value="{{ $prodi->id }}" {{ ($current_filters['prodi_id'] ?? '') == $prodi->id ? 'selected' : '' }}>
                                        {{ $prodi->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2 col-sm-6">
                            <label class="form-label small fw-bold text-muted mb-1">Semester</label>
                            <select class="form-select" id="filterSemester">
                                <option value="">Semua Semester</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem }}" {{ ($current_filters['semester'] ?? '') == $sem ? 'selected' : '' }}>
                                        Semester {{ $sem }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2 col-sm-6">
                            <label class="form-label small fw-bold text-muted mb-1">Kelas</label>
                            <select class="form-select" id="filterKelas">
                                <option value="">Semua Kelas</option>
                                @foreach($kelasList as $k)
                                    <option value="{{ $k->id }}" {{ ($current_filters['kelas_id'] ?? '') == $k->id ? 'selected' : '' }}>
                                        {{ $k->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-2 col-sm-6">
                            <label class="form-label small fw-bold text-muted mb-1">Status Penasehat</label>
                            <select class="form-select" id="filterStatus">
                                <option value="">Semua Status</option>
                                <option value="dengan_penasehat" {{ ($current_filters['status'] ?? '') === 'dengan_penasehat' ? 'selected' : '' }}>Dengan Penasehat</option>
                                <option value="tanpa_penasehat" {{ ($current_filters['status'] ?? '') === 'tanpa_penasehat' ? 'selected' : '' }}>Tanpa Penasehat</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 col-sm-12 d-flex gap-1">
                            <div class="flex-grow-1">
                                <label class="form-label small fw-bold text-muted mb-1">Pencarian Mahasantri</label>
                                <div class="input-icon">
                                    <span class="input-icon-addon"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="searchMahasiswa" placeholder="Cari nama atau NIM..." value="{{ $current_filters['search'] ?? '' }}" autocomplete="off">
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-bold text-muted mb-1 d-block">&nbsp;</label>
                                <button type="button" id="btnResetFilter" class="btn btn-outline-secondary" title="Reset Semua Filter">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div id="loadingIndicator" class="text-center py-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted small">Memfilter data mahasantri...</p>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-vcenter">
                            <thead>
                                <tr>
                                    <th width="4%">
                                        <input type="checkbox" id="selectAll" class="form-check-input" title="Pilih Semua di Halaman Ini">
                                    </th>
                                    <th>Mahasiswa</th>
                                    <th>Program Studi</th>
                                    <th>Semester</th>
                                    <th>Kelas</th>
                                    <th>Dosen Penasehat</th>
                                    <th width="14%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="mahasiswaTableBody">
                                @include('master.akademik.partials.dosen-penasehat-table', ['mahasiswa' => $mahasiswa, 'spref' => $spref])
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Clean Card Footer with flex pagination (resolves overlapping pagination in screenshot) -->
                <div class="card-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3 border-top">
                    <div id="resultsInfo" class="text-muted small">
                        Menampilkan {{ $mahasiswa->firstItem() ?? 0 }} sampai {{ $mahasiswa->lastItem() ?? 0 }} dari {{ $mahasiswa->total() }} mahasiswa
                    </div>
                    <div id="paginationContainer">
                        {{ $mahasiswa->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Distribusi Otomatis (Plot Merata & Berkeadilan) -->
    <div class="modal fade" id="autoDistributeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-random me-2"></i>Distribusi Otomatis Dosen Penasehat (Plot Merata)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route($spref . 'akademik.dosen-penasehat-auto-distribute') }}" method="POST" id="autoDistributeForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="alert alert-info border-0 shadow-sm mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-balance-scale fa-lg me-2 text-info"></i>
                                <strong class="fs-6">Sistem Pembagian Merata & Berkeadilan (Fair Round-Robin)</strong>
                            </div>
                            <small class="d-block text-muted">
                                Mahasantri target akan dibagikan secara acak dan seimbang ke dosen-dosen terpilih. Jatah mahasantri per dosen dijamin sama (selisih antar dosen maksimal 1 orang).
                            </small>
                        </div>

                        <!-- 1. Target Mahasiswa -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">1. Tentukan Target Mahasantri:</label>
                            <div class="d-flex flex-column gap-2">
                                <label class="p-3 border rounded-3 cursor-pointer mb-0 d-flex align-items-start gap-3">
                                    <input class="form-check-input mt-1 auto-dist-target flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" type="radio" name="target_mode" value="tanpa_penasehat" checked>
                                    <div>
                                        <strong class="d-block mb-1">Hanya Mahasantri yang Belum Memiliki Penasehat</strong>
                                        <div class="text-muted small">Membagi mahasantri yang belum ditugaskan penasehat (Sesuai filter aktif prodi/semester/kelas saat ini).</div>
                                    </div>
                                </label>
                                <label class="p-3 border rounded-3 cursor-pointer mb-0 d-flex align-items-start gap-3" id="labelTargetSelected">
                                    <input class="form-check-input mt-1 auto-dist-target flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" type="radio" name="target_mode" value="selected" id="radioTargetSelected">
                                    <div>
                                        <strong class="d-block mb-1">Hanya Mahasantri Terpilih dari Checkbox Tabel (<span id="countSelectedBadge">0</span> dipilih)</strong>
                                        <div class="text-muted small" id="targetSelectedHint">Gunakan centang checkbox pada tabel jika ingin memilih mahasantri tertentu secara manual.</div>
                                    </div>
                                </label>
                                <label class="p-3 border rounded-3 cursor-pointer mb-0 d-flex align-items-start gap-3">
                                    <input class="form-check-input mt-1 auto-dist-target flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" type="radio" name="target_mode" value="filtered">
                                    <div>
                                        <strong class="d-block mb-1">Seluruh Mahasantri Sesuai Kriteria Filter Aktif</strong>
                                        <div class="text-muted small">Membagi ulang seluruh mahasantri yang masuk dalam filter saat ini (termasuk yang sudah ada penasehat).</div>
                                    </div>
                                </label>
                            </div>
                            <!-- Hidden inputs for selected mahasiswa and active filters -->
                            <div id="autoDistSelectedStudents"></div>
                            <input type="hidden" name="prodi_id" id="autoDistProdi">
                            <input type="hidden" name="semester" id="autoDistSemester">
                            <input type="hidden" name="kelas_id" id="autoDistKelas">
                            <input type="hidden" name="status" id="autoDistStatus">
                        </div>

                        <!-- 2. Pilih Dosen yang Berhak -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">2. Pilih Dosen yang Berhak / Ditugaskan:</label>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="btnSelectAllDosen">Pilih Semua</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnUnselectAllDosen">Hapus Pilihan</button>
                                </div>
                            </div>
                            <div class="border rounded p-2 overflow-auto" style="max-height: 220px;" id="dosenCheckboxList">
                                @foreach($dosens as $d)
                                    <label class="p-2 rounded-3 d-flex align-items-center justify-content-between border mb-1 cursor-pointer hover-bg-dosen">
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="checkbox" name="dosen_ids[]" value="{{ $d->id }}" class="form-check-input dosen-dist-check flex-shrink-0" style="position: static; margin: 0; width: 1.25rem; height: 1.25rem; cursor: pointer;" checked>
                                            <div>
                                                <div class="fw-bold">{{ $d->name }}</div>
                                                <div class="text-muted small">NIDN/NIP: {{ $d->nidn ?? $d->nip ?? '-' }}</div>
                                            </div>
                                        </div>
                                        <span class="badge bg-secondary-lt">
                                            <i class="fas fa-users me-1"></i>{{ $d->total_mahasiswa_bimbingan }} mhs aktif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-check-circle text-success me-1"></i><span id="selectedDosenCount">{{ $dosens->count() }}</span> dosen dipilih untuk menerima kuota bimbingan.
                            </small>
                        </div>

                        <!-- 3. Metode Distribusi -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">3. Metode Pengacakan:</label>
                            <div class="d-flex gap-4">
                                <label class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="distribution_method" value="random" checked>
                                    <span class="form-check-label"><strong>Acak Proporsional (Random Round-Robin)</strong></span>
                                </label>
                                <label class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="distribution_method" value="sequential">
                                    <span class="form-check-label">Urut Sesuai NIM / Nama</span>
                                </label>
                            </div>
                        </div>

                        <!-- Live Estimation Banner -->
                        <div class="alert alert-success border-0 py-2 px-3 mb-0" id="distributionEstimateBanner">
                            <i class="fas fa-calculator me-1"></i>
                            <span id="distributionEstimateText">Estimasi: Jatah bimbingan akan dibagi rata kepada dosen-dosen yang dicentang.</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal fw-bold" id="btnSubmitAutoDist">
                            <i class="fas fa-play me-1"></i>Jalankan Plotting Merata
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assign Modal (Single) -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tugaskan Dosen Penasehat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route($spref . 'akademik.dosen-penasehat-assign') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <input type="hidden" name="mahasiswa_id" id="assignMahasiswaId">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mahasiswa</label>
                            <input type="text" class="form-control" id="assignMahasiswaName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Dosen Penasehat <span class="text-danger">*</span></label>
                            <select class="form-select" name="dosen_id" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosens as $dosen)
                                    <option value="{{ $dosen->id }}">
                                        {{ $dosen->name }} ({{ $dosen->nidn ?? $dosen->nip }})
                                        - {{ $dosen->total_mahasiswa_bimbingan }} mahasiswa
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold">Tugaskan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Remove Modal -->
    <div class="modal fade" id="removeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold">Hapus Dosen Penasehat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route($spref . 'akademik.dosen-penasehat-remove') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <input type="hidden" name="mahasiswa_id" id="removeMahasiswaId">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus dosen penasehat untuk mahasiswa <strong id="removeMahasiswaName"></strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-bold">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Assign Modal (Single Dosen for Selected Students) -->
    <div class="modal fade" id="bulkAssignModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Penugasan Massal Dosen Penasehat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route($spref . 'akademik.dosen-penasehat-bulk-assign') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Dosen Penasehat <span class="text-danger">*</span></label>
                            <select class="form-select" name="dosen_id" required>
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosens as $dosen)
                                    <option value="{{ $dosen->id }}">
                                        {{ $dosen->name }} ({{ $dosen->nidn ?? $dosen->nip }})
                                        - {{ $dosen->total_mahasiswa_bimbingan }} mahasiswa
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="alert alert-info border-0 py-2 px-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih mahasiswa di tabel dengan mencentang checkbox, kemudian pilih dosen penasehat untuk ditugaskan secara massal.
                        </div>
                        <div id="selectedStudents"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold" id="bulkAssignBtn" disabled>Tugaskan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>

    <script>
        let searchTimeout;
        const searchUrl = "{{ route($spref . 'akademik.dosen-penasehat-search') }}";

        $(document).ready(function() {
            // Select All functionality
            $(document).on('change', '#selectAll', function() {
                $('.mahasiswa-checkbox').prop('checked', $(this).prop('checked'));
                syncSelectedStudents();
            });

            $(document).on('change', '.mahasiswa-checkbox', function() {
                syncSelectedStudents();
                
                const totalCheckboxes = $('.mahasiswa-checkbox').length;
                const checkedCheckboxes = $('.mahasiswa-checkbox:checked').length;
                $('#selectAll').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
            });

            // Real-time AJAX filter triggers
            $('#filterProdi, #filterSemester, #filterKelas, #filterStatus').change(function() {
                performAjaxSearch();
            });

            $('#searchMahasiswa').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    performAjaxSearch();
                }, 300);
            });

            // Tombol Reset Filter
            $('#btnResetFilter').on('click', function() {
                $('#filterProdi').val('');
                $('#filterSemester').val('');
                $('#filterKelas').val('');
                $('#filterStatus').val('');
                $('#searchMahasiswa').val('');
                performAjaxSearch();
            });

            // Handle pagination clicks via event delegation
            $(document).on('click', '#paginationContainer .pagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                if (url) {
                    performAjaxSearch(url);
                }
            });

            // Auto Distribute: Pilih Semua / Hapus Semua Dosen
            $('#btnSelectAllDosen').on('click', function() {
                $('.dosen-dist-check').prop('checked', true);
                updateDosenDistCount();
            });

            $('#btnUnselectAllDosen').on('click', function() {
                $('.dosen-dist-check').prop('checked', false);
                updateDosenDistCount();
            });

            $(document).on('change', '.dosen-dist-check', function() {
                updateDosenDistCount();
            });

            // Sinkronkan filter aktif ke form auto-distribusi sebelum modal dibuka
            $('#autoDistributeModal').on('show.bs.modal', function() {
                $('#autoDistProdi').val($('#filterProdi').val());
                $('#autoDistSemester').val($('#filterSemester').val());
                $('#autoDistKelas').val($('#filterKelas').val());
                $('#autoDistStatus').val($('#filterStatus').val());
                updateDosenDistCount();
            });
        });

        function performAjaxSearch(url = null) {
            const fetchUrl = url || "{{ route($spref . 'akademik.dosen-penasehat-search') }}";
            const prodiFilter = $('#filterProdi').val();
            const semesterFilter = $('#filterSemester').val();
            const kelasFilter = $('#filterKelas').val();
            const statusFilter = $('#filterStatus').val();
            const searchText = $('#searchMahasiswa').val();

            $('#loadingIndicator').show();
            $('#mahasiswaTableBody').hide();

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                data: {
                    prodi_id: prodiFilter,
                    semester: semesterFilter,
                    kelas_id: kelasFilter,
                    status: statusFilter,
                    search: searchText
                },
                success: function(response) {
                    if (response.success) {
                        $('#mahasiswaTableBody').html(response.html).show();
                        $('#paginationContainer').html(response.pagination);
                        $('#resultsInfo').text(response.showing);
                        
                        $('#selectAll').prop('checked', false);
                        syncSelectedStudents();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Terjadi kesalahan saat mencari data'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat mencari data. Silakan coba lagi.'
                    });
                },
                complete: function() {
                    $('#loadingIndicator').hide();
                }
            });
        }

        function assignAdvisor(mahasiswaId, mahasiswaName) {
            $('#assignMahasiswaId').val(mahasiswaId);
            $('#assignMahasiswaName').val(mahasiswaName);
            $('#assignModal').modal('show');
        }

        function changeAdvisor(mahasiswaId, mahasiswaName, currentDosenId) {
            $('#assignMahasiswaId').val(mahasiswaId);
            $('#assignMahasiswaName').val(mahasiswaName);
            $('select[name="dosen_id"]').val(currentDosenId);
            $('#assignModal').modal('show');
        }

        function removeAdvisor(mahasiswaId, mahasiswaName) {
            $('#removeMahasiswaId').val(mahasiswaId);
            $('#removeMahasiswaName').text(mahasiswaName);
            $('#removeModal').modal('show');
        }

        function syncSelectedStudents() {
            const checkedBoxes = $('.mahasiswa-checkbox:checked');
            const count = checkedBoxes.length;

            // 1. Update bulk assign modal
            const bulkAssignBtn = $('#bulkAssignBtn');
            const selectedStudents = $('#selectedStudents');
            
            if (count > 0) {
                bulkAssignBtn.prop('disabled', false);
                selectedStudents.empty();
                checkedBoxes.each(function() {
                    selectedStudents.append(`<input type="hidden" name="mahasiswa_ids[]" value="${$(this).val()}">`);
                });
                selectedStudents.append(`<p class="mt-2 text-primary fw-bold"><i class="fas fa-check-circle me-1"></i>${count} mahasiswa terpilih untuk ditugaskan massal.</p>`);
            } else {
                bulkAssignBtn.prop('disabled', true);
                selectedStudents.empty();
            }

            // 2. Update auto distribute modal
            const autoDistSelected = $('#autoDistSelectedStudents');
            const countBadge = $('#countSelectedBadge');
            const radioSelected = $('#radioTargetSelected');
            
            countBadge.text(count);
            autoDistSelected.empty();
            
            if (count > 0) {
                checkedBoxes.each(function() {
                    autoDistSelected.append(`<input type="hidden" name="mahasiswa_ids[]" value="${$(this).val()}">`);
                });
                radioSelected.prop('disabled', false);
                $('#targetSelectedHint').text(`${count} mahasiswa saat ini terpilih dari tabel.`);
            } else {
                radioSelected.prop('disabled', true);
                if (radioSelected.is(':checked')) {
                    $('input[name="target_mode"][value="tanpa_penasehat"]').prop('checked', true);
                }
                $('#targetSelectedHint').text('Centang mahasiswa pada tabel untuk mengaktifkan opsi ini.');
            }

            updateDosenDistCount();
        }

        function updateDosenDistCount() {
            const checkedDosen = $('.dosen-dist-check:checked').length;
            $('#selectedDosenCount').text(checkedDosen);

            const submitBtn = $('#btnSubmitAutoDist');
            if (checkedDosen === 0) {
                submitBtn.prop('disabled', true);
                $('#distributionEstimateText').text('Pilih minimal 1 dosen untuk menjalankan distribusi otomatis.');
            } else {
                submitBtn.prop('disabled', false);
                $('#distributionEstimateText').text(`Terpilih ${checkedDosen} dosen untuk menerima kuota mahasiswa secara adil & berimbang.`);
            }
        }
    </script>
@endsection
