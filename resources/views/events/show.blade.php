@extends('layouts.member')

@section('title', $event->title)

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endpush

@section('content')
<div class="brave-main">

    <a href="{{ route('events.index') }}" class="brave-reset">
        ← Kembali ke Jelajah Event
    </a>

    <article class="brave-detail">

        <span class="brave-event-category">
            {{ $event->category?->name ?? 'Tanpa Kategori' }}
        </span>

        <h1>{{ $event->title }}</h1>

        <p>
            Diselenggarakan oleh:
            <strong>{{ $event->organizer }}</strong>
        </p>

        @if ($event->poster_path)
            <img
                src="{{ asset('storage/' . $event->poster_path) }}"
                alt="Poster {{ $event->title }}"
            >
        @endif

        <h2>Informasi Event</h2>

        <div class="brave-event-meta">
            <span>
                📅 {{ $event->date_label }}:
                {{ $event->start_at?->format('d M Y, H:i') ?? '-' }}
            </span>

            @if ($event->end_at)
                <span>
                    🗓️ Sampai:
                    {{ $event->end_at->format('d M Y, H:i') }}
                </span>
            @endif

            <span>
                🏛️ Fakultas:
                {{ $event->faculty?->name ?? 'Universitas / lintas fakultas' }}
            </span>

            <span>
                📍 Format:
                {{ ucfirst($event->format) }}
            </span>

            @if ($event->location)
                <span>
                    📌 Lokasi:
                    {{ $event->location }}
                </span>
            @endif

            @if ($event->platform)
                <span>
                    💻 Platform:
                    {{ $event->platform }}
                </span>
            @endif

            <span>
                👥 Target peserta:
                {{ $event->audience }}
            </span>

            <span>
                💰 Biaya:
                {{ in_array($event->fee_type, ['free', 'gratis'], true) ? 'Gratis' : 'Berbayar' }}

                @if (in_array($event->fee_type, ['paid', 'berbayar'], true) && $event->price_amount)
                    - Rp{{ number_format($event->price_amount, 0, ',', '.') }}
                @endif
            </span>

            <span>
                📝 Registrasi:
                {{ $event->requires_registration ? 'Wajib registrasi' : 'Tidak wajib' }}
            </span>

            @if ($event->registration_deadline)
                <span>
                    ⏰ Batas pendaftaran:
                    {{ $event->registration_deadline->format('d M Y') }}
                </span>
            @endif
        </div>

        @if ($event->schedule_note)
            <h2>Informasi Jadwal</h2>
            <p>{{ $event->schedule_note }}</p>
        @endif

        <h2>Deskripsi Event</h2>

        <p>{{ $event->description }}</p>

        @if ($event->meeting_url)
            <p>
                <a href="{{ $event->meeting_url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="brave-event-link">
                    Buka Tautan Pertemuan
                </a>
            </p>
        @endif

        @if ($event->requires_registration && $event->registration_url)
            <a
                href="{{ $event->registration_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="brave-button"
            >
                Daftar Sekarang
            </a>
        @endif

    </article>
</div>
@endsection