@extends('central.backpage.core-backpage-mahasiswa')

@section('custom-css')
    <style>
        .krs-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: 14px;
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            color: var(--tblr-body-color);
        }

        .krs-stat-card {
            background: var(--tblr-card-bg, #ffffff);
            border-radius: 14px;
            border: 1px solid var(--tblr-border-color, #e2e8f0);
            padding: 1.15rem 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            height: 100%;
        }

        .krs-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .krs-table thead th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: var(--tblr-muted, #64748b);
            background: rgba(148, 163, 184, 0.08);
            border-bottom: 1px solid var(--tblr-border-color, #e2e8f0);
            padding: 0.85rem 1rem;
        }

        .krs-table tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--tblr-border-color, #e2e8f0);
        }

        .krs-table tfoot td,
        .krs-table tfoot th {
            padding: 0.9rem 1rem;
            background: rgba(148, 163, 184, 0.08);
            border-top: 2px solid var(--tblr-border-color, #e2e8f0);
            color: var(--tblr-body-color);
        }

        .krs-info-table td {
            padding: 0.45rem 0;
            border: none;
            vertical-align: top;
        }

        [data-bs-theme="dark"] .krs-card,
        [data-bs-theme="dark"] .krs-stat-card,
        body.theme-dark .krs-card,
        body.theme-dark .krs-stat-card {
            background: var(--tblr-bg-surface, #1b2434);
            border-color: var(--tblr-border-color-dark, rgba(255, 255, 255, 0.1));
        }

        [data-bs-theme="dark"] .krs-table tbody td,
        body.theme-dark .krs-table tbody td {
            border-color: var(--tblr-border-color-dark, rgba(255, 255, 255, 0.08));
        }
    </style>
@endsection

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">Akademik</div>
                    <h1 class="page-title h2">Detail KRS Semester {{ $krs->semester ?? '-' }}</h1>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        @if($krs->status === 'draft')
                            <form action="{{ route('mahasiswa.krs.submit', $krs->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin submit KRS ini?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
                                    Submit KRS
                                </button>
                            </form>
                        @endif

                        @if(in_array($krs->status, ['submitted', 'approved']))
                            <a href="{{ route('mahasiswa.krs.print', $krs->id) }}" class="btn btn-outline-success" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2"/><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4"/><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z"/></svg>
                                Cetak KRS
                            </a>
                            <a href="{{ route('mahasiswa.krs.export-pdf', $krs->id) }}" class="btn btn-outline-info">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9.5 14.5l2.5 2.5l2.5 -2.5"/></svg>
                                Export PDF
                            </a>
                        @endif

                        <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-outline-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6 -6"/></svg>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            @php
                $statusConfig = match($krs->status) {
                    'approved' => ['badge' => 'bg-green-lt', 'label' => 'Disetujui'],
                    'submitted' => ['badge' => 'bg-blue-lt', 'label' => 'Menunggu Persetujuan'],
                    'rejected' => ['badge' => 'bg-red-lt', 'label' => 'Ditolak'],
                    default => ['badge' => 'bg-yellow-lt', 'label' => 'Draft'],
                };
            @endphp

            <!-- Summary Metric Cards -->
            <div class="row row-cards mb-4">
                <div class="col-6 col-lg-3">
                    <div class="krs-stat-card d-flex align-items-center gap-3">
                        <div class="krs-stat-icon bg-blue-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6l0 13"/><path d="M12 6l0 13"/><path d="M21 6l0 13"/></svg>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Mata Kuliah</div>
                            <div class="h2 mb-0 fw-bold">{{ $krs->details->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="krs-stat-card d-flex align-items-center gap-3">
                        <div class="krs-stat-icon bg-green-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Total SKS</div>
                            <div class="h2 mb-0 fw-bold">{{ $krs->total_sks ?? 0 }} SKS</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="krs-stat-card d-flex align-items-center gap-3">
                        <div class="krs-stat-icon bg-teal-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/><path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4"/></svg>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Semester</div>
                            <div class="h2 mb-0 fw-bold">{{ $krs->semester ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="krs-stat-card d-flex align-items-center gap-3">
                        <div class="krs-stat-icon bg-purple-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/></svg>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Tahun Akademik</div>
                            <div class="h3 mb-0 fw-bold">{{ $krs->tahunAkademik->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KRS Info & Status Cards -->
            <div class="card krs-card mb-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h2 class="h4 card-title mb-3 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                Informasi Mahasantri
                            </h2>
                            <table class="table krs-info-table mb-0">
                                <tr>
                                    <td class="text-muted" style="width: 155px;">Nama Mahasantri</td>
                                    <td class="fw-semibold">: {{ $mahasiswa->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">NIM</td>
                                    <td class="fw-semibold font-monospace">: {{ $mahasiswa->numb_nim ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Program Studi</td>
                                    <td class="fw-semibold">: {{ $mahasiswa->prodi->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Semester / T.A.</td>
                                    <td class="fw-semibold">: Semester {{ $krs->semester ?? '-' }} ({{ $krs->tahunAkademik->name ?? '-' }})</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h2 class="h4 card-title mb-3 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 7v5l3 3"/></svg>
                                Status &amp; Riwayat Persetujuan
                            </h2>
                            <table class="table krs-info-table mb-0">
                                <tr>
                                    <td class="text-muted" style="width: 165px;">Status KRS</td>
                                    <td>:
                                        <span class="badge {{ $statusConfig['badge'] }} px-2 py-1 fw-semibold">
                                            {{ $statusConfig['label'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Pengisian</td>
                                    <td class="fw-semibold">: {{ $krs->tanggal_pengisian ? $krs->tanggal_pengisian->format('d M Y') : ($krs->created_at ? $krs->created_at->format('d M Y') : '-') }}</td>
                                </tr>
                                @if($krs->submitted_at)
                                    <tr>
                                        <td class="text-muted">Waktu Pengajuan</td>
                                        <td class="fw-semibold">: {{ $krs->submitted_at->format('d M Y, H:i') }} WIB</td>
                                    </tr>
                                @endif
                                @if($krs->status === 'approved')
                                    <tr>
                                        <td class="text-muted">Waktu Disetujui</td>
                                        <td class="fw-semibold">: {{ $krs->approved_at ? $krs->approved_at->format('d M Y, H:i') . ' WIB' : ($krs->updated_at ? $krs->updated_at->format('d M Y') : '-') }}</td>
                                    </tr>
                                    @if($krs->approvedBy)
                                        <tr>
                                            <td class="text-muted">Disetujui Oleh</td>
                                            <td class="fw-semibold">: {{ $krs->approvedBy->name }}</td>
                                        </tr>
                                    @endif
                                @elseif($krs->status === 'rejected')
                                    @if($krs->rejected_at)
                                        <tr>
                                            <td class="text-muted">Waktu Ditolak</td>
                                            <td class="fw-semibold">: {{ $krs->rejected_at->format('d M Y, H:i') }} WIB</td>
                                        </tr>
                                    @endif
                                    @if($krs->rejection_reason)
                                        <tr>
                                            <td class="text-muted">Catatan Penolakan</td>
                                            <td class="text-danger fw-semibold">: {{ $krs->rejection_reason }}</td>
                                        </tr>
                                    @endif
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course List -->
            <div class="card krs-card mb-4 overflow-hidden">
                <div class="card-header">
                    <h2 class="h4 card-title mb-0 d-flex align-items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-teal" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6l0 13"/><path d="M12 6l0 13"/><path d="M21 6l0 13"/></svg>
                        Daftar Mata Kuliah ({{ $krs->details->count() }})
                    </h2>
                </div>

                @if($krs->details->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover krs-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 56px;">No</th>
                                    <th style="width: 110px;">Kode</th>
                                    <th>Nama Mata Kuliah</th>
                                    <th>Dosen Pengampu</th>
                                    <th class="text-center" style="width: 90px;">SKS</th>
                                    <th class="text-center" style="width: 110px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($krs->details as $index => $detail)
                                    @php
                                        $mk = $detail->mataKuliah;
                                        $dosen1 = $mk?->dosen1;
                                        $dosen2 = ($mk?->dosen2 && $mk?->dosen2_id !== $mk?->dosen1_id) ? $mk->dosen2 : null;
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge bg-blue-lt fw-semibold">{{ $mk->code ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $mk->name ?? '-' }}</div>
                                            <div class="text-muted small">Semester {{ $mk->semester ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div>
                                                @if($dosen1)
                                                    {{ $dosen1->title_front ? $dosen1->title_front . ' ' : '' }}{{ $dosen1->name }}{{ $dosen1->title_behind ? ', ' . $dosen1->title_behind : '' }}
                                                @else
                                                    <span class="text-muted">Belum ditentukan</span>
                                                @endif
                                            </div>
                                            @if($dosen2)
                                                <div class="text-muted small">
                                                    {{ $dosen2->title_front ? $dosen2->title_front . ' ' : '' }}{{ $dosen2->name }}{{ $dosen2->title_behind ? ', ' . $dosen2->title_behind : '' }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-green-lt fw-semibold">{{ $detail->sks ?? 0 }} SKS</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-teal-lt fw-semibold">{{ ucfirst($detail->status ?? 'aktif') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end fw-bold">Total SKS Diambil:</th>
                                    <th class="text-center">
                                        <span class="badge bg-primary text-white fw-bold px-2 py-1">{{ $krs->total_sks ?? 0 }} SKS</span>
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <p class="text-muted mb-0">Belum ada mata kuliah yang dipilih untuk KRS ini.</p>
                    </div>
                @endif
            </div>

            <!-- Status Notice -->
            @if($krs->status === 'draft')
                <div class="alert alert-info mb-0">
                    <h3 class="h5 alert-title mb-1">KRS Masih Draft</h3>
                    <div class="text-muted small">
                        KRS Anda masih berstatus draft. Tekan tombol <strong>Submit KRS</strong> di kanan atas untuk mengajukan persetujuan.
                    </div>
                </div>
            @elseif($krs->status === 'submitted')
                <div class="alert alert-warning mb-0">
                    <h3 class="h5 alert-title mb-1">Menunggu Persetujuan</h3>
                    <div class="text-muted small">
                        KRS Anda sudah diajukan dan sedang menunggu tinjauan dari Dosen Pembimbing / Bagian Akademik.
                    </div>
                </div>
            @elseif($krs->status === 'approved')
                <div class="alert alert-success mb-0">
                    <h3 class="h5 alert-title mb-1">KRS Disetujui</h3>
                    <div class="text-muted small">
                        KRS Anda telah disetujui. Anda dapat menggunakan tombol <strong>Cetak KRS</strong> atau <strong>Export PDF</strong> sebagai bukti registrasi resmi.
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
