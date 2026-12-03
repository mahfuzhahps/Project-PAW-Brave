
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2F6DAE">

    <title>Masuk Akun | BRAVE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/globals.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styleguide.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register-state.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth-pages.css') }}">

    <script src="{{ asset('assets/js/auth-pages.js') }}" defer></script>
</head>
<body>
    <main class="br-register-page">
        @include('auth.partials.branding-panel')

        <section class="br-right-panel" aria-label="Formulir login">
            <nav class="br-top-navigation" aria-label="Navigasi halaman">
                <a class="br-top-link" href="{{ route('events.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m14.5 18-6-6 6-6"></path>
                    </svg>
                    <span>Kembali ke Jelajah Event</span>
                </a>

                <span class="br-top-link">Masuk Akun BRAVE</span>
            </nav>

            <div class="br-right-main">
                <div class="br-auth-content">
                    @if (session('status'))
                        <div class="br-auth-status" role="status">
                            <p>{{ session('status') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="br-system-notification" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4M12 16h.01"></path>
                            </svg>
                            <p>Periksa kembali email atau password yang kamu masukkan.</p>
                        </div>
                    @endif

                    <div class="br-system-notification" data-system-alert role="alert" aria-live="assertive" tabindex="-1" hidden>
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
                            <h2>Masuk Akun</h2>
                            <p>Selamat datang kembali! Masuk untuk melanjutkan aktivitasmu di BRAVE.</p>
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
                            id="br-login-form"
                            data-auth-form="login"
                            action="{{ route('login.store') }}"
                            method="POST"
                            novalidate
                        >
                            @csrf

                            <div class="br-form-fields">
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
                                            value="{{ is_string(old('email')) ? old('email') : '' }}"
                                            autocomplete="username"
                                            inputmode="email"
                                            autocapitalize="none"
                                            spellcheck="false"
                                            maxlength="255"
                                            required
                                            aria-required="true"
                                            aria-describedby="email-error"
                                            @if ($errors->has('email')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >
                                    </div>

                                    <p class="br-field-error" id="email-error" data-error-for="email" @if (!$errors->has('email')) hidden @endif>
                                        {{ $errors->first('email') }}
                                    </p>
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
                                            placeholder="Masukkan password"
                                            autocomplete="current-password"
                                            required
                                            aria-required="true"
                                            aria-describedby="password-error"
                                            @if ($errors->has('password')) aria-invalid="true" @else aria-invalid="false" @endif
                                        >

                                        <button
                                            class="br-password-toggle"
                                            type="button"
                                            data-password-toggle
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

                                    <p class="br-field-error" id="password-error" data-error-for="password" @if (!$errors->has('password')) hidden @endif>
                                        {{ $errors->first('password') }}
                                    </p>
                                </div>
                            </div>

                            <div class="br-auth-options">
                                <label class="br-remember-option" for="remember">
                                    <input
                                        id="remember"
                                        name="remember"
                                        type="checkbox"
                                        value="1"
                                        @checked(old('remember'))
                                    >
                                    <span>Ingat saya</span>
                                </label>

                                <a class="br-forgot-link" href="{{ route('password.request') }}">
                                    Lupa Password?
                                </a>
                            </div>

                            <button class="br-submit-button" type="submit" data-state="idle">
                                <span class="br-loading-spinner" data-submit-spinner aria-hidden="true" hidden></span>
                                <span data-submit-label>Masuk</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </button>
                        </form>

                        <div class="br-login-link">
                            <span>Belum memiliki akun?</span>
                            <a class="br-login-text" href="{{ route('register') }}">Daftar</a>
                        </div>
                    @endguest
                </div>
            </div>

            <footer class="br-right-footer">
                <p class="br-legal-text">Informasi akun digunakan untuk pengelolaan akun BRAVE.</p>
                <p class="br-copyright">© {{ date('Y') }} BRAVE · Brawijaya Event Discovery Hub</p>
            </footer>
        </section>
    </main>
</body>
</html>
