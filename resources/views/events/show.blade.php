<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Jelajah Event</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="{{ route('events.index') }}">
        ← Kembali ke Jelajah Event
    </a>

    <h1>{{ $event->title }}</h1>

    <p>Diselenggarakan oleh: {{ $event->organizer }}</p>

    @if ($event->poster_path)
        <img
            src="{{ asset('storage/' . $event->poster_path) }}"
            alt="Poster {{ $event->title }}"
            width="300"
        >
    @endif

    <h2>Informasi Event</h2>

    <p>
        <strong>Kategori:</strong>
        {{ $event->category?->name ?? '-' }}
    </p>

    <p>
        <strong>Fakultas:</strong>
        {{ $event->faculty?->name ?? 'Semua Fakultas' }}
    </p>

    <p>
        <strong>Tanggal:</strong>
        {{ $event->start_at?->format('d M Y, H:i') ?? '-' }}
    </p>

    @if ($event->end_at)
        <p>
            <strong>Sampai:</strong>
            {{ $event->end_at->format('d M Y, H:i') }}
        </p>
    @endif

    <p>
        <strong>Format:</strong>
        {{ ucfirst($event->format) }}
    </p>

    @if ($event->location)
        <p><strong>Lokasi:</strong> {{ $event->location }}</p>
    @endif

    @if ($event->platform)
        <p><strong>Platform:</strong> {{ $event->platform }}</p>
    @endif

    <p>
        <strong>Biaya:</strong>
        {{ $event->fee_type === 'gratis' ? 'Gratis' : 'Berbayar' }}

        @if ($event->fee_type === 'berbayar' && $event->price_amount)
            - Rp{{ number_format($event->price_amount, 0, ',', '.') }}
        @endif
    </p>

    <h2>Deskripsi Event</h2>
    <p>{{ $event->description }}</p>

    @if ($event->requires_registration && $event->registration_url)
        <a
            href="{{ $event->registration_url }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            Daftar Sekarang
        </a>
    @endif
</body>
</html>
