/**
 * Realtime In-App Notifications Manager for SIAKAD
 * Supports category tabs, stable timestamps, instant dismiss/clear, mark all read, dark mode, and live polling.
 */
(function() {
    'use strict';

    if (window._siakadNotificationManagerLoaded) {
        return;
    }
    window._siakadNotificationManagerLoaded = true;

    const FETCH_INTERVAL_MS = 25000;
    let isFetching = false;
    let pollTimer = null;
    let cachedNotifications = [];
    let currentCategory = 'all';

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function formatTimeAgo(dateString) {
        if (!dateString) return '';
        try {
            const now = new Date();
            const past = new Date(dateString);
            const diffSec = Math.floor((now - past) / 1000);

            if (diffSec < 45) return 'Baru saja';
            if (diffSec < 3600) return `${Math.floor(diffSec / 60)} mnt lalu`;
            if (diffSec < 86400) return `${Math.floor(diffSec / 3600)} jam lalu`;
            if (diffSec < 172800) return 'Kemarin';

            const day = String(past.getDate()).padStart(2, '0');
            const month = String(past.getMonth() + 1).padStart(2, '0');
            return `${day}/${month}`;
        } catch (e) {
            return '';
        }
    }

    function getEmptyHtml(category) {
        const msg = (category && category !== 'all') 
            ? `Tidak ada notifikasi untuk kategori ${category.toUpperCase()}`
            : 'Tidak ada notifikasi baru';

        return `
            <div class="list-group-item text-center py-4 text-muted notif-empty-state" style="background: transparent; border: none;">
                <div class="mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-muted opacity-50">
                        <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"></path>
                        <path d="M9 17v1a3 3 0 0 0 6 0v-1"></path>
                        <line x1="3" y1="3" x2="21" y2="21"></line>
                    </svg>
                </div>
                <div class="small fw-medium" style="color: var(--tblr-secondary, #6c757d);">${escapeHtml(msg)}</div>
            </div>
        `;
    }

    function updateCategoryPills(categories) {
        if (!categories) return;

        document.querySelectorAll('.notif-cat-count').forEach(badge => {
            const cat = badge.getAttribute('data-cat');
            const count = categories[cat] || 0;
            badge.textContent = count;
            if (count > 0 || cat === 'all') {
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        });
    }

    function renderFilteredList() {
        const containers = document.querySelectorAll('.notif-list-container');
        containers.forEach(container => {
            const filtered = (currentCategory === 'all') 
                ? cachedNotifications 
                : cachedNotifications.filter(item => (item.category || 'system') === currentCategory);

            if (!filtered || filtered.length === 0) {
                container.innerHTML = getEmptyHtml(currentCategory);
                return;
            }

            let html = '';
            filtered.forEach(item => {
                const isUnread = !item.is_read;
                const dotColor = item.color || (isUnread ? 'red' : 'green');
                const bgStyle = isUnread 
                    ? 'background-color: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.08);' 
                    : 'background-color: transparent;';
                
                const timeStr = item.time_ago || formatTimeAgo(item.created_at);

                html += `
                    <div class="list-group-item notif-item position-relative py-2 px-3" 
                         data-id="${item.id}" 
                         data-url="${escapeHtml(item.url || '')}" 
                         data-category="${escapeHtml(item.category || 'system')}"
                         data-unread="${isUnread ? '1' : '0'}"
                         style="cursor: pointer; transition: background-color 0.15s ease, opacity 0.2s ease, transform 0.2s ease; ${bgStyle} border-bottom: 1px solid var(--tblr-border-color, rgba(0,0,0,0.06));">
                        <div class="row align-items-start g-2">
                            <div class="col-auto pt-1">
                                <span class="status-dot ${isUnread ? 'status-dot-animated bg-' + dotColor : 'bg-secondary'} d-block"></span>
                            </div>
                            <div class="col notif-clickable-area" style="min-width: 0;">
                                <div class="d-flex align-items-baseline justify-content-between mb-1 gap-2">
                                    <div class="fw-bold text-truncate" style="font-size: 13px; color: ${isUnread ? 'var(--tblr-primary, #206bc4)' : 'inherit'};">
                                        ${escapeHtml(item.title)}
                                    </div>
                                    <small class="text-muted text-nowrap notif-time-badge" style="font-size: 11px; flex-shrink: 0;">
                                        ${escapeHtml(timeStr)}
                                    </small>
                                </div>
                                <div class="small mb-0 notif-item-msg text-secondary" style="font-size: 12px; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    ${escapeHtml(item.message)}
                                </div>
                            </div>
                            <div class="col-auto pt-1">
                                <button type="button" class="btn btn-icon btn-sm btn-ghost-secondary rounded-circle btn-dismiss-notif" 
                                        data-id="${item.id}" 
                                        title="Hapus notifikasi" 
                                        style="width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center; border: none; background: transparent;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--tblr-secondary, #6c757d);">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        });
    }

    function renderNotifications(items, unreadCount, categories) {
        cachedNotifications = items || [];

        // Update bell badges
        document.querySelectorAll('.notif-badge-indicator').forEach(badge => {
            if (unreadCount > 0) {
                badge.style.display = 'inline-block';
                badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                badge.classList.add('status-dot-animated');
            } else {
                badge.style.display = 'none';
                badge.classList.remove('status-dot-animated');
            }
        });

        // Update count pills in header
        document.querySelectorAll('.notif-count-pill').forEach(pill => {
            if (unreadCount > 0) {
                pill.style.display = 'inline-block';
                pill.textContent = `${unreadCount} Baru`;
            } else {
                pill.style.display = 'none';
            }
        });

        // Update category counts
        updateCategoryPills(categories);

        // Render current category view
        renderFilteredList();
        setTimeout(updateScrollButtons, 100);
    }

    async function fetchNotifications() {
        if (isFetching) return;
        isFetching = true;

        try {
            const response = await fetch('/notifications/fetch', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Fetch failed');
            const data = await response.json();

            if (data.success) {
                renderNotifications(data.notifications, data.unread_count, data.categories);
            }
        } catch (err) {
            console.warn('[SIAKAD Notif] fetch error:', err.message);
        } finally {
            isFetching = false;
        }
    }

    async function markAsRead(id) {
        try {
            await fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });
        } catch (e) {
            // Silently fail
        }
    }

    async function clearNotification(id) {
        try {
            await fetch(`/notifications/${id}/clear`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });
        } catch (e) {
            // Silently fail
        }
    }

    async function markAllAsRead() {
        try {
            const response = await fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                // Update local cache
                cachedNotifications.forEach(item => { item.is_read = true; });
                renderNotifications(cachedNotifications, 0, null);
            }
        } catch (e) {
            console.error('[SIAKAD Notif] Mark all read error:', e);
        }
    }

    async function clearAllNotifications() {
        try {
            const response = await fetch('/notifications/clear-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                cachedNotifications = [];
                renderNotifications([], 0, { all: 0, krs: 0, pengumuman: 0, keuangan: 0, system: 0 });
            }
        } catch (e) {
            console.error('[SIAKAD Notif] Clear all error:', e);
        }
    }

    function updateScrollButtons() {
        const catBar = document.getElementById('notif-category-bar');
        const leftBtn = document.querySelector('.notif-scroll-left');
        const rightBtn = document.querySelector('.notif-scroll-right');
        if (!catBar || !leftBtn || !rightBtn) return;

        const maxScroll = catBar.scrollWidth - catBar.clientWidth;
        if (maxScroll <= 2) {
            leftBtn.style.display = 'none';
            rightBtn.style.display = 'none';
            return;
        }

        leftBtn.style.display = (catBar.scrollLeft > 6) ? 'flex' : 'none';
        rightBtn.style.display = (catBar.scrollLeft < maxScroll - 6) ? 'flex' : 'none';
    }

    function initEventHandlers() {
        // 1. Category Filter Pill Click
        document.addEventListener('click', function(e) {
            const pill = e.target.closest('.notif-filter-pill');
            if (pill) {
                e.preventDefault();
                e.stopPropagation();

                document.querySelectorAll('.notif-filter-pill').forEach(p => p.classList.remove('active'));
                pill.classList.add('active');

                // Smoothly center the active pill
                pill.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                setTimeout(updateScrollButtons, 300);

                currentCategory = pill.getAttribute('data-category') || 'all';
                renderFilteredList();
            }
        });

        // 2. Category Bar Arrow Scroll Buttons
        document.addEventListener('click', function(e) {
            const leftBtn = e.target.closest('.notif-scroll-left');
            if (leftBtn) {
                e.preventDefault();
                e.stopPropagation();
                const bar = document.getElementById('notif-category-bar');
                if (bar) {
                    bar.scrollBy({ left: -120, behavior: 'smooth' });
                    setTimeout(updateScrollButtons, 250);
                }
                return;
            }

            const rightBtn = e.target.closest('.notif-scroll-right');
            if (rightBtn) {
                e.preventDefault();
                e.stopPropagation();
                const bar = document.getElementById('notif-category-bar');
                if (bar) {
                    bar.scrollBy({ left: 120, behavior: 'smooth' });
                    setTimeout(updateScrollButtons, 250);
                }
                return;
            }
        });

        // 3. Category Bar Mouse Drag and Mouse Wheel
        const catBar = document.getElementById('notif-category-bar');
        if (catBar) {
            let isDown = false;
            let startX = 0;
            let scrollStartLeft = 0;
            let hasDragged = false;

            // Mouse wheel horizontally
            catBar.addEventListener('wheel', function(e) {
                if (e.deltaY !== 0) {
                    e.preventDefault();
                    catBar.scrollLeft += (e.deltaY * 0.9);
                    updateScrollButtons();
                }
            }, { passive: false });

            // Drag to scroll
            catBar.addEventListener('mousedown', function(e) {
                isDown = true;
                hasDragged = false;
                catBar.classList.add('is-dragging');
                startX = e.pageX - catBar.offsetLeft;
                scrollStartLeft = catBar.scrollLeft;
            });

            catBar.addEventListener('mouseleave', function() {
                isDown = false;
                catBar.classList.remove('is-dragging');
            });

            catBar.addEventListener('mouseup', function() {
                isDown = false;
                catBar.classList.remove('is-dragging');
            });

            catBar.addEventListener('mousemove', function(e) {
                if (!isDown) return;
                const x = e.pageX - catBar.offsetLeft;
                const walk = (x - startX) * 1.4;
                if (Math.abs(walk) > 4) {
                    hasDragged = true;
                }
                catBar.scrollLeft = scrollStartLeft - walk;
                updateScrollButtons();
            });

            catBar.addEventListener('scroll', updateScrollButtons);
        }

        // When dropdown opens, compute scroll button states
        document.addEventListener('shown.bs.dropdown', function(e) {
            if (e.target.closest('.notif-dropdown-wrapper')) {
                updateScrollButtons();
            }
        });

        // 4. Click Notification Item Area (Mark Read & Navigate)
        document.addEventListener('click', function(e) {
            const clickArea = e.target.closest('.notif-clickable-area');
            if (!clickArea) return;

            const item = clickArea.closest('.notif-item');
            if (!item) return;

            const id = item.getAttribute('data-id');
            const url = item.getAttribute('data-url');
            const isUnread = item.getAttribute('data-unread') === '1';

            if (isUnread && id) {
                markAsRead(id);
                // Mark locally
                const cached = cachedNotifications.find(x => String(x.id) === String(id));
                if (cached) cached.is_read = true;
                item.setAttribute('data-unread', '0');
                item.style.backgroundColor = 'transparent';
                const dot = item.querySelector('.status-dot');
                if (dot) {
                    dot.className = 'status-dot bg-secondary d-block';
                }
            }

            if (url && url !== '#' && url !== 'javascript:void(0);') {
                window.location.href = url;
            }
        });

        // 5. Dismiss Single Notification [x]
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-dismiss-notif');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            const item = btn.closest('.notif-item');
            if (!item) return;

            const id = btn.getAttribute('data-id');

            // Smooth fade-out animation
            item.style.opacity = '0';
            item.style.transform = 'translateX(20px)';
            setTimeout(() => {
                item.remove();
                cachedNotifications = cachedNotifications.filter(x => String(x.id) !== String(id));

                // Recalculate categories
                const catCounts = { all: cachedNotifications.length, krs: 0, pengumuman: 0, keuangan: 0, system: 0 };
                let unread = 0;
                cachedNotifications.forEach(x => {
                    const c = x.category || 'system';
                    if (catCounts[c] !== undefined) catCounts[c]++;
                    else catCounts.system++;
                    if (!x.is_read) unread++;
                });

                renderNotifications(cachedNotifications, unread, catCounts);
            }, 180);

            if (id) {
                clearNotification(id);
            }
        });

        // 6. Clear All Button
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-clear-all-notif');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            clearAllNotifications();
        });

        // 7. Mark All Read Button
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-mark-all-read-notif');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            markAllAsRead();
        });

        // 8. Close Dropdown Button
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.notif-close-btn');
            if (!btn) return;

            e.preventDefault();
            const dropdownEl = btn.closest('.dropdown');
            if (dropdownEl) {
                const trigger = dropdownEl.querySelector('[data-bs-toggle="dropdown"]');
                if (trigger && typeof bootstrap !== 'undefined') {
                    const inst = bootstrap.Dropdown.getInstance(trigger);
                    if (inst) inst.hide();
                }
            }
        });
    }

    // Start polling & initial fetch
    function init() {
        initEventHandlers();
        // Defer initial fetch so it does not compete with LCP and initial assets
        setTimeout(fetchNotifications, 1500);

        if (pollTimer) clearInterval(pollTimer);
        pollTimer = setInterval(fetchNotifications, FETCH_INTERVAL_MS);

        // Refetch when tab regains focus
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                fetchNotifications();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
