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
            padding-top: 1rem;    /* Added padding top */
            padding-bottom: 0.75rem;
            text-align: left;     /* Default left align for headers */
        }

        .table td {
            vertical-align: middle;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            text-align: left; /* Default left align for cells */
        }

        /* Specific text alignment for certain columns */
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

        /* Collapsible form */
        .collapse {
            transition: all 0.3s ease;
        }

        .collapse.show {
            margin-top: 1rem;
        }

        /* Responsive styling */
        @media screen and (max-width: 768px) {
            .table td[data-label] .d-flex.align-items-center,
            .table td[data-label] .d-flex.flex-column.align-items-center {
                align-items: flex-end !important;
                text-align: right;
            }
        }

        @media (max-width: 768px) {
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
                margin-bottom: 1rem;
                border-bottom: 2px solid #eee;
            }
            .table-responsive td {
                position: relative;
                padding-left: 50%;
                text-align: left !important; /* Ensure left alignment in mobile view */
                border: none;
                border-bottom: 1px solid #eee;
            }
            .table-responsive td:before {
                position: absolute;
                top: 0;
                left: 0;
                width: 48%;
                padding-left: 1rem;
                white-space: nowrap;
                font-weight: bold;
                color: #888;
                content: attr(data-label);
            }
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8 col-12 mb-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $pages }}</h5>
                    <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseForm" aria-expanded="false" aria-controls="collapseForm">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Mata Kuliah
                    </button>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-primary rounded">
                                <h6 class="mb-2">Total Mata Kuliah</h6>
                                <h3 class="mb-0">{{ count($mata_kuliah) }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-success rounded">
                                <h6 class="mb-2">Mata Kuliah Aktif</h6>
                                <h3 class="mb-0">{{ $mata_kuliah->where('status', 'Aktif')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-warning rounded">
                                <h6 class="mb-2">Mata Kuliah Tidak Aktif</h6>
                                <h3 class="mb-0">{{ $mata_kuliah->where('status', 'Tidak Aktif')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Collapsible Form -->
                    <div class="collapse" id="collapseForm">
                        <div class="card card-body border">
                            <h5 class="card-title mb-3">Tambah Mata Kuliah Baru</h5>
                            <form action="{{ route($spref . 'akademik.mata-kuliah-handle') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kurikulum_id" class="form-label">Kurikulum <span class="text-danger">*</span></label>
                                        <select class="form-select" name="kurikulum_id" id="kurikulum_id">
                                            <option value="">Pilih Kurikulum</option>
                                            @foreach ($kurikulum as $k)
                                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('kurikulum_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="prodi_id" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                        <select class="form-select" name="prodi_id" id="prodi_id">
                                            <option value="">Pilih Program Studi</option>
                                            @foreach ($program_studi as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('prodi_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="requi_id" class="form-label">Prasyarat (Opsional)</label>
                                        <select class="form-select" name="requi_id" id="requi_id">
                                            <option value="">Pilih Mata Kuliah Prasyarat</option>
                                            @foreach ($mata_kuliah as $mk)
                                                <option value="{{ $mk->id }}">{{ $mk->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('requi_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="dosen1_id" class="form-label">Dosen 1 <span class="text-danger">*</span></label>
                                        <select class="form-select" name="dosen1_id" id="dosen1_id">
                                            <option value="">Pilih Dosen 1</option>
                                            @foreach ($dosens as $dosen)
                                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('dosen1_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="dosen2_id" class="form-label">Dosen 2 (Opsional)</label>
                                        <select class="form-select" name="dosen2_id" id="dosen2_id">
                                            <option value="">Pilih Dosen 2</option>
                                            @foreach ($dosens as $dosen)
                                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('dosen2_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="dosen3_id" class="form-label">Dosen 3 (Opsional)</label>
                                        <select class="form-select" name="dosen3_id" id="dosen3_id">
                                            <option value="">Pilih Dosen 3</option>
                                            @foreach ($dosens as $dosen)
                                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('dosen3_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="semester" id="semester" min="1" max="14" placeholder="Contoh: 1">
                                        @error('semester')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="bsks" class="form-label">Beban SKS <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="bsks" id="bsks" placeholder="Contoh: 3">
                                        @error('bsks')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Contoh: Bahasa Arab">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="code" class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="code" id="code" placeholder="Contoh: MK-001 atau kosongkan untuk otomatis">
                                        <small class="text-muted">Kosongkan untuk kode otomatis</small>
                                        @error('code')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="docs_rps" class="form-label">Dokumen RPS (Opsional)</label>
                                        <input type="file" class="form-control" name="docs_rps" id="docs_rps" accept=".pdf">
                                        @error('docs_rps')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="docs_kontrak_kuliah" class="form-label">Dokumen Kontrak Kuliah (Opsional)</label>
                                        <input type="file" class="form-control" name="docs_kontrak_kuliah" id="docs_kontrak_kuliah" accept=".pdf">
                                        @error('docs_kontrak_kuliah')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="desc" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                        <textarea name="desc" id="desc" class="form-control" rows="3" placeholder="Deskripsi mata kuliah"></textarea>
                                        @error('desc')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" name="status" id="status">
                                            <option value="Aktif" selected>Aktif</option>
                                            <option value="Tidak Aktif">Tidak Aktif</option>
                                        </select>
                                        @error('status')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="photo" class="form-label">Foto (Opsional)</label>
                                        <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                                        @error('photo')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary" onclick="return validateForm()">
                                            <i class="fas fa-save me-2"></i>Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filter-semester" class="form-label">Filter Semester</label>
                            <select class="form-select" id="filter-semester">
                                <option value="">Semua Semester</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester }}">Semester {{ $semester }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filter-prodi" class="form-label">Filter Program Studi</label>
                            <select class="form-select" id="filter-prodi">
                                <option value="">Semua Program Studi</option>
                                @foreach($program_studi as $prodi)
                                    <option value="{{ $prodi->id }}">{{ $prodi->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filter-dosen" class="form-label">Filter Dosen</label>
                            <select class="form-select" id="filter-dosen">
                                <option value="">Semua Dosen</option>
                                @foreach($dosens as $dosen)
                                    <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filter-search" class="form-label">Pencarian</label>
                            <input type="text" class="form-control" id="filter-search" placeholder="Cari nama, kode, atau dosen...">
                        </div>
                    </div>

                    <!-- Loading indicator -->
                    <div id="loading-indicator" class="text-center py-3" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data...</p>
                    </div>

                    <!-- Table Header Controls (Entries per page & count) -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 mb-2 gap-2">
                        <div class="d-flex align-items-center">
                            <label class="form-label text-muted small me-2 mb-0">Tampilkan:</label>
                            <select id="per-page-select" class="form-select form-select-sm" style="width: auto;">
                                <option value="10" selected>10 data</option>
                                <option value="25">25 data</option>
                                <option value="50">50 data</option>
                                <option value="100">100 data</option>
                            </select>
                        </div>
                        <div class="text-muted small">
                            Total Data: <span class="badge bg-blue-lt fw-bold" id="total-records-count">{{ count($mata_kuliah) }}</span>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-striped" id="mata-kuliah-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Nama Mata Kuliah</th>
                                    <th>Kode</th>
                                    <th style="min-width: 180px;">Dosen Pengajar</th>
                                    <th>Program Studi</th>
                                    <th>Semester</th>
                                    <th>SKS</th>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="mata-kuliah-tbody">
                                <!-- Populated dynamically by JavaScript pagination -->
                            </tbody>
                        </table>
                        
                        <!-- No data message -->
                        <div id="no-data-message" class="text-center py-4" style="display: none;">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data yang ditemukan</h5>
                            <p class="text-muted">Coba ubah filter atau kata kunci pencarian</p>
                        </div>
                    </div>

                    <!-- Pagination Controls -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top" id="pagination-wrapper">
                        <div class="text-muted small mb-2 mb-md-0" id="pagination-info">
                            Menampilkan 1 sampai 10 dari {{ count($mata_kuliah) }} data
                        </div>
                        <nav aria-label="Navigasi Halaman">
                            <ul class="pagination pagination-sm m-0" id="pagination-controls">
                                <!-- Dynamic pagination buttons generated by JS -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Content -->
        <div class="col-lg-4 col-12 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informasi & Riwayat
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Bagian ini menampilkan informasi petunjuk serta riwayat mata kuliah.</p>
                    
                    <div class="alert alert-light-success p-3 mb-3">
                        <h6 class="mb-2 fw-bold text-success"><i class="fas fa-lightbulb me-1"></i>Petunjuk Penggunaan:</h6>
                        <ul class="mb-0 ps-3 small">
                            <li>Klik tombol <strong>"Tambah Mata Kuliah"</strong> untuk membuat baru</li>
                            <li>Klik ikon <i class="fas fa-edit text-primary"></i> untuk mengedit data mata kuliah</li>
                            <li>Klik ikon <i class="fas fa-trash text-danger"></i> untuk menghapus mata kuliah</li>
                        </ul>
                    </div>

                    <!-- Tabs: Matkul Terbaru & Log Aktivitas -->
                    <div class="card-tabs mt-3">
                        <ul class="nav nav-tabs nav-fill" role="tablist">
                            <li class="nav-item">
                                <a href="#tab-matkul-terbaru" class="nav-link active py-2" data-bs-toggle="tab" role="tab">
                                    <i class="fas fa-book me-1"></i>Matkul Terbaru
                                    @if(isset($recent_mata_kuliah) && count($recent_mata_kuliah) > 0)
                                        <span class="badge bg-blue-lt ms-1">{{ count($recent_mata_kuliah) }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#tab-log-aktivitas" class="nav-link py-2" data-bs-toggle="tab" role="tab">
                                    <i class="fas fa-history me-1"></i>Log Aktivitas
                                    @if(isset($recent_logs) && count($recent_logs) > 0)
                                        <span class="badge bg-green-lt ms-1">{{ count($recent_logs) }}</span>
                                    @endif
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content pt-3">
                            <!-- TAB 1: Matkul Terbaru -->
                            <div class="tab-pane fade show active" id="tab-matkul-terbaru" role="tabpanel">
                                @if(isset($recent_mata_kuliah) && count($recent_mata_kuliah) > 0)
                                    @php
                                        $matkulChunks = $recent_mata_kuliah->chunk(4);
                                        $totalMatkulPages = count($matkulChunks);
                                    @endphp
                                    <div id="sidebar-matkul-container">
                                        @foreach($matkulChunks as $pageIdx => $chunk)
                                            <div class="sidebar-matkul-page" data-page="{{ $pageIdx + 1 }}" style="{{ $pageIdx === 0 ? '' : 'display: none;' }}">
                                                <div class="list-group list-group-flush border-0">
                                                    @foreach($chunk as $mk)
                                                        <div class="list-group-item px-2 py-2 border rounded mb-2 shadow-none">
                                                            <div class="d-flex w-100 justify-content-between align-items-start">
                                                                <h6 class="mb-1 text-primary fw-bold">{{ $mk->name }}</h6>
                                                                <span class="badge bg-blue-lt text-nowrap">{{ $mk->bsks }} SKS</span>
                                                            </div>
                                                            <div class="small text-muted d-flex align-items-center gap-1 mb-1">
                                                                <span class="badge bg-light text-dark border">{{ $mk->code }}</span>
                                                                <span class="text-truncate">{{ $mk->programStudi->name ?? '-' }}</span>
                                                            </div>
                                                            @if($mk->dosen1)
                                                                <div class="small text-secondary text-truncate mb-1" style="font-size: 0.78rem;">
                                                                    <i class="fas fa-user-tie me-1 text-primary"></i>{{ $mk->dosen1->name }}
                                                                    @if($mk->dosen2)
                                                                        <span class="text-muted">, {{ $mk->dosen2->name }}</span>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                            <div class="d-flex justify-content-between align-items-center text-secondary" style="font-size: 0.78rem;">
                                                                <span><i class="fas fa-layer-group me-1"></i>Semester {{ $mk->semester }}</span>
                                                                <span><i class="far fa-clock me-1"></i>{{ $mk->created_at ? $mk->created_at->diffForHumans() : 'Tersedia' }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($totalMatkulPages > 1)
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                            <small class="text-muted" style="font-size: 0.78rem;">
                                                Halaman <span id="sidebar-matkul-current-page">1</span> dari {{ $totalMatkulPages }}
                                            </small>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="btn-sidebar-matkul-prev" disabled>
                                                    <i class="fas fa-chevron-left"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="btn-sidebar-matkul-next">
                                                    <i class="fas fa-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-book-open fa-2x mb-2 text-secondary opacity-50"></i>
                                        <p class="small mb-0">Belum ada mata kuliah yang terdaftar.</p>
                                    </div>
                                @endif
                            </div>

                            <!-- TAB 2: Log Aktivitas -->
                            <div class="tab-pane fade" id="tab-log-aktivitas" role="tabpanel">
                                @if(isset($recent_logs) && count($recent_logs) > 0)
                                    @php
                                        $logChunks = $recent_logs->chunk(4);
                                        $totalLogPages = count($logChunks);
                                    @endphp
                                    <div id="sidebar-log-container">
                                        @foreach($logChunks as $pageIdx => $chunk)
                                            <div class="sidebar-log-page" data-page="{{ $pageIdx + 1 }}" style="{{ $pageIdx === 0 ? '' : 'display: none;' }}">
                                                <div class="list-group list-group-flush border-0">
                                                    @foreach($chunk as $log)
                                                        @php
                                                            $badgeClass = match($log->action) {
                                                                'create' => 'bg-success-lt',
                                                                'update' => 'bg-warning-lt',
                                                                'delete' => 'bg-danger-lt',
                                                                default  => 'bg-secondary-lt'
                                                            };
                                                            $actionName = match($log->action) {
                                                                'create' => 'Tambah',
                                                                'update' => 'Ubah',
                                                                'delete' => 'Hapus',
                                                                default  => ucfirst($log->action)
                                                            };
                                                        @endphp
                                                        <div class="list-group-item px-2 py-2 border rounded mb-2 shadow-none">
                                                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                                                <span class="badge {{ $badgeClass }}">{{ $actionName }}</span>
                                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}</small>
                                                            </div>
                                                            <p class="small mb-1 text-dark fw-medium" style="font-size: 0.8rem;">
                                                                {{ $log->description ?? 'Aktivitas pada data mata kuliah' }}
                                                            </p>
                                                            <div class="small text-muted" style="font-size: 0.75rem;">
                                                                <i class="fas fa-user-edit me-1"></i>{{ $log->user->name ?? 'User' }}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($totalLogPages > 1)
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                            <small class="text-muted" style="font-size: 0.78rem;">
                                                Halaman <span id="sidebar-log-current-page">1</span> dari {{ $totalLogPages }}
                                            </small>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="btn-sidebar-log-prev" disabled>
                                                    <i class="fas fa-chevron-left"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="btn-sidebar-log-next">
                                                    <i class="fas fa-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-history fa-2x mb-2 text-secondary opacity-50"></i>
                                        <p class="small mb-0">Belum ada riwayat aktivitas log baru.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Single Shared Edit Modal -->
    <div class="modal fade" id="editMatkulModal" tabindex="-1" role="dialog" aria-labelledby="editMatkulModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="editMatkulForm" action="" method="POST" enctype="multipart/form-data">
                    @method('patch')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editMatkulModalLabel">Edit Mata Kuliah - <span id="editMatkulTitleName"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_kurikulum_id" class="form-label">Kurikulum</label>
                                <select class="form-select" name="kurikulum_id" id="edit_kurikulum_id">
                                    <option value="">Pilih Kurikulum</option>
                                    @foreach ($kurikulum as $k)
                                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_prodi_id" class="form-label">Program Studi</label>
                                <select class="form-select" name="prodi_id" id="edit_prodi_id">
                                    <option value="">Pilih Program Studi</option>
                                    @foreach ($program_studi as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_requi_id" class="form-label">Prasyarat (Opsional)</label>
                                <select class="form-select" name="requi_id" id="edit_requi_id">
                                    <option value="">Pilih Mata Kuliah Prasyarat</option>
                                    @foreach ($mata_kuliah as $mk)
                                        <option value="{{ $mk->id }}">{{ $mk->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dosen1_id" class="form-label">Dosen 1</label>
                                <select class="form-select" name="dosen1_id" id="edit_dosen1_id">
                                    <option value="">Pilih Dosen 1</option>
                                    @foreach ($dosens as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dosen2_id" class="form-label">Dosen 2 (Opsional)</label>
                                <select class="form-select" name="dosen2_id" id="edit_dosen2_id">
                                    <option value="">Pilih Dosen 2</option>
                                    @foreach ($dosens as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dosen3_id" class="form-label">Dosen 3 (Opsional)</label>
                                <select class="form-select" name="dosen3_id" id="edit_dosen3_id">
                                    <option value="">Pilih Dosen 3</option>
                                    @foreach ($dosens as $dosen)
                                        <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_semester" class="form-label">Semester</label>
                                <input type="number" class="form-control" name="semester" id="edit_semester" min="1" max="14">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_bsks" class="form-label">Beban SKS</label>
                                <input type="text" class="form-control" name="bsks" id="edit_bsks">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_name" class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_code" class="form-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="code" id="edit_code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_docs_rps" class="form-label">Dokumen RPS (Opsional)</label>
                                <input type="file" class="form-control" name="docs_rps" id="edit_docs_rps" accept=".pdf">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_docs_kontrak_kuliah" class="form-label">Dokumen Kontrak Kuliah (Opsional)</label>
                                <input type="file" class="form-control" name="docs_kontrak_kuliah" id="edit_docs_kontrak_kuliah" accept=".pdf">
                            </div>
                            <div class="col-12 mb-3">
                                <label for="edit_desc" class="form-label">Deskripsi</label>
                                <textarea name="desc" id="edit_desc" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_status" class="form-label">Status Mata Kuliah <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" id="edit_status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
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
@endsection

@section('custom-js')
    <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>

    <script>
        let filterTimeout;
        const filterUrl = "{{ route($spref . 'akademik.mata-kuliah-filter') }}";

        // Helper to safely escape HTML string
        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Initial Data from server
        let allTableData = [
            @foreach ($mata_kuliah as $key => $item)
            @php
                $dosens = [];
                if ($item->dosen1) $dosens[] = ['name' => $item->dosen1->name, 'label' => 'Dosen 1'];
                if ($item->dosen2) $dosens[] = ['name' => $item->dosen2->name, 'label' => 'Dosen 2'];
                if ($item->dosen3) $dosens[] = ['name' => $item->dosen3->name, 'label' => 'Dosen 3'];
            @endphp
            {
                no: {{ $key + 1 }},
                name: @json($item->name),
                code: @json($item->code),
                dosens: @json($dosens),
                program_studi: @json($item->programStudi->name ?? '-'),
                semester: {{ $item->semester }},
                bsks: {{ $item->bsks }},
                status: @json($item->status ?? 'Aktif'),
                actions: `{!! view('master.akademik.partials.mata-kuliah-actions', ['item' => $item])->render() !!}`
            },
            @endforeach
        ];

        let currentPage = 1;
        let perPage = 10;

        $(document).ready(function() {
            // Render initial table pagination
            renderTablePagination();

            // Initialize filters
            initializeFilters();

            // Initialize sidebar pagination
            initializeSidebarPagination();

            // Shared Edit Modal Handler
            $(document).on('click', '.btn-edit-matkul', function() {
                const btn = $(this);
                $('#editMatkulForm').attr('action', btn.attr('data-action') || '');
                $('#editMatkulTitleName').text(btn.attr('data-name') || '');
                $('#edit_kurikulum_id').val(btn.attr('data-kurikulum') || '');
                $('#edit_prodi_id').val(btn.attr('data-prodi') || '');
                $('#edit_requi_id').val(btn.attr('data-requi') || '');
                $('#edit_dosen1_id').val(btn.attr('data-dosen1') || '');
                $('#edit_dosen2_id').val(btn.attr('data-dosen2') || '');
                $('#edit_dosen3_id').val(btn.attr('data-dosen3') || '');
                $('#edit_semester').val(btn.attr('data-semester') || '');
                $('#edit_bsks').val(btn.attr('data-bsks') || '');
                $('#edit_name').val(btn.attr('data-name') || '');
                $('#edit_code').val(btn.attr('data-code') || '');
                $('#edit_desc').val(btn.attr('data-desc') || '');
                $('#edit_status').val(btn.attr('data-status') || 'Aktif');

                const modalEl = document.getElementById('editMatkulModal');
                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else {
                    $(modalEl).modal('show');
                }
            });
        });

        function initializeFilters() {
            // Add event listeners for real-time filtering
            $('#filter-semester, #filter-prodi, #filter-dosen').on('change', function() {
                applyFilters();
            });

            $('#filter-search').on('input', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(function() {
                    applyFilters();
                }, 400);
            });

            // Per page selector
            $('#per-page-select').on('change', function() {
                perPage = parseInt($(this).val()) || 10;
                currentPage = 1;
                renderTablePagination();
            });

            // Pagination button clicks
            $(document).on('click', '#pagination-controls .page-link', function(e) {
                e.preventDefault();
                const targetPage = parseInt($(this).data('page'));
                if (!isNaN(targetPage) && targetPage >= 1 && targetPage !== currentPage) {
                    currentPage = targetPage;
                    renderTablePagination();
                    
                    // Smooth scroll to table
                    $('html, body').animate({
                        scrollTop: $("#mata-kuliah-table").offset().top - 100
                    }, 200);
                }
            });
        }

        function applyFilters() {
            const semester = $('#filter-semester').val();
            const prodiId = $('#filter-prodi').val();
            const dosenId = $('#filter-dosen').val();
            const search = $('#filter-search').val();

            // Show loading indicator
            $('#loading-indicator').show();
            $('#mata-kuliah-table').hide();
            $('#no-data-message').hide();
            $('#pagination-wrapper').hide();

            // Make AJAX request
            $.ajax({
                url: filterUrl,
                method: 'GET',
                data: {
                    semester: semester,
                    prodi_id: prodiId,
                    dosen_id: dosenId,
                    search: search
                },
                success: function(response) {
                    if (response.success) {
                        allTableData = response.data;
                        currentPage = 1;
                        renderTablePagination();
                    } else {
                        showError('Gagal memuat data: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Filter error:', error);
                    showError('Terjadi kesalahan saat memuat data');
                },
                complete: function() {
                    $('#loading-indicator').hide();
                }
            });
        }

        function renderTablePagination() {
            const totalRecords = allTableData.length;
            $('#total-records-count').text(totalRecords);

            if (totalRecords === 0) {
                $('#mata-kuliah-table').hide();
                $('#no-data-message').show();
                $('#pagination-wrapper').hide();
                return;
            }

            $('#mata-kuliah-table').show();
            $('#no-data-message').hide();
            $('#pagination-wrapper').show();

            const totalPages = Math.ceil(totalRecords / perPage) || 1;
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = Math.min(startIdx + perPage, totalRecords);
            const pageData = allTableData.slice(startIdx, endIdx);

            const tbody = $('#mata-kuliah-tbody');
            tbody.empty();

            pageData.forEach(function(item, index) {
                const rowNo = startIdx + index + 1;
                let dosensHtml = '';
                if (item.dosens && item.dosens.length > 0) {
                    dosensHtml = item.dosens.map(function(d, idx) {
                        const isPrimary = idx === 0;
                        const badge = item.dosens.length > 1
                            ? `<span class="badge ${isPrimary ? 'bg-primary-lt' : 'bg-secondary-lt'} ms-1" style="font-size: 0.65rem; padding: 2px 4px;">${d.label}</span>`
                            : '';
                        return `
                            <div class="d-flex align-items-center ${idx > 0 ? 'mt-1 pt-1 border-top border-light' : ''}">
                                <i class="fas fa-user-tie ${isPrimary ? 'text-primary' : 'text-secondary'} me-2" style="font-size: 0.8rem;"></i>
                                <span class="fw-medium">${escapeHtml(d.name)}</span>
                                ${badge}
                            </div>
                        `;
                    }).join('');
                } else {
                    dosensHtml = `<span class="text-muted small fst-italic"><i class="fas fa-minus-circle me-1"></i>Belum diatur</span>`;
                }

                const row = `
                    <tr>
                        <td data-label="No" class="text-center">${rowNo}</td>
                        <td data-label="Nama Mata Kuliah">
                            <div class="d-flex flex-column">
                                <span class="fw-bold">${escapeHtml(item.name)}</span>
                                <small class="text-muted">${escapeHtml(item.program_studi)}</small>
                            </div>
                        </td>
                        <td data-label="Kode"><span class="badge bg-light text-dark border">${escapeHtml(item.code)}</span></td>
                        <td data-label="Dosen Pengajar">${dosensHtml}</td>
                        <td data-label="Program Studi">${escapeHtml(item.program_studi)}</td>
                        <td data-label="Semester">${item.semester}</td>
                        <td data-label="SKS">${item.bsks}</td>
                        <td data-label="Aksi" class="text-center">${item.actions}</td>
                    </tr>
                `;
                tbody.append(row);
            });

            // Update info
            $('#pagination-info').text(`Menampilkan ${startIdx + 1} sampai ${endIdx} dari ${totalRecords} data`);

            // Build pagination buttons
            const controls = $('#pagination-controls');
            controls.empty();

            // Prev button
            const prevDisabled = currentPage === 1 ? 'disabled' : '';
            controls.append(`
                <li class="page-item ${prevDisabled}">
                    <a class="page-link" href="javascript:void(0)" data-page="${currentPage - 1}">
                        <i class="fas fa-chevron-left me-1"></i> Sebelumnya
                    </a>
                </li>
            `);

            // Smart page number links
            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(totalPages, currentPage + 2);

            if (startPage > 1) {
                controls.append(`<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page="1">1</a></li>`);
                if (startPage > 2) {
                    controls.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                const activeClass = p === currentPage ? 'active' : '';
                controls.append(`<li class="page-item ${activeClass}"><a class="page-link" href="javascript:void(0)" data-page="${p}">${p}</a></li>`);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    controls.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
                }
                controls.append(`<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page="${totalPages}">${totalPages}</a></li>`);
            }

            // Next button
            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            controls.append(`
                <li class="page-item ${nextDisabled}">
                    <a class="page-link" href="javascript:void(0)" data-page="${currentPage + 1}">
                        Selanjutnya <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
            `);

            // Reinitialize tooltips for newly rendered elements
            $('[data-bs-toggle="tooltip"]').tooltip();
        }

        // Sidebar pagination functionality
        function initializeSidebarPagination() {
            // Sidebar Matkul
            let sidebarMatkulPage = 1;
            const totalSidebarMatkulPages = parseInt("{{ isset($totalMatkulPages) ? $totalMatkulPages : 1 }}");

            function updateSidebarMatkul() {
                $('.sidebar-matkul-page').hide();
                $(`.sidebar-matkul-page[data-page="${sidebarMatkulPage}"]`).fadeIn(150);
                $('#sidebar-matkul-current-page').text(sidebarMatkulPage);
                $('#btn-sidebar-matkul-prev').prop('disabled', sidebarMatkulPage <= 1);
                $('#btn-sidebar-matkul-next').prop('disabled', sidebarMatkulPage >= totalSidebarMatkulPages);
            }

            $('#btn-sidebar-matkul-prev').on('click', function() {
                if (sidebarMatkulPage > 1) {
                    sidebarMatkulPage--;
                    updateSidebarMatkul();
                }
            });

            $('#btn-sidebar-matkul-next').on('click', function() {
                if (sidebarMatkulPage < totalSidebarMatkulPages) {
                    sidebarMatkulPage++;
                    updateSidebarMatkul();
                }
            });

            // Sidebar Logs
            let sidebarLogPage = 1;
            const totalSidebarLogPages = parseInt("{{ isset($totalLogPages) ? $totalLogPages : 1 }}");

            function updateSidebarLogs() {
                $('.sidebar-log-page').hide();
                $(`.sidebar-log-page[data-page="${sidebarLogPage}"]`).fadeIn(150);
                $('#sidebar-log-current-page').text(sidebarLogPage);
                $('#btn-sidebar-log-prev').prop('disabled', sidebarLogPage <= 1);
                $('#btn-sidebar-log-next').prop('disabled', sidebarLogPage >= totalSidebarLogPages);
            }

            $('#btn-sidebar-log-prev').on('click', function() {
                if (sidebarLogPage > 1) {
                    sidebarLogPage--;
                    updateSidebarLogs();
                }
            });

            $('#btn-sidebar-log-next').on('click', function() {
                if (sidebarLogPage < totalSidebarLogPages) {
                    sidebarLogPage++;
                    updateSidebarLogs();
                }
            });
        }

        function showError(message) {
            $('#mata-kuliah-table').show();
            $('#no-data-message').hide();
            
            Swal.fire({
                title: 'Error!',
                text: message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }

        // Konfirmasi delete dengan SweetAlert
        function confirmDelete(code) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data mata kuliah yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + code).submit();
                }
            });
        }

        // Client-side validation function
        function validateForm() {
            const requiredFields = [
                { id: 'kurikulum_id', name: 'Kurikulum' },
                { id: 'prodi_id', name: 'Program Studi' },
                { id: 'dosen1_id', name: 'Dosen 1' },
                { id: 'semester', name: 'Semester' },
                { id: 'bsks', name: 'Beban SKS' },
                { id: 'name', name: 'Nama Mata Kuliah' },
                { id: 'desc', name: 'Deskripsi' }
            ];

            for (let field of requiredFields) {
                const element = document.getElementById(field.id);
                if (!element.value.trim()) {
                    Swal.fire({
                        title: 'Field Wajib Kosong!',
                        text: `${field.name} harus diisi.`,
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    element.focus();
                    return false;
                }
            }
            return true;
        }
    </script>
@endsection