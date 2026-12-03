<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekap Kehadiran Mengajar - {{ $periodeText }}</title>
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
            background: #cbd5e1;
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
            min-width: 210mm;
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

        /* Informasi Metadata */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10pt;
        }

        .meta-table td {
            padding: 3px 4px;
            vertical-align: top;
        }

        .meta-table .label {
            width: 160px;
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

        .summary-box .sum-sub {
            font-size: 8pt;
            color: #666;
            margin-top: 2px;
        }

        /* Subheader Bagian */
        .section-heading {
            font-size: 11pt;
            font-weight: bold;
            margin: 18px 0 6px 0;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }

        /* Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-bottom: 18px;
        }

        .data-table th, 
        .data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: top;
        }

        .data-table thead th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            text-transform: uppercase;
            font-size: 8.5pt;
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
    $cakupanPengajar = $selectedPengajar ? $selectedPengajar->name : 'Semua Pengajar Terdaftar';
@endphp

<!-- TOOLBAR ATAS (TERSEMBUNYI SAAT CETAK) -->
<div class="toolbar-wrapper no-print">
    <div class="toolbar-content">
        <div>
            <strong style="font-size: 14px;"><i class="fas fa-file-invoice me-1"></i> Rekap Kehadiran Mengajar (Dosen & Asisten Dosen)</strong>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">
                Periode: <strong>{{ $periodeText }}</strong> &bull; Cakupan: <strong>{{ $cakupanPengajar }}</strong>
            </div>
        </div>
        <div class="toolbar-buttons">
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print"></i> Cetak / Simpan PDF
            </button>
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
            <div class="report-title">LAPORAN REKAPITULASI KEHADIRAN MENGAJAR</div>
            <div class="report-subtitle">Periode: {{ $periodeText }}</div>
        </div>

        <!-- METADATA LAPORAN -->
        <table class="meta-table">
            <tr>
                <td class="label">Cakupan Pengajar</td>
                <td class="colon">:</td>
                <td><strong>{{ $cakupanPengajar }}</strong></td>
                <td class="label" style="width: 130px;">Tanggal Cetak</td>
                <td class="colon">:</td>
                <td>{{ $tglCetak }}</td>
            </tr>
            <tr>
                <td class="label">Total Sesi Terlaksana</td>
                <td class="colon">:</td>
                <td><strong>{{ $grandTotalSesi }} Pertemuan</strong> ({{ $grandTotalOffline ?? 0 }} Tatap Muka, {{ $grandTotalOnline ?? 0 }} Daring, {{ $grandTotalTugas ?? 0 }} Tugas)</td>
                <td class="label">Pengajar Aktif</td>
                <td class="colon">:</td>
                <td>{{ $totalPengajarAktif ?? $totalAsdosAktif }} Orang Bertugas</td>
            </tr>
        </table>

        <!-- KOTAK RINGKASAN KINERJA -->
        <div class="summary-grid">
            <div class="summary-box">
                <div class="sum-label">Total Sesi Mengajar</div>
                <div class="sum-value">{{ $grandTotalSesi }} Pertemuan</div>
                <div class="sum-sub">{{ $grandTotalOffline ?? 0 }} Offline | {{ $grandTotalOnline ?? 0 }} Online | {{ $grandTotalTugas ?? 0 }} Tugas</div>
            </div>
            <div class="summary-box">
                <div class="sum-label">Pengajar Aktif Mengajar</div>
                <div class="sum-value">{{ $totalPengajarAktif ?? $totalAsdosAktif }} Orang</div>
                <div class="sum-sub">Dosen & Asisten Dosen Bertugas</div>
            </div>
            <div class="summary-box">
                <div class="sum-label">Mata Kuliah Terlaksana</div>
                <div class="sum-value">{{ $totalMatkulDidampingi }} Mata Kuliah</div>
                <div class="sum-sub">Cakupan Perkuliahan Berjalan</div>
            </div>
        </div>

        <!-- TABEL 1: REKAP PER PENGAJAR -->
        <div class="section-heading">1. Rekapitulasi Kehadiran & Metode Mengajar per Pengajar</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Nama Pengajar</th>
                    <th style="width: 90px;">Peran</th>
                    <th style="width: 55px;">Tatap Muka</th>
                    <th style="width: 50px;">Daring</th>
                    <th style="width: 50px;">Tugas</th>
                    <th style="width: 65px;">Total Sesi</th>
                    <th style="width: 60px;">Matkul</th>
                    <th style="width: 110px;">Terakhir Mengajar</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($summary as $row)
                    @php
                        $pObj = $row['pengajar'] ?? $row['asdos'];
                        $isAsdos = (int)($row['raw_type'] ?? 1) === 2;
                        $lastDateStr = '-';
                        if ($row['terakhir_tugas']) {
                            $lastDayName = $namaHari[date('l', strtotime($row['terakhir_tugas']))] ?? '';
                            $lastDateStr = $lastDayName . ', ' . date('d/m/Y', strtotime($row['terakhir_tugas']));
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>
                            <div class="fw-bold">{{ $pObj->name }}</div>
                        </td>
                        <td class="text-center">{{ $isAsdos ? 'Asdos' : 'Dosen Utama' }}</td>
                        <td class="text-center">{{ $row['total_offline'] ?? 0 }}</td>
                        <td class="text-center">{{ $row['total_online'] ?? 0 }}</td>
                        <td class="text-center">{{ $row['total_tugas'] ?? 0 }}</td>
                        <td class="text-center fw-bold">
                            {{ $row['total_sesi'] }} Sesi
                            @if(($row['total_pengganti'] ?? 0) > 0)
                                <div style="font-size: 7.5pt; color: #b45309; font-weight: 600;">({{ $row['total_pengganti'] }}x Pengganti)</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $row['total_matkul'] }}</td>
                        <td class="text-center" style="font-size: 8pt;">{{ $lastDateStr }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 15px; color: #666;">
                            Belum ada data pengajar terdaftar pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="3" class="text-right">TOTAL KESELURUHAN:</td>
                    <td class="text-center">{{ $grandTotalOffline ?? 0 }}</td>
                    <td class="text-center">{{ $grandTotalOnline ?? 0 }}</td>
                    <td class="text-center">{{ $grandTotalTugas ?? 0 }}</td>
                    <td class="text-center">{{ $grandTotalSesi }} Sesi</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>

        <!-- TABEL 2: RINCIAN PERTEMUAN KELAS -->
        <div class="section-heading">2. Rincian Riwayat Pertemuan Kelas yang Terlaksana</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="width: 95px;">Hari & Tanggal</th>
                    <th>Pengajar Bertugas</th>
                    <th style="width: 65px;">Metode</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen Utama</th>
                    <th style="width: 50px;">Kelas</th>
                    <th style="width: 45px;">Sesi</th>
                    <th>Topik / Materi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pertemuans as $idx => $p)
                    @php
                        $pDayName = $namaHari[date('l', strtotime($p->tanggal))] ?? date('l', strtotime($p->tanggal));
                        $metodeVal = $p->metode ?: 'Offline';
                        $metodeLabel = $metodeVal === 'Online' ? 'Daring' : ($metodeVal === 'Tugas' ? 'Tugas' : 'Tatap Muka');
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $pDayName }}</div>
                            <div style="font-size: 8pt;">{{ date('d/m/Y', strtotime($p->tanggal)) }}</div>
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
                            <strong>{{ $dosenPengajarName }}</strong>
                            @if($isPengganti)
                                <div style="font-size: 7.5pt; color: #b45309; font-weight: bold;">
                                    [Dosen Pengganti]
                                </div>
                            @endif
                            @if($asdosName)
                                <div style="font-size: 7.5pt; color: #555;">
                                    Asdos: {{ $asdosName }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center" style="font-weight: 600; font-size: 8pt;">
                            [{{ $metodeLabel }}]
                        </td>
                        <td>
                            <div class="fw-bold">{{ $p->mataKuliah->name ?? '-' }}</div>
                            <div style="font-size: 8pt; color: #444;">{{ $p->mataKuliah->programStudi->name ?? '' }}</div>
                        </td>
                        <td>
                            {{ $p->mataKuliah->dosen1->name ?? '-' }}
                            @if($isPengganti)
                                <div style="font-size: 7.5pt; color: #666;">(Digantikan)</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $p->kelompok }}</td>
                        <td class="text-center">Ke-{{ $p->pertemuan_ke }}</td>
                        <td style="font-size: 8pt;">{{ $p->materi ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px; color: #666;">
                            Tidak ada catatan riwayat pertemuan kelas pada periode {{ $periodeText }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TANDA TANGAN PENGESAHAN -->
        <div class="signature-wrapper">
            <div class="sig-col">
                <div>Mengetahui,</div>
                <div style="font-weight: 600;">Mudir Ma'had Aly</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $webs->school_head ?? 'Abuya Ustadz Fakhmi, M.Pd, Gr' }}</div>
                <div style="font-size: 9pt; color: #444; margin-top: 3px;">Pimpinan Ma'had Aly</div>
            </div>
            <div class="sig-col">
                <div>{{ $webs->school_city ?? 'Telaga Langsat' }}, {{ $tglCetak }}</div>
                <div style="font-weight: 600;">{{ $webs->signature_title ?? 'Bagian Keuangan & Administrasi' }},</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $webs->signature_name ?? 'Ustadz Syamsul Mu\'arif, M.Pd, Gr' }}</div>
                <div style="font-size: 9pt; color: #444; margin-top: 3px;">Verifikasi Honorarium & Kinerja</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
