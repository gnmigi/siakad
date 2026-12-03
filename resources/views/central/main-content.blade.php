@extends('core-themes.core-mainpage')

@section('structured-data')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "EducationalOrganization",
    "name": "{{ $webs->school_name ?? 'Ma\'had Aly Ma\'al Amin' }}",
    "alternateName": "{{ $webs->school_apps ?? 'SIAKAD Ma\'had Aly' }}",
    "description": "{{ $webs->school_desc ?? 'Ma\'had Aly adalah lembaga pendidikan tinggi Islam yang berfokus pada pendalaman ilmu-ilmu keislaman secara takhassus (spesialisasi), terutama dalam bidang kitab kuning turats (warisan keilmuan klasik Islam)' }}",
    "url": "{{ url('/') }}",
    "logo": "{{ $webs->school_logo ?? asset('logo.png') }}",
    "image": "{{ $webs->school_logo_hori ?? asset('logo.png') }}",
    "telephone": "{{ $webs->school_phone ?? '+62 822 2529 66763' }}",
    "email": "{{ $webs->school_email ?? 'gusti.nsfians@gmail.com' }}",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $webs->school_address ?? 'Yayasan Al Baladul Amin' }}",
        "addressLocality": "Indonesia",
        "addressCountry": "ID"
    },
    "sameAs": [
        "https://www.facebook.com/mahadaly",
        "https://www.instagram.com/mahadaly",
        "https://www.youtube.com/mahadaly"
    ],
    "foundingDate": "2020",
    "numberOfStudents": "56+",
    "faculty": [
        {
            "@type": "EducationalOrganization",
            "name": "Fakultas Bahasa dan Sastra Arab",
            "description": "Program Studi Bahasa dan Sastra Arab bertujuan mencetak lulusan yang mahir berbahasa Arab, memahami sastra Arab klasik dan modern"
        }
    ],
    "offers": [
        {
            "@type": "Offer",
            "name": "Program Sarjana",
            "description": "Program pendidikan sarjana dengan fokus pada ilmu keislaman"
        },
        {
            "@type": "Offer", 
            "name": "Beasiswa",
            "description": "Program beasiswa untuk mahasiswa berprestasi"
        }
    ],
    "hasCredential": {
        "@type": "EducationalOccupationalCredential",
        "name": "Akreditasi Institusi",
        "description": "Terakreditasi sebagai lembaga pendidikan tinggi Islam"
    }
}
</script>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "{{ $webs->school_apps ?? 'SIAKAD Ma\'had Aly' }}",
    "url": "{{ url('/') }}",
    "description": "{{ $webs->school_desc ?? 'Sistem Informasi Akademik Ma\'had Aly Ma\'al Amin' }}",
    "publisher": {
        "@type": "EducationalOrganization",
        "name": "{{ $webs->school_name ?? 'Ma\'had Aly Ma\'al Amin' }}",
        "logo": "{{ $webs->school_logo ?? asset('logo.png') }}"
    },
    "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ url('/') }}?search={search_term_string}",
        "query-input": "required name=search_term_string"
    }
}
</script>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Beranda",
            "item": "{{ url('/') }}"
        }
    ]
}
</script>
@endsection

@section('hero-preload')
    @if(isset($hero_background) && $hero_background)
        <link rel="preload" as="image" href="{{ $hero_background }}" fetchpriority="high">
    @endif
@endsection

