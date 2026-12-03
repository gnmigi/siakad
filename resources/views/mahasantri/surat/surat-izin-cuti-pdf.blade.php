<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Izin Cuti Akademik - {{ $mahasiswa->name }}</title>
    <style>
        @page {
            margin: 20mm 20mm 20mm 20mm;
            size: A4 portrait;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11.5pt;
            line-height: 1.45;
            color: #000;
            margin: 0;
            padding: 0;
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
            margin: 1px 0;
            font-size: 9pt;
        }

        .title-section {
            text-align: center;
            margin: 15px 0 20px 0;
        }

        .letter-title {
            font-size: 13.5pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .letter-number {
            font-size: 10.5pt;
            margin: 0;
        }

        .content-section {
            text-align: justify;
            margin-bottom: 15px;
        }

        .content-table {
            width: 100%;
            margin: 8px 0 12px 20px;
            border-collapse: collapse;
        }

        .content-table td {
            padding: 2.5px 0;
            vertical-align: top;
            font-size: 11pt;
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
            margin-top: 10px;
            text-align: justify;
            text-indent: 25px;
        }

        .rules-list {
            margin: 8px 0 10px 25px;
            padding: 0;
            text-align: justify;
        }

        .rules-list li {
            margin-bottom: 4px;
            font-size: 10.5pt;
        }

        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-col-left {
            width: 52%;
            vertical-align: bottom;
            font-size: 8.5pt;
            color: #475569;
            padding-right: 20px;
        }

        .signature-col-right {
            width: 48%;
            text-align: center;
            vertical-align: top;
        }

        .qr-box {
            display: inline-block;
            margin: 6px 0;
            padding: 4px;
            border: 1px dashed #94a3b8;
            background: #ffffff;
        }

        .qr-box img {
            width: 80px;
            height: 80px;
            display: block;
        }

        .qr-caption {
            font-size: 7.5pt;
            color: #475569;
            margin-top: 2px;
        }

        .signer-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 11pt;
            margin-top: 4px;
        }

        .signer-nip {
            font-size: 9.5pt;
            margin: 0;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    @if(isset($kopSuratBase64) && $kopSuratBase64)
        <div style="text-align: center; margin-bottom: 12px; border-bottom: 3px double #000; padding-bottom: 5px;">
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
                    <h2>{{ $webs->school_name ?? 'MA\'HAD ALY MA\'AL AMIN' }}</h2>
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
        <div class="letter-title">SURAT KEPUTUSAN IZIN CUTI AKADEMIK</div>
        <p class="letter-number">Nomor : {{ $cuti->nomor_surat ?? 'SK-CUTI/' . date('Y') . '/' . $cuti->id }}</p>
    </div>

    {{-- ISI SURAT --}}
    <div class="content-section">
        <p style="margin-bottom: 6px;">
            Berdasarkan permohonan tertulis yang diajukan oleh Mahasantri yang bersangkutan serta telah melalui evaluasi administrasi akademik, Pimpinan {{ $webs->school_apps ?? ($webs->school_name ?? 'Ma\'had Aly Ma\'al Amin') }} dengan ini menerbitkan Surat Keputusan Izin Cuti Akademik kepada:
        </p>

        <table class="content-table">
            <tr>
                <td class="col-label">Nama Mahasantri</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>{{ strtoupper($mahasiswa->name) }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Nomor Induk Mahasantri (NIM)</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>{{ $mahasiswa->numb_nim ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Program Studi / Takhasus</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $mahasiswa->programStudi->title ?? ($mahasiswa->programStudi->name ?? '-') }}</td>
            </tr>
            <tr>
                <td class="col-label">Semester / Tahun Akademik Cuti</td>
                <td class="col-colon">:</td>
                <td class="col-val"><strong>Semester {{ $cuti->semester }} / {{ $tahunAkademik->name ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="col-label">Kategori Alasan Cuti</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $cuti->kategori_alasan }}</td>
            </tr>
            <tr>
                <td class="col-label">Keterangan / Alasan</td>
                <td class="col-colon">:</td>
                <td class="col-val">{{ $cuti->alasan }}</td>
            </tr>
        </table>

        <p style="margin-top: 10px; margin-bottom: 4px;">Dengan ketentuan dan kewajiban sebagai berikut:</p>

        <ol class="rules-list">
            <li>Izin cuti akademik ini sah berlaku untuk jangka waktu <strong>1 (satu) semester</strong> pada Semester {{ $cuti->semester }} Tahun Akademik {{ $tahunAkademik->name ?? '-' }}.</li>
            <li>Selama masa cuti berlangsung, yang bersangkutan dibebaskan dari seluruh kegiatan perkuliahan, pengisian Kartu Rencana Studi (KRS), dan kewajiban SPP semester berjalan.</li>
            <li>Masa cuti akademik yang disetujui resmi <strong>tidak diperhitungkan</strong> sebagai masa studi aktif dalam batas evaluasi maksimal studi.</li>
            <li>Sebelum semester berikutnya dimulai, mahasantri bersangkutan <strong>wajib</strong> melapor kembali ke Bagian Administrasi Akademik dan Kemahasiswaan (BAAK) untuk mengaktifkan kembali status perkuliahan (*Her-registrasi*).</li>
        </ol>

        <p class="closing-text">
            Demikian Surat Izin Cuti Akademik ini diterbitkan secara sah untuk dapat dipergunakan sebagaimana mestinya oleh pihak-pihak berkepentingan.
        </p>
    </div>

    {{-- TANDA TANGAN & QR CODE VERIFIKASI --}}
    <table class="signature-table">
        <tr>
            <td class="signature-col-left">
                <div style="border-left: 2px solid #059669; padding-left: 8px;">
                    <strong style="color: #059669;">KEABSAHAN DOKUMEN ELEKTRONIK:</strong><br>
                    Dokumen ini telah diterbitkan dan disetujui resmi melalui Sistem Informasi Akademik.<br>
                    Pindai QR-Code di samping untuk memverifikasi keaslian SK Izin Cuti ini pada pangkalan data resmi kampus.
                </div>
            </td>
            <td class="signature-col-right">
                <div>Telaga Langsat, {{ $cuti->approved_at ? \Carbon\Carbon::parse($cuti->approved_at)->translatedFormat('d F Y') : \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div style="font-weight: bold; margin-bottom: 5px;">
                    {{ $cuti->approver ? 'Bagian Akademik & Kemahasiswaan' : ($webs->signature_title ?? 'Wakil Mudir Bidang Akademik') }}
                </div>
                
                {{-- QR CODE TANDA TANGAN ELEKTRONIK --}}
                <div class="qr-box">
                    <img src="{{ $qrCodeBase64 }}" alt="QR Verifikasi Cuti">
                    <div class="qr-caption">SK Cuti Resmi Terverifikasi</div>
                </div>

                <div class="signer-name">
                    {{ $cuti->approver->name ?? ($webs->signature_name ?? 'Ust. Syamsul Mu\'arif, M.Pd.Gr') }}
                </div>
                <div class="signer-nip">
                    {{ $cuti->approver ? 'BAAK Ma\'had Aly' : ($webs->signature_nip ? 'NIP: ' . $webs->signature_nip : 'Pimpinan Akademik') }}
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
