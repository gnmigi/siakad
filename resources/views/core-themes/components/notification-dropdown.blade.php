@once('notification_dropdown_styles')
<style>
/* Notification dropdown container width */
.notif-dropdown-wrapper .dropdown-menu-card {
    width: 410px !important;
    max-width: 95vw !important;
    border-radius: 12px;
    overflow: hidden;
    z-index: 1060;
}
@media (max-width: 991.98px) {
    .notif-dropdown-wrapper .dropdown-menu-card {
        position: fixed !important;
        top: 62px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: calc(100vw - 24px) !important;
        max-width: 420px !important;
        right: auto !important;
    }
}

/* Category Filter Wrapper & Bar */
.notif-category-wrapper {
    display: flex;
    align-items: center;
    position: relative;
    padding: 4px 6px;
    background: rgba(0, 0, 0, 0.02);
    border-bottom: 1px solid var(--tblr-border-color, rgba(0, 0, 0, 0.08));
}

.notif-category-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 4px;
    overflow-x: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
    cursor: grab;
    user-select: none;
    scroll-behavior: smooth;
    flex: 1;
}
.notif-category-bar.is-dragging {
    cursor: grabbing;
    scroll-behavior: auto;
}
.notif-category-bar::-webkit-scrollbar {
    display: none;
}