@section('custom-css')
    <!-- Load optimized CSS -->
    <link href="{{ asset('css/homepage-optimized.css') }}" rel="stylesheet">
    <style>
        /* Simplified CSS - Using Tabler's built-in teal theme */
        :root {
            --primary-color: var(--tblr-primary);
            --secondary-color: var(--tblr-secondary);
            --accent-color: var(--tblr-info);
            --primary-color-rgb: var(--tblr-primary-rgb);
            --accent-color-rgb: var(--tblr-info-rgb);
        }

        .hero-section {
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: scroll;
            min-height: 80vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 3rem 3rem;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            opacity: 1;
            transform: translateY(20px);
            animation: fadeInUp 0.65s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0.99;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .floating-stats {
            background: var(--tblr-card-bg);
            border: 1px solid var(--tblr-border-color);
            border-radius: 1.5rem;
            padding: 2.5rem;
            margin-top: -7rem;
            position: relative;
            z-index: 3;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }

        .floating-stats:hover {
            transform: translateY(-5px);
        }

        .feature-card {
            border: none;
            border-radius: 1.5rem;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), opacity 0.4s ease, box-shadow 0.4s ease;
            overflow: hidden;
            background: var(--tblr-card-bg);
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }

        .feature-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .news-card {
            border: none;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), opacity 0.4s ease, box-shadow 0.4s ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .news-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .news-card img {
            transition: transform 0.3s ease;
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .news-card:hover img {
            transform: scale(1.05);
        }

/* Hero Section Button Improvements */
        .hero-section .btn {
            /* Base mobile-first styling */
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            min-width: 140px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Button specific styles */
        .hero-section .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), rgba(var(--primary-color-rgb), 0.8));
            border: none;
            color: white;
        }

        .hero-section .btn-primary:hover {
            background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.9), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(var(--primary-color-rgb), 0.3);
        }

        .hero-section .btn-white {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: var(--primary-color);
            backdrop-filter: blur(10px);
        }

        .hero-section .btn-white:hover {
            background: white;
            border-color: white;
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
        }

        .hero-section .btn-success {
            background: linear-gradient(135deg, #28a745, rgba(40, 167, 69, 0.8));
            border: none;
            color: white;
        }

        .hero-section .btn-success:hover {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9), #28a745);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }

        /* Mobile Responsive Improvements */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 480px;
                padding: 3rem 1rem 3.5rem 1rem;
                border-radius: 0 0 2rem 2rem;
            }
            .hero-section h1 {
                font-size: 2.1rem !important;
                line-height: 1.25;
            }
            .hero-section p {
                font-size: 1.05rem !important;
                margin-bottom: 1.75rem !important;
            }
            .floating-stats {
                margin-top: -2.5rem;
                padding: 1rem 0.75rem;
                border-radius: 1.25rem;
            }
            .achievement-counter {
                font-size: 1.85rem !important;
                margin-bottom: 0.2rem;
            }
            .news-card {
                margin-bottom: 1.25rem;
            }
            .news-card img {
                height: 180px;
            }
            .stat-box {
                padding: 0.85rem 0.5rem;
                border-radius: 12px;
                background: rgba(var(--tblr-primary-rgb, 13, 148, 136), 0.05);
                border: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.08));
            }
            [data-bs-theme="dark"] .stat-box {
                background: rgba(255, 255, 255, 0.04);
                border-color: rgba(255, 255, 255, 0.08);
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                min-height: 440px;
                padding: 2.5rem 0.75rem 3rem 0.75rem;
            }
            .hero-section h1 {
                font-size: 1.85rem !important;
            }
            .hero-section p {
                font-size: 0.95rem !important;
            }
            .hero-section .btn {
                padding: 0.65rem 1.25rem !important;
                font-size: 0.9rem !important;
                width: 100%;
            }
            .floating-stats {
                margin-top: -2rem;
                padding: 0.75rem 0.5rem;
            }
            .achievement-counter {
                font-size: 1.6rem !important;
            }
        }

        /* Medium tablets and up */
        @media (min-width: 768px) {
            .hero-section .btn {
                padding: 1rem 2.5rem;
                font-size: 1.1rem;
                min-width: 180px;
                border-radius: 1rem;
            }
            
            .hero-section .d-flex {
                max-width: 600px;
                margin: 0 auto;
            }
            
            .hero-section .d-flex.gap-3 {
                gap: 1rem !important;
            }
        }

        /* Desktop and up */
        @media (min-width: 992px) {
            .hero-section .btn {
                padding: 0.875rem 2rem;
                font-size: 1rem;
                min-width: 160px;
                border-radius: 0.875rem;
            }
            
            .hero-section .d-flex {
                max-width: 550px;
            }
            
            .hero-section .d-flex.gap-3 {
                gap: 0.875rem !important;
            }
            
            .hero-section h1 {
                font-size: 3.5rem !important;
            }
            
            .hero-section p {
                font-size: 1.3rem !important;
                margin-bottom: 2.5rem !important;
            }
        }

        /* Large desktop */
        @media (min-width: 1200px) {
            .hero-section .btn {
                padding: 1rem 2.25rem;
                font-size: 1.05rem;
                min-width: 170px;
            }
            
            .hero-section .d-flex {
                max-width: 580px;
            }
        }

        /* Gallery Slider Styles */
        .gallery-slider, .program-slider {
            position: relative;
            overflow: hidden;
        }

        .gallery-track, .program-track {
            display: flex;
            transition: transform 0.3s ease;
        }

        .gallery-item, .program-item {
            flex: 0 0 auto;
            width: 100%;
            padding: 0 0.5rem;
        }

        .gallery-nav, .program-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s ease;
            z-index: 10;
        }

        .gallery-nav:hover, .program-nav:hover {
            background: rgba(0, 0, 0, 0.7);
        }

        .gallery-nav.prev, .program-nav.prev {
            left: 10px;
        }

        .gallery-nav.next, .program-nav.next {
            right: 10px;
        }

        .gallery-dots, .program-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .gallery-dot, .program-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ccc;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .gallery-dot.active, .program-dot.active {
            background: var(--tblr-primary);
        }

        @media (min-width: 768px) {
            .gallery-item, .program-item {
                width: 50%;
            }
        }

        @media (min-width: 992px) {
            .gallery-item {
                width: 33.333%;
            }
            .program-item {
                width: 33.333%;
            }
        }

        @media (max-width: 767px) {
            .gallery-nav, .program-nav {
                display: none;
            }
        }

        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 2rem;
            padding: 5rem 3rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(var(--primary-color-rgb), 0.3);
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='rgba(255,255,255,0.1)' fill-rule='evenodd'/%3E%3C/svg%3E") center center;
            opacity: 0.1;
        }

        .achievement-counter {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        /* Improve text contrast for better readability */
        .text-muted {
            color: #6c757d !important;
            font-weight: 500;
        }

        /* Dark mode improvements */
        [data-bs-theme="dark"] .text-muted {
            color: #adb5bd !important;
        }

        /* Badge improvements for better contrast */
        .badge.bg-primary {
            background-color: #0d6efd !important;
            color: white !important;
        }

        .badge.bg-success {
            background-color: #198754 !important;
            color: white !important;
        }

        /* Card text improvements */
        .card-text {
            color: #495057 !important;
            line-height: 1.6;
        }

        [data-bs-theme="dark"] .card-text {
            color: #dee2e6 !important;
        }

        /* Small text improvements */
        small.text-muted {
            color: #6c757d !important;
            font-weight: 500;
        }

        [data-bs-theme="dark"] small.text-muted {
            color: #adb5bd !important;
        }

        /* List group item text improvements */
        .list-group-item .text-muted {
            color: #6c757d !important;
        }

        [data-bs-theme="dark"] .list-group-item .text-muted {
            color: #adb5bd !important;
        }

        /* Category badge text improvements */
        .d-flex.align-items-center.mb-3 .text-muted {
            color: #6c757d !important;
            font-weight: 500;
        }

        [data-bs-theme="dark"] .d-flex.align-items-center.mb-3 .text-muted {
            color: #adb5bd !important;
        }

        /* Modern Announcement Board Styles */
        .announcement-board {
            background: var(--tblr-card-bg, #182234);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        [data-bs-theme="light"] .announcement-board {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        .announcement-board::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #2dd4bf 0%, #38bdf8 50%, #818cf8 100%);
            z-index: 2;
        }

        .announcement-glow {
            position: absolute;
            top: -40px;
            right: -40px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(45, 212, 191, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .announcement-badge-pill {
            background: rgba(45, 212, 191, 0.12);
            border: 1px solid rgba(45, 212, 191, 0.3);
            color: #2dd4bf;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #2dd4bf;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(45, 212, 191, 0.7);
            animation: pulseRing 1.8s infinite;
        }

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(45, 212, 191, 0.7);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(45, 212, 191, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(45, 212, 191, 0);
            }
        }

        .announcement-item-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 1.25rem;
            padding: 1.5rem;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="light"] .announcement-item-card {
            background: #f8fafc;
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        .announcement-item-card:hover {
            color: inherit;
            transform: translateY(-4px);
            background: rgba(45, 212, 191, 0.04);
            border-color: rgba(45, 212, 191, 0.4);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        [data-bs-theme="light"] .announcement-item-card:hover {
            background: #ffffff;
            border-color: #2dd4bf;
            box-shadow: 0 12px 30px rgba(45, 212, 191, 0.12);
        }

        .announcement-date-box {
            min-width: 68px;
            height: 74px;
            background: linear-gradient(135deg, rgba(45, 212, 191, 0.15), rgba(45, 212, 191, 0.05));
            border: 1px solid rgba(45, 212, 191, 0.25);
            border-radius: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0.25rem;
            transition: transform 0.3s ease;
        }

        .announcement-item-card:hover .announcement-date-box {
            transform: scale(1.05);
            background: linear-gradient(135deg, rgba(45, 212, 191, 0.25), rgba(45, 212, 191, 0.1));
        }

        .announcement-date-day {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1;
            color: #2dd4bf;
        }

        .announcement-date-month {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.75);
            margin-top: 2px;
        }

        [data-bs-theme="light"] .announcement-date-month {
            color: #475569;
        }

        .announcement-card-title {
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.45;
            color: var(--tblr-body-color, #ffffff);
            margin-bottom: 0.5rem;
            transition: color 0.2s ease;
        }

        .announcement-item-card:hover .announcement-card-title {
            color: #2dd4bf;
        }

        .announcement-card-excerpt {
            font-size: 0.925rem;
            line-height: 1.55;
            color: #94a3b8;
            margin-bottom: 0.75rem;
        }

        [data-bs-theme="light"] .announcement-card-excerpt {
            color: #64748b;
        }

        .announcement-card-action {
            font-size: 0.875rem;
            font-weight: 600;
            color: #2dd4bf;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: gap 0.2s ease;
        }

        .announcement-item-card:hover .announcement-card-action {
            gap: 0.65rem;
        }

        .btn-view-all-announcements {
            border: 1px solid rgba(45, 212, 191, 0.4);
            color: #2dd4bf;
            background: rgba(45, 212, 191, 0.05);
            border-radius: 50px;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-view-all-announcements:hover {
            background: #2dd4bf;
            color: #0f172a;
            border-color: #2dd4bf;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(45, 212, 191, 0.3);
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Mobile Responsive Announcement Board */
        @media (max-width: 768px) {
            .announcement-board {
                padding: 1.15rem 1rem !important;
                border-radius: 1.25rem;
            }

            .announcement-badge-pill {
                font-size: 0.68rem;
                padding: 0.2rem 0.55rem;
                gap: 0.35rem;
            }

            .pulse-dot {
                width: 6px;
                height: 6px;
            }

            .announcement-board h2 {
                font-size: 1.25rem !important;
            }

            .announcement-board h2 svg {
                width: 20px !important;
                height: 20px !important;
            }

            .btn-view-all-announcements {
                font-size: 0.78rem;
                padding: 0.3rem 0.75rem;
                gap: 0.35rem;
            }

            .announcement-item-card {
                padding: 0.85rem !important;
                border-radius: 1rem;
            }

            .announcement-date-box {
                min-width: 50px !important;
                height: 56px !important;
                border-radius: 0.75rem;
                padding: 0.15rem;
            }

            .announcement-date-day {
                font-size: 1.2rem;
            }

            .announcement-date-month {
                font-size: 0.62rem;
            }

            .announcement-card-title {
                font-size: 0.95rem;
                line-height: 1.35;
                margin-bottom: 0.25rem;
            }

            .announcement-card-excerpt {
                font-size: 0.82rem;
                line-height: 1.4;
                margin-bottom: 0.35rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .announcement-card-action {
                font-size: 0.78rem;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="hero-section text-center text-white" style="background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.25), rgba(var(--accent-color-rgb), 0.9)), url('{{ $hero_background }}') no-repeat center center; background-size: cover; background-attachment: scroll;">
        <div class="container hero-content">
            <h1 class="display-1 fw-bold mb-4">{{ $hero_title }}</h1>
            <p class="text-white fs-3 mb-5">{{ $hero_subtitle }}</p>
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
                <a href="#programs" class="btn btn-lg btn-primary w-100 w-md-auto">Program Studi</a>
                <a href="{{ route('portal') }}" class="btn btn-lg btn-white w-100 w-md-auto">SIAKAD Portal</a>
                <!--<a href="{{ route('pmb.registration.form') }}" class="btn btn-lg btn-success w-100 w-md-auto">Daftar Sekarang</a>-->
            </div>
        </div>
    </section>

    <!-- Quick Access Section -->
    <div class="container position-relative mb-4 mb-md-5">
        <div class="floating-stats shadow">
            <div class="row g-2 g-md-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100 d-flex flex-column justify-content-center">
                        <div class="achievement-counter">{{ $stat_programs }}</div>
                        <div class="text-muted small fw-medium">{{ $stat_programs_label }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100 d-flex flex-column justify-content-center">
                        <div class="achievement-counter">{{ $stat_students }}</div>
                        <div class="text-muted small fw-medium">{{ $stat_students_label }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100 d-flex flex-column justify-content-center">
                        <div class="achievement-counter">{{ $stat_lecturers }}</div>
                        <div class="text-muted small fw-medium">{{ $stat_lecturers_label }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100 d-flex flex-column justify-content-center">
                        <div class="achievement-counter">{{ $stat_partners }}</div>
                        <div class="text-muted small fw-medium">{{ $stat_partners_label }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                <!--<div class="col-lg-4">-->
                <!--    <div class="d-flex flex-column gap-2">-->
                <!--        <h4 class="mb-3">Akses Cepat</h4>-->
                <!--        <a href="/siakad/jadwal" class="btn btn-primary d-flex align-items-center gap-2">-->
                <!--            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-event" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">-->
                <!--                <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />-->
                <!--                <path d="M16 3l0 4" />-->
                <!--                <path d="M8 3l0 4" />-->
                <!--                <path d="M4 11l16 0" />-->
                <!--                <path d="M8 15h2v2h-2z" />-->
                <!--            </svg>-->
                <!--            Jadwal Kuliah-->
                <!--        </a>-->
                <!--        <a href="/siakad/nilai" class="btn btn-primary d-flex align-items-center gap-2">-->
                <!--            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-certificate" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">-->
                <!--                <path d="M15 15m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />-->
                <!--                <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />-->
                <!--                <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />-->
                <!--                <path d="M6 9l12 0" />-->
                <!--                <path d="M6 12l3 0" />-->
                <!--                <path d="M6 15l2 0" />-->
                <!--            </svg>-->
                <!--            Nilai & Transkrip-->
                <!--        </a>-->
                <!--        <a href="/siakad/pembayaran" class="btn btn-primary d-flex align-items-center gap-2">-->
                <!--            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-credit-card" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">-->
                <!--                <path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" />-->
                <!--                <path d="M3 10l18 0" />-->
                <!--                <path d="M7 15l.01 0" />-->
                <!--                <path d="M11 15l2 0" />-->
                <!--            </svg>-->
                <!--            Info Pembayaran-->
                <!--        </a>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>

    <!-- Announcement & Notice Section -->
    <section class="py-4 my-2">
        <div class="container">
            <div class="announcement-board p-4 p-md-5">
                <div class="announcement-glow"></div>
                
                <!-- Board Header -->
                <div class="d-flex flex-row align-items-center justify-content-between gap-2 mb-3 mb-md-4 position-relative" style="z-index: 2;">
                    <div>
                        <div class="announcement-badge-pill mb-1 mb-md-2">
                            <span class="pulse-dot"></span>
                            <span>INFORMASI RESMI KAMPUS</span>
                        </div>
                        <h2 class="h1 fw-bold text-white mb-0 mb-md-1 d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-teal" width="28" height="28" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M18 8a3 3 0 0 1 0 6" />
                                <path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5" />
                                <path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8" />
                            </svg>
                            Pengumuman Penting
                        </h2>
                        <p class="text-secondary mb-0 fs-5 d-none d-md-block">Pemberitahuan resmi dan agenda perkuliahan terkini dari civitas akademika</p>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('root.allPengumuman') }}" class="btn-view-all-announcements">
                            <span class="d-none d-sm-inline">Lihat Semua Pengumuman</span>
                            <span class="d-sm-none">Semua</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-right" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l14 0" />
                                <path d="M13 18l6 -6" />
                                <path d="M13 6l6 6" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Announcements List / Grid -->
                <div class="position-relative" style="z-index: 2;">
                    @if(isset($pengumuman) && count($pengumuman) > 0)
                        <div class="row g-3">
                            @foreach($pengumuman as $index => $announcement)
                                @php
                                    $colClass = count($pengumuman) === 1 ? 'col-12' : 'col-12 col-lg-6';
                                    $categoryName = $announcement->kategori ? $announcement->kategori->name : 'Pengumuman';
                                @endphp
                                <div class="{{ $colClass }}">
                                    <a href="{{ route('root.viewPengumuman', $announcement->slug) }}" class="announcement-item-card h-100">
                                        <div class="d-flex align-items-start gap-3 gap-md-4">
                                            <!-- Date Emblem -->
                                            <div class="announcement-date-box flex-shrink-0">
                                                <span class="announcement-date-day">{{ $announcement->created_at->format('d') }}</span>
                                                <span class="announcement-date-month">{{ strtoupper($announcement->created_at->translatedFormat('M')) }}</span>
                                                <small class="text-secondary d-none d-sm-inline" style="font-size: 0.65rem; line-height: 1;">{{ $announcement->created_at->format('Y') }}</small>
                                            </div>

                                            <!-- Content -->
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="d-flex align-items-center gap-2 mb-1 mb-md-2 flex-wrap">
                                                    <span class="badge bg-teal-lt text-teal rounded-pill px-2.5 py-0.5 fw-semibold">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-tag me-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                            <path d="M3 6v5.172a2 2 0 0 0 .586 1.414l7.71 7.71a2.41 2.41 0 0 0 3.408 0l5.592 -5.592a2.41 2.41 0 0 0 0 -3.408l-7.71 -7.71a2 2 0 0 0 -1.414 -.586h-5.172a3 3 0 0 0 -3 3z" />
                                                        </svg>
                                                        {{ $categoryName }}
                                                    </span>
                                                    <span class="text-secondary small d-inline-flex align-items-center gap-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clock" width="13" height="13" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                            <path d="M12 7v5l3 3" />
                                                        </svg>
                                                        {{ $announcement->created_at->diffForHumans() }}
                                                    </span>
                                                    <span class="badge bg-blue-lt text-blue rounded-pill px-2 py-0.5 ms-auto d-none d-sm-inline-flex align-items-center gap-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shield-check" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                                            <path d="M9 12l2 2l4 -4" />
                                                        </svg>
                                                        Resmi
                                                    </span>
                                                </div>

                                                <h3 class="announcement-card-title text-truncate-2">
                                                    {{ $announcement->name }}
                                                </h3>

                                                <p class="announcement-card-excerpt">
                                                    {{ Str::limit(strip_tags($announcement->content), 140) }}
                                                </p>

                                                <div class="announcement-card-action">
                                                    <span class="d-none d-sm-inline">Baca Pengumuman Selengkapnya</span>
                                                    <span class="d-sm-none">Baca Selengkapnya</span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-right" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M5 12l14 0" />
                                                        <path d="M13 18l6 -6" />
                                                        <path d="M13 6l6 6" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-teal-lt text-teal mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bell-off" width="36" height="36" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M9.346 5.353c.21 -.129 .428 -.246 .654 -.353a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3m-1 3h-13a4 4 0 0 0 2 -3v-3a6.996 6.996 0 0 1 1.273 -3.996" />
                                    <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                                    <path d="M3 3l18 18" />
                                </svg>
                            </div>
                            <h4 class="text-white fw-bold mb-1">Belum Ada Pengumuman Baru</h4>
                            <p class="text-secondary mb-0">Semua kegiatan dan perkuliahan berjalan normal sesuai kalender akademik.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-6">
        <div class="container">
            <h2 class="text-center mb-5">Keunggulan Kami</h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-card p-4">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-laptop text-white" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path d="M3 19l18 0" />
                                <path d="M5 6m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z" />
                            </svg>
                        </div>
                        <h3 class="h4 mb-3">Pembelajaran Digital</h3>
                        <p class="text-muted">Platform pembelajaran digital terintegrasi dengan akses 24/7 ke materi perkuliahan</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card p-4">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-certificate text-white" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path d="M15 15m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
                                <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
                                <path d="M6 9l12 0" />
                                <path d="M6 12l3 0" />
                                <path d="M6 15l2 0" />
                            </svg>
                        </div>
                        <h3 class="h4 mb-3">Sertifikasi Industri</h3>
                        <p class="text-muted">Program sertifikasi profesional dari mitra industri terkemuka</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card p-4">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-world text-white" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                <path d="M3.6 9h16.8" />
                                <path d="M3.6 15h16.8" />
                                <path d="M11.5 3a17 17 0 0 0 0 18" />
                                <path d="M12.5 3a17 17 0 0 1 0 18" />
                            </svg>
                        </div>
                        <h3 class="h4 mb-3">Jaringan Global</h3>
                        <p class="text-muted">Kesempatan pertukaran pelajar dan kolaborasi internasional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-6">
        <div class="container">
            <h2 class="text-center mb-5">Program Studi Unggulan</h2>
            @if(isset($programs) && is_array($programs) && count($programs) > 0)
                <div class="program-slider">
                    <div class="program-track" id="programTrack">
                        @foreach($programs as $program)
                            <div class="program-item">
                                <div class="card news-card h-100">
                                    @if(isset($program['image']) && $program['image'])
                                        <img src="{{ asset('storage/images/program-studi/' . $program['image']) }}" class="card-img-top" alt="{{ $program['name'] ?? 'Program' }}" loading="lazy" decoding="async">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=400&h=250" class="card-img-top" alt="{{ $program['name'] ?? 'Program' }}" loading="lazy" decoding="async">
                                    @endif
                                    <div class="card-body">
                                        <h3 class="card-title h5">{{ $program['name'] ?? 'Program Studi' }}</h3>
                                        <p class="card-text">{{ $program['description'] ?? 'Deskripsi program studi' }}</p>
                                        <a href="{{ route('root.viewProgramStudi', $program['code']) }}" class="btn btn-primary" aria-label="Selengkapnya tentang {{ $program['name'] ?? 'Program Studi' }}">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if(count($programs) > 1)
                        <button type="button" class="program-nav prev" id="programPrev" aria-label="Program studi sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </button>
                        <button type="button" class="program-nav next" id="programNext" aria-label="Program studi berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </button>
                    @endif
                </div>
                
                @if(count($programs) > 1)
                    <div class="program-dots" id="programDots">
                        @for($i = 0; $i < count($programs); $i++)
                            <div class="program-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></div>
                        @endfor
                    </div>
                @endif
            @else
                <!-- Default programs if no data from database -->
                <div class="row g-4">
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card news-card h-100">
                            <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&q=80&w=400&h=250" class="card-img-top" alt="Teknik Informatika">
                            <div class="card-body">
                                <h5 class="card-title">Fakultas Teknologi</h5>
                                <p class="card-text">Teknik Informatika, Sistem Informasi, Data Science</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card news-card h-100">
                            <img src="https://images.unsplash.com/photo-1664575602276-acd073f104c1?auto=format&fit=crop&q=80&w=400&h=250" class="card-img-top" alt="Business">
                            <div class="card-body">
                                <h5 class="card-title">Fakultas Bisnis</h5>
                                <p class="card-text">Manajemen, Akuntansi, Digital Business</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card news-card h-100">
                            <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&q=80&w=400&h=250" class="card-img-top" alt="Creative">
                            <div class="card-body">
                                <h5 class="card-title">Fakultas Industri Kreatif</h5>
                                <p class="card-text">Desain Komunikasi Visual, Animasi, Game Development</p>
                                <a href="#" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- News Section -->
    <section class="py-6">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap">
                <h2 class="mb-0">Pengumuman</h2>
                <a href="{{ route('root.allPengumuman') }}" class="btn btn-primary mt-2 mt-sm-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path>
                    </svg>
                    <span class="d-none d-sm-inline">Lihat Semua Pengumuman</span>
                    <span class="d-sm-none">Semua</span>
                </a>
            </div>
            <div class="row g-4">
                @if(isset($pengumuman) && count($pengumuman) > 0)
                    @foreach($pengumuman as $announcement)
                        <div class="col-12 col-sm-6 col-lg-6">
                            <div class="card news-card h-100">
                                @if($announcement->photo)
                                    <img src="{{ asset('storage/images/pengumuman/' . $announcement->photo) }}" class="card-img-top" alt="{{ $announcement->name }}" loading="lazy" decoding="async">
                                @else
                                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=1200&h=500" class="card-img-top" alt="{{ $announcement->name }}" loading="lazy" decoding="async">
                                @endif
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3 flex-wrap">
                                        <span class="badge bg-primary me-2 mb-1">{{ $announcement->kategori ? $announcement->kategori->name : 'Pengumuman' }}</span>
                                        <small class="text-muted">{{ $announcement->created_at->format('d M Y') }}</small>
                                    </div>
                                    <h3 class="card-title h4">{{ $announcement->name }}</h3>
                                    <p class="card-text">{{ Str::limit(strip_tags($announcement->content), 150) }}</p>
                                    <a href="{{ route('root.viewPengumuman', $announcement->slug) }}" class="btn btn-primary">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="text-center text-muted py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-info-circle mb-2" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            <div>Belum ada pengumuman terbaru</div>
                            <small>Pengumuman akan muncul di sini ketika tersedia</small>
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center justify-content-between mb-5 mt-6 flex-wrap">
                <h2 class="mb-0">Berita & Kegiatan</h2>
                <a href="{{ route('root.allBerita') }}" class="btn btn-success mt-2 mt-sm-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path>
                    </svg>
                    <span class="d-none d-sm-inline">Lihat Semua Berita</span>
                    <span class="d-sm-none">Semua</span>
                </a>
            </div>
            <div class="row g-4">
                @if(isset($berita) && count($berita) > 0)
                    @foreach($berita as $news)
                        <div class="col-12 col-sm-6 col-lg-6">
                            <div class="card news-card h-100">
                                @if($news->photo)
                                    <img src="{{ asset('storage/images/berita/' . $news->photo) }}" class="card-img-top" alt="{{ $news->name }}" loading="lazy" decoding="async">
                                @else
                                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=1200&h=500" class="card-img-top" alt="{{ $news->name }}" loading="lazy" decoding="async">
                                @endif
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3 flex-wrap">
                                        <span class="badge bg-success me-2 mb-1">{{ $news->kategori ? $news->kategori->name : 'Berita' }}</span>
                                        <small class="text-muted">{{ $news->created_at->format('d M Y') }}</small>
                                    </div>
                                    <h3 class="card-title h4">{{ $news->name }}</h3>
                                    <p class="card-text">{{ Str::limit(strip_tags($news->content), 150) }}</p>
                                    <a href="{{ route('root.viewBerita', $news->slug) }}" class="btn btn-success">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="text-center text-muted py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-info-circle mb-2" width="48" height="48" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            <div>Belum ada berita terbaru</div>
                            <small>Berita akan muncul di sini ketika tersedia</small>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-6">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap">
                <h2 class="mb-0">Galeri Kampus</h2>
                <a href="/gallery" class="btn btn-primary mt-2 mt-sm-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-photo" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M15 8h.01"></path>
                        <path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z"></path>
                        <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5"></path>
                        <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3"></path>
                    </svg>
                    <span class="d-none d-sm-inline">Lihat Semua Galeri</span>
                    <span class="d-sm-none">Galeri</span>
                </a>
            </div>
            @if(isset($gallery) && is_array($gallery) && count($gallery) > 0)
                <div class="gallery-slider">
                    <div class="gallery-track" id="galleryTrack">
                        @foreach($gallery as $item)
                            <div class="gallery-item">
                                <div class="card rounded-4 overflow-hidden news-card h-100">
                                    @if(isset($item['image']) && $item['image'])
                                        <img src="{{ asset('storage/images/galeri/' . $item['image']) }}" class="card-img-top" alt="{{ $item['title'] ?? 'Gallery Image' }}" style="height: 250px; object-fit: cover;" loading="lazy" decoding="async">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800&h=600" class="card-img-top" alt="{{ $item['title'] ?? 'Gallery Image' }}" style="height: 250px; object-fit: cover;" loading="lazy" decoding="async">
                                    @endif
                                    <div class="card-body">
                                        <h3 class="card-title h5">{{ $item['title'] ?? 'Gallery Title' }}</h3>
                                        <p class="text-muted">{{ Str::limit($item['description'] ?? 'Gallery Description', 100) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if(count($gallery) > 3)
                        <button type="button" class="gallery-nav prev" id="galleryPrev" aria-label="Galeri sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </button>
                        <button type="button" class="gallery-nav next" id="galleryNext" aria-label="Galeri berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </button>
                    @endif
                </div>
                
                @if(count($gallery) > 1)
                    <div class="gallery-dots" id="galleryDots">
                        @for($i = 0; $i < count($gallery); $i++)
                            <div class="gallery-dot {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}"></div>
                        @endfor
                    </div>
                @endif
            @else
                <div class="row g-4">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card rounded-4 overflow-hidden news-card h-100">
                            <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800&h=600" class="card-img-top" alt="Campus Life" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Kehidupan Kampus</h5>
                                <p class="text-muted">Suasana akademik yang mendukung</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card rounded-4 overflow-hidden news-card h-100">
                            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&q=80&w=800&h=600" class="card-img-top" alt="Library" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Perpustakaan Modern</h5>
                                <p class="text-muted">Pusat sumber daya pembelajaran</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card rounded-4 overflow-hidden news-card h-100">
                            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&q=80&w=800&h=600" class="card-img-top" alt="Laboratory" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">Laboratorium Canggih</h5>
                                <p class="text-muted">Fasilitas penelitian terkini</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-6">
        <div class="container">
            <h2 class="text-center mb-5">Frequently Asked Questions</h2>
            <div class="accordion" id="faqAccordion">
                @php
                    $faq = $webs->faq_section ? json_decode($webs->faq_section, true) : [
                        ['question' => 'Bagaimana cara mendaftar kuliah?', 'answer' => 'Pendaftaran dapat dilakukan secara online melalui website PMB kami. Ikuti langkah-langkah yang tersedia dan siapkan dokumen yang diperlukan.'],
                        ['question' => 'Apa saja program beasiswa yang tersedia?', 'answer' => 'Kami menyediakan berbagai program beasiswa, termasuk beasiswa akademik, beasiswa prestasi non-akademik, dan beasiswa kemitraan dengan industri.'],
                        ['question' => 'Bagaimana sistem perkuliahan hybrid?', 'answer' => 'Sistem perkuliahan hybrid menggabungkan pembelajaran tatap muka dan online, didukung platform digital yang memudahkan akses materi dan interaksi.']
                    ];
                @endphp
                
                @foreach($faq as $index => $item)
                    <div class="accordion-item rounded-4 mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} rounded-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $index + 1 }}">
                                {{ $item['question'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $index + 1 }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                {{ $item['answer'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-lg-start text-center">
                    <h2 class="mb-3">{{ $webs->cta_title ?? 'Siap Bergabung dengan Kami?' }}</h2>
                    <p class="text-white mb-0">{{ $webs->cta_subtitle ?? 'Daftar sekarang dan mulai perjalanan akademik Anda bersama kami.' }}</p>
                </div>
                <div class="col-lg-4 text-lg-end text-center mt-4 mt-lg-0">
                    <a href="{{ $webs->cta_button_link ?? route('pmb.registration.form') }}" class="btn btn-primary btn-lg">{{ $webs->cta_button_text ?? 'Daftar Sekarang' }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom-js')
    <!-- Load optimized JavaScript -->
    <script src="{{ asset('js/homepage-optimized.js') }}" defer></script>
@endsection
