<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    @PwaHead
    
    @php
        if (!isset($webs) || !$webs) {
            $webs = \App\Models\Pengaturan\WebSetting::getSettings();
        }
        // Set up SEO data
        $seoTitle = isset($seo_title) ? $seo_title : (isset($menus) ? $menus : (isset($pages) ? $pages : 'Beranda'));
        $seoDescription = isset($seo_description) ? $seo_description : null;
        $seoKeywords = isset($seo_keywords) ? $seo_keywords : null;
        $seoImage = isset($seo_image) ? $seo_image : null;
        
        // Configure SEO service
        if (isset($seo)) {
            $seo->setTitle($seoTitle);
            if ($seoDescription) $seo->setDescription($seoDescription);
            if ($seoKeywords) $seo->setKeywords($seoKeywords);
            if ($seoImage) $seo->setImage($seoImage);
        }
    @endphp
    
    <title>{{ isset($seo) ? $seo->getTitle() : ((isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : 'Beranda') . ' - ' . (isset($academy) ? $academy : config('app.name'))) }}</title>
    
    @if(isset($seo))
        {!! $seo->generateMetaTags() !!}
        {!! $seo->generateStructuredData() !!}
    @else
        <meta name="description" content="Ma'had Aly Ma'al Amin - Perguruan Tinggi Islam yang menyelenggarakan pendidikan berkualitas dengan nilai-nilai keislaman.">
        <meta name="keywords" content="Ma'had Aly Ma'al Amin, perguruan tinggi islam, pendidikan islam, kuliah islam, universitas islam">
        <meta name="author" content="{{ config('app.name') }}">
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <meta name="googlebot" content="index, follow">
        
        <meta property="og:title" content="{{ (isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : 'Beranda') . ' - ' . config('app.name') }}">
        <meta property="og:description" content="Ma'had Aly Ma'al Amin - Perguruan Tinggi Islam yang menyelenggarakan pendidikan berkualitas dengan nilai-nilai keislaman.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:locale" content="id_ID">
        
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ (isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : 'Beranda') . ' - ' . config('app.name') }}">
        <meta name="twitter:description" content="Ma'had Aly Ma'al Amin - Perguruan Tinggi Islam yang menyelenggarakan pendidikan berkualitas dengan nilai-nilai keislaman.">
        
        <meta name="theme-color" content="#0d9488">
        <meta name="msapplication-TileColor" content="#0d9488">
        
        <link rel="canonical" href="{{ url()->current() }}">
        
        <!-- Default Structured Data -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "EducationalOrganization",
            "name": "Ma'had Aly Ma'al Amin",
            "url": "{{ config('app.url', 'https://maalamin.ac.id') }}",
            "description": "Ma'had Aly Ma'al Amin - Perguruan Tinggi Islam yang menyelenggarakan pendidikan berkualitas dengan nilai-nilai keislaman.",
            "address": {
                "@type": "PostalAddress",
                "addressCountry": "ID",
                "addressLocality": "Indonesia"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "customer service",
                "url": "{{ config('app.url', 'https://maalamin.ac.id') }}/kontak"
            },
            "sameAs": [
                "https://www.facebook.com/maalamin",
                "https://www.instagram.com/maalamin",
                "https://www.youtube.com/maalamin"
            ]
        }
        </script>
    @endif
    <!-- Dynamic Favicon from Web Settings -->
    @if(isset($webs) && $webs->school_logo)
        <link rel="icon" type="image/png" href="{{ $webs->school_logo }}">
        <link rel="shortcut icon" type="image/png" href="{{ $webs->school_logo }}">
        <link rel="apple-touch-icon" href="{{ $webs->school_logo }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.ico') }}">
    @endif
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="{{ asset('dashboard') }}/dist/css/tabler.min.css" rel="stylesheet" />
    <!-- END GLOBAL MANDATORY STYLES -->
    @yield('custom-css')
    @yield('hero-preload')
    <!-- BEGIN PLUGINS STYLES -->
    <link href="{{ asset('dashboard') }}/dist/css/tabler-themes.min.css" rel="stylesheet" />
    <!-- END PLUGINS STYLES -->

    <style>
        /* Fix Tabler root scrollbar offset gap */
        @media (min-width: 992px) {
            :root,
            :host,
            html {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
        }

        /* Enhanced Teal Theme Integration */
        :root {
            /* Teal color palette */
            --teal-50: #f0fdfa;
            --teal-100: #ccfbf1;
            --teal-200: #99f6e4;
            --teal-300: #5eead4;
            --teal-400: #2dd4bf;
            --teal-500: #14b8a6;
            --teal-600: #0d9488;
            --teal-700: #0f766e;
            --teal-800: #115e59;
            --teal-900: #134e4a;
            --teal-950: #042f2e;
        }

        /* Override default Tabler primary colors with accessible high-contrast teal (>= 4.5:1) */
        :root {
            --tblr-primary: #0f766e;
            --tblr-primary-rgb: 15, 118, 110;
            --tblr-primary-fg: #ffffff;
        }

        [data-bs-theme="dark"] {
            --tblr-primary: #2dd4bf;
            --tblr-primary-rgb: 45, 212, 191;
            --tblr-primary-fg: #042f2e;
        }

        /* Enhanced Chat Button Styles with Teal Theme */
        .chat-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--tblr-primary), #14b8a6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(var(--tblr-primary-rgb), 0.3);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            z-index: 1000;
        }

        .chat-button svg {
            color: #fff;
            width: 28px;
            height: 28px;
        }

        .chat-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(var(--tblr-primary-rgb), 0.4);
        }

        [data-bs-theme="dark"] .chat-button:hover {
            box-shadow: 0 6px 16px rgba(var(--tblr-primary-rgb), 0.5);
        }

        /* Enhanced Chat Popup Styles */
        .chat-popup {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 350px;
            background: var(--tblr-bg-surface);
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 1000;
            backdrop-filter: blur(10px);
            border: 1px solid var(--tblr-border-color);
            overflow: hidden;
            transition: transform 0.3s ease, opacity 0.3s ease, box-shadow 0.3s ease;
        }

        [data-bs-theme="dark"] .chat-popup {
            background: var(--tblr-bg-surface);
            border-color: var(--tblr-border-color);
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
        }

        .chat-popup.show {
            display: block;
            animation: slideUp 0.3s ease forwards;
        }

        .chat-popup-header {
            padding: 20px;
            border-bottom: 1px solid var(--tblr-border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(var(--tblr-primary-rgb), 0.1), rgba(var(--tblr-primary-rgb), 0.05));
        }

        .chat-popup-body {
            padding: 20px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced Navbar Styles */
        .navbar {
            border-radius: 0 !important;
        }

        /* Enhanced Theme Toggle Buttons */
        .nav-link[title*="dark"], .nav-link[title*="light"] {
            transition: background-color 0.2s ease, transform 0.2s ease;
            border-radius: 8px;
        }

        .nav-link[title*="dark"]:hover, .nav-link[title*="light"]:hover {
            background: rgba(var(--tblr-primary-rgb), 0.1);
            transform: scale(1.08);
        }

        /* Enhanced Dropdown Styles */
        .dropdown-menu {
            border: 1px solid var(--tblr-border-color);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        [data-bs-theme="dark"] .dropdown-menu {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        /* Targeted smooth transitions for interactive elements (drastically improves INP) */
        a, button, .btn, .nav-link, .card {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }

        /* Sticky Top Bar for Mainpage */
        header.navbar {
            position: sticky !important;
            top: 0 !important;
            z-index: 1030 !important;
            background-color: var(--tblr-navbar-bg, var(--tblr-bg-surface)) !important;
            box-shadow: 0 1px 4px 0 rgba(0, 0, 0, 0.15);
        }
        @media (max-width: 767.98px) {
            header.navbar .container-xl {
                position: relative !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
            }
            header.navbar .navbar-brand {
                position: absolute !important;
                left: 50% !important;
                top: 50% !important;
                transform: translate(-50%, -50%) !important;
                margin: 0 !important;
                padding: 0 !important;
                z-index: 1 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                text-align: center !important;
            }
            header.navbar .navbar-brand a {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            header.navbar .navbar-brand img {
                max-height: 34px !important;
                max-width: 140px !important;
                height: 34px !important;
                width: auto !important;
                object-fit: contain !important;
            }
            header.navbar .navbar-toggler {
                position: relative !important;
                z-index: 2 !important;
            }
            header.navbar .navbar-nav.flex-row {
                position: relative !important;
                z-index: 2 !important;
            }
            header.navbar .navbar-collapse {
                max-height: calc(100vh - 65px);
                overflow-y: auto;
            }
            .chat-button {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
            }
            .chat-button svg {
                width: 24px;
                height: 24px;
            }
        }
        .settings,
        #offcanvasSettings {
            display: none !important;
        }
    </style>

    <!-- BEGIN CUSTOM FONT (Non render-blocking) -->
    <link rel="preconnect" href="https://rsms.me" crossorigin>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://rsms.me/inter/inter.css"></noscript>
    <!-- END CUSTOM FONT -->
</head>

<body>
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="{{ asset('dashboard') }}/dist/js/tabler-theme.min.js"></script>
    <!-- END GLOBAL THEME SCRIPT -->
    <div class="page">
        <!-- BEGIN NAVBAR  -->
        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">
                <!-- BEGIN NAVBAR TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- END NAVBAR TOGGLER -->
                <!-- BEGIN NAVBAR LOGO -->
                <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="{{ route('root.home-index') }}" aria-label="{{ $webs->school_name ?? 'Beranda' }}">
                        <img src="{{ $webs->school_logo_hori }}" style="max-height: 32px; max-width: 200px; height: auto; width: auto; object-fit: contain;" width="200" height="32" alt="{{ $webs->school_name ?? 'Logo Kampus' }}">
                    </a>
                </div>
                <!-- END NAVBAR LOGO -->
                <div class="navbar-nav flex-row order-md-last align-items-center">
                    <div class="nav-item me-1">
                        <a href="?theme=dark" class="nav-link px-1 hide-theme-dark" title="Enable dark mode" aria-label="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/moon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                            </svg>
                        </a>
                        <a href="?theme=light" class="nav-link px-1 hide-theme-light" title="Enable light mode" aria-label="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/sun -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                            </svg>
                        </a>
                    </div>
                    @if(isset($user) && $user)
                        @include('core-themes.components.notification-dropdown')
                    @endif
                    <div class="nav-item dropdown d-none d-md-flex me-3">
                            <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show app menu" data-bs-auto-close="outside" aria-expanded="false">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/apps -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                    <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M14 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                                    <path d="M14 7l6 0" />
                                    <path d="M17 4l0 6" />
                                </svg>
                            </a>
                            <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title">Aplikasi Kampus</div>
                                        <div class="card-actions btn-actions">
                                            <a href="#" class="btn-action" aria-label="Pengaturan aplikasi kampus">
                                                <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body scroll-y p-2" style="max-height: 50vh">
                                        <div class="row g-0">
                                            <div class="col-4">
                                                <a href="/siakad" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-school w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                                        <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                                    </svg>
                                                    <span class="h5">SIAKAD</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#" onclick="showDevelopmentMessage(); return false;" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-laptop w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 19l18 0" />
                                                        <path d="M5 6m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z" />
                                                    </svg>
                                                    <span class="h5">E-Learning</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#" onclick="showDevelopmentMessage(); return false;" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-books w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M5 4m0 1a1 1 0 0 1 1 -1h2a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1z" />
                                                        <path d="M9 4m0 1a1 1 0 0 1 1 -1h2a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1z" />
                                                        <path d="M5 8h4" />
                                                        <path d="M9 16h4" />
                                                        <path d="M13.803 4.56l2.184 -.53c.562 -.135 1.133 .19 1.282 .732l3.695 13.418a1.02 1.02 0 0 1 -.634 1.219l-.133 .041l-2.184 .53c-.562 .135 -1.133 -.19 -1.282 -.732l-3.695 -13.418a1.02 1.02 0 0 1 .634 -1.219l.133 -.041z" />
                                                        <path d="M14 9l4 -1" />
                                                        <path d="M16 16l3.923 -.98" />
                                                    </svg>
                                                    <span class="h5">Perpustakaan</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#" onclick="showDevelopmentMessage(); return false;" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-test-pipe w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 8.04l-12.122 12.124a2.857 2.857 0 1 1 -4.041 -4.04l12.122 -12.124" />
                                                        <path d="M7 13h8" />
                                                        <path d="M19 15l1.5 1.6a2 2 0 1 1 -3 0l1.5 -1.6z" />
                                                        <path d="M15 3l6 6" />
                                                    </svg>
                                                    <span class="h5">Laboratorium</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#" onclick="showDevelopmentMessage(); return false;" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                    </svg>
                                                    <span class="h5">Kemahasiswaan</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#" onclick="showDevelopmentMessage(); return false;" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-wallet w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                                        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                                    </svg>
                                                    <span class="h5">Keuangan</span>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @if(isset($user) && $user)

                    <div class="nav-item dropdown">

                        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-label="Open user menu">

                            <span class="avatar avatar-sm" style="background-image: url({{ $user->photo ?? asset('storage/images/profile/default.jpg') }})">

                            </span>

                            <div class="d-none d-xl-block ps-2">

                                <div>{{ $user->name }}</div>

                                <div class="mt-1 small text-secondary">{{ $user->type ?? 'User' }}</div>

                            </div>

                        </a>

                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

                            @php
                                $prefix = $spref;
                                // Keep camaba prefix as is, don't change to mahasiswa
                            @endphp

                            <a href="{{ route($prefix.'profile-render') }}" class="dropdown-item">

                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">

                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />

                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />

                                </svg>
                                Profil
                            </a>
                            <a href="#" class="dropdown-item"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                    <path d="M9 12h12l-3 -3" />
                                    <path d="M18 15l3 -3" />
                                </svg>
                                Keluar
                            </a>

                            <form id="logout-form" action="{{ route('auth.handle-logout') }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="nav-item">
                        <a href="{{ route('auth.render-signin') }}" class="nav-link d-flex lh-1 p-0 px-2">
                            <span class="avatar avatar-sm" style="background-image: url({{ asset('storage/images/profile/default.jpg') }})">
                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div>Login</div>
                                <div class="mt-1 small text-secondary">Masuk ke Akun</div>
                            </div>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </header>
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <div class="row flex-column flex-md-row flex-fill align-items-center">
                            <div class="col">
                                <!-- BEGIN NAVBAR MENU -->
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('root.home-index') }}">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Beranda</span>
                                        </a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#navbar-akademik" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                                    <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Akademik</span>
                                        </a>
                                        <div class="dropdown-menu">
                                            <div class="dropdown-menu-columns">
                                                <div class="dropdown-menu-column">
                                                    <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Program Studi</a>
                                                    <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Kalender Akademik</a>
                                                    <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Jadwal Kuliah</a>
                                                    <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Silabus</a>
                                                    <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">E-Learning</a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#navbar-kemahasiswaan" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Kemahasiswaan</span>
                                        </a>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Organisasi Mahasantri</a>
                                            <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Beasiswa</a>
                                            <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Prestasi Mahasantri</a>
                                            <a class="dropdown-item" href="#" onclick="showDevelopmentMessage(); return false;">Alumni</a>
                                        </div>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#navbar-institusi" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M3 21h18" />
                                                    <path d="M19 21v-4" />
                                                    <path d="M19 17a2 2 0 0 0 2 -2v-2a2 2 0 1 0 -4 0v2a2 2 0 0 0 2 2z" />
                                                    <path d="M14 21v-14a3 3 0 0 0 -3 -3h-4a3 3 0 0 0 -3 3v14" />
                                                    <path d="M9 17v4" />
                                                    <path d="M8 13h2" />
                                                    <path d="M8 9h2" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Institusi</span>
                                        </a>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('root.institution.infinite-scroll') }}#profile">Profil</a>
                                            <a class="dropdown-item" href="{{ route('root.institution.infinite-scroll') }}#vision-mission">Visi & Misi</a>
                                            <a class="dropdown-item" href="{{ route('root.institution.infinite-scroll') }}#structure">Struktur Organisasi</a>
                                            <a class="dropdown-item" href="{{ route('root.institution.infinite-scroll') }}#facilities">Fasilitas</a>
                                            <a class="dropdown-item" href="{{ route('root.institution.infinite-scroll') }}#gallery">Galeri</a>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="/kontak">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                    <path d="M3 7l9 6l9 -6" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Kontak</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('pmb.registration.form') }}">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                    <path d="M9 9l1 0" />
                                                    <path d="M9 13l6 0" />
                                                    <path d="M9 17l6 0" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Pendaftaran</span>
                                        </a>
                                    </li>
                                </ul>
                                <!-- END NAVBAR MENU -->
                            </div>
                            <div class="col col-md-auto">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <!-- <a class="nav-link" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSettings"> -->
                                            <!-- <span class="badge badge-sm bg-red text-red-fg">New</span>
                                            <span class="nav-link-icon d-md-none d-lg-inline-block"> -->
                                                <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                                                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title"> Settings </span> -->
                                        <!-- </a> -->
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- END NAVBAR  -->

        <!-- Floating Announcement Overlay Popup -->
        @php
            $floatingAnnouncement = \Illuminate\Support\Facades\Cache::remember('floating_announcement_active', 300, function () {
                try {
                    $today = \Carbon\Carbon::today()->toDateString();
                    return \App\Models\Publikasi\Pengumuman::where('status', 'Publish')
                        ->where(function($q) use ($today) {
                            $q->where(function($sub) use ($today) {
                                $sub->whereNotNull('popup_until')
                                    ->where('popup_until', '>=', $today);
                            })->orWhere(function($sub) {
                                $sub->whereNull('popup_until')
                                    ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7));
                            });
                        })
                        ->latest()
                        ->first();
                } catch (\Throwable $e) {
                    try {
                        return \App\Models\Publikasi\Pengumuman::where('status', 'Publish')
                            ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7))
                            ->latest()
                            ->first();
                    } catch (\Throwable $ex) {
                        return null;
                    }
                }
            });
        @endphp

        @if($floatingAnnouncement)
        <style>
        .floating-lowerthird-banner {
            position: fixed;
            top: 118px;
            left: 50%;
            transform: translateX(-50%) translateY(-140%);
            z-index: 1025;
            width: calc(100% - 32px);
            max-width: 1060px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(59, 130, 246, 0.35);
            border-radius: 12px;
            box-shadow: 0 16px 36px -4px rgba(0, 0, 0, 0.65), 0 0 20px rgba(59, 130, 246, 0.15);
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
            color: #ffffff;
        }
        .floating-lowerthird-banner.banner-visible {
            transform: translateX(-50%) translateY(0);
        }
        .floating-lowerthird-banner.banner-hidden {
            transform: translateX(-50%) translateY(-140%);
            opacity: 0;
        }
        .lowerthird-ticker-track {
            display: flex;
            align-items: center;
            overflow: hidden;
            white-space: nowrap;
            mask-image: linear-gradient(to right, transparent, black 15px, black calc(100% - 15px), transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 15px, black calc(100% - 15px), transparent);
        }
        .lowerthird-ticker-text {
            display: inline-block;
            white-space: nowrap;
            will-change: transform;
            animation: lowerthird-marquee 18s linear infinite;
        }
        .lowerthird-ticker-track:hover .lowerthird-ticker-text,
        .lowerthird-ticker-track:active .lowerthird-ticker-text {
            animation-play-state: paused;
        }
        @keyframes lowerthird-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @media (max-width: 991.98px) {
            .floating-lowerthird-banner {
                top: 60px;
                width: calc(100% - 16px);
            }
            .lowerthird-badge-label {
                display: none;
            }
        }
        </style>

        <div id="floating-announcement-banner" class="floating-lowerthird-banner" style="display: none;">
            <div class="d-flex align-items-center justify-content-between p-2 px-3 gap-3">
                <!-- Badge Label -->
                <div class="col-auto d-flex align-items-center gap-2">
                    <span class="badge bg-red text-white fw-bold px-2 py-1 text-uppercase d-flex align-items-center gap-1 shadow-sm" style="font-size: 11px; letter-spacing: 0.5px; border-radius: 6px; white-space: nowrap;">
                        <span class="status-dot status-dot-animated bg-white" style="width: 6px; height: 6px;"></span>
                        <span class="lowerthird-badge-label">PENGUMUMAN PENTING</span>
                        <span class="d-md-none">INFO</span>
                    </span>
                </div>

                <!-- Running Ticker Content -->
                <div class="col lowerthird-ticker-track" style="min-width: 0;">
                    @php
                        $cleanText = Str::limit(strip_tags($floatingAnnouncement->content), 200);
                    @endphp
                    <div class="lowerthird-ticker-text text-light small" style="font-size: 13px;">
                        <span class="fw-bold text-white me-2">📢 {{ $floatingAnnouncement->name }}</span>
                        <span class="text-white-50 me-4">{{ $cleanText }}</span>
                        <span class="mx-3 text-primary">•</span>
                        <span class="fw-bold text-white me-2">📢 {{ $floatingAnnouncement->name }}</span>
                        <span class="text-white-50 me-4">{{ $cleanText }}</span>
                        <span class="mx-3 text-primary">•</span>
                    </div>
                </div>

                <!-- Action Button & Close -->
                <div class="col-auto d-flex align-items-center gap-2" style="white-space: nowrap;">
                    <a href="{{ route('root.viewPengumuman', $floatingAnnouncement->slug) }}" class="btn btn-sm btn-primary py-1 px-3 fw-medium d-flex align-items-center gap-1" style="font-size: 12px; border-radius: 6px; box-shadow: 0 2px 6px rgba(32, 107, 196, 0.4);">
                        <span>Baca</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-inline"><path d="M5 12l14 0"></path><path d="M13 18l6 -6"></path><path d="M13 6l6 6"></path></svg>
                    </a>
                    <button type="button" class="btn btn-icon btn-sm btn-ghost-light text-white rounded-circle ms-1" id="btn-close-floating-announcement" aria-label="Close" title="Tutup Pop-up" style="width: 26px; height: 26px; padding: 0; display: flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, 0.1); border: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Progress Countdown Line -->
            <div class="progress" style="height: 2.5px; background: rgba(255, 255, 255, 0.08);">
                <div id="floating-announcement-progress" class="progress-bar bg-primary" style="width: 100%; transition: width 38s linear;"></div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const annId = "{{ $floatingAnnouncement->id }}";
            const dismissedKey = 'dismissed_announcement_' + annId;
            const banner = document.getElementById('floating-announcement-banner');
            const closeBtn = document.getElementById('btn-close-floating-announcement');
            const progressBar = document.getElementById('floating-announcement-progress');

            if (sessionStorage.getItem(dismissedKey)) {
                return;
            }

            setTimeout(function() {
                if (!banner) return;
                banner.style.display = 'block';
                requestAnimationFrame(function() {
                    banner.classList.add('banner-visible');
                });
                
                setTimeout(function() {
                    if (progressBar) progressBar.style.width = '0%';
                }, 100);

                var autoCloseTimer = setTimeout(function() {
                    closeBanner();
                }, 38000); // 38 seconds: allows 2 full loop cycles + 2s grace buffer

                if (closeBtn) {
                    closeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        clearTimeout(autoCloseTimer);
                        sessionStorage.setItem(dismissedKey, '1');
                        closeBanner();
                    });
                }

                banner.addEventListener('mouseenter', function() {
                    clearTimeout(autoCloseTimer);
                    if (progressBar) progressBar.style.transition = 'none';
                });

                banner.addEventListener('touchstart', function() {
                    clearTimeout(autoCloseTimer);
                    if (progressBar) progressBar.style.transition = 'none';
                }, { passive: true });
            }, 600);

            function closeBanner() {
                if (!banner) return;
                banner.classList.remove('banner-visible');
                banner.classList.add('banner-hidden');
                setTimeout(function() { banner.remove(); }, 400);
            }
        });
        </script>
        @endif

        <div class="page-wrapper">
            <!-- BEGIN PAGE HEADER -->
            <!-- END PAGE HEADER -->
            <!-- BEGIN PAGE BODY -->
            <main class="page-body">
                <div class="container-xl my-auto">
                    @include('core-themes.components.alerts')
                    @yield('content')
                    @include('sweetalert::alert')
                </div>
            </main>

        </div>
    </div>
    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ asset('dashboard') }}/dist/js/tabler.min.js?1747482943" defer></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    @yield('custom-js')
    <script>
        document.documentElement.setAttribute("data-bs-theme-primary", "teal");
        window.localStorage.setItem("tabler-theme-primary", "teal");

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.hide-theme-dark').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                    localStorage.setItem('tabler-theme', 'dark');
                });
            });
            document.querySelectorAll('.hide-theme-light').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.documentElement.setAttribute('data-bs-theme', 'light');
                    localStorage.setItem('tabler-theme', 'light');
                });
            });
        });
    </script>

    <!-- BEGIN FLOATING CHAT BUTTON -->
    <button type="button" class="chat-button border-0" onclick="toggleChatPopup()" aria-label="Hubungi kami via WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-message" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M8 9h8"></path>
            <path d="M8 13h6"></path>
            <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z"></path>
        </svg>
    </button>
    <div class="chat-popup" id="chatPopup">
        <div class="chat-popup-header">
            <h4 class="m-0">Hubungi Kami</h4>
            <button type="button" class="btn-close" onclick="toggleChatPopup()" aria-label="Tutup popup chat"></button>
        </div>
        <div class="chat-popup-body">
            <form id="whatsappForm" onsubmit="sendWhatsApp(event)">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="tel" class="form-control" id="whatsapp" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pesan</label>
                    <textarea class="form-control" id="message" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-whatsapp" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"></path>
                        <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1"></path>
                    </svg>
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>

    <!-- BEGIN FOOTER -->
    <footer class="footer footer-transparent pt-5 mt-auto border-top">
        <div class="container pb-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="h4 mb-4">{{ $webs->school_name }}</h3>
                    <p class="text-muted">{{ $webs->school_desc }}</p>
                    <div class="social-links mt-4 d-flex gap-2">
                        <a href="#" class="btn btn-icon btn-sm btn-ghost-secondary rounded-circle" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-facebook" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" aria-hidden="true">
                                <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
                            </svg>
                        </a>
                        <a href="#" class="btn btn-icon btn-sm btn-ghost-secondary rounded-circle" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-instagram" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" aria-hidden="true">
                                <path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" />
                                <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                <path d="M16.5 7.5l0 .01" />
                            </svg>
                        </a>
                        <a href="#" class="btn btn-icon btn-sm btn-ghost-secondary rounded-circle" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-youtube" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" aria-hidden="true">
                                <path d="M3 5m0 4a4 4 0 0 1 4 -4h10a4 4 0 0 1 4 4v6a4 4 0 0 1 -4 4h-10a4 4 0 0 1 -4 -4z" />
                                <path d="M10 9l5 3l-5 3z" />
                            </svg>
                        </a>
                        <a href="#" class="btn btn-icon btn-sm btn-ghost-secondary rounded-circle" aria-label="X">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" aria-hidden="true">
                                <path d="M4 4l11.733 16h4.267l-11.733 -16z" />
                                <path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <h4 class="h5 mb-4">Link Cepat</h4>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Tentang Kami</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Program Studi</a></li>
                                        <li class="mb-2"><a href="{{ route('pmb.registration.form') }}" class="link-secondary">Pendaftaran</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Beasiswa</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Kalender Akademik</a></li>
                                    </ul>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <h4 class="h5 mb-4">Mahasantri</h4>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><a href="/siakad" class="link-secondary">SIAKAD</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">E-Learning</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Perpustakaan</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Laboratorium</a></li>
                                        <li class="mb-2"><a href="#" onclick="showDevelopmentMessage(); return false;" class="link-secondary">Kemahasiswaan</a></li>
                                    </ul>
                </div>
                <div class="col-lg-4">
                    <h4 class="h5 mb-4">Kontak</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-map-pin" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"></path>
                                <path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"></path>
                            </svg>
                            <span class="text-muted">{{ $webs->school_address }}</span>
                        </li>
                        <li class="mb-3 d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"></path>
                            </svg>
                            <span class="text-muted">{{ $webs->school_phone }}</span>
                        </li>
                        <li class="mb-3 d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"></path>
                                <path d="M3 7l9 6l9 -6"></path>
                            </svg>
                            <span class="text-muted">{{ $webs->school_email }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="border-top">
            <div class="container py-4">
                <div class="row align-items-center">
                    <div class="col-lg-8 text-lg-start text-center">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item">Copyright © {{ \Carbon\Carbon::now()->translatedFormat('F Y') }} <a href="." class="link-secondary">{{ $webs->school_apps }} - {{ $webs->school_name }} </a>. All rights reserved.</li>
                            <li class="list-inline-item"><a href="#" class="link-secondary">Kebijakan Privasi</a></li>
                            <li class="list-inline-item"><a href="#" class="link-secondary">Syarat & Ketentuan</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end text-center">
                        <img src="{{ $webs->school_logo_hori }}" style="max-width: 200px; height: 32px; width: auto; object-fit: contain;" loading="lazy" decoding="async" alt="{{ $webs->school_name ?? 'Logo' }}" class="h-8">
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- END FOOTER -->

    @RegisterServiceWorkerScript

    <script>
        function toggleChatPopup() {
            const popup = document.getElementById('chatPopup');
            popup.classList.toggle('show');
        }

        function sendWhatsApp(event) {
            event.preventDefault();
            const name = document.getElementById('name').value;
            const whatsapp = document.getElementById('whatsapp').value;
            const message = document.getElementById('message').value;

            // Format pesan
            const formattedMessage = `Halo, saya ${name}\n\n${message}`;

            // Buat URL WhatsApp dengan nomor dan pesan
            const whatsappUrl = `https://wa.me/${whatsapp}?text=${encodeURIComponent(formattedMessage)}`;

            // Buka WhatsApp di tab baru
            window.open(whatsappUrl, '_blank');

            // Reset form
            event.target.reset();
            toggleChatPopup();
        }

        function showDevelopmentMessage() {
            // Check if SweetAlert is available
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'info',
                    title: 'Fitur Sedang Dalam Pengembangan',
                    text: 'Maaf, fitur ini sedang dalam tahap pengembangan dan akan segera tersedia.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0d9488'
                });
            } else {
                // Fallback to native alert if SweetAlert is not available
                alert('Fitur sedang dalam pengembangan.\n\nMaaf, fitur ini sedang dalam tahap pengembangan dan akan segera tersedia.');
            }
        }
    </script>

</body>

</html>
