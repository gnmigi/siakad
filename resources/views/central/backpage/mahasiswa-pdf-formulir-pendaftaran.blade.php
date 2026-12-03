<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Ujian Risalah - {{ $tugasAkhir->mahasiswa->name ?? 'Mahasantri' }}</title>
    <style>
        @page {
            margin: 1.8cm 2.2cm;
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
            font-size: 12.5pt;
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

        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 15px 0;
        }

        .checklist-table th, .checklist-table td {
            border: 1px solid #000;
            padding: 4px 8px;
            font-size: 10pt;
        }

        .checklist-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .arabic-text {
            font-family: 'Amiri', 'Traditional Arabic', serif;
            direction: rtl;
            font-size: 12pt;
        }

        .sign-table {
            width: 100%;
            margin-top: 20px;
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
        <div class="doc-title">FORMULIR PENDAFTARAN UJIAN RISALAH ILMIAH</div>
        <div class="doc-subtitle">UJIAN {{ strtoupper($jenis === 'sempro' ? 'SEMINAR PROPOSAL (SEMPRO)' : 'SIDANG MUNAQASYAH AKHIR') }}</div>
    </div>

    <div style="font-weight: bold; margin-bottom: 4px;">A. Biodata Mahasantri:</div>
    <table class="content-table">
        <tr>
            <td class="label">Nama Lengkap</td>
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
            <td class="label">Semester / Tahun Akademik</td>
            <td class="colon">:</td>
            <td class="value">{{ $tugasAkhir->mahasiswa->semester ?? 'Akhir' }} / {{ $tugasAkhir->tahunAkademik->name ?? ($tahunAkademik->name ?? date('Y') . '/' . (date('Y')+1)) }}</td>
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
    </table>

    <div style="font-weight: bold; margin-bottom: 4px;">B. Checklist Kelengkapan Dokumen Persyaratan:</div>
    <table class="checklist-table">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 62%;">Nama Berkas / Persyaratan Administrasi</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 15%;">Paraf BAAK</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>Naskah Risalah / Proposal Lengkap (PDF)</td>
                <td style="text-align: center;"><span style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">[ &#10003; ]</span> Terpenuhi</td>
                <td></td>
            </tr>
            <tr>
                <td style="text-align: center;">2</td>
                <td>Lembar Persetujuan / Rekomendasi Pembimbing (TTD Basah/Digital)</td>
                <td style="text-align: center;"><span style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">[ &#10003; ]</span> Terpenuhi</td>
                <td></td>
            </tr>
            <tr>
                <td style="text-align: center;">3</td>
                <td>Kartu / Riwayat Konsultasi Bimbingan Berkala (Minimal Sesi Terpenuhi)</td>
                <td style="text-align: center;"><span style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">[ &#10003; ]</span> Terpenuhi</td>
                <td></td>
            </tr>
            <tr>
                <td style="text-align: center;">4</td>
                <td>Bebas Tanggungan SPP & Administrasi Keuangan Ma'had</td>
                <td style="text-align: center;"><span style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">[ &#10003; ]</span> Lunas</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p style="text-align: justify; font-size: 10pt;">
        Dengan ini saya menyatakan bahwa data dan naskah risalah yang saya daftarkan adalah benar karya ilmiah mandiri. Apabila di kemudian hari terbukti melanggar kode etik akademik, saya bersedia menerima sanksi yang berlaku.
    </p>

    <div style="margin-top: 15px; text-align: right;">
        {{ $webs->school_city ?? 'Hulu Sungai Selatan' }}, {{ now()->translatedFormat('d F Y') }}
    </div>

    <table class="sign-table">
        <tr>
            <td>
                Petugas Verifikator BAAK,<br><br><br><br><br>
                <strong><u>( ............................................ )</u></strong><br>
                Bagian Akademik Ma'had Aly
            </td>
            <td>
                Mahasantri Pendaftar,<br><br><br><br><br>
                <strong><u>{{ $tugasAkhir->mahasiswa->name ?? '............................................' }}</u></strong><br>
                NIM: {{ $tugasAkhir->mahasiswa->numb_nim ?? $tugasAkhir->mahasiswa->nim ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>
