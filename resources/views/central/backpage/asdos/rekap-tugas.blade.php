@extends('central.backpage.core-backpage-dosen')

@section('custom-css')
<style>
.tugas-mobile-card {
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.02);
}
[data-bs-theme="dark"] .tugas-mobile-card {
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
[data-bs-theme="dark"] .table-tugas thead th {
    background-color: #101c2c !important;
    color: #cbd5e1 !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}
[data-bs-theme="dark"] .table-tugas tbody td {
    color: #e2e8f0 !important;
    border-color: rgba(255, 255, 255, 0.05) !important;
}
[data-bs-theme="dark"] .bg-primary-lt .subheader { color: #bfdbfe !important; }
[data-bs-theme="dark"] .bg-success-lt .subheader { color: #bbf7d0 !important; }
[data-bs-theme="dark"] .bg-info-lt .subheader { color: #a5f3fc !important; }

/* Styling Paginasi di Dark Mode */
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

<div class="page-header d-print-none mb-2 mb-md-3">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('asdos.dashboard-render') }}">Dashboard Asdos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rekap Tugas</li>
                    </ol>
                </nav>
                <h2 class="page-title fs-3">
                    <i class="fas fa-tasks text-primary me-2"></i>{{ $pages }}
                </h2>
            </div>
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="d-flex gap-2">
                    <a id="btnCetakRekapAsdos" href="{{ route('asdos.rekap-tugas-print', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn btn-sm btn-outline-secondary flex-fill flex-md-grow-0" title="Buka format cetak resmi">
                        <i class="fas fa-print me-1"></i> Cetak Rekap
                    </a>
                    <a href="{{ route('asdos.dashboard-render') }}" class="btn btn-sm btn-primary flex-fill flex-md-grow-0">
                        <i class="fas fa-arrow-left me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Filter Periode Tugas (Live Auto-Filter) -->
        <div class="card mb-3 shadow-sm d-print-none">
            <div class="card-body p-3">
                <form id="asdosFilterForm" action="{{ route('asdos.rekap-tugas') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-6 col-md-5">
                        <label for="asdosFilterBulan" class="form-label small fw-bold">Bulan Pelaksanaan</label>
                        @php
                            $namaBulan = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];
                        @endphp
                        <select name="bulan" id="asdosFilterBulan" class="form-select form-select-sm auto-filter-asdos">
                            <option value="all" {{ $bulan == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach($namaBulan as $num => $nama)
                                <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-5">
                        <label for="asdosFilterTahun" class="form-label small fw-bold">Tahun</label>
                        <select name="tahun" id="asdosFilterTahun" class="form-select form-select-sm auto-filter-asdos">
                            <option value="all" {{ $tahun == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                            @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="button" id="btnResetAsdosFilter" class="btn btn-sm btn-outline-secondary w-100" title="Reset filter">
                            <i class="fas fa-undo me-1"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- CONTAINER CONTENT (UPDATE OTOMATIS TANPA RELOAD) -->
        <div id="asdosRekapContentArea" style="transition: opacity 0.2s ease;">
            <!-- Ringkasan Kinerja Tugas (Compact di Mobile) -->
            <div class="row g-2 mb-3">
                <div class="col-4">
                    <div class="card card-sm bg-primary-lt border-primary h-100 shadow-sm">
                        <div class="card-body p-2 p-md-3 text-center text-md-start">
                            <div class="subheader text-primary small">Total Sesi</div>
                            <div class="h2 mb-0 text-primary fw-bold">{{ $totalSesi }}</div>
                            <div class="text-muted small mt-1 d-none d-md-block">Sesi absensi selesai</div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card card-sm bg-success-lt border-success h-100 shadow-sm">
                        <div class="card-body p-2 p-md-3 text-center text-md-start">
                            <div class="subheader text-success small">Mhs Hadir</div>
                            <div class="h2 mb-0 text-success fw-bold">{{ $totalHadir }}</div>
                            <div class="text-muted small mt-1 d-none d-md-block">Total santri terabsen</div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card card-sm bg-info-lt border-info h-100 shadow-sm">
                        <div class="card-body p-2 p-md-3 text-center text-md-start">
                            <div class="subheader text-info small">Matkul</div>
                            <div class="h2 mb-0 text-info fw-bold">{{ $totalMatkul }}</div>
                            <div class="text-muted small mt-1 d-none d-md-block">Mata kuliah didampingi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel / Card Catatan Tugas -->
            <div class="card shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 py-md-3">
                    <h3 class="card-title text-primary mb-0 fs-4">
                        <i class="fas fa-list-check me-2"></i>Riwayat Pelaksanaan Tugas
                    </h3>
                    <span class="badge bg-blue-lt ms-auto">{{ $tugasList->total() }} Sesi Tugas</span>
                </div>

                <!-- TAMPILAN 1: MOBILE LIST CARDS (< 768px) -->
                <div class="d-block d-md-none p-2">
                    @forelse($tugasList as $idx => $t)
                        @php
                            $dayNameEn = date('l', strtotime($t->tanggal));
                            $dayNameId = $namaHari[$dayNameEn] ?? $dayNameEn;
                            $assignedIds = $t->mataKuliah ? array_filter([
                                $t->mataKuliah->dosen1_id ?? null,
                                $t->mataKuliah->dosen2_id ?? null,
                                $t->mataKuliah->dosen3_id ?? null,
                            ]) : [];
                            $isPengganti = (bool)$t->is_dosen_pengganti || ($t->dosen && !empty($assignedIds) && !in_array($t->dosen_id, $assignedIds) && (int)$t->dosen->raw_type === 1);
                            $dosenPengajarName = $isPengganti
                                ? ($t->dosen->name ?? '-')
                                : (($t->dosen && (int)$t->dosen->raw_type === 1) ? $t->dosen->name : ($t->mataKuliah->dosen1->name ?? '-'));
                        @endphp
                        <div class="tugas-mobile-card p-3 mb-2 shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-azure text-white fw-bold">Pertemuan {{ $t->pertemuan_ke }}</span>
                                <span class="badge bg-success-lt"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                            </div>
                            <div class="fw-bold fs-4 text-primary mb-1">{{ $t->mataKuliah->name ?? '-' }}</div>
                            <div class="text-muted small mb-2">
                                <i class="far fa-calendar-alt me-1"></i> {{ date('d/m/Y', strtotime($t->tanggal)) }} ({{ $dayNameId }})
                            </div>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="badge bg-blue-lt">{{ $t->kelompok }}</span>
                                @if(($t->metode ?? 'Offline') === 'Online')
                                    <span class="badge bg-purple-lt text-purple"><i class="fas fa-video me-1"></i> Daring</span>
                                @elseif(($t->metode ?? 'Offline') === 'Tugas')
                                    <span class="badge bg-warning-lt text-warning"><i class="fas fa-tasks me-1"></i> Tugas</span>
                                @else
                                    <span class="badge bg-teal-lt text-teal"><i class="fas fa-chalkboard-teacher me-1"></i> Tatap Muka</span>
                                @endif
                                @if($isPengganti)
                                    <span class="badge bg-orange-lt text-orange fw-bold"><i class="fas fa-exchange-alt me-1"></i> Dosen Pengganti</span>
                                @endif
                                <span class="badge bg-secondary-lt">{{ $t->mataKuliah->programStudi->name ?? '' }}</span>
                            </div>
                            <div class="small text-muted mb-2">
                                <i class="fas fa-user-tie me-1"></i>
                                @if($isPengganti)
                                    Pengajar: <strong>{{ $dosenPengajarName }}</strong>
                                    <span class="d-block ms-3">Menggantikan: {{ $t->mataKuliah->dosen1->name ?? '-' }}</span>
                                @else
                                    Dosen: <strong>{{ $dosenPengajarName }}</strong>
                                @endif
                            </div>
                            @if($t->materi)
                                <div class="p-2 bg-body-tertiary rounded small border mt-2">
                                    <span class="fw-bold">Materi:</span> {{ $t->materi }}
                                </div>
                            @endif
                            <div class="d-flex flex-wrap justify-content-end gap-2 mt-2 pt-2 border-top">
                                <a href="{{ route('dosen.absensi-kelas.show', ['mata_kuliah_id' => $t->mata_kuliah_id, 'pertemuan_ke' => $t->pertemuan_ke, 'kelompok' => $t->kelompok]) }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-users me-1"></i> Kehadiran
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary btn-quick-edit-pertemuan"
                                    data-url="{{ route('asdos.rekap-tugas-update-pertemuan', $t->id) }}"
                                    data-mk="{{ $t->mataKuliah->name ?? '-' }}"
                                    data-kelas="{{ $t->kelompok }}"
                                    data-tanggal="{{ date('Y-m-d', strtotime($t->tanggal)) }}"
                                    data-pertemuan="{{ $t->pertemuan_ke }}"
                                    data-metode="{{ $t->metode ?? 'Offline' }}"
                                    data-materi="{{ $t->materi ?? '' }}"
                                    data-absensi-url="{{ route('dosen.absensi-kelas.show', ['mata_kuliah_id' => $t->mata_kuliah_id, 'pertemuan_ke' => $t->pertemuan_ke, 'kelompok' => $t->kelompok]) }}">
                                    <i class="fas fa-pen me-1"></i> Edit Cepat
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger btn-cancel-pertemuan"
                                    data-url="{{ route('asdos.rekap-tugas-delete-pertemuan', $t->id) }}"
                                    data-mk="{{ $t->mataKuliah->name ?? '-' }}"
                                    data-kelas="{{ $t->kelompok }}"
                                    data-pertemuan="{{ $t->pertemuan_ke }}"
                                    data-tanggal="{{ date('d/m/Y', strtotime($t->tanggal)) }}">
                                    <i class="fas fa-trash-alt me-1"></i> Batalkan
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-clipboard-list fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada catatan tugas pada periode ini.
                        </div>
                    @endforelse
                </div>

                <!-- TAMPILAN 2: TABLE (DESKTOP, >= 768px) -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-vcenter table-striped table-hover table-tugas mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="w-1 text-center">No</th>
                                <th>Tanggal</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen Utama</th>
                                <th>Kelas</th>
                                <th class="text-center">Pertemuan Ke</th>
                                <th>Topik / Materi</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tugasList as $idx => $t)
                                @php
                                    $dayNameEn = date('l', strtotime($t->tanggal));
                                    $dayNameId = $namaHari[$dayNameEn] ?? $dayNameEn;
                                    $rowNumber = $tugasList->firstItem() ? ($tugasList->firstItem() + $idx) : ($idx + 1);
                                    $assignedIds = $t->mataKuliah ? array_filter([
                                        $t->mataKuliah->dosen1_id ?? null,
                                        $t->mataKuliah->dosen2_id ?? null,
                                        $t->mataKuliah->dosen3_id ?? null,
                                    ]) : [];
                                    $isPengganti = (bool)$t->is_dosen_pengganti || ($t->dosen && !empty($assignedIds) && !in_array($t->dosen_id, $assignedIds) && (int)$t->dosen->raw_type === 1);
                                    $dosenPengajarName = $isPengganti
                                        ? ($t->dosen->name ?? '-')
                                        : (($t->dosen && (int)$t->dosen->raw_type === 1) ? $t->dosen->name : ($t->mataKuliah->dosen1->name ?? '-'));
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $rowNumber }}</td>
                                    <td>
                                        <div class="fw-bold"><i class="far fa-calendar-alt me-1 text-primary"></i> {{ date('d/m/Y', strtotime($t->tanggal)) }}</div>
                                        <div class="text-muted small">{{ $dayNameId }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $t->mataKuliah->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $t->mataKuliah->programStudi->name ?? '' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $dosenPengajarName }}</div>
                                        @if($isPengganti)
                                            <span class="badge bg-orange-lt text-orange fw-bold mt-1" style="font-size: 0.7rem;">
                                                <i class="fas fa-exchange-alt me-1"></i> Dosen Pengganti
                                            </span>
                                            <div class="text-muted small">Menggantikan: {{ $t->mataKuliah->dosen1->name ?? '-' }}</div>
                                        @else
                                            <div class="text-muted small">Dosen Pengampu</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-blue-lt">{{ $t->kelompok }}</span>
                                        <div class="mt-1">
                                            @if(($t->metode ?? 'Offline') === 'Online')
                                                <span class="badge bg-purple-lt text-purple" style="font-size: 0.72rem;"><i class="fas fa-video me-1"></i> Daring</span>
                                            @elseif(($t->metode ?? 'Offline') === 'Tugas')
                                                <span class="badge bg-warning-lt text-warning" style="font-size: 0.72rem;"><i class="fas fa-tasks me-1"></i> Tugas</span>
                                            @else
                                                <span class="badge bg-teal-lt text-teal" style="font-size: 0.72rem;"><i class="fas fa-chalkboard-teacher me-1"></i> Tatap Muka</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-azure text-white fw-bold">Pertemuan {{ $t->pertemuan_ke }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $t->materi ?: '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-lt">
                                            <i class="fas fa-check-circle me-1"></i> Selesai
                                        </span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-quick-edit-pertemuan"
                                                title="Edit Cepat Sesi Pertemuan"
                                                data-url="{{ route('asdos.rekap-tugas-update-pertemuan', $t->id) }}"
                                                data-mk="{{ $t->mataKuliah->name ?? '-' }}"
                                                data-kelas="{{ $t->kelompok }}"
                                                data-tanggal="{{ date('Y-m-d', strtotime($t->tanggal)) }}"
                                                data-pertemuan="{{ $t->pertemuan_ke }}"
                                                data-metode="{{ $t->metode ?? 'Offline' }}"
                                                data-materi="{{ $t->materi ?? '' }}"
                                                data-absensi-url="{{ route('dosen.absensi-kelas.show', ['mata_kuliah_id' => $t->mata_kuliah_id, 'pertemuan_ke' => $t->pertemuan_ke, 'kelompok' => $t->kelompok]) }}">
                                                <i class="fas fa-pen me-1"></i> Edit
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger btn-cancel-pertemuan"
                                                title="Batalkan Sesi Absensi"
                                                data-url="{{ route('asdos.rekap-tugas-delete-pertemuan', $t->id) }}"
                                                data-mk="{{ $t->mataKuliah->name ?? '-' }}"
                                                data-kelas="{{ $t->kelompok }}"
                                                data-pertemuan="{{ $t->pertemuan_ke }}"
                                                data-tanggal="{{ date('d/m/Y', strtotime($t->tanggal)) }}">
                                                <i class="fas fa-trash-alt me-1"></i> Batalkan
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="fas fa-clipboard-list fs-1 d-block mb-2 text-secondary"></i>
                                        Belum ada catatan riwayat pelaksanaan tugas untuk periode yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- FOOTER DENGAN SISTEM PAGINASI -->
                @if($tugasList->hasPages() || $tugasList->total() > 0)
                    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
                        <p class="m-0 text-muted small">
                            Menampilkan <span>{{ $tugasList->firstItem() ?? 0 }}</span> s/d <span>{{ $tugasList->lastItem() ?? 0 }}</span> dari <span>{{ $tugasList->total() }}</span> sesi tugas
                        </p>
                        <div class="m-0">
                            {{ $tugasList->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT CEPAT PERTEMUAN ASDOS -->
<div class="modal modal-blur fade" id="modalQuickEditPertemuan" tabindex="-1" aria-labelledby="modalQuickEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formQuickEditPertemuan">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalQuickEditLabel">
                        <i class="fas fa-pen-to-square me-2 text-primary"></i> Edit Cepat Sesi Pertemuan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="p-2 px-3 rounded border bg-body-tertiary mb-3">
                        <div class="fw-bold text-primary" id="qeMkName">-</div>
                        <div class="small text-muted" id="qeKelasName">-</div>
                    </div>

                    <div id="qeErrorBox" class="alert alert-danger d-none py-2 small" role="alert"></div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="qeTanggal" class="form-label required">Tanggal Pertemuan</label>
                            <input type="date" id="qeTanggal" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="qePertemuanKe" class="form-label required">Pertemuan Ke</label>
                            <select id="qePertemuanKe" name="pertemuan_ke" class="form-select" required>
                                @for($p = 1; $p <= 14; $p++)
                                    <option value="{{ $p }}">Pertemuan {{ $p }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="qeMetode" class="form-label required">Metode Perkuliahan</label>
                            <select id="qeMetode" name="metode" class="form-select" required>
                                <option value="Offline">Tatap Muka (Offline)</option>
                                <option value="Online">Daring (Online)</option>
                                <option value="Tugas">Tugas / Penugasan</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="qeMateri" class="form-label">Topik / Materi</label>
                            <textarea id="qeMateri" name="materi" class="form-control" rows="3" maxlength="500" placeholder="Opsional: tulis topik atau materi pertemuan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <a id="qeAbsensiLink" href="#" class="btn btn-link text-decoration-none px-0">
                        <i class="fas fa-users me-1"></i> Edit Kehadiran Santri
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSaveQuickEdit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBulan = document.getElementById('asdosFilterBulan');
    const filterTahun = document.getElementById('asdosFilterTahun');
    const btnReset = document.getElementById('btnResetAsdosFilter');
    const contentArea = document.getElementById('asdosRekapContentArea');
    const btnCetak = document.getElementById('btnCetakRekapAsdos');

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

            const newContent = doc.getElementById('asdosRekapContentArea');
            if (newContent) {
                contentArea.innerHTML = newContent.innerHTML;
            }

            const newPrintBtn = doc.getElementById('btnCetakRekapAsdos');
            if (btnCetak && newPrintBtn) {
                btnCetak.href = newPrintBtn.href;
            }

            if (updateBrowserUrl) {
                window.history.pushState(null, '', urlStr);
            }

            bindPaginationLinks();
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('Asdos filter live error:', err);
            }
        })
        .finally(() => {
            contentArea.style.opacity = '1';
            contentArea.style.pointerEvents = 'auto';
        });
    }

    function triggerAutoFilter() {
        const url = new URL(window.location.origin + window.location.pathname);
        if (filterBulan && filterBulan.value) url.searchParams.set('bulan', filterBulan.value);
        if (filterTahun && filterTahun.value) url.searchParams.set('tahun', filterTahun.value);
        
        fetchFilteredData(url.toString(), true);
    }

    document.querySelectorAll('.auto-filter-asdos').forEach(sel => {
        sel.addEventListener('change', triggerAutoFilter);
    });

    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (filterBulan) filterBulan.value = '{{ date("m") }}';
            if (filterTahun) filterTahun.value = '{{ date("Y") }}';
            triggerAutoFilter();
        });
    }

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

    const quickEditModalEl = document.getElementById('modalQuickEditPertemuan');
    const quickEditForm = document.getElementById('formQuickEditPertemuan');
    const qeErrorBox = document.getElementById('qeErrorBox');
    const btnSaveQuickEdit = document.getElementById('btnSaveQuickEdit');
    let activeUpdateUrl = '';

    function getQuickEditModal() {
        const ModalCtor = (window.tabler && window.tabler.Modal)
            || (window.tabler && window.tabler.bootstrap && window.tabler.bootstrap.Modal)
            || (window.bootstrap && window.bootstrap.Modal)
            || null;
        if (!ModalCtor || !quickEditModalEl) return null;
        return typeof ModalCtor.getOrCreateInstance === 'function'
            ? ModalCtor.getOrCreateInstance(quickEditModalEl)
            : new ModalCtor(quickEditModalEl);
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    }

    function sendCancelPertemuan(url, triggerBtn) {
        const originalHtml = triggerBtn.innerHTML;
        triggerBtn.disabled = true;
        triggerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Membatalkan...';

        fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async (res) => {
            const payload = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(payload.message || 'Gagal membatalkan sesi absensi.');
            }
            return payload;
        })
        .then((payload) => {
            fetchFilteredData(window.location.href, false);
            if (window.Swal) {
                window.Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: payload.message || 'Sesi absensi berhasil dibatalkan.',
                    showConfirmButton: false,
                    timer: 2800
                });
            }
        })
        .catch((err) => {
            triggerBtn.disabled = false;
            triggerBtn.innerHTML = originalHtml;
            if (window.Swal) {
                window.Swal.fire({
                    icon: 'error',
                    title: 'Gagal Membatalkan',
                    text: err.message || 'Terjadi kesalahan saat membatalkan sesi.'
                });
            } else {
                alert(err.message || 'Terjadi kesalahan saat membatalkan sesi.');
            }
        });
    }

    if (contentArea) {
        contentArea.addEventListener('click', function (e) {
            const cancelBtn = e.target.closest('.btn-cancel-pertemuan');
            if (cancelBtn) {
                const cancelUrl = cancelBtn.dataset.url || '';
                if (!cancelUrl) return;
                const mk = cancelBtn.dataset.mk || '-';
                const kelas = cancelBtn.dataset.kelas || '-';
                const ke = cancelBtn.dataset.pertemuan || '-';
                const tanggal = cancelBtn.dataset.tanggal || '-';
                const detailMsg = `${mk} — ${kelas} (Pertemuan ke-${ke}, ${tanggal}). Data kehadiran santri di sesi ini akan dihapus permanen dan nilai keaktifan disesuaikan.`;

                if (window.Swal) {
                    window.Swal.fire({
                        icon: 'warning',
                        title: 'Batalkan Sesi Absensi?',
                        text: detailMsg,
                        showCancelButton: true,
                        confirmButtonColor: '#d63939',
                        cancelButtonText: 'Batal',
                        confirmButtonText: 'Ya, Batalkan Sesi'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            sendCancelPertemuan(cancelUrl, cancelBtn);
                        }
                    });
                } else if (confirm('Batalkan Sesi Absensi?\n' + detailMsg)) {
                    sendCancelPertemuan(cancelUrl, cancelBtn);
                }
                return;
            }

            const trigger = e.target.closest('.btn-quick-edit-pertemuan');
            if (!trigger) return;

            activeUpdateUrl = trigger.dataset.url || '';
            document.getElementById('qeMkName').textContent = trigger.dataset.mk || '-';
            document.getElementById('qeKelasName').textContent = trigger.dataset.kelas || '-';
            document.getElementById('qeTanggal').value = trigger.dataset.tanggal || '';
            document.getElementById('qePertemuanKe').value = trigger.dataset.pertemuan || '1';
            document.getElementById('qeMetode').value = trigger.dataset.metode || 'Offline';
            document.getElementById('qeMateri').value = trigger.dataset.materi || '';
            document.getElementById('qeAbsensiLink').href = trigger.dataset.absensiUrl || '#';

            qeErrorBox.classList.add('d-none');
            qeErrorBox.textContent = '';

            const modal = getQuickEditModal();
            if (modal) {
                modal.show();
            }
        });
    }

    if (quickEditForm) {
        quickEditForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!activeUpdateUrl) return;

            qeErrorBox.classList.add('d-none');
            qeErrorBox.textContent = '';

            const originalBtnHtml = btnSaveQuickEdit.innerHTML;
            btnSaveQuickEdit.disabled = true;
            btnSaveQuickEdit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';

            const csrfToken = getCsrfToken();

            fetch(activeUpdateUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    tanggal: document.getElementById('qeTanggal').value,
                    pertemuan_ke: document.getElementById('qePertemuanKe').value,
                    metode: document.getElementById('qeMetode').value,
                    materi: document.getElementById('qeMateri').value
                })
            })
            .then(async (res) => {
                const payload = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstFieldError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                    throw new Error(firstFieldError || payload.message || 'Gagal menyimpan perubahan sesi.');
                }
                return payload;
            })
            .then((payload) => {
                const modal = getQuickEditModal();
                if (modal) {
                    modal.hide();
                }
                fetchFilteredData(window.location.href, false);
                if (window.Swal) {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: payload.message || 'Sesi pertemuan diperbarui.',
                        showConfirmButton: false,
                        timer: 2600
                    });
                }
            })
            .catch((err) => {
                qeErrorBox.textContent = err.message || 'Terjadi kesalahan saat menyimpan.';
                qeErrorBox.classList.remove('d-none');
            })
            .finally(() => {
                btnSaveQuickEdit.disabled = false;
                btnSaveQuickEdit.innerHTML = originalBtnHtml;
            });
        });
    }

    window.addEventListener('popstate', function () {
        fetchFilteredData(window.location.href, false);
    });
});
</script>
@endsection
