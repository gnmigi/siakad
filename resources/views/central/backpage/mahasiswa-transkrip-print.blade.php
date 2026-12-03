<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Transkrip Nilai - {{ $mahasiswa->name }}</title>
    <style>
        @page {
            margin: 10mm 12mm 10mm 12mm;
            size: A4 portrait;
        }
        
        body { 
            font-family: 'Times New Roman', serif; 
            font-size: 10px;
            line-height: 1.25;
            margin: 0;
            padding: 0;
            color: #111;
        }
        
        .container { 
            width: 100%; 
            max-width: 210mm;
            margin: 0 auto; 
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 8px;
            padding-bottom: 4px;
        }
        
        .header img {
            max-width: 100%;
            height: auto;
            margin-bottom: 0;
        }
        
        .title {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0 14px 0;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        
        .info-section {
            margin-bottom: 12px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }
        
        .info-table td {
            border: none;
            padding: 2px 2px;
            vertical-align: top;
            font-size: 10px;
        }
        
        .info-table .label {
            font-weight: normal;
        }
        
        .info-table .colon {
            text-align: center;
            width: 12px;
        }
        
        .info-table .value {
            font-weight: bold;
        }
        
        /* Table Layout for Side by Side Tables */
        .layout-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 8px;
        }
        
        .nilai-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .nilai-table th,
        .nilai-table td {
            border: 1px solid #000;
            padding: 3.5px 3px;
            vertical-align: middle;
            font-size: 9px;
            line-height: 1.15;
        }
        
        .nilai-table th {
            background-color: #90EE90;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
        }
        
        .nilai-table .mata-kuliah-name {
            text-align: left;
            padding-left: 5px;
        }
        
        .summary-box {
            margin-top: 8px;
            margin-bottom: 12px;
        }
        
        .signature-section {
            margin-top: 25px;
            text-align: right;
            padding-right: 25px;
            page-break-inside: avoid;
        }
        
        .signature-box {
            display: inline-block;
            text-align: center;
            width: 260px;
        }
        
        .signature-title {
            margin-bottom: 60px;
            font-weight: bold;
            font-size: 10.5px;
        }
        
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 11px;
        }
        
        @media print {
            body { 
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .container { 
                width: 100%; 
                margin: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Print Button - Only show when not PDF -->
    @if(!isset($isPdf) || !$isPdf)
        <div class="no-print" style="text-align: center; margin-bottom: 15px;">
            <button onclick="window.print()" style="padding: 8px 18px; font-size: 13px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Print Transkrip
            </button>
            <button onclick="window.close()" style="padding: 8px 18px; font-size: 13px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">
                Tutup
            </button>
        </div>
    @endif

    <div class="container">
        {{-- HEADER WITH KOP SURAT --}}
        <div class="header">
            @php use Illuminate\Support\Facades\Storage; @endphp

            @if($webs && $webs->kop_surat)
                @php
                    $relPath = 'images/kop-surat/'.$webs->kop_surat;
                    $absPath = Storage::disk('public')->path($relPath);

                    $kopSuratData = null;
                    $kopSuratMime = null;
                    if (file_exists($absPath)) {
                        $kopSuratData = base64_encode(file_get_contents($absPath));
                        $kopSuratMime = mime_content_type($absPath);
                    }
                @endphp

                @if($kopSuratData)
                    <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratData }}" alt="Kop Surat" style="max-width:100%;height:auto;">
                @else
                    {{-- Fallback: teks --}}
                    <div style="text-align:center;">
                        <h2 style="margin:4px 0;font-size:16px;">{{ $webs->school_name ?? 'NAMA INSTITUSI' }}</h2>
                        <p style="margin:2px 0;font-size:11px;">{{ $webs->school_address ?? 'Alamat Institusi' }}</p>
                        <p style="margin:2px 0;font-size:11px;">
                            @if($webs->school_phone)Telp: {{ $webs->school_phone }}@endif
                            @if($webs->school_email) | Email: {{ $webs->school_email }}@endif
                        </p>
                    </div>
                @endif
            @else
                {{-- Default header jika tidak ada kop surat --}}
                <div style="text-align:center;">
                    @php
                        $logoData = null; $logoMime = null;
                        if($webs && $webs->school_logo_vert){
                            $logoRel = ltrim(str_replace(Storage::url(''), '', $webs->school_logo_vert), '/');
                            $logoAbs = Storage::disk('public')->path($logoRel);
                            if(file_exists($logoAbs)){
                                $logoData = base64_encode(file_get_contents($logoAbs));
                                $logoMime = mime_content_type($logoAbs);
                            }
                        }
                    @endphp

                    @if($logoData)
                        <img src="data:{{ $logoMime }};base64,{{ $logoData }}" alt="Logo" style="height:70px;margin-bottom:8px;">
                    @endif

                    <h2 style="margin:4px 0;font-size:16px;">{{ $webs->school_name ?? 'NAMA INSTITUSI' }}</h2>
                    <p style="margin:2px 0;font-size:11px;">{{ $webs->school_address ?? 'Alamat Institusi' }}</p>
                    <p style="margin:2px 0;font-size:11px;">
                        @if($webs->school_phone)Telp: {{ $webs->school_phone }}@endif
                        @if($webs->school_email) | Email: {{ $webs->school_email }}@endif
                    </p>
                </div>
            @endif
        </div>

        {{-- TITLE --}}
        <div class="title">TRANSKRIP NILAI AKADEMIK</div>

        {{-- STUDENT INFO (2 Kolom Compact Layout) --}}
        <div class="info-section">
            <table class="info-table">
                <tr>
                    <td class="label" style="width: 14%;">Nama</td>
                    <td class="colon">:</td>
                    <td class="value" style="width: 35%;">{{ $mahasiswa->name }}</td>
                    <td class="label" style="width: 15%;">Program Studi</td>
                    <td class="colon">:</td>
                    <td class="value" style="width: 33%;">{{ $mahasiswa->prodi->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">NIM</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $mahasiswa->numb_nim ?? $mahasiswa->nim }}</td>
                    <td class="label">Takhasus</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $mahasiswa->takhasusOption->name ?? $mahasiswa->takhasus ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kelas</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $mahasiswa->kelas->name ?? '-' }}</td>
                    <td class="label">Tahun Masuk</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $mahasiswa->angkatan ?? date('Y') }}</td>
                </tr>
            </table>
        </div>

        {{-- NILAI TABLE (2 KOLOM SIDE-BY-SIDE) --}}
        @if($grades->count() > 0)
            @php
                $totalCount = $grades->count();
                $half = (int) ceil($totalCount / 2);
                $leftGrades = $grades->slice(0, $half);
                $rightGrades = $grades->slice($half);
            @endphp

            <table class="layout-table">
                <tr>
                    {{-- TABEL KOLOM KIRI --}}
                    <td style="width: 49%; vertical-align: top; padding: 0; border: none;">
                        <table class="nilai-table">
                            <thead>
                                <tr>
                                    <th style="width: 22px;">No</th>
                                    <th>Mata Kuliah</th>
                                    <th style="width: 28px;">SKS</th>
                                    <th style="width: 44px;">Angka</th>
                                    <th style="width: 36px;">Huruf</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leftGrades as $index => $grade)
                                    <tr>
                                        <td style="text-align: center;">{{ $index + 1 }}</td>
                                        <td class="mata-kuliah-name">{{ $grade->mataKuliah->name ?? '-' }}</td>
                                        <td style="text-align: center;">{{ $grade->mataKuliah->bsks ?? 0 }}</td>
                                        <td style="text-align: center;"><strong>{{ number_format($grade->nilai_akhir ?? 0, 1) }}</strong></td>
                                        <td style="text-align: center;">
                                            @php
                                                $letterGrade = \App\Models\NilaiMahasiswa::convertToLetterGrade($grade->nilai_akhir ?? 0);
                                            @endphp
                                            <strong>{{ $letterGrade }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>

                    {{-- PEMBATAS TENGAH --}}
                    <td style="width: 2%; border: none;"></td>

                    {{-- TABEL KOLOM KANAN --}}
                    <td style="width: 49%; vertical-align: top; padding: 0; border: none;">
                        @if($rightGrades->count() > 0)
                            <table class="nilai-table">
                                <thead>
                                    <tr>
                                        <th style="width: 22px;">No</th>
                                        <th>Mata Kuliah</th>
                                        <th style="width: 28px;">SKS</th>
                                        <th style="width: 44px;">Angka</th>
                                        <th style="width: 36px;">Huruf</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rightGrades as $index => $grade)
                                        <tr>
                                            <td style="text-align: center;">{{ $half + $index + 1 }}</td>
                                            <td class="mata-kuliah-name">{{ $grade->mataKuliah->name ?? '-' }}</td>
                                            <td style="text-align: center;">{{ $grade->mataKuliah->bsks ?? 0 }}</td>
                                            <td style="text-align: center;"><strong>{{ number_format($grade->nilai_akhir ?? 0, 1) }}</strong></td>
                                            <td style="text-align: center;">
                                                @php
                                                    $letterGrade = \App\Models\NilaiMahasiswa::convertToLetterGrade($grade->nilai_akhir ?? 0);
                                                @endphp
                                                <strong>{{ $letterGrade }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </td>
                </tr>
            </table>

            {{-- RINGKASAN AKADEMIK (TOTAL SKS & IPK) --}}
            <div class="summary-box">
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
                    <tr style="background-color: #90EE90; font-weight: bold; font-size: 9.5px;">
                        <td style="border: 1px solid #000; padding: 5px 8px; width: 33.3%; text-align: center;">
                            TOTAL MATA KULIAH : {{ $grades->count() }}
                        </td>
                        <td style="border: 1px solid #000; padding: 5px 8px; width: 33.3%; text-align: center;">
                            TOTAL SKS : {{ $totalCredits }}
                        </td>
                        <td style="border: 1px solid #000; padding: 5px 8px; width: 33.4%; text-align: center;">
                            INDEKS PRESTASI KUMULATIF (IPK) : {{ number_format($cumulativeGPA ?? 0, 2) }}
                        </td>
                    </tr>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 40px;">
                <p><strong>Belum ada data nilai untuk ditampilkan</strong></p>
            </div>
        @endif

        {{-- SIGNATURE SECTION --}}
        @php
            $prodi = $mahasiswa->prodi ?? null;
            $kaprodi = $prodi ? $prodi->kaprodi : null;
            
            // Jika ada Kaprodi di prodi bersangkutan, gunakan data Kaprodi resmi
            if ($kaprodi) {
                $signTitle = 'Ketua Program Studi ' . ($prodi->name ?? '');
                $signName = $kaprodi->nama_lengkap_gelar ?? $kaprodi->name;
            } else {
                $signTitle = $webs->signature_title ?? 'Ketua Program Studi';
                $signName = ($webs && $webs->signature_name) ? str_replace(["\xE2\x80\x99", "\xE2\x80\x98", "’", "‘", "ʻ", "ʼ", "`", "´"], "'", $webs->signature_name) : '_________________________';
            }
        @endphp
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">{{ $signTitle }}</div>
                <div class="signature-name">
                    ({{ $signName }})
                </div>
            </div>
        </div>

        {{-- PRINT DATE --}}
        @if(isset($printDate))
        <div style="font-size: 9px; text-align: right; margin-top: 15px; color: #666;">
            Dicetak pada: {{ $printDate }}
        </div>
        @endif
    </div>

    <script>
        // Auto print when page loads (for PDF generation or web view)
        window.onload = function() {
            if (window.location.href.includes('export-pdf')) {
                window.print();
            }
        }
    </script>
</body>
</html>
