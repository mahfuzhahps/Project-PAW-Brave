@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan | BRAVE')

@section('content')
    @php
        $formatTanggal = static fn ($tanggal) =>
            \Carbon\Carbon::parse($tanggal)
                ->locale('id')
                ->translatedFormat('j F Y');

        $requiresRegistration = (bool) ($event['requires_registration'] ?? false);
        $registrationUrl = trim((string) ($event['registration_url'] ?? ''));
        $registrationUrlValid = filter_var($registrationUrl, FILTER_VALIDATE_URL) !== false
            && in_array(
                strtolower((string) parse_url($registrationUrl, PHP_URL_SCHEME)),
                ['http', 'https'],
                true
            );
    @endphp

    <a class="admin-detail-back"
       href="{{ route('admin.events.index') }}">
        ← Kembali ke Kelola Event
    </a>

    <div class="admin-detail-heading">
        <div class="admin-page-heading">
            <h1>{{ $event['title'] }}</h1>
            <p>Detail pengajuan event.</p>
        </div>

        <span class="admin-status admin-status-{{ strtolower($event['status']) }}">
            <span aria-hidden="true"></span>
            {{ $event['status'] }}
        </span>
    </div>

    <section class="admin-table-card admin-detail-card">
        <div class="admin-event-overview">
            <div class="admin-event-poster">
                @if (!empty($event['poster_path']))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event['poster_path']) }}" alt="Poster {{ $event['title'] }}">
                @else
                    @include('admin.partials.icon', ['name' => 'picture'])
                    <span>Poster belum tersedia</span>
                @endif
            </div>
        <dl class="admin-detail-grid">
            <div>
                <dt>Penyelenggara</dt>
                <dd>{{ $event['organizer'] }}</dd>
            </div>

            <div>
                <dt>Kategori</dt>
                <dd>{{ $event['category'] }}</dd>
            </div>

            <div>
                <dt>{{ $event['date_label'] ?? 'Tanggal event' }}</dt>

                <dd>
                    @if (!empty($event['sessions']))
                        @foreach ($event['sessions'] as $session)
                            <div>
                                {{ $formatTanggal($session['date']) }}
                                · {{ $session['time'] }}@if (!empty($session['end_time']))–{{ $session['end_time'] }}@endif WIB
                            </div>
                        @endforeach

                    @elseif (($event['end_date'] ?? $event['date']) !== $event['date'])
                        {{ $formatTanggal($event['date']) }}
                        –
                        {{ $formatTanggal($event['end_date']) }}

                    @else
                        {{ $formatTanggal($event['date']) }}
                        · {{ $event['time'] }}@if (!empty($event['end_time']))–{{ $event['end_time'] }}@endif WIB
                    @endif
                </dd>

                @if (!empty($event['schedule_note']))
                    <dd>{{ $event['schedule_note'] }}</dd>
                @endif
            </div>

            <div>
                <dt>Format pelaksanaan</dt>
                <dd>{{ ucfirst($event['format']) }}</dd>
            </div>

            <div>
                @if ($event['format'] === 'daring')
                    <dt>Platform pelaksanaan</dt>
                    <dd>
                        {{ $event['platform'] ?? 'Platform belum dicantumkan' }}
                    </dd>

                @elseif ($event['format'] === 'hybrid')
                    <dt>Lokasi dan platform</dt>
                    <dd>
                        <div>
                            Luring:
                            {{ $event['location'] ?? 'Lokasi belum dicantumkan' }}
                        </div>

                        <div>
                            Daring:
                            {{ $event['platform'] ?? 'Platform belum dicantumkan' }}
                        </div>
                    </dd>

                @else
                    <dt>Lokasi pelaksanaan</dt>
                    <dd>
                        {{ $event['location'] ?? 'Lokasi belum dicantumkan' }}
                    </dd>
                @endif
            </div>

            <div>
                <dt>Peserta</dt>
                <dd>{{ $event['audience'] }}</dd>
            </div>

            <div>
                <dt>Biaya</dt>
                <dd>
                    @if ($event['fee_type'] === 'gratis')
                        Gratis
                    @else
                        Rp{{ number_format($event['price_amount'], 0, ',', '.') }}
                    @endif
                </dd>
            </div>

            <div>
                <dt>Tautan registrasi</dt>
                <dd>
                    @if (!$requiresRegistration)
                        Tidak perlu mendaftar.
                    @elseif ($registrationUrlValid)
                        <a class="admin-detail-link"
                           href="{{ $registrationUrl }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            Buka tautan registrasi (tab baru)
                        </a>
                    @elseif ($registrationUrl === '')
                        Tautan registrasi belum dicantumkan.
                    @else
                        Tautan registrasi belum valid.
                    @endif
                </dd>

                @if ($requiresRegistration && !empty($event['registration_deadline']))
                    <dd class="admin-detail-help">
                        Batas pendaftaran:
                        {{ $formatTanggal($event['registration_deadline']) }}
                    </dd>
                @endif
            </div>

            <div class="admin-detail-wide">
                <dt>Deskripsi</dt>
                <dd class="admin-detail-description">{{ $event['description'] ?? 'Deskripsi belum dicantumkan.' }}</dd>
            </div>

            @if (strtolower($event['status']) === 'rejected')
                <div class="admin-detail-wide admin-detail-rejection">
                    <dt>Alasan penolakan</dt>
                    <dd>
                        {{ $event['rejection_reason'] ?? 'Alasan penolakan belum dicantumkan.' }}
                    </dd>
                </div>
            @endif
        </dl>
        </div>
    </section>

    <section class="admin-table-card admin-note-card" aria-labelledby="inspection-note-title">
        <div class="admin-note-heading">
            <div>
                <h2 id="inspection-note-title">Catatan Pemeriksaan</h2>
                <p class="admin-form-help">Khusus Admin · Maksimal satu catatan per event</p>
            </div>
            @if ($inspectionNote)
                <div class="admin-action-group">
                    <a class="admin-button admin-button-detail" href="{{ route('admin.events.notes.edit', $event['id']) }}">Ubah Catatan</a>
                    <button class="admin-button admin-button-danger" type="button" data-open-dialog="delete-note-dialog">Hapus Catatan</button>
                </div>
            @else
                <a class="admin-button admin-button-detail" href="{{ route('admin.events.notes.create', $event['id']) }}">Tambah Catatan</a>
            @endif
        </div>
        @if ($inspectionNote)
            <p class="admin-note-content">{{ $inspectionNote->content }}</p>
            <p class="admin-form-help">Dibuat oleh {{ $inspectionNote->admin->name }} · Diperbarui {{ $inspectionNote->updated_at->locale('id')->translatedFormat('j F Y, H:i') }} WIB</p>
        @else
            <p class="admin-note-empty">Belum ada catatan pemeriksaan.</p>
        @endif
    </section>

    <section class="admin-table-card admin-actions" aria-label="Tindakan admin">
        <div class="admin-action-group">
            @if (strtolower($event['status']) === 'pending')
                <button class="admin-button admin-button-primary" type="button" data-open-dialog="approve-event-dialog">Setujui</button>
                <button class="admin-button admin-button-danger" type="button" data-open-dialog="reject-event-dialog">Tolak</button>
            @else
                <span class="admin-form-help">Pengajuan sudah berstatus {{ $event['status'] }}.</span>
            @endif
        </div>
        <div class="admin-action-group">
            <a class="admin-button admin-button-detail" href="{{ route('admin.events.edit', $event['id']) }}">Ubah Event</a>
            <button class="admin-button admin-button-danger" type="button" data-open-dialog="delete-event-dialog">Hapus Event</button>
        </div>
    </section>

    @include('admin.events.dialogs')
@endsection
