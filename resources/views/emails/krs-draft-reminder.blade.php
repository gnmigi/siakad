<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Pengajuan KRS - {{ $webs->school_name ?? config('app.name') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2b3442;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f6fa;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            border: 1px solid #e6e8eb;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding: 24px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #ffffff;
            border-radius: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }
        .header .subtitle {
            margin: 6px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .summary-box {
            background: #f8fafc;
            border-left: 4px solid #f59f00;
            border-radius: 6px;
            padding: 16px;
            margin: 20px 0;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 14px;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .summary-label {
            color: #64748b;
        }
        .summary-value {
            font-weight: 600;
            color: #1e293b;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #b45309;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 12px;
        }
        .btn-wrapper {
            text-align: center;
            margin: 30px 0 20px 0;
        }
        .btn-submit {
            display: inline-block;
            background-color: #2fb344;
            color: #ffffff !important;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(47, 179, 68, 0.3);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Peringatan Pengajuan KRS</h1>
            <div class="subtitle">{{ $webs->school_name ?? "Ma'had Aly Ma'al Amin" }}</div>
        </div>

        <p>Assalamu'alaikum Wr. Wb.</p>
        <p>Yth. <strong>{{ $mahasiswa->name }}</strong>,</p>
        
        <p>
            Berdasarkan data sistem akademik, Kartu Rencana Studi (KRS) Anda untuk 
            <strong>Semester {{ $krs->semester }}</strong> saat ini masih berstatus 
            <span class="badge-warning">DRAFT</span> dan belum diajukan (submit).
        </p>

        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-label">Nama Mahasantri:</span>
                <span class="summary-value">{{ $mahasiswa->name }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">NIM:</span>
                <span class="summary-value">{{ $mahasiswa->numb_nim ?? $mahasiswa->nim ?? '-' }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Program Studi:</span>
                <span class="summary-value">{{ $mahasiswa->prodi->name ?? '-' }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Semester:</span>
                <span class="summary-value">Semester {{ $krs->semester }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total SKS Terpilih:</span>
                <span class="summary-value">{{ $totalSks }} SKS</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Jumlah Mata Kuliah:</span>
                <span class="summary-value">{{ $totalMk }} Mata Kuliah</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Status Saat Ini:</span>
                <span class="summary-value"><span class="badge-warning">Draft (Belum Diajukan)</span></span>
            </div>
        </div>

        <p>
            Mohon untuk segera masuk ke portal SIAKAD dan menekan tombol <strong>"Ajukan KRS"</strong> agar rencana studi Anda dapat segera ditinjau dan disetujui oleh Dosen Penasehat Akademik / Bagian Akademik.
        </p>

        <div class="btn-wrapper">
            <a href="{{ $krsUrl }}" class="btn-submit">Buka & Ajukan KRS Sekarang</a>
        </div>

        <p style="font-size: 13px; color: #64748b; margin-top: 25px;">
            <em>Jika Anda sudah merasa mengajukan KRS ini, silakan periksa status terkini melalui portal mahasiswa atau abaikan pesan ini.</em>
        </p>

        <div class="footer">
            <p style="margin: 0;">Salam takzim,</p>
            <p style="font-weight: 600; margin: 4px 0 0 0;">Bagian Akademik & Kemahasiswaan</p>
            <p style="margin: 2px 0 0 0;">{{ $webs->school_name ?? "Ma'had Aly Ma'al Amin" }}</p>
        </div>
    </div>
</body>
</html>
