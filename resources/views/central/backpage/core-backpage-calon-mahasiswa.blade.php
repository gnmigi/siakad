<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @PwaHead

  <title>{{ (isset($menus) ? $menus . ' - ' : '') . (isset($pages) ? $pages : '') . ' - ' . ($academy ?? (isset($webs) && $webs->school_name ? $webs->school_name : config('app.name', 'SIAKAD'))) }}</title>
  <!-- PRECONNECT TO CDNs -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

  <!-- PAGE STYLES & GLOBAL MANDATORY STYLES -->
  <link href="{{ asset('dashboard') }}/dist/css/tabler.min.css" rel="stylesheet" />
  <!-- PLUGINS STYLES -->
  <link href="{{ asset('dist/assets/extensions/flatpickr/flatpickr.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.29.0/dist/tabler-icons.min.css"></noscript>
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
        position: sticky !important;
        top: 0 !important;
        z-index: 1020 !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
      }
      aside.navbar-vertical .container-fluid {
        position: relative !important;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        min-height: 60px !important;
        padding: 0 1rem !important;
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
        margin: 12px 0 !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
      }
      aside.navbar-vertical .navbar-toggler-icon {
        filter: brightness(100) !important;
      }
      aside.navbar-vertical .navbar-brand {
        position: absolute !important;
        left: 50% !important;
        top: 30px !important;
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
        margin: 12px 0 !important;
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
      aside.navbar-vertical .navbar-collapse {
        max-height: calc(100vh - 65px);
        overflow-y: auto;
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
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ ($user && $user->photo) ? $user->photo : asset('storage/images/profile/default.jpg') }})"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('camaba.profile-render') }}" class="dropdown-item">Profile</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('camaba.handle-logout') }}" class="dropdown-item text-danger fw-semibold" onclick="event.preventDefault(); document.getElementById('mobile-camaba-logout-form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline me-1 text-danger" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                            <path d="M9 12h12l-3 -3" />
                            <path d="M18 15l3 -3" />
                        </svg>
                        Logout
                    </a>
                    <form id="mobile-camaba-logout-form" action="{{ route('camaba.handle-logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>

        <!-- SIDEBAR MENU -->
        <div class="collapse navbar-collapse" id="sidebar-menu">
          <ul class="navbar-nav pt-lg-3">
            <li class="nav-item">
              <a class="nav-link {{ Route::is('camaba.dashboard-render')?'active':'' }}"
                 href="{{ route('camaba.dashboard-render') }}">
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
              <a class="nav-link {{ Route::is('camaba.profile-render')?'active':'' }}"
                 href="{{ route('camaba.profile-render') }}">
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
              <a class="nav-link {{ Route::is('camaba.requirements-render')?'active':'' }}"
                 href="{{ route('camaba.requirements-render') }}">
                <span class="nav-link-icon d-md-none d-lg-inline-block">
                  <!-- SVG Documents -->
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
                <span class="nav-link-title">Syarat Pendaftaran</span>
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
              <form id="logout-form" action="{{ route('camaba.handle-logout') }}" method="POST" style="display: none;">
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
              <a href="?theme=dark" class="nav-link px-0 hide-theme-dark me-3" title="Enable dark mode"
                 data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                </svg>
              </a>
              <!-- light mode -->
              <a href="?theme=light" class="nav-link px-0 hide-theme-light me-3" title="Enable light mode"
                 data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-1" width="24" height="24"
                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                  <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                </svg>
              </a>
              <!-- notifications -->
              <div class="nav-item dropdown me-3">
                <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications" data-bs-auto-close="outside" aria-expanded="false">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"/>
                    <path d="M9 17v1a3 3 0 0 0 6 0v-1"/>
                  </svg>
                  @php
                    $camabaNotifData = \Illuminate\Support\Facades\Cache::remember('camaba_header_notifications', 300, function () {
                        try {
                            $count = \App\Models\Publikasi\Pengumuman::where('status', 'Publish')->count();
                            $items = collect();

                            $pengumuman = \App\Models\Publikasi\Pengumuman::where('status', 'Publish')
                                ->latest()
                                ->take(3)
                                ->get();
                            foreach ($pengumuman as $item) {
                                $items->push([
                                    'type' => 'pengumuman',
                                    'title' => 'Pengumuman: ' . $item->name,
                                    'description' => strip_tags($item->content ?? $item->description ?? ''),
                                    'url' => '#',
                                    'date' => $item->created_at,
                                    'status' => 'red'
                                ]);
                            }

                            $berita = \App\Models\Publikasi\Berita::where('status', 'Publish')
                                ->latest()
                                ->take(2)
                                ->get();
                            foreach ($berita as $item) {
                                $items->push([
                                    'type' => 'berita',
                                    'title' => 'Info: ' . $item->name,
                                    'description' => strip_tags($item->content ?? $item->description ?? ''),
                                    'url' => '#',
                                    'date' => $item->created_at,
                                    'status' => 'green'
                                ]);
                            }

                            return [
                                'count' => $count,
                                'notifications' => $items->sortByDesc('date')->take(4)->values(),
                            ];
                        } catch (\Exception $e) {
                            return ['count' => 0, 'notifications' => collect()];
                        }
                    });
                    $notificationCount = $camabaNotifData['count'];
                    $notifications = $camabaNotifData['notifications'];
                  @endphp
                  @if($notificationCount > 0)
                    <span class="badge bg-red"></span>
                  @endif
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Pengumuman Terbaru</h3>
                    </div>
                    <div class="list-group list-group-flush list-group-hoverable">
                      
                      @forelse($notifications as $notification)
                        <div class="list-group-item">
                          <div class="row align-items-center">
                            <div class="col-auto">
                              <span class="status-dot @if($notification['status'] == 'red') status-dot-animated bg-red @elseif($notification['status'] == 'green') status-dot-animated bg-green @elseif($notification['status'] == 'yellow') status-dot-animated bg-yellow @elseif($notification['status'] == 'blue') status-dot-animated bg-blue @else @endif d-block"></span>
                            </div>
                            <div class="col text-truncate">
                              <a href="{{ $notification['url'] }}" class="text-body d-block">{{ $notification['title'] }}</a>
                              <div class="d-block text-secondary text-truncate mt-n1">{{ Str::limit($notification['description'], 60) }}</div>
                            </div>
                            <div class="col-auto">
                              <a href="{{ $notification['url'] }}" class="list-group-item-actions">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted icon-2" width="24" height="24"
                                     viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                     stroke-linecap="round" stroke-linejoin="round">
                                  <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                                </svg>
                              </a>
                            </div>
                          </div>
                        </div>
                      @empty
                        <div class="list-group-item">
                          <div class="row align-items-center">
                            <div class="col text-center">
                              <div class="text-muted">Tidak ada notifikasi terbaru</div>
                            </div>
                          </div>
                        </div>
                      @endforelse
                    </div><!-- /.list-group -->
                  </div>
                </div>
              </div>

            </div> <!-- /.tools group -->

            <!-- avatar -->
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar avatar-sm" style="background-image:url({{ $user?->photo ?? asset('storage/images/profile/default.jpg') }})"></span>
                <div class="d-none d-xl-block ps-2">
                    <div>{{ $user?->name ?? 'Calon Mahasiswa' }}</div>
                    <div class="mt-1 small text-secondary">{{ $user?->code ?? 'Pendaftar' }}</div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <a href="{{ route('camaba.profile-render') }}" class="dropdown-item">Profile</a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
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
                <li class="list-inline-item"><a href="#" class="link-secondary">Support</a></li>
                <li class="list-inline-item"><a href="#" class="link-secondary">Docs</a></li>
              </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              &copy; {{ date('Y') }} {{ $webs->school_name }}.
            </div>
          </div>
        </div>
      </footer>

    </div><!-- /.page-wrapper -->
  </div><!-- /.page -->

  <!-- SCRIPTS -->
  <script src="{{ asset('dashboard') }}/dist/js/tabler.min.js"></script>
  @include('core-themes.components.top-progress-bar')
  @yield('custom-js')
</body>

</html>
