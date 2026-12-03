@extends('core-themes.core-mainpage')

@section('custom-css')
<style>
    /* Sembunyikan navbar publik, banner pengumuman floating, dan footer agar halaman fokus */
    header.navbar,
    header.navbar-expand-md,
    .announcement-bar,
    .floating-announcement,
    .chat-popup,
    footer,
    .modal-backdrop {
        display: none !important;
    }

    body {
        background-color: var(--tblr-body-bg, #0f172a) !important;
        color: var(--tblr-body-color, #e2e8f0);
    }

    .force-pw-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2.5rem 1rem;
        background-color: var(--tblr-body-bg, #0f172a);
    }

    .force-pw-card {
        background-color: var(--tblr-card-bg, var(--tblr-bg-surface, #1e293b));
        border: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.1));
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .force-pw-header {
        background: linear-gradient(135deg, rgba(245, 159, 0, 0.15) 0%, rgba(245, 159, 0, 0.05) 100%);
        border-bottom: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.1));
        padding: 1.25rem 1.5rem;
    }

    .force-pw-body {
        padding: 1.75rem 1.5rem;
    }

    .force-pw-footer {
        background: transparent;
        border-top: 1px solid var(--tblr-border-color, rgba(255, 255, 255, 0.1));
        padding: 1rem 1.5rem;
    }

    .notice-box {
        background: rgba(13, 110, 253, 0.1);
        border: 1px solid rgba(13, 110, 253, 0.25);
        border-radius: 10px;
        padding: 1rem;
        color: var(--tblr-body-color, #cbd5e1);
    }

    .form-control {
        background-color: var(--tblr-bg-forms, rgba(255, 255, 255, 0.05));
        border-color: var(--tblr-border-color, rgba(255, 255, 255, 0.15));
        color: var(--tblr-body-color, #f8fafc);
    }

    .form-control:focus {
        background-color: var(--tblr-bg-forms, rgba(255, 255, 255, 0.08));
        border-color: #206bc4;
        color: var(--tblr-body-color, #ffffff);
    }

    .input-group-text {
        background-color: var(--tblr-bg-forms, rgba(255, 255, 255, 0.05));
        border-color: var(--tblr-border-color, rgba(255, 255, 255, 0.15));
        color: var(--tblr-body-color, #94a3b8);
        cursor: pointer;
    }

    .input-group-text a {
        color: inherit;
        display: flex;
        align-items: center;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="force-pw-container">
    <div class="container-tight" style="max-width: 480px; width: 100%;">
        <div class="text-center mb-4">
            <a href="." class="navbar-brand navbar-brand-autodark">
                @if(isset($webs->school_logo_hori) && $webs->school_logo_hori)
                    <img src="{{ $webs->school_logo_hori }}" style="max-height: 60px; max-width: 220px; object-fit: contain;" alt="Logo">
                @else
                    <h2 class="text-primary fw-bold mb-0">{{ $webs->school_apps ?? 'SIAKAD' }}</h2>
                @endif
            </a>
        </div>

        <div class="card force-pw-card">
            <div class="force-pw-header d-flex align-items-center">
                <div class="me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; background: rgba(245, 159, 0, 0.2); color: #f59f00;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning" width="26" height="26" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                        <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                        <path d="M12 12l0 2.5" />
                    </svg>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold" style="color: var(--tblr-body-color);">Ganti Password Wajib</h4>
                    <small class="text-muted">Langkah Keamanan Akun Mahasantri</small>
                </div>
            </div>

            <div class="force-pw-body">
                <div class="notice-box d-flex align-items-start mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary me-2 mt-1 flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                        <path d="M12 8l.01 0" />
                        <path d="M11 12l1 0l0 4l1 0" />
                    </svg>
                    <div>
                        Halo <strong>{{ $mahasiswa->name }}</strong>, password Anda baru saja di-reset oleh Administrator. Silakan buat password baru Anda sebelum melanjutkan.
                    </div>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('mahasiswa.force-change-password.post') }}" method="POST" id="forceChangeForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label required fw-semibold" style="color: var(--tblr-body-color);">Password Baru</label>
                        <div class="input-group input-group-flat">
                            <input type="password" 
                                   name="password" 
                                   id="newPasswordInput" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 6 karakter" 
                                   required 
                                   minlength="6"
                                   autocomplete="new-password">
                            <span class="input-group-text" onclick="togglePw('newPasswordInput', this)" title="Tampilkan sandi">
                                <a href="javascript:void(0)" class="link-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                </a>
                            </span>
                        </div>
                        <small class="text-muted">Gunakan minimal 6 karakter kombinasi huruf dan angka.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label required fw-semibold" style="color: var(--tblr-body-color);">Konfirmasi Password Baru</label>
                        <div class="input-group input-group-flat">
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="confirmPasswordInput" 
                                   class="form-control" 
                                   placeholder="Ulangi password baru" 
                                   required 
                                   minlength="6"
                                   autocomplete="new-password">
                            <span class="input-group-text" onclick="togglePw('confirmPasswordInput', this)" title="Tampilkan sandi">
                                <a href="javascript:void(0)" class="link-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                </a>
                            </span>
                        </div>
                    </div>

                    <div class="form-footer mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Simpan Password & Lanjutkan
                        </button>
                    </div>
                </form>
            </div>

            <div class="force-pw-footer text-center">
                <form action="{{ route('auth.handle-logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link text-muted p-0 text-decoration-none">
                        Batal & Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script>
    function togglePw(inputId, el) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        const svg = el.querySelector('svg');
        if (svg) {
            if (isPassword) {
                // Eye off (password sedang terlihat)
                svg.innerHTML = `
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                    <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                    <path d="M3 3l18 18" />
                `;
                el.setAttribute('title', 'Sembunyikan sandi');
            } else {
                // Eye open (password disembunyikan/titik-titik)
                svg.innerHTML = `
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                `;
                el.setAttribute('title', 'Tampilkan sandi');
            }
        }
    }
</script>
@endsection
