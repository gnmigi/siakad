<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Berita Acara Munaqasyah - {{ $sidang->tugasAkhir->mahasiswa->name ?? 'Mahasantri' }}</title>
    <style>
        @page {
            margin: 18mm 20mm 18mm 20mm;
            size: A4 portrait;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .header-logo {
            width: 85px;
            text-align: center;
            vertical-align: middle;
        }

        .header-logo img {
            max-width: 80px;
            height: auto;
        }

        .header-text {
            text-align: center;
            vertical-align: middle;
        }

        .header-text h2 {
            margin: 0;
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-text h3 {
            margin: 2px 0;
            font-size: 12pt;
            font-weight: bold;
        }

        .header-text p {
            margin: 2px 0 0 0;
            font-size: 9pt;
            color: #333;
        }

        .title-section {
            text-align: center;
            margin-bottom: 15px;
        }

        .title-section h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .title-section .doc-number {
            margin-top: 4px;
            font-size: 10pt;
            font-weight: normal;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .content-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .content-table td.label {
            width: 25%;
        }

        .content-table td.colon {
            width: 2%;
            text-align: center;
        }

        .content-table td.value {
            width: 73%;
        }

        .rubrik-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 15px 0;
        }

        .rubrik-table th, .rubrik-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            font-size: 10pt;
        }

        .rubrik-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .sign-table td {
            vertical-align: top;
            text-align: center;
            padding: 5px;
        }

        .qr-section {
            text-align: center;
            font-size: 8pt;
            margin-top: 8px;
        }

        .arabic-text {
            font-family: 'Amiri', 'Traditional Arabic', serif;
            direction: rtl;
            font-size: 12pt;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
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
        $isSempro = $sidang->jenis_sidang === 'sempro';
        $judulDokumen = $isSempro ? 'BERITA ACARA SEMINAR PROPOSAL (SEMPRO)' : 'BERITA ACARA SIDANG MUNAQASYAH RISALAH ILMIAH';
        $jenisSidangLabel = $isSempro ? 'Seminar Proposal (Sempro)' : 'Sidang Munaqasyah';
    @endphp

    @if($kopSuratData)
        <div style="text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px;">
            <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratData }}" alt="Kop Surat" style="width: 100%; max-height: 125px; object-fit: contain;">
        </div>
    @else
        <table class="header-table">
            <tr>
                @if($webs && $webs->school_logo)
                    <td class="header-logo">
                        <img src="{{ public_path('storage/images/web/' . $webs->school_logo) }}" alt="Logo">
                    </td>
                @endif
                <td class="header-text">
                    <h2>{{ $webs->school_name ?? "MA'HAD ALY AL BALADUL AMIN" }}</h2>
                    <h3>BIRO ADMINISTRASI AKADEMIK & KEMAHASISWAAN (BAAK)</h3>
                    <p>
                        {{ $webs->school_address ?? 'Hulu Sungai Selatan, Kalimantan Selatan' }} | Telp: {{ $webs->school_phone ?? '-' }} | Email: {{ $webs->school_email ?? 'info@maalamin.ac.id' }}
                    </p>
                </td>
            </tr>
        </table>
    @endif

    <!-- JUDUL DOKUMEN -->
    <div class="title-section">
        <h3>{{ $judulDokumen }}</h3>
        <div class="doc-number">Nomor: {{ $sidang->berita_acara_nomor ?? ('BA-' . ($isSempro ? 'SMP' : 'MNQ') . '/' . date('Y') . '/001') }}</div>
    </div>

    @php
        \Carbon\Carbon::setLocale('id');
        $namaHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tglCarbon = $sidang->tanggal_sidang ? \Carbon\Carbon::parse($sidang->tanggal_sidang) : now();
        $tglFormatIndo = ($namaHari[$tglCarbon->format('l')] ?? $tglCarbon->format('l')) . ', ' . $tglCarbon->format('d') . ' ' . ($namaBulan[(int)$tglCarbon->format('n')] ?? $tglCarbon->format('F')) . ' ' . $tglCarbon->format('Y');
    @endphp

    <p style="text-align: justify; margin-bottom: 8px;">
        Pada hari ini, <strong>{{ $tglFormatIndo }}</strong> bertempat di {{ $sidang->ruang->nama_ruang ?? ($sidang->ruangan_nama ?? ($isSempro ? 'Ruang Seminar Proposal' : 'Ruang Munaqasyah')) }}, telah diselenggarakan {{ $jenisSidangLabel }} bagi mahasantri:
    </p>

    <!-- DATA SANTRI -->
    <table class="content-table">
        <tr>
            <td class="label">Nama Mahasantri</td>
            <td class="colon">:</td>
            <td class="value"><strong>{{ $sidang->tugasAkhir->mahasiswa->name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Nomor Induk (NIM)</td>
            <td class="colon">:</td>
            <td class="value">{{ $sidang->tugasAkhir->mahasiswa->numb_nim ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi / Takhasus</td>
            <td class="colon">:</td>
            <td class="value">{{ $sidang->tugasAkhir->mahasiswa->programStudi->nama_program_studi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Judul Risalah (Latin)</td>
            <td class="colon">:</td>
            <td class="value"><em>"{{ $sidang->tugasAkhir->judul }}"</em></td>
        </tr>
        @if($sidang->tugasAkhir->judul_arab)
        <tr>
            <td class="label">Judul Risalah (Arab)</td>
            <td class="colon">:</td>
            <td class="value arabic-text">{{ $sidang->tugasAkhir->judul_arab }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">Dosen Pembimbing I</td>
            <td class="colon">:</td>
            <td class="value">{{ $sidang->tugasAkhir->pembimbing1->nama_dosen ?? '-' }}</td>
        </tr>
        @if($sidang->tugasAkhir->pembimbing2)
        <tr>
            <td class="label">Dosen Pembimbing II</td>
            <td class="colon">:</td>
            <td class="value">{{ $sidang->tugasAkhir->pembimbing2->nama_dosen }}</td>
        </tr>
        @endif
    </table>

    <!-- SUSUNAN DEWAN PENGUJI & NILAI -->
    <div style="font-weight: bold; margin-bottom: 4px;">A. {{ $isSempro ? 'Dosen Penguji Seminar Proposal:' : 'Susunan Majelis Dewan Penguji & Penilaian:' }}</div>
    <table class="rubrik-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">{{ $isSempro ? 'Peran Penguji' : 'Dewan Penguji' }}</th>
                <th style="width: 45%;">Nama Asatidz / Penguji</th>
                <th style="width: 20%;">{{ $isSempro ? 'Keterangan' : 'Nilai Akhir' }}</th>
            </tr>
        </thead>
        <tbody>
            @if($isSempro)
                <tr>
                    <td style="text-align: center;">1</td>
                    <td><strong>Dosen Penguji Sempro</strong></td>
                    <td>{{ $sidang->penguji1->nama_dosen ?? '-' }}</td>
                    <td style="text-align: center;">Hadir</td>
                </tr>
                @if($sidang->sekretarisSidang)
                <tr>
                    <td style="text-align: center;">2</td>
                    <td><strong>Notulis / Sekretaris</strong></td>
                    <td>{{ $sidang->sekretarisSidang->nama_dosen }}</td>
                    <td style="text-align: center;">Hadir</td>
                </tr>
                @endif
            @else
                @php
                    $ketua = $sidang->ketuaSidang ?? $sidang->tugasAkhir->pembimbing1 ?? null;
                    $sekretaris = $sidang->sekretarisSidang ?? $sidang->tugasAkhir->pembimbing2 ?? $sidang->tugasAkhir->pembimbing1 ?? null;
                @endphp
                <tr>
                    <td style="text-align: center;">1</td>
                    <td><strong>Ketua Sidang</strong></td>
                    <td>{{ $ketua->nama_dosen ?? '-' }}</td>
                    <td style="text-align: center;">{{ $sidang->penilaians->firstWhere('dosen_id', $ketua->id ?? 0)->nilai_total ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="text-align: center;">2</td>
                    <td><strong>Sekretaris Sidang</strong></td>
                    <td>{{ $sekretaris->nama_dosen ?? '-' }}</td>
                    <td style="text-align: center;">{{ $sidang->penilaians->firstWhere('dosen_id', $sekretaris->id ?? 0)->nilai_total ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="text-align: center;">3</td>
                    <td><strong>Penguji I (Utama)</strong></td>
                    <td>{{ $sidang->penguji1->nama_dosen ?? '-' }}</td>
                    <td style="text-align: center;">{{ $sidang->penilaians->firstWhere('dosen_id', $sidang->penguji_1_id)->nilai_total ?? '-' }}</td>
                </tr>
                @if($sidang->penguji2)
                <tr>
                    <td style="text-align: center;">4</td>
                    <td><strong>Penguji II</strong></td>
                    <td>{{ $sidang->penguji2->nama_dosen }}</td>
                    <td style="text-align: center;">{{ $sidang->penilaians->firstWhere('dosen_id', $sidang->penguji_2_id)->nilai_total ?? '-' }}</td>
                </tr>
                @endif
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right; padding-right: 12px;">NILAI RATA-RATA SIDANG MUNAQASYAH:</td>
                    <td style="text-align: center; font-size: 11pt;">{{ $sidang->nilai_rata_rata ?? '-' }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- KEPUTUSAN SIDANG -->
    <div style="font-weight: bold; margin-bottom: 4px;">B. Keputusan Majelis Dewan Penguji:</div>
    <div style="border: 1px solid #000; padding: 8px 12px; margin-bottom: 12px; background: #fafafa;">
        Berdasarkan hasil musyawarah Majelis Dewan Penguji, mahasantri yang bersangkutan dinyatakan:
        <div style="font-size: 13pt; font-weight: bold; text-align: center; margin: 6px 0;">
            {{ strtoupper($sidang->status_label) }}
        </div>
        @if($sidang->catatan_sidang)
            <div style="font-size: 9.5pt; color: #444;">
                <strong>Catatan / Ketentuan Revisi:</strong> {{ $sidang->catatan_sidang }}
            </div>
        @endif
        @if($sidang->batas_waktu_revisi)
            <div style="font-size: 9.5pt; color: #444;">
                <strong>Batas Akhir Perbaikan Naskah:</strong> {{ $sidang->batas_waktu_revisi->translatedFormat('d F Y') }}
            </div>
        @endif
    </div>

    <p style="text-align: justify; margin-bottom: 15px; font-size: 10pt;">
        Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya bagi penyelesaian studi jenjang Marhalah Ula (S1) Ma'had Aly.
    </p>

    <!-- TANDA TANGAN MAJELIS -->
    @php
        $signSekretaris = $isSempro 
            ? ($sidang->sekretarisSidang ?? null) 
            : ($sidang->sekretarisSidang ?? $sidang->tugasAkhir->pembimbing2 ?? $sidang->tugasAkhir->pembimbing1 ?? null);
            
        $signKetua = $isSempro 
            ? ($sidang->penguji1 ?? null) 
            : ($sidang->ketuaSidang ?? $sidang->tugasAkhir->pembimbing1 ?? null);
    @endphp
    <table class="sign-table">
        <tr>
            <td style="width: 35%;">
                {{ $isSempro ? 'Notulis / Sekretaris Seminar,' : 'Sekretaris Sidang,' }}<br><br><br><br>
                <strong><u>{{ $signSekretaris->nama_dosen ?? '........................' }}</u></strong><br>
                NIDN/NIP: {{ $signSekretaris->nidn ?? $signSekretaris->nip ?? '-' }}
            </td>
            <td style="width: 30%;">
                @if($qrCodeData)
                    <div class="qr-section">
                        <img src="{{ $qrCodeData }}" style="width: 80px; height: 80px;" alt="QR Code"><br>
                        <em>Pindai QR-Code untuk Verifikasi Keabsahan</em>
                    </div>
                @endif
            </td>
            <td style="width: 35%;">
                {{ $isSempro ? 'Dosen Penguji Sempro (Narasumber),' : 'Ketua Sidang Munaqasyah,' }}<br><br><br><br>
                <strong><u>{{ $signKetua->nama_dosen ?? '........................' }}</u></strong><br>
                NIDN/NIP: {{ $signKetua->nidn ?? $signKetua->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>
