<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Keterangan Aktif Kuliah - {{ $mahasiswa->name }}</title>
    <style>
        @page {
            margin: 20mm 20mm 20mm 20mm;
            size: A4 portrait;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 5px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header-logo {
            width: 90px;
            text-align: center;
            vertical-align: middle;
        }

        .header-logo img {
            max-width: 85px;
            height: auto;
        }

        .header-text {
            text-align: center;
            vertical-align: middle;
        }

        .header-text h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-text h3 {
            margin: 2px 0;
            font-size: 13pt;
            font-weight: bold;
        }

        .header-text p {
            margin: 1px 0;
            font-size: 9.5pt;
        }

        .title-section {
            text-align: center;
            margin: 20px 0 25px 0;
        }

        .letter-title {
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .letter-number {
            font-size: 11pt;
            margin: 0;
        }

        .content-section {
            text-align: justify;
            margin-bottom: 15px;
        }

        .content-table {
            width: 100%;
            margin: 12px 0 15px 20px;
            border-collapse: collapse;
        }

        .content-table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 11.5pt;
        }

        .content-table .col-label {
            width: 220px;
        }

        .content-table .col-colon {
            width: 20px;
            text-align: center;
        }

        .content-table .col-val {
            font-weight: normal;
        }

        .closing-text {
            margin-top: 20px;
            text-align: justify;
            text-indent: 30px;
        }

        .signature-table {
            width: 100%;
            margin-top: 35px;
            border-collapse: collapse;
        }

        .signature-col-left {
            width: 50%;
            vertical-align: bottom;
            font-size: 9pt;
            color: #555;
            padding-right: 20px;
        }

        .signature-col-right {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .qr-box {
            display: inline-block;
            margin: 8px 0;
            padding: 4px;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
        }

        .qr-box img {
            width: 85px;
            height: 85px;
            display: block;
        }

        .qr-caption {
            font-size: 8pt;
            color: #475569;
            margin-top: 3px;
        }

        .signer-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 12pt;
            margin-top: 5px;
        }

        .signer-nip {
            font-size: 10pt;
            margin: 0;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    @if(isset($kopSuratBase64) && $kopSuratBase64)
        <div style="text-align: center; margin-bottom: 15px; border-bottom: 3px double #000; padding-bottom: 5px;">
            <img src="{{ $kopSuratBase64 }}" alt="Kop Surat" style="max-width: 100%; height: auto;">
        </div>
    @else
        <table class="header-table">
            <tr>
                <td class="header-logo">
                    @if(isset($logoBase64) && $logoBase64)
                        <img src="{{ $logoBase64 }}" alt="Logo">
                    @endif
                </td>
                <td class="header-text">
                    <h2>{{ $webs->school_name ?? 'MA\'HAD ALY AL-AMIN' }}</h2>
                    <h3>SISTEM INFORMASI AKADEMIK</h3>
                    <p>{{ $webs->school_address ?? 'Jl. Raya Institut No. 01' }}</p>
                    <p>
                        @if(!empty($webs->school_phone)) Telp: {{ $webs->school_phone }} @endif
                        @if(!empty($webs->school_email)) | Email: {{ $webs->school_email }} @endif
                    </p>
                </td>
            </tr>
        </table>
    @endif

    {{-- JUDUL SURAT --}}
    <div class="title-section">
        <div class="letter-title">SURAT KETERANGAN AKTIF KULIAH</div>
        <p class="letter-number">Nomor : {{ $surat->nomor_surat }}</p>
    </div>

    {{-- ISI SURAT --}}
    <div class="content-section">
        <p style="margin-bottom: 8px;">Yang bertanda tangan di bawah ini:</p>

        <table class="content-table" style="margin-left: 25px;">
            <tr>
                <td class="col-label">Nama</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>{{ $surat->pejabat_nama ?? 'Ust. Syamsul Mu\'arif, M.Pd.Gr' }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Jabatan</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $surat->pejabat_jabatan ?? 'Wakil Mudir Bidang Akademik' }}</td>
            </tr>
            <tr>
                <td class="col-label">Perguruan Tinggi / Instansi</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $webs->school_apps ?? ($webs->school_name ?? 'Ma\'had Aly Ma\'al Amin') }}</td>
            </tr>
        </table>

        <p style="margin-top: 15px; margin-bottom: 8px;">Dengan ini menerangkan dengan sesungguhnya bahwa:</p>

        <table class="content-table" style="margin-left: 25px;">
            <tr>
                <td class="col-label">Nama Mahasiswa</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>{{ strtoupper($mahasiswa->name) }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Nomor Induk Mahasiswa (NIM)</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>{{ $mahasiswa->numb_nim ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Tempat, Tanggal Lahir</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $mahasiswa->place_birth ?? '-' }}, {{ $mahasiswa->date_birth ? \Carbon\Carbon::parse($mahasiswa->date_birth)->translatedFormat('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Program Studi / Takhasus</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $mahasiswa->programStudi->title ?? ($mahasiswa->programStudi->name ?? '-') }}</td>
            </tr>
            <tr>
                <td class="col-label">Semester / Tahun Akademik</td>
                <td class="col-colon">:</td>
                <td class="col-val">Semester {{ $surat->semester }} / {{ $tahunAkademik->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">Alamat Asal</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $mahasiswa->address ?? '-' }}</td>
            </tr>
        </table>

        <p class="closing-text">
            Adalah benar yang bersangkutan tercatat sebagai <strong>Mahasiswa Aktif</strong> pada {{ $webs->school_apps ?? ($webs->school_name ?? 'Ma\'had Aly Ma\'al Amin') }} pada Semester {{ $surat->semester }} Tahun Akademik {{ $tahunAkademik->name ?? '-' }}.
        </p>

        <p class="closing-text" style="margin-top: 10px;">
            Surat keterangan ini diberikan kepada yang bersangkutan untuk dipergunakan sebagai: 
            <strong>{{ $surat->keperluan ?? 'Kelengkapan Persyaratan Administrasi' }}</strong>.
        </p>

        <p class="closing-text" style="margin-top: 10px;">
            Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    {{-- BAGIAN TANDA TANGAN & QR CODE VERIFIKASI --}}
    <table class="signature-table">
        <tr>
            <td class="signature-col-left">
                <div style="border-left: 2px solid #059669; padding-left: 8px;">
                    <strong style="color: #059669;">KEABSAHAN DOKUMEN DIGITAL:</strong><br>
                    Surat ini diterbitkan secara otomatis dan sah melalui Sistem Informasi Akademik.<br>
                    Pindai QR-Code untuk membuktikan keaslian dokumen via server resmi institusi.
                </div>
            </td>
            <td class="signature-col-right">
                <div>Telaga Langsat, {{ $surat->created_at->translatedFormat('d F Y') }}</div>
                <div style="font-weight: bold; margin-bottom: 5px;">{{ $surat->pejabat_jabatan ?? 'Ketua Program Studi' }}</div>
                
                {{-- QR CODE TANDA TANGAN ELEKTRONIK --}}
                <div class="qr-box">
                    <img src="{{ $qrCodeBase64 }}" alt="QR Verifikasi">
                    <div class="qr-caption">TTE Sah Terverifikasi</div>
                </div>

                <div class="signer-name">{{ $surat->pejabat_nama ?? 'Ust. Syamsul Mu\'arif, M.Pd.Gr' }}</div>
                @if(!empty($surat->pejabat_nip))
                    <div class="signer-nip">NIP: {{ $surat->pejabat_nip }}</div>
                @endif
            </td>
        </tr>
    </table>

</body>
</html>
