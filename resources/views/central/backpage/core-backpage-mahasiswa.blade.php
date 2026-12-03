<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', trim(($pages ?? $menus ?? 'Portal Mahasantri') . ' - ' . (($webs ?? \App\Models\Pengaturan\WebSetting::getSettings())->school_apps ?? 'SIAKAD')))</title>
  <meta name="description" content="{{ ($webs ?? \App\Models\Pengaturan\WebSetting::getSettings())->school_apps ?? 'SIAKAD' }} - Portal Akademik Mahasantri">
  @PwaHead

  <!-- PRECONNECT TO CDNs -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

  <!-- PAGE STYLES & GLOBAL MANDATORY STYLES -->
  <link href="{{ asset('dashboard') }}/dist/css/tabler.min.css" rel="stylesheet" />
  <!-- PLUGINS STYLES (Local Self-Hosted FontAwesome & Tabler Icons) -->
  <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css" media="print" onload="this.media='all'">
  <noscript>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css">
  </noscript>
  @yield('custom-css')
  <style>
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
        z-index: 1020 !important;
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
        position: relative !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        height: 60px !important;
        min-height: 60px !important;
        padding: 0 1rem !important;
        background-color: #182433 !important;
        border: none !important;
        box-shadow: none !important;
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
        max-height: 38px !important;
        max-width: 140px !important;
        height: 38px !important;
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
      aside.navbar-vertical .navbar-collapse,
      aside.navbar-vertical .collapsing {
        position: absolute !important;
        top: 60px !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        background-color: #182433 !important;
        border: none !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.45) !important;
        border-bottom-left-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
        max-height: calc(100vh - 60px) !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        padding: 0.75rem 1rem 1.75rem 1rem !important;
      }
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
    }

    /* Mobile General Button & Component Responsiveness */
    @media (max-width: 767.98px) {
      /* Prevent horizontal scrolling on mobile view without breaking fixed/sticky */
      html, body {
        overflow-x: hidden;
      }
      .page, .page-wrapper {
        overflow-x: clip;
      }

      /* Make all btn-group wrap smoothly on mobile */
      .btn-group {
        display: flex !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        gap: 8px !important;
      }

      .btn-group > .btn,
      .btn-group > a,
      .btn-group > button {
        flex: 1 1 auto !important;
        border-radius: 8px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        min-width: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 0.5rem 0.75rem !important;
        font-size: 0.825rem !important;
        white-space: nowrap !important;
      }

      /* Make btn-list wrap properly */
      .btn-list {
        display: flex !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        gap: 8px !important;
      }

      .btn-list > .btn,
      .btn-list > a,
      .btn-list > button {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        justify-content: center !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }

      /* Page header mobile adaptation */
      .page-header .row.align-items-center {
        row-gap: 0.75rem;
      }
      .page-header .col-auto.ms-auto {
        margin-left: 0 !important;
        width: 100% !important;
      }
      .page-header .col-auto.ms-auto .btn,
      .page-header .col-auto.ms-auto .btn-list {
        width: 100% !important;
      }
    }

    @media (max-width: 480px) {
      .btn-group > .btn,
      .btn-group > a,
      .btn-group > button {
        flex: 1 1 100% !important;
        width: 100% !important;
      }
    }

    /* Dark-mode WCAG AA contrast overrides */
    [data-bs-theme="dark"] .text-muted,
    [data-bs-theme="dark"] .text-secondary,
    body.theme-dark .text-muted,
    body.theme-dark .text-secondary {
      color: #94a3b8 !important;
    }
    [data-bs-theme="dark"] .bg-blue-lt,
    body.theme-dark .bg-blue-lt {
      color: #bfdbfe !important;
    }
    [data-bs-theme="dark"] .bg-purple-lt,
    body.theme-dark .bg-purple-lt {
      color: #e9d5ff !important;
    }
    [data-bs-theme="dark"] .bg-teal-lt,
    body.theme-dark .bg-teal-lt {
      color: #99f6e4 !important;
    }
    [data-bs-theme="dark"] .btn-outline-primary,
    body.theme-dark .btn-outline-primary {
      color: #60a5fa !important;
      border-color: #60a5fa !important;
    }
    [data-bs-theme="dark"] .badge.bg-warning,
    [data-bs-theme="dark"] .bg-warning.text-white,
    body.theme-dark .badge.bg-warning,
    body.theme-dark .bg-warning.text-white {
      background-color: #b45309 !important;
      color: #ffffff !important;
    }
    [data-bs-theme="dark"] .badge.bg-success,
    [data-bs-theme="dark"] .bg-success.text-white,
    body.theme-dark .badge.bg-success,
    body.theme-dark .bg-success.text-white {
      background-color: #15803d !important;
      color: #ffffff !important;
    }
    [data-bs-theme="dark"] .badge.bg-info,
    [data-bs-theme="dark"] .bg-info.text-white,
    body.theme-dark .badge.bg-info,
    body.theme-dark .bg-info.text-white {
      background-color: #0369a1 !important;
      color: #ffffff !important;
    }
    [data-bs-theme="dark"] .text-danger,
    body.theme-dark .text-danger {
      color: #f87171 !important;
    }
    [data-bs-theme="dark"] footer.footer,
    [data-bs-theme="dark"] .footer .link-secondary,
    body.theme-dark footer.footer,
    body.theme-dark .footer .link-secondary {
      color: #cbd5e1 !important;
    }
  </style>
</head>

<body class="layout-fluid">
  <!-- THEME SCRIPT -->
  <script src="{{ asset('dashboard') }}/dist/js/tabler-theme.min.js"></script>
  <div class="page">

    <!-- SIDEBAR -->
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
      <div class="container-fluid">
        <!-- BEGIN NAVBAR TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <!-- END NAVBAR TOGGLER -->

        <!-- BEGIN NAVBAR LOGO -->
        <div class="navbar-brand navbar-brand-autodark">
          <a href="{{ route('root.home-index') }}" aria-label="Tabler">
            <img src="{{ (isset($webs) && $webs->school_logo_hori) ? $webs->school_logo_hori : asset('logo.png') }}" style="max-height: 40px; max-width: 140px; height: auto; width: auto; object-fit: contain;" alt="Logo">
          </a>
        </div>
        <!-- END NAVBAR LOGO -->

        <!-- MOBILE NAV TOOLS (Theme, Notification, Profile Avatar) -->
        <div class="navbar-nav flex-row d-lg-none align-items-center">
            <div class="nav-item">
                <a href="?theme=dark" class="nav-link mobile-theme-btn-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                    </svg>
                </a>
                <a href="?theme=light" class="nav-link mobile-theme-btn-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                    </svg>
                </a>
            </div>
            @include('core-themes.components.notification-dropdown')
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ ($mahasiswa && $mahasiswa->photo) ? $mahasiswa->photo : asset('storage/images/profile/default.jpg') }})"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('mahasiswa.profile-render') }}" class="dropdown-item">Profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('mahasiswa.handle-logout') }}" class="dropdown-item text-danger fw-semibold" onclick="event.preventDefault(); document.getElementById('mobile-mhs-logout-form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1 text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                            <path d="M9 12h12l-3 -3" />
                            <path d="M18 15l3 -3" />
                        </svg>
                        Logout
                    </a>
                    <form id="mobile-mhs-logout-form" action="{{ route('mahasiswa.handle-logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>

        <!-- SIDEBAR MENU -->
        <div class="collapse navbar-collapse" id="sidebar-menu">
          <ul class="navbar-nav pt-lg-3">
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.dashboard-render')?'active':'' }}"
                 href="{{ route('mahasiswa.dashboard-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Home -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                  </svg>
                </span>
                <span class="nav-link-title">Dashboard</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.profile-render')?'active':'' }}"
                 href="{{ route('mahasiswa.profile-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Profile -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h3.5" />
                    <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42-3.39z" />
                  </svg>
                </span>
                <span class="nav-link-title">Profile</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.krs.*')?'active':'' }}"
                 href="{{ route('mahasiswa.krs.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG KRS -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 12l2 2l4 -4" />
                  </svg>
                </span>
                <span class="nav-link-title">KRS</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.khs.*')?'active':'' }}"
                 href="{{ route('mahasiswa.khs.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG KHS -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 12h6m-6 4h6m2 5l-8 0c-1.1 0 -2 -.9 -2 -2v-14c0 -1.1 .9 -2 2 -2h8c1.1 0 2 .9 2 2v14c0 1.1 -.9 2 -2 2z" />
                    <path d="M14 3v4a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1v-4" />
                  </svg>
                </span>
                <span class="nav-link-title">KHS</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.transkrip.*')?'active':'' }}"
                 href="{{ route('mahasiswa.transkrip.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Transkrip -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M9 9l1 0" />
                    <path d="M9 13l6 0" />
                    <path d="M9 17l6 0" />
                  </svg>
                </span>
                <span class="nav-link-title">Transkrip Nilai</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.kelulusan.*')?'active':'' }}"
                 href="{{ route('mahasiswa.kelulusan.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Status Kelulusan -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                    <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                  </svg>
                </span>
                <span class="nav-link-title">Status Kelulusan</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.tugas-akhir.*')?'active':'' }}"
                 href="{{ route('mahasiswa.tugas-akhir.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Risalah Ilmiah / Book -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6l0 13" />
                    <path d="M12 6l0 13" />
                    <path d="M21 6l0 13" />
                  </svg>
                </span>
                <span class="nav-link-title">Risalah Ilmiah</span>
              </a>
            </li>
            {{-- MENU SURAT MAHASISWA & PENGAJUAN CUTI (DISEMBUNYIKAN DARI MENU SEMENTARA SAMPAI KONFIRMASI AKADEMIK) --}}
            {{--
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.surat.*')?'active':'' }}"
                 href="{{ route('mahasiswa.surat.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    <path d="M9 17h6" />
                    <path d="M9 13h6" />
                  </svg>
                </span>
                <span class="nav-link-title">Surat Mahasiswa</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.cuti.*')?'active':'' }}"
                 href="{{ route('mahasiswa.cuti.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M13 21h-7a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" />
                    <path d="M16 3v4" />
                    <path d="M8 3v4" />
                    <path d="M4 11h16" />
                    <path d="M17 17v5" />
                    <path d="M21 17v5" />
                  </svg>
                </span>
                <span class="nav-link-title">Pengajuan Cuti</span>
              </a>
            </li>
            --}}
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.payment.*')?'active':'' }}"
                 href="{{ route('mahasiswa.payment.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Pembayaran -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" />
                    <path d="M3 10l18 0" />
                    <path d="M7 15l.01 0" />
                    <path d="M11 15l2 0" />
                  </svg>
                </span>
                <span class="nav-link-title">Pembayaran</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('mahasiswa.payment.history')?'active':'' }}"
                 href="{{ route('mahasiswa.payment.history') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Riwayat Pembayaran -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M3 12a9 9 0 1 0 9 -9a9.75 9.75 0 0 0 -6.74 2.74l-2.26 2.26" />
                    <path d="M3 3v6h6" />
                    <path d="M12 7v5l4 2" />
                  </svg>
                </span>
                <span class="nav-link-title">Riwayat Pembayaran</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Logout -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                    <path d="M9 12h12l-3 -3" />
                    <path d="M18 15l3 -3" />
                  </svg>
                </span>
                <span class="nav-link-title">Logout</span>
              </a>
              <form id="logout-form" action="{{ route('mahasiswa.handle-logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </li>
          </ul>
        </div>
      </div>
    </aside>

    <!-- PAGE WRAPPER -->
    <div class="page-wrapper">

      <!-- PRIMARY NAVBAR -->
      <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
        <div class="container-xl">

          <!-- toggler left -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                  aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="navbar-nav flex-row w-100">

            <!-- tools group: pushed right -->
            <div class="d-none d-md-flex align-items-center ms-auto me-3">
              <!-- dark mode -->
              <a href="?theme=dark" class="nav-link px-0 hide-theme-dark me-3" title="Enable dark mode" aria-label="Enable dark mode"
                 data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                </svg>
              </a>
              <!-- light mode -->
              <a href="?theme=light" class="nav-link px-0 hide-theme-light me-3" title="Enable light mode" aria-label="Enable light mode"
                 data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                  <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                </svg>
              </a>
              <!-- notifications -->
              @include('core-themes.components.notification-dropdown')

            </div> <!-- /.tools group -->

            <!-- avatar -->
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar avatar-sm" style="background-image:url({{ $mahasiswa?->photo }})"></span>
                <div class="d-none d-xl-block ps-2">
                    <div>{{ $mahasiswa == null ? '' : $mahasiswa->name }}</div>
                    <div class="mt-1 small text-secondary">{{ $mahasiswa == null ? '' : $mahasiswa->nim }}</div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <button type="button" onclick="showMhsStatus()" class="dropdown-item">Status</button>
                <a href="{{ route('mahasiswa.profile-render') }}" class="dropdown-item">Profile</a>
                <button type="button" onclick="showFeedbackNotice()" class="dropdown-item">Feedback</button>
                <div class="dropdown-divider"></div>
                <button type="button" onclick="showMhsSettingsNotice()" class="dropdown-item">Settings</button>
                <a href="#" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
              </div>
            </div>

          </div><!-- /.navbar-nav -->

        </div><!-- /.container-xl -->
      </header>
      <!-- END NAVBAR -->

      <!-- MAIN CONTENT -->
      <main class="page-body">
        <div class="container-xl">
          @include('core-themes.components.alerts')
          @yield('content')
        </div>
      </main>

      <!-- FOOTER -->
      <footer class="footer footer-transparent d-print-none">
        <div class="container">
          <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item"><a href="{{ route('root.home-index') }}" class="link-secondary">Beranda</a></li>
                <li class="list-inline-item"><a href="{{ route('portal') }}" class="link-secondary">Portal</a></li>
                <li class="list-inline-item"><span class="text-secondary">SIAKAD v2.0</span></li>
              </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              &copy; {{ date('Y') }} {{ $webs->school_name ?? 'SIAKAD' }}. All rights reserved.
            </div>
          </div>
        </div>
      </footer>

    </div><!-- /.page-wrapper -->
  </div><!-- /.page -->

  <!-- SCRIPTS -->
  <script src="{{ asset('dist') }}/assets/extensions/jquery/jquery.min.js"></script>
  <script src="{{ asset('dashboard') }}/dist/js/tabler.min.js"></script>
  <script src="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>
  <script>
      function showMhsStatus() {
          Swal.fire({
              title: 'Status Mahasantri',
              html: `
                  <div style="text-align: left; font-size: 0.95rem; line-height: 1.8; padding: 6px 12px;">
                      <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                          <span class="text-muted">Nama:</span>
                          <strong>{{ $mahasiswa ? $mahasiswa->name : '-' }}</strong>
                      </div>
                      <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                          <span class="text-muted">NIM:</span>
                          <span>{{ $mahasiswa ? ($mahasiswa->numb_nim ?? $mahasiswa->nim ?? '-') : '-' }}</span>
                      </div>
                      <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                          <span class="text-muted">Program Studi:</span>
                          <span>{{ $mahasiswa && $mahasiswa->prodi ? $mahasiswa->prodi->name : '-' }}</span>
                      </div>
                      <div style="display:flex; justify-content:space-between; align-items:center; padding-top:4px;">
                          <span class="text-muted">Status:</span>
                          <span class="badge bg-success text-white" style="padding:4px 10px; border-radius:12px;">
                              {{ $mahasiswa ? ($mahasiswa->type ?? 'Mahasantri Aktif') : 'Aktif' }}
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

      function showMhsSettingsNotice() {
          Swal.fire({
              icon: 'info',
              title: 'Pengaturan Akun',
              text: 'Pengaturan profil dan ubah kata sandi dapat dilakukan melalui menu Profil.',
              showCancelButton: true,
              confirmButtonText: 'Buka Profil',
              cancelButtonText: 'Tutup',
              confirmButtonColor: '#206bc4'
          }).then((result) => {
              if (result.isConfirmed) {
                  window.location.href = "{{ route('mahasiswa.profile-render') }}";
              }
          });
      }
  </script>
  @include('core-themes.components.top-progress-bar')
  @yield('custom-js')

  @if(
    session('error')
    && session('alert-title') === 'Akses Fitur Akademik Ditolak'
    && (
      request()->routeIs('mahasiswa.dashboard-render')
      || request()->routeIs('mahasiswa.krs.*')
      || request()->routeIs('mahasiswa.khs.*')
      || request()->routeIs('mahasiswa.transkrip.*')
    )
  )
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

  @php
    $mhsDraftKrs = null;
    $loggedMhs = Auth::guard('mahasiswa')->user();
    if ($loggedMhs) {
        $mhsDraftKrs = \App\Models\Mahasantri\KrsMahasiswa::where('mahasiswa_id', $loggedMhs->id)
            ->where('status', 'draft')
            ->whereHas('details')
            ->with('details')
            ->latest()
            ->first();
    }
  @endphp

  @if($mhsDraftKrs)
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const dismissedKey = 'krs_draft_prompt_dismissed_{{ $mhsDraftKrs->id }}';
        const isDismissed = sessionStorage.getItem(dismissedKey);
        const isLocked = {{ (isset($webs) && $webs->isKrsLocked($mhsDraftKrs->semester)) ? 'true' : 'false' }};
        
        @if(request()->routeIs('mahasiswa.dashboard-render'))
        const shouldShow = !isDismissed;
        @elseif(request()->routeIs('mahasiswa.krs.*'))
        const shouldShow = !isDismissed && !window.location.href.includes('create') && !window.location.href.includes('edit');
        @else
        const shouldShow = false;
        @endif

        if (shouldShow && typeof Swal !== 'undefined') {
            const totalSks = {{ $mhsDraftKrs->details->sum('sks') }};
            const totalMk = {{ $mhsDraftKrs->details->count() }};
            const semester = {{ $mhsDraftKrs->semester }};
            const submitUrl = "{{ route('mahasiswa.krs.submit', $mhsDraftKrs->id) }}";
            const detailUrl = "{{ route('mahasiswa.krs.index') }}";

            setTimeout(function() {
                Swal.fire({
                    title: '<span class="text-warning"><i class="fas fa-file-signature me-2"></i>KRS Masih Berstatus Draft!</span>',
                    html: `
                        <div class="text-start" style="font-size: 0.95rem; line-height: 1.6;">
                            <p class="mb-2">Assalamu'alaikum <strong>{{ $loggedMhs->name }}</strong>,</p>
                            <p class="mb-3">
                                Kartu Rencana Studi (KRS) Anda untuk <strong>Semester ${semester}</strong> saat ini masih berstatus 
                                <span class="badge bg-secondary text-white">Draft</span> dan <strong>belum diajukan</strong>.
                            </p>
                            <div class="p-3 bg-light rounded border mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Total SKS Terpilih:</span>
                                    <strong class="text-primary">${totalSks} SKS</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Jumlah Mata Kuliah:</span>
                                    <strong>${totalMk} Mata Kuliah</strong>
                                </div>
                            </div>
                            <p class="mb-0 text-muted small">
                                ${isLocked 
                                    ? '<i class="fas fa-lock text-danger me-1"></i> <em>Pengisian KRS untuk semester ini sedang dikunci oleh akademik. Silakan hubungi bagian akademik jika memerlukan persetujuan.</em>' 
                                    : '<i class="fas fa-info-circle text-info me-1"></i> Mohon segera klik <strong>Ajukan KRS</strong> agar dapat diverifikasi dan disetujui oleh Dosen Penasehat / Akademik.'}
                            </p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    showDenyButton: !isLocked,
                    confirmButtonColor: '#206bc4',
                    confirmButtonText: '<i class="fas fa-list me-1"></i> Periksa KRS Dulu',
                    denyButtonColor: '#2fb344',
                    denyButtonText: '<i class="fas fa-paper-plane me-1"></i> Ajukan Sekarang',
                    cancelButtonColor: '#6c757d',
                    cancelButtonText: 'Nanti Saja',
                    allowOutsideClick: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = detailUrl;
                    } else if (result.isDenied && !isLocked) {
                        Swal.fire({
                            title: 'Mengajukan KRS...',
                            html: 'Mohon tunggu, sedang memproses pengajuan KRS Anda.',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });

                        fetch(submitUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                sessionStorage.removeItem(dismissedKey);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil Diajukan!',
                                    text: data.message || 'KRS Anda berhasil diajukan untuk diverifikasi.',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = detailUrl;
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Mengajukan',
                                    text: data.message || 'Terjadi kesalahan saat mengajukan KRS.'
                                });
                            }
                        })
                        .catch(err => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan jaringan atau server.'
                            });
                        });
                    } else {
                        sessionStorage.setItem(dismissedKey, 'true');
                    }
                });
            }, 600);
        }
    });
  </script>
  @endif
</body>

</html>
