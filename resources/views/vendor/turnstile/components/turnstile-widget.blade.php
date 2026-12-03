@props([
    'callback' => '',
    'errorCallback' => '',
    'theme' => 'auto',
    'language' => 'en-US',
    'size' => 'normal',
    'hasError' => false,
])

@php
    $widgetUid = 'cf_ts_' . \Illuminate\Support\Str::random(8);
    $serverHasError = filter_var($hasError, FILTER_VALIDATE_BOOLEAN)
        || (isset($errors) && $errors->has('cf-turnstile-response'));
@endphp

<div class="cf-turnstile-wrapper" id="{{ $widgetUid }}_wrapper" data-turnstile-wrapper="1">
    {{-- Loading state while Cloudflare script/widget initializes --}}
    <div id="{{ $widgetUid }}_loading" class="d-flex align-items-center gap-2 text-secondary small py-2 px-3 border rounded mb-2" style="background-color: var(--tblr-bg-surface-secondary, #f8fafc);">
        <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
        <span>Memuat verifikasi keamanan...</span>
    </div>

    {{-- Turnstile widget container --}}
    <div id="{{ $widgetUid }}" {{ $attributes->merge([
        'class' => 'cf-turnstile',
        'data-sitekey' => config('turnstile.turnstile_site_key'),
        'data-callback' => $widgetUid . '_onSuccess',
        'data-error-callback' => $widgetUid . '_onError',
        'data-expired-callback' => $widgetUid . '_onExpired',
        'data-timeout-callback' => $widgetUid . '_onTimeout',
        'data-theme' => $theme,
        'data-language' => $language,
        'data-size' => $size,
    ]) }}></div>

    {{-- Troubleshooting & retry panel --}}
    <div id="{{ $widgetUid }}_troubleshoot" class="alert alert-warning mt-2 mb-1 p-3 small {{ $serverHasError ? '' : 'd-none' }}" role="alert" style="flex-direction: column; align-items: stretch; overflow-wrap: anywhere;">
        <div class="w-100">
            <div class="fw-semibold" id="{{ $widgetUid }}_troubleshoot_title">
                {{ $serverHasError ? 'Verifikasi keamanan belum berhasil.' : 'Captcha tidak muncul atau gagal dimuat?' }}
            </div>
            <div class="text-secondary mt-1" id="{{ $widgetUid }}_troubleshoot_reason">
                @if($serverHasError)
                    Silakan ulangi verifikasi atau ikuti langkah pemecahan masalah berikut:
                @else
                    Biasanya disebabkan koneksi lambat atau terblokir oleh AdBlocker/ekstensi privasi.
                @endif
            </div>
            <ul class="mb-2 mt-2 ps-3 text-secondary" style="line-height: 1.5;">
                <li>Tunggu 2–3 detik hingga tanda centang selesai sebelum menekan tombol kirim.</li>
                <li>Matikan sementara <strong>AdBlocker</strong>, <strong>Brave Shield</strong>, atau <strong>VPN</strong> yang memblokir <code class="text-break">challenges.cloudflare.com</code>.</li>
                <li>Pastikan koneksi internet stabil, atau coba buka lewat mode Incognito/browser lain.</li>
            </ul>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <button type="button" class="btn btn-sm btn-warning" id="{{ $widgetUid }}_retry_btn">
                    Muat Ulang Captcha
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
                    Refresh Halaman
                </button>
            </div>
        </div>
    </div>

    {{-- Subtle helper link --}}
    <div class="mt-1">
        <button type="button" id="{{ $widgetUid }}_help_toggle" class="p-0 border-0 bg-transparent text-secondary text-start" style="font-size: 0.78rem; cursor: pointer;">
            Captcha tidak muncul atau bermasalah?
        </button>
    </div>
</div>

@once
<script>
    window.__cfTurnstileState = window.__cfTurnstileState || {
        scriptStatus: 'loading',
        listeners: []
    };
    window.__cfTurnstileOnScriptLoad = function() {
        window.__cfTurnstileState.scriptStatus = 'loaded';
        window.__cfTurnstileState.listeners.forEach(function(fn) {
            try { fn('loaded'); } catch (e) {}
        });
    };
    window.__cfTurnstileOnScriptError = function() {
        window.__cfTurnstileState.scriptStatus = 'error';
        window.__cfTurnstileState.listeners.forEach(function(fn) {
            try { fn('error'); } catch (e) {}
        });
    };
