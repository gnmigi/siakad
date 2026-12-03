<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Eksekutif Keuangan & Penagihan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #222;
            margin: 15px 20px;
            line-height: 1.3;
        }
        .kop-surat {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
            width: 100%;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }
        .kop-logo {
            width: 70px;
            text-align: center;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text h2 {
            margin: 0 0 2px 0;
            font-size: 15px;
            text-transform: uppercase;
            font-weight: bold;
            color: #1a365d;
        }
        .kop-text h3 {
            margin: 0 0 2px 0;
            font-size: 13px;
            font-weight: bold;
            color: #2b6cb0;
        }
        .kop-text p {
            margin: 0;
            font-size: 8.5px;
            color: #4a5568;
        }
        .title-box {
            text-align: center;
            margin-bottom: 12px;
        }
        .title-box h4 {
            margin: 0 0 4px 0;
            font-size: 13px;
            text-transform: uppercase;
            font-weight: bold;
            color: #2d3748;
            letter-spacing: 0.5px;
        }
        .title-box .meta-info {
            font-size: 9px;
            color: #718096;
        }
        .kpi-container {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .kpi-container td {
            border: 1px solid #cbd5e0;
            padding: 8px 10px;
            background-color: #f7fafc;
            width: 25%;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #718096;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .kpi-value {
            font-size: 12px;
            font-weight: bold;
            color: #1a202c;
        }
        .kpi-sub {
            font-size: 7.5px;
            color: #4a5568;
            margin-top: 2px;
        }
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #2d3748;
            margin: 12px 0 6px 0;
            text-transform: uppercase;
            border-left: 3px solid #3182ce;
            padding-left: 6px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e0;
            padding: 5px 6px;
        }
        table.data-table th {
            background-color: #edf2f7;
            font-weight: bold;
            color: #2d3748;
            text-align: center;
            font-size: 8.5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        .text-success { color: #276749; }
        .text-danger { color: #c53030; }
        .text-muted { color: #718096; }
        
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .signature-table td {
            border: none;
            vertical-align: top;
            width: 50%;
            text-align: center;
            font-size: 9.5px;
        }
        .signature-space {
            height: 55px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI DARI WEB SETTING -->
    @php
        $kopSuratData = null;
        $kopSuratMime = null;
        if (!empty($webs) && !empty($webs->kop_surat)) {
            $relPath = 'images/kop-surat/' . $webs->kop_surat;
            $absPath = \Illuminate\Support\Facades\Storage::disk('public')->path($relPath);
            if (!file_exists($absPath)) {
                $absPath = public_path('storage/images/kop-surat/' . $webs->kop_surat);
            }
            if (file_exists($absPath)) {
                $kopSuratData = base64_encode(file_get_contents($absPath));
                $kopSuratMime = mime_content_type($absPath);
            }
        }
    @endphp

    @if($kopSuratData)
        <div style="text-align: center; margin-bottom: 15px;">
            <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratData }}" style="width: 100%; max-height: 115px; object-fit: contain;" alt="Kop Surat">
        </div>
    @else
        <div class="kop-surat">
            <table class="kop-table">
                <tr>
                    <td class="kop-logo">
                        @php
                            $logoPath = public_path('logo.png');
                            if (isset($webs) && $webs->school_logo && file_exists(public_path('storage/images/logo/' . $webs->school_logo))) {
                                $logoPath = public_path('storage/images/logo/' . $webs->school_logo);
                            }
                        @endphp
                        @if(file_exists($logoPath))
                            <img src="{{ $logoPath }}" style="max-height: 55px; max-width: 65px;" alt="Logo">
                        @endif
                    </td>
                    <td class="kop-text">
                        <h2>{{ $webs->school_apps ?? 'MA\'HAD ALY MA\'AL AMIN' }}</h2>
                        <h3>{{ $webs->school_name ?? 'YAYASAN AL BALADUL AMIN' }}</h3>
                        <p>{{ $webs->school_address ?? 'Mandala, Telaga Langsat, Hulu Sungai Selatan, Kalimantan Selatan' }}</p>
                        <p>Website: {{ $webs->school_link ?? config('app.url') }} | Email: {{ $webs->school_email ?? 'info@maalamin.ac.id' }}</p>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <!-- JUDUL LAPORAN -->
    <div class="title-box">
        <h4>Laporan Eksekutif Realisasi Keuangan & Penagihan Mahasantri</h4>
        <div class="meta-info">
            Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}</strong>
            @if(!empty($takaName)) | Tahun Akademik: <strong>{{ $takaName }}</strong> @endif
            @if(!empty($prodiName)) | Program Studi: <strong>{{ $prodiName }}</strong> @endif
            | Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>

    <!-- RINGKASAN INDIKATOR KINERJA UTAMA (EXECUTIVE KPI) -->
    <table class="kpi-container">
        <tr>
            <td>
                <div class="kpi-label">Target Tagihan</div>
                <div class="kpi-value">Rp {{ number_format($kpi['total_billed'] ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['total_bills_count'] ?? 0) }} Total Tagihan</div>
            </td>
            <td>
                <div class="kpi-label">Realisasi Terkumpul</div>
                <div class="kpi-value text-success">Rp {{ number_format($kpi['total_collected'] ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['successful_transactions'] ?? 0) }} Pembayaran Berhasil</div>
            </td>
            <td>
                <div class="kpi-label">Sisa Tunggakan (Piutang)</div>
                <div class="kpi-value text-danger">Rp {{ number_format($kpi['total_overdue'] ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['overdue_students_count'] ?? 0) }} Mahasantri ({{ number_format($kpi['overdue_bills_count'] ?? 0) }} Tagihan)</div>
            </td>
            <td>
                <div class="kpi-label">Capaian Penerimaan</div>
                <div class="kpi-value">{{ $kpi['collection_rate'] ?? 0 }}%</div>
                <div class="kpi-sub">{{ $kpi['paying_students_count'] ?? 0 }} dari {{ $kpi['total_students_count'] ?? 0 }} Mahasantri Membayar</div>
                <div style="font-size: 8px; color: #555555; margin-top: 2px;">
                    (Lunas: {{ $kpi['fully_paid_students_count'] ?? 0 }} | Cicilan: {{ $kpi['installment_students_count'] ?? 0 }})
                </div>
            </td>
        </tr>
    </table>

    <!-- TABEL 1: REKAPITULASI PER PROGRAM STUDI -->
    <div class="section-title">1. Rekapitulasi Penagihan & Kelunasan per Program Studi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Program Studi</th>
                <th width="12%">Total Mhs</th>
                <th width="12%">Mhs Bayar</th>
                <th width="15%">Target Tagihan</th>
                <th width="15%">Realisasi Masuk</th>
                <th width="11%">% Capaian</th>
            </tr>
        </thead>
        <tbody>
            @forelse($prodiEfficiency as $idx => $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ $row->prodi_name }}</td>
                    <td class="text-center">{{ number_format($row->total_students) }}</td>
                    <td class="text-center">{{ number_format($row->paying_students) }}</td>
                    <td class="text-right">Rp {{ number_format($row->total_billed_amount, 0, ',', '.') }}</td>
                    <td class="text-right fw-bold text-success">Rp {{ number_format($row->collected_amount, 0, ',', '.') }}</td>
                    <td class="text-center fw-bold">{{ $row->amount_collection_rate }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada data penagihan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f7fafc; font-weight: bold;">
                <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                <td class="text-center">{{ number_format($kpi['total_students_count'] ?? 0) }}</td>
                <td class="text-center">{{ number_format($kpi['paying_students_count'] ?? 0) }}</td>
                <td class="text-right">Rp {{ number_format($kpi['total_billed'] ?? 0, 0, ',', '.') }}</td>
                <td class="text-right text-success">Rp {{ number_format($kpi['total_collected'] ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">{{ $kpi['collection_rate'] ?? 0 }}%</td>
            </tr>
        </tfoot>
    </table>

    <!-- TABEL 2: REKAPITULASI METODE PEMBAYARAN -->
    <div class="section-title">2. Distribusi Saluran / Metode Pembayaran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Kanal / Saluran Pembayaran</th>
                <th width="20%">Jumlah Transaksi</th>
                <th width="25%">Total Nominal Masuk</th>
                <th width="15%">Kontribusi (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paymentMethods as $m)
                @php
                    $pct = ($kpi['total_collected'] > 0) ? round(($m->total_amount / $kpi['total_collected']) * 100, 1) : 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ $m->name }}</td>
                    <td class="text-center">{{ number_format($m->transaction_count) }} transaksi</td>
                    <td class="text-right fw-bold text-success">Rp {{ number_format($m->total_amount, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $pct }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada transaksi pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TABEL 3: DAFTAR MAHASISWA DENGAN TUNGGAKAN TERTINGGI (TOP OVERDUE) -->
    @if(isset($topOverdueStudents) && $topOverdueStudents->count() > 0)
        <div class="section-title">3. Daftar Tunggakan Tertinggi Mahasantri (Perlu Tindak Lanjut)</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIM</th>
                    <th width="30%">Nama Mahasantri</th>
                    <th width="20%">Program Studi</th>
                    <th width="15%">Sisa Tunggakan</th>
                    <th width="15%">Status Tagihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topOverdueStudents as $s)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $s->numb_nim ?? '-' }}</td>
                        <td class="fw-bold">{{ $s->name }}</td>
                        <td>{{ $s->prodi_name ?? '-' }}</td>
                        <td class="text-right fw-bold text-danger">Rp {{ number_format($s->remaining_amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="text-danger fw-bold">Menunggak ({{ $s->pending_bills_count ?? 1 }} Tagihan)</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- LEMBAR PENGESAHAN TANDA TANGAN -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Mudir Ma'had Aly Ma'al Amin</strong>
                <div class="signature-space"></div>
                <div class="signature-name">{{ $webs->school_head ?? $webs->signature_name ?? 'Abuya Ustadz Fakhmi, M.Pd, Gr' }}</div>
                <div>Mudir Ma'had Aly</div>
            </td>
            <td>
                Telaga Langsat, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Kepala Departemen Keuangan</strong>
                <div class="signature-space"></div>
                <div class="signature-name">{{ auth()->user()->name ?? 'Bendahara Ma\'had' }}</div>
                <div>NIP/ID: {{ auth()->user()->nip ?? auth()->user()->username ?? 'Staf Keuangan' }}</div>
            </td>
        </tr>
    </table>

</body>
</html>
