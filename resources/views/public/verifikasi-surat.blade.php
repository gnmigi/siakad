<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian Dokumen - {{ $webs->school_apps ?? ($webs->school_name ?? 'Ma\'had Aly Ma\'al Amin') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('dashboard/dist/css/tabler.min.css') }}">

    <style>
        :root {
            --primary-emerald: #059669;
            --primary-dark: #064e3b;
            --primary-light: #ecfdf5;
            --accent-green: #10b981;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 40%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
            padding: 30px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .verify-wrapper {
            max-width: 660px;
            width: 100%;
            margin: 0 auto;
        }

        .verify-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px -15px rgba(6, 78, 59, 0.12), 0 0 1px 1px rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.2);
            overflow: hidden;
            position: relative;
        }

        /* Top Institutional Banner */
        .verify-header {
            background: linear-gradient(145deg, #064e3b 0%, #065f46 50%, #047857 100%);
            color: #ffffff;
            padding: 32px 24px 28px;
            text-align: center;
            position: relative;
        }

        .verify-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: 0.6;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            width: 86px;
            height: 86px;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2), 0 0 0 5px rgba(255, 255, 255, 0.25);
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .institution-title {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .institution-subtitle {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        /* Verification Status Section */
        .status-container {
            padding: 24px 24px 0;
            text-align: center;
        }

        .pulse-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #ecfdf5;
            color: #047857;
            border: 1.5px solid #a7f3d0;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.12);
        }

        .pulse-dot {
            width: 10px;
            height: 10px;
            background: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 1.8s infinite;
        }

        @keyframes pulse-green {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .verify-body {
            padding: 20px 28px 28px;
        }

        /* Detail List */
        .document-data-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 20px;
            margin-top: 20px;
        }

        .data-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 11px 0;
            border-bottom: 1px dashed #cbd5e1;
            font-size: 0.92rem;
        }

        .data-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .data-item:first-child {
            padding-top: 0;
        }

        .data-label {
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .data-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
            max-width: 62%;
            word-break: break-word;
        }

        .mono-badge {
            font-family: 'JetBrains Mono', monospace;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.88rem;
            letter-spacing: -0.2px;
        }

        .purpose-badge {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.86rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Security Card */
        .security-note {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 20px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .security-icon {
            color: #059669;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .security-text {
            font-size: 0.83rem;
            color: #166534;
            line-height: 1.45;
        }

        /* Card Footer */
        .verify-footer {
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            padding: 16px 24px;
            text-align: center;
            font-size: 0.8rem;
            color: #64748b;
        }

        .btn-action-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        @media (max-width: 576px) {
            body {
                padding: 15px 10px;
            }
            .brand-badge {
                width: 72px;
                height: 72px;
                padding: 8px;
                margin-bottom: 10px;
            }
            .brand-logo {
                width: 100%;
                height: 100%;
            }
            .institution-title {
                font-size: 1.1rem;
            }
            .verify-body {
                padding: 16px 18px 24px;
            }
            .data-item {
                flex-direction: column;
                gap: 4px;
            }
            .data-value {
                text-align: left;
                max-width: 100%;
            }
            .btn-action-group {
                flex-direction: column;
            }
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .verify-card {
                box-shadow: none;
                border: 1px solid #ccc;
            }
            .btn-action-group, .verify-footer a {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="verify-wrapper">
    <div class="verify-card">
        <!-- HEADER INSTITUSI DENGAN LOGO RESMI MA'AL AMIN -->
        <div class="verify-header">
            <div class="brand-badge">
                @php
                    $logoUrl = null;
                    if (isset($webs) && $webs->school_logo_hori) {
                        $logoUrl = $webs->school_logo_hori;
                    } elseif (isset($webs) && $webs->school_logo_vert) {
                        $logoUrl = $webs->school_logo_vert;
                    } elseif (file_exists(public_path('storage/images/logo/logo-hori-1753029746.png'))) {
                        $logoUrl = asset('storage/images/logo/logo-hori-1753029746.png');
                    } else {
                        $logoUrl = asset('logo.png');
                    }
                @endphp
                <img src="{{ $logoUrl }}" alt="Logo Resmi Ma'had Aly Ma'al Amin" class="brand-logo">
            </div>

            <div class="institution-title">{{ $webs->school_apps ?? 'MA\'HAD ALY MA\'AL AMIN' }}</div>
            <div class="institution-subtitle">Layanan Verifikasi Dokumen Digital & Tanda Tangan Elektronik</div>
        </div>

        @if($surat)
            <!-- STATUS KEABSAHAN DOKUMEN -->
            <div class="status-container">
                <div class="pulse-badge">
                    <span class="pulse-dot"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l7 4v6c0 5.5 -3.8 10.7 -7 12c-3.2 -1.3 -7 -6.5 -7 -12v-6l7 -4z" />
                        <path d="M9 12l2 2l4 -4" />
                    </svg>
                    DOKUMEN RESMI TERVERIFIKASI
                </div>
                <p class="text-muted small mt-2 mb-0">
                    Dokumen ini sah terdaftar di pangkalan data resmi SIAKAD dan terjamin keaslian isinya.
                </p>
            </div>

            <!-- ISI DETAIL DOKUMEN -->
            <div class="verify-body">
                <div class="document-data-box">
                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /></svg>
                            Jenis Dokumen
                        </div>
                        <div class="data-value text-success fw-bold">
                            {{ $surat->jenis_surat_label }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12h6" /><path d="M9 16h6" /><path d="M12 3v18" /></svg>
                            Nomor Surat
                        </div>
                        <div class="data-value">
                            <span class="mono-badge">{{ $surat->nomor_surat }}</span>
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                            Nama Mahasiswa
                        </div>
                        <div class="data-value fw-bold text-dark">
                            {{ strtoupper($surat->mahasiswa->name ?? '-') }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="4" width="18" height="16" rx="3" /><circle cx="9" cy="10" r="2" /><line x1="15" y1="8" x2="17" y2="8" /><line x1="15" y1="12" x2="17" y2="12" /><line x1="7" y1="16" x2="17" y2="16" /></svg>
                            Nomor Induk (NIM)
                        </div>
                        <div class="data-value">
                            <span class="badge bg-secondary-lt font-monospace">{{ $surat->mahasiswa->numb_nim ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" /><path d="M6 10.6v5.4a6 6 0 0 0 12 0v-5.4" /></svg>
                            Program Studi / Takhasus
                        </div>
                        <div class="data-value">
                            {{ $surat->mahasiswa->programStudi->name ?? ($surat->metadata['prodi'] ?? '-') }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><rect x="8" y="15" width="2" height="2" /></svg>
                            Semester / Tahun Akademik
                        </div>
                        <div class="data-value">
                            <span class="badge bg-blue-lt">Semester {{ $surat->semester }}</span> &bull; {{ $surat->tahunAkademik->name ?? '-' }}
                        </div>
                    </div>

                    @if($surat->keperluan)
                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3a9 9 0 0 0 -9 9v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2 -2v-7a9 9 0 0 0 -9 -9z" /></svg>
                            Keperluan Surat
                        </div>
                        <div class="data-value">
                            <span class="purpose-badge">{{ $surat->keperluan }}</span>
                        </div>
                    </div>
                    @endif

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><polyline points="12 7 12 12 15 15" /></svg>
                            Tanggal Terbit
                        </div>
                        <div class="data-value">
                            {{ $surat->created_at->translatedFormat('d F Y') }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18" /><path d="M9 8l1 0" /><path d="M9 12l1 0" /><path d="M9 16l1 0" /><path d="M14 8l1 0" /><path d="M14 12l1 0" /><path d="M14 16l1 0" /><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" /></svg>
                            Penandatangan Sah
                        </div>
                        <div class="data-value">
                            <div class="fw-bold">{{ $surat->pejabat_nama ?? 'Ust. Syamsul Mu\'arif, M.Pd, Gr' }}</div>
                            <div class="small text-muted">{{ $surat->pejabat_jabatan ?? 'Ketua Program Studi' }}</div>
                        </div>
                    </div>
                </div>

                <!-- CATATAN KEABSAHAN HUKUM -->
                <div class="security-note">
                    <svg xmlns="http://www.w3.org/2000/svg" class="security-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    <div class="security-text">
                        <strong>Keabsahan Tanda Tangan Elektronik:</strong><br>
                        Surat ini diterbitkan secara sah melalui Sistem Informasi Akademik Ma'had Aly Ma'al Amin. 
                        Pindai QR-Code ini mengonfirmasi keaslian dokumen sesuai data yang tersimpan di pangkalan data kampus.
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="btn-action-group">
                    <button type="button" class="btn btn-outline-success w-100" onclick="window.print()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                            <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                            <rect x="7" y="13" width="10" height="8" rx="2" />
                        </svg>
                        Cetak Bukti Verifikasi
                    </button>
                    <a href="{{ url('/') }}" class="btn btn-primary w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                        </svg>
                        Portal Kampus
                    </a>
                </div>
            </div>
        @elseif($cuti)
            <!-- STATUS KEABSAHAN SURAT CUTI AKADEMIK -->
            <div class="status-container">
                <div class="pulse-badge">
                    <span class="pulse-dot"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l7 4v6c0 5.5 -3.8 10.7 -7 12c-3.2 -1.3 -7 -6.5 -7 -12v-6l7 -4z" />
                        <path d="M9 12l2 2l4 -4" />
                    </svg>
                    DOKUMEN RESMI TERVERIFIKASI
                </div>
                <p class="text-muted small mt-2 mb-0">
                    Surat Izin Cuti Akademik ini sah terdaftar di pangkalan data resmi SIAKAD dan telah disetujui pimpinan.
                </p>
            </div>

            <!-- DETAIL DOKUMEN CUTI -->
            <div class="verify-body">
                <div class="document-data-box">
                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /></svg>
                            Jenis Dokumen
                        </div>
                        <div class="data-value text-success fw-bold">
                            Surat Keterangan Cuti Akademik Resmi
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12h6" /><path d="M9 16h6" /><path d="M12 3v18" /></svg>
                            Nomor Surat Izin
                        </div>
                        <div class="data-value">
                            <span class="mono-badge">{{ $cuti->nomor_surat }}</span>
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                            Nama Mahasiswa
                        </div>
                        <div class="data-value fw-bold text-dark">
                            {{ strtoupper($cuti->mahasiswa->name ?? '-') }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="4" width="18" height="16" rx="3" /><circle cx="9" cy="10" r="2" /><line x1="15" y1="8" x2="17" y2="8" /><line x1="15" y1="12" x2="17" y2="12" /><line x1="7" y1="16" x2="17" y2="16" /></svg>
                            Nomor Induk (NIM)
                        </div>
                        <div class="data-value">
                            <span class="badge bg-secondary-lt font-monospace">{{ $cuti->mahasiswa->numb_nim ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" /><path d="M6 10.6v5.4a6 6 0 0 0 12 0v-5.4" /></svg>
                            Program Studi
                        </div>
                        <div class="data-value">
                            {{ $cuti->mahasiswa->programStudi->name ?? '-' }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><rect x="8" y="15" width="2" height="2" /></svg>
                            Masa Cuti Akademik
                        </div>
                        <div class="data-value">
                            <span class="badge bg-warning-lt">Semester {{ $cuti->semester }}</span> &bull; {{ $cuti->tahunAkademik->name ?? '-' }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="12" y1="8" x2="12.01" y2="8" /><polyline points="11 12 12 12 12 16 13 16" /></svg>
                            Kategori Alasan
                        </div>
                        <div class="data-value">
                            <span class="purpose-badge">{{ $cuti->kategori_alasan }}</span>
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><polyline points="12 7 12 12 15 15" /></svg>
                            Tanggal Disetujui
                        </div>
                        <div class="data-value">
                            {{ $cuti->approved_at ? $cuti->approved_at->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="data-item">
                        <div class="data-label">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-muted" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18" /><path d="M9 8l1 0" /><path d="M9 12l1 0" /><path d="M9 16l1 0" /><path d="M14 8l1 0" /><path d="M14 12l1 0" /><path d="M14 16l1 0" /><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" /></svg>
                            Disetujui Oleh
                        </div>
                        <div class="data-value">
                            <div class="fw-bold">{{ $cuti->approver->name ?? 'Bagian Akademik & Kemahasiswaan' }}</div>
                        </div>
                    </div>
                </div>

                <!-- CATATAN KEABSAHAN HUKUM -->
                <div class="security-note">
                    <svg xmlns="http://www.w3.org/2000/svg" class="security-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    <div class="security-text">
                        <strong>Status Akademik Resmi:</strong><br>
                        Mahasantri di atas dinyatakan resmi mengambil Cuti Akademik pada semester yang tercantum. Hak administrasi akademik dan kewajiban perkuliahan ditangguhkan sesuai aturan institusi.
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="btn-action-group">
                    <button type="button" class="btn btn-outline-success w-100" onclick="window.print()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                            <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                            <rect x="7" y="13" width="10" height="8" rx="2" />
                        </svg>
                        Cetak Bukti Verifikasi
                    </button>
                    <a href="{{ url('/') }}" class="btn btn-primary w-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                        </svg>
                        Portal Kampus
                    </a>
                </div>
            </div>
        @else
            <!-- STATE DOKUMEN TIDAK DITEMUKAN / PALSU -->
            <div class="verify-body text-center py-5">
                <div class="mb-3">
                    <span class="badge bg-danger-lt p-3 rounded-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger">
                            <circle cx="12" cy="12" r="9"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </span>
                </div>
                <h3 class="fw-bold text-danger mb-2">Dokumen Tidak Ditemukan</h3>
                <p class="text-muted small mb-4" style="max-width: 440px; margin: 0 auto;">
                    Token verifikasi <code>{{ $token ?? '-' }}</code> tidak terdaftar pada pangkalan data SIAKAD. 
                    Pastikan QR-Code yang dipindai berasal dari lembar dokumen resmi yang sah.
                </p>
                <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">
                    Kembali ke Beranda
                </a>
            </div>
        @endif

        <!-- FOOTER -->
        <div class="verify-footer">
            &copy; {{ date('Y') }} {{ $webs->school_apps ?? 'Ma\'had Aly Ma\'al Amin' }} &bull; Sistem Penjaminan Mutu & Verifikasi Digital Dokumen Akademik
        </div>
    </div>
</div>

</body>
</html>
