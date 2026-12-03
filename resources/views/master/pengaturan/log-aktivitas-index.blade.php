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

        /* Dark mode card & controls overrides */
        [data-bs-theme="dark"] .card,
        .theme-dark .card {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
        }
        [data-bs-theme="dark"] .card-header,
        .theme-dark .card-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: rgba(255, 255, 255, 0.9);
        }
        [data-bs-theme="dark"] .card-body,
        .theme-dark .card-body {
            color: rgba(255, 255, 255, 0.9);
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
        }
        [data-bs-theme="dark"] .table thead th,
        .theme-dark .table thead th {
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            color: #94a3b8;
        }
        [data-bs-theme="dark"] .table td,
        .theme-dark .table td {
            color: #cbd5e1;
        }

        .table td {
            vertical-align: middle;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        /* Badge styling */
        .badge {
            padding: 0.5em 0.75em;
            font-weight: 500;
        }

        /* Filter form */
        .filter-form {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        [data-bs-theme="dark"] .filter-form,
        .theme-dark .filter-form {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select,
        .theme-dark .form-control,
        .theme-dark .form-select {
            background-color: rgba(0, 0, 0, 0.2) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
        }

        /* Responsive styling */
        @media screen and (max-width: 768px) {
            .table-responsive {
                border: none !important;
                background: transparent !important;
            }

            .table-responsive table,
            .table-responsive tbody,
            .table-responsive tr,
            .table-responsive td {
                display: block !important;
                width: 100% !important;
            }
            
            .table-responsive thead {
                display: none !important;
            }
            
            .table-responsive tr {
                background: #ffffff;
                border: 1px solid #eef2f6;
                border-radius: 12px !important;
                padding: 1.25rem !important;
                margin-bottom: 1.25rem !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
                position: relative;
            }
            [data-bs-theme="dark"] .table-responsive tr,
            .theme-dark .table-responsive tr {
                background: rgba(255, 255, 255, 0.05) !important;
                border: 1px solid rgba(255, 255, 255, 0.09) !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
            }
            
            .table-responsive td {
                border: none !important;
                padding: 0.5rem 0 !important;
                background: transparent !important;
                position: relative;
                display: block !important;
                text-align: left !important;
            }

            /* "No" cell: small badge style */
            .table-responsive td[data-label="No"] {
                display: inline-block !important;
                width: auto !important;
                background: #f1f5f9;
                color: #475569;
                font-weight: 700 !important;
                padding: 0.25rem 0.75rem !important;
                border-radius: 6px !important;
                font-size: 0.75rem !important;
                margin-bottom: 0.75rem !important;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="No"],
            .theme-dark .table-responsive td[data-label="No"] {
                background: rgba(255, 255, 255, 0.1) !important;
                color: #e2e8f0 !important;
            }
            .table-responsive td[data-label="No"]:before {
                content: "#";
                font-weight: bold;
            }

            /* "Waktu" cell: top right alignment */
            .table-responsive td[data-label="Waktu"] {
                display: inline-block !important;
                width: auto !important;
                float: right !important;
                color: #64748b;
                font-size: 0.75rem !important;
                padding: 0.25rem 0 !important;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Waktu"],
            .theme-dark .table-responsive td[data-label="Waktu"] {
                color: #94a3b8 !important;
            }
            
            /* Clear floats and style User cell */
            .table-responsive td[data-label="User"] {
                clear: both !important;
                font-size: 1.05rem !important;
                padding-top: 0.75rem !important;
                border-top: 1px solid #f1f5f9;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="User"],
            .theme-dark .table-responsive td[data-label="User"] {
                border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
                color: #f8fafc !important;
            }
            .table-responsive td[data-label="User"] .d-flex.flex-column {
                align-items: flex-start !important;
                text-align: left !important;
            }
            
            /* Hide default labels for No, Waktu, User */
            .table-responsive td[data-label="No"]:before,
            .table-responsive td[data-label="Waktu"]:before,
            .table-responsive td[data-label="User"]:before {
                display: none !important;
            }

            /* Style "Aksi" badge */
            .table-responsive td[data-label="Aksi"] {
                display: block !important;
                margin-top: 0.5rem !important;
            }
            .table-responsive td[data-label="Aksi"]:before {
                content: "Aksi: ";
                font-weight: 600;
                color: #64748b;
                font-size: 0.85rem;
                margin-right: 0.5rem;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Aksi"]:before,
            .theme-dark .table-responsive td[data-label="Aksi"]:before {
                color: #94a3b8 !important;
            }

            /* Style "Deskripsi" box */
            .table-responsive td[data-label="Deskripsi"] {
                color: #334155;
                font-size: 0.9rem !important;
                margin-top: 0.5rem !important;
                padding: 0.75rem !important;
                background: #f8fafc;
                border-radius: 8px !important;
                border: 1px solid #eef2f6;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Deskripsi"],
            .theme-dark .table-responsive td[data-label="Deskripsi"] {
                background: rgba(0, 0, 0, 0.25) !important;
                border: 1px solid rgba(255, 255, 255, 0.06) !important;
                color: #e2e8f0 !important;
            }
            .table-responsive td[data-label="Deskripsi"]:before {
                content: "Deskripsi";
                display: block !important;
                font-weight: 600;
                color: #64748b;
                font-size: 0.75rem;
                text-transform: uppercase;
                margin-bottom: 0.25rem;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Deskripsi"]:before,
            .theme-dark .table-responsive td[data-label="Deskripsi"]:before {
                color: #94a3b8 !important;
            }

            /* Style Action Buttons */
            .table-responsive td[data-label="Tindakan"] {
                border-top: 1px solid #f1f5f9;
                padding-top: 0.75rem !important;
                margin-top: 0.75rem !important;
                display: flex !important;
                justify-content: flex-end !important;
                align-items: center !important;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Tindakan"],
            .theme-dark .table-responsive td[data-label="Tindakan"] {
                border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
            }
            .table-responsive td[data-label="Tindakan"]:before {
                content: "Tindakan";
                font-weight: 600;
                color: #64748b;
                font-size: 0.85rem;
                margin-right: auto;
            }
            [data-bs-theme="dark"] .table-responsive td[data-label="Tindakan"]:before,
            .theme-dark .table-responsive td[data-label="Tindakan"]:before {
                color: #94a3b8 !important;
            }
        }

        .log-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .log-action-group form {
            margin: 0;
            display: inline-flex;
        }
        .log-action-btn {
            width: 30px;
            height: 30px;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 6px !important;
            font-size: 0.78rem;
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
                    <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterForm" aria-expanded="false" aria-controls="filterForm">
                        <i class="fas fa-filter me-2"></i>Filter Log
                    </button>
                </div>
                <div class="card-body">
                    <!-- Quick Stats -->
                    <div id="logQuickStatsArea">
                        <div class="row mb-4">
                            <div class="col-md-3 mb-2">
                                <div class="p-3 bg-light-primary rounded">
                                    <h6 class="mb-2">Total Log</h6>
                                    <h3 class="mb-0">{{ $totalLogs }}</h3>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="p-3 bg-light-success rounded">
                                    <h6 class="mb-2">User</h6>
                                    <h3 class="mb-0">{{ $userLogs }}</h3>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="p-3 bg-light-warning rounded">
                                    <h6 class="mb-2">Mahasantri</h6>
                                    <h3 class="mb-0">{{ $mahasiswaLogs }}</h3>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="p-3 bg-light-info rounded">
                                    <h6 class="mb-2">Dosen</h6>
                                    <h3 class="mb-0">{{ $dosenLogs }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $hasAdvancedFilter = request()->filled('user_type')
                            || request()->filled('action')
                            || request()->filled('model_type')
                            || request()->filled('user_search')
                            || request()->filled('start_date')
                            || request()->filled('end_date')
                            || request()->boolean('include_noise');
                    @endphp

                    <!-- Satu Kolom Pencarian Realtime (Cari ke Semua Log Database Tanpa Reload) -->
                    <form id="quickLogSearchForm" action="{{ route($spref . 'pengaturan.log-aktivitas-filter') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent">
                                <i id="logSearchIcon" class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="quickLogKeyword" class="form-control" name="keyword" value="{{ request('keyword') }}" autocomplete="off" placeholder="Ketik nama user, NIM, email, deskripsi, atau IP address untuk mencari log secara realtime...">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <a href="{{ route($spref . 'pengaturan.log-aktivitas-render') }}" id="btnResetLogSearch" class="btn btn-outline-secondary {{ (request()->filled('keyword') || $hasAdvancedFilter) ? '' : 'd-none' }}">Reset</a>
                        </div>
                    </form>

                    <!-- Filter Form -->
                    <div class="collapse {{ $hasAdvancedFilter ? 'show' : '' }}" id="filterForm">
                        <div class="card card-body border mb-3">
                            <form id="filterLogForm" action="{{ route($spref . 'pengaturan.log-aktivitas-filter') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="user_search" class="form-label">Khusus Nama / NIM / Email User</label>
                                        <input type="text" class="form-control" name="user_search" id="user_search" value="{{ request('user_search') }}" placeholder="Contoh: muslim, Ahmad, 2024...">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="user_type" class="form-label">Tipe User</label>
                                        <select class="form-select" name="user_type" id="user_type">
                                            <option value="">Semua Tipe</option>
                                            <option value="user" {{ request('user_type') === 'user' ? 'selected' : '' }}>Administrator / Staf</option>
                                            <option value="mahasiswa" {{ request('user_type') === 'mahasiswa' ? 'selected' : '' }}>Mahasantri</option>
                                            <option value="dosen" {{ request('user_type') === 'dosen' ? 'selected' : '' }}>Dosen / Asdos</option>
                                            <option value="pendaftar" {{ request('user_type') === 'pendaftar' ? 'selected' : '' }}>Pendaftar PMB</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="action" class="form-label">Aksi</label>
                                        <select class="form-select" name="action" id="action">
                                            <option value="">Semua Aksi</option>
                                            <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Membuat</option>
                                            <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Mengubah</option>
                                            <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Menghapus</option>
                                            <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                                            <option value="login_failed" {{ request('action') === 'login_failed' ? 'selected' : '' }}>Login Gagal</option>
                                            <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Logout</option>
                                            <option value="custom" {{ request('action') === 'custom' ? 'selected' : '' }}>Aktivitas</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="model_type" class="form-label">Kategori Data</label>
                                        <select class="form-select" name="model_type" id="model_type">
                                            <option value="">Semua Kategori</option>
                                            <option value="App\Models\Akademik\PertemuanKuliah" {{ request('model_type') === 'App\Models\Akademik\PertemuanKuliah' ? 'selected' : '' }}>Absensi Kelas / Pertemuan</option>
                                            <option value="App\Models\Pengaturan\WebSetting" {{ request('model_type') === 'App\Models\Pengaturan\WebSetting' ? 'selected' : '' }}>Pengaturan Sistem</option>
                                            <option value="App\Models\Keuangan\PaymentTransaction" {{ request('model_type') === 'App\Models\Keuangan\PaymentTransaction' ? 'selected' : '' }}>Transaksi Pembayaran</option>
                                            <option value="App\Models\Keuangan\TagihanKuliahGroup" {{ request('model_type') === 'App\Models\Keuangan\TagihanKuliahGroup' ? 'selected' : '' }}>Grup Tagihan Kuliah</option>
                                            <option value="App\Models\Mahasantri\KrsMahasiswa" {{ request('model_type') === 'App\Models\Mahasantri\KrsMahasiswa' ? 'selected' : '' }}>KRS Mahasantri</option>
                                            <option value="App\Models\Mahasantri" {{ request('model_type') === 'App\Models\Mahasantri' ? 'selected' : '' }}>Data Mahasantri</option>
                                            <option value="App\Models\Dosen" {{ request('model_type') === 'App\Models\Dosen' ? 'selected' : '' }}>Data Dosen / Asdos</option>
                                            <option value="App\Models\User" {{ request('model_type') === 'App\Models\User' ? 'selected' : '' }}>Akun Admin / Staf</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                                        <input type="date" class="form-control" name="start_date" id="start_date" value="{{ request('start_date') }}">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                                        <input type="date" class="form-control" name="end_date" id="end_date" value="{{ request('end_date') }}">
                                    </div>
                                    <div class="col-12 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="include_noise" value="1" id="include_noise" {{ request('include_noise') ? 'checked' : '' }}>
                                            <label class="form-check-label text-muted small" for="include_noise">
                                                Tampilkan log teknis lama yang berulang (cetak/lihat Kwitansi &amp; RiwayatPembayaran)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end gap-2">
                                        <a href="{{ route($spref . 'pengaturan.log-aktivitas-render') }}" id="btnResetFilterForm" class="btn btn-outline-secondary">Reset</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-filter me-2"></i>Terapkan Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Table -->
                    <div id="logTableArea">
                        <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>User</th>
                                    <th>Aksi</th>
                                    <th>Deskripsi</th>
                                    <th>Waktu</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $key => $log)
                                    <tr>
                                        <td data-label="No">{{ ++$key }}</td>
                                        <td data-label="User">
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold">{{ $log->user ? $log->user->name : ((int) $log->user_id === 0 ? 'Akun Tidak Dikenal' : 'User tidak ditemukan') }}</span>
                                                <small class="text-muted">{{ $log->userTypeDescription }}</small>
                                            </div>
                                        </td>
                                        <td data-label="Aksi">
                                            @php
                                                $actionBadgeClass = match($log->action) {
                                                    'create' => 'bg-light-success text-success',
                                                    'update' => 'bg-light-warning text-warning',
                                                    'delete', 'login_failed' => 'bg-light-danger text-danger',
                                                    default => 'bg-light-info text-info',
                                                };
                                            @endphp
                                            <span class="badge {{ $actionBadgeClass }}">
                                                {{ $log->actionDescription }}
                                            </span>
                                        </td>
                                        <td data-label="Deskripsi">{{ $log->description }}</td>
                                        <td data-label="Waktu" data-order="{{ $log->created_at->timestamp }}" data-utc-ts="{{ $log->created_at->timestamp }}">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-center" data-label="Tindakan">
                                            <div class="log-action-group">
                                                <a href="{{ route($spref . 'pengaturan.log-aktivitas-view', $log->id) }}" class="btn btn-sm btn-info log-action-btn" data-bs-toggle="tooltip" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($log->created_at && $log->created_at->lte(now()->subDays(30)))
                                                    <form action="{{ route($spref . 'pengaturan.log-aktivitas-delete', $log->id) }}" method="POST" id="delete-form-{{ $log->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-sm btn-danger log-action-btn" data-confirm-delete="true" data-bs-toggle="tooltip" title="Hapus Log (>30 Hari)" onclick="confirmDelete('{{ $log->id }}')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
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
        </div>
        
        <!-- Sidebar Content -->
        <div class="col-lg-4 col-12 mb-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Log Aktivitas</h5>
                </div>
                <div class="card-body">
                    <p>Bagian ini menampilkan informasi dan petunjuk terkait pengelolaan Log Aktivitas.</p>
                    
                    <div class="alert alert-light-info">
                        <h6 class="">Petunjuk Penggunaan:</h6>
                        <ul class="mb-0">
                            <li>Gunakan filter untuk mencari log spesifik</li>
                            <li>Klik ikon <i class="fas fa-eye"></i> untuk melihat detail log</li>
                            <li>Log yang berumur lebih dari 30 hari dapat dihapus</li>
                        </ul>
                    </div>
                    
                    <div id="logSidebarStats" class="mt-4">
                        <h6>Statistik Aktivitas</h6>
                        <div class="list-group">
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">Aktivitas Terbanyak</h6>
                                    <small class="text-muted">
                                        @php
                                            $actionCounts = $logs->groupBy('action')->map->count();
                                            $mostFrequentAction = $actionCounts->sortDesc()->keys()->first();
                                            $actionDescriptions = [
                                                'create' => 'Membuat',
                                                'update' => 'Mengubah',
                                                'delete' => 'Menghapus',
                                                'login' => 'Login',
                                                'login_failed' => 'Login Gagal',
                                                'logout' => 'Logout',
                                                'custom' => 'Aktivitas',
                                            ];
                                        @endphp
                                        {{ $mostFrequentAction ? ($actionDescriptions[$mostFrequentAction] ?? $mostFrequentAction) : '-' }}
                                    </small>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">User Paling Aktif</h6>
                                    <small class="text-muted">
                                        @php
                                            $userCounts = $logs->groupBy(fn($item) => ($item->user_type ?? 'user') . ':' . ($item->user_id ?? '0'))->map->count();
                                            $mostActiveKey = $userCounts->sortDesc()->keys()->first();
                                            $mostActiveLog = $mostActiveKey ? $logs->first(fn($item) => (($item->user_type ?? 'user') . ':' . ($item->user_id ?? '0')) === $mostActiveKey) : null;
                                            $mostActiveUser = $mostActiveLog?->user;
                                        @endphp
                                        {{ $mostActiveUser ? $mostActiveUser->name . ' (' . $mostActiveLog->userTypeDescription . ')' : '-' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dist/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>

    <script>
        let logDataTableInstance = null;
        let logSearchTimer = null;
        let logAbortController = null;

        function getLocalTzShortLabel(dateObj) {
            const offsetMin = -dateObj.getTimezoneOffset();
            if (offsetMin === 420) return 'WIB';
            if (offsetMin === 480) return 'WITA';
            if (offsetMin === 540) return 'WIT';
            try {
                return Intl.DateTimeFormat('id-ID', { timeZoneName: 'short' })
                    .formatToParts(dateObj)
                    .find(p => p.type === 'timeZoneName')?.value || '';
            } catch (e) {
                return '';
            }
        }

        function formatLocalLogTimestamps(root) {
            const scope = root || document;
            scope.querySelectorAll('[data-utc-ts]').forEach(el => {
                const ts = Number(el.dataset.utcTs);
                if (!ts || Number.isNaN(ts)) return;
                const d = new Date(ts * 1000);
                const pad = n => String(n).padStart(2, '0');
                const base = `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
                const tz = getLocalTzShortLabel(d);
                el.textContent = tz ? `${base} ${tz}` : base;
            });
        }

        function initLogDataTable() {
            const $table = $('#logTableArea .table');
            if (!$table.length) return;
            formatLocalLogTimestamps($table[0]);
            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
            }
            logDataTableInstance = $table.DataTable({
                searching: false,
                language: {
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
                responsive: false,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                order: [[4, 'desc']],
                columnDefs: [
                    { orderable: false, targets: -1 }
                ]
            });
        }

        function buildLogFilterUrl() {
            const filterUrl = "{{ route($spref . 'pengaturan.log-aktivitas-filter') }}";
            const params = new URLSearchParams();

            const keyword = $('#quickLogKeyword').val().trim();
            if (keyword !== '') params.set('keyword', keyword);

            const filterForm = document.getElementById('filterLogForm');
            if (filterForm) {
                const fd = new FormData(filterForm);
                for (const [k, v] of fd.entries()) {
                    const val = typeof v === 'string' ? v.trim() : v;
                    if (val !== '') params.set(k, val);
                }
            }

            const qs = params.toString();
            const hasParams = qs.length > 0;
            $('#btnResetLogSearch').toggleClass('d-none', !hasParams);

            return hasParams
                ? `${filterUrl}?${qs}`
                : "{{ route($spref . 'pengaturan.log-aktivitas-render') }}";
        }

        function fetchLogsRealtime(targetUrl) {
            const url = targetUrl || buildLogFilterUrl();
            if (logAbortController) {
                logAbortController.abort();
            }
            logAbortController = new AbortController();

            const $icon = $('#logSearchIcon');
            $icon.removeClass('fa-search').addClass('fa-spinner fa-spin');
            $('#logTableArea').css('opacity', '0.55');

            fetch(url, {
                signal: logAbortController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.text();
            })
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const newStats = doc.getElementById('logQuickStatsArea');
                const newTable = doc.getElementById('logTableArea');
                const newSidebar = doc.getElementById('logSidebarStats');

                if (newStats) $('#logQuickStatsArea').html(newStats.innerHTML);
                if (newTable) $('#logTableArea').html(newTable.innerHTML);
                if (newSidebar) $('#logSidebarStats').html(newSidebar.innerHTML);

                window.history.replaceState({}, '', url);
                initLogDataTable();
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    console.error('Log search error:', err);
                }
            })
            .finally(() => {
                $icon.removeClass('fa-spinner fa-spin').addClass('fa-search');
                $('#logTableArea').css('opacity', '1');
            });
        }

        $(document).ready(function() {
            initLogDataTable();

            $('#quickLogKeyword').on('input', function () {
                clearTimeout(logSearchTimer);
                logSearchTimer = setTimeout(() => fetchLogsRealtime(), 350);
            });

            $('#quickLogSearchForm, #filterLogForm').on('submit', function (e) {
                e.preventDefault();
                clearTimeout(logSearchTimer);
                fetchLogsRealtime();
            });

            $('#btnResetLogSearch, #btnResetFilterForm').on('click', function (e) {
                e.preventDefault();
                clearTimeout(logSearchTimer);
                $('#quickLogKeyword').val('');
                const filterForm = document.getElementById('filterLogForm');
                if (filterForm) filterForm.reset();
                $('#btnResetLogSearch').addClass('d-none');
                fetchLogsRealtime("{{ route($spref . 'pengaturan.log-aktivitas-render') }}");
            });
        });

        // Konfirmasi delete dengan SweetAlert
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Log aktivitas yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection