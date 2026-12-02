
@extends('layouts.member')

@section('title', 'Jelajah Event')

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endpush

@section('content')
    <div class="brave-main">
        <section class="brave-hero">
            <h1>Jelajahi Event Menarik!</h1>

            <p>
                Temukan berbagai kegiatan, seminar, workshop, dan kompetisi
                menarik di lingkungan Universitas Brawijaya.
            </p>

            <form action="{{ route('events.index') }}" method="GET" class="brave-search">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari event yang ingin kamu ikuti..."
                    value="{{ request('search') }}"
                >

                <button type="submit">Cari Event</button>
            </form>
        </section>

        <form action="{{ route('events.index') }}" method="GET" class="brave-filter">
            <input
                type="hidden"
                name="search"
                value="{{ request('search') }}"
            >

            <select name="category" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="faculty" onchange="this.form.submit()">
                <option value="">Semua Fakultas</option>

                @foreach ($faculties as $faculty)
                    <option
                        value="{{ $faculty->id }}"
                        {{ request('faculty') == $faculty->id ? 'selected' : '' }}
                    >
                        {{ $faculty->name }}
                    </option>
                @endforeach
            </select>

            <select name="format" onchange="this.form.submit()">
                <option value="">Semua Format</option>
                <option value="daring" {{ request('format') == 'daring' ? 'selected' : '' }}>
                    Daring
                </option>
                <option value="luring" {{ request('format') == 'luring' ? 'selected' : '' }}>
                    Luring
                </option>
                <option value="hybrid" {{ request('format') == 'hybrid' ? 'selected' : '' }}>
                    Hybrid
                </option>
            </select>

            <select name="fee_type" onchange="this.form.submit()">
                <option value="">Semua Biaya</option>
                <option value="gratis" {{ request('fee_type') === 'gratis' || request('fee_type') === 'free' ? 'selected' : '' }}>
                    Gratis
                </option>
                <option value="berbayar" {{ request('fee_type') === 'berbayar' || request('fee_type') === 'paid' ? 'selected' : '' }}>
                    Berbayar
                </option>
            </select>

            <a href="{{ route('events.index') }}" class="brave-reset">
                Reset Filter
            </a>
        </form>

        <section>
            <div class="brave-section-heading">
                <h2>Temukan Event</h2>
                <span>{{ $events->total() }} event ditemukan</span>
            </div>

            @if ($events->count() > 0)
                <div class="brave-event-grid">
                    @foreach ($events as $event)
                        <article class="brave-event-card">
                            <div class="brave-event-poster">
                                @if ($event->poster_path)
                                    <img
                                        src="{{ asset('storage/' . $event->poster_path) }}"
                                        alt="Poster {{ $event->title }}"
                                    >
                                @endif
                            </div>

                            <div class="brave-event-content">
                                <span class="brave-event-category">
                                    {{ $event->category?->name ?? 'Tanpa Kategori' }}
                                </span>

                                <h3>{{ $event->title }}</h3>

                                <div class="brave-event-meta">
                                    <span>
                                        📅 {{ $event->start_at?->format('d M Y, H:i') ?? '-' }}
                                    </span>

                                    <span>
                                        📍 {{ $event->location ?? $event->platform ?? ucfirst($event->format) }}
                                    </span>

                                    <span>
                                        🏛️ {{ $event->faculty?->code ?? 'Semua Fakultas' }}
                                    </span>

                                    <span>
                                        {{ in_array($event->fee_type, ['gratis', 'free'], true) ? 'Gratis' : 'Berbayar' }}
                                    </span>
                                </div>

                                <div class="brave-event-actions">
                                    <a
                                        href="{{ route('events.show', $event->id) }}"
                                        class="brave-event-link"
                                    >
                                        Lihat Detail Event
                                    </a>

                                    @auth
                                        @if (auth()->user()->role === 'mahasiswa')
                                            <button
                                                type="button"
                                                class="brave-bookmark-button {{ $event->is_bookmarked ? 'saved' : '' }}"
                                                data-bookmark-button
                                                data-event-id="{{ $event->id }}"
                                                data-saved="{{ $event->is_bookmarked ? 'true' : 'false' }}"
                                                aria-label="{{ $event->is_bookmarked ? 'Hapus dari tersimpan' : 'Simpan event' }}"
                                                aria-pressed="{{ $event->is_bookmarked ? 'true' : 'false' }}"
                                                title="{{ $event->is_bookmarked ? 'Hapus dari tersimpan' : 'Simpan event' }}"
                                            >
                                                <span aria-hidden="true">{{ $event->is_bookmarked ? '♥' : '♡' }}</span>
                                            </button>
                                        @endif
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="brave-bookmark-button"
                                            aria-label="Login untuk menyimpan event"
                                            title="Login untuk menyimpan event"
                                        >
                                            <span aria-hidden="true">♡</span>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="brave-pagination">
                    {{ $events->links() }}
                </div>
            @else
                <div class="brave-empty">
                    <h3>Belum Ada Event</h3>
                    <p>
                        Belum ada event yang sesuai dengan pencarianmu.
                        Coba gunakan kata kunci atau filter lainnya.
                    </p>
                </div>
            @endif
        </section>
    </div>
@endsection
