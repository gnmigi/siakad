<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Jadwal {{ ucfirst($jenis) }} Mahasantri</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header h3 {
            margin: 0 0 5px 0;
            font-size: 13px;
            font-weight: normal;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #555;
        }
        .title-box {
            text-align: center;
            margin-bottom: 15px;
        }
        .title-box h4 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
        }
        .text-center { text-align: center; }
        .text-nowrap { white-space: nowrap; }
        .footer-sign {
            margin-top: 30px;
            float: right;
            width: 250px;
            text-align: center;
        }
    </style>
</head>
<body>
    {{-- HEADER KOP SURAT RESMI --}}
    @php
        $kopSuratData = null;
        $kopSuratMime = null;
        if ($webs && $webs->kop_surat) {
            $absPath = storage_path('app/public/images/kop-surat/' . $webs->kop_surat);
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
        <div style="text-align: center; margin-bottom: 12px; border-bottom: 2px solid #000; padding-bottom: 6px;">
            <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratData }}" alt="Kop Surat" style="width: 100%; max-height: 120px; object-fit: contain;">
        </div>
    @else
        <div class="header">
            <h2>{{ $webs->school_name ?? "MA'HAD ALY AL BALADUL AMIN" }}</h2>
            <h3>BIRO ADMINISTRASI AKADEMIK & KEMAHASISWAAN (BAAK)</h3>
            <p>{{ $webs->school_address ?? 'Kalimantan Selatan' }} | Email: {{ $webs->school_email ?? '-' }}</p>
        </div>
    @endif

    <div class="title-box">
        <h4>JADWAL PELAKSANAAN {{ strtoupper($jenis === 'sempro' ? 'SEMINAR PROPOSAL (SEMPRO)' : 'SIDANG MUNAQASYAH') }}</h4>
        <div style="font-size: 10px; margin-top: 4px;">Tahun Akademik: {{ date('Y') }} | Dicetak: {{ date('d') }} {{ ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int)date('n') - 1] }} {{ date('Y, H:i') }} WIB</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 80px;">Waktu & Ruang</th>
                <th style="width: 130px;">Mahasantri</th>
                <th>Judul Risalah Ilmiah</th>
                <th style="width: 110px;">Dosen Pembimbing</th>
                <th style="width: 110px;">{{ $jenis === 'sempro' ? 'Dosen Penguji' : 'Majelis Penguji' }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sidangs as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-nowrap">
                        <strong>{{ $item->tanggal_sidang ? $item->tanggal_sidang->format('d/m/Y') : '-' }}</strong><br>
                        <span style="color: #0b69a3;">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</span><br>
                        <small>{{ $item->ruang->nama_ruang ?? ($item->ruangan_nama ?? 'TBA') }}</small>
                    </td>
                    <td>
                        <strong>{{ $item->tugasAkhir->mahasiswa->name ?? '-' }}</strong><br>
                        <small>NIM: {{ $item->tugasAkhir->mahasiswa->numb_nim ?? '-' }}</small><br>
                        <small style="color: #666;">{{ $item->tugasAkhir->mahasiswa->programStudi->name ?? '-' }}</small>
                    </td>
                    <td>
                        {{ $item->tugasAkhir->judul ?? '-' }}
                    </td>
                    <td style="font-size: 10px;">
                        <div><strong>P1:</strong> {{ $item->tugasAkhir->pembimbing1->nama_dosen ?? '-' }}</div>
                        @if($item->tugasAkhir->pembimbing2)
                            <div><strong>P2:</strong> {{ $item->tugasAkhir->pembimbing2->nama_dosen ?? '-' }}</div>
                        @endif
                    </td>
                    <td style="font-size: 10px;">
                        @if($item->jenis_sidang === 'sempro')
                            <strong>Penguji:</strong> {{ $item->penguji1->nama_dosen ?? '-' }}<br>
                            @if($item->sekretarisSidang)
                                <small>Notulis: {{ $item->sekretarisSidang->nama_dosen ?? '-' }}</small>
                            @endif
                        @else
                            <strong>Ketua:</strong> {{ $item->ketuaSidang->nama_dosen ?? '-' }}<br>
                            <strong>Penguji I:</strong> {{ $item->penguji1->nama_dosen ?? '-' }}<br>
                            @if($item->penguji2)
                                <strong>Penguji II:</strong> {{ $item->penguji2->nama_dosen ?? '-' }}
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">
                        Tidak ada data jadwal sidang yang tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tglCetakIndo = date('d') . ' ' . ($namaBulan[(int)date('n')] ?? date('F')) . ' ' . date('Y');
    @endphp

    <div class="footer-sign">
        <div>{{ $webs->school_city ?? 'HSS' }}, {{ $tglCetakIndo }}</div>
        <div style="margin-bottom: 55px;">Kepala Bagian Akademik (BAAK)</div>
        <div style="font-weight: bold; text-decoration: underline;">{{ $webs->signature_name ?? 'Ust. Syamsul Mu\'arif, M.Pd, Gr' }}</div>
    </div>
</body>
</html>