</script>
<script id="cf-turnstile-api-script"
        src="https://challenges.cloudflare.com/turnstile/v0/api.js"
        async defer
        onload="window.__cfTurnstileOnScriptLoad()"
        onerror="window.__cfTurnstileOnScriptError()"></script>
@endonce

<script>
(function() {
    var uid = @json($widgetUid);
    var customSuccess = @json($callback);
    var customError = @json($errorCallback);

    var el = document.getElementById(uid);
    var loadingEl = document.getElementById(uid + '_loading');
    var troubleshootEl = document.getElementById(uid + '_troubleshoot');
    var titleEl = document.getElementById(uid + '_troubleshoot_title');
    var reasonEl = document.getElementById(uid + '_troubleshoot_reason');
    var retryBtn = document.getElementById(uid + '_retry_btn');
    var helpToggle = document.getElementById(uid + '_help_toggle');

    if (!el) return;

    var loadTimeoutId = null;
    var timeoutRetryCount = 0;

    function hideLoading() {
        if (loadingEl) loadingEl.classList.add('d-none');
    }

    function showLoading() {
        if (loadingEl) loadingEl.classList.remove('d-none');
    }

    function showTroubleshoot(title, reason) {
        hideLoading();
        if (title && titleEl) titleEl.textContent = title;
        if (reason && reasonEl) reasonEl.textContent = reason;
        if (troubleshootEl) troubleshootEl.classList.remove('d-none');
    }

    function hideTroubleshoot() {
        if (troubleshootEl) troubleshootEl.classList.add('d-none');
    }

    function hasRenderedIframe() {
        return !!(el.querySelector('iframe') || el.querySelector('input[name="cf-turnstile-response"]') || el.children.length > 0);
    }

    function clearLoadTimer() {
        if (loadTimeoutId) {
            clearTimeout(loadTimeoutId);
            loadTimeoutId = null;
        }
    }

    function startLoadTimer() {
        clearLoadTimer();
        loadTimeoutId = setTimeout(function() {
            if (!hasRenderedIframe()) {
                showTroubleshoot(
                    'Captcha membutuhkan waktu terlalu lama untuk dimuat.',
                    'Koneksi ke Cloudflare lambat atau diblokir oleh AdBlocker/DNS/VPN.'
                );
            } else {
                hideLoading();
            }
        }, 8000);
    }

    function callCustomHandler(fnName, arg) {
        if (fnName && typeof window[fnName] === 'function') {
            try { window[fnName](arg); } catch (e) {}
        }
    }

    // Turnstile official callbacks
    window[uid + '_onSuccess'] = function(token) {
        clearLoadTimer();
        timeoutRetryCount = 0;
        hideLoading();
        hideTroubleshoot();
        callCustomHandler(customSuccess, token);
    };

    window[uid + '_onError'] = function(errorCode) {
        clearLoadTimer();
        var codeInfo = errorCode ? ' (Kode: ' + errorCode + ')' : '';
        showTroubleshoot(
            'Verifikasi keamanan gagal diproses' + codeInfo + '.',
            'Coba muat ulang captcha. Jika error berulang, matikan AdBlocker/VPN atau cek koneksi.'
        );
        callCustomHandler(customError, errorCode);
    };

    window[uid + '_onExpired'] = function() {
        showLoading();
        if (window.turnstile && typeof window.turnstile.reset === 'function') {
            try {
                window.turnstile.reset(el);
                startLoadTimer();
                return;
            } catch (e) {}
        }
        showTroubleshoot(
            'Sesi verifikasi captcha kedaluwarsa.',
            'Silakan klik "Muat Ulang Captcha" sebelum melanjutkan.'
        );
    };

    window[uid + '_onTimeout'] = function() {
        if (timeoutRetryCount < 1 && window.turnstile && typeof window.turnstile.reset === 'function') {
            timeoutRetryCount++;
            try {
                window.turnstile.reset(el);
                startLoadTimer();
                return;
            } catch (e) {}
        }
        showTroubleshoot(
            'Verifikasi captcha timeout.',
            'Jaringan ke layanan keamanan sedang lambat. Silakan muat ulang captcha.'
        );
    };

    function retryWidget() {
        timeoutRetryCount = 0;
        hideTroubleshoot();
        showLoading();

        if (!el.dataset.sitekey) {
            showTroubleshoot(
                'Konfigurasi captcha belum lengkap.',
                'Site key Cloudflare Turnstile belum diatur. Silakan hubungi administrator.'
            );
            return;
        }

        if (window.turnstile) {
            try {
                if (hasRenderedIframe() && typeof window.turnstile.reset === 'function') {
                    window.turnstile.reset(el);
                } else if (typeof window.turnstile.render === 'function') {
                    el.innerHTML = '';
                    window.turnstile.render(el);
                }
                startLoadTimer();
                return;
            } catch (e) {
                try {
                    el.innerHTML = '';
                    window.turnstile.render(el);
                    startLoadTimer();
                    return;
                } catch (renderErr) {}
            }
        }

        // Re-inject Cloudflare Turnstile script if it failed to load earlier
        var oldScript = document.getElementById('cf-turnstile-api-script');
        if (oldScript && oldScript.parentNode) {
            oldScript.parentNode.removeChild(oldScript);
        }

        window.__cfTurnstileState.scriptStatus = 'loading';
        var freshScript = document.createElement('script');
        freshScript.id = 'cf-turnstile-api-script';
        freshScript.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?retry=' + Date.now();
        freshScript.async = true;
        freshScript.defer = true;
        freshScript.onload = function() {
            window.__cfTurnstileOnScriptLoad();
            if (window.turnstile && !hasRenderedIframe()) {
                try {
                    el.innerHTML = '';
                    window.turnstile.render(el);
                } catch (e) {}
            }
        };
        freshScript.onerror = function() {
            window.__cfTurnstileOnScriptError();
        };
        document.head.appendChild(freshScript);
        startLoadTimer();
    }

    // Expose retry helper for parent form validation
    el.__retryTurnstile = retryWidget;
    el.__showTurnstileTroubleshoot = showTroubleshoot;

    if (retryBtn) {
        retryBtn.addEventListener('click', retryWidget);
    }

    if (helpToggle && troubleshootEl) {
        helpToggle.addEventListener('click', function() {
            troubleshootEl.classList.toggle('d-none');
        });
    }

    // Watch for Turnstile iframe insertion so loading indicator hides immediately when widget appears
    if (typeof MutationObserver !== 'undefined') {
        var observer = new MutationObserver(function() {
            if (hasRenderedIframe()) {
                clearLoadTimer();
                hideLoading();
            }
        });
        observer.observe(el, { childList: true, subtree: true });
    }

    // Listen for script load/error events
    window.__cfTurnstileState.listeners.push(function(status) {
        if (status === 'error') {
            clearLoadTimer();
            showTroubleshoot(
                'Skrip captcha gagal dimuat.',
                'Perangkat atau jaringan Anda mungkin memblokir akses ke challenges.cloudflare.com (AdBlocker, Brave Shield, atau VPN).'
            );
        } else if (status === 'loaded' && !hasRenderedIframe() && window.turnstile && typeof window.turnstile.render === 'function') {
            try {
                window.turnstile.render(el);
            } catch (e) {}
        }
    });

    // Initial checks
    if (!el.dataset.sitekey) {
        showTroubleshoot(
            'Konfigurasi captcha belum lengkap.',
            'Site key Cloudflare Turnstile belum diatur. Silakan hubungi administrator.'
        );
    } else if (window.__cfTurnstileState.scriptStatus === 'error') {
        showTroubleshoot(
            'Skrip captcha gagal dimuat.',
            'Perangkat atau jaringan Anda mungkin memblokir akses ke challenges.cloudflare.com (AdBlocker, Brave Shield, atau VPN).'
        );
    } else if (hasRenderedIframe()) {
        hideLoading();
    } else {
        startLoadTimer();
    }
})();
</script>
