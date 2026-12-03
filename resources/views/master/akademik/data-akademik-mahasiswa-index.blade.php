@extends('core-themes.core-backpage')

@section('custom-css')
    <link rel="stylesheet" href="{{ asset('dist/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <style>
        /* Stats cards */
        .bg-light-primary {
            background-color: rgba(67, 94, 190, 0.1);
        }
        
        .bg-light-success {
            background-color: rgba(40, 167, 69, 0.1);
        }
        
        .bg-light-warning {
            background-color: rgba(255, 193, 7, 0.1);
        }
        
        .bg-light-info {
            background-color: rgba(23, 162, 184, 0.1);
        }

        /* Card styling */
        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            border-radius: 10px;
        }

        .card-header {
            background: none;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Table styling */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-top: none;
            border-bottom: 2px solid rgba(0,0,0,0.05);
            font-weight: 600;
            color: #6c757d;
            padding-top: 1rem;
            padding-bottom: 0.75rem;
            text-align: left;
        }

        .table td {
            vertical-align: middle;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            text-align: left;
        }

        .table th.text-center, .table td.text-center {
            text-align: center !important;
        }

        /* Button styling */
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
        }

        /* Form styling */
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid rgba(0,0,0,0.1);
            padding: 0.5rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #435ebe;
            box-shadow: 0 0 0 0.2rem rgba(67, 94, 190, 0.25);
        }

        /* Badge styling */
        .badge {
            padding: 0.5em 0.75em;
            font-weight: 500;
        }

        /* Responsive styling */
        @media (max-width: 768px) {
            /* Keep table in card structure */
            .table-responsive {
                border: none;
                box-shadow: none;
            }
            
            .table-responsive table,
            .table-responsive thead,
            .table-responsive tbody,
            .table-responsive th,
            .table-responsive td,
            .table-responsive tr {
                display: block;
                width: 100%;
            }
            .table-responsive thead {
                display: none;
            }
            .table-responsive tr {
                background: #f8f9fa;
                margin-bottom: 1rem;
                border-radius: 8px;
                padding: 1rem;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                border: 1px solid #e9ecef;
            }
            .table-responsive td {
                position: relative;
                padding: 0.5rem 0;
                text-align: left !important;
                border: none;
                border-bottom: 1px solid #e9ecef;
                padding-left: 40%;
                min-height: 2.5rem;
                display: flex;
                align-items: center;
            }
            .table-responsive td:last-child {
                border-bottom: none;
            }
            .table-responsive td:before {
                position: absolute;
                top: 0.5rem;
                left: 0;
                width: 38%;
                padding-right: 0.5rem;
                white-space: nowrap;
                font-weight: 600;
                color: #495057;
                content: attr(data-label);
                font-size: 0.875rem;
            }
            
            /* Special styling for checkbox and actions */
            .table-responsive td:first-child {
                padding-left: 0;
                justify-content: center;
            }
            .table-responsive td:first-child:before {
                display: none;
            }
            
            /* Action buttons in mobile */
            .table-responsive td:last-child {
                padding-left: 0;
                justify-content: center;
            }
            .table-responsive td:last-child:before {
                display: none;
            }
            
            .table-responsive .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: 0.25rem;
                justify-content: center;
            }
            
            .table-responsive .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            /* Status badges mobile styling */
            .table-responsive .badge {
                font-size: 0.75rem;
                padding: 0.25rem 0.5rem;
            }
            
            /* Profile image mobile styling */
            .table-responsive img.rounded-circle {
                width: 32px;
                height: 32px;
            }
            
            /* Mobile Button Responsive Styles */
            .mobile-btn-container {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }
            
            .mobile-btn-row {
                display: flex;
                flex-wrap: wrap;
                gap: 0.25rem;
                justify-content: flex-start;
            }
            
            .mobile-btn-row .btn {
                flex: 1;
                min-width: 0;
                font-size: 0.75rem;
                padding: 0.375rem 0.5rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            .mobile-btn-row .btn i {
                margin-right: 0.25rem;
            }
            
            /* Hide text on very small screens, show only icons */
            @media (max-width: 480px) {
                .mobile-btn-row .btn .btn-text {
                    display: none;
                }
                .mobile-btn-row .btn {
                    min-width: 40px;
                    flex: 0 0 auto;
                }
            }
            
            /* Bulk actions mobile styling */
            .bulk-actions-mobile {
                background: rgba(255, 193, 7, 0.1);
                border: 1px solid rgba(255, 193, 7, 0.3);
                border-radius: 0.375rem;
                padding: 0.5rem;
                margin-bottom: 0.5rem;
            }
            
            .bulk-actions-mobile .btn {
                width: 100%;
                margin-bottom: 0.25rem;
            }
            
            .bulk-actions-mobile .btn:last-child {
                margin-bottom: 0;
            }
        }
        
        /* Desktop styles for button groups */
        @media (min-width: 769px) {
            .desktop-btn-container {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                flex-wrap: wrap;
                margin-top: 0.5rem;
            }
            
            /* Add proper spacing for desktop card header */
            .card-header .d-flex.flex-column.flex-md-row {
                gap: 1rem;
            }
            
            /* Ensure proper spacing between title and buttons */
            .card-header h5 {
                margin-right: 1rem;
            }
        }

        /* Dark mode support for Terminal / Freeze Modal */
        #terminalSingleModal .modal-content {
            background-color: var(--tblr-bg-surface, #1b2434) !important;
            border: 1px solid var(--tblr-border-color, #2b3c58) !important;
            color: var(--tblr-body-color, #ffffff) !important;
        }
        #terminalSingleModal .modal-header,
        #terminalSingleModal .modal-footer {
            border-color: var(--tblr-border-color, rgba(255, 255, 255, 0.08)) !important;
        }
        #terminalSingleModal .terminal-summary-card,
        #terminalSingleModal .terminal-fields-card,
        #terminalSingleModal .bg-light {
            background-color: var(--tblr-bg-surface-secondary, rgba(255, 255, 255, 0.04)) !important;
            border: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.1)) !important;
            color: var(--tblr-body-color, #ffffff) !important;
        }
        #terminalSingleModal .terminal-summary-card h5,
        #terminalSingleModal .terminal-fields-card label,
        #terminalSingleModal .form-label {
            color: var(--tblr-body-color, #ffffff) !important;
        }
        #terminalSingleModal .terminal-action-card {
            background-color: var(--tblr-bg-surface-secondary, rgba(255, 255, 255, 0.03)) !important;
            border: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.12)) !important;
            color: var(--tblr-body-color, #ffffff) !important;
            border-radius: 8px !important;
            transition: all 0.2s ease !important;
            cursor: pointer !important;
        }
        #terminalSingleModal .terminal-action-card:hover {
            background-color: rgba(255, 255, 255, 0.07) !important;
        }
        #terminalSingleModal .terminal-action-card.border-primary {
            border-color: #206bc4 !important;
            background-color: rgba(32, 107, 196, 0.15) !important;
        }
        #terminalSingleModal .terminal-action-card.border-success {
            border-color: #2fb344 !important;
            background-color: rgba(47, 179, 68, 0.15) !important;
        }
        #terminalSingleModal .terminal-action-card.border-danger {
            border-color: #d63939 !important;
            background-color: rgba(214, 57, 57, 0.15) !important;
        }
        #terminalSingleModal .form-control {
            background-color: var(--tblr-bg-surface, #141c28) !important;
            border: 1px solid var(--tblr-border-color, #2b3c58) !important;
            color: #ffffff !important;
        }
        #terminalSingleModal .form-control:focus {
            border-color: #206bc4 !important;
            background-color: var(--tblr-bg-surface, #172131) !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.25) !important;
        }
        #terminalSingleModal small.text-muted,
        #terminalSingleModal .small.text-muted {
            color: var(--tblr-muted, #94a3b8) !important;
        }
        #terminalSingleModal .alert-warning {
            background-color: rgba(245, 159, 0, 0.12) !important;
            border: 1px solid rgba(245, 159, 0, 0.3) !important;
            color: #f59f00 !important;
        }
        #terminalSingleModal .alert-danger {
            background-color: rgba(214, 57, 57, 0.12) !important;
            border: 1px solid rgba(214, 57, 57, 0.3) !important;
            color: #ff7b7b !important;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-9 col-12 mb-2">
            <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                            <h5 class="mb-2 mb-md-0">{{ $pages }}</h5>
                            
                            <!-- Desktop Button Layout -->
                            <div class="d-none d-md-flex ms-auto">
                                <div class="desktop-btn-container">
                                    <!-- Bulk Actions Button Group (initially hidden) -->
                            <div class="btn-group me-2" id="bulkActionsGroup" style="display: none;">
                                <button type="button" class="btn btn-warning" id="bulkTerminalBtn" title="Status Akun / Dispensasi Terpilih">
                                    <i class="fas fa-user-shield me-1"></i>Status Akun / Dispensasi (<span id="selectedCount">0</span>)
                                </button>
                                <button type="button" class="btn btn-success" id="bulkGraduateBtn" title="Luluskan Terpilih">
                                    <i class="fas fa-graduation-cap me-1"></i>Luluskan Terpilih (<span id="selectedGraduateCount">0</span>)
                                </button>
                            </div>
                            
                            <!-- Auto-Terminal Check Button -->
                            <div class="btn-group me-2" role="group">
                                <button type="button" class="btn btn-warning" id="autoTerminalCheckBtn" title="Cek Status Tagihan & Auto-Check Pembekuan">
                                    <i class="fas fa-robot me-1"></i>Auto-Check Pembekuan
                                </button>
                                <button type="button" class="btn btn-outline-warning dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" data-bs-reference="parent" aria-expanded="false">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-start shadow">
                                    <li><a class="dropdown-item" href="#" id="dryRunBtn"><i class="fas fa-eye me-2"></i>Preview (Dry Run)</a></li>
                                    <li><a class="dropdown-item" href="#" id="executeBtn"><i class="fas fa-play me-2"></i>Jalankan Sekarang</a></li>
                                </ul>
                            </div>
                            
                            <!-- Export Excel Dropdown -->
                            <div class="btn-group me-2" role="group">
                                <a href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success" title="Export Excel (1 Sheet)">
                                    <i class="fas fa-file-excel me-1"></i>Export Excel
                                </a>
                                <button type="button" class="btn btn-outline-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" data-bs-reference="parent" aria-expanded="false" title="Pilihan Format Excel">
                                    <span class="visually-hidden">Toggle Dropdown</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-start shadow" style="min-width: 320px;">
                                    <li>
                                        <a class="dropdown-item" href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel'])) }}">
                                            <i class="fas fa-table me-2 text-success"></i> <strong>Excel Tunggal (1 Sheet)</strong><br>
                                            <small class="text-muted ps-4">Rekomendasi untuk data banyak & filter</small>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel', 'export_mode' => 'grouped'])) }}">
                                            <i class="fas fa-layer-group me-2 text-info"></i> <strong>Excel per Kelas (Multi-Sheet)</strong><br>
                                            <small class="text-muted ps-4">1 Sheet per Kelas</small>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <a href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger me-2" title="Export PDF">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </a>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal" title="Import Excel">
                                <i class="fas fa-file-import"></i> Import Excel
                            </button>
                                </div>
                            </div>
                            
                            <!-- Mobile Button Layout -->
                            <div class="d-block d-md-none w-100">
                                <div class="mobile-btn-container">
                                    <!-- Bulk Actions (Mobile) - initially hidden -->
                                    <div class="bulk-actions-mobile" id="bulkActionsMobile" style="display: none;">
                                        <div class="text-center mb-2">
                                            <small class="text-muted fw-bold">Aksi Massal</small>
                                        </div>
                                        <button type="button" class="btn btn-warning btn-sm" id="bulkTerminalBtnMobile" title="Status Akun / Dispensasi Terpilih">
                                            <i class="fas fa-user-shield me-1"></i><span class="btn-text">Status Akun</span> (<span id="selectedCountMobile">0</span>)
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm" id="bulkGraduateBtnMobile" title="Luluskan Terpilih">
                                            <i class="fas fa-graduation-cap me-1"></i><span class="btn-text">Luluskan Terpilih</span> (<span id="selectedGraduateCountMobile">0</span>)
                                        </button>
                                    </div>
                                    
                                    <!-- Auto-Terminal Row -->
                                    <div class="mobile-btn-row">
                                        <button type="button" class="btn btn-warning btn-sm" id="autoTerminalCheckBtnMobile" title="Auto-Check Pembekuan">
                                            <i class="fas fa-robot"></i><span class="btn-text"> Auto-Check</span>
                                        </button>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-outline-warning btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Opsi Auto-Terminal">
                                                <i class="fas fa-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" id="dryRunBtnMobile"><i class="fas fa-eye me-2"></i>Preview</a></li>
                                                <li><a class="dropdown-item" href="#" id="executeBtnMobile"><i class="fas fa-play me-2"></i>Jalankan</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <!-- Export/Import Row -->
                                    <div class="mobile-btn-row">
                                        <div class="btn-group">
                                            <a href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel'])) }}" class="btn btn-success btn-sm" title="Export Excel (1 Sheet)">
                                                <i class="fas fa-file-excel"></i><span class="btn-text"> Excel</span>
                                            </a>
                                            <button type="button" class="btn btn-success btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" data-bs-reference="parent" aria-expanded="false" title="Pilihan Format Excel">
                                                <span class="visually-hidden">Toggle Dropdown</span>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-start shadow">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel'])) }}">
                                                        <i class="fas fa-table me-2 text-success"></i> <strong>Excel Tunggal (1 Sheet)</strong><br>
                                                        <small class="text-muted ps-4">Rekomendasi untuk data banyak & filter</small>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'excel', 'export_mode' => 'grouped'])) }}">
                                                        <i class="fas fa-layer-group me-2 text-info"></i> <strong>Excel per Kelas (Multi-Sheet)</strong><br>
                                                        <small class="text-muted ps-4">1 Sheet per Kelas</small>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <a href="{{ route($spref . 'akademik.data-akademik-mahasiswa-export', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="btn btn-danger btn-sm" title="Export PDF">
                                            <i class="fas fa-file-pdf"></i><span class="btn-text"> PDF</span>
                                        </a>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#importModal" title="Import Excel">
                                            <i class="fas fa-file-import"></i><span class="btn-text"> Import</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
    </div>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route($spref . 'akademik.data-akademik-mahasiswa-import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importModalLabel">
                            <i class="fas fa-file-import text-primary me-2"></i>Import Mahasantri Baru (Excel)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Download Template Section -->
                        <div class="alert alert-info d-flex align-items-center justify-content-between mb-3 p-3 border-0" style="background: rgba(37, 99, 235, 0.08); border-left: 4px solid #2563eb !important; border-radius: 8px;">
                            <div>
                                <h6 class="mb-1 text-primary fw-bold"><i class="fas fa-download me-1"></i> Belum Punya Format File?</h6>
                                <p class="mb-0 text-muted small">Unduh template Excel resmi (urutan kolom 100% sama dengan hasil Export Excel).</p>
                            </div>
                            <a href="{{ route($spref . 'akademik.data-akademik-mahasiswa-template') }}" class="btn btn-sm btn-primary ms-3 text-nowrap shadow-sm">
                                <i class="fas fa-file-excel me-1"></i> Unduh Template
                            </a>
                        </div>

                        <!-- Guide tips -->
                        <div class="card bg-light border-0 mb-3">
                            <div class="card-body p-2 small text-secondary">
                                <strong class="text-dark d-block mb-1"><i class="fas fa-lightbulb text-warning me-1"></i> Tips & Kemudahan:</strong>
                                <ul class="mb-0 ps-3">
                                    <li>Urutan kolom <strong>100% sama persis dengan hasil Export Excel</strong> (NIM, Nama, Email, No Telepon, Prodi, Kelas, Semester...), jadi bisa langsung copy-paste tanpa geser kolom.</li>
                                    <li>Kolom <strong>NIM</strong> & <strong>Nama</strong> wajib diisi.</li>
                                    <li>Kolom <strong>Kelas</strong> boleh dikosongkan jika santri belum dibagi kelas (masuk status <em>Tanpa Kelas</em>).</li>
                                    <li>Jika menulis nama kelas baru di Excel, sistem akan <strong>otomatis membuatkan kelas tersebut</strong>!</li>
                                    <li>Password otomatis diset ke <strong>NIM</strong> jika kolom password kosong.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="import_file" class="form-label fw-semibold">Pilih file Excel (.xlsx)</label>
                            <input class="form-control" type="file" id="import_file" name="import_file" accept=".xlsx" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="replace_existing" name="replace_existing">
                            <label class="form-check-label small" for="replace_existing">
                                Perbarui data jika NIM/Email sudah terdaftar sebelumnya
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="importBtn">
                            <i class="fas fa-upload me-1"></i> Proses Import
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Import Results Modal -->
    <div class="modal fade" id="importResultsModal" tabindex="-1" aria-labelledby="importResultsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importResultsModalLabel">
                        <i class="fas fa-file-import me-2"></i>Hasil Import Data Mahasiswa
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Import Summary -->
                    <div class="row mb-4" id="importSummary">
                        <div class="col-md-3">
                            <div class="card bg-light-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <h4 class="mb-1" id="summaryImported">0</h4>
                                    <small>Data Diimport</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-sync-alt fa-2x text-info mb-2"></i>
                                    <h4 class="mb-1" id="summaryUpdated">0</h4>
                                    <small>Data Diperbarui</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-skip-forward fa-2x text-warning mb-2"></i>
                                    <h4 class="mb-1" id="summarySkipped">0</h4>
                                    <small>Data Dilewati</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                    <h4 class="mb-1" id="summaryFailed">0</h4>
                                    <small>Data Gagal</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Import Info -->
                    <div class="alert alert-light border mb-4" id="importInfo">
                        <div class="row">
                            <div class="col-md-6">
                                <strong><i class="fas fa-file me-1"></i>File:</strong> <span id="importFilename">-</span>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fas fa-clock me-1"></i>Waktu:</strong> <span id="importTimestamp">-</span>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <strong><i class="fas fa-cog me-1"></i>Mode:</strong> <span id="importMode">-</span>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fas fa-list me-1"></i>Total Diproses:</strong> <span id="importTotalProcessed">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs for different result types -->
                    <ul class="nav nav-tabs" id="importResultsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="success-tab" data-bs-toggle="tab" data-bs-target="#success-pane" type="button" role="tab">
                                <i class="fas fa-check text-success me-1"></i>Berhasil (<span id="successTabCount">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="errors-tab" data-bs-toggle="tab" data-bs-target="#errors-pane" type="button" role="tab">
                                <i class="fas fa-times text-danger me-1"></i>Error (<span id="errorsTabCount">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="warnings-tab" data-bs-toggle="tab" data-bs-target="#warnings-pane" type="button" role="tab">
                                <i class="fas fa-exclamation-triangle text-warning me-1"></i>Peringatan (<span id="warningsTabCount">0</span>)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="importResultsTabContent">
                        <!-- Success Tab -->
                        <div class="tab-pane fade show active" id="success-pane" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Data yang Berhasil Diproses</h6>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control form-control-sm" id="successSearch" placeholder="Cari..." style="width: 200px;">
                                    <select class="form-select form-select-sm" id="successFilter" style="width: 150px;">
                                        <option value="">Semua Status</option>
                                        <option value="success">Diimport</option>
                                        <option value="info">Diperbarui</option>
                                        <option value="warning">Dilewati</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="80">Baris</th>
                                            <th width="200">Nama Mahasiswa</th>
                                            <th width="120">NIM</th>
                                            <th width="120">Status</th>
                                            <th>Aksi</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="successTableBody">
                                        <!-- Will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <small class="text-muted">Menampilkan <span id="successShowingStart">0</span> - <span id="successShowingEnd">0</span> dari <span id="successTotal">0</span> data</small>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0" id="successPagination">
                                        <!-- Will be populated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <!-- Errors Tab -->
                        <div class="tab-pane fade" id="errors-pane" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Data yang Gagal Diproses</h6>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control form-control-sm" id="errorsSearch" placeholder="Cari..." style="width: 200px;">
                                    <select class="form-select form-select-sm" id="errorsFilter" style="width: 150px;">
                                        <option value="">Semua Jenis</option>
                                        <option value="validation">Validasi</option>
                                        <option value="duplicate_email">Duplikat Email</option>
                                        <option value="duplicate_phone">Duplikat Telepon</option>
                                        <option value="duplicate_nim">Duplikat NIM</option>
                                        <option value="system_error">Error Sistem</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="80">Baris</th>
                                            <th width="150">Kolom</th>
                                            <th>Error</th>
                                            <th width="120">Jenis</th>
                                        </tr>
                                    </thead>
                                    <tbody id="errorsTableBody">
                                        <!-- Will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <small class="text-muted">Menampilkan <span id="errorsShowingStart">0</span> - <span id="errorsShowingEnd">0</span> dari <span id="errorsTotal">0</span> error</small>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0" id="errorsPagination">
                                        <!-- Will be populated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <!-- Warnings Tab -->
                        <div class="tab-pane fade" id="warnings-pane" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Peringatan Import</h6>
                                <input type="text" class="form-control form-control-sm" id="warningsSearch" placeholder="Cari..." style="width: 200px;">
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="80">Baris</th>
                                            <th>Peringatan</th>
                                            <th width="120">Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="warningsTableBody">
                                        <!-- Will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <small class="text-muted">Menampilkan <span id="warningsShowingStart">0</span> - <span id="warningsShowingEnd">0</span> dari <span id="warningsTotal">0</span> peringatan</small>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0" id="warningsPagination">
                                        <!-- Will be populated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" id="exportResultsBtn">
                        <i class="fas fa-download me-1"></i>Export Hasil
                    </button>
                    <button type="button" class="btn btn-success" id="refreshPageBtn">
                        <i class="fas fa-refresh me-1"></i>Refresh Halaman
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
                    <div class="card-body">
                        <!-- Filter Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-filter me-2"></i>Filter & Pencarian Data
                                </h6>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="javascript:void(0)" id="filterForm" onsubmit="return false;">
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label for="search" class="form-label">Pencarian</label>
                                            <input type="text" class="form-control" id="search" name="search" 
                                                   value="{{ $current_filters['search'] ?? '' }}" 
                                                   placeholder="Nama, Email, atau NIM...">
                                        </div>
                                        <div class="col-md-2">
                                            <label for="prodi_filter" class="form-label">Program Studi</label>
                                            <select class="form-select" id="prodi_filter" name="prodi_filter">
                                                <option value="">Semua Program Studi</option>
                                                @foreach ($program_studi as $prodi)
                                                    <option value="{{ $prodi->id }}" 
                                                        {{ ($current_filters['prodi_filter'] ?? '') == $prodi->id ? 'selected' : '' }}>
                                                        {{ $prodi->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="kelas_filter" class="form-label">Kelas</label>
                                            <select class="form-select" id="kelas_filter" name="kelas_filter">
                                                <option value="">Semua Kelas</option>
                                                @foreach ($kelas as $k)
                                                    <option value="{{ $k->id }}" 
                                                        {{ ($current_filters['kelas_filter'] ?? '') == $k->id ? 'selected' : '' }}>
                                                        {{ $k->name }} - {{ $k->jenisKelas->name ?? 'Reguler' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="semester_filter" class="form-label">Semester</label>
                                            <select class="form-select" id="semester_filter" name="semester_filter">
                                                <option value="">Semua Semester</option>
                                                @foreach ($semester_list as $semester)
                                                    <option value="{{ $semester }}" 
                                                        {{ ($current_filters['semester_filter'] ?? '') == $semester ? 'selected' : '' }}>
                                                        Semester {{ $semester }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="takhasus_filter" class="form-label">Takhasus</label>
                                            <select class="form-select" id="takhasus_filter" name="takhasus_filter">
                                                <option value="">Semua Takhasus</option>
                                                @foreach ($takhasus_list as $takhasus)
                                                    <option value="{{ $takhasus }}" 
                                                        {{ ($current_filters['takhasus_filter'] ?? '') == $takhasus ? 'selected' : '' }}>
                                                        {{ $takhasus }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="status_filter" class="form-label">Status Mahasiswa</label>
                                            <select class="form-select" id="status_filter" name="status_filter">
                                                <option value="">Semua Status</option>
                                                <option value="0" {{ ($current_filters['status_filter'] ?? '') == '0' ? 'selected' : '' }}>
                                                    Calon Mahasiswa
                                                </option>
                                                <option value="1" {{ ($current_filters['status_filter'] ?? '') == '1' ? 'selected' : '' }}>
                                                    Mahasiswa Aktif
                                                </option>
                                                <option value="2" {{ ($current_filters['status_filter'] ?? '') == '2' ? 'selected' : '' }}>
                                                    Mahasiswa Non-Aktif
                                                </option>
                                                <option value="3" {{ ($current_filters['status_filter'] ?? '') == '3' ? 'selected' : '' }}>
                                                    Alumni
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="terminal_filter" class="form-label">Status Akun</label>
                                            <select class="form-select" id="terminal_filter" name="terminal_filter">
                                                <option value="">Semua Status</option>
                                                <option value="1" {{ ($current_filters['terminal_filter'] ?? '') === '1' ? 'selected' : '' }}>
                                                    Dibekukan
                                                </option>
                                                <option value="dispensation" {{ ($current_filters['terminal_filter'] ?? '') === 'dispensation' ? 'selected' : '' }}>
                                                    Dispensasi
                                                </option>
                                                <option value="0" {{ ($current_filters['terminal_filter'] ?? '') === '0' ? 'selected' : '' }}>
                                                    Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <div class="btn-group w-100" role="group">
                                                <button type="button" class="btn btn-primary" id="applyFilterBtn">
                                                    <i class="fas fa-search me-1"></i>Filter
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary" id="resetFilterBtn">
                                                    <i class="fas fa-times me-1"></i>Reset
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    <!-- Auto-Check Schedule Info Card -->
                    <div class="card mb-4 border-info">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-clock me-2"></i>
                                Jadwal Auto-Check Pembekuan Akun
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5 class="text-info mb-1">Jadwal Harian</h5>
                                        <p class="mb-0">Setiap hari jam <strong>02:00 WIB</strong></p>
                                        <small class="text-muted">Cek otomatis tunggakan SPP >60 hari</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5 class="text-warning mb-1">Cek Berikutnya</h5>
                                        <p class="mb-0" id="nextCheckTime">-</p>
                                        <small class="text-muted">Waktu cek otomatis berikutnya</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5 class="text-success mb-1">Countdown</h5>
                                        <p class="mb-0" id="countdownTimer">-</p>
                                        <small class="text-muted">Sisa waktu hingga cek otomatis</small>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="badge bg-success me-2">
                                            <i class="fas fa-bolt"></i>
                                        </div>
                                        <div>
                                            <strong>Real-time Auto-Reactivation</strong>
                                            <br>
                                            <small class="text-muted">Mahasiswa otomatis dicairkan saat pembayaran berhasil</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="badge bg-info me-2">
                                            <i class="fas fa-sync"></i>
                                        </div>
                                        <div>
                                            <strong>Manual Check Available</strong>
                                            <br>
                                            <small class="text-muted">Gunakan button "Auto-Check Pembekuan" untuk cek manual</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-2">
                            <div class="p-3 bg-light-primary rounded">
                                <h6 class="mb-2">Total Mahasantri</h6>
                                <h3 class="mb-0" id="statTotalMhs">{{ count($mahasiswa) }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="p-3 bg-light-success rounded">
                                <h6 class="mb-2">Sudah Ada NIM</h6>
                                <h3 class="mb-0" id="statSudahNIM">{{ $mahasiswa->whereNotNull('numb_nim')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="p-3 bg-light-warning rounded">
                                <h6 class="mb-2">Belum Ada NIM</h6>
                                <h3 class="mb-0" id="statBelumNIM">{{ $mahasiswa->whereNull('numb_nim')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="p-3 bg-light-info rounded">
                                <h6 class="mb-2">Sudah Ada Kelas</h6>
                                <h3 class="mb-0" id="statSudahKelas">{{ $mahasiswa->whereNotNull('kelas_id')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table" id="mahasiswaTable">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll" title="Pilih Semua">
                                        </div>
                                    </th>
                                    <th class="text-center">No</th>
                                    <th>Nama Mahasantri</th>
                                    <th>NIM</th>
                                    <th>Program Studi</th>
                                    <th>Kelas</th>
                                    <th>Semester</th>
                                    <th>Takhasus</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $key => $item)
                                    <tr data-prodi-id="{{ $item->prodi_id }}" 
                                        data-kelas-id="{{ $item->kelas_id }}" 
                                        data-semester="{{ $item->semester }}" 
                                        data-takhasus="{{ strtolower($item->takhasusOption->name ?? ($item->takhasus ?? '')) }}" 
                                        data-status="{{ $item->getRawOriginal('type') }}" 
                                        data-terminal="{{ $item->hasActiveDispensation() ? 'dispensation' : ($item->isTerminal() ? '1' : '0') }}"
                                        data-has-nim="{{ !empty($item->numb_nim) ? '1' : '0' }}"
                                        data-has-kelas="{{ !empty($item->kelas_id) ? '1' : '0' }}">
                                        <td class="text-center">
                                            <div class="form-check">
                                                <input class="form-check-input student-checkbox" type="checkbox" 
                                                       value="{{ $item->code }}" 
                                                       data-name="{{ $item->name }}"
                                                       data-terminal="{{ $item->isTerminal() ? '1' : '0' }}"
                                                       data-dispensation="{{ $item->hasActiveDispensation() ? '1' : '0' }}"
                                                       data-semester="{{ $item->semester ?? 0 }}"
                                                       data-status="{{ $item->getRawOriginal('type') }}">
                                            </div>
                                        </td>
                                        <td data-label="No">{{ ++$key }}</td>
                                        <td data-label="Nama Mahasantri">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->photo }}" alt="{{ $item->name }}" onerror="this.onerror=null;this.src='{{ asset('storage/images/profile/default.jpg') }}';" class="rounded-circle me-2" style="width: 40px; height: 40px; min-width: 40px; min-height: 40px; max-width: 40px; max-height: 40px; flex-shrink: 0; aspect-ratio: 1/1; object-fit: cover; border-radius: 50%; border: 2px solid #e9ecef;">
                                                <div>
                                                    <span class="fw-bold">{{ $item->name }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ $item->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-label="NIM">
                                            @if($item->numb_nim)
                                                <span class="badge bg-light-success text-success">{{ $item->numb_nim }}</span>
                                            @else
                                                <span class="badge bg-light-warning text-warning">Belum Ada</span>
                                            @endif
                                        </td>
                                        <td data-label="Program Studi">{{ $item->prodi->name ?? '-' }}</td>
                                        <td data-label="Kelas">
                                            @if($item->kelas)
                                                {{ $item->kelas->name }} - {{ $item->kelas->jenisKelas->name ?? 'Reguler' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td data-label="Semester">{{ $item->semester ?? '-' }}</td>
                                        <td data-label="Takhasus">{{ $item->takhasusOption->name ?? $item->takhasus ?? '-' }}</td>
                                        <td data-label="Status" class="text-center">
                                            @php
                                                $statusClass = '';
                                                $statusIcon = '';
                                                $statusText = '';
                                                
                                                switch($item->getRawTypeAttribute()) {
                                                    case 0:
                                                        $statusClass = 'bg-info text-white';
                                                        $statusIcon = 'fas fa-user-plus';
                                                        $statusText = 'Calon Mahasiswa';
                                                        break;
                                                    case 1:
                                                        $statusClass = 'bg-success text-white';
                                                        $statusIcon = 'fas fa-check';
                                                        $statusText = 'Aktif';
                                                        break;
                                                    case 2:
                                                        $statusClass = 'bg-warning text-dark';
                                                        $statusIcon = 'fas fa-pause';
                                                        $statusText = 'Non-Aktif';
                                                        break;
                                                    case 3:
                                                        $statusClass = 'bg-primary text-white';
                                                        $statusIcon = 'fas fa-graduation-cap';
                                                        $statusText = 'Alumni';
                                                        break;
                                                    default:
                                                        $statusClass = 'bg-secondary text-white';
                                                        $statusIcon = 'fas fa-question';
                                                        $statusText = 'Unknown';
                                                }
                                            @endphp
                                            
                                            <!-- Status Mahasiswa -->
                                            <div class="mb-1">
                                                <span class="badge {{ $statusClass }}">
                                                    <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
                                                </span>
                                            </div>
                                            
                                            <!-- Status Pembekuan & Dispensasi -->
                                            @if($item->hasActiveDispensation())
                                                <div class="mb-1">
                                                    <span class="badge bg-warning text-dark" title="Dispensasi Pelunasan s/d {{ $item->dispensation_until ? $item->dispensation_until->format('d/m/Y') : '-' }}">
                                                        <i class="fas fa-handshake me-1"></i>Dispensasi
                                                    </span>
                                                </div>
                                                <div class="mt-1">
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar-alt me-1"></i>s/d {{ $item->dispensation_until ? $item->dispensation_until->format('d/m/Y') : '-' }}
                                                    </small>
                                                </div>
                                            @elseif($item->isTerminal())
                                                <div class="mb-1">
                                                    <span class="badge bg-danger text-white" title="Dibekukan sejak {{ $item->terminated_at ? $item->terminated_at->format('d/m/Y') : '-' }}">
                                                        <i class="fas fa-lock me-1"></i>Dibekukan
                                                    </span>
                                                </div>
                                                <div class="mt-1">
                                                    <small class="text-muted" title="Dibekukan sejak: {{ $item->terminated_at ? $item->terminated_at->format('d/m/Y H:i') : '-' }}">
                                                        <i class="fas fa-clock me-1"></i>{{ $item->terminated_at ? $item->terminated_at->format('d/m/Y') : '-' }}
                                                    </small>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-primary btn-edit-academic" 
                                                    data-code="{{ $item->code }}"
                                                    data-name="{{ $item->name }}"
                                                    data-nim="{{ $item->numb_nim }}"
                                                    data-prodi-id="{{ $item->prodi_id }}"
                                                    data-kelas-id="{{ $item->kelas_id }}"
                                                    data-semester="{{ $item->semester }}"
                                                    data-takhasus-id="{{ $item->takhasus_id }}"
                                                    title="Edit Data Akademik">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success btn-edit-profile" 
                                                    data-code="{{ $item->code }}"
                                                    data-name="{{ $item->name }}"
                                                    title="Edit Profile Lengkap">
                                                    <i class="fas fa-user-edit"></i>
                                                </button>
                                                @if($item->getRawTypeAttribute() == 3)
                                                    <!-- Already Alumni -->
                                                    <button type="button" class="btn btn-sm btn-info" disabled title="Sudah Alumni">
                                                        <i class="fas fa-graduation-cap"></i>
                                                    </button>
                                                @elseif($item->getRawTypeAttribute() == 1 && $item->semester >= 7)
                                                    <!-- Can Graduate -->
                                                    <button type="button" class="btn btn-sm btn-info btn-graduate" 
                                                        data-code="{{ $item->code }}"
                                                        data-name="{{ $item->name }}"
                                                        data-nim="{{ $item->numb_nim ?? '-' }}"
                                                        data-prodi="{{ $item->prodi->name ?? 'N/A' }}"
                                                        data-semester="{{ $item->semester }}"
                                                        data-status-text="{{ $statusText }}"
                                                        title="Luluskan Mahasiswa">
                                                        <i class="fas fa-graduation-cap"></i>
                                                    </button>
                                                @endif
                                                @php
                                                    $termReason = $item->termination_reason ?? '';
                                                    $termDate = $item->terminated_at ? $item->terminated_at->format('d/m/Y H:i') : '';
                                                    $termBy = $item->terminalBy ? $item->terminalBy->name : '';
                                                    $hasDisp = $item->hasActiveDispensation();
                                                    $dispUntil = $item->dispensation_until ? $item->dispensation_until->format('Y-m-d') : '';
                                                    $dispUntilFormatted = $item->dispensation_until ? $item->dispensation_until->format('d/m/Y') : '';
                                                    $dispReason = $item->dispensation_reason ?? '';
                                                    $dispBy = $item->dispensationBy ? $item->dispensationBy->name : '';
                                                    $dispDays = $item->getDispensationDaysRemaining();
                                                @endphp
                                                <button type="button" class="btn btn-sm {{ $hasDisp ? 'btn-warning' : ($item->isTerminal() ? 'btn-danger' : 'btn-outline-danger') }} btn-terminal" 
                                                    data-code="{{ $item->code }}"
                                                    data-name="{{ $item->name }}"
                                                    data-nim="{{ $item->numb_nim ?? '-' }}"
                                                    data-is-terminal="{{ $item->isTerminal() ? '1' : '0' }}"
                                                    data-is-marked-terminated="{{ $item->isMarkedAsTerminated() ? '1' : '0' }}"
                                                    data-has-dispensation="{{ $hasDisp ? '1' : '0' }}"
                                                    data-dispensation-until="{{ $dispUntil }}"
                                                    data-dispensation-until-formatted="{{ $dispUntilFormatted }}"
                                                    data-dispensation-reason="{{ $dispReason }}"
                                                    data-dispensation-by="{{ $dispBy }}"
                                                    data-dispensation-days="{{ $dispDays }}"
                                                    data-reason="{{ $termReason }}"
                                                    data-date="{{ $termDate }}"
                                                    data-by="{{ $termBy }}"
                                                    title="{{ $hasDisp ? 'Kelola Dispensasi Mahasantri' : ($item->isTerminal() ? 'Kelola Pembekuan Mahasantri' : 'Bekukan / Beri Dispensasi') }}">
                                                    <i class="fas {{ $hasDisp ? 'fa-handshake' : ($item->isTerminal() ? 'fa-lock' : 'fa-lock-open') }}"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Content -->
        <div class="col-lg-3 col-12 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi</h5>
                </div>
                <div class="card-body">
                    <p>Bagian ini untuk mengelola data akademik mahasiswa seperti NIM, Program Studi, Kelas, dan Semester.</p>
                    
                    <div class="alert alert-light-info">
                        <h6 class="">Petunjuk:</h6>
                        <ul class="mb-0">
                            <li>Klik ikon <i class="fas fa-edit"></i> untuk mengedit data akademik mahasiswa</li>
                            <li>Data login mahasiswa dikelola di Master Pengguna</li>
                            <li>Data akademik hanya bisa diubah oleh admin</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Single Shared Edit Academic Modal -->
    <div class="modal fade" id="editAcademicModal" tabindex="-1" role="dialog" aria-labelledby="editAcademicModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="editAcademicForm" method="POST">
                    @method('patch')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editAcademicModalLabel">Edit Data Akademik</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_edit_numb_nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="numb_nim" id="modal_edit_numb_nim" required placeholder="Contoh: 2024001001">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_edit_prodi_id" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                <select class="form-select" name="prodi_id" id="modal_edit_prodi_id" required>
                                    <option value="">Pilih Program Studi</option>
                                    @foreach ($program_studi as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_edit_kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select" name="kelas_id" id="modal_edit_kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }} - {{ $k->jenisKelas->name ?? 'Reguler' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modal_edit_semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="semester" id="modal_edit_semester" min="1" max="14" required placeholder="Contoh: 1">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="modal_edit_takhasus_id" class="form-label">Takhasus (Opsional)</label>
                                <select class="form-select" name="takhasus_id" id="modal_edit_takhasus_id">
                                    <option value="">Pilih Takhasus</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Single Shared Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <form id="editProfileForm" method="POST" enctype="multipart/form-data">
                    @method('patch')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileModalLabel">Edit Profile Lengkap</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <div id="editProfileLoading" class="text-center py-5" style="display: none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Memuat data profile...</p>
                        </div>
                        <div id="editProfileFields" class="row">
                            <!-- Data Pribadi -->
                            <div class="col-12 mb-4">
                                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-user me-2"></i>Data Pribadi</h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="profile_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" id="profile_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone" id="profile_phone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_bio_gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="bio_gender" id="profile_bio_gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_bio_placebirth" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="bio_placebirth" id="profile_bio_placebirth">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_bio_datebirth" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="bio_datebirth" id="profile_bio_datebirth">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_bio_religion" class="form-label">Agama</label>
                                <select class="form-select" name="bio_religion" id="profile_bio_religion">
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_bio_nationality" class="form-label">Kewarganegaraan</label>
                                <input type="text" class="form-control" name="bio_nationality" id="profile_bio_nationality" value="Indonesia">
                            </div>

                            <!-- Nomor Identitas -->
                            <div class="col-12 mb-4 mt-4">
                                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-id-card me-2"></i>Nomor Identitas</h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_numb_ktp" class="form-label">No. KTP/NIK</label>
                                <input type="text" class="form-control" name="numb_ktp" id="profile_numb_ktp" maxlength="16" placeholder="Contoh: 6304xxxxxxxxxxxx (16 digit)">
                                <small class="text-muted d-block mt-1">16 digit Nomor Induk Kependudukan</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_numb_kk" class="form-label">No. Kartu Keluarga</label>
                                <input type="text" class="form-control" name="numb_kk" id="profile_numb_kk" maxlength="16" placeholder="16 digit No. KK">
                                <small class="text-muted d-block mt-1">16 digit Nomor Kartu Keluarga</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_numb_nisn" class="form-label">NISN</label>
                                <input type="text" class="form-control" name="numb_nisn" id="profile_numb_nisn" maxlength="10" placeholder="Contoh: 007xxxxxxx (10 digit)">
                                <small class="text-muted d-block mt-1">10 digit Nomor Induk Siswa Nasional</small>
                            </div>

                            <!-- Alamat KTP -->
                            <div class="col-12 mb-4 mt-4">
                                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-home me-2"></i>Alamat Sesuai KTP</h6>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="profile_ktp_addres" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" name="ktp_addres" id="profile_ktp_addres" rows="3"></textarea>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="profile_ktp_rt" class="form-label">RT</label>
                                <input type="text" class="form-control" name="ktp_rt" id="profile_ktp_rt">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="profile_ktp_rw" class="form-label">RW</label>
                                <input type="text" class="form-control" name="ktp_rw" id="profile_ktp_rw">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_ktp_village" class="form-label">Kelurahan/Desa</label>
                                <input type="text" class="form-control" name="ktp_village" id="profile_ktp_village">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_ktp_subdistrict" class="form-label">Kecamatan</label>
                                <input type="text" class="form-control" name="ktp_subdistrict" id="profile_ktp_subdistrict">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_ktp_city" class="form-label">Kota/Kabupaten</label>
                                <input type="text" class="form-control" name="ktp_city" id="profile_ktp_city">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_ktp_province" class="form-label">Provinsi</label>
                                <input type="text" class="form-control" name="ktp_province" id="profile_ktp_province">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_ktp_poscode" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" name="ktp_poscode" id="profile_ktp_poscode">
                            </div>

                            <!-- Data Orang Tua -->
                            <div class="col-12 mb-4 mt-4">
                                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-users me-2"></i>Data Orang Tua</h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_father_name" class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control" name="father_name" id="profile_father_name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_mother_name" class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control" name="mother_name" id="profile_mother_name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_father_phone" class="form-label">No. Telepon Ayah</label>
                                <input type="text" class="form-control" name="father_phone" id="profile_father_phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_mother_phone" class="form-label">No. Telepon Ibu</label>
                                <input type="text" class="form-control" name="mother_phone" id="profile_mother_phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_father_occupation" class="form-label">Pekerjaan Ayah</label>
                                <input type="text" class="form-control" name="father_occupation" id="profile_father_occupation">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_mother_occupation" class="form-label">Pekerjaan Ibu</label>
                                <input type="text" class="form-control" name="mother_occupation" id="profile_mother_occupation">
                            </div>

                            <!-- Pendidikan Terakhir -->
                            <div class="col-12 mb-4 mt-4">
                                <h6 class="text-primary border-bottom pb-2"><i class="fas fa-graduation-cap me-2"></i>Pendidikan Terakhir</h6>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_edu1_type" class="form-label">Jenjang Pendidikan</label>
                                <select class="form-select" name="edu1_type" id="profile_edu1_type">
                                    <option value="SMA/SMK">SMA/SMK</option>
                                    <option value="Pesantren">Pesantren</option>
                                    <option value="Diploma">Diploma</option>
                                    <option value="Sarjana">Sarjana</option>
                                    <option value="Magister">Magister</option>
                                    <option value="Doktor">Doktor</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_edu1_place" class="form-label">Nama Sekolah/Universitas</label>
                                <input type="text" class="form-control" name="edu1_place" id="profile_edu1_place">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_edu1_major" class="form-label">Jurusan</label>
                                <input type="text" class="form-control" name="edu1_major" id="profile_edu1_major">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profile_edu1_graduate_year" class="form-label">Tahun Lulus</label>
                                <input type="text" class="form-control" name="edu1_graduate_year" id="profile_edu1_graduate_year">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success" id="btnSaveProfile">
                            <i class="fas fa-save me-1"></i> Simpan Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Single Shared Terminal & Dispensation Modal -->
    <div class="modal fade" id="terminalSingleModal" tabindex="-1" role="dialog" aria-labelledby="terminalSingleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="terminalSingleForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="terminalSingleModalLabel">
                            <i class="fas fa-shield-alt text-primary me-2"></i>Status Akun & Pembekuan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Student Header Summary -->
                        <div class="d-flex align-items-center p-3 mb-3 rounded terminal-summary-card">
                            <div class="me-3">
                                <span class="avatar avatar-md rounded bg-primary-lt text-primary">
                                    <i class="fas fa-user-graduate fa-lg"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-0 fw-bold" id="terminalStudentNameModal">-</h5>
                                <div class="small text-muted" id="terminalStudentNimModal">-</div>
                            </div>
                            <div class="text-end" id="terminalStudentStatusBadgeContainer">
                            </div>
                        </div>

                        <!-- Active Dispensation Alert Card (Visible if currently in active dispensation) -->
                        <div id="terminalActiveDispensationCard" class="alert alert-warning border mb-3" style="display: none;">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-handshake fa-2x text-warning me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Mahasantri Sedang Dalam Masa Dispensasi</h6>
                                    <div class="small">
                                        <div><strong>Batas Jatuh Tempo Perjanjian:</strong> <span id="dispCurrentUntil" class="badge bg-dark text-white">-</span> <span id="dispCurrentDaysLeft" class="text-muted ms-1"></span></div>
                                        <div class="mt-1"><strong>Alasan / No. Perjanjian:</strong> <span id="dispCurrentReason">-</span></div>
                                        <div class="mt-1"><strong>Diberikan Oleh:</strong> <span id="dispCurrentBy">-</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terminated Info Card (Visible if currently terminated) -->
                        <div id="terminalCurrentTerminatedCard" class="alert alert-danger border mb-3" style="display: none;">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-lock fa-2x text-danger me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Mahasantri Sedang Dibekukan (Akses Dikunci)</h6>
                                    <div class="small">
                                        <div><strong>Alasan Pembekuan:</strong> <span id="termCurrentReason">-</span></div>
                                        <div><strong>Sejak:</strong> <span id="termCurrentDate">-</span></div>
                                        <div><strong>Oleh:</strong> <span id="termCurrentBy">-</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Selection -->
                        <label class="form-label fw-bold mb-2">Pilih Aksi:</label>
                        <div class="row g-2 mb-3" id="terminalActionOptions">
                            <!-- Action Option: Grant / Extend Dispensation -->
                            <div class="col-12" id="optionDispensationCol">
                                <div class="form-check card p-3 terminal-action-card cursor-pointer hover-shadow" id="cardActionDispensation">
                                    <input class="form-check-input mt-1" type="radio" name="action_selector" id="actionSelectDispensation" value="grant_dispensation" checked>
                                    <label class="form-check-label w-100 ps-2 cursor-pointer" for="actionSelectDispensation">
                                        <strong class="text-primary"><i class="fas fa-handshake me-1"></i> Beri / Perpanjang Dispensasi</strong>
                                        <div class="small text-muted">Buka akses sementara bagi mahasantri yang memiliki surat perjanjian pelunasan hingga batas tanggal tertentu.</div>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Option: Deactivate / Full Unlock -->
                            <div class="col-12" id="optionDeactivateCol">
                                <div class="form-check card p-3 terminal-action-card cursor-pointer hover-shadow" id="cardActionDeactivate">
                                    <input class="form-check-input mt-1" type="radio" name="action_selector" id="actionSelectDeactivate" value="deactivate">
                                    <label class="form-check-label w-100 ps-2 cursor-pointer" for="actionSelectDeactivate">
                                        <strong class="text-success"><i class="fas fa-unlock me-1"></i> Cairkan Akun (Buka Pembekuan)</strong>
                                        <div class="small text-muted">Pulihkan akses mahasantri sepenuhnya jika tunggakan telah lunas atau diaktifkan normal kembali.</div>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Option: Revoke Dispensation -->
                            <div class="col-12" id="optionRevokeDispCol" style="display: none;">
                                <div class="form-check card p-3 terminal-action-card cursor-pointer hover-shadow" id="cardActionRevokeDisp">
                                    <input class="form-check-input mt-1" type="radio" name="action_selector" id="actionSelectRevokeDisp" value="revoke_dispensation">
                                    <label class="form-check-label w-100 ps-2 cursor-pointer" for="actionSelectRevokeDisp">
                                        <strong class="text-danger"><i class="fas fa-lock me-1"></i> Cabut Dispensasi (Bekukan Kembali)</strong>
                                        <div class="small text-muted">Batalkan dispensasi dan langsung bekukan akun kembali jika mahasantri melanggar kesepakatan pelunasan.</div>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Option: Activate Terminal -->
                            <div class="col-12" id="optionActivateCol">
                                <div class="form-check card p-3 terminal-action-card cursor-pointer hover-shadow" id="cardActionActivate">
                                    <input class="form-check-input mt-1" type="radio" name="action_selector" id="actionSelectActivate" value="activate">
                                    <label class="form-check-label w-100 ps-2 cursor-pointer" for="actionSelectActivate">
                                        <strong class="text-danger"><i class="fas fa-lock me-1"></i> Bekukan Akun (Kunci Akses Penuh)</strong>
                                        <div class="small text-muted">Kunci akses mahasantri dari pengisian KRS, KHS, dan layanan akademik lainnya karena tunggakan SPP.</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Input for Form Action -->
                        <input type="hidden" name="action" id="terminalSingleAction" value="grant_dispensation">

                        <!-- Section for Dispensation Fields (Shown when action = grant_dispensation) -->
                        <div id="sectionDispensationFields" class="p-3 rounded mb-3 terminal-fields-card">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-calendar-check me-2"></i>Detail Perjanjian Dispensasi Pelunasan</h6>
                            <div class="mb-3">
                                <label for="dispensation_until" class="form-label fw-bold">Batas Tanggal Dispensasi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="dispensation_until" id="dispensation_until" min="{{ date('Y-m-d') }}">
                                <small class="text-muted">Sampai tanggal berapa mahasantri diberikan akses sebelum dibekukan kembali jika belum lunas.</small>
                            </div>
                            <div class="mb-2">
                                <label for="dispensation_reason" class="form-label fw-bold">Nomor Surat / Catatan Perjanjian Pelunasan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="dispensation_reason" id="dispensation_reason" rows="3" placeholder="Contoh: Perjanjian Pelunasan No. 012/SP-SPP/2026, mahasantri berjanji melunasi pada akhir bulan..."></textarea>
                                <small class="text-muted">Keterangan ini dicatat dalam sistem untuk audit keuangan dan akademik.</small>
                            </div>
                        </div>

                        <!-- Section for Terminal Reason Fields (Shown when action = activate) -->
                        <div id="sectionTerminalReasonFields" class="p-3 rounded mb-3 terminal-fields-card" style="display: none;">
                            <h6 class="fw-bold text-danger mb-3"><i class="fas fa-lock me-2"></i>Alasan Pembekuan Akun</h6>
                            <div class="mb-2">
                                <label for="single_terminal_reason" class="form-label fw-bold">Alasan Pembekuan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="terminal_reason" id="single_terminal_reason" rows="3" placeholder="Masukkan alasan mengapa akun mahasiswa ini dibekukan..."></textarea>
                                <small class="text-muted">Alasan ini akan dicatat dalam riwayat status mahasiswa.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="terminalSingleSubmitBtn">
                            <i class="fas fa-handshake me-1"></i> Simpan Dispensasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Auto-Terminal Check Modal -->
    <div class="modal fade" id="autoTerminalModal" tabindex="-1" role="dialog" aria-labelledby="autoTerminalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="autoTerminalModalLabel">
                        <i class="fas fa-robot text-warning me-2"></i>Auto-Terminal Check - Cek Status Tagihan SPP
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Loading State -->
                    <div id="autoTerminalLoading" class="text-center py-5">
                        <div class="spinner-border text-warning" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="mt-3">
                            <h6>Sedang menganalisis status tagihan mahasiswa...</h6>
                            <p class="text-muted">Mohon tunggu, proses ini mungkin memakan waktu beberapa detik.</p>
                        </div>
                    </div>

                    <!-- Results -->
                    <div id="autoTerminalResults" style="display: none;">
                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-light-danger">
                                    <div class="card-body text-center">
                                        <i class="fas fa-lock fa-2x text-danger mb-2"></i>
                                        <h4 class="mb-1" id="willTerminateCount">0</h4>
                                        <small>Akan Dibekukan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-success">
                                    <div class="card-body text-center">
                                        <i class="fas fa-unlock fa-2x text-success mb-2"></i>
                                        <h4 class="mb-1" id="willReactivateCount">0</h4>
                                        <small>Akan Dicairkan</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-info">
                                    <div class="card-body text-center">
                                        <i class="fas fa-check fa-2x text-info mb-2"></i>
                                        <h4 class="mb-1" id="alreadyProcessedCount">0</h4>
                                        <small>Sudah Sesuai</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-warning">
                                    <div class="card-body text-center">
                                        <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                        <h4 class="mb-1" id="totalProcessedCount">0</h4>
                                        <small>Total Diproses</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabs for different results -->
                        <ul class="nav nav-tabs" id="autoTerminalTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="terminate-tab" data-bs-toggle="tab" data-bs-target="#terminate-pane" type="button" role="tab">
                                    <i class="fas fa-lock text-danger me-1"></i>Akan Dibekukan (<span id="terminateTabCount">0</span>)
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reactivate-tab" data-bs-toggle="tab" data-bs-target="#reactivate-pane" type="button" role="tab">
                                    <i class="fas fa-unlock text-success me-1"></i>Akan Dicairkan (<span id="reactivateTabCount">0</span>)
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="autoTerminalTabContent">
                            <!-- Students to be terminated -->
                            <div class="tab-pane fade show active" id="terminate-pane" role="tabpanel">
                                <div class="alert alert-danger">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Mahasiswa Berikut Akan Di-Terminal</h6>
                                    <p class="mb-0">Mahasiswa dengan tunggakan SPP lebih dari 60 hari akan di-terminal otomatis.</p>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>NIM</th>
                                                <th>Program Studi</th>
                                                <th>Semester</th>
                                                <th>Tunggakan</th>
                                                <th>Total Tunggakan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="terminateList">
                                            <!-- Will be populated by JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Students to be reactivated -->
                            <div class="tab-pane fade" id="reactivate-pane" role="tabpanel">
                                <div class="alert alert-success">
                                    <h6><i class="fas fa-check me-2"></i>Mahasiswa Berikut Akan Direaktivasi</h6>
                                    <p class="mb-0">Mahasiswa yang sudah melunasi tunggakan SPP akan direaktivasi otomatis.</p>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>NIM</th>
                                                <th>Program Studi</th>
                                                <th>Semester</th>
                                                <th>Alasan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="reactivateList">
                                            <!-- Will be populated by JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Execution Results -->
                    <div id="executionResults" style="display: none;">
                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle me-2"></i>Auto-Terminal Check Selesai!</h6>
                            <p class="mb-0">Proses auto-terminal telah selesai dijalankan.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light-danger">
                                    <div class="card-body text-center">
                                        <i class="fas fa-ban fa-2x text-danger mb-2"></i>
                                        <h4 class="mb-1" id="actualTerminatedCount">0</h4>
                                        <small>Mahasiswa Di-Terminal</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light-success">
                                    <div class="card-body text-center">
                                        <i class="fas fa-unlock fa-2x text-success mb-2"></i>
                                        <h4 class="mb-1" id="actualReactivatedCount">0</h4>
                                        <small>Mahasiswa Direaktivasi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <p id="executionMessage" class="text-center"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-warning" id="executeAutoTerminalBtn" style="display: none;">
                        <i class="fas fa-play me-1"></i>Jalankan Auto-Terminal
                    </button>
                    <button type="button" class="btn btn-primary" id="refreshPageBtn" style="display: none;">
                        <i class="fas fa-refresh me-1"></i>Refresh Halaman
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Terminal Modal -->
    <div class="modal fade" id="bulkTerminalModal" tabindex="-1" role="dialog" aria-labelledby="bulkTerminalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="bulkTerminalForm" method="POST" action="{{ route($spref . 'akademik.data-akademik-mahasiswa-bulk-terminal') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkTerminalModalLabel">
                            <i class="fas fa-user-shield text-primary me-2"></i>Pengaturan Status Akun & Dispensasi Massal
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-users-cog me-2"></i>Konfirmasi Aksi Massal</h6>
                            <p class="mb-0">Anda akan mengubah status <strong id="bulkSelectedCount">0</strong> mahasantri yang dipilih.</p>
                        </div>

                        <!-- Action Selection -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Aksi:</label>
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="form-check p-2 border rounded">
                                        <input class="form-check-input ms-1 me-2" type="radio" name="bulk_action" id="bulkDispensation" value="grant_dispensation" checked>
                                        <label class="form-check-label w-100 cursor-pointer" for="bulkDispensation">
                                            <strong class="text-primary"><i class="fas fa-handshake me-1"></i> Beri Dispensasi Massal (Rekomendasi)</strong>
                                            <div class="small text-muted">Buka akses sementara untuk mahasiswa menunggak dengan batas tanggal perjanjian pelunasan. Sistem otomatis <strong>tidak akan</strong> membekukan akun sampai tanggal batas berakhir.</div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check p-2 border rounded">
                                        <input class="form-check-input ms-1 me-2" type="radio" name="bulk_action" id="bulkActivate" value="activate">
                                        <label class="form-check-label w-100 cursor-pointer" for="bulkActivate">
                                            <strong class="text-danger"><i class="fas fa-lock me-1"></i> Bekukan Akun</strong>
                                            <div class="small text-muted">Kunci akses mahasiswa dari pengisian KRS, KHS, dan layanan akademik lainnya.</div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check p-2 border rounded">
                                        <input class="form-check-input ms-1 me-2" type="radio" name="bulk_action" id="bulkDeactivate" value="deactivate">
                                        <label class="form-check-label w-100 cursor-pointer" for="bulkDeactivate">
                                            <strong class="text-success"><i class="fas fa-unlock me-1"></i> Cairkan Akun (Buka Pembekuan Penuh)</strong>
                                            <div class="small text-muted">Pulihkan akun secara penuh. (Perhatian: jika mahasiswa masih punya tunggakan SPP & tanpa dispensasi, sistem otomatis akan membekukan kembali saat login/akses menu).</div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dispensation Fields (Shown when grant_dispensation) -->
                        <div class="mb-3 p-3 border rounded bg-light" id="bulkDispensationGroup">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-calendar-check me-2"></i>Detail Perjanjian Dispensasi Massal</h6>
                            <div class="mb-3">
                                <label for="bulk_dispensation_until" class="form-label fw-bold">Batas Tanggal Dispensasi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="bulk_dispensation_until" id="bulk_dispensation_until" min="{{ date('Y-m-d') }}" required>
                                <small class="text-muted">Sampai tanggal berapa mahasiswa diberikan izin akses sebelum dibekukan kembali otomatis jika belum lunas.</small>
                            </div>
                            <div class="mb-2">
                                <label for="bulk_dispensation_reason" class="form-label fw-bold">Nomor Surat / Catatan Perjanjian Pelunasan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="bulk_dispensation_reason" id="bulk_dispensation_reason" rows="2" 
                                          placeholder="Contoh: Kesepakatan Dispensasi Massal SPP s/d akhir bulan..." required></textarea>
                                <small class="text-muted">Keterangan ini dicatat dalam sistem untuk seluruh mahasiswa yang dipilih.</small>
                            </div>
                        </div>

                        <!-- Reason (for activation) -->
                        <div class="mb-3" id="bulkReasonGroup" style="display: none;">
                            <label for="bulk_terminal_reason" class="form-label fw-bold">Alasan Pembekuan <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="bulk_terminal_reason" id="bulk_terminal_reason" rows="3" 
                                      placeholder="Masukkan alasan pembekuan akun mahasantri..."></textarea>
                            <small class="text-muted">Alasan ini akan dicatat dalam sistem untuk keperluan audit.</small>
                        </div>

                        <!-- Selected Students List -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mahasiswa yang Dipilih:</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <div id="selectedStudentsList">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                            </div>
                        </div>

                        <!-- Warning Messages -->
                        <div id="bulkDispensationWarning" class="alert alert-primary">
                            <p class="mb-1"><i class="fas fa-info-circle me-1"></i> <strong>Perlindungan Sistem Otomatis:</strong></p>
                            <p class="mb-0 small">Mahasiswa yang diberikan dispensasi dapat mengakses KRS, KHS, dan fitur akademik lainnya hingga batas tanggal yang ditentukan, dan <strong>tidak akan dibekukan kembali</strong> oleh sistem pengecekan otomatis selama masa dispensasi masih aktif.</p>
                        </div>

                        <div id="bulkActivateWarning" class="alert alert-danger" style="display: none;">
                            <p class="mb-2">Setelah akun dibekukan, mahasiswa yang dipilih <strong>TIDAK DAPAT</strong>:</p>
                            <ul class="mb-0 small">
                                <li><i class="fas fa-times text-danger me-1"></i> Mengisi KRS (Kartu Rencana Studi)</li>
                                <li><i class="fas fa-times text-danger me-1"></i> Mengakses KHS (Kartu Hasil Studi)</li>
                                <li><i class="fas fa-times text-danger me-1"></i> Mengakses fitur akademik lainnya</li>
                            </ul>
                        </div>

                        <div id="bulkDeactivateWarning" class="alert alert-warning" style="display: none;">
                            <p class="mb-1"><strong>Perhatian:</strong> Pembukaan pembekuan penuh tanpa tanggal dispensasi.</p>
                            <p class="mb-0 small">Jika mahasiswa yang dipilih masih memiliki tagihan SPP tertunggak, sistem otomatis dapat membekukan akun mereka kembali saat login atau berpindah halaman.</p>
                        </div>

                        <!-- Hidden input for selected students -->
                        <input type="hidden" name="selected_students" id="selectedStudentsInput">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="bulkTerminalSubmitBtn">
                            <i class="fas fa-handshake me-1"></i> Beri Dispensasi Massal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Single Shared Graduate Modal -->
    <div class="modal fade" id="graduateSingleModal" tabindex="-1" role="dialog" aria-labelledby="graduateSingleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="graduateSingleForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="graduateSingleModalLabel">
                            <i class="fas fa-graduation-cap text-info me-2"></i>Luluskan Mahasiswa
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Konfirmasi Kelulusan</h6>
                            <p class="mb-2">Anda akan meluluskan mahasiswa <strong id="graduateStudentName"></strong> (<span id="graduateStudentNim"></span>).</p>
                            <ul class="mb-0">
                                <li><strong>Program Studi:</strong> <span id="graduateStudentProdi"></span></li>
                                <li><strong>Semester:</strong> <span id="graduateStudentSemester"></span></li>
                                <li><strong>Status:</strong> <span id="graduateStudentStatus"></span></li>
                            </ul>
                        </div>
                        
                        <div class="mb-3">
                            <label for="single_graduation_date" class="form-label">Tanggal Kelulusan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="graduation_date" id="single_graduation_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="single_graduation_note" class="form-label">Catatan Kelulusan</label>
                            <textarea class="form-control" name="graduation_note" id="single_graduation_note" rows="3" 
                                      placeholder="Catatan tambahan untuk kelulusan (opsional)..."></textarea>
                            <small class="text-muted">Catatan ini akan disimpan dalam sistem untuk keperluan dokumentasi.</small>
                        </div>
                        
                        <div class="alert alert-success">
                            <p class="mb-2">Setelah diluluskan, mahasiswa akan:</p>
                            <ul class="mb-0">
                                <li><i class="fas fa-check text-success me-1"></i> Status berubah menjadi <strong>Alumni</strong></li>
                                <li><i class="fas fa-check text-success me-1"></i> Mendapat akses ke portal alumni</li>
                                <li><i class="fas fa-check text-success me-1"></i> Dapat mengunduh transkrip nilai</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-graduation-cap me-1"></i> Luluskan Mahasiswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Graduation Modal -->
    <div class="modal fade" id="bulkGraduationModal" tabindex="-1" role="dialog" aria-labelledby="bulkGraduationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="bulkGraduationForm" method="POST" action="{{ route($spref . 'akademik.data-akademik-mahasiswa-bulk-graduate') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkGraduationModalLabel">
                            <i class="fas fa-graduation-cap text-info me-2"></i>Kelulusan Massal Mahasiswa
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Konfirmasi Kelulusan Massal</h6>
                            <p class="mb-2">Anda akan meluluskan <strong><span id="bulkGraduateSelectedCount">0</span> mahasiswa</strong> yang dipilih.</p>
                        </div>

                        <div class="mb-3">
                            <label for="bulk_graduation_date" class="form-label">Tanggal Kelulusan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="bulk_graduation_date" id="bulk_graduation_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="bulk_graduation_note" class="form-label">Catatan Kelulusan</label>
                            <textarea class="form-control" name="bulk_graduation_note" id="bulk_graduation_note" rows="3" 
                                      placeholder="Catatan tambahan untuk kelulusan massal (opsional)..."></textarea>
                            <small class="text-muted">Catatan ini akan disimpan untuk semua mahasiswa yang diluluskan.</small>
                        </div>

                        <!-- Selected Students List -->
                        <div class="mb-3">
                            <label class="form-label">Mahasiswa yang Akan Diluluskan:</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <div id="selectedGraduateStudentsList">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-success">
                            <p class="mb-2">Setelah diluluskan, mahasiswa yang dipilih akan:</p>
                            <ul class="mb-0">
                                <li><i class="fas fa-check text-success me-1"></i> Status berubah menjadi <strong>Alumni</strong></li>
                                <li><i class="fas fa-check text-success me-1"></i> Mendapat akses ke portal alumni</li>
                                <li><i class="fas fa-check text-success me-1"></i> Dapat mengunduh transkrip nilai</li>
                            </ul>
                        </div>

                        <!-- Hidden input for selected students -->
                        <input type="hidden" name="selected_students" id="selectedGraduateStudentsInput">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-graduation-cap me-1"></i> Luluskan Mahasiswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('dist/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/graduation-management.js') }}"></script>
    
    <!-- Import Results JavaScript -->
    <script>
        // Configuration for import results
        window.importResultsRoute = '{{ route($spref . "akademik.data-akademik-mahasiswa-import-results") }}';
        window.checkImportResults = @json(session('import_success') || session('import_error') ? true : false);
    </script>
    <script src="{{ asset('js/import-results.js') }}"></script>

    <script>
        // Universal robust modal open/hide helpers compatible with Bootstrap 5 and jQuery
        function showModalSafe(modalId) {
            const rawId = modalId.replace('#', '');
            const el = document.getElementById(rawId);
            if (!el) {
                console.warn('Modal element not found:', modalId);
                return;
            }
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            } else if (window.$ && $.fn && typeof $.fn.modal === 'function') {
                $(el).modal('show');
            } else {
                el.classList.add('show');
                el.style.display = 'block';
                el.removeAttribute('aria-hidden');
                el.setAttribute('aria-modal', 'true');
                document.body.classList.add('modal-open');
                let backdrop = document.getElementById(rawId + '-backdrop');
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.id = rawId + '-backdrop';
                    document.body.appendChild(backdrop);
                }
            }
        }

        function hideModalSafe(modalId) {
            const rawId = modalId.replace('#', '');
            const el = document.getElementById(rawId);
            if (!el) return;
            if (window.bootstrap && bootstrap.Modal) {
                const inst = bootstrap.Modal.getInstance(el);
                if (inst) inst.hide();
                else {
                    el.classList.remove('show');
                    el.style.display = 'none';
                }
            } else if (window.$ && $.fn && typeof $.fn.modal === 'function') {
                $(el).modal('hide');
            } else {
                el.classList.remove('show');
                el.style.display = 'none';
                el.setAttribute('aria-hidden', 'true');
                el.removeAttribute('aria-modal');
                document.body.classList.remove('modal-open');
                const backdrop = document.getElementById(rawId + '-backdrop');
                if (backdrop) backdrop.remove();
            }
        }

        $(document).ready(function() {
            // Pre-cache all row attributes into memory before DataTable manipulates DOM
            var studentRowsData = [];
            $('#mahasiswaTable tbody tr').each(function(index) {
                var tr = $(this);
                studentRowsData.push({
                    fullText: tr.text().toLowerCase(),
                    prodiId: String(tr.attr('data-prodi-id') || ''),
                    kelasId: String(tr.attr('data-kelas-id') || ''),
                    semester: String(tr.attr('data-semester') || ''),
                    takhasus: String(tr.attr('data-takhasus') || '').toLowerCase(),
                    status: String(tr.attr('data-status') !== undefined ? tr.attr('data-status') : ''),
                    terminal: String(tr.attr('data-terminal') || ''),
                    hasNim: String(tr.attr('data-has-nim') || ''),
                    hasKelas: String(tr.attr('data-has-kelas') || '')
                });
            });

            // High-performance filter cache in pure memory
            var activeFilters = {
                search: String($('#search').val() || '').toLowerCase().trim(),
                prodiId: String($('#prodi_filter').val() || '').trim(),
                kelasId: String($('#kelas_filter').val() || '').trim(),
                semester: String($('#semester_filter').val() || '').trim(),
                takhasus: String($('#takhasus_filter').val() || '').toLowerCase().trim(),
                status: $('#status_filter').val() !== null && $('#status_filter').val() !== undefined ? String($('#status_filter').val()).trim() : '',
                terminal: $('#terminal_filter').val() !== null && $('#terminal_filter').val() !== undefined ? String($('#terminal_filter').val()).trim() : ''
            };

            function syncFiltersFromDOM() {
                activeFilters.search = String($('#search').val() || '').toLowerCase().trim();
                activeFilters.prodiId = String($('#prodi_filter').val() || '').trim();
                activeFilters.kelasId = String($('#kelas_filter').val() || '').trim();
                activeFilters.semester = String($('#semester_filter').val() || '').trim();
                activeFilters.takhasus = String($('#takhasus_filter').val() || '').toLowerCase().trim();
                var st = $('#status_filter').val();
                activeFilters.status = (st !== null && st !== undefined) ? String(st).trim() : '';
                var tm = $('#terminal_filter').val();
                activeFilters.terminal = (tm !== null && tm !== undefined) ? String(tm).trim() : '';
            }

            // Register custom filter using pre-cached memory data (100% immune to detached DOM nodes / paging)
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var tableId = settings.sTableId || (settings.nTable ? settings.nTable.id : '');
                if (tableId !== 'mahasiswaTable') {
                    return true;
                }
                
                var row = studentRowsData[dataIndex];
                if (!row) return true;
                
                // Live text search across name, NIM, email, etc.
                if (activeFilters.search && row.fullText.indexOf(activeFilters.search) === -1) {
                    return false;
                }
                if (activeFilters.prodiId && row.prodiId !== activeFilters.prodiId) {
                    return false;
                }
                if (activeFilters.kelasId && row.kelasId !== activeFilters.kelasId) {
                    return false;
                }
                if (activeFilters.semester && row.semester !== activeFilters.semester) {
                    return false;
                }
                if (activeFilters.takhasus && row.takhasus.indexOf(activeFilters.takhasus) === -1) {
                    return false;
                }
                if (activeFilters.status !== '' && row.status !== activeFilters.status) {
                    return false;
                }
                if (activeFilters.terminal !== '' && row.terminal !== activeFilters.terminal) {
                    return false;
                }
                
                return true;
            });

            // Initialize DataTable for Mahasantri ONCE (fast, no heavy responsive reflows)
            var mhsDataTable = null;
            try {
                mhsDataTable = $('#mahasiswaTable').DataTable({
                    searching: true,
                    dom: 'lrtip',
                    autoWidth: false,
                    language: {
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                        infoEmpty: "Tidak ada data yang tersedia",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                    order: [[1, 'asc']],
                    columnDefs: [
                        { orderable: false, targets: [0, -1] }
                    ],
                    drawCallback: function(settings) {
                        var api = this.api();
                        var filteredIndexes = api.rows({ search: 'applied' }).indexes().toArray();
                        var totalCount = filteredIndexes.length;
                        var hasNimCount = 0;
                        var noNimCount = 0;
                        var hasKelasCount = 0;

                        for (var i = 0; i < totalCount; i++) {
                            var idx = filteredIndexes[i];
                            var item = studentRowsData[idx];
                            if (item) {
                                if (item.hasNim === '1') {
                                    hasNimCount++;
                                } else {
                                    noNimCount++;
                                }
                                if (item.hasKelas === '1') {
                                    hasKelasCount++;
                                }
                            }
                        }

                        $('#statTotalMhs').text(totalCount);
                        $('#statSudahNIM').text(hasNimCount);
                        $('#statBelumNIM').text(noNimCount);
                        $('#statSudahKelas').text(hasKelasCount);
                    }
                });
            } catch (dtInitErr) {
                console.warn('DataTable init warning, falling back to direct DOM mode:', dtInitErr);
            }

            // Safe filter trigger that supports DataTable and Direct DOM fallback
            function applyAkademikFilter() {
                syncFiltersFromDOM();
                if (mhsDataTable && typeof mhsDataTable.draw === 'function') {
                    try {
                        mhsDataTable.draw();
                    } catch (e) {
                        console.warn('DataTable draw failed, using directDOMFilter fallback:', e);
                        directDOMFilter();
                    }
                } else {
                    directDOMFilter();
                }
            }

            function directDOMFilter() {
                syncFiltersFromDOM();
                var search = activeFilters.search;
                var count = 0, nimCount = 0, noNimCount = 0, kelasCount = 0;

                $('#mahasiswaTable tbody tr').each(function(i) {
                    var tr = $(this);
                    var item = studentRowsData[i];
                    if (!item) return;

                    var match = true;
                    if (search && item.fullText.indexOf(search) === -1) match = false;
                    if (activeFilters.prodiId && item.prodiId !== activeFilters.prodiId) match = false;
                    if (activeFilters.kelasId && item.kelasId !== activeFilters.kelasId) match = false;
                    if (activeFilters.semester && item.semester !== activeFilters.semester) match = false;
                    if (activeFilters.takhasus && item.takhasus.indexOf(activeFilters.takhasus) === -1) match = false;
                    if (activeFilters.status !== '' && item.status !== activeFilters.status) match = false;
                    if (activeFilters.terminal !== '' && item.terminal !== activeFilters.terminal) match = false;

                    if (match) {
                        tr.show();
                        count++;
                        if (item.hasNim === '1') nimCount++; else noNimCount++;
                        if (item.hasKelas === '1') kelasCount++;
                    } else {
                        tr.hide();
                    }
                });

                $('#statTotalMhs').text(count);
                $('#statSudahNIM').text(nimCount);
                $('#statBelumNIM').text(noNimCount);
                $('#statSudahKelas').text(kelasCount);
            }

            // If initial search exists from URL
            if ($('#search').val()) {
                applyAkademikFilter();
            }

            // Real-time Instant Search (Debounced 100ms) - live filtering as you type without reloading!
            var searchDebounceTimer = null;
            $('#search').on('input change search keyup paste', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function() {
                    applyAkademikFilter();
                }, 100);
            });

            // Enter key triggers immediate search without delay (prevent page reload)
            $('#search').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchDebounceTimer);
                    applyAkademikFilter();
                    return false;
                }
            });

            // Instant redraw when ANY dropdown filter changes
            $('#prodi_filter, #kelas_filter, #semester_filter, #takhasus_filter, #status_filter, #terminal_filter').on('change', function() {
                applyAkademikFilter();
            });

            // Filter button click (instant without reload)
            $('#applyFilterBtn').on('click', function(e) {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                applyAkademikFilter();
            });

            // Reset button click (instant reset without reload)
            $('#resetFilterBtn').on('click', function(e) {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                $('#search').val('');
                $('#prodi_filter, #kelas_filter, #semester_filter, #takhasus_filter, #status_filter, #terminal_filter').val('');
                applyAkademikFilter();
            });

            // Prevent ANY form submit to avoid slow page reloads
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                applyAkademikFilter();
                return false;
            });

            // Checkbox functionality
            let selectedStudents = [];

            // Select All checkbox
            $('#selectAll').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.student-checkbox').prop('checked', isChecked);
                updateSelectedStudents();
            });

            // Individual checkbox change
            $(document).on('change', '.student-checkbox', function() {
                updateSelectedStudents();
                
                // Update select all checkbox state
                const totalCheckboxes = $('.student-checkbox').length;
                const checkedCheckboxes = $('.student-checkbox:checked').length;
                
                if (checkedCheckboxes === 0) {
                    $('#selectAll').prop('indeterminate', false).prop('checked', false);
                } else if (checkedCheckboxes === totalCheckboxes) {
                    $('#selectAll').prop('indeterminate', false).prop('checked', true);
                } else {
                    $('#selectAll').prop('indeterminate', true);
                }
            });

            // Update selected students array and UI
            function updateSelectedStudents() {
                selectedStudents = [];
                let graduationEligibleCount = 0;
                
                $('.student-checkbox:checked').each(function() {
                    const semester = parseInt($(this).data('semester')) || 0;
                    const status = parseInt($(this).data('status'));
                    
                    selectedStudents.push({
                        code: $(this).val(),
                        name: $(this).data('name'),
                        terminal: $(this).data('terminal'),
                        dispensation: $(this).data('dispensation') == '1',
                        semester: semester,
                        status: status
                    });
                    
                    // Check if eligible for graduation (status = 1 (active) and semester >= 7)
                    if (status === 1 && semester >= 7) {
                        graduationEligibleCount++;
                    }
                });

                // Update UI
                const count = selectedStudents.length;
                $('#selectedCount').text(count);
                $('#selectedCountMobile').text(count);
                $('#selectedGraduateCount').text(graduationEligibleCount);
                $('#selectedGraduateCountMobile').text(graduationEligibleCount);
                
                if (count > 0) {
                    $('#bulkActionsGroup').show();
                    $('#bulkActionsMobile').show();
                } else {
                    $('#bulkActionsGroup').hide();
                    $('#bulkActionsMobile').hide();
                }
            }

            // Bulk Terminal Button Click (Desktop and Mobile)
            $('#bulkTerminalBtn, #bulkTerminalBtnMobile').on('click', function() {
                if (selectedStudents.length === 0) {
                    alert('Pilih minimal satu mahasiswa untuk melakukan pembekuan massal.');
                    return;
                }

                // Update modal content
                $('#bulkSelectedCount').text(selectedStudents.length);
                
                // Populate selected students list
                let studentsList = '';
                selectedStudents.forEach(function(student, index) {
                    let terminalStatus = '<span class="badge bg-success text-white ms-2">Aktif</span>';
                    if (student.dispensation) {
                        terminalStatus = '<span class="badge bg-primary text-white ms-2"><i class="fas fa-handshake me-1"></i>Dispensasi</span>';
                    } else if (student.terminal == '1') {
                        terminalStatus = '<span class="badge bg-danger text-white ms-2"><i class="fas fa-lock me-1"></i>Dibekukan</span>';
                    }
                    
                    studentsList += `
                        <div class="d-flex justify-content-between align-items-center py-1 ${index > 0 ? 'border-top' : ''}">
                            <span>${student.name}</span>
                            ${terminalStatus}
                        </div>
                    `;
                });
                $('#selectedStudentsList').html(studentsList);

                // Set selected students in hidden input
                $('#selectedStudentsInput').val(JSON.stringify(selectedStudents.map(s => s.code)));

                // Show modal
                showModalSafe('bulkTerminalModal');
            });

            // Bulk Graduate Button Click (Desktop and Mobile)
            $('#bulkGraduateBtn, #bulkGraduateBtnMobile').on('click', function() {
                // Filter only eligible students (status = 1 and semester >= 7)
                const eligibleStudents = selectedStudents.filter(function(student) {
                    return student.status === 1 && student.semester >= 7;
                });

                if (eligibleStudents.length === 0) {
                    alert('Tidak ada mahasiswa yang memenuhi syarat kelulusan (harus mahasiswa aktif semester 7 ke atas).');
                    return;
                }

                // Update modal content
                $('#bulkGraduateSelectedCount').text(eligibleStudents.length);
                
                // Populate selected students list
                let studentsList = '';
                eligibleStudents.forEach(function(student, index) {
                    studentsList += `
                        <div class="d-flex justify-content-between align-items-center py-1 ${index > 0 ? 'border-top' : ''}">
                            <span>${student.name}</span>
                            <span class="badge bg-info text-white ms-2">Semester ${student.semester}</span>
                        </div>
                    `;
                });
                $('#selectedGraduateStudentsList').html(studentsList);

                // Set selected students in hidden input
                $('#selectedGraduateStudentsInput').val(JSON.stringify(eligibleStudents.map(s => s.code)));

                // Show modal
                showModalSafe('bulkGraduationModal');
            });

            // Bulk action radio button change
            $('input[name="bulk_action"]').on('change', function() {
                const action = $(this).val();
                
                if (action === 'grant_dispensation') {
                    $('#bulkDispensationGroup').show();
                    $('#bulk_dispensation_until').prop('required', true);
                    $('#bulk_dispensation_reason').prop('required', true);
                    $('#bulkReasonGroup').hide();
                    $('#bulk_terminal_reason').prop('required', false);
                    $('#bulkDispensationWarning').show();
                    $('#bulkActivateWarning').hide();
                    $('#bulkDeactivateWarning').hide();
                    $('#bulkTerminalSubmitBtn').removeClass('btn-danger btn-warning').addClass('btn-primary')
                        .html('<i class="fas fa-handshake me-1"></i> Beri Dispensasi Massal');
                } else if (action === 'activate') {
                    $('#bulkDispensationGroup').hide();
                    $('#bulk_dispensation_until').prop('required', false);
                    $('#bulk_dispensation_reason').prop('required', false);
                    $('#bulkReasonGroup').show();
                    $('#bulk_terminal_reason').prop('required', true);
                    $('#bulkDispensationWarning').hide();
                    $('#bulkActivateWarning').show();
                    $('#bulkDeactivateWarning').hide();
                    $('#bulkTerminalSubmitBtn').removeClass('btn-primary btn-warning').addClass('btn-danger')
                        .html('<i class="fas fa-lock me-1"></i> Bekukan Akun');
                } else {
                    $('#bulkDispensationGroup').hide();
                    $('#bulk_dispensation_until').prop('required', false);
                    $('#bulk_dispensation_reason').prop('required', false);
                    $('#bulkReasonGroup').hide();
                    $('#bulk_terminal_reason').prop('required', false);
                    $('#bulkDispensationWarning').hide();
                    $('#bulkActivateWarning').hide();
                    $('#bulkDeactivateWarning').show();
                    $('#bulkTerminalSubmitBtn').removeClass('btn-primary btn-danger').addClass('btn-warning')
                        .html('<i class="fas fa-unlock me-1"></i> Cairkan Akun');
                }
            });

            // Reset modal when closed
            $('#bulkTerminalModal').on('hidden.bs.modal', function() {
                $('#bulkDispensation').prop('checked', true).trigger('change');
                $('#bulk_dispensation_until').val('');
                $('#bulk_dispensation_reason').val('');
                $('#bulk_terminal_reason').val('');
            });


            // Function to load takhasus options
            function loadTakhasusOptions(prodiId, takhasusSelect, currentTakhasusId) {
                takhasusSelect.html('<option value="">Pilih Takhasus</option>');
                
                if (!prodiId) {
                    return;
                }
                
                takhasusSelect.html('<option value="">Loading...</option>');
                
                $.ajax({
                    url: '{{ route($spref . "akademik.get-takhasus-options") }}',
                    type: 'GET',
                    data: { prodi_id: prodiId },
                    success: function(data) {
                        takhasusSelect.html('<option value="">Pilih Takhasus</option>');
                        
                        if (data && data.length > 0) {
                            $.each(data, function(index, option) {
                                const selected = option.id == currentTakhasusId ? 'selected' : '';
                                takhasusSelect.append(`<option value="${option.id}" ${selected}>${option.name}</option>`);
                            });
                        } else {
                            takhasusSelect.append('<option value="" disabled>Tidak ada takhasus tersedia</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading takhasus:', error);
                        takhasusSelect.html('<option value="">Error loading takhasus</option>');
                    }
                });
            }

            // Auto-Terminal Check functionality (Desktop and Mobile)
            $('#autoTerminalCheckBtn, #autoTerminalCheckBtnMobile, #dryRunBtn, #dryRunBtnMobile').on('click', function() {
                performAutoTerminalCheck(true); // Dry run
            });

            $('#executeBtn, #executeBtnMobile').on('click', function() {
                performAutoTerminalCheck(false); // Actual execution
            });

            $('#executeAutoTerminalBtn').on('click', function() {
                performAutoTerminalCheck(false); // Execute from modal
            });

            $('#refreshPageBtn').on('click', function() {
                location.reload();
            });

            function performAutoTerminalCheck(dryRun = true) {
                // Show modal
                showModalSafe('autoTerminalModal');
                
                // Reset modal state
                $('#autoTerminalLoading').show();
                $('#autoTerminalResults').hide();
                $('#executionResults').hide();
                $('#executeAutoTerminalBtn').hide();
                $('#refreshPageBtn').hide();

                // Make AJAX request
                $.ajax({
                    url: '{{ route($spref . "akademik.data-akademik-mahasiswa-auto-terminal") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        dry_run: dryRun
                    },
                    success: function(response) {
                        $('#autoTerminalLoading').hide();
                        
                        if (response.success) {
                            if (response.dry_run) {
                                // Show preview results
                                showPreviewResults(response);
                            } else {
                                // Show execution results
                                showExecutionResults(response);
                            }
                        } else {
                            showError(response.message || 'Terjadi kesalahan saat melakukan auto-terminal check.');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#autoTerminalLoading').hide();
                        let errorMessage = 'Terjadi kesalahan sistem.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        showError(errorMessage);
                    }
                });
            }

            function showPreviewResults(response) {
                // Update counts
                $('#willTerminateCount').text(response.terminate_count || 0);
                $('#willReactivateCount').text(response.reactivate_count || 0);
                $('#alreadyProcessedCount').text(0);
                $('#totalProcessedCount').text((response.terminate_count || 0) + (response.reactivate_count || 0));
                
                // Update tab counts
                $('#terminateTabCount').text(response.terminate_count || 0);
                $('#reactivateTabCount').text(response.reactivate_count || 0);

                // Populate terminate list
                let terminateHtml = '';
                if (response.would_terminate && response.would_terminate.length > 0) {
                    response.would_terminate.forEach(function(student) {
                        terminateHtml += `
                            <tr>
                                <td>${student.name}</td>
                                <td>${student.nim}</td>
                                <td>${student.prodi}</td>
                                <td>${student.semester}</td>
                                <td>${student.unpaid_count} tagihan</td>
                                <td>Rp ${new Intl.NumberFormat('id-ID').format(student.unpaid_amount)}</td>
                            </tr>
                        `;
                    });
                } else {
                    terminateHtml = '<tr><td colspan="6" class="text-center text-muted">Tidak ada mahasiswa yang akan dibekukan</td></tr>';
                }
                $('#terminateList').html(terminateHtml);

                // Populate reactivate list
                let reactivateHtml = '';
                if (response.would_reactivate && response.would_reactivate.length > 0) {
                    response.would_reactivate.forEach(function(student) {
                        reactivateHtml += `
                            <tr>
                                <td>${student.name}</td>
                                <td>${student.nim}</td>
                                <td>${student.prodi}</td>
                                <td>${student.semester}</td>
                                <td>${student.reason}</td>
                            </tr>
                        `;
                    });
                } else {
                    reactivateHtml = '<tr><td colspan="5" class="text-center text-muted">Tidak ada mahasiswa yang akan direaktivasi</td></tr>';
                }
                $('#reactivateList').html(reactivateHtml);

                // Show results and execute button
                $('#autoTerminalResults').show();
                if ((response.terminate_count || 0) > 0 || (response.reactivate_count || 0) > 0) {
                    $('#executeAutoTerminalBtn').show();
                }
            }

            function showExecutionResults(response) {
                // Update counts
                $('#actualTerminatedCount').text(response.terminated_count || 0);
                $('#actualReactivatedCount').text(response.reactivated_count || 0);
                
                // Update message
                $('#executionMessage').text(response.message || 'Auto-check pembekuan akun selesai.');

                // Show results and refresh button
                $('#executionResults').show();
                $('#refreshPageBtn').show();

                // Show success notification
                Swal.fire({
                    icon: 'success',
                    title: 'Auto-Check Selesai!',
                    text: response.message || 'Proses auto-check pembekuan akun telah selesai.',
                    confirmButtonText: 'OK'
                });
            }

            function showError(message) {
                $('#autoTerminalLoading').hide();
                $('#autoTerminalResults').hide();
                $('#executionResults').hide();
                
                // Show error in modal body
                const errorHtml = `
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan</h6>
                        <p class="mb-0">${message}</p>
                    </div>
                `;
                $('#autoTerminalModal .modal-body').html(errorHtml);

                // Show error notification
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: message,
                    confirmButtonText: 'OK'
                });
            }

            // Handle program studi change in single Edit Academic modal
            $('#modal_edit_prodi_id').on('change', function() {
                const prodiId = $(this).val();
                loadTakhasusOptions(prodiId, $('#modal_edit_takhasus_id'), '');
            });

            // Trigger Single Edit Academic Modal
            $(document).on('click', '.btn-edit-academic', function(e) {
                e.preventDefault();
                const btn = $(this);
                const code = btn.data('code');
                const name = btn.data('name');
                const nim = btn.data('nim') || '';
                const prodiId = btn.data('prodi-id') || '';
                const kelasId = btn.data('kelas-id') || '';
                const semester = btn.data('semester') || '';
                const takhasusId = btn.data('takhasus-id') || '';

                const actionUrl = '{{ route($spref . "akademik.data-akademik-mahasiswa-update", ":code") }}'.replace(':code', code);
                $('#editAcademicForm').attr('action', actionUrl);
                $('#editAcademicModalLabel').text('Edit Data Akademik - ' + name);
                $('#modal_edit_numb_nim').val(nim);
                $('#modal_edit_prodi_id').val(prodiId);
                $('#modal_edit_kelas_id').val(kelasId);
                $('#modal_edit_semester').val(semester);
                loadTakhasusOptions(prodiId, $('#modal_edit_takhasus_id'), takhasusId);

                showModalSafe('editAcademicModal');
            });

            // Trigger Single Edit Profile Modal with Dynamic JSON fetch
            $(document).on('click', '.btn-edit-profile', function(e) {
                e.preventDefault();
                const btn = $(this);
                const code = btn.data('code');
                const name = btn.data('name');

                $('#editProfileModalLabel').text('Edit Profile Lengkap - ' + name);
                const actionUrl = '{{ route($spref . "akademik.data-akademik-mahasiswa-profile-update", ":code") }}'.replace(':code', code);
                $('#editProfileForm').attr('action', actionUrl);

                $('#editProfileLoading').show();
                $('#editProfileFields').hide();
                $('#btnSaveProfile').prop('disabled', true);
                showModalSafe('editProfileModal');

                const getUrl = '{{ route($spref . "akademik.data-akademik-mahasiswa-profile-get", ":code") }}'.replace(':code', code);
                $.getJSON(getUrl, function(response) {
                    if (response.success && response.data) {
                        const d = response.data;
                        $('#profile_name').val(d.name || '');
                        $('#profile_email').val(d.email || '');
                        $('#profile_phone').val(d.phone || '');
                        $('#profile_bio_gender').val(d.bio_gender || '');
                        $('#profile_bio_placebirth').val(d.bio_placebirth || '');
                        let bDate = d.bio_datebirth || '';
                        if (bDate.includes('T')) bDate = bDate.split('T')[0];
                        else if (bDate.includes(' ')) bDate = bDate.split(' ')[0];
                        $('#profile_bio_datebirth').val(bDate);
                        $('#profile_bio_religion').val(d.bio_religion || '');
                        $('#profile_bio_nationality').val(d.bio_nationality || 'Indonesia');
                        $('#profile_numb_ktp').val(d.numb_ktp || '');
                        $('#profile_numb_kk').val(d.numb_kk || '');
                        $('#profile_numb_nisn').val(d.numb_nisn || '');
                        $('#profile_ktp_addres').val(d.ktp_addres || '');
                        $('#profile_ktp_rt').val(d.ktp_rt || '');
                        $('#profile_ktp_rw').val(d.ktp_rw || '');
                        $('#profile_ktp_village').val(d.ktp_village || '');
                        $('#profile_ktp_subdistrict').val(d.ktp_subdistrict || '');
                        $('#profile_ktp_city').val(d.ktp_city || '');
                        $('#profile_ktp_province').val(d.ktp_province || '');
                        $('#profile_ktp_poscode').val(d.ktp_poscode || '');
                        $('#profile_father_name').val(d.father_name || '');
                        $('#profile_mother_name').val(d.mother_name || '');
                        $('#profile_father_phone').val(d.father_phone || '');
                        $('#profile_mother_phone').val(d.mother_phone || '');
                        $('#profile_father_occupation').val(d.father_occupation || '');
                        $('#profile_mother_occupation').val(d.mother_occupation || '');
                        $('#profile_edu1_type').val(d.edu1_type || 'SMA/SMK');
                        $('#profile_edu1_place').val(d.edu1_place || '');
                        $('#profile_edu1_major').val(d.edu1_major || '');
                        $('#profile_edu1_graduate_year').val(d.edu1_graduate_year || '');
                    }
                    $('#editProfileLoading').hide();
                    $('#editProfileFields').show();
                    $('#btnSaveProfile').prop('disabled', false);
                }).fail(function() {
                    $('#editProfileLoading').hide();
                    $('#editProfileFields').show();
                    $('#btnSaveProfile').prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Profile',
                        text: 'Terjadi kesalahan saat memuat data profile mahasiswa.'
                    });
                });
            });

            // Trigger Single Terminal Modal
            $(document).on('click', '.btn-terminal', function(e) {
                e.preventDefault();
                const btn = $(this);
                const code = btn.data('code');
                const name = btn.data('name');
                const nim = btn.data('nim') || '-';
                const isTerminal = btn.data('is-terminal') == '1';
                const isMarkedTerminated = btn.data('is-marked-terminated') == '1';
                const hasDispensation = btn.data('has-dispensation') == '1';
                const dispUntil = btn.data('dispensation-until') || '';
                const dispUntilFormatted = btn.data('dispensation-until-formatted') || '-';
                const dispReason = btn.data('dispensation-reason') || '';
                const dispBy = btn.data('dispensation-by') || '-';
                const dispDays = btn.data('dispensation-days') || 0;
                const reason = btn.data('reason') || '-';
                const date = btn.data('date') || '-';
                const by = btn.data('by') || '-';

                const actionUrl = '{{ route($spref . "akademik.data-akademik-mahasiswa-terminal-toggle", ":code") }}'.replace(':code', code);
                $('#terminalSingleForm').attr('action', actionUrl);

                $('#terminalStudentNameModal').text(name);
                $('#terminalStudentNimModal').text('NIM: ' + nim);

                // Populate existing info
                $('#dispCurrentUntil').text(dispUntilFormatted);
                $('#dispCurrentDaysLeft').text('(' + dispDays + ' hari lagi)');
                $('#dispCurrentReason').text(dispReason || '-');
                $('#dispCurrentBy').text(dispBy);

                $('#termCurrentReason').text(reason);
                $('#termCurrentDate').text(date);
                $('#termCurrentBy').text(by);

                // Reset inputs
                $('#dispensation_until').val(dispUntil);
                $('#dispensation_reason').val(dispReason);
                $('#single_terminal_reason').val(reason !== '-' ? reason : '');

                if (hasDispensation) {
                    $('#terminalSingleModalLabel').html('<i class="fas fa-handshake text-warning me-2"></i>Status Akun & Dispensasi - ' + name);
                    $('#terminalStudentStatusBadgeContainer').html('<span class="badge bg-warning text-dark"><i class="fas fa-handshake me-1"></i>Dispensasi Aktif</span>');
                    $('#terminalActiveDispensationCard').show();
                    $('#terminalCurrentTerminatedCard').hide();

                    $('#optionDispensationCol').show();
                    $('#optionDeactivateCol').show();
                    $('#optionRevokeDispCol').show();
                    $('#optionActivateCol').hide();

                    $('#actionSelectDispensation').prop('checked', true);
                    setTerminalAction('grant_dispensation');
                } else if (isTerminal || isMarkedTerminated) {
                    $('#terminalSingleModalLabel').html('<i class="fas fa-lock text-danger me-2"></i>Status Akun - ' + name);
                    $('#terminalStudentStatusBadgeContainer').html('<span class="badge bg-danger text-white"><i class="fas fa-lock me-1"></i>Dibekukan</span>');
                    $('#terminalActiveDispensationCard').hide();
                    $('#terminalCurrentTerminatedCard').show();

                    $('#optionDispensationCol').show();
                    $('#optionDeactivateCol').show();
                    $('#optionRevokeDispCol').hide();
                    $('#optionActivateCol').hide();

                    $('#actionSelectDispensation').prop('checked', true);
                    setTerminalAction('grant_dispensation');
                } else {
                    $('#terminalSingleModalLabel').html('<i class="fas fa-shield-alt text-primary me-2"></i>Status Akun & Pembekuan - ' + name);
                    $('#terminalStudentStatusBadgeContainer').html('<span class="badge bg-success text-white"><i class="fas fa-check me-1"></i>Aktif Normal</span>');
                    $('#terminalActiveDispensationCard').hide();
                    $('#terminalCurrentTerminatedCard').hide();

                    $('#optionDispensationCol').show();
                    $('#optionDeactivateCol').hide();
                    $('#optionRevokeDispCol').hide();
                    $('#optionActivateCol').show();

                    $('#actionSelectActivate').prop('checked', true);
                    setTerminalAction('activate');
                }

                showModalSafe('terminalSingleModal');
            });

            // Action radio change handler
            $(document).on('change', 'input[name="action_selector"]', function() {
                setTerminalAction($(this).val());
            });

            // Allow clicking anywhere on action card to select radio
            $(document).on('click', '.terminal-action-card', function(e) {
                if (!$(e.target).is('input[type="radio"]')) {
                    $(this).find('input[type="radio"]').prop('checked', true).trigger('change');
                }
            });

            function setTerminalAction(action) {
                $('#terminalSingleAction').val(action);
                
                // Hide all field sections first
                $('#sectionDispensationFields').hide();
                $('#sectionTerminalReasonFields').hide();
                $('#dispensation_until').prop('required', false);
                $('#dispensation_reason').prop('required', false);
                $('#single_terminal_reason').prop('required', false);

                // Reset border styling
                $('#cardActionDispensation, #cardActionDeactivate, #cardActionRevokeDisp, #cardActionActivate')
                    .removeClass('border-primary border-success border-danger');

                if (action === 'grant_dispensation') {
                    $('#sectionDispensationFields').slideDown(150);
                    $('#dispensation_until').prop('required', true);
                    $('#dispensation_reason').prop('required', true);
                    $('#cardActionDispensation').addClass('border-primary');
                    $('#terminalSingleSubmitBtn')
                        .removeClass('btn-danger btn-success btn-secondary')
                        .addClass('btn-primary')
                        .html('<i class="fas fa-handshake me-1"></i> Simpan Dispensasi');
                } else if (action === 'deactivate') {
                    $('#cardActionDeactivate').addClass('border-success');
                    $('#terminalSingleSubmitBtn')
                        .removeClass('btn-danger btn-primary btn-secondary')
                        .addClass('btn-success')
                        .html('<i class="fas fa-unlock me-1"></i> Cairkan Akun (Aktifkan)');
                } else if (action === 'revoke_dispensation') {
                    $('#cardActionRevokeDisp').addClass('border-danger');
                    $('#terminalSingleSubmitBtn')
                        .removeClass('btn-primary btn-success btn-secondary')
                        .addClass('btn-danger')
                        .html('<i class="fas fa-lock me-1"></i> Cabut Dispensasi & Bekukan');
                } else if (action === 'activate') {
                    $('#sectionTerminalReasonFields').slideDown(150);
                    $('#single_terminal_reason').prop('required', true);
                    $('#cardActionActivate').addClass('border-danger');
                    $('#terminalSingleSubmitBtn')
                        .removeClass('btn-primary btn-success btn-secondary')
                        .addClass('btn-danger')
                        .html('<i class="fas fa-lock me-1"></i> Bekukan Akun');
                }
            }

            // Trigger Single Graduate Modal
            $(document).on('click', '.btn-graduate', function(e) {
                e.preventDefault();
                const btn = $(this);
                const code = btn.data('code');
                const name = btn.data('name');
                const nim = btn.data('nim') || '-';
                const prodi = btn.data('prodi') || 'N/A';
                const semester = btn.data('semester') || '-';
                const status = btn.data('status-text') || 'Aktif';

                const actionUrl = '{{ route($spref . "akademik.data-akademik-mahasiswa-graduate", ":code") }}'.replace(':code', code);
                $('#graduateSingleForm').attr('action', actionUrl);
                $('#graduateSingleModalLabel').html('<i class="fas fa-graduation-cap text-info me-2"></i>Luluskan Mahasiswa - ' + name);
                $('#graduateStudentName').text(name);
                $('#graduateStudentNim').text(nim);
                $('#graduateStudentProdi').text(prodi);
                $('#graduateStudentSemester').text(semester);
                $('#graduateStudentStatus').text(status);
                $('#single_graduation_note').val('');

                showModalSafe('graduateSingleModal');
            });

            // Auto-Terminal Schedule Countdown Timer
            function updateAutoTerminalCountdown() {
                const now = new Date();
                const currentHour = now.getHours();
                const currentMinute = now.getMinutes();
                const currentSecond = now.getSeconds();
                
                // Next check is at 02:00 WIB daily
                let nextCheck = new Date();
                nextCheck.setHours(2, 0, 0, 0);
                
                // If current time is past 02:00, set next check to tomorrow
                if (currentHour >= 2) {
                    nextCheck.setDate(nextCheck.getDate() + 1);
                }
                
                // Calculate time difference
                const timeDiff = nextCheck.getTime() - now.getTime();
                
                if (timeDiff > 0) {
                    const hours = Math.floor(timeDiff / (1000 * 60 * 60));
                    const minutes = Math.floor((timeDiff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeDiff % (1000 * 60)) / 1000);
                    
                    // Update next check time
                    const nextCheckFormatted = nextCheck.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    
                    $('#nextCheckTime').text(nextCheckFormatted);
                    
                    // Update countdown
                    const countdownText = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                    $('#countdownTimer').text(countdownText);
                    
                    // Add visual indicators based on time remaining
                    if (hours < 1) {
                        $('#countdownTimer').removeClass('text-success text-warning').addClass('text-danger');
                    } else if (hours < 6) {
                        $('#countdownTimer').removeClass('text-success text-danger').addClass('text-warning');
                    } else {
                        $('#countdownTimer').removeClass('text-warning text-danger').addClass('text-success');
                    }
                } else {
                    $('#nextCheckTime').text('Sedang berjalan...');
                    $('#countdownTimer').text('00:00:00').addClass('text-danger');
                }
            }
            
            // Initialize countdown and update every second
            updateAutoTerminalCountdown();
            setInterval(updateAutoTerminalCountdown, 1000);
            
            // Add notification when auto-check is imminent (within 5 minutes)
            function checkImminentAutoCheck() {
                const now = new Date();
                const nextCheck = new Date();
                nextCheck.setHours(2, 0, 0, 0);
                
                if (now.getHours() >= 2) {
                    nextCheck.setDate(nextCheck.getDate() + 1);
                }
                
                const timeDiff = nextCheck.getTime() - now.getTime();
                const minutesRemaining = Math.floor(timeDiff / (1000 * 60));
                
                // Show notification when 5 minutes remaining
                if (minutesRemaining === 5 && !sessionStorage.getItem('autoCheckNotified')) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Auto-Terminal Check Segera Dimulai',
                        text: 'Sistem akan melakukan pengecekan otomatis status terminal mahasiswa dalam 5 menit.',
                        timer: 10000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    
                    sessionStorage.setItem('autoCheckNotified', 'true');
                }
                
                // Reset notification flag after auto-check time passes
                if (minutesRemaining > 5) {
                    sessionStorage.removeItem('autoCheckNotified');
                }
            }
            
            // Check for imminent auto-check every minute
            setInterval(checkImminentAutoCheck, 60000);
            
            // Add real-time status indicator
            function updateSystemStatus() {
                const now = new Date();
                const currentTime = now.getHours() * 100 + now.getMinutes();
                
                // Check if we're in auto-check window (02:00 - 02:05)
                if (currentTime >= 200 && currentTime <= 205) {
                    // Show running status
                    if (!$('#systemStatusIndicator').length) {
                        const statusHtml = `
                            <div id="systemStatusIndicator" class="alert alert-info alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm text-info me-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <div>
                                        <strong>Auto-Terminal Check Sedang Berjalan</strong><br>
                                        <small>Sistem sedang melakukan pengecekan otomatis status terminal mahasiswa. Proses ini biasanya memakan waktu 2-3 menit.</small>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                        $('.card-body').first().prepend(statusHtml);
                    }
                } else {
                    // Remove status indicator if exists
                    $('#systemStatusIndicator').remove();
                }
            }
            
            // Update system status every 30 seconds
            setInterval(updateSystemStatus, 30000);
            updateSystemStatus(); // Initial check
        });
    </script>
@endsection
