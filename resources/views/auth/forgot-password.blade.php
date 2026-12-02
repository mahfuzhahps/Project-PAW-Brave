<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2F6DAE">

    <title>Lupa Password | BRAVE</title>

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

        <section class="br-right-panel" aria-label="Pemulihan password">
            <nav class="br-top-navigation" aria-label="Navigasi halaman">
                <a class="br-top-link" href="{{ route('events.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m14.5 18-6-6 6-6"></path>
                    </svg>
                    <span>Kembali ke Jelajah Event</span>
                </a>

                <span class="br-top-link">Pemulihan Akun</span>
            </nav>

            <div class="br-right-main">
                <div class="br-auth-content">
                    <div class="br-system-notification" data-system-alert role="alert" aria-live="assertive" tabindex="-1" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 8v4M12 16h.01"></path>
                        </svg>
                        <p></p>
                    </div>

                    <section id="forgot-request-panel" @if (session('status')) hidden @endif>
                        <header class="br-form-header">
                            <h2>Lupa Password?</h2>
                            <p>Masukkan email yang terhubung ke akun BRAVE. Kamu bisa menggunakan Gmail maupun email UB.</p>
                        </header>

                        <form
                            class="br-register-form"
                            id="br-forgot-form"
                            data-auth-form="forgot"
                            data-request-panel="forgot-request-panel"
                            data-success-panel="forgot-sent-panel"
                            action="{{ route('password.email') }}"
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

                                    <p class="br-field-error" id="email-error" data-error-for="email" @if (!$errors->has('email')) hidden @endif>
                                        {{ $errors->first('email') }}
                                    </p>
                                </div>
                            </div>

                            <button class="br-submit-button" type="submit" data-state="idle">
                                <span class="br-loading-spinner" data-submit-spinner aria-hidden="true" hidden></span>
                                <span data-submit-label>Kirim Tautan Reset</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </button>
                        </form>
                    </section>

                    <section
                        class="br-auth-confirmation"
                        id="forgot-sent-panel"
                        role="status"
                        aria-live="polite"
                        tabindex="-1"
                        @if (!session('status')) hidden @endif
                    >
                        <div class="br-auth-confirmation-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="m4 7 8 6 8-6"></path>
                            </svg>
                        </div>

                        <h2>Periksa Email Kamu</h2>

                        <p id="forgot-sent-message">
                            {{ session('status') ?? 'Jika alamat email tersebut terdaftar, kami akan mengirimkan tautan untuk mengatur ulang password. Periksa inbox dan folder spam.' }}
                        </p>

                        <a class="br-submit-button br-auth-confirmation-button" href="{{ route('login') }}">
                            Kembali ke Login
                        </a>

                        <p class="br-auth-small-note">
                            Belum menerima email? Periksa folder spam atau coba kirim ulang setelah beberapa saat.
                        </p>
                    </section>

                    <div class="br-login-link">
                        <span>Sudah ingat password?</span>
                        <a class="br-login-text" href="{{ route('login') }}">Masuk</a>
                    </div>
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