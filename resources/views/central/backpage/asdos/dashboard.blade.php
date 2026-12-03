@extends('central.backpage.core-backpage-dosen')

@section('custom-css')
<style>
.badge-hari {
    font-size: 0.85rem;
    padding: 0.35rem 0.7rem;
}
.scrollbar-none::-webkit-scrollbar {
    display: none;
}
.scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.jadwal-mobile-card {
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.02);
    transition: transform 0.15s ease;
}
[data-bs-theme="dark"] .jadwal-mobile-card {
    background: #141f2d !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}
[data-bs-theme="dark"] .card-header {
    background-color: transparent !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}
[data-bs-theme="dark"] .card-title,
[data-bs-theme="dark"] .page-title {
    color: #93c5fd !important;
}
[data-bs-theme="dark"] .table thead th {
    background-color: #101c2c !important;
    color: #cbd5e1 !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}
[data-bs-theme="dark"] .table tbody td {
    color: #e2e8f0 !important;
    border-color: rgba(255, 255, 255, 0.05) !important;
}
</style>
@endsection

@section('content')
<div class="page-header d-print-none mb-2 mb-md-3">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <div class="page-pretitle small text-muted">{{ $menus }}</div>
                <h1 class="page-title fs-3">
                    <i class="fas fa-clipboard-check text-primary me-2"></i>{{ $pages }}
                </h1>
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="d-flex gap-2">
                    <a href="{{ route('asdos.rekap-tugas') }}" class="btn btn-sm btn-outline-primary flex-fill flex-md-grow-0">
                        <i class="fas fa-calendar-check me-1"></i> Rekap Tugas
                    </a>
                    <a href="{{ route('dosen.absensi-kelas.index') }}" class="btn btn-sm btn-primary flex-fill flex-md-grow-0">
                        <i class="fas fa-book-reader me-1"></i> Semua Matkul
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Banner Sambutan Asdos (Compact di Mobile) -->
        <div class="card mb-3 bg-primary-lt border-primary shadow-sm">
            <div class="card-body p-3">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <span class="avatar avatar-md bg-primary text-white rounded-circle">
                            <i class="fas fa-user-shield fs-3"></i>
                        </span>
                    </div>
                    <div class="col">
                        <h3 class="h4 mb-1 text-primary">Selamat Bertugas, {{ $user->name }}!</h3>
                        <div class="text-muted small">
                            Anda memiliki akses untuk mengelola absensi kelas yang berlangsung pada hari tugas.
                        </div>
                    </div>
                    <div class="col-auto text-end d-none d-lg-block">
                        <span class="badge bg-primary text-white badge-hari">
                            <i class="fas fa-calendar-day me-1"></i> {{ $hariIni }}, {{ date('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats (2x2 Grid di HP, 4 Kolom di Desktop) -->
        <div class="row g-2 mb-3">
            <div class="col-6 col-lg-3">
                <div class="card card-sm h-100 shadow-sm">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center">
                            <span class="bg-primary text-white avatar avatar-sm rounded me-2">
                                <i class="fas fa-clock"></i>
                            </span>
                            <div class="overflow-hidden">
                                <div class="font-weight-medium small text-truncate">Jadwal {{ $selectedHari }}</div>
                                <div class="text-muted small fw-bold">{{ $totalJadwalHariIni }} Kelas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-sm h-100 shadow-sm">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center">
                            <span class="bg-success text-white avatar avatar-sm rounded me-2">
                                <i class="fas fa-check-double"></i>
                            </span>
                            <div class="overflow-hidden">
                                <div class="font-weight-medium small text-truncate">Diabsen Hari Ini</div>
                                <div class="text-muted small fw-bold">{{ $sudahDiabsenHariIni }} Kelas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-sm h-100 shadow-sm">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center">
                            <span class="bg-info text-white avatar avatar-sm rounded me-2">
                                <i class="fas fa-tasks"></i>
                            </span>
                            <div class="overflow-hidden">
                                <div class="font-weight-medium small text-truncate">Tugas Bulan Ini</div>
                                <div class="text-muted small fw-bold">{{ $tugasSayaBulanIni }} Sesi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card card-sm h-100 shadow-sm">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center">
                            <span class="bg-secondary text-white avatar avatar-sm rounded me-2">
                                <i class="fas fa-history"></i>
                            </span>
                            <div class="overflow-hidden">
                                <div class="font-weight-medium small text-truncate">Total Riwayat</div>
                                <div class="text-muted small fw-bold">{{ $totalTugasAll }} Sesi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Hari Kerja Bertugas (Scrollable Horizontally di HP) -->
        <div class="card mb-3 shadow-sm">
            <div class="card-body p-2 p-md-3">
                <div class="d-flex align-items-center gap-2 mb-2 d-md-none">
                    <span class="fw-bold small text-muted"><i class="fas fa-calendar-week me-1"></i> Pilih Hari Piket:</span>
                </div>
                <div class="d-flex flex-nowrap overflow-auto gap-1 pb-1 scrollbar-none" style="-webkit-overflow-scrolling: touch;">
                    @foreach($hariList as $h)
                        <a href="{{ route('asdos.dashboard-render', ['hari' => $h]) }}" 
                           class="btn btn-sm text-nowrap flex-shrink-0 {{ $selectedHari == $h ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $h }}
                            @if($h == $hariIni)
                                <span class="badge bg-yellow text-dark ms-1" style="font-size: 0.65rem;">Hari Ini</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tabel Jadwal & Tugas Hari Terpilih -->
        <div class="card shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 py-md-3">
                <h3 class="card-title text-primary mb-0 fs-4">
                    <i class="fas fa-calendar-alt me-2"></i>Jadwal Hari <strong>{{ $selectedHari }}</strong>
                </h3>
                <span class="badge bg-azure-lt ms-auto">{{ count($jadwals) }} Kelas Terdaftar</span>
            </div>

            <!-- TAMPILAN 1: MOBILE CARD LIST (HP ONLY, < 768px) -->
            <div class="d-block d-md-none p-2">
                @forelse($jadwals as $idx => $j)
                    @php
                        $sudahAbsen = $pertemuansHariIni->where('mata_kuliah_id', $j->matkul_id)->first();
                        $waktuMulai = $j->waktuKuliah ? date('H:i', strtotime($j->waktuKuliah->time_start)) : '-';
                        $waktuSelesai = $j->waktuKuliah ? date('H:i', strtotime($j->waktuKuliah->time_ended)) : '-';
                    @endphp
                    <div class="jadwal-mobile-card p-3 mb-2 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary-lt fw-bold">
                                <i class="far fa-clock me-1"></i> {{ $waktuMulai }} - {{ $waktuSelesai }}
                            </span>
                            <span class="badge bg-secondary-lt">
                                <i class="fas fa-door-open me-1"></i> {{ $j->ruang->name ?? 'Ruang Kelas' }}
                            </span>
                        </div>
                        <h4 class="mb-1 text-primary fw-bold">{{ $j->mataKuliah->name ?? '-' }}</h4>
                        <div class="text-muted small mb-2">
                            {{ $j->mataKuliah->programStudi->name ?? '' }} • Sem. {{ $j->mataKuliah->semester ?? '-' }} ({{ $j->bsks ?? 2 }} SKS)
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-2 small">
                            <i class="fas fa-user-tie text-muted me-1"></i>
                            <span class="fw-semibold">{{ $j->dosen->name ?? ($j->mataKuliah->dosen1->name ?? '-') }}</span>
                        </div>
                        <div class="mb-3">
                            @if($j->kelas && $j->kelas->isNotEmpty())
                                @foreach($j->kelas as $k)
                                    <span class="badge bg-blue-lt me-1">{{ $k->name }}</span>
                                @endforeach
                            @else
                                <span class="badge bg-secondary-lt">Semua Kelas</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                @if($sudahAbsen)
                                    <span class="badge bg-success-lt" title="Sudah diinput absensi hari ini">
                                        <i class="fas fa-check-circle me-1"></i> P-{{ $sudahAbsen->pertemuan_ke }} Diabsen
                                    </span>
                                    @if($sudahAbsen->is_dosen_pengganti && $sudahAbsen->dosen)
                                        <span class="badge bg-orange-lt text-orange ms-1" title="Dosen Pengganti">
                                            <i class="fas fa-exchange-alt me-1"></i>{{ $sudahAbsen->dosen->name }}
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-warning-lt">
                                        <i class="fas fa-hourglass-half me-1"></i> Belum Diabsen
                                    </span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('dosen.absensi-kelas.show', ($j->kelas && $j->kelas->isNotEmpty()) ? ['mata_kuliah_id' => $j->matkul_id, 'kelompok' => $j->kelas->first()->name] : $j->matkul_id) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit me-1"></i> Isi Absen
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-calendar-times fs-2 d-block mb-2 text-secondary"></i>
                        Tidak ada jadwal kuliah pada hari <strong>{{ $selectedHari }}</strong>.
                    </div>
                @endforelse
            </div>

            <!-- TAMPILAN 2: TABLE (DESKTOP & TABLET, >= 768px) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-vcenter table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="w-1 text-center">No</th>
                            <th>Waktu & Ruang</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen Utama</th>
                            <th>Kelas / Kelompok</th>
                            <th class="text-center">Status Hari Ini</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $idx => $j)
                            @php
                                $sudahAbsen = $pertemuansHariIni->where('mata_kuliah_id', $j->matkul_id)->first();
                                $waktuMulai = $j->waktuKuliah ? date('H:i', strtotime($j->waktuKuliah->time_start)) : '-';
                                $waktuSelesai = $j->waktuKuliah ? date('H:i', strtotime($j->waktuKuliah->time_ended)) : '-';
                            @endphp
                            <tr>
                                <td class="text-center">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold"><i class="far fa-clock me-1 text-primary"></i> {{ $waktuMulai }} - {{ $waktuSelesai }}</div>
                                    <div class="text-muted small"><i class="fas fa-door-open me-1"></i> {{ $j->ruang->name ?? 'Ruang Kelas' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $j->mataKuliah->name ?? '-' }}</div>
                                    <div class="text-muted small">
                                        {{ $j->mataKuliah->programStudi->name ?? '' }} • Semester {{ $j->mataKuliah->semester ?? '-' }} ({{ $j->bsks ?? 2 }} SKS)
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $j->dosen->name ?? ($j->mataKuliah->dosen1->name ?? '-') }}</div>
                                    <div class="text-muted small">Dosen Pengampu</div>
                                </td>
                                <td>
                                    @if($j->kelas && $j->kelas->isNotEmpty())
                                        @foreach($j->kelas as $k)
                                            <span class="badge bg-blue-lt me-1">{{ $k->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">Semua Kelas</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($sudahAbsen)
                                        <span class="badge bg-success-lt">
                                            <i class="fas fa-check-circle me-1"></i> Sudah Diabsen (P-{{ $sudahAbsen->pertemuan_ke }})
                                        </span>
                                        @if($sudahAbsen->dosen)
                                            <div class="text-muted small mt-1">
                                                Oleh: {{ $sudahAbsen->dosen->name }}
                                                @if($sudahAbsen->is_dosen_pengganti)
                                                    <span class="badge bg-orange-lt text-orange ms-1">Pengganti</span>
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge bg-warning-lt">
                                            <i class="fas fa-hourglass-half me-1"></i> Belum Diabsen
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('dosen.absensi-kelas.show', ($j->kelas && $j->kelas->isNotEmpty()) ? ['mata_kuliah_id' => $j->matkul_id, 'kelompok' => $j->kelas->first()->name] : $j->matkul_id) }}" 
                                       class="btn btn-sm btn-primary shadow-sm w-100">
                                        <i class="fas fa-edit me-1"></i> Isi Absensi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-calendar-times fs-2 d-block mb-2 text-secondary"></i>
                                    Tidak ada jadwal kuliah pada hari <strong>{{ $selectedHari }}</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
