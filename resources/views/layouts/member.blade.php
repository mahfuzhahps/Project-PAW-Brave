<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Akun') — BRAVE</title>

    <link rel="stylesheet" href="{{ asset('assets/css/globals.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styleguide.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/account.css') }}">

    @stack('styles')
</head>
<body data-auto-open-dialog="@yield('auto-open-dialog', '')">

    <header class="member-header">
        <div class="member-header__inner">

            <a href="{{ route('events.index') }}" class="member-brand">
                <img
                    src="{{ asset('assets/images/BRAVE%20symbol.svg') }}"
                    alt="BRAVE"
                    class="member-brand__logo"
                >

                <span class="member-brand__text">
                    <strong>BRAVE</strong>
                    <small>CAMPUS EVENT HUB</small>
                    <small>Brawijaya Event Discovery Hub</small>
                </span>
            </a>

            <nav class="member-navigation" aria-label="Navigasi utama">
                <a href="{{ route('events.index') }}" class="member-navigation__link">
                    Jelajah Event
                </a>

                <a href="{{ route('saved-events') }}" class="member-navigation__link">
                    Event Tersimpan
                </a>

                <a href="{{ route('my-events.index') }}" class="member-navigation__link">
                    Event Saya
                </a>
            </nav>

            <div class="member-profile">
                <button
                    type="button"
                    class="member-profile__trigger"
                    id="profileMenuButton"
                    aria-expanded="false"
                    aria-controls="profileDropdown"
                >
                    <svg
                        viewBox="0 0 24 24"
                        width="19"
                        height="19"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="8" r="3.5"/>
                        <path d="M5 20c0-3.5 2.8-6 7-6s7 2.5 7 6"/>
                    </svg>

                    <span>Profil</span>

                    <svg
                        class="member-profile__chevron"
                        viewBox="0 0 24 24"
                        width="16"
                        height="16"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div
                    class="member-profile__dropdown"
                    id="profileDropdown"
                    hidden
                >
                    <a href="{{ route('profile.show') }}">Profil Saya</a>
                    <a href="{{ route('settings.show') }}">Pengaturan</a>

                    <div class="member-profile__divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </div>

        </div>
    </header>

    <main class="member-main">
        @yield('content')
    </main>

    <script src="{{ asset('assets/js/account.js') }}" defer></script>

    @stack('scripts')
</body>
</html>