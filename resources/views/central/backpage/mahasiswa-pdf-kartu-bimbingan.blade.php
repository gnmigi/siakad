<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Kendali Bimbingan Risalah - {{ $tugasAkhir->mahasiswa->name ?? 'Mahasantri' }}</title>
    <style>
        @page {
            margin: 1.8cm 2cm;
            size: A4 portrait;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            line-height: 1.4;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .doc-subtitle {
            font-size: 10.5pt;
            margin-bottom: 15px;
        }

        .content-table {
            width: 100%;
            margin-bottom: 12px;
        }

        .content-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .content-table td.label {
            width: 36%;
            white-space: nowrap;
        }

        .content-table td.colon {
            width: 3%;
            text-align: center;
        }

        .content-table td.value {
            width: 61%;
        }

        .log-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 15px 0;
        }

        .log-table th, .log-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            font-size: 9.5pt;
        }

        .log-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .sign-table {
            width: 100%;
            margin-top: 25px;
        }

        .sign-table td {
            vertical-align: top;
            text-align: center;
            width: 50%;
        }
    </style>
</head>
<body>

    @php
        $kopSuratData = null;
        $kopSuratMime = null;
        if ($webs && $webs->kop_surat) {
            $absPath = \Illuminate\Support\Facades\Storage::disk('public')->path('images/kop-surat/' . $webs->kop_surat);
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
    @endif

    <div class="text-center">
        <div class="doc-title">KARTU KENDALI BIMBINGAN RISALAH ILMIAH</div>
        <div class="doc-subtitle">PROGRAM STUDI MARHALAH ULA (S1) MA'HAD ALY</div>
    </div>

    <table class="content-table">
        <tr>
            <td class="label">Nama Mahasantri</td>
            <td class="colon">:</td>
            <td class="value"><strong>{{ $tugasAkhir->mahasiswa->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Nomor Induk Mahasantri (NIM)</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->mahasiswa->numb_nim ?? $tugasAkhir->mahasiswa->nim ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi / Takhasus</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->mahasiswa->programStudi->name ?? $tugasAkhir->mahasiswa->programStudi->nama_program_studi ?? $tugasAkhir->mahasiswa->prodi->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Dosen Pembimbing I</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->pembimbing1->nama_dosen ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Dosen Pembimbing II</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->pembimbing2->nama_dosen ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Judul Risalah</td>
            <td class="colon">:</td>
            <td class="value"><em>"{{ $tugasAkhir->judul }}"</em></td>
        </tr>
    </table>

    <div style="font-weight: bold; margin-bottom: 4px;">Riwayat Konsultasi Bimbingan Berkala:</div>
    <table class="log-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 16%;">Tahap / Bab</th>
                <th style="width: 35%;">Uraian Materi Konsultasi</th>
                <th style="width: 20%;">Catatan & Arahan Pembimbing</th>
                <th style="width: 10%;">Paraf</th>
            </tr>
        </thead>
        <tbody>
            @php
                $existingCount = $tugasAkhir->bimbingans ? $tugasAkhir->bimbingans->count() : 0;
                $targetRows = max(8, $existingCount);
            @endphp

            @if($existingCount > 0)
                @foreach($tugasAkhir->bimbingans as $index => $b)
                    <tr style="min-height: 35px;">
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="text-align: center;">{{ $b->tanggal_bimbingan ? $b->tanggal_bimbingan->translatedFormat('d/m/Y') : '-' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $b->tahap)) }}</td>
                        <td>{{ $b->uraian_materi }}</td>
                        <td>{{ $b->catatan_dosen ?? 'Telah dikonsultasikan' }}</td>
                        <td style="text-align: center;"><span style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">&#10003;</span></td>
                    </tr>
                @endforeach
            @endif

            @for($i = $existingCount; $i < $targetRows; $i++)
                <tr style="height: 38px;">
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div style="margin-top: 15px; text-align: right;">
        {{ $webs->school_city ?? 'Hulu Sungai Selatan' }}, {{ now()->translatedFormat('d F Y') }}
    </div>

    <table class="sign-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Dosen Pembimbing I</strong>
                <br><br><br><br><br>
                <strong><u>{{ $tugasAkhir->pembimbing1->nama_dosen ?? '............................................' }}</u></strong><br>
                NIDN/NIP: {{ $tugasAkhir->pembimbing1->nidn ?? $tugasAkhir->pembimbing1->nip ?? '-' }}
            </td>
            <td>
                Mengetahui,<br>
                <strong>Dosen Pembimbing II</strong>
                <br><br><br><br><br>
                <strong><u>{{ $tugasAkhir->pembimbing2->nama_dosen ?? '............................................' }}</u></strong><br>
                NIDN/NIP: {{ $tugasAkhir->pembimbing2->nidn ?? $tugasAkhir->pembimbing2->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>
