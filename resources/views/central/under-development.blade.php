<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $appName ?? 'Layanan' }} - Dalam Pengembangan | {{ $webs->school_apps ?? 'SIAKAD' }}</title>
    
    @if(isset($webs) && $webs->school_logo_vert)
        <link rel="shortcut icon" href="{{ $webs->school_logo_vert }}" type="image/x-icon">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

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

        .ambient-glow-1 {
            position: fixed;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            pointer-events: none;
            background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
            top: -100px;
            left: 10%;
        }

        .ambient-glow-2 {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: 0;
            pointer-events: none;
            background: radial-gradient(circle, var(--amber-glow) 0%, transparent 70%);
            bottom: -80px;
            right: 15%;
        }

        .container {
            position: relative;
            z-index: 10;
            max-width: 620px;
            width: 100%;
            background: var(--bg-surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .icon-wrapper {
            width: 90px;
            height: 90px;
            margin: 0 auto 1.5rem;
            background: rgba(32, 107, 196, 0.15);
            border: 1px solid rgba(32, 107, 196, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .icon-wrapper i {
            font-size: 2.5rem;
            color: #60a5fa;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(245, 159, 0, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 159, 0, 0.3);
            padding: 0.4rem 1rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .badge-dot {
            width: 8px;
            height: 8px;
            background: #fbbf24;
            border-radius: 50%;
            box-shadow: 0 0 8px #fbbf24;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #206bc4;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(32, 107, 196, 0.4);
        }

        .btn-primary:hover {
            background: #1a569d;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 2rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            z-index: 10;
        }
    </style>
</head>
<body>
    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <div class="container">
        <div class="icon-wrapper">
            @php
                $iconClass = 'fa-solid fa-code';
                $appLower = strtolower($appName ?? '');
                if (str_contains($appLower, 'e-learning') || str_contains($appLower, 'learning')) {
                    $iconClass = 'fa-solid fa-laptop-code';
                } elseif (str_contains($appLower, 'perpustakaan') || str_contains($appLower, 'library')) {
                    $iconClass = 'fa-solid fa-book-bookmark';
                } elseif (str_contains($appLower, 'lab') || str_contains($appLower, 'laboratorium')) {
                    $iconClass = 'fa-solid fa-flask-vial';
                } elseif (str_contains($appLower, 'kemahasiswaan')) {
                    $iconClass = 'fa-solid fa-users';
                } elseif (str_contains($appLower, 'keuangan') || str_contains($appLower, 'finance')) {
                    $iconClass = 'fa-solid fa-wallet';
                }
            @endphp
            <i class="{{ $iconClass }}"></i>
        </div>

        <div class="badge">
            <span class="badge-dot"></span>
            Tahap Pengembangan
        </div>

        <h1>{{ $appName ?? 'Modul Aplikasi' }}</h1>
        <p>
            Modul <strong>{{ $appName ?? 'ini' }}</strong> saat ini sedang dalam tahap pengembangan dan integrasi oleh tim pengembang {{ $webs->school_name ?? 'kampus' }}. Fitur ini akan segera tersedia pada pembaruan mendatang.
        </p>

        <div class="btn-group">
            <a href="{{ route('portal') }}" class="btn btn-primary">
                <i class="fa-solid fa-house"></i>
                Ke Dashboard SIAKAD
            </a>
            <button onclick="window.history.back()" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </button>
        </div>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} {{ $webs->school_name ?? 'SIAKAD' }}. All rights reserved.
    </div>
</body>
</html>
