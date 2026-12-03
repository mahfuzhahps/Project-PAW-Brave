@extends('layouts.member')

@section('title', 'Detail Pengajuan Event')

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/my-events.css') }}">
@endpush

@section('content')
<div class="brave-main my-events-page">
    <a href="{{ route('my-events.index') }}" class="my-events-back">
        ← Kembali ke Event Saya
    </a>

    @if (session('success'))
        <div class="my-events-alert my-events-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="my-event-detail-heading">
        <div>
            <span class="my-events-eyebrow">DETAIL PENGAJUAN</span>
            <h1>{{ $event->title }}</h1>
            <p>
                Diajukan pada {{ $event->created_at?->format('d M Y, H:i') ?? '-' }}
            </p>
        </div>

        <span class="my-event-status my-event-status-{{ $event->status }} my-event-status-large">
            {{ $event->status === 'pending' ? 'Menunggu Pemeriksaan' : ($event->status === 'approved' ? 'Disetujui' : 'Ditolak') }}
        </span>
    </section>

    @if ($event->status === 'pending')
        <div class="my-events-review-message my-events-review-pending">
            <strong>Pengajuan sedang diperiksa.</strong>
            <span>
                Admin BRAVE sedang meninjau informasi event yang kamu kirim.
                Status akan berubah setelah proses pemeriksaan selesai.
            </span>
        </div>
    @elseif ($event->status === 'approved')
        <div class="my-events-review-message my-events-review-approved">
            <strong>Pengajuan event disetujui.</strong>
            <span>
                Event kamu sudah lolos pemeriksaan dan dapat ditemukan melalui halaman Jelajah Event.
            </span>
            <a href="{{ route('events.show', $event) }}">
                Lihat event di Jelajah Event →
            </a>
        </div>
    @else
        <div class="my-events-review-message my-events-review-rejected">
            <strong>Pengajuan event belum disetujui.</strong>
            <span>
                Perhatikan catatan dari admin berikut sebagai bahan perbaikan pengajuan.
            </span>

            @if ($event->rejection_reason)
                <div class="my-event-review-note">
                    {{ $event->rejection_reason }}
                </div>
            @endif
        </div>
    @endif

    <div class="my-event-detail-layout">
        <section class="my-event-detail-card">
            <div class="my-event-detail-card-heading">
                <h2>Informasi Event</h2>
                <span>{{ $event->category?->name ?? 'Tanpa Kategori' }}</span>
            </div>

            @if ($event->poster_path)
                <div class="my-event-detail-poster">
                    <img
                        src="{{ asset('storage/' . $event->poster_path) }}"
                        alt="Poster {{ $event->title }}"
                    >
                </div>
            @endif

            <div class="my-event-detail-description">
                <h3>Deskripsi</h3>
                <p>{{ $event->description }}</p>
            </div>

            @if ($event->schedule_note)
                <div class="my-event-detail-description">
                    <h3>Catatan Jadwal</h3>
                    <p>{{ $event->schedule_note }}</p>
                </div>
            @endif
        </section>

        <aside class="my-event-detail-card my-event-detail-sidebar">
            <h2>Rincian Kegiatan</h2>

            <dl class="my-event-detail-list">
                <div>
                    <dt>Penyelenggara</dt>
                    <dd>{{ $event->organizer }}</dd>
                </div>

                <div>
                    <dt>Fakultas</dt>
                    <dd>{{ $event->faculty?->name ?? 'Universitas / lintas fakultas' }}</dd>
                </div>

                <div>
                    <dt>Target Peserta</dt>
                    <dd>{{ $event->audience }}</dd>
                </div>

                <div>
                    <dt>Jadwal</dt>
                    <dd>{{ $event->date_label }}</dd>
                </div>

                <div>
                    <dt>Mulai</dt>
                    <dd>{{ $event->start_at?->format('d M Y, H:i') ?? '-' }}</dd>
                </div>

                <div>
                    <dt>Selesai</dt>
                    <dd>{{ $event->end_at?->format('d M Y, H:i') ?? 'Tidak dicantumkan' }}</dd>
                </div>

                <div>
                    <dt>Format</dt>
                    <dd>{{ ucfirst($event->format) }}</dd>
                </div>

                @if ($event->location)
                    <div>
                        <dt>Lokasi</dt>
                        <dd>{{ $event->location }}</dd>
                    </div>
                @endif

                @if ($event->platform)
                    <div>
                        <dt>Platform</dt>
                        <dd>{{ $event->platform }}</dd>
                    </div>
                @endif

                @if ($event->meeting_url)
                    <div>
                        <dt>Tautan Pertemuan</dt>
                        <dd>
                            <a href="{{ $event->meeting_url }}" target="_blank" rel="noopener noreferrer">
                                Buka tautan
                            </a>
                        </dd>
                    </div>
                @endif

                <div>
                    <dt>Biaya</dt>
                    <dd>
                        {{ in_array($event->fee_type, ['gratis', 'free'], true) ? 'Gratis' : 'Rp' . number_format((int) $event->price_amount, 0, ',', '.') }}
                    </dd>
                </div>

                <div>
                    <dt>Registrasi</dt>
                    <dd>{{ $event->requires_registration ? 'Wajib registrasi' : 'Tidak wajib' }}</dd>
                </div>

                @if ($event->registration_deadline)
                    <div>
                        <dt>Batas Registrasi</dt>
                        <dd>{{ $event->registration_deadline->format('d M Y') }}</dd>
                    </div>
                @endif

                @if ($event->registration_url)
                    <div>
                        <dt>Tautan Registrasi</dt>
                        <dd>
                            <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer">
                                Buka tautan
                            </a>
                        </dd>
                    </div>
                @endif

                @if ($event->reviewed_at)
                    <div>
                        <dt>Diperiksa Pada</dt>
                        <dd>{{ $event->reviewed_at->format('d M Y, H:i') }}</dd>
                    </div>
                @endif
            </dl>

            @if ($event->inspectionNote?->content)
                <div class="my-event-admin-note">
                    <strong>Catatan Pemeriksaan Admin</strong>
                    <p>{{ $event->inspectionNote->content }}</p>
                </div>
            @endif
        </aside>
    </div>

    <div class="my-event-detail-footer">
        <a href="{{ route('my-events.index') }}" class="my-events-secondary-button">
            Kembali ke Daftar Event
        </a>

        <a href="{{ route('my-events.create') }}" class="my-events-button">
            + Ajukan Event Lain
        </a>
    </div>
</div>
@endsection