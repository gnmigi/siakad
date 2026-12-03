<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Tugas Asisten Dosen - {{ $user->name }} ({{ $periodeText }})</title>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.35;
            color: #111;
            background: #cbd5e1; /* Background meja kerja saat melihat di layar */
            margin: 0;
            padding: 0;
        }

        /* Toolbar Sticky di Atas Layar */
        .toolbar-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #1e293b;
            color: #f8fafc;
            padding: 10px 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .toolbar-content {
            max-width: 210mm;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .toolbar-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .toolbar-wrapper .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-print {
            background-color: #2563eb;
            color: #fff;
        }
        .btn-print:hover { background-color: #1d4ed8; }

        .btn-close {
            background-color: #475569;
            color: #fff;
        }
        .btn-close:hover { background-color: #334155; }

        /* Mobile Viewport Wrapper: Menjaga Lembar A4 Tetap Proporsional */
        .paper-viewport {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 20px 10px;
            display: flex;
            justify-content: center;
        }

        .document-wrapper {
            background: #ffffff;
            width: 210mm;
            min-width: 210mm; /* Mencegah kolom tabel hancur/tergencet di layar HP */
            min-height: 297mm;
            margin: 0 auto;
            padding: 15mm 15mm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.18);
            border-radius: 2px;
            box-sizing: border-box;
        }

        /* Header / Kop Surat */
        .kop-surat {
            text-align: center;
            margin-bottom: 12px;
        }

        .kop-surat img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .kop-text {
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .kop-text h2 {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 4px 0;
            letter-spacing: 0.5px;
        }

        .kop-text p {
            font-size: 9.5pt;
            margin: 2px 0;
            color: #333;
        }

        /* Judul Laporan */
        .report-title-box {
            text-align: center;
            margin: 15px 0 18px 0;
        }

        .report-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 4px 0;
        }

        .report-subtitle {
            font-size: 11pt;
            font-weight: 600;
            margin: 0;
            color: #222;
        }

        /* Informasi Asdos & Rekap Ringkas */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10.5pt;
        }

        .meta-table td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .meta-table .label {
            width: 170px;
            font-weight: 600;
        }

        .meta-table .colon {
            width: 15px;
            text-align: center;
        }

        /* Kotak Ringkasan Kinerja */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .summary-box {
            border: 1px solid #333;
            border-radius: 4px;
            padding: 8px 12px;
            text-align: center;
            background-color: #fafafa;
        }

        .summary-box .sum-label {
            font-size: 9pt;
            text-transform: uppercase;
            font-weight: 600;
            color: #555;
            margin-bottom: 3px;
        }

        .summary-box .sum-value {
            font-size: 14pt;
            font-weight: bold;
            color: #000;
        }

        /* Tabel Data Tugas */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 20px;
        }

        .data-table th, 
        .data-table td {
            border: 1px solid #000;
            padding: 6px 6px;
            vertical-align: top;
        }

        .data-table thead th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            text-transform: uppercase;
            font-size: 9pt;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }

        /* Tanda Tangan */
        .signature-wrapper {
            margin-top: 35px;
            width: 100%;
            display: table;
            table-layout: fixed;
            page-break-inside: avoid;
        }

        .sig-col {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10.5pt;
        }

        .sig-space {
            height: 70px;
        }

        .sig-name {
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            .no-print, .toolbar-wrapper {
                display: none !important;
            }
            body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .paper-viewport {
                padding: 0 !important;
                display: block !important;
                overflow: visible !important;
            }
            .document-wrapper {
                max-width: 100% !important;
                width: 100% !important;
                min-width: 100% !important;
                min-height: auto !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .data-table th {
                background-color: #eee !important;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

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
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $tglCetak = date('d') . ' ' . ($bulanIndo[(int)date('n')] ?? date('F')) . ' ' . date('Y');
@endphp

<!-- TOOLBAR ATAS (TERSEMBUNYI SAAT CETAK) -->
<div class="toolbar-wrapper no-print">
    <div class="toolbar-content">
        <div>
            <strong style="font-size: 14px;"><i class="fas fa-file-invoice me-1"></i> Rekap Pelaksanaan Tugas Asisten Dosen</strong>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">
                Periode: <strong>{{ $periodeText }}</strong> &bull; Total: <strong>{{ count($tugasList) }} Sesi</strong>
            </div>
        </div>
        <div class="toolbar-buttons">
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print"></i> Cetak / Simpan PDF
            </button>
            <a href="{{ route('asdos.dashboard-render') }}" class="btn btn-close" style="text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
            <button onclick="window.close()" class="btn btn-close">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>
</div>

<!-- CONTAINER PREVIEW LEMBAR KERJA A4 -->
<div class="paper-viewport">
    <div class="document-wrapper">
        <!-- KOP SURAT RESMI -->
        <div class="kop-surat">
            @php
                $kopPath = null;
                if ($webs && $webs->kop_surat) {
                    $possiblePath = public_path('storage/images/kop-surat/' . $webs->kop_surat);
                    if (file_exists($possiblePath)) {
                        $kopPath = asset('storage/images/kop-surat/' . $webs->kop_surat);
                    }
                }
            @endphp

            @if($kopPath)
                <img src="{{ $kopPath }}" alt="Kop Surat" style="max-height: 120px; width: 100%; object-fit: contain;">
            @else
                <div class="kop-text">
                    <h2>{{ $webs->school_apps ?? 'MA\'HAD ALY MA\'AL AMIN' }}</h2>
                    <p>{{ $webs->school_address ?? 'Mandala, Telaga Langsat, Hulu Sungai Selatan, Kalimantan Selatan' }}</p>
                    <p>
                        @if(!empty($webs->school_phone)) Telp: {{ $webs->school_phone }} @endif
                        @if(!empty($webs->school_email)) | Email: {{ $webs->school_email }} @endif
                        @if(!empty($webs->school_apps)) | Sistem: {{ $webs->school_apps }} @endif
                    </p>
                </div>
            @endif
        </div>

        <!-- JUDUL LAPORAN -->
        <div class="report-title-box">
            <div class="report-title">LAPORAN REKAP KEHADIRAN & PELAKSANAAN TUGAS ASISTEN DOSEN</div>
            <div class="report-subtitle">Periode: {{ $periodeText }}</div>
        </div>

        <!-- IDENTITAS ASISTEN DOSEN -->
        <table class="meta-table">
            <tr>
                <td class="label">Nama Asisten Dosen</td>
                <td class="colon">:</td>
                <td><strong>{{ $user->name }}</strong></td>
                <td class="label" style="width: 140px;">Status Penugasan</td>
                <td class="colon">:</td>
                <td>Asisten Dosen</td>
            </tr>
            <tr>
                <td class="label">ID Akun Petugas</td>
                <td class="colon">:</td>
                <td>{{ $user->code ?? $user->id }}</td>
                <td class="label">Tanggal Cetak</td>
                <td class="colon">:</td>
                <td>{{ $tglCetak }}</td>
            </tr>
            <tr>
                <td class="label">Periode Tugas</td>
                <td class="colon">:</td>
                <td><strong>{{ $periodeText }}</strong></td>
                <td class="label">Total Sesi Bertugas</td>
                <td class="colon">:</td>
                <td><strong>{{ $totalSesi }} Sesi Pertemuan</strong></td>
            </tr>
        </table>

        <!-- KOTAK RINGKASAN KINERJA -->
        <div class="summary-grid">
            <div class="summary-box">
                <div class="sum-label">Total Sesi Kehadiran Bertugas</div>
                <div class="sum-value">{{ $totalSesi }} Kali Pertemuan</div>
            </div>
            <div class="summary-box">
                <div class="sum-label">Mahasantri Terabsen Hadir</div>
                <div class="sum-value">{{ $totalHadir }} Santri</div>
            </div>
            <div class="summary-box">
                <div class="sum-label">Mata Kuliah Yang Didampingi</div>
                <div class="sum-value">{{ $totalMatkul }} Mata Kuliah</div>
            </div>
        </div>

        <!-- TABEL RINCIAN PERTEMUAN KELAS -->
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="width: 120px;">Hari & Tanggal</th>
                    <th style="width: 75px;">Sesi</th>
                    <th>Mata Kuliah & Program Studi</th>
                    <th>Dosen Pengampu Utama</th>
                    <th style="width: 70px;">Kelas</th>
                    <th>Topik / Pokok Bahasan</th>
                    <th style="width: 60px;">Mhs Hadir</th>
                    <th style="width: 65px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tugasList as $idx => $t)
                    @php
                        $dayNameEn = date('l', strtotime($t->tanggal));
                        $dayNameId = $namaHari[$dayNameEn] ?? $dayNameEn;
                        $mhsHadirCount = $t->absensi ? $t->absensi->where('status', 'Hadir')->count() : 0;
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
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $dayNameId }}, {{ date('d/m/Y', strtotime($t->tanggal)) }}</div>
                        </td>
                        <td class="text-center">
                            Pertemuan {{ $t->pertemuan_ke }}
                            <div style="font-size: 7.5pt; color: #555; margin-top: 2px;">
                                {{ ($t->metode ?? 'Offline') === 'Online' ? '[Daring]' : (($t->metode ?? 'Offline') === 'Tugas' ? '[Tugas]' : '[Tatap Muka]') }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $t->mataKuliah->name ?? '-' }}</div>
                            <div style="font-size: 8.5pt; color: #444;">{{ $t->mataKuliah->programStudi->name ?? '-' }}</div>
                        </td>
                        <td>
                            @if($isPengganti)
                                <strong>{{ $dosenPengajarName }}</strong>
                                <div style="font-size: 7.5pt; color: #b45309; font-weight: bold;">[Dosen Pengganti]</div>
                                <div style="font-size: 7.5pt; color: #555;">Menggantikan: {{ $t->mataKuliah->dosen1->name ?? '-' }}</div>
                            @else
                                {{ $dosenPengajarName }}
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $t->kelompok }}
                        </td>
                        <td>
                            {{ $t->materi ?: '-' }}
                        </td>
                        <td class="text-center fw-bold">
                            {{ $mhsHadirCount }}
                        </td>
                        <td class="text-center" style="font-weight: 600; color: #15803d;">
                            Selesai
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 25px; color: #666;">
                            Tidak ada riwayat pelaksanaan tugas asisten dosen pada periode {{ $periodeText }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TANDA TANGAN PENGESAHAN -->
        <div class="signature-wrapper">
            <div class="sig-col">
                <div>Mengetahui,</div>
                <div style="font-weight: 600;">{{ $webs->signature_title ?? 'Kepala Bagian Akademik' }}</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $webs->signature_name ?? 'Ustadz Syamsul Mu\'arif, M.Pd, Gr' }}</div>
                <div style="font-size: 9pt; color: #444; margin-top: 3px;">Bagian Akademik</div>
            </div>
            <div class="sig-col">
                <div>{{ $webs->school_city ?? 'Telaga Langsat' }}, {{ $tglCetak }}</div>
                <div style="font-weight: 600;">Asisten Dosen Yang Bertugas,</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $user->name }}</div>
                <div style="font-size: 9pt; color: #444; margin-top: 3px;">ID Akun: {{ $user->code ?? $user->id }}</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