.notif-scroll-btn {
    width: 24px !important;
    height: 24px !important;
    min-width: 24px !important;
    padding: 0 !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.92) !important;
    border: 1px solid rgba(0, 0, 0, 0.12) !important;
    color: var(--tblr-secondary, #6c757d) !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    z-index: 5;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
}
.notif-scroll-btn:hover {
    background: #ffffff !important;
    color: var(--tblr-primary, #206bc4) !important;
    transform: scale(1.1);
}

.notif-filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border-radius: 20px !important;
    padding: 3px 11px !important;
    font-size: 11.5px !important;
    font-weight: 500 !important;
    white-space: nowrap !important;
    line-height: 1.4 !important;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    background: rgba(0, 0, 0, 0.04) !important;
    color: var(--tblr-secondary, #6c757d) !important;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease !important;
}
.notif-filter-pill:hover {
    background: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.1) !important;
    color: var(--tblr-primary, #206bc4) !important;
}
.notif-filter-pill.active {
    background: var(--tblr-primary, #206bc4) !important;
    color: #ffffff !important;
    border-color: var(--tblr-primary, #206bc4) !important;
    box-shadow: 0 2px 6px rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.35) !important;
}
.notif-filter-pill .notif-cat-count {
    font-size: 10px;
    padding: 1px 5px;
    border-radius: 10px;
    background: rgba(0, 0, 0, 0.08);
}
.notif-filter-pill.active .notif-cat-count {
    background: rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}

/* Base transitions */
.notif-item {
    transition: background-color 0.15s ease;
}
.notif-item:hover {
    background-color: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.06);
}

/* Dark Mode Overrides for Perfect Visual Contrast */
[data-bs-theme="dark"] .notif-dropdown-wrapper .dropdown-menu-card,
.theme-dark .notif-dropdown-wrapper .dropdown-menu-card,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .dropdown-menu-card {
    background-color: #182234 !important;
    border-color: #283548 !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5) !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .card,
.theme-dark .notif-dropdown-wrapper .card,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .card {
    background-color: #182234 !important;
    color: #ffffff !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .card-header,
.theme-dark .notif-dropdown-wrapper .card-header,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .card-header {
    background-color: #151d2d !important;
    border-bottom: 1px solid #283548 !important;
}

[data-bs-theme="dark"] .notif-category-wrapper,
.theme-dark .notif-category-wrapper,
:root[data-bs-theme="dark"] .notif-category-wrapper {
    background-color: #131b29 !important;
    border-bottom: 1px solid #243044 !important;
}

[data-bs-theme="dark"] .notif-scroll-btn,
.theme-dark .notif-scroll-btn,
:root[data-bs-theme="dark"] .notif-scroll-btn {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
}
[data-bs-theme="dark"] .notif-scroll-btn:hover,
.theme-dark .notif-scroll-btn:hover,
:root[data-bs-theme="dark"] .notif-scroll-btn:hover {
    background: #28374d !important;
    color: #ffffff !important;
}

[data-bs-theme="dark"] .notif-filter-pill,
.theme-dark .notif-filter-pill,
:root[data-bs-theme="dark"] .notif-filter-pill {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #94a3b8 !important;
}
[data-bs-theme="dark"] .notif-filter-pill:hover,
.theme-dark .notif-filter-pill:hover,
:root[data-bs-theme="dark"] .notif-filter-pill:hover {
    background: #253349 !important;
    color: #f1f5f9 !important;
}
[data-bs-theme="dark"] .notif-filter-pill.active,
.theme-dark .notif-filter-pill.active,
:root[data-bs-theme="dark"] .notif-filter-pill.active {
    background: #3b82f6 !important;
    color: #ffffff !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.45) !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .card-footer,
.theme-dark .notif-dropdown-wrapper .card-footer,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .card-footer {
    background-color: #151d2d !important;
    border-top: 1px solid #283548 !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .list-group-item,
.theme-dark .notif-dropdown-wrapper .list-group-item,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .list-group-item {
    background-color: transparent !important;
    border-color: #222e42 !important;
    color: #f1f5f9 !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-card-title,
.theme-dark .notif-dropdown-wrapper .notif-card-title,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-card-title {
    color: #ffffff !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .text-body,
.theme-dark .notif-dropdown-wrapper .notif-item .text-body,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .text-body {
    color: #f8fafc !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .small,
.theme-dark .notif-dropdown-wrapper .notif-item .small,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .small {
    color: #cbd5e1 !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .notif-time-badge,
.theme-dark .notif-dropdown-wrapper .notif-item .notif-time-badge,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item .notif-time-badge {
    color: #94a3b8 !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item,
.theme-dark .notif-dropdown-wrapper .notif-item,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item {
    border-bottom: 1px solid #283548 !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item:hover,
.theme-dark .notif-dropdown-wrapper .notif-item:hover,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .notif-item:hover {
    background-color: rgba(255, 255, 255, 0.06) !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-clear-all-notif,
.theme-dark .notif-dropdown-wrapper .btn-clear-all-notif,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-clear-all-notif {
    color: #cbd5e1 !important;
    border-color: #334155 !important;
    background-color: transparent !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-clear-all-notif:hover,
.theme-dark .notif-dropdown-wrapper .btn-clear-all-notif:hover,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-clear-all-notif:hover {
    background-color: #334155 !important;
    color: #ffffff !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-mark-all-read-notif,
.theme-dark .notif-dropdown-wrapper .btn-mark-all-read-notif,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-mark-all-read-notif {
    color: #38bdf8 !important;
    border-color: #0284c7 !important;
    background-color: transparent !important;
}

[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-mark-all-read-notif:hover,
.theme-dark .notif-dropdown-wrapper .btn-mark-all-read-notif:hover,
:root[data-bs-theme="dark"] .notif-dropdown-wrapper .btn-mark-all-read-notif:hover {
    background-color: #0284c7 !important;
    color: #ffffff !important;
}

[data-bs-theme="dark"] .notif-close-btn,
.theme-dark .notif-close-btn,
:root[data-bs-theme="dark"] .notif-close-btn {
    filter: invert(1) brightness(180%) !important;
    opacity: 0.75;
}
</style>
@endonce

<div class="nav-item dropdown notif-dropdown-wrapper">
    <a href="#" class="nav-link px-0 notif-bell-trigger position-relative" data-bs-toggle="dropdown" tabindex="-1" data-bs-auto-close="outside" aria-expanded="false">
        <span class="visually-hidden">Show notifications</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
            <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
        </svg>
        <span class="badge bg-red notif-badge-indicator" aria-hidden="true" style="display: none; position: absolute; top: 0; right: 0; transform: translate(30%, -25%); font-size: 10px; min-width: 17px; height: 17px; padding: 2px 4px; border-radius: 10px; line-height: 13px;"></span>
    </a>
    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card p-0 shadow-lg">
        <div class="card border-0 mb-0">
            <!-- Header -->
            <div class="card-header d-flex align-items-center justify-content-between py-2 px-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold notif-card-title" style="font-size: 14px;">Notifikasi</span>
                    <span class="badge bg-primary-lt notif-count-pill" style="display: none; font-size: 11px;">0 Baru</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small notif-live-indicator d-flex align-items-center gap-1" style="font-size: 11px;" title="Real-time sinkron">
                        <span class="status-dot status-dot-animated bg-green" style="width: 6px; height: 6px;"></span> Live
                    </span>
                    <button type="button" class="btn-close ms-2 notif-close-btn" style="cursor: pointer; font-size: 10px;" title="Tutup"></button>
                </div>
            </div>

            <!-- Category Filter Tabs / Pills with Smooth Scroll Controls -->
            <div class="notif-category-wrapper">
                <button type="button" class="notif-scroll-btn notif-scroll-left" aria-label="Geser kiri" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6l6 6"/></svg>
                </button>

                <div class="notif-category-bar" id="notif-category-bar">
                    <button type="button" class="notif-filter-pill active" data-category="all">
                        <span>Semua</span>
                        <span class="notif-cat-count" data-cat="all">0</span>
                    </button>
                    @php
                        $userAuthObj = Auth::user();
                        $isFinUser = $userAuthObj && (
                            ($userAuthObj->raw_type == 2) || 
                            (isset($spref) && str_contains($spref, 'finance')) ||
                            (isset($userAuthObj->prefix) && str_contains($userAuthObj->prefix, 'finance'))
                        );
                    @endphp
                    @if(!$isFinUser)
                    <button type="button" class="notif-filter-pill" data-category="krs">
                        <span>KRS</span>
                        <span class="notif-cat-count" data-cat="krs" style="display: none;">0</span>
                    </button>
                    @endif
                    <button type="button" class="notif-filter-pill" data-category="akademik">
                        <span>Akademik</span>
                        <span class="notif-cat-count" data-cat="akademik" style="display: none;">0</span>
                    </button>
                    <button type="button" class="notif-filter-pill" data-category="pengumuman">
                        <span>Pengumuman</span>
                        <span class="notif-cat-count" data-cat="pengumuman" style="display: none;">0</span>
                    </button>
                    <button type="button" class="notif-filter-pill" data-category="keuangan">
                        <span>Keuangan</span>
                        <span class="notif-cat-count" data-cat="keuangan" style="display: none;">0</span>
                    </button>
                    <button type="button" class="notif-filter-pill" data-category="system">
                        <span>Sistem</span>
                        <span class="notif-cat-count" data-cat="system" style="display: none;">0</span>
                    </button>
                </div>

                <button type="button" class="notif-scroll-btn notif-scroll-right" aria-label="Geser kanan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6l-6 6"/></svg>
                </button>
            </div>
            
            <!-- List Items -->
            <div class="list-group list-group-flush list-group-hoverable notif-list-container" style="max-height: 380px; min-height: 110px; overflow-y: auto;">
                <div class="list-group-item text-center py-4 text-muted notif-loading-state">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                    <div class="small">Memuat notifikasi...</div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="card-footer py-2 px-3 border-top">
                <div class="row g-2">
                    <div class="col-6">
                        <button type="button" class="btn btn-sm btn-outline-secondary w-100 btn-clear-all-notif d-flex align-items-center justify-content-center gap-1" style="font-size: 12px;">
                            <i class="ti ti-trash"></i> Bersihkan Semua
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-sm btn-outline-primary w-100 btn-mark-all-read-notif d-flex align-items-center justify-content-center gap-1" style="font-size: 12px;">
                            <i class="ti ti-checks"></i> Tandai Dibaca
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@once('notification_dropdown_scripts')
<script src="{{ asset('js/in-app-notifications.js') }}?v=1.0.2" defer></script>
@endonce
