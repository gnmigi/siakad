<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Persetujuan Pembimbing - {{ $tugasAkhir->mahasiswa->name ?? 'Mahasantri' }}</title>
    <style>
        @page {
            margin: 2cm 2.5cm;
            size: A4 portrait;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.5;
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
            font-size: 11pt;
            margin-bottom: 20px;
        }

        .content-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .content-table td {
            padding: 4px 0;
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

        .arabic-text {
            font-family: 'Amiri', 'Traditional Arabic', serif;
            direction: rtl;
            font-size: 13pt;
        }

        .sign-table {
            width: 100%;
            margin-top: 30px;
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
        <div style="text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px;">
            <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratData }}" alt="Kop Surat" style="width: 100%; max-height: 125px; object-fit: contain;">
        </div>
    @endif

    <div class="text-center">
        <div class="doc-title">LEMBAR PERSETUJUAN PEMBIMBING</div>
        <div class="doc-subtitle">REKOMENDASI PENDAFTARAN UJIAN {{ strtoupper($jenis === 'sempro' ? 'SEMINAR PROPOSAL (SEMPRO)' : 'SIDANG MUNAQASYAH') }}</div>
    </div>

    <p style="text-align: justify;">
        Yang bertanda tangan di bawah ini, Dosen Pembimbing Risalah Ilmiah Program Marhalah Ula (S1) Ma'had Aly, menerangkan bahwa naskah risalah ilmiah yang diajukan oleh:
    </p>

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
            <td class="label">Judul Risalah (Latin)</td>
            <td class="colon">:</td>
            <td class="value"><em>"{{ $tugasAkhir->judul }}"</em></td>
        </tr>
        @if($tugasAkhir->judul_arab)
        <tr>
            <td class="label">Judul Risalah (Arab)</td>
            <td class="colon">:</td>
            <td class="value arabic-text">{{ $tugasAkhir->judul_arab }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">Bidang Kajian</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->bidang_kajian ?? 'Umum / Takhasus' }}</td>
        </tr>
    </table>

    <p style="text-align: justify; margin-top: 15px;">
        Telah diperiksa, dibimbing, dan dikoreksi secara saksama sesuai kaidah penulisan ilmiah yang berlaku di lingkungan Ma'had Aly. Oleh karena itu, naskah risalah ilmiah ini dipandang telah memenuhi syarat untuk didaftarkan dan diujikan pada majelis <strong>{{ $jenis === 'sempro' ? 'Seminar Proposal (Sempro)' : 'Sidang Munaqasyah Akhir' }}</strong>.
    </p>

    <div style="margin-top: 20px; text-align: right;">
        {{ $webs->school_city ?? 'Hulu Sungai Selatan' }}, {{ now()->translatedFormat('d F Y') }}
    </div>

    <table class="sign-table">
        <tr>
            <td>
                Menyetujui,<br>
                <strong>Dosen Pembimbing I (Materi)</strong>
                <br><br><br><br><br>
                <strong><u>{{ $tugasAkhir->pembimbing1->nama_dosen ?? '............................................' }}</u></strong><br>
                NIDN/NIP: {{ $tugasAkhir->pembimbing1->nidn ?? $tugasAkhir->pembimbing1->nip ?? '-' }}
            </td>
            <td>
                Menyetujui,<br>
                <strong>Dosen Pembimbing II (Metodologi)</strong>
                <br><br><br><br><br>
                <strong><u>{{ $tugasAkhir->pembimbing2->nama_dosen ?? '............................................' }}</u></strong><br>
                NIDN/NIP: {{ $tugasAkhir->pembimbing2->nidn ?? $tugasAkhir->pembimbing2->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>
