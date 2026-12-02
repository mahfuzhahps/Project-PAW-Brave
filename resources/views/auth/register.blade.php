
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2F6DAE">
    <title>Daftar Akun | BRAVE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/globals.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styleguide.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register-state.css') }}">
    <script src="{{ asset('assets/js/auth.js') }}" defer></script>
</head>
<body>
    <main class="br-register-page">
        <section class="br-left-panel" aria-label="Informasi BRAVE">
            <img
                class="br-background"
                src="https://c.animaapp.com/4cDVr1hh/img/background-ambient-geometric-svg-graphic-elements---svg.svg"
                alt=""
                aria-hidden="true"
            >

            <div class="br-left-inner">
                <header class="br-brand-hero">
                    <div class="br-brand-lockup">
                        <div class="br-brand-topline">
                            <img
                                class="br-brand-logo"
                                src="{{ asset('assets/images/BRAVE%20symbol.svg') }}"
                                alt="Logo BRAVE"
                                width="36"
                                height="36"
                            >
                            <span class="br-brand-name">BRAVE</span>
                            <span class="br-brand-university">CAMPUS EVENT HUB</span>
                        </div>
                        <p class="br-brand-tagline">Brawijaya Event Discovery Hub</p>
                    </div>
                </header>

                <div class="br-hero-content">
                    <h1 class="br-hero-title">Temukan kegiatan kampus yang sesuai dengan minatmu.</h1>
                    <p class="br-hero-description">
                        Jelajahi informasi event, kompetisi, seminar, dan workshop di lingkungan Universitas Brawijaya melalui satu platform.
                    </p>
                </div>

                <div class="br-pass-card" aria-label="Fitur BRAVE">
                    <div class="br-pass-card-header">
                        <div class="br-pass-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3.5" y="5" width="17" height="14" rx="2.5"></rect>
                                <path d="M8 9h8M8 13h4M16.5 16.5h.01"></path>
                            </svg>
                        </div>
                        <div class="br-pass-heading">
                            <span class="br-pass-eyebrow">BRAVE CAMPUS PASS</span>
                            <span class="br-pass-title">Satu akun untuk aktivitas kampus</span>
                        </div>
                    </div>

                    <div class="br-pass-divider"></div>

                    <div class="br-pass-stats">
                        <div class="br-stat-card">
                            <span class="br-stat-number">01</span>
                            <span class="br-stat-label">Jelajahi berbagai event</span>
                        </div>
                        <div class="br-stat-card">
                            <span class="br-stat-number">02</span>
                            <span class="br-stat-label">Kelola event yang dibuat</span>
                        </div>
                    </div>
                </div>

                <footer class="br-left-footer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 19 6v5.5c0 4.3-2.8 7.6-7 9.5-4.2-1.9-7-5.2-7-9.5V6l7-3Z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <p>Temukan. Ikuti. Kelola.</p>
                </footer>
            </div>
        </section>

        <section class="br-right-panel" aria-label="Formulir pendaftaran">
            <nav class="br-top-navigation" aria-label="Navigasi halaman">
                <a class="br-top-link" href="{{ route('events.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m14.5 18-6-6 6-6"></path>
                    </svg>
                    <span>Kembali ke Jelajah Event</span>
                </a>
                <span class="br-top-link" aria-label="Halaman pendaftaran">Buat Akun BRAVE</span>
            </nav>

            <div class="br-right-main">
                <div class="br-auth-content">
                    @if ($errors->any())
                        <div class="br-system-notification" role="alert" tabindex="-1">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4M12 16h.01"></path>
                            </svg>
                            <p>Periksa kembali data yang kamu masukkan. Ada bagian yang belum sesuai.</p>
                        </div>
                    @endif

                    <div class="br-system-notification" id="register-alert" role="alert" aria-live="assertive" tabindex="-1" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v4M12 16h.01"></path>
                        </svg>
                        <p></p>
                    </div>

                    <header class="br-form-header">
                        @auth
                            <h2>Akun Sedang Aktif</h2>
                            <p>Kamu sudah masuk ke BRAVE. Keluar terlebih dahulu jika ingin menggunakan akun lain.</p>
                        @else
                            <h2>Daftar Akun</h2>
                            <p>Buat akun BRAVE untuk mulai menjelajahi dan mengelola kegiatan kampus.</p>
                        @endauth
                    </header>

                    @auth
                        <div class="br-system-notification" role="status">
                            <p>
                                Kamu sedang masuk sebagai
                                <strong>{{ auth()->user()->name }}</strong>
                                ({{ auth()->user()->email }}).
                            </p>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="br-submit-button">
                                Logout
                            </button>
                        </form>
                    @endauth

                    @guest
                        <form
                            class="br-register-form"
                            id="br-register-form"
                            action="{{ route('register.store') }}"
                            method="POST"
                            novalidate
                        >
                            @csrf

                            <div class="br-form-fields">
                                <div class="br-field">
                                    <label class="br-field-label" for="name">
                                        Nama Lengkap <span aria-hidden="true">*</span>
                                    </label>
                                    <div class="br-input-wrap">
                                        <span class="br-input-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="8" r="3.5"></circle>
                                                <path d="M5 20c.7-3.2 3.1-5 7-5s6.3 1.8 7 5"></path>
                                            </svg>
                                        </span>
                                        <input
                                            class="br-input"
                                            id="name"
                                            name="name"
                                            type="text"
                                            placeholder="Masukkan nama lengkap"
                                            value="{{ old('name') }}"
                                            autocomplete="name"
                                            maxlength="255"
                                            required
                                            aria-required="true"
                                            aria-describedby="name-error"
                                            @if ($errors->has('name')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >
                                    </div>
                                    <p class="br-field-error" id="name-error" @if (!$errors->has('name')) hidden @endif>{{ $errors->first('name') }}</p>
                                </div>

                                <div class="br-field">
                                    <label class="br-field-label" for="email">
                                        Alamat Email <span aria-hidden="true">*</span>
                                    </label>
                                    <div class="br-input-wrap">
                                        <span class="br-input-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3.5" y="5.5" width="17" height="13" rx="2"></rect>
                                                <path d="m4.5 7 7.5 6 7.5-6"></path>
                                            </svg>
                                        </span>
                                        <input
                                            class="br-input"
                                            id="email"
                                            name="email"
                                            type="email"
                                            placeholder="nama@email.com"
                                            value="{{ old('email') }}"
                                            autocomplete="email"
                                            inputmode="email"
                                            autocapitalize="none"
                                            spellcheck="false"
                                            maxlength="255"
                                            required
                                            aria-required="true"
                                            aria-describedby="email-hint email-error"
                                            @if ($errors->has('email')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >
                                    </div>
                                    <p class="br-email-hint" id="email-hint">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 11v5M12 8h.01"></path>
                                        </svg>
                                        Gunakan email aktif yang dapat kamu akses.
                                    </p>
                                    <p class="br-field-error" id="email-error" @if (!$errors->has('email')) hidden @endif>{{ $errors->first('email') }}</p>
                                </div>

                                <div class="br-field">
                                    <label class="br-field-label" for="password">
                                        Password <span aria-hidden="true">*</span>
                                    </label>
                                    <div class="br-input-wrap">
                                        <span class="br-input-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="4.5" y="10" width="15" height="10" rx="2"></rect>
                                                <path d="M8 10V7.5a4 4 0 0 1 8 0V10M12 14v2.5"></path>
                                            </svg>
                                        </span>
                                        <input
                                            class="br-input br-password-input"
                                            id="password"
                                            name="password"
                                            type="password"
                                            placeholder="Buat password"
                                            autocomplete="new-password"
                                            minlength="8"
                                            required
                                            aria-required="true"
                                            aria-describedby="password-strength password-error"
                                            @if ($errors->has('password')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >
                                        <button
                                            class="br-password-toggle"
                                            type="button"
                                            aria-label="Tampilkan password"
                                            aria-controls="password"
                                            aria-pressed="false"
                                        >
                                            <svg data-icon="eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                                                <circle cx="12" cy="12" r="2.5"></circle>
                                            </svg>
                                            <svg data-icon="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                                <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.1 0 9.5 6 9.5 6a15.5 15.5 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path>
                                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="br-strength-row" id="password-strength" data-level="0" role="meter" aria-label="Kekuatan password" aria-valuemin="0" aria-valuemax="4" aria-valuenow="0" aria-valuetext="Belum diisi">
                                        <div class="br-strength-bars" aria-hidden="true">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </div>
                                        <span class="br-strength-text" id="password-strength-text">Minimal 8 karakter</span>
                                    </div>
                                    <p class="br-field-error" id="password-error" @if (!$errors->has('password')) hidden @endif>{{ $errors->first('password') }}</p>
                                </div>

                                <div class="br-field">
                                    <label class="br-field-label" for="password_confirmation">
                                        Konfirmasi Password <span aria-hidden="true">*</span>
                                    </label>
                                    <div class="br-input-wrap">
                                        <span class="br-input-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="4.5" y="10" width="15" height="10" rx="2"></rect>
                                                <path d="M8 10V7.5a4 4 0 0 1 8 0V10M9.5 15l1.7 1.7 3.5-3.7"></path>
                                            </svg>
                                        </span>
                                        <input
                                            class="br-input br-password-input"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            placeholder="Ulangi password"
                                            autocomplete="new-password"
                                            required
                                            aria-required="true"
                                            aria-describedby="password_confirmation-error"
                                            @if ($errors->has('password_confirmation')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >
                                        <button
                                            class="br-password-toggle"
                                            type="button"
                                            aria-label="Tampilkan password"
                                            aria-controls="password_confirmation"
                                            aria-pressed="false"
                                        >
                                            <svg data-icon="eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                                                <circle cx="12" cy="12" r="2.5"></circle>
                                            </svg>
                                            <svg data-icon="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                                <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.1 0 9.5 6 9.5 6a15.5 15.5 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path>
                                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="br-field-error" id="password_confirmation-error" @if (!$errors->has('password_confirmation')) hidden @endif>{{ $errors->first('password_confirmation') }}</p>
                                </div>
                            </div>

                            <button class="br-submit-button" id="register-submit-button" type="submit" data-state="idle">
                                <span class="br-loading-spinner" id="submit-button-spinner" aria-hidden="true" hidden></span>
                                <span id="submit-button-label">Buat Akun</span>
                                <svg id="submit-button-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </button>

                            <p class="br-processing-message" id="register-processing-message" aria-live="polite" hidden>
                                Data sedang diproses. Jangan tutup halaman ini.
                            </p>
                        </form>

                        <div class="br-login-link">
                            <span>Sudah memiliki akun?</span>
                            <a class="br-login-text" href="{{ url('/login') }}">Masuk</a>
                        </div>
                    @endguest
                </div>
            </div>

            <footer class="br-right-footer">
                <p class="br-legal-text">Informasi pendaftaran digunakan untuk pengelolaan akun BRAVE.</p>
                <p class="br-copyright">© {{ date('Y') }} BRAVE · Brawijaya Event Discovery Hub</p>
            </footer>
        </section>
    </main>

    <div class="br-modal-overlay" id="success-modal" hidden>
        <div class="br-success-modal" id="success-dialog" role="dialog" aria-modal="true" aria-labelledby="success-title" aria-describedby="success-description" tabindex="-1">
            <div class="br-success-icon-background" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12.5 4.2 4.2L19 7"></path>
                </svg>
            </div>
            <h2 id="success-title">Registrasi Berhasil!</h2>
            <p id="success-description">Akun BRAVE kamu sudah berhasil dibuat. Sekarang kamu dapat melanjutkan menjelajahi event.</p>
            <a class="br-success-modal-button" id="success-continue" href="{{ route('events.index') }}">
                <span>Masuk ke Jelajah Event</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
            </a>
        </div>
    </div>
</body>
</html>
