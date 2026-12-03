<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @PwaHead

    @php
        if (!isset($webs) || !$webs) {
            $webs = \App\Models\Pengaturan\WebSetting::getSettings();
        }
        // Set up SEO data for backpage
        $seoTitle = isset($seo_title) ? $seo_title : (isset($menus) ? $menus : (isset($pages) ? $pages : 'Dashboard'));
        $seoDescription = isset($seo_description) ? $seo_description : 'Sistem Informasi Akademik Ma\'had Aly Ma\'al Amin';
        $seoKeywords = isset($seo_keywords) ? $seo_keywords : 'SIAKAD, Ma\'had Aly Ma\'al Amin, sistem akademik';
        
        // Configure SEO service if available
        if (isset($seo)) {
            $seo->setTitle($seoTitle);
            $seo->setDescription($seoDescription);
            $seo->setKeywords($seoKeywords);
        }
    @endphp
    
    <title>{{ isset($seo) ? $seo->getTitle() : ((isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : 'Dashboard') . ' - ' . config('app.name')) }}</title>
    
    @if(isset($seo))
        {!! $seo->generateMetaTags() !!}
    @else
        <meta name="description" content="Sistem Informasi Akademik Ma'had Aly Ma'al Amin">
        <meta name="keywords" content="SIAKAD, Ma'had Aly Ma'al Amin, sistem akademik">
        <meta name="author" content="{{ config('app.name') }}">
        
        <meta property="og:title" content="{{ (isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : 'Dashboard') . ' - ' . config('app.name') }}">
        <meta property="og:description" content="Sistem Informasi Akademik Ma'had Aly Ma'al Amin">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    <!-- CDN Preconnect & DNS-Prefetch for Fast Handshakes -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="{{ asset('dashboard') }}/dist/css/tabler.min.css?1747482948" rel="stylesheet" />
    <link href="{{ asset('dashboard') }}/dist/css/tabler-payments.min.css?1747482948" rel="stylesheet" />
    <link href="{{ asset('dashboard') }}/dist/css/tabler-vendors.min.css?1747482948" rel="stylesheet" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css">
    </noscript>
    @yield('custom-css')
    <style>
        .form-label,
        .form-control {
            margin-top: 0 !important;
        }

        /* Sticky Top Bar (Desktop & Mobile) */
        @media (min-width: 992px) {
            :root,
            :host,
            html {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            aside.navbar-vertical {
                overflow-y: auto !important;
                scrollbar-width: thin !important;
                scrollbar-color: rgba(255, 255, 255, 0.15) transparent !important;
            }

            aside.navbar-vertical::-webkit-scrollbar {
                width: 5px !important;
            }

            aside.navbar-vertical::-webkit-scrollbar-track {
                background: transparent !important;
            }

            aside.navbar-vertical::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.15) !important;
                border-radius: 4px !important;
            }

            aside.navbar-vertical::-webkit-scrollbar-thumb:hover {
                background: rgba(255, 255, 255, 0.3) !important;
            }

            header.navbar.d-lg-flex {
                position: sticky !important;
                top: 0 !important;
                z-index: 1030 !important;
                background-color: var(--tblr-navbar-bg, var(--tblr-bg-surface)) !important;
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            }
        }

        @media (max-width: 991.98px) {
            aside.navbar-vertical {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                height: 60px !important;
                min-height: 60px !important;
                z-index: 1040 !important;
                background-color: #182433 !important;
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2) !important;
                border: none !important;
                margin: 0 !important;
                overflow: visible !important;
            }
            .page-wrapper {
                padding-top: 60px !important;
            }
            aside.navbar-vertical > .container-fluid {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
                min-height: 60px !important;
                height: 60px !important;
                padding: 0 12px !important;
                position: relative !important;
                background-color: #182433 !important;
            }
            aside.navbar-vertical .navbar-toggler {
                position: relative !important;
                z-index: 2 !important;
                padding: 6px !important;
                width: 36px !important;
                height: 36px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 8px !important;
                margin: 0 !important;
                border: 1px solid rgba(255, 255, 255, 0.15) !important;
                color: #ffffff !important;
            }
            aside.navbar-vertical .navbar-toggler-icon {
                filter: brightness(100) !important;
            }
            aside.navbar-vertical .navbar-brand {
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
            }
            aside.navbar-vertical .navbar-brand a {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            aside.navbar-vertical .navbar-brand img {
                max-height: 40px !important;
                max-width: 140px !important;
                height: 40px !important;
                width: auto !important;
                object-fit: contain !important;
            }
            aside.navbar-vertical .navbar-nav.d-lg-none {
                position: relative !important;
                z-index: 2 !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 6px !important;
                margin: 0 !important;
            }
            aside.navbar-vertical .navbar-nav.d-lg-none .nav-item {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                margin: 0 !important;
            }
            aside.navbar-vertical .navbar-nav.d-lg-none .nav-link {
                align-items: center !important;
                justify-content: center !important;
                width: 34px !important;
                height: 34px !important;
                padding: 0 !important;
                border-radius: 8px !important;
                color: #ffffff !important;
            }
            /* Toggle visibility: exactly one icon at a time */
            html[data-bs-theme="dark"] .mobile-theme-btn-dark {
                display: none !important;
            }
            html[data-bs-theme="dark"] .mobile-theme-btn-light {
                display: flex !important;
            }
            html:not([data-bs-theme="dark"]) .mobile-theme-btn-light {
                display: none !important;
            }
            html:not([data-bs-theme="dark"]) .mobile-theme-btn-dark {
                display: flex !important;
            }
            aside.navbar-vertical .navbar-nav.d-lg-none .nav-link:not(.mobile-theme-btn-dark):not(.mobile-theme-btn-light) {
                display: flex !important;
            }
            aside.navbar-vertical .navbar-nav.d-lg-none .avatar {
                width: 32px !important;
                height: 32px !important;
            }

            /* Remove Tabler default inset border lines and shadows on mobile */
            aside.navbar-vertical,
            aside.navbar-vertical.navbar-expand-lg,
            aside.navbar-vertical > .container-fluid {
                box-shadow: none !important;
                border: none !important;
            }

            /* Mobile Dropdown Menu Container (SOLID dark, TIDAK TEMBUS, CLEAN NO LINES) */
            aside.navbar-vertical .navbar-collapse,
            aside.navbar-vertical .collapsing {
                position: absolute !important;
                top: 60px !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                background-color: #182433 !important;
                border: none !important;
                border-top: none !important;
                box-shadow: 0 16px 28px rgba(0, 0, 0, 0.45) !important;
                border-bottom-left-radius: 12px !important;
                border-bottom-right-radius: 12px !important;
            }

            aside.navbar-vertical .navbar-collapse {
                max-height: calc(100vh - 65px) !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                -webkit-overflow-scrolling: touch !important;
                padding: 0.75rem 1rem 1.75rem 1rem !important;
                scrollbar-width: thin !important;
                scrollbar-color: rgba(255, 255, 255, 0.18) transparent !important;
            }

            /* Sleek modern scrollbar */
            aside.navbar-vertical .navbar-collapse::-webkit-scrollbar {
                width: 4px !important;
            }
            aside.navbar-vertical .navbar-collapse::-webkit-scrollbar-track {
                background: transparent !important;
                border: none !important;
            }
            aside.navbar-vertical .navbar-collapse::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.18) !important;
                border-radius: 10px !important;
            }

            /* Fast, snappy hardware-accelerated animation without frame drops */
            aside.navbar-vertical .collapsing {
                transition: height 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
                will-change: height;
                overflow: hidden !important;
            }

            aside.navbar-vertical .navbar-collapse .nav-link {
                color: rgba(255, 255, 255, 0.85) !important;
                border-radius: 8px !important;
                padding: 0.625rem 0.875rem !important;
                margin: 2px 0 !important;
                border: none !important;
                transition: background-color 0.15s ease, color 0.15s ease !important;
            }
            aside.navbar-vertical .navbar-collapse .nav-link:hover {
                color: #ffffff !important;
                background: rgba(255, 255, 255, 0.07) !important;
            }
            aside.navbar-vertical .navbar-collapse .nav-link.active {
                color: #ffffff !important;
                background: rgba(32, 107, 196, 0.4) !important;
                font-weight: 500 !important;
            }

            /* Submenu dropdown inside mobile sidebar */
            aside.navbar-vertical .navbar-collapse .dropdown-menu {
                position: static !important;
                float: none !important;
                transform: none !important;
                background: rgba(0, 0, 0, 0.2) !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 8px !important;
                margin: 4px 0 8px 0 !important;
                padding: 6px 0 !important;
            }
            aside.navbar-vertical .navbar-collapse .dropdown-menu.show {
                display: block !important;
                animation: sidebarSubmenuFade 0.15s ease-out;
            }
            @keyframes sidebarSubmenuFade {
                from {
                    opacity: 0;
                    transform: translateY(-4px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            aside.navbar-vertical .navbar-collapse .dropdown-menu .dropdown-item {
                padding: 7px 14px 7px 2.5rem !important;
                font-size: 0.85rem !important;
                color: rgba(255, 255, 255, 0.75) !important;
                border-radius: 6px !important;
                margin: 2px 6px !important;
                width: calc(100% - 12px) !important;
                border: none !important;
                transition: background-color 0.12s ease, color 0.12s ease !important;
            }
            aside.navbar-vertical .navbar-collapse .dropdown-menu .dropdown-item:hover,
            aside.navbar-vertical .navbar-collapse .dropdown-menu .dropdown-item:focus {
                color: #ffffff !important;
                background-color: rgba(255, 255, 255, 0.08) !important;
            }
            aside.navbar-vertical .navbar-collapse .dropdown-menu .dropdown-item.active {
                color: #ffffff !important;
                background-color: #206bc4 !important;
                font-weight: 500 !important;
            }
        }

        /* Hide Theme Builder demo completely */
        .settings,
        #offcanvasSettings {
            display: none !important;
        }

        [data-bs-theme="dark"] header.navbar.d-lg-flex,
        .theme-dark header.navbar.d-lg-flex,
        [data-bs-theme="dark"] aside.navbar-vertical,
        .theme-dark aside.navbar-vertical {
            background-color: #182433 !important;
        }

        /* High contrast text readability in Dark Mode */
        [data-bs-theme="dark"] .text-muted,
        .theme-dark .text-muted,
        [data-bs-theme="dark"] small.text-muted,
        .theme-dark small.text-muted,
        [data-bs-theme="dark"] .text-secondary,
        .theme-dark .text-secondary {
            color: #94a3b8 !important;
        }
    </style>


    <!-- BEGIN CUSTOM FONT -->
    <link rel="preconnect" href="https://rsms.me" crossorigin>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://rsms.me/inter/inter.css"></noscript>
    <!-- END CUSTOM FONT -->
</head>

<body class="layout-fluid">
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="{{ asset('dashboard') }}/dist/js/tabler-theme.min.js?1747482948"></script>
    <!-- END GLOBAL THEME SCRIPT -->
    <div class="page">
        <!--  BEGIN SIDEBAR  -->
        <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
            <div class="container-fluid">
                <!-- BEGIN NAVBAR TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- END NAVBAR TOGGLER -->
                <!-- BEGIN NAVBAR LOGO -->
                <div class="navbar-brand navbar-brand-autodark">
                    <a href="{{ route('root.home-index') }}" aria-label="Tabler">
                        <img src="{{ (isset($webs) && $webs->school_logo_hori) ? $webs->school_logo_hori : ((isset($webs) && $webs->school_logo_vert) ? $webs->school_logo_vert : asset('logo.png')) }}" style="max-height: 64px; max-width: 200px; height: auto; width: auto; object-fit: contain;" alt="Maal Amin">
                    </a>
                </div>
                <!-- END NAVBAR LOGO -->
                <div class="navbar-nav flex-row d-lg-none align-items-center">
                    <div class="nav-item">
                        <a href="?theme=dark" class="nav-link mobile-theme-btn-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/moon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                            </svg>
                        </a>
                        <a href="?theme=light" class="nav-link mobile-theme-btn-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/sun -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                            </svg>
                        </a>
                    </div>
                    @include('core-themes.components.notification-dropdown')
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                            <span class="avatar avatar-sm" style="background-image: url({{ Auth::user() && Auth::user()->photo ? Auth::user()->photo : asset('storage/images/profile/default.jpg') }})"> </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="#" class="dropdown-item">Status</a>
                            @php $profileRoute = (isset($spref) ? $spref : 'root.') . 'profile-render'; @endphp
                            <a href="{{ \Illuminate\Support\Facades\Route::has($profileRoute) ? route($profileRoute) : '#' }}" class="dropdown-item">Profile</a>
                            <a href="#" class="dropdown-item">Feedback</a>
                            <div class="dropdown-divider"></div>
                            <a href="./settings.html" class="dropdown-item">Settings</a>
                            @php 
                                $logoutRoute = (isset($spref) ? $spref : 'root.') . 'handle-logout'; 
                                $logoutUrl = \Illuminate\Support\Facades\Route::has($logoutRoute) ? route($logoutRoute) : route('auth.handle-logout');
                            @endphp
                            <a href="{{ $logoutUrl }}" class="dropdown-item text-danger fw-semibold" onclick="event.preventDefault(); document.getElementById('mobile-top-logout-form').submit();">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1 text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                    <path d="M9 12h12l-3 -3" />
                                    <path d="M18 15l3 -3" />
                                </svg>
                                Logout
                            </a>
                            <form id="mobile-top-logout-form" action="{{ $logoutUrl }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <!-- BEGIN NAVBAR MENU -->
                    @php
                        $user = Auth::user();
                        $userType = $user ? $user->raw_type : null;
                        $isFinanceUser = ($userType === 2); // Type 2 = Departement Keuangan
                        $validPrefixes = ['web-admin.', 'akademik.', 'finance.', 'kemahasiswaan.', 'it.', 'library.', 'umum.', 'admisi.'];
                        $spref = isset($spref) && in_array($spref, $validPrefixes)
                            ? $spref
                            : ($user ? $user->prefix : 'root.');
                    @endphp
                    
                    @if($isFinanceUser)
                        <!-- FINANCE DEPARTMENT SIDEBAR -->
                        @include('components.finance-sidebar')
                    @elseif(\Illuminate\Support\Facades\Route::has($spref . 'dashboard-render'))
                        <!-- DEFAULT ADMIN SIDEBAR -->
                        <ul class="navbar-nav pt-lg-3">
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'dashboard-render', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'dashboard-render') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                            <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title"> Dashboard </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'profile-render', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'profile-render') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user-edit">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" />
                                            <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title"> Profile </span>
                                </a>
                            </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'absensi-render', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'absensi-render') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user-check">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                        <path d="M15 19l2 2l4 -4" />
                                    </svg>
                                </span>
                                <span class="nav-link-title"> Absensi </span>
                            </a>
                        </li>
                        @if($userType !== 3 && $userType !== 5 && $userType !== 6)
                        <li class="nav-item">
                            <span class="nav-link" href="">
                                <span class="nav-link-title"> Data Master </span>
                            </span>
                        </li>
                        @endif
                        @if($userType === 0)
                        <li class="nav-item dropdown" data-dropdown-group="pengguna">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengguna.*', Request::path()) ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                </span>
                                <span class="nav-link-title"> Master Pengguna </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengguna.users-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengguna.users-render') }}">
                                    Staff
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengguna.dosen-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengguna.dosen-render') }}">
                                    Dosen
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengguna.mahasiswa-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengguna.mahasiswa-render') }}">
                                    Mahasantri
                                </a>

                            </div>
                        </li>
                        @endif
                        @if($userType === 0)
                        @php
                            $isPublikasi = Route::is([
                                (isset($spref) ? $spref : 'root.') . 'publikasi.*',
                                'master.publikasi.*',
                                (isset($spref) ? $spref : 'root.') . 'institusi.*'
                            ]);
                        @endphp
                        <li class="nav-item dropdown {{ $isPublikasi ? 'active' : '' }}">
                            <a class="nav-link {{ $isPublikasi ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-news">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11" />
                                        <path d="M8 8l4 0" />
                                        <path d="M8 12l4 0" />
                                        <path d="M8 16l4 0" />
                                    </svg> </span>
                                <span class="nav-link-title"> Master Publikasi </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'publikasi.kategori-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'publikasi.kategori-render') }}">
                                    Kategori
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'publikasi.berita-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'publikasi.berita-render') }}">
                                    Berita
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'publikasi.pengumuman-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'publikasi.pengumuman-render') }}">
                                    Pengumuman
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'publikasi.galeri-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'publikasi.galeri-render') }}">
                                    Galeri
                                </a>
                                <a class="dropdown-item {{ Route::is('master.publikasi.program-studi.*') ? 'active' : '' }}" href="{{ route('master.publikasi.program-studi.index') }}">
                                    Program Studi
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'institusi.profile-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'institusi.profile-render') }}">
                                    Profil Institusi
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'institusi.vision-mission-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'institusi.vision-mission-render') }}">
                                    Visi Misi
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'institusi.structure-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'institusi.structure-render') }}">
                                    Struktur Pengurus
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'institusi.facilities-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'institusi.facilities-render') }}">
                                    Fasilitas
                                </a>

                            </div>
                        </li>
                        @endif
                        @if($userType === 0 || $userType === 1)
                        @php
                            $isDataAkademik = Route::is([
                                (isset($spref) ? $spref : 'root.') . 'data-akademik.*',
                                (isset($spref) ? $spref : 'root.') . 'akademik.data-akademik-mahasiswa-*',
                                'akademik.bobot-nilai-*',
                                (isset($spref) ? $spref : 'root.') . 'akademik.krs-*',
                                (isset($spref) ? $spref : 'root.') . 'akademik.rekap-absensi-*',
                                (isset($spref) ? $spref : 'root.') . 'pengguna.rekap-asdos*',
                                (isset($spref) ? $spref : 'root.') . 'akademik.dosen-penasehat-*',
                                'akademik.surat-mahasiswa-*'
                            ]);

                            $isMasterAkademik = Route::is((isset($spref) ? $spref : 'root.') . 'akademik.*') && !$isDataAkademik;
                        @endphp
                        <li class="nav-item dropdown {{ $isMasterAkademik ? 'active' : '' }}">
                            <a class="nav-link {{ $isMasterAkademik ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                 <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-school">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                        <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                    </svg>
                                </span>
                                <span class="nav-link-title"> Master Akademik </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.taka-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.taka-render') }}">
                                    Tahun Akademik
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.prodi-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.prodi-render') }}">
                                    Program Studi
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.kurikulum-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.kurikulum-render') }}">
                                    Kurikulum
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.mata-kuliah-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.mata-kuliah-render') }}">
                                    Mata Kuliah
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.jenis-kelas-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.jenis-kelas-render') }}">
                                    Jenis Kelas
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.kelas-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.kelas-render') }}">
                                    Kelas
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.waktu-kuliah-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.waktu-kuliah-render') }}">
                                    Waktu Kuliah
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.jadwal-kuliah-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.jadwal-kuliah-render') }}">
                                    Jadwal Kuliah
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.graduation-settings-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.graduation-settings-render') }}">
                                    Pengaturan Kelulusan
                                </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown {{ $isDataAkademik ? 'active' : '' }}">
                            <a class="nav-link {{ $isDataAkademik ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                </span>
                                <span class="nav-link-title"> Data Akademik </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.data-akademik-mahasiswa-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.data-akademik-mahasiswa-render') }}">
                                    Mahasantri
                                </a>

                                <a class="dropdown-item {{ Route::is('akademik.bobot-nilai-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route('akademik.bobot-nilai-render') }}">
                                    Bobot Nilai
                                </a>

                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.krs-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.krs-render') }}">
                                    Kartu Rencana Studi
                                    @php
                                        $pendingKrsCount = \Illuminate\Support\Facades\Cache::remember('sidebar_pending_krs_count', 60, function () {
                                            try {
                                                return \App\Models\Mahasantri\KrsMahasiswa::where('status', 'submitted')->count();
                                            } catch (\Exception $e) {
                                                return 0;
                                            }
                                        });
                                    @endphp
                                    @if($pendingKrsCount > 0)
                                        <span class="badge badge-sm bg-red-lt text-uppercase ms-auto">{{ $pendingKrsCount }}</span>
                                    @endif
                                </a>

                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.rekap-absensi-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.rekap-absensi-render') }}">
                                    Rekap Absensi Mahasantri
                                </a>

                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengguna.rekap-asdos*', Request::path()) ? 'active' : '' }}"
                                href="{{ route((isset($spref) ? $spref : 'root.') . 'pengguna.rekap-asdos') }}">
                                    Rekap Kehadiran Pengajar
                                </a>

                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'akademik.dosen-penasehat-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route((isset($spref) ? $spref : 'root.') . 'akademik.dosen-penasehat-render') }}">
                                    Dosen Penasehat
                                </a>

                                <a class="dropdown-item {{ Route::is('akademik.surat-mahasiswa-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route('akademik.surat-mahasiswa-render') }}">
                                    Surat Mahasiswa
                                </a>

                                <a class="dropdown-item {{ Route::is('akademik.cuti-mahasiswa-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route('akademik.cuti-mahasiswa-render') }}">
                                    Cuti Akademik
                                </a>

                                <a class="dropdown-item {{ Route::is('akademik.risalah-ilmiah-*', Request::path()) ? 'active' : '' }}"
                                href="{{ route('akademik.risalah-ilmiah-render') }}">
                                    Risalah & Munaqasyah
                                </a>
                            </div>
                        </li>
                        @endif
                        @if($userType === 0 || $userType === 7)
                        <li class="nav-item dropdown" data-dropdown-group="pmb">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'pmb.*', Request::path()) ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-settings-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.483 20.935c-.862 .239 -1.898 -.178 -2.158 -1.252a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.08 .262 1.496 1.308 1.247 2.173" /><path d="M16 19h6" /><path d="M19 16v6" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                                </span>
                                <span class="nav-link-title"> Master PMB </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pmb.management-index', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pmb.management-index') }}">
                                    Dashboard PMB
                                </a>
                            </div>
                        </li>
                        @endif
                        @if($userType === 0)
                        <li class="nav-item dropdown" data-dropdown-group="keuangan">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.*', Request::path()) ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-adjustments-dollar"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M6 4v4" /><path d="M6 12v8" /><path d="M13.366 14.54a2 2 0 1 0 -.216 3.097" /><path d="M12 4v10" /><path d="M12 18v2" /><path d="M16 7a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M18 4v1" /><path d="M18 9v1" /><path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" /><path d="M19 21v1m0 -8v1" /></svg>                                </span>
                                <span class="nav-link-title"> Master Keuangan </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.saldo-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.saldo-render') }}">
                                    Saldo
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.tagihan-kuliah-group-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.tagihan-kuliah-group-render') }}">
                                    Tagihan Kuliah Group
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.tagihan-individual-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.tagihan-individual-index') }}">
                                    Tagihan Individual
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.payment-methods-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.payment-methods-index') }}">
                                    Metode Pembayaran
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.bank-accounts-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.bank-accounts-index') }}">
                                    Rekening Bank
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.billing-templates.*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.billing-templates.index') }}">
                                    Billing Templates
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.beasiswa.*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.beasiswa.index') }}">
                                    Manajemen Beasiswa
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.pembayaran-manual-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.pembayaran-manual-index') }}">
                                    Pembayaran Manual
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'keuangan.pembayaran-manual-verification-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'keuangan.pembayaran-manual-verification-queue') }}">
                                    Verifikasi Bank Manual
                                </a>
                            </div>
                        </li>
                        @endif
                        @if($userType === 0 || $userType === 4)
                        <li class="nav-item dropdown" data-dropdown-group="infrastruktur">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.*', Request::path()) ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" /><path d="M9 8l1 0" /><path d="M9 12l1 0" /><path d="M9 16l1 0" /><path d="M14 8l1 0" /><path d="M14 12l1 0" /><path d="M14 16l1 0" /><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" /></svg>
                                </span>
                                <span class="nav-link-title"> Master Infrastruktur </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.gedung-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.gedung-render') }}">
                                    Gedung
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.ruang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.ruang-render') }}">
                                    Ruang
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.kategori-barang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.kategori-barang-render') }}">
                                    Kategori Barang
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.barang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.barang-render') }}">
                                    Barang
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.mutasi-barang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.mutasi-barang-render') }}">
                                    Mutasi Barang
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.pengadaan-barang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.pengadaan-barang-render') }}">
                                    Pengadaan Barang
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'infrastruktur.inventaris-barang-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'infrastruktur.inventaris-barang-render') }}">
                                    Inventaris Barang
                                </a>
                            </div>
                        </li>
                        @endif

                        @if($userType === 0)
                        <li class="nav-item">
                            <span class="nav-link" href="">
                                <span class="nav-link-title"> Pengaturan </span>
                            </span>
                        </li>
                        <li class="nav-item dropdown" data-dropdown-group="pengaturan">
                            <a class="nav-link {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengaturan.*', Request::path()) ? 'active' : '' }} dropdown-toggle" href="#navbar-form" data-bs-toggle="dropdown" data-bs-display="static" data-bs-auto-close="false" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler.io/icons/icon/home -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-settings">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                        <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                    </svg>
                                </span>
                                <span class="nav-link-title"> Pengaturan </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengaturan.log-aktivitas-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengaturan.log-aktivitas-render') }}">
                                    Log Aktivitas
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengaturan.web-settings-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengaturan.web-settings-render') }}">
                                    Pengaturan Web
                                </a>
                                <a class="dropdown-item {{ Route::is((isset($spref) ? $spref : 'root.') . 'pengaturan.homepage-*', Request::path()) ? 'active' : '' }}" href="{{ route((isset($spref) ? $spref : 'root.') . 'pengaturan.homepage-render') }}">
                                    Pengaturan Homepage
                                </a>

                            </div>
                        </li>
                        @endif

                        <li class="nav-item mt-3 pt-2 border-top border-secondary-subtle">
                            @php 
                                $sbLogoutRoute = (isset($spref) ? $spref : 'root.') . 'handle-logout'; 
                                $sbLogoutUrl = \Illuminate\Support\Facades\Route::has($sbLogoutRoute) ? route($sbLogoutRoute) : route('auth.handle-logout');
                            @endphp
                            <a class="nav-link" style="color: #f87171 !important;" href="{{ $sbLogoutUrl }}" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                                <span class="nav-link-icon d-md-none d-lg-inline-block" style="color: #f87171 !important;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                        <path d="M9 12h12l-3 -3" />
                                        <path d="M18 15l3 -3" />
                                    </svg>
                                </span>
                                <span class="nav-link-title fw-bold">Logout</span>
                            </a>
                            <form id="sidebar-logout-form" action="{{ $sbLogoutUrl }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                        </li>

                    </ul>
                    @endif
                    <!-- END NAVBAR MENU -->
                </div>
            </div>
        </aside>
        <!--  END SIDEBAR  -->
        <!-- BEGIN NAVBAR  -->
        <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
            <div class="container-xl">
                <!-- BEGIN NAVBAR TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- END NAVBAR TOGGLER -->
                <div class="navbar-nav flex-row order-md-last">
                    <div class="d-none d-md-flex">
                        <div class="nav-item">
                            <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/moon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                    <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                                </svg>
                            </a>
                            <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/sun -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                    <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                    <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                                </svg>
                            </a>
                        </div>
                        @include('core-themes.components.notification-dropdown')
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
                                            <button type="button" onclick="showAppUnderDev('Pengaturan Integrasi')" class="btn-action border-0 bg-transparent" title="Pengaturan" aria-label="Pengaturan">
                                                <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body scroll-y p-2" style="max-height: 50vh">
                                        <div class="row g-0">
                                            <div class="col-4">
                                                <a href="{{ route('portal') }}" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-school w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                                                        <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                                                    </svg>
                                                    <span class="h5">SIAKAD</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <button type="button" onclick="showAppUnderDev('E-Learning')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-laptop w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 19l18 0" />
                                                        <path d="M5 6m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z" />
                                                    </svg>
                                                    <span class="h5">E-Learning</span>
                                                </button>
                                            </div>
                                            <div class="col-4">
                                                <button type="button" onclick="showAppUnderDev('Perpustakaan Digital')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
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
                                                </button>
                                            </div>
                                            <div class="col-4">
                                                <button type="button" onclick="showAppUnderDev('Laboratorium')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-test-pipe w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M20 8.04l-12.122 12.124a2.857 2.857 0 1 1 -4.041 -4.04l12.122 -12.124" />
                                                        <path d="M7 13h8" />
                                                        <path d="M19 15l1.5 1.6a2 2 0 1 1 -3 0l1.5 -1.6z" />
                                                        <path d="M15 3l6 6" />
                                                    </svg>
                                                    <span class="h5">Laboratorium</span>
                                                </button>
                                            </div>
                                            <div class="col-4">
                                                @php
                                                    $isKemahasiswaanStaff = Auth::guard('web')->check() && (Auth::user()->raw_type == 3);
                                                    $isAdminUser = Auth::guard('web')->check() && (Auth::user()->raw_type == 0 || Auth::user()->type === 'Web Administrator' || (isset($userType) && $userType === 0));
                                                    $kemahasiswaanRoute = (($isKemahasiswaanStaff || $isAdminUser) && \Illuminate\Support\Facades\Route::has('kemahasiswaan.dashboard-render')) ? route('kemahasiswaan.dashboard-render') : null;
                                                @endphp
                                                @if($kemahasiswaanRoute)
                                                    <a href="{{ $kemahasiswaanRoute }}" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                @else
                                                    <button type="button" onclick="showAppUnderDev('Portal Kemahasiswaan')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                                                @endif
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                    </svg>
                                                    <span class="h5">Kemahasiswaan</span>
                                                @if($kemahasiswaanRoute)
                                                    </a>
                                                @else
                                                    </button>
                                                @endif
                                            </div>
                                            <div class="col-4">
                                                @php
                                                    $isFinanceStaff = Auth::guard('web')->check() && (Auth::user()->raw_type == 2);
                                                    $hasMasterKeuangan = Auth::guard('web')->check() && (Auth::user()->raw_type == 0 || Auth::user()->type === 'Web Administrator' || (isset($userType) && $userType === 0));
                                                    $keuanganRoute = null;
                                                    if ($isFinanceStaff && \Illuminate\Support\Facades\Route::has('finance.dashboard-render')) {
                                                        $keuanganRoute = route('finance.dashboard-render');
                                                    } elseif ($hasMasterKeuangan) {
                                                        if (isset($spref) && \Illuminate\Support\Facades\Route::has($spref . 'keuangan.saldo-render')) {
                                                            $keuanganRoute = route($spref . 'keuangan.saldo-render');
                                                        } elseif (\Illuminate\Support\Facades\Route::has('keuangan.saldo-render')) {
                                                            $keuanganRoute = route('keuangan.saldo-render');
                                                        }
                                                    }
                                                @endphp
                                                @if($keuanganRoute)
                                                    <a href="{{ $keuanganRoute }}" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                @else
                                                    <button type="button" onclick="showAppUnderDev('Portal Keuangan')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                                                @endif
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-wallet w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" />
                                                        <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                                                    </svg>
                                                    <span class="h5">Keuangan</span>
                                                @if($keuanganRoute)
                                                    </a>
                                                @else
                                                    </button>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm" style="background-image: url({{ Auth::user() && Auth::user()->photo ? Auth::user()->photo : asset('storage/images/profile/default.jpg') }})"> </span>
                            <div class="d-none d-xl-block ps-2">
                                <div>{{ Auth::user() ? Auth::user()->name : 'Guest Name' }}</div>
                                <div class="mt-1 small text-secondary">{{ Auth::user() ? Auth::user()->type : 'Web Administrator' }}</div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <button type="button" onclick="showUserStatus()" class="dropdown-item">Status</button>
                            <a href="{{ route((isset($spref) ? $spref : 'root.') . 'profile-render') }}" class="dropdown-item">Profile</a>
                            <button type="button" onclick="showFeedbackNotice()" class="dropdown-item">Feedback</button>
                            <div class="dropdown-divider"></div>
                            @php
                                $settingsUrl = (isset($spref) && \Illuminate\Support\Facades\Route::has($spref . 'pengaturan.web-settings-render')) ? route($spref . 'pengaturan.web-settings-render') : null;
                            @endphp
                            @if($settingsUrl)
                                <a href="{{ $settingsUrl }}" class="dropdown-item">Settings</a>
                            @else
                                <button type="button" onclick="showSettingsNotice()" class="dropdown-item">Settings</button>
                            @endif
                            @php 
                                $desktopLogoutRoute = (isset($spref) ? $spref : 'root.') . 'handle-logout'; 
                                $desktopLogoutUrl = \Illuminate\Support\Facades\Route::has($desktopLogoutRoute) ? route($desktopLogoutRoute) : route('auth.handle-logout');
                            @endphp
                            <a href="{{ $desktopLogoutUrl }}" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('desktop-top-logout-form').submit();">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1 text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                    <path d="M9 12h12l-3 -3" />
                                    <path d="M18 15l3 -3" />
                                </svg>
                                Logout
                            </a>
                            <form id="desktop-top-logout-form" action="{{ $desktopLogoutUrl }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <!-- BEGIN NAVBAR MENU -->
                    <!-- <ul class="navbar-nav">


                        <select class="form-select form-select-sm form-select-navbar" aria-label="Select theme">
                            <option value="" selected>Pilih tahun akademik</option>
                            <option value="light">Light</option>
                            <option value="dark">Dark</option>
                        </select>
                    </ul> -->
                    <!-- END NAVBAR MENU -->
                </div>
            </div>
        </header>
        <!-- END NAVBAR  -->
        <div class="page-wrapper">
            <!-- BEGIN PAGE HEADER -->
            <div class="page-header d-print-none" aria-label="Page header">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <!-- Page pre-title -->
                            <div class="page-pretitle">{{ isset($menus) ? $menus : 'Dashboard' }}</div>
                            <h2 class="page-title">{{ isset($pages) ? $pages : 'Home' }}</h2>
                        </div>
                        <!-- Page title actions -->
                        <div class="col-auto ms-auto d-print-none">
                            <div class="btn-list">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END PAGE HEADER -->
            <!-- BEGIN PAGE BODY -->
            <main class="page-body">
                <div class="container-xl">
                    @if(isset($webs) && $webs->maintenance_mode)
                        <div class="alert alert-danger shadow-sm mb-4 border-2 border-danger" role="alert">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="alert-icon text-danger me-3 flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 9v4" />
                                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                            <path d="M12 16h.01" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="alert-title text-danger mb-1 fw-bold">⚠️ PERHATIAN: SISTEM SEDANG DALAM MODE PEMELIHARAAN (MAINTENANCE)</h4>
                                        <div class="text-secondary small">
                                            Akses publik, mahasiswa, dosen, dan staf saat ini diblokir. Hanya Administrator & IT yang dapat mengakses sistem.
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-md-3">
                                    <a href="{{ route('pengaturan.web-settings-render') }}" class="btn btn-sm btn-danger text-nowrap">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-settings me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                                            <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                        </svg>
                                        Kelola Pengaturan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                    @include('core-themes.components.alerts')
                    @yield('content')
                    @include('sweetalert::alert')
                </div>
            </main>
            <!-- END PAGE BODY -->
            <!--  BEGIN FOOTER  -->
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item"><a href="{{ route('root.home-index') }}" class="link-secondary">Beranda</a></li>
                                <li class="list-inline-item"><a href="{{ route('portal') }}" class="link-secondary">Portal</a></li>
                                <li class="list-inline-item"><span class="text-secondary">SIAKAD v2.0</span></li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ \Carbon\Carbon::now()->translatedFormat('Y') }}
                                    <span class="text-secondary"><strong>{{ $webs->school_apps ?? 'SIAKAD' }}</strong> {{ $webs->school_name ?? '' }}</span>. All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
            <!--  END FOOTER  -->
        </div>
    </div>


    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
    <script src="{{ asset('dashboard') }}/dist/js/tabler.min.js?1747482948"></script>
    <script src="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        function showUserStatus() {
            Swal.fire({
                title: 'Status Akun Pengguna',
                html: `
                    <div style="text-align: left; font-size: 0.95rem; line-height: 1.8; padding: 6px 12px;">
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                            <span class="text-muted">Nama:</span>
                            <strong>{{ Auth::user() ? Auth::user()->name : '-' }}</strong>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                            <span class="text-muted">Role / Akses:</span>
                            <span class="badge bg-primary text-white" style="padding:4px 8px; border-radius:6px;">{{ Auth::user() ? Auth::user()->type : '-' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                            <span class="text-muted">Email:</span>
                            <span>{{ Auth::user() ? Auth::user()->email : '-' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center; padding-top:4px;">
                            <span class="text-muted">Status Akun:</span>
                            <span class="badge bg-success text-white" style="padding:4px 10px; border-radius:12px;">
                                Aktif
                            </span>
                        </div>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#206bc4'
            });
        }

        function showFeedbackNotice() {
            Swal.fire({
                icon: 'info',
                title: 'Fitur Feedback',
                text: 'Fitur Masukan & Saran (Feedback) saat ini masih dalam tahap pengembangan.',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#206bc4'
            });
        }

        function showAppUnderDev(appName) {
            Swal.fire({
                icon: 'info',
                title: appName,
                text: 'Layanan ' + appName + ' saat ini masih dalam tahap pengembangan.',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#206bc4'
            });
        }

        function showSettingsNotice() {
            Swal.fire({
                icon: 'info',
                title: 'Pengaturan Akun',
                text: 'Pengaturan akun dan keamanan dapat Anda kelola melalui menu Profil.',
                showCancelButton: true,
                confirmButtonText: 'Buka Profil',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#206bc4'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route((isset($spref) ? $spref : 'root.') . 'profile-render') }}";
                }
            });
        }
    </script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <!-- BEGIN PAGE SCRIPTS -->
    @yield('custom-js')
    <!-- END PAGE SCRIPTS -->
    
    @if(session('terminal_popup'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: @json(session('terminal_popup_message')),
                confirmButtonText: 'OK'
            });
        });
    </script>
    @elseif(session('error') && session('alert-title') === 'Akses Fitur Akademik Ditolak')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: @json(session('error')),
                confirmButtonText: 'OK'
            });
        });
    </script>
    @endif
    
    <!-- Enhanced Dropdown Fix - Fixed to not interfere with search functionality -->
    <!-- <script src="{{ asset('js/enhanced-dropdown-fix.js') }}"></script> -->
    <!-- //<script src="{{ asset('js/sidebar-navigation-fix.js') }}"></script> -->
     <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Enforce data-bs-display="static" on all sidebar dropdowns (completely bypasses Popper.js for instant response)
            document.querySelectorAll('#sidebar-menu [data-bs-toggle="dropdown"]').forEach(function(el) {
                el.setAttribute('data-bs-display', 'static');
            });

            // 2. Open active menu cleanly
            let activeItems = document.querySelectorAll('#sidebar-menu .dropdown-item.active, #sidebar-menu .nav-item.active');
            activeItems.forEach(function(item) {
                let dropdownMenu = item.closest('.dropdown-menu');
                if (dropdownMenu) {
                    dropdownMenu.classList.add('show');
                    dropdownMenu.setAttribute('data-bs-popper', 'static');

                    let parentNavItem = dropdownMenu.closest('.nav-item.dropdown');
                    if (parentNavItem) {
                        parentNavItem.classList.add('active');
                        let toggleBtn = parentNavItem.querySelector('.dropdown-toggle');
                        if (toggleBtn) {
                            toggleBtn.classList.add('show');
                            toggleBtn.setAttribute('aria-expanded', 'true');
                        }
                    }
                }
            });

            // 3. Smoothly close mobile sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    let sidebar = document.getElementById('sidebar-menu');
                    let toggler = document.querySelector('.navbar-toggler');
                    if (sidebar && sidebar.classList.contains('show')) {
                        if (!sidebar.contains(e.target) && (!toggler || !toggler.contains(e.target))) {
                            if (window.bootstrap && bootstrap.Collapse) {
                                let bsCollapse = bootstrap.Collapse.getInstance(sidebar);
                                if (bsCollapse) {
                                    bsCollapse.hide();
                                }
                            }
                        }
                    }
                }
            });

            // 4. Smooth theme toggle
            document.querySelectorAll('.hide-theme-dark, .mobile-theme-btn-dark').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                    localStorage.setItem('tabler-theme', 'dark');
                });
            });
            document.querySelectorAll('.hide-theme-light, .mobile-theme-btn-light').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.documentElement.setAttribute('data-bs-theme', 'light');
                    localStorage.setItem('tabler-theme', 'light');
                });
            });
        });
    </script>
</body>

</html>
