@extends('layouts.member')

@section('title', 'Event Saya')

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/my-events.css') }}">
@endpush

@section('content')
<div class="brave-main my-events-page">
    <section class="my-events-hero">
        <div>
            <span class="my-events-eyebrow">RUANG EVENT KAMU</span>
            <h1>Event Saya</h1>
            <p>Ajukan kegiatanmu dan pantau proses pemeriksaannya di sini.</p>
        </div>
        <a href="{{ route('my-events.create') }}" class="my-events-button">
            + Ajukan Event
        </a>
    </section>

    @if (session('success'))
        <div class="my-events-alert my-events-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="my-events-stats" aria-label="Ringkasan pengajuan event">
        <a href="{{ route('my-events.index', ['status' => 'all']) }}"
           class="my-events-stat {{ $selectedStatus === 'all' ? 'is-active' : '' }}">
            <span class="my-events-stat-label">Total Pengajuan</span>
            <strong>{{ $counts['all'] }}</strong>
        </a>

        <a href="{{ route('my-events.index', ['status' => 'pending']) }}"
           class="my-events-stat {{ $selectedStatus === 'pending' ? 'is-active' : '' }}">
            <span class="my-events-stat-label">Menunggu</span>
            <strong>{{ $counts['pending'] }}</strong>
        </a>

        <a href="{{ route('my-events.index', ['status' => 'approved']) }}"
           class="my-events-stat {{ $selectedStatus === 'approved' ? 'is-active' : '' }}">
            <span class="my-events-stat-label">Disetujui</span>
            <strong>{{ $counts['approved'] }}</strong>
        </a>

        <a href="{{ route('my-events.index', ['status' => 'rejected']) }}"
           class="my-events-stat {{ $selectedStatus === 'rejected' ? 'is-active' : '' }}">
            <span class="my-events-stat-label">Ditolak</span>
            <strong>{{ $counts['rejected'] }}</strong>
        </a>
    </section>

    <div class="my-events-section-heading">
        <div>
            <h2>Daftar Pengajuan</h2>
            <p>Event yang kamu ajukan melalui akun BRAVE.</p>
        </div>
        <span class="my-events-result-count">
            {{ $events->total() }} pengajuan
        </span>
    </div>

    @if ($events->isNotEmpty())
        <div class="my-events-grid">
            @foreach ($events as $event)
                <article class="my-event-card">
                    <div class="my-event-card-poster">
                        @if ($event->poster_path)
                            <img
                                src="{{ asset('storage/' . $event->poster_path) }}"
                                alt="Poster {{ $event->title }}"
                            >
                        @else
                            <span>BRAVE</span>
                        @endif
                    </div>

                    <div class="my-event-card-content">
                        <div class="my-event-card-topline">
                            <span class="my-event-category">
                                {{ $event->category?->name ?? 'Tanpa Kategori' }}
                            </span>

                            <span class="my-event-status my-event-status-{{ $event->status }}">
                                {{ $event->status === 'pending' ? 'Menunggu' : ($event->status === 'approved' ? 'Disetujui' : 'Ditolak') }}
                            </span>
                        </div>

                        <h3>{{ $event->title }}</h3>

                        <div class="my-event-meta">
                            <span>
                                Diajukan {{ $event->created_at?->format('d M Y') ?? '-' }}
                            </span>
                            <span>
                                {{ $event->start_at?->format('d M Y, H:i') ?? '-' }}
                            </span>
                            <span>
                                {{ $event->faculty?->code ?? 'Lintas fakultas / umum' }}
                            </span>
                        </div>

                        @if ($event->status === 'rejected' && $event->rejection_reason)
                            <div class="my-event-rejection-preview">
                                {{ \Illuminate\Support\Str::limit($event->rejection_reason, 115) }}
                            </div>
                        @endif

                        <a href="{{ route('my-events.show', $event) }}"
                           class="my-event-detail-link">
                            Lihat Detail Pengajuan <span>→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="my-events-pagination">
            {{ $events->links() }}
        </div>
    @else
        <div class="my-events-empty">
            <div class="my-events-empty-icon">＋</div>

            <h3>
                {{ $selectedStatus === 'all' ? 'Belum Ada Event yang Diajukan' : 'Belum Ada Pengajuan pada Status Ini' }}
            </h3>

            <p>
                {{ $selectedStatus === 'all' ? 'Punya kegiatan yang ingin dipublikasikan? Kirim pengajuan event pertamamu melalui BRAVE.' : 'Pengajuan dengan status ini belum tersedia.' }}
            </p>

            @if ($selectedStatus === 'all')
                <a href="{{ route('my-events.create') }}" class="my-events-button">
                    Ajukan Event Sekarang
                </a>
            @else
                <a href="{{ route('my-events.index') }}" class="my-events-text-link">
                    Lihat Semua Pengajuan
                </a>
            @endif
        </div>
    @endif
</div>
@endsection