@php
    $user = $user ?? $dosen ?? \Illuminate\Support\Facades\Auth::guard('dosen')->user() ?? \Illuminate\Support\Facades\Auth::user();
    $spref = $spref ?? 'dosen.';
    $webs = $webs ?? \App\Models\Pengaturan\WebSetting::getSettings();
@endphp
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>@yield('title', trim(($pages ?? $menus ?? 'Portal Dosen') . ' - ' . ($webs->school_apps ?? 'SIAKAD')))</title>
  <meta name="description" content="{{ $webs->school_name ?? 'Portal Akademik Dosen & Asdos' }}" />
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
        --tblr-navbar-vertical-width: 17rem;
      }
      .navbar-vertical.navbar-expand-lg {
        width: 17rem !important;
      }
      .navbar-vertical.navbar-expand-lg ~ .page-wrapper {
        margin-left: 17rem !important;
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

      .navbar-vertical .dropdown-item {
        white-space: normal !important;
        word-break: normal;
        padding-top: 0.45rem !important;
        padding-bottom: 0.45rem !important;
        line-height: 1.35;
      }
      .navbar-vertical .dropdown-item .nav-link-icon {
        margin-right: 0.6rem !important;
        min-width: 1.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    /* Dark-mode WCAG AA contrast improvements */
    html[data-bs-theme="dark"] {
      --tblr-muted: #94a3b8;
      --tblr-secondary-color: #94a3b8;
    }
    html[data-bs-theme="dark"] .text-muted,
    html[data-bs-theme="dark"] .text-secondary {
      color: #94a3b8 !important;
    }
    html[data-bs-theme="dark"] .text-primary {
      color: #60a5fa !important;
    }
    html[data-bs-theme="dark"] .bg-blue-lt,
    html[data-bs-theme="dark"] .badge.bg-blue-lt {
      background-color: rgba(59, 130, 246, 0.22) !important;
      color: #bfdbfe !important;
    }
    html[data-bs-theme="dark"] .bg-azure-lt,
    html[data-bs-theme="dark"] .badge.bg-azure-lt {
      background-color: rgba(14, 165, 233, 0.22) !important;
      color: #bae6fd !important;
    }
    html[data-bs-theme="dark"] .btn-info {
      background-color: #0369a1 !important;
      border-color: #0369a1 !important;
      color: #ffffff !important;
    }
    html[data-bs-theme="dark"] .btn-info:hover {
      background-color: #075985 !important;
      border-color: #075985 !important;
    }
    html[data-bs-theme="dark"] .text-danger {
      color: #f87171 !important;
    }
    html[data-bs-theme="dark"] .btn-success {
      background-color: #15803d !important;
      border-color: #15803d !important;
      color: #ffffff !important;
    }
    html[data-bs-theme="dark"] .btn-success:hover {
      background-color: #166534 !important;
      border-color: #166534 !important;
    }
    html[data-bs-theme="dark"] .bg-teal,
    html[data-bs-theme="dark"] .badge.bg-teal {
      background-color: #0f766e !important;
      color: #ffffff !important;
      --tblr-badge-color: #ffffff;
    }
    html[data-bs-theme="dark"] .bg-teal-lt,
    html[data-bs-theme="dark"] .badge.bg-teal-lt {
      background-color: rgba(20, 184, 166, 0.22) !important;
      color: #99f6e4 !important;
      --tblr-badge-color: #99f6e4;
    }
    html[data-bs-theme="dark"] .breadcrumb-item a,
    html[data-bs-theme="dark"] .breadcrumb-item.active,
    html[data-bs-theme="dark"] footer.footer,
    html[data-bs-theme="dark"] footer.footer .link-secondary,
    html[data-bs-theme="dark"] footer.footer .text-secondary {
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
                <a href="?theme=dark" class="nav-link mobile-theme-btn-dark" title="Enable dark mode" aria-label="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                    </svg>
                </a>
                <a href="?theme=light" class="nav-link mobile-theme-btn-light" title="Enable light mode" aria-label="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                    </svg>
                </a>
            </div>
            @include('core-themes.components.notification-dropdown')
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ ($user && !empty($user->photo)) ? $user->photo : asset('storage/images/profile/default.jpg') }})"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route($spref.'profile-render') }}" class="dropdown-item">Profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('dosen.handle-logout') }}" class="dropdown-item text-danger fw-semibold" onclick="event.preventDefault(); document.getElementById('mobile-dsn-logout-form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1 text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                            <path d="M9 12h12l-3 -3" />
                            <path d="M18 15l3 -3" />
                        </svg>
                        Logout
                    </a>
                    <form id="mobile-dsn-logout-form" action="{{ route('auth.handle-logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>

        <!-- SIDEBAR MENU -->
        <div class="collapse navbar-collapse" id="sidebar-menu">
          <ul class="navbar-nav pt-lg-3">
            @if($user && (int)$user->raw_type === 2)
            <!-- SIDEBAR UNTUK ASISTEN DOSEN -->
            <li class="nav-item">
              <a class="nav-link {{ Route::is('asdos.dashboard-render')?'active':'' }}"
                 href="{{ route('asdos.dashboard-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                  </svg>
                </span>
                <span class="nav-link-title">Dashboard Asdos</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('asdos.profile-render')?'active':'' }}"
                 href="{{ route('asdos.profile-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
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
              <a class="nav-link {{ Route::is('dosen.absensi-kelas.*')?'active':'' }}"
                 href="{{ route('dosen.absensi-kelas.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 14l2 2l4 -4" />
                  </svg>
                </span>
                <span class="nav-link-title">Absensi Kelas</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('asdos.rekap-tugas')?'active':'' }}"
                 href="{{ route('asdos.rekap-tugas') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 12l2 2l4 -4" />
                  </svg>
                </span>
                <span class="nav-link-title">Rekap Tugas</span>
              </a>
            </li>
            @else
            <!-- SIDEBAR UNTUK DOSEN REGULER -->
            <li class="nav-item">
              <a class="nav-link {{ Route::is($spref.'dashboard-render')?'active':'' }}"
                 href="{{ route($spref.'dashboard-render') }}">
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
              <a class="nav-link {{ Route::is($spref.'profile-render')?'active':'' }}"
                 href="{{ route($spref.'profile-render') }}">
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
            <!-- <li class="nav-item">
              <a class="nav-link {{ Route::is($spref.'absensi-render')?'active':'' }}"
                 href="{{ route($spref.'absensi-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                    <path d="M15 19l2 2l4 -4" />
                  </svg>
                </span>
                <span class="nav-link-title">Absensi</span>
              </a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link {{ Route::is('dosen.absensi-kelas.*')?'active':'' }}"
                 href="{{ route('dosen.absensi-kelas.index') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                    <path d="M9 14l2 2l4 -4" />
                  </svg>
                </span>
                <span class="nav-link-title">Absensi Kelas</span>
              </a>
            </li> -->
            <li class="nav-item">
              <a class="nav-link {{ Route::is($spref.'mata-kuliah-render')?'active':'' }}"
                 href="{{ route($spref.'mata-kuliah-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Mata Kuliah -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                    <path d="M10 14l2 2l4 -4" />
                    <path d="M14 4v4a2 2 0 0 0 2 2h4" />
                  </svg>
                </span>
                <span class="nav-link-title">Mata Kuliah</span>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ Route::is($spref.'nilai.*')?'active':'' }}" href="#navbar-nilai" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="false">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Nilai -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M9 11h6l-6 -6v6z" />
                    <path d="M13 21h-7a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h7l5 5v4" />
                    <path d="M16 19h6" />
                    <path d="M19 16v6" />
                  </svg>
                </span>
                <span class="nav-link-title">Kelola Nilai</span>
              </a>
              <div class="dropdown-menu">
                <div class="dropdown-menu-columns">
                  <div class="dropdown-menu-column">
                    <a class="dropdown-item {{ Route::is($spref.'nilai.input-render')?'active':'' }}" href="{{ route($spref.'nilai.input-render') }}">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <path d="M12 5l0 14" />
                          <path d="M5 12l14 0" />
                        </svg>
                      </span>
                      Input Nilai
                    </a>
                    <a class="dropdown-item {{ Route::is($spref.'nilai.rekap-render')?'active':'' }}" href="{{ route($spref.'nilai.rekap-render') }}">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                          <path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                          <path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                          <path d="M4 20l14 0" />
                        </svg>
                      </span>
                      Rekap Nilai
                    </a>
                    <a class="dropdown-item {{ Route::is($spref.'nilai.upload-render')?'active':'' }}" href="{{ route($spref.'nilai.upload-render') }}">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                          <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                          <path d="M12 11v6" />
                          <path d="M9.5 13.5l2.5 -2.5l2.5 2.5" />
                        </svg>
                      </span>
                      Upload Nilai
                    </a>
                  </div>
                </div>
              </div>
            </li>

            {{-- MENU KHUSUS RISALAH ILMIAH & MUNAQASYAH --}}
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ Route::is('dosen.risalah.*')?'active':'' }}" href="#navbar-risalah" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ Route::is('dosen.risalah.*') ? 'true' : 'false' }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" />
                    <path d="M3 6l0 13" />
                    <path d="M12 6l0 13" />
                    <path d="M21 6l0 13" />
                  </svg>
                </span>
                <span class="nav-link-title">Risalah & Munaqasyah</span>
              </a>
              <div class="dropdown-menu {{ Route::is('dosen.risalah.*') ? 'show' : '' }}">
                <div class="dropdown-menu-columns">
                  <div class="dropdown-menu-column">
                    @if($user && $user->is_penasehat)
                      <a class="dropdown-item {{ Route::is('dosen.risalah.perwalian*')?'active':'' }}" href="{{ route('dosen.risalah.perwalian') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                            <path d="M15 19l2 2l4 -4" />
                          </svg>
                        </span>
                        Perwalian (ACC Judul)
                      </a>
                    @endif

                    <a class="dropdown-item {{ Route::is('dosen.risalah.bimbingan*')?'active':'' }}" href="{{ route('dosen.risalah.bimbingan') }}">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-teal" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <path d="M6 4h11a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-11a1 1 0 0 1 -1 -1v-14a1 1 0 0 1 1 -1m3 0v18" />
                          <path d="M13 8h2" />
                          <path d="M13 12h2" />
                        </svg>
                      </span>
                      Bimbingan Risalah (Dospem)
                    </a>

                    @if($user && $user->is_kaprodi)
                      <a class="dropdown-item {{ Route::is('dosen.risalah.kaprodi*')?'active':'' }}" href="{{ route('dosen.risalah.kaprodi') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 6l4 6l5 -4l-2 10h-14l-2 -10l5 4z" />
                            <path d="M12 16a1 1 0 1 0 0 -2a1 1 0 0 0 0 2z" />
                          </svg>
                        </span>
                        Manajemen Risalah (Kaprodi)
                      </a>
                    @endif

                    <a class="dropdown-item {{ Route::is('dosen.risalah.penguji*')?'active':'' }}" href="{{ route('dosen.risalah.penguji') }}">
                      <span class="nav-link-icon d-md-none d-lg-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-purple" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <path d="M22 9l-10 -4l-10 4l10 4l10 -4v6" />
                          <path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4" />
                        </svg>
                      </span>
                      Dewan Penguji Munaqasyah
                    </a>
                  </div>
                </div>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">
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
              <form id="mobile-logout-form" action="{{ route('auth.handle-logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </li>
            @endif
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
              <!-- notifications -->
              @include('core-themes.components.notification-dropdown')<!-- /.dropdown -->

              <!-- apps -->
              <div class="nav-item dropdown">
                <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open app menu">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                       viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                       stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                    <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                    <path d="M14 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" />
                    <path d="M14 7l6 0" /><path d="M17 4l0 6" />
                  </svg>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                  <div class="card">
                    <div class="card-header">
                      <div class="card-title">Aplikasi Kampus</div>
                      <div class="card-actions btn-actions">
                        <button type="button" onclick="showAppUnderDev('Pengaturan Integrasi')" class="btn-action border-0 bg-transparent" title="Pengaturan" aria-label="Pengaturan">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                               viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                               stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37z" />
                            <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                          </svg>
                        </button>
                      </div>
                    </div>
                    <div class="card-body scroll-y p-2" style="max-height:50vh">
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
                            <span class="h5">E‑Learning</span>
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
                              <path d="M14 9l4 -1" /><path d="M16 16l3.923 -.98" />
                            </svg>
                            <span class="h5">Perpustakaan</span>
                          </button>
                        </div>
                        <div class="col-4">
                          <button type="button" onclick="showAppUnderDev('Laboratorium')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-test-pipe w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M20 8.04l-12.122 12.124a2.857 2.857 0 1 1 -4.041 -4.04l12.122 -12.124" />
                              <path d="M7 13h8" /><path d="M19 15l1.5 1.6a2 2 0 1 1 -3 0l1.5 -1.6z" /><path d="M15 3l6 6" />
                            </svg>
                            <span class="h5">Laboratorium</span>
                          </button>
                        </div>
                        <div class="col-4">
                          <button type="button" onclick="showAppUnderDev('Portal Kemahasiswaan')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                            </svg>
                            <span class="h5">Kemahasiswaan</span>
                          </button>
                        </div>
                        <div class="col-4">
                          <button type="button" onclick="showAppUnderDev('Portal Keuangan')" class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable border-0 bg-transparent w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-wallet w-6 h-6 mx-auto mb-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" /><path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" />
                            </svg>
                            <span class="h5">Keuangan</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div><!-- /.card -->
                </div><!-- /.dropdown-menu -->
              </div><!-- /.dropdown -->

            </div> <!-- /.tools group -->

            <!-- avatar -->
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar avatar-sm" style="background-image:url({{ ($user && !empty($user->photo)) ? $user->photo : asset('storage/images/profile/default.jpg') }})"></span>
                <div class="d-none d-xl-block ps-2">
                    <div>{{ $user ? $user->name : 'Dosen' }}</div>
                    <div class="mt-1 small text-secondary">{{ $user ? ($user->numb_nidn ?? $user->email ?? 'Dosen') : '' }}</div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <button type="button" onclick="showDosenStatus()" class="dropdown-item">Status</button>
                <a href="{{ route($spref.'profile-render') }}" class="dropdown-item">Profile</a>
                <button type="button" onclick="showFeedbackNotice()" class="dropdown-item">Feedback</button>
                <div class="dropdown-divider"></div>
                <button type="button" onclick="showDosenSettingsNotice()" class="dropdown-item">Settings</button>
                <a href="{{ route('dosen.handle-logout') }}" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('auth.handle-logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
              </div>
            </div>

          </div><!-- /.navbar-nav -->

        </div><!-- /.container-xl -->
      </header>
      <!-- END NAVBAR -->

      <!-- MAIN CONTENT -->
      <main class="page-body">
        <div class="container-xl">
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
  <script src="{{ asset('dashboard') }}/dist/js/tabler.min.js"></script>
  <script src="{{ asset('dist/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>
  <script>
      function showDosenStatus() {
          Swal.fire({
              title: 'Status Akun Dosen',
              html: `
                  <div style="text-align: left; font-size: 0.95rem; line-height: 1.8; padding: 6px 12px;">
                      <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                          <span class="text-muted">Nama:</span>
                          <strong>{{ $user ? $user->name : '-' }}</strong>
                      </div>
                      <div style="display:flex; justify-content:space-between; border-bottom:1px solid rgba(125,125,125,0.2); padding-bottom:6px; margin-bottom:8px;">
                          <span class="text-muted">NIDN:</span>
                          <span>{{ $user ? ($user->numb_nidn ?? '-') : '-' }}</span>
                      </div>
                      <div style="display:flex; justify-content:space-between; align-items:center; padding-top:4px;">
                          <span class="text-muted">Status Akun:</span>
                          <span class="badge bg-success text-white" style="padding:4px 10px; border-radius:12px;">
                              {{ $user ? $user->type : 'Dosen Aktif' }}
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

      function showDosenSettingsNotice() {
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
                  window.location.href = "{{ route($spref.'profile-render') }}";
              }
          });
      }
  </script>
  @include('core-themes.components.top-progress-bar')
  @yield('custom-js')
</body>

</html>
