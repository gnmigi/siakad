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

        /* Filter Toolbar Card (Clean & Dark Mode Compatible) */
        .filter-toolbar-card {
            border-radius: 8px !important;
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            background-color: rgba(0, 0, 0, 0.02) !important;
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

        /* Dark Mode Support for Tabler */
        [data-bs-theme="dark"] .filter-toolbar-card {
            background-color: var(--tblr-bg-surface-secondary, rgba(255, 255, 255, 0.03)) !important;
            border: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.08)) !important;
        }
        [data-bs-theme="dark"] #searchPenggunaMhs,
        [data-bs-theme="dark"] #filterStatusPengguna,
        [data-bs-theme="dark"] #filterProdiPengguna,
        [data-bs-theme="dark"] #penggunaPerPage,
        [data-bs-theme="dark"] .input-group-text {
            background-color: var(--tblr-bg-surface, #141c28) !important;
            border-color: var(--tblr-border-color, #2b3c58) !important;
            color: #ffffff !important;
        }
        [data-bs-theme="dark"] #searchPenggunaMhs:focus,
        [data-bs-theme="dark"] #filterStatusPengguna:focus,
        [data-bs-theme="dark"] #filterProdiPengguna:focus,
        [data-bs-theme="dark"] #penggunaPerPage:focus {
            border-color: #206bc4 !important;
            background-color: var(--tblr-bg-surface, #172131) !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.25) !important;
        }
        [data-bs-theme="dark"] .pagination .page-link {
            background-color: var(--tblr-bg-surface, #141c28) !important;
            border-color: var(--tblr-border-color, #2b3c58) !important;
            color: #ffffff !important;
        }
        [data-bs-theme="dark"] .pagination .page-item.active .page-link {
            background-color: #206bc4 !important;
            border-color: #206bc4 !important;
            color: #ffffff !important;
        }
        [data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
            background-color: rgba(255, 255, 255, 0.03) !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
            color: rgba(255, 255, 255, 0.3) !important;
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
                text-align: left !important;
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
                        <i class="fas fa-plus-circle me-2"></i>Tambah Mahasantri
                    </button>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-2">
                            <div class="p-3 bg-light-primary rounded">
                                <h6 class="mb-2">Total Mahasantri</h6>
                                <h3 class="mb-0" id="statTotalMahasantri">{{ $mahasiswa ? count($mahasiswa) : 0 }}</h3>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="p-3 bg-light-success rounded">
                                <h6 class="mb-2">Mahasantri Aktif</h6>
                                <h3 class="mb-0" id="statMahasantriAktif">{{ $mahasiswa ? $mahasiswa->filter(fn($m) => $m->getRawOriginal('type') == 1)->count() : 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Collapsible Form -->
                    <div class="collapse" id="collapseForm">
                        <div class="card card-body border">
                            <h5 class="card-title mb-3">Tambah Mahasantri Baru</h5>
                            <form action="{{ route($spref . 'pengguna.mahasiswa-handle') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" id="name" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" id="email" required>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="text" class="form-control" name="phone" id="phone" required>
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" name="password" id="password" required>
                                            <button class="btn btn-outline-secondary toggle-password-btn" type="button" tabindex="-1" title="Lihat/Sembunyikan Password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="numb_nim" class="form-label">NIM <span class="text-muted" id="nim-optional">(Opsional untuk calon mahasiswa)</span></label>
                                        <input type="text" class="form-control" name="numb_nim" id="numb_nim">
                                        @error('numb_nim')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="prodi_id" class="form-label">Program Studi <span class="text-muted" id="prodi-optional">(Opsional untuk calon mahasiswa)</span></label>
                                        <select class="form-select" name="prodi_id" id="prodi_id">
                                            <option value="">Pilih Program Studi</option>
                                            @foreach ($prodi as $p)
                                                 <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('prodi_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="kelas_id" class="form-label">Kelas <span class="text-muted">(Opsional)</span></label>
                                        <select class="form-select" name="kelas_id" id="kelas_id">
                                            <option value="0">-- Belum Ada Kelas (Tanpa Kelas) --</option>
                                            @if(isset($kelasList))
                                                @foreach ($kelasList as $k)
                                                    <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->programStudi->name ?? 'Umum' }})</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('kelas_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="type" class="form-label">Status</label>
                                        <select class="form-select" name="type" id="type" required>
                                            <option value="">Pilih Status</option>
                                            <option value="0">Calon Mahasantri Baru</option>
                                            <option value="1">Mahasantri Aktif</option>
                                            <option value="2">Mahasantri Non-Aktif</option>
                                            <option value="3">Mahasantri Alumni</option>
                                        </select>
                                        @error('type')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="semester" class="form-label">Semester</label>
                                        <input type="number" class="form-control" name="semester" id="semester" min="0" max="14" value="0">
                                        @error('semester')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Filter & Realtime Search Toolbar -->
                    <div class="card mb-3 filter-toolbar-card">
                        <div class="card-body p-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                                        <input type="text" class="form-control" id="searchPenggunaMhs" placeholder="Ketik nama, email, atau NIM untuk live search...">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="filterStatusPengguna">
                                        <option value="">Semua Status</option>
                                        <option value="1">Mahasantri Aktif</option>
                                        <option value="0">Calon Mahasantri Baru</option>
                                        <option value="2">Mahasantri Non-Aktif</option>
                                        <option value="3">Mahasantri Alumni</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select" id="filterProdiPengguna">
                                        <option value="">Semua Program Studi</option>
                                        @foreach ($prodi as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-secondary w-100" id="resetFilterPengguna" title="Reset Pencarian & Filter">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive mt-2">
                        <table class="table" id="mahasiswaPenggunaTable">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama</th>
                                    <th>NIM</th>
                                    <th>Program Studi</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $key => $item)
                                    <tr data-status="{{ $item->getRawOriginal('type') }}" data-prodi-id="{{ $item->prodi_id ?? '' }}">
                                        <td data-label="No">{{ ++$key }}</td>
                                        <td data-label="Nama">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->photo }}" alt="{{ $item->name }}" onerror="this.onerror=null;this.src='{{ asset('storage/images/profile/default.jpg') }}';" class="rounded-circle me-2" style="width: 40px; height: 40px; min-width: 40px; min-height: 40px; max-width: 40px; max-height: 40px; flex-shrink: 0; aspect-ratio: 1/1; object-fit: cover; border-radius: 50%; border: 2px solid #e9ecef;">
                                                <div>
                                                    <span class="fw-bold">{{ $item->name }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ $item->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-label="NIM">{{ $item->numb_nim ?? '-' }}</td>
                                        <td data-label="Program Studi">{{ $item->prodi->name ?? '-' }}</td>
                                        <td data-label="Semester">{{ $item->semester }}</td>
                                        <td data-label="Status">
                                            <span class="badge {{ $item->raw_type == 1 ? 'bg-light-success text-success' : ($item->raw_type == 0 ? 'bg-light-info text-info' : ($item->raw_type == 2 ? 'bg-light-warning text-warning' : 'bg-light-secondary text-secondary')) }}">
                                                {{ $item->type }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route($spref.'pengguna.mahasiswa-views', $item->code) }}" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Lihat Mahasantri">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-primary btn-edit-mahasiswa" data-bs-toggle="tooltip" title="Edit Mahasantri"
                                                    data-action="{{ route($spref . 'pengguna.mahasiswa-update', $item->code) }}"
                                                    data-code="{{ $item->code }}"
                                                    data-name="{{ $item->name }}"
                                                    data-email="{{ $item->email }}"
                                                    data-phone="{{ $item->phone }}"
                                                    data-nim="{{ $item->numb_nim }}"
                                                    data-prodi="{{ $item->prodi_id }}"
                                                    data-kelas="{{ ($item->kelas_id == 0 || is_null($item->kelas_id)) ? '0' : $item->kelas_id }}"
                                                    data-type="{{ $item->raw_type }}"
                                                    data-semester="{{ $item->semester }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route($spref . 'pengguna.mahasiswa-reset-password', $item->code) }}" method="POST" class="d-inline" id="reset-form-{{ $item->code }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Reset Password" onclick="confirmResetPassword('{{ $item->code }}')">
                                                        <i class="fas fa-key"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route($spref . 'pengguna.mahasiswa-delete', $item->code) }}" method="POST" class="d-inline" id="delete-form-{{ $item->code }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" data-confirm-delete="true" data-bs-toggle="tooltip" title="Hapus Mahasantri" onclick="confirmDelete('{{ $item->code }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Client-Side Pagination & Controls -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 gap-2" id="penggunaMhsPaginationContainer">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small">Tampilkan</span>
                            <select class="form-select form-select-sm w-auto" id="penggunaPerPage">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="-1">Semua</option>
                            </select>
                            <span class="text-muted small" id="penggunaMhsInfo"></span>
                        </div>
                        <ul class="pagination pagination-sm mb-0" id="penggunaPagination"></ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Content -->
        <div class="col-lg-4 col-12 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Mahasantri</h5>
                </div>
                <div class="card-body">
                    <p>Bagian ini menampilkan informasi umum dan petunjuk terkait pengelolaan data Mahasantri.</p>
                    
                    <div class="alert alert-light-success">
                        <h6 class="">Petunjuk Penggunaan:</h6>
                        <ul class="mb-0">
                            <li>Klik tombol "Tambah Mahasantri" untuk menambahkan mahasiswa baru</li>
                            <li>Klik ikon <i class="fas fa-eye"></i> untuk melihat detail mahasiswa</li>
                            <li>Klik ikon <i class="fas fa-edit"></i> untuk mengedit data mahasiswa</li>
                            <li>Klik ikon <i class="fas fa-key"></i> untuk reset password mahasiswa</li>
                            <li>Klik ikon <i class="fas fa-trash"></i> untuk menghapus mahasiswa</li>
                        </ul>
                    </div>

                    <div class="alert alert-light-info">
                        <h6 class="">Informasi Password:</h6>
                        <ul class="mb-0">
                            <li><strong>Reset Password:</strong> Sistem akan men-generate password acak sementara yang aman.</li>
                            <li>Mahasiswa yang di-reset wajib membuat password baru saat login pertama.</li>
                            <li><strong>Import Excel:</strong> Password default menggunakan NIM mahasiswa (atau yang tertera di file Excel).</li>
                            <li>Mahasantri dapat mengubah password kapan saja melalui menu profil mereka.</li>
                        </ul>
                    </div>

                    <div class="alert alert-light-warning">
                        <h6 class="">Fitur Export/Import Password:</h6>
                        <ul class="mb-0">
                            <li><strong>Export:</strong> Password terenkripsi akan disertakan dalam file Excel</li>
                            <li><strong>Import:</strong> Sistem otomatis mendeteksi password terenkripsi atau plain text</li>
                            <li>Contoh password plain text: <code>siswa123</code> → otomatis dienkripsi</li>
                            <li>Password terenkripsi dari export akan digunakan langsung</li>
                        </ul>
                    </div>

                    @if(count($mahasiswa) > 0)
                        <div class="mt-4">
                            <h6>Mahasantri Terbaru</h6>
                            <div class="list-group">
                                @foreach($mahasiswa->sortByDesc('created_at')->take(3) as $mhs)
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">{{ $mhs->name }}</h6>
                                            <small class="text-muted">{{ $mhs->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">{{ $mhs->numb_nim }}</p>
                                        <small class="text-muted">{{ $mhs->prodi->name ?? '-' }}</small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Single Shared Edit Modal -->
    <div class="modal fade" id="editMahasiswaModal" tabindex="-1" role="dialog" aria-labelledby="editMahasiswaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="editMahasiswaForm" action="" method="POST">
                    @method('patch')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editMahasiswaModalLabel">Edit Mahasantri - <span id="editMhsTitleName"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="name" id="edit_mhs_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="edit_mhs_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_phone" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="phone" id="edit_mhs_phone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_password" class="form-label">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password" id="edit_mhs_password" autocomplete="new-password">
                                    <button class="btn btn-outline-secondary toggle-password-btn" type="button" tabindex="-1" title="Lihat/Sembunyikan Password" aria-label="Lihat atau sembunyikan password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_numb_nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" name="numb_nim" id="edit_mhs_numb_nim">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_prodi_id" class="form-label">Program Studi</label>
                                <select class="form-select" name="prodi_id" id="edit_mhs_prodi_id">
                                    <option value="">Pilih Program Studi</option>
                                    @foreach ($prodi as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_kelas_id" class="form-label">Kelas</label>
                                <select class="form-select" name="kelas_id" id="edit_mhs_kelas_id">
                                    <option value="0">-- Belum Ada Kelas (Tanpa Kelas) --</option>
                                    @if(isset($kelasList))
                                        @foreach ($kelasList as $k)
                                            <option value="{{ $k->id }}">{{ $k->name }} ({{ $k->programStudi->name ?? 'Umum' }})</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_type" class="form-label">Status</label>
                                <select class="form-select" name="type" id="edit_mhs_type" required>
                                    <option value="">Pilih Status</option>
                                    <option value="0">Calon Mahasantri Baru</option>
                                    <option value="1">Mahasantri Aktif</option>
                                    <option value="2">Mahasantri Non-Aktif</option>
                                    <option value="3">Mahasantri Alumni</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_mhs_semester" class="form-label">Semester</label>
                                <input type="number" class="form-control" name="semester" id="edit_mhs_semester" min="0" max="14">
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

    <script>
        // High-Performance Client-Side Live Search, Filter & Pagination Engine
        $(document).ready(function() {
            var allRows = [];
            var currentPage = 1;
            var perPage = 10;
            var filteredRows = [];

            // Index all rows from DOM
            $('#mahasiswaPenggunaTable tbody tr').each(function(index) {
                var tr = $(this);
                var rowText = tr.text().toLowerCase();
                var status = String(tr.attr('data-status') || '');
                var prodiId = String(tr.attr('data-prodi-id') || '');
                allRows.push({
                    el: tr,
                    text: rowText,
                    status: status,
                    prodiId: prodiId
                });
            });

            filteredRows = allRows.slice();

            function renderTable() {
                var total = filteredRows.length;
                var effectivePerPage = perPage === -1 ? total : perPage;
                var totalPages = Math.ceil(total / effectivePerPage) || 1;
                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                var start = (currentPage - 1) * effectivePerPage;
                var end = perPage === -1 ? total : Math.min(start + effectivePerPage, total);

                // Hide all rows first
                $('#mahasiswaPenggunaTable tbody tr').hide();
                $('#emptySearchRow').remove();

                if (total === 0) {
                    $('#mahasiswaPenggunaTable tbody').append(
                        '<tr id="emptySearchRow"><td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-search me-1"></i> Data tidak ditemukan</td></tr>'
                    );
                    $('#penggunaMhsInfo').text('Menampilkan 0 dari 0 data');
                    $('#penggunaPagination').empty();
                    return;
                }

                // Show visible page slice
                for (var i = start; i < end; i++) {
                    filteredRows[i].el.show();
                }

                $('#penggunaMhsInfo').text('Menampilkan ' + (start + 1) + ' - ' + end + ' dari ' + total + ' data');

                // Render pagination buttons
                var pagHtml = '';
                pagHtml += '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">';
                pagHtml += '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '" title="Sebelumnya"><i class="fas fa-chevron-left"></i></a></li>';

                var startPage = Math.max(1, currentPage - 2);
                var endPage = Math.min(totalPages, currentPage + 2);

                if (startPage > 1) {
                    pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                    if (startPage > 2) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }

                for (var p = startPage; p <= endPage; p++) {
                    pagHtml += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">';
                    pagHtml += '<a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) pagHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    pagHtml += '<li class="page-item"><a class="page-link" href="#" data-page="' + totalPages + '">' + totalPages + '</a></li>';
                }

                pagHtml += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">';
                pagHtml += '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '" title="Selanjutnya"><i class="fas fa-chevron-right"></i></a></li>';

                $('#penggunaPagination').html(pagHtml);
            }

            function applyFilters() {
                var search = ($('#searchPenggunaMhs').val() || '').toLowerCase().trim();
                var status = ($('#filterStatusPengguna').val() || '').trim();
                var prodi = ($('#filterProdiPengguna').val() || '').trim();

                filteredRows = allRows.filter(function(row) {
                    if (search && row.text.indexOf(search) === -1) {
                        return false;
                    }
                    if (status !== '' && row.status !== status) {
                        return false;
                    }
                    if (prodi !== '' && row.prodiId !== prodi) {
                        return false;
                    }
                    return true;
                });

                currentPage = 1;
                renderTable();
            }

            // Real-time live search (instant as you type)
            $('#searchPenggunaMhs').on('input keyup search change', function() {
                applyFilters();
            });

            // Instant dropdown filters
            $('#filterStatusPengguna, #filterProdiPengguna').on('change', function() {
                applyFilters();
            });

            // Per page dropdown
            $('#penggunaPerPage').on('change', function() {
                perPage = parseInt($(this).val(), 10);
                currentPage = 1;
                renderTable();
            });

            // Pagination click handler
            $(document).on('click', '#penggunaPagination .page-link', function(e) {
                e.preventDefault();
                var p = parseInt($(this).attr('data-page'), 10);
                if (!isNaN(p) && p >= 1) {
                    currentPage = p;
                    renderTable();
                }
            });

            // Reset button
            $('#resetFilterPengguna').on('click', function() {
                $('#searchPenggunaMhs').val('');
                $('#filterStatusPengguna').val('');
                $('#filterProdiPengguna').val('');
                applyFilters();
            });

            // Initial render
            renderTable();
        });

        // Handle status change untuk form tambah
        $('#type').on('change', function() {
            const selectedType = $(this).val();
            const nimField = $('#numb_nim');
            const prodiField = $('#prodi_id');
            const nimOptional = $('#nim-optional');
            const prodiOptional = $('#prodi-optional');
            
            if (selectedType === '0') { // Calon mahasiswa
                nimField.removeAttr('required');
                prodiField.removeAttr('required');
                nimOptional.show();
                prodiOptional.show();
            } else { // Mahasantri aktif/non-aktif/alumni
                nimField.attr('required', 'required');
                prodiField.attr('required', 'required');
                nimOptional.hide();
                prodiOptional.hide();
            }
        });

        // Handle status change untuk form edit bersama
        function toggleEditMhsRequired(selectedType) {
            const nimField = $('#edit_mhs_numb_nim');
            const prodiField = $('#edit_mhs_prodi_id');
            if (String(selectedType) === '0') {
                nimField.removeAttr('required');
                prodiField.removeAttr('required');
            } else {
                nimField.attr('required', 'required');
                prodiField.attr('required', 'required');
            }
        }

        $('#edit_mhs_type').on('change', function() {
            toggleEditMhsRequired($(this).val());
        });

        $(document).on('click', '.btn-edit-mahasiswa', function() {
            const btn = $(this);
            const statusType = btn.attr('data-type') ?? '1';
            $('#editMahasiswaForm').attr('action', btn.attr('data-action') || '');
            $('#editMhsTitleName').text(btn.attr('data-name') || '');
            $('#edit_mhs_name').val(btn.attr('data-name') || '');
            $('#edit_mhs_email').val(btn.attr('data-email') || '');
            $('#edit_mhs_phone').val(btn.attr('data-phone') || '');
            $('#edit_mhs_password').val('');
            $('#edit_mhs_numb_nim').val(btn.attr('data-nim') || '');
            $('#edit_mhs_prodi_id').val(btn.attr('data-prodi') || '');
            $('#edit_mhs_kelas_id').val(btn.attr('data-kelas') || '0');
            $('#edit_mhs_type').val(statusType);
            $('#edit_mhs_semester').val(btn.attr('data-semester') || '');
            toggleEditMhsRequired(statusType);

            const modalEl = document.getElementById('editMahasiswaModal');
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                $(modalEl).modal('show');
            }
        });

        // Konfirmasi delete dengan SweetAlert
        function confirmDelete(code) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data mahasiswa yang dihapus tidak dapat dikembalikan!",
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

        // Konfirmasi reset password dengan SweetAlert
        function confirmResetPassword(code) {
            Swal.fire({
                title: 'Reset Password Mahasantri?',
                text: "Sistem akan men-generate password acak baru yang aman, dan mahasiswa diwajibkan mengganti password saat login pertama.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, reset password!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('reset-form-' + code).submit();
                }
            });
        }

        @if(session('reset_password_modal'))
            Swal.fire({
                title: 'Password Berhasil Direset!',
                html: `
                    <p class="mb-2">Password sementara untuk <b>{{ session('reset_password_modal.name') }}</b> (NIM: {{ session('reset_password_modal.nim') }}):</p>
                    <div class="p-3 my-3 bg-light border rounded text-center">
                        <span id="tempPasswordVal" class="fs-2 fw-bold text-primary font-monospace">{{ session('reset_password_modal.password') }}</span>
                    </div>
                    <p class="text-muted small mb-0"><i class="fas fa-shield-alt text-warning me-1"></i>Mahasiswa diwajibkan mengganti password ini saat login pertama kali.</p>
                `,
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: '<i class="fas fa-copy me-1"></i> Salin Password',
                cancelButtonText: 'Tutup',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    navigator.clipboard.writeText('{{ session('reset_password_modal.password') }}');
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersalin!',
                        text: 'Password sementara berhasil disalin ke clipboard.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        @endif

        // Toggle preview password (mata)
        $(document).on('click', '.toggle-password-btn', function() {
            const input = $(this).closest('.input-group').find('input');
            const icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    </script>
@endsection