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
            font-weight: 600;
        }
        .badge.bg-success, [data-bs-theme="dark"] .badge.bg-success, .theme-dark .badge.bg-success {
            background-color: #16a34a !important;
            color: #ffffff !important;
        }
        .badge.bg-primary, [data-bs-theme="dark"] .badge.bg-primary, .theme-dark .badge.bg-primary {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
        .badge.bg-secondary, [data-bs-theme="dark"] .badge.bg-secondary, .theme-dark .badge.bg-secondary {
            background-color: #64748b !important;
            color: #ffffff !important;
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
                    <div class="d-flex gap-2">
                        <a href="{{ route($spref . 'pengguna.rekap-asdos') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-check me-1"></i> Rekap Kehadiran Pengajar
                        </a>
                        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseForm" aria-expanded="false" aria-controls="collapseForm">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Pengguna
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-primary rounded">
                                <h6 class="mb-2">Total Pengguna</h6>
                                <h3 class="mb-0">{{ $dosen ? count($dosen) : 0 }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-success rounded">
                                <h6 class="mb-2">Dosen Aktif</h6>
                                <h3 class="mb-0">{{ $dosen ? $dosen->where('raw_type', 1)->count() : 0 }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="p-3 bg-light-info rounded">
                                <h6 class="mb-2">Asisten Dosen</h6>
                                <h3 class="mb-0">{{ $dosen ? $dosen->where('raw_type', 2)->count() : 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Collapsible Form -->
                    <div class="collapse" id="collapseForm">
                        <div class="card card-body border">
                            <h5 class="card-title mb-3">Tambah Pengguna Baru</h5>
                            <form action="{{ route($spref . 'pengguna.dosen-handle') }}" method="post">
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
                                        <label for="type" class="form-label">Departemen</label>
                                        <select class="form-select" name="type" id="type" required>
                                            <option value="">Pilih Departemen</option>
                                            <option value="0">Dosen Non-Aktif</option>
                                            <option value="1">Dosen Aktif</option>
                                            <option value="2">Asisten Dosen</option>
                                        </select>
                                        @error('type')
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
                    
                    <!-- Table -->
                    <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dosen as $key => $item)
                                    <tr>
                                        <td data-label="No">{{ ++$key }}</td>
                                        <td data-label="Nama">{{ $item->name }}</td>
                                        <td data-label="Email">{{ $item->email }}</td>
                                        <td data-label="Telepon">{{ $item->phone }}</td>
                                        <td data-label="Status">
                                            @if($item->raw_type == 1)
                                                <span class="badge bg-success text-white"><i class="fas fa-check-circle me-1"></i> Dosen Aktif</span>
                                            @elseif($item->raw_type == 2)
                                                <span class="badge bg-primary text-white"><i class="fas fa-user-shield me-1"></i> Asisten Dosen</span>
                                            @else
                                                <span class="badge bg-secondary text-white"><i class="fas fa-times-circle me-1"></i> Dosen Non-Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route($spref.'pengguna.dosen-views', $item->code) }}" class="btn btn-sm btn-secondary" data-bs-toggle="tooltip" title="Lihat Pengguna">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-primary btn-edit-dosen" data-bs-toggle="tooltip" title="Edit Pengguna"
                                                    data-action="{{ route($spref . 'pengguna.dosen-update', $item->code) }}"
                                                    data-name="{{ $item->name }}"
                                                    data-email="{{ $item->email }}"
                                                    data-phone="{{ $item->phone }}"
                                                    data-type="{{ $item->raw_type }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route($spref . 'pengguna.dosen-delete', $item->code) }}" method="POST" class="d-inline" id="delete-form-{{ $item->code }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Hapus Pengguna" onclick="confirmDelete('{{ $item->code }}')">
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
                </div>
            </div>
        </div>
        
        <!-- Sidebar Content -->
        <div class="col-lg-4 col-12 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Pengguna</h5>
                </div>
                <div class="card-body">
                    <p>Bagian ini menampilkan informasi umum dan petunjuk terkait pengelolaan Pengguna.</p>
                    
                    <div class="alert alert-light-success">
                        <h6 class="">Petunjuk Penggunaan:</h6>
                        <ul class="mb-0">
                            <li>Klik tombol "Tambah Pengguna" untuk menambahkan pengguna baru</li>
                            <li>Klik ikon <i class="fas fa-edit"></i> untuk mengedit data pengguna</li>
                            <li>Klik ikon <i class="fas fa-trash"></i> untuk menghapus pengguna</li>
                        </ul>
                    </div>

                    @if(count($dosen) > 0)
                        <div class="mt-4">
                            <h6>Pengguna Terbaru</h6>
                            <div class="list-group">
                                @foreach($dosen->sortByDesc('created_at')->take(3) as $user)
                                    <div class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1">{{ $user->email }}</p>
                                        <small class="text-muted">{{ $user->phone }}</small>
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
    <div class="modal fade" id="editDosenModal" tabindex="-1" role="dialog" aria-labelledby="editDosenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="editDosenForm" action="" method="POST">
                    @method('patch')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDosenModalLabel">Edit Pengguna - <span id="editDosenTitleName"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_dsn_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="name" id="edit_dsn_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dsn_email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="edit_dsn_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dsn_phone" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="phone" id="edit_dsn_phone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dsn_password" class="form-label">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password" id="edit_dsn_password" autocomplete="new-password">
                                    <button class="btn btn-outline-secondary toggle-password-btn" type="button" tabindex="-1" title="Lihat/Sembunyikan Password" aria-label="Lihat atau sembunyikan password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_dsn_type" class="form-label">Departemen</label>
                                <select class="form-select" name="type" id="edit_dsn_type" required>
                                    <option value="">Pilih Departemen</option>
                                    <option value="0">Dosen Non-Aktif</option>
                                    <option value="1">Dosen Aktif</option>
                                    <option value="2">Asisten Dosen</option>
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
    <script src="{{ asset('dist/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>

    <script>
        $(document).on('click', '.btn-edit-dosen', function() {
            const btn = $(this);
            $('#editDosenForm').attr('action', btn.attr('data-action') || '');
            $('#editDosenTitleName').text(btn.attr('data-name') || '');
            $('#edit_dsn_name').val(btn.attr('data-name') || '');
            $('#edit_dsn_email').val(btn.attr('data-email') || '');
            $('#edit_dsn_phone').val(btn.attr('data-phone') || '');
            $('#edit_dsn_password').val('');
            $('#edit_dsn_type').val(btn.attr('data-type') ?? '1');

            const modalEl = document.getElementById('editDosenModal');
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                $(modalEl).modal('show');
            }
        });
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

        // Initialize DataTable
        $(document).ready(function() {
            $('.table').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Data tidak ditemukan",
                    info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                    infoEmpty: "Tidak ada data yang tersedia",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]]
            });
        });

        // Konfirmasi delete dengan SweetAlert
        function confirmDelete(code) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data pengguna yang dihapus tidak dapat dikembalikan!",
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
    </script>
@endsection