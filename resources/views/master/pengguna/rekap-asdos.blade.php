@extends('core-themes.core-backpage')

@section('custom-css')
<style>
.table th, .table td {
    vertical-align: middle;
}

/* Penyesuaian Khusus Dark Mode agar Menyatu dengan Tema Siakad */
[data-bs-theme="dark"] .card,
.theme-dark .card {
    background-color: #182433 !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .card-header,
.theme-dark .card-header {
    background-color: transparent !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .card-title,
.theme-dark .card-title {
    color: #93c5fd !important;
}

[data-bs-theme="dark"] .page-title,
.theme-dark .page-title {
    color: #93c5fd !important;
}

[data-bs-theme="dark"] .breadcrumb-item a,
.theme-dark .breadcrumb-item a {
    color: #93c5fd !important;
}

[data-bs-theme="dark"] .breadcrumb-item.active,
.theme-dark .breadcrumb-item.active {
    color: #94a3b8 !important;
}

/* Summary Card Dark Mode */
[data-bs-theme="dark"] .bg-primary-lt,
.theme-dark .bg-primary-lt {
    background-color: rgba(37, 99, 235, 0.15) !important;
    border-color: rgba(59, 130, 246, 0.35) !important;
    color: #93c5fd !important;
}

[data-bs-theme="dark"] .bg-primary-lt .text-primary,
.theme-dark .bg-primary-lt .text-primary,
[data-bs-theme="dark"] .bg-primary-lt .subheader,
.theme-dark .bg-primary-lt .subheader {
    color: #bfdbfe !important;
}

[data-bs-theme="dark"] .bg-success-lt,
.theme-dark .bg-success-lt {
    background-color: rgba(16, 185, 129, 0.15) !important;
    border-color: rgba(16, 185, 129, 0.35) !important;
    color: #86efac !important;
}

[data-bs-theme="dark"] .bg-success-lt .text-success,
.theme-dark .bg-success-lt .text-success,
[data-bs-theme="dark"] .bg-success-lt .subheader,
.theme-dark .bg-success-lt .subheader {
    color: #bbf7d0 !important;
}

[data-bs-theme="dark"] .bg-info-lt,
.theme-dark .bg-info-lt {
    background-color: rgba(6, 182, 212, 0.15) !important;
    border-color: rgba(6, 182, 212, 0.35) !important;
    color: #67e8f9 !important;
}

[data-bs-theme="dark"] .bg-info-lt .text-info,
.theme-dark .bg-info-lt .text-info,
[data-bs-theme="dark"] .bg-info-lt .subheader,
.theme-dark .bg-info-lt .subheader {
    color: #a5f3fc !important;
}

/* Tabel Dark Mode */
[data-bs-theme="dark"] .table,
.theme-dark .table {
    color: #f1f5f9 !important;
}

[data-bs-theme="dark"] .table thead th,
.theme-dark .table thead th {
    background-color: #101c2c !important;
    color: #cbd5e1 !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}

[data-bs-theme="dark"] .table tbody td,
.theme-dark .table tbody td {
    border-color: rgba(255, 255, 255, 0.05) !important;
    color: #e2e8f0 !important;
}

[data-bs-theme="dark"] .table tfoot,
.theme-dark .table tfoot,
[data-bs-theme="dark"] .table tfoot th,
.theme-dark .table tfoot th {
    background-color: #101c2c !important;
    color: #f8fafc !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}

/* Form inputs di Dark Mode */
[data-bs-theme="dark"] .form-select,
[data-bs-theme="dark"] .form-control,
.theme-dark .form-select,
.theme-dark .form-control {
    background-color: #101c2c !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    color: #f8fafc !important;
}

/* Paginasi Dark Mode */
[data-bs-theme="dark"] .pagination .page-link {
    background-color: #182433;
    border-color: rgba(255, 255, 255, 0.1);
    color: #93c5fd;
}
[data-bs-theme="dark"] .pagination .page-item.active .page-link {
    background-color: #2563eb;
    border-color: #2563eb;
    color: #fff;
}
[data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
    background-color: #101c2c;
    border-color: rgba(255, 255, 255, 0.05);
    color: #64748b;
}

@media print {
    .d-print-none, .btn, .navbar, .page-header nav, form {
        display: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
}
</style>
@endsection

@section('content')
@php
    $namaHari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];
@endphp
<div class="row">
    <div class="col-12">
        <!-- Breadcrumb & Navigasi Atas -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        @if(($spref ?? '') === 'finance.')
                            <li class="breadcrumb-item"><a href="{{ route('finance.dashboard-render') }}">Finance</a></li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route($spref . 'dashboard-render') }}">Data Akademik</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">Rekap Kehadiran Mengajar</li>
                    </ol>
                </nav>
                <p class="text-muted small mb-0">Laporan akumulasi kehadiran mengajar (Tatap Muka, Daring, Penugasan) oleh Dosen & Asisten Dosen untuk verifikasi akademik dan honorarium.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a id="btnCetakLaporan" href="{{ route($spref . 'pengguna.rekap-asdos-print', ['bulan' => $bulan, 'tahun' => $tahun, 'kategori' => $kategori ?? 'all', 'dosen_id' => $dosenId ?? 'all']) }}" target="_blank" class="btn btn-outline-secondary">
                    <i class="fas fa-print me-1"></i> Cetak Laporan Resmi
                </a>
                @if(($spref ?? '') === 'finance.')
                    <a href="{{ route('finance.dashboard-render') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ route($spref . 'pengguna.dosen-render') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Master Dosen
                    </a>
                @endif
            </div>
        </div>

        <!-- Filter Form (Live Auto-Filter) -->
        <div class="card mb-3 shadow-sm d-print-none">
            <div class="card-body p-3">
                <form id="filterFormRekap" action="{{ route($spref . 'pengguna.rekap-asdos') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small fw-bold">Kategori Pengajar</label>
                        <select name="kategori" id="filterKategori" class="form-select form-select-sm auto-filter-select">
                            <option value="all" {{ ($kategori ?? 'all') == 'all' ? 'selected' : '' }}>Semua Pengajar (Dosen & Asdos)</option>
                            <option value="1" {{ ($kategori ?? '') == '1' ? 'selected' : '' }}>Dosen Pengampu / Utama</option>
                            <option value="2" {{ ($kategori ?? '') == '2' ? 'selected' : '' }}>Asisten Dosen (Asdos)</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small fw-bold">Bulan Pelaksanaan</label>
                        @php
                            $namaBulan = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];
                        @endphp
                        <select name="bulan" id="filterBulan" class="form-select form-select-sm auto-filter-select">
                            <option value="all" {{ $bulan == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach($namaBulan as $num => $nama)
                                <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label small fw-bold">Tahun</label>
                        <select name="tahun" id="filterTahun" class="form-select form-select-sm auto-filter-select">
                            <option value="all" {{ $tahun == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                            @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small fw-bold">Nama Pengajar</label>
                        <select name="dosen_id" id="filterPengajar" class="form-select form-select-sm auto-filter-select">
                            <option value="all" {{ ($dosenId ?? 'all') == 'all' ? 'selected' : '' }}>Semua Nama Pengajar</option>
                            @foreach($pengajarList as $p)
                                <option value="{{ $p->id }}" {{ ($dosenId ?? '') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ (int)$p->raw_type === 2 ? 'Asdos' : 'Dosen' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 col-sm-6 d-flex">
                        <button type="button" id="btnResetFilter" class="btn btn-sm btn-outline-secondary w-100" title="Reset filter ke default">
                            <i class="fas fa-undo"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- CONTAINER DATA REKAP (UPDATE OTOMATIS TANPA RELOAD HALAMAN) -->
        <div id="rekapContentArea" style="transition: opacity 0.2s ease;">
            <!-- Summary Cards -->
            <div class="row row-cards mb-3">
                <div class="col-sm-4">
                    <div class="card card-sm bg-primary-lt border-primary">
                        <div class="card-body">
                            <div class="subheader text-primary">Total Sesi Kehadiran Mengajar</div>
                            <div class="h2 mb-1 text-primary">{{ $grandTotalSesi }} Pertemuan</div>
                            <div class="d-flex flex-wrap gap-1 mt-1 small">
                                <span class="badge bg-teal text-white">{{ $grandTotalOffline ?? 0 }} Tatap Muka</span>
                                <span class="badge bg-indigo text-white">{{ $grandTotalOnline ?? 0 }} Daring</span>
                                <span class="badge bg-warning text-dark">{{ $grandTotalTugas ?? 0 }} Tugas</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card card-sm bg-success-lt border-success">
                        <div class="card-body">
                            <div class="subheader text-success">Pengajar Aktif Mengajar</div>
                            <div class="h2 mb-1 text-success">{{ $totalPengajarAktif ?? $totalAsdosAktif }} Orang Bertugas</div>
                            <div class="text-muted small mt-1">Dosen & Asdos yang memiliki catatan mengajar di periode ini</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card card-sm bg-info-lt border-info">
                        <div class="card-body">
                            <div class="subheader text-info">Mata Kuliah Berjalan</div>
                            <div class="h2 mb-1 text-info">{{ $totalMatkulDidampingi }} Mata Kuliah</div>
                            <div class="text-muted small mt-1">Total mata kuliah yang terselenggara sesi perkuliahannya</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel 1: Akumulasi Kehadiran Bertugas per Pengajar -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title text-primary mb-0">
                        <i class="fas fa-users-cog me-2"></i>Rekapitulasi Kehadiran & Metode Mengajar per Pengajar
                    </h4>
                    <span class="badge bg-blue-lt">{{ count($summary) }} Pengajar Terdata</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="w-1 text-center">No</th>
                                <th>Nama Pengajar</th>
                                <th class="text-center">Peran</th>
                                <th class="text-center" title="Pertemuan Tatap Muka di Kelas">Tatap Muka</th>
                                <th class="text-center" title="Pertemuan Kelas Online / Daring">Daring</th>
                                <th class="text-center" title="Penugasan Mandiri / Terstruktur">Tugas</th>
                                <th class="text-center">Total Sesi</th>
                                <th class="text-center">Mata Kuliah</th>
                                <th>Terakhir Mengajar</th>
                                <th class="text-center d-print-none">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @forelse($summary as $row)
                                @php
                                    $pObj = $row['pengajar'] ?? $row['asdos'];
                                    $isAsdos = (int)($row['raw_type'] ?? 1) === 2;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $no++ }}</td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $pObj->name }}</div>
                                        <div class="text-muted small">{{ $pObj->email ?? '-' }}</div>
                                    </td>
                                    <td class="text-center">
                                        @if($isAsdos)
                                            <span class="badge bg-purple text-white">Asisten Dosen</span>
                                        @else
                                            <span class="badge bg-azure text-white">Dosen Pengampu</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-teal-lt fw-bold">{{ $row['total_offline'] ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-indigo-lt fw-bold">{{ $row['total_online'] ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning-lt fw-bold">{{ $row['total_tugas'] ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary text-white fs-6">{{ $row['total_sesi'] }} Sesi</span>
                                        @if(($row['total_pengganti'] ?? 0) > 0)
                                            <div class="mt-1">
                                                <span class="badge bg-orange-lt text-orange fw-bold" style="font-size: 0.7rem;">
                                                    <i class="fas fa-exchange-alt me-1"></i>{{ $row['total_pengganti'] }}x Pengganti
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-azure-lt">{{ $row['total_matkul'] }} Matkul</span>
                                    </td>
                                    <td>
                                        @if($row['terakhir_tugas'])
                                            <div class="fw-semibold">{{ date('d/m/Y', strtotime($row['terakhir_tugas'])) }}</div>
                                            <div class="text-muted small">{{ $namaHari[date('l', strtotime($row['terakhir_tugas']))] ?? date('l', strtotime($row['terakhir_tugas'])) }}</div>
                                        @else
                                            <span class="text-muted small">Belum ada riwayat</span>
                                        @endif
                                    </td>
                                    <td class="text-center d-print-none">
                                        <a href="javascript:void(0)" onclick="filterSpecificPengajar('{{ $pObj->id }}')" 
                                           class="btn btn-sm btn-outline-primary" title="Filter rincian pertemuan pengajar ini saja">
                                            <i class="fas fa-filter me-1"></i> Rincian
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        Belum ada data pengajar yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end fw-bold">TOTAL KESELURUHAN:</th>
                                <th class="text-center fw-bold text-teal fs-6">{{ $grandTotalOffline ?? 0 }}</th>
                                <th class="text-center fw-bold text-indigo fs-6">{{ $grandTotalOnline ?? 0 }}</th>
                                <th class="text-center fw-bold text-warning fs-6">{{ $grandTotalTugas ?? 0 }}</th>
                                <th class="text-center fw-bold fs-5 text-primary">{{ $grandTotalSesi }} Sesi</th>
                                <th colspan="3" class="d-print-none"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tabel 2: Detail Riwayat Sesi Perkuliahan -->
            <div class="card shadow-sm" data-active-kelas-tab="{{ $kelasTab ?? 'all' }}">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h4 class="card-title text-primary mb-0">
                        <i class="fas fa-list-check me-2"></i>Rincian Riwayat Pertemuan Kelas yang Terlaksana
                    </h4>
                    <span class="badge bg-blue-lt">{{ $pertemuans->total() }} Data Catatan</span>
                </div>
                @if(!empty($kelasTabs))
                    <div class="border-bottom bg-body-tertiary px-3 pt-2 d-print-none">
                        <ul class="nav nav-tabs border-bottom-0 flex-nowrap overflow-auto" id="kelasFilterTabs" role="tablist" style="gap: 0.25rem;">
                            <li class="nav-item">
                                <a href="{{ request()->fullUrlWithQuery(['kelas_tab' => 'all', 'page' => 1]) }}"
                                   class="nav-link kelas-tab-link text-nowrap {{ ($kelasTab ?? 'all') === 'all' ? 'active fw-bold' : '' }}"
                                   data-kelas-tab="all">
                                    Semua Kelas
                                    <span class="badge bg-secondary-lt ms-1">{{ $allPertemuansTotal ?? $pertemuans->total() }}</span>
                                </a>
                            </li>
                            @foreach($kelasTabs as $tabName => $tabCount)
                                @php
                                    $isRegBTab = stripos($tabName, 'REG B') !== false || stripos($tabName, 'REGULER B') !== false;
                                @endphp
                                <li class="nav-item">
                                    <a href="{{ request()->fullUrlWithQuery(['kelas_tab' => $tabName, 'page' => 1]) }}"
                                       class="nav-link kelas-tab-link text-nowrap {{ ($kelasTab ?? 'all') === $tabName ? 'active fw-bold' : '' }}"
                                       data-kelas-tab="{{ $tabName }}">
                                        {{ $tabName }}
                                        <span class="badge {{ $isRegBTab ? 'bg-warning-lt text-warning' : 'bg-blue-lt' }} ms-1">{{ $tabCount }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-vcenter table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="w-1 text-center">No</th>
                                <th>Tanggal</th>
                                <th>Pengajar yang Bertugas</th>
                                <th class="text-center">Metode</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen Utama</th>
                                <th>Kelas</th>
                                <th class="text-center">Pertemuan</th>
                                <th>Topik / Materi</th>
                                <th class="text-center d-print-none">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pertemuans as $idx => $p)
                                @php
                                    $pDayName = $namaHari[date('l', strtotime($p->tanggal))] ?? date('l', strtotime($p->tanggal));
                                    $rowNumber = $pertemuans->firstItem() ? ($pertemuans->firstItem() + $idx) : ($idx + 1);
                                    $metodeVal = $p->metode ?: 'Offline';
                                    $pPengajar = $p->dosen;
                                    $isPengajarAsdos = $pPengajar && (int)$pPengajar->raw_type === 2;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $rowNumber }}</td>
                                    <td>
                                        <div class="fw-bold">{{ date('d/m/Y', strtotime($p->tanggal)) }}</div>
                                        <div class="text-muted small">{{ $pDayName }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $assignedIds = $p->mataKuliah ? array_filter([
                                                $p->mataKuliah->dosen1_id ?? null,
                                                $p->mataKuliah->dosen2_id ?? null,
                                                $p->mataKuliah->dosen3_id ?? null,
                                            ]) : [];
                                            $isPengganti = (bool)$p->is_dosen_pengganti || ($p->dosen && !empty($assignedIds) && !in_array($p->dosen_id, $assignedIds) && (int)$p->dosen->raw_type === 1);
                                            $dosenPengajarName = $p->dosen ? $p->dosen->name : ($p->mataKuliah->dosen1->name ?? '-');
                                            $asdosName = $p->asdos ? $p->asdos->name : null;
                                            if (!$isPengganti && $p->dosen && (int)$p->dosen->raw_type === 2) {
                                                $asdosName = $p->dosen->name;
                                                $dosenPengajarName = $p->mataKuliah->dosen1->name ?? 'Dosen Utama';
                                            }
                                        @endphp
                                        <div class="fw-semibold text-primary">
                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                            {{ $dosenPengajarName }}
                                        </div>
                                        @if($isPengganti)
                                            <div class="mt-1">
                                                <span class="badge bg-orange text-white" style="font-size: 0.72rem;">
                                                    <i class="fas fa-exchange-alt me-1"></i> Dosen Pengganti
                                                </span>
                                            </div>
                                        @endif
                                        @if($asdosName)
                                            <div class="text-muted small mt-1">
                                                <span class="badge bg-purple text-white" style="font-size: 0.72rem;">
                                                    <i class="fas fa-user-shield me-1"></i> Asdos: {{ $asdosName }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($metodeVal === 'Online')
                                            <span class="badge bg-indigo-lt fw-bold">
                                                <i class="fas fa-video me-1"></i> Daring
                                            </span>
                                        @elseif($metodeVal === 'Tugas')
                                            <span class="badge bg-warning-lt fw-bold">
                                                <i class="fas fa-tasks me-1"></i> Tugas
                                            </span>
                                        @else
                                            <span class="badge bg-teal-lt fw-bold">
                                                <i class="fas fa-users me-1"></i> Tatap Muka
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $p->mataKuliah->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $p->mataKuliah->programStudi->name ?? '' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $p->mataKuliah->dosen1->name ?? '-' }}</div>
                                        @if($isPengganti)
                                            <span class="badge bg-secondary-lt text-muted" style="font-size: 0.7rem;">Digantikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-blue-lt">{{ $p->kelompok }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-azure text-white">Ke-{{ $p->pertemuan_ke }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $p->materi ?: '-' }}</span>
                                    </td>
                                    <td class="text-center d-print-none">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger btn-cancel-pertemuan"
                                                data-url="{{ route('pengguna.rekap-asdos-delete-pertemuan', $p->id) }}"
                                                data-label="{{ ($p->mataKuliah->name ?? '-') . ' — ' . ($p->kelompok ?? '-') . ' (Pertemuan Ke-' . $p->pertemuan_ke . ', ' . date('d/m/Y', strtotime($p->tanggal)) . ')' }}"
                                                title="Batalkan / hapus sesi absen yang salah input">
                                            <i class="fas fa-trash-alt me-1"></i> Batalkan
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        Tidak ada data pertemuan kelas pada periode dan filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pertemuans->hasPages() || $pertemuans->total() > 0)
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
                        <p class="m-0 text-muted small">
                            Menampilkan <span>{{ $pertemuans->firstItem() ?? 0 }}</span> s/d <span>{{ $pertemuans->lastItem() ?? 0 }}</span> dari <span>{{ $pertemuans->total() }}</span> catatan pertemuan
                        </p>
                        <div class="m-0">
                            {{ $pertemuans->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterKategori = document.getElementById('filterKategori');
    const filterBulan = document.getElementById('filterBulan');
    const filterTahun = document.getElementById('filterTahun');
    const filterPengajar = document.getElementById('filterPengajar');
    const btnReset = document.getElementById('btnResetFilter');
    const contentArea = document.getElementById('rekapContentArea');
    const btnCetak = document.getElementById('btnCetakLaporan');

    let currentController = null;

    function fetchFilteredData(urlStr, updateBrowserUrl = true) {
        if (!contentArea) return;

        if (currentController) {
            currentController.abort();
        }
        currentController = new AbortController();

        contentArea.style.opacity = '0.5';
        contentArea.style.pointerEvents = 'none';

        fetch(urlStr, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: currentController.signal
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newContent = doc.getElementById('rekapContentArea');
            if (newContent) {
                contentArea.innerHTML = newContent.innerHTML;
            }

            // Perbarui URL tombol cetak laporan
            const newPrintBtn = doc.getElementById('btnCetakLaporan');
            if (btnCetak && newPrintBtn) {
                btnCetak.href = newPrintBtn.href;
            }

            // Perbarui opsi dropdown pengajar jika kategori diubah
            const newFilterPengajar = doc.getElementById('filterPengajar');
            if (newFilterPengajar && filterPengajar) {
                const currentVal = filterPengajar.value;
                filterPengajar.innerHTML = newFilterPengajar.innerHTML;
                filterPengajar.value = currentVal;
            }

            if (updateBrowserUrl) {
                window.history.pushState(null, '', urlStr);
            }

            bindPaginationLinks();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Filter live error:', err);
            }
        })
        .finally(() => {
            contentArea.style.opacity = '1';
            contentArea.style.pointerEvents = 'auto';
        });
    }

    function triggerAutoFilter(overrideKelasTab = null) {
        const url = new URL(window.location.origin + window.location.pathname);
        if (filterKategori && filterKategori.value) url.searchParams.set('kategori', filterKategori.value);
        if (filterBulan && filterBulan.value) url.searchParams.set('bulan', filterBulan.value);
        if (filterTahun && filterTahun.value) url.searchParams.set('tahun', filterTahun.value);
        if (filterPengajar && filterPengajar.value) {
            url.searchParams.set('dosen_id', filterPengajar.value);
            url.searchParams.set('asdos_id', filterPengajar.value);
        }
        const activeTabCard = contentArea ? contentArea.querySelector('[data-active-kelas-tab]') : null;
        const tabToUse = overrideKelasTab !== null
            ? overrideKelasTab
            : (activeTabCard ? activeTabCard.getAttribute('data-active-kelas-tab') : 'all');
        if (tabToUse && tabToUse !== 'all') {
            url.searchParams.set('kelas_tab', tabToUse);
        }
        
        fetchFilteredData(url.toString(), true);
    }

    // Auto trigger saat dropdown diubah
    document.querySelectorAll('.auto-filter-select').forEach(sel => {
        sel.addEventListener('change', () => triggerAutoFilter());
    });

    // Reset filter
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (filterKategori) filterKategori.value = 'all';
            if (filterBulan) filterBulan.value = '{{ date("m") }}';
            if (filterTahun) filterTahun.value = '{{ date("Y") }}';
            if (filterPengajar) filterPengajar.value = 'all';
            triggerAutoFilter('all');
        });
    }

    // Fungsi klik rincian per pengajar dari baris tabel
    window.filterSpecificPengajar = function (id) {
        if (filterPengajar) {
            filterPengajar.value = id;
            triggerAutoFilter();
        }
    };

    // Backward compatibility
    window.filterSpecificAsdos = window.filterSpecificPengajar;

    // Intercept klik paginasi agar tetap live tanpa reload halaman
    function bindPaginationLinks() {
        if (!contentArea) return;
        const pageLinks = contentArea.querySelectorAll('.pagination a.page-link');
        pageLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const targetHref = this.getAttribute('href');
                if (targetHref && targetHref !== '#') {
                    fetchFilteredData(targetHref, true);
                }
            });
        });
    }

    bindPaginationLinks();

    window.addEventListener('popstate', function () {
        fetchFilteredData(window.location.href, false);
    });

    if (contentArea) {
        contentArea.addEventListener('click', function (e) {
            const tabLink = e.target.closest('.kelas-tab-link');
            if (tabLink) {
                e.preventDefault();
                const tabName = tabLink.getAttribute('data-kelas-tab') || 'all';
                triggerAutoFilter(tabName);
                return;
            }

            const btn = e.target.closest('.btn-cancel-pertemuan');
            if (!btn) return;

            const deleteUrl = btn.getAttribute('data-url');
            const label = btn.getAttribute('data-label') || 'sesi pertemuan ini';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const executeCancel = () => {
                const origHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (window.Swal) {
                            Swal.fire({ icon: 'success', title: 'Sesi Dibatalkan', text: data.message, timer: 2000, showConfirmButton: false });
                        }
                        fetchFilteredData(window.location.href, false);
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                        alert(data.message || 'Gagal membatalkan sesi.');
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                    alert('Terjadi kesalahan jaringan saat membatalkan sesi.');
                });
            };

            if (window.Swal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Batalkan Sesi Absensi?',
                    html: '<p class="mb-1">Anda akan membatalkan catatan pertemuan:</p><strong>' + label + '</strong><p class="text-muted small mt-2 mb-0">Data kehadiran mahasantri pada sesi ini akan dihapus dan nilai keaktifan disinkronkan ulang.</p>',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Batalkan Sesi',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) executeCancel();
                });
            } else if (confirm('Batalkan sesi "' + label + '"? Data absensi sesi ini akan dihapus dan nilai keaktifan disinkronkan ulang.')) {
                executeCancel();
            }
        });
    }
});
</script>
@endsection
