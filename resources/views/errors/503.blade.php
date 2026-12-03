<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="robots" content="noindex, nofollow">
    <title>Sistem Dalam Pemeliharaan - {{ isset($webs) && $webs->school_apps ? $webs->school_apps : config('app.name', 'SIAKAD') }}</title>
    
    @if(isset($webs) && $webs->school_logo_vert)
        <link rel="shortcut icon" href="{{ $webs->school_logo_vert }}" type="image/x-icon">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

    <style>
        :root {
            --primary: #206bc4;
            --primary-glow: rgba(32, 107, 196, 0.35);
            --amber: #f59f00;
            --amber-glow: rgba(245, 159, 0, 0.3);
            --bg-base: #0f172a;
            --bg-surface: rgba(30, 41, 59, 0.7);
            --border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient Glow Background */
        .ambient-glow {
            position: fixed;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            pointer-events: none;
            opacity: 0.45;
        }

        .glow-1 {
            background: #1d4ed8;
            top: -150px;
            left: -150px;
        }

        .glow-2 {
            background: #d97706;
            bottom: -150px;
            right: -150px;
            opacity: 0.3;
        }

        /* Main Container */
        .container {
            max-width: 760px;
            width: 100%;
            position: relative;
            z-index: 10;
            margin: auto;
        }

        /* Glassmorphism Card */
        .card {
            background: var(--bg-surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }

        @media (max-width: 640px) {
            .card {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }
        }

        /* Brand Header */
        .brand-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 2rem;
        }

        .brand-logo {
            max-height: 52px;
            max-width: 180px;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(245, 159, 0, 0.12);
            border: 1px solid rgba(245, 159, 0, 0.35);
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #fbbf24;
            margin-bottom: 1.75rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #fbbf24;
            box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 10px rgba(251, 191, 36, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0);
            }
        }

        /* Icon Animation */
        .icon-wrapper {
            position: relative;
            width: 110px;
            height: 110px;
            margin: 0 auto 1.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(32, 107, 196, 0.2), rgba(245, 159, 0, 0.15));
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }

        .icon-gear {
            width: 58px;
            height: 58px;
            color: #60a5fa;
            animation: rotate-slow 12s linear infinite;
        }

        .icon-tool {
            position: absolute;
            width: 32px;
            height: 32px;
            bottom: 18px;
            right: 18px;
            color: #fbbf24;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
            animation: wrench-wiggle 3s ease-in-out infinite;
        }

        @keyframes rotate-slow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes wrench-wiggle {
            0%, 100% { transform: rotate(0deg); }
            20% { transform: rotate(-15deg); }
            40% { transform: rotate(10deg); }
            60% { transform: rotate(-5deg); }
            80% { transform: rotate(0deg); }
        }

        /* Typography */
        h1 {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.25;
            color: #ffffff;
            margin-bottom: 0.85rem;
            letter-spacing: -0.02em;
        }

        @media (max-width: 640px) {
            h1 {
                font-size: 1.6rem;
            }
        }

        .subtitle {
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 2rem;
            max-width: 580px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 2.25rem;
            text-align: left;
        }

        @media (max-width: 640px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        .info-item {
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1rem 1.15rem;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-val {
            font-size: 0.92rem;
            font-weight: 700;
            color: #e2e8f0;
        }

        /* Actions */
        .actions-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.75rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.07);
            color: #f1f5f9;
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-2px);
            color: #ffffff;
        }

        /* Footer */
        .footer-note {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.85rem;
            color: var(--text-muted);
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
            background: rgba(96, 165, 250, 0.1);
            transition: background-color 0.2s, color 0.2s;
        }

        .admin-link:hover {
            background: rgba(96, 165, 250, 0.2);
            color: #93c5fd;
        }
    </style>
</head>
<body>
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <div class="container">
        <div class="card">
            <!-- Brand Logo -->
            <div class="brand-header">
                @if(isset($webs) && $webs->school_logo_hori)
                    <img src="{{ $webs->school_logo_hori }}" alt="{{ $webs->school_name ?? 'Logo' }}" class="brand-logo">
                @else
                    <h3 style="font-weight: 800; letter-spacing: -0.02em; color: #fff;">{{ $webs->school_apps ?? config('app.name', 'SIAKAD') }}</h3>
                @endif
            </div>

            <!-- Status Indicator -->
            <div class="status-badge">
                <span class="pulse-dot"></span>
                <span>Mode Pemeliharaan Aktif</span>
            </div>

            <!-- Animated Maintenance Icon -->
            <div class="icon-wrapper">
                <!-- Outer Cog -->
                <svg class="icon-gear" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <!-- Wrench -->
                <svg class="icon-tool" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" />
                </svg>
            </div>

            <!-- Title & Subtitle -->
            <h1>Sistem Sedang Dalam Pemeliharaan</h1>
            <p class="subtitle">
                Untuk meningkatkan kualitas performa, keamanan, dan kehandalan layanan akademik, kami sedang melakukan optimalisasi rutin. Layanan akan segera kembali normal secepatnya.
            </p>

            <!-- Status Grid -->
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Aktivitas
                    </div>
                    <div class="info-val">Pembaruan & Perawatan</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Integritas Data
                    </div>
                    <div class="info-val" style="color: #4ade80;">100% Aman & Terjaga</div>
                </div>
                <div class="info-item">
                    <div class="info-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg>
                        Akses Publik
                    </div>
                    <div class="info-val" style="color: #fbbf24;">Ditutup Sementara</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="actions-group">
                <button onclick="window.location.reload()" class="btn btn-primary" id="btn-refresh">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5" />
                        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5" />
                    </svg>
                    Muat Ulang Halaman
                </button>

                @php
                    $contactPhone = null;
                    if (isset($webs) && !empty($webs->school_phone)) {
                        $contactPhone = preg_replace('/[^0-9]/', '', $webs->school_phone);
                        if (str_starts_with($contactPhone, '0')) {
                            $contactPhone = '62' . substr($contactPhone, 1);
                        }
                    }
                @endphp

                @if($contactPhone)
                    <a href="https://wa.me/{{ $contactPhone }}?text=Halo%20Admin%20SIAKAD,%20saya%20ingin%20menanyakan%20status%20pemeliharaan%20sistem" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                            <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                        </svg>
                        Hubungi Helpdesk
                    </a>
                @endif
            </div>

            <!-- Footer Note -->
            <div class="footer-note" style="justify-content: center;">
                <span>&copy; {{ date('Y') }} {{ isset($webs) && $webs->school_name ? $webs->school_name : 'SIAKAD' }}. Seluruh hak cipta dilindungi.</span>
            </div>
        </div>
    </div>
</body>
</html>
