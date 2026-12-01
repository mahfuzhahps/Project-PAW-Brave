@extends('admin.layouts.app')

@section('title', 'Ubah Event | BRAVE')

@section('content')
    @php
        $oldValue = static function (string $key, mixed $fallback = null): mixed {
            $value = old($key, $fallback);
            return is_scalar($value) || $value === null ? $value : $fallback;
        };
        $safeValue = static fn (mixed $value): string => is_scalar($value) ? (string) $value : '';
        $sessions = old('sessions', $event->sessions ?? []);
        $sessions = is_array($sessions) ? array_filter($sessions, 'is_array') : [];
    @endphp
    <a class="admin-detail-back" href="{{ route('admin.events.show', $event) }}">← Kembali ke Detail Pengajuan</a>
    <div class="admin-page-heading admin-form-heading">
        <h1>Ubah Event</h1>
        <p>Perbarui informasi {{ $event->title }}. Status pemeriksaan tetap {{ ucfirst($event->status) }}.</p>
    </div>
    <section class="admin-table-card admin-detail-card">
        <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="admin-form" data-event-editor>
            @csrf
            @method('PUT')
            <div class="admin-form-grid">
                <div class="admin-form-field admin-form-wide">
                    <label for="title">Judul event</label>
                    <input id="title" name="title" value="{{ $oldValue('title', $event->title) }}" maxlength="255" required>
                </div>
                <div class="admin-form-field">
                    <label for="organizer">Penyelenggara</label>
                    <input id="organizer" name="organizer" value="{{ $oldValue('organizer', $event->organizer) }}" maxlength="255" required>
                </div>
                <div class="admin-form-field">
                    <label for="audience">Peserta</label>
                    <input id="audience" name="audience" value="{{ $oldValue('audience', $event->audience) }}" maxlength="255" required>
                </div>
                <div class="admin-form-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) $oldValue('category_id', $event->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-field">
                    <label for="faculty_id">Fakultas penyelenggara</label>
                    <select id="faculty_id" name="faculty_id">
                        <option value="">Tingkat universitas / lintas fakultas</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}" @selected((string) $oldValue('faculty_id', $event->faculty_id) === (string) $faculty->id)>{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-field">
                    <label for="start_at">Waktu mulai</label>
                    <input id="start_at" type="datetime-local" name="start_at" value="{{ $oldValue('start_at', $event->start_at->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="admin-form-field">
                    <label for="end_at">Waktu selesai</label>
                    <input id="end_at" type="datetime-local" name="end_at" value="{{ $oldValue('end_at', $event->end_at?->format('Y-m-d\TH:i')) }}">
                </div>
                <div class="admin-form-field">
                    <label for="date_label">Keterangan jadwal</label>
                    <select id="date_label" name="date_label" required>
                        @foreach (['Tanggal event', 'Periode kegiatan', 'Periode pameran', 'Periode lomba', 'Periode seleksi', 'Jadwal pertemuan'] as $label)
                            <option value="{{ $label }}" @selected($oldValue('date_label', $event->date_label) === $label)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-field">
                    <label for="format">Format pelaksanaan</label>
                    <select id="format" name="format" required>
                        @foreach (['luring', 'daring', 'hybrid'] as $format)
                            <option value="{{ $format }}" @selected($oldValue('format', $event->format) === $format)>{{ ucfirst($format) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-field" data-for-format="luring hybrid">
                    <label for="location">Lokasi fisik</label>
                    <input id="location" name="location" value="{{ $oldValue('location', $event->location) }}" maxlength="255" data-required-when-active="true">
                </div>
                <div class="admin-form-field" data-for-format="daring hybrid">
                    <label for="platform">Platform daring</label>
                    <input id="platform" name="platform" value="{{ $oldValue('platform', $event->platform) }}" maxlength="255" data-required-when-active="true">
                </div>
                <div class="admin-form-field admin-form-wide" data-for-format="daring hybrid">
                    <label for="meeting_url">Tautan pertemuan daring (opsional)</label>
                    <input id="meeting_url" type="url" name="meeting_url" value="{{ $oldValue('meeting_url', $event->meeting_url) }}" maxlength="2048" placeholder="https://...">
                </div>
                <div class="admin-form-field">
                    <label for="fee_type">Jenis biaya</label>
                    <select id="fee_type" name="fee_type" required>
                        <option value="gratis" @selected($oldValue('fee_type', $event->fee_type) === 'gratis')>Gratis</option>
                        <option value="berbayar" @selected($oldValue('fee_type', $event->fee_type) === 'berbayar')>Berbayar</option>
                    </select>
                </div>
                <div class="admin-form-field" data-paid-only>
                    <label for="price_amount">Biaya pendaftaran (rupiah)</label>
                    <input id="price_amount" type="number" name="price_amount" value="{{ $oldValue('price_amount', $event->price_amount) }}" min="1" step="1">
                </div>
                <div class="admin-form-field admin-form-wide">
                    <input type="hidden" name="requires_registration" value="0">
                    <label class="admin-checkbox">
                        <input type="checkbox" name="requires_registration" value="1" @checked((bool) $oldValue('requires_registration', $event->requires_registration))>
                        <span>Peserta wajib mendaftar</span>
                    </label>
                </div>
                <div class="admin-form-field" data-registration-only>
                    <label for="registration_url">Tautan registrasi</label>
                    <input id="registration_url" type="url" name="registration_url" value="{{ $oldValue('registration_url', $event->registration_url) }}" maxlength="2048" placeholder="https://..." data-required-when-active="true">
                </div>
                <div class="admin-form-field" data-registration-only>
                    <label for="registration_deadline">Batas pendaftaran (opsional)</label>
                    <input id="registration_deadline" type="date" name="registration_deadline" value="{{ $oldValue('registration_deadline', $event->registration_deadline?->toDateString()) }}">
                </div>
                <div class="admin-form-field admin-form-wide">
                    <label for="poster">Poster (opsional)</label>
                    <input id="poster" type="file" name="poster" accept="image/jpeg,image/png,image/webp">
                    <p class="admin-form-help">JPG, PNG, atau WEBP, maksimal 4 MB. Unggah gambar baru untuk mengganti poster sebelumnya.</p>
                    @if ($event->poster_path)
                        <label class="admin-checkbox">
                            <input type="checkbox" name="remove_poster" value="1">
                            <span>Hapus poster sebelumnya</span>
                        </label>
                    @endif
                </div>
                <div class="admin-form-field admin-form-wide">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" maxlength="15000" required>{{ $oldValue('description', $event->description) }}</textarea>
                </div>
                <div class="admin-form-field admin-form-wide">
                    <label for="schedule_note">Keterangan jadwal tambahan (opsional)</label>
                    <textarea id="schedule_note" name="schedule_note" rows="3" maxlength="2000">{{ $oldValue('schedule_note', $event->schedule_note) }}</textarea>
                </div>
            </div>
            <section class="admin-session-section" aria-labelledby="session-heading">
                <h2 id="session-heading">Pertemuan terpisah (opsional)</h2>
                <p class="admin-form-help">Gunakan untuk kegiatan dengan beberapa pertemuan. Rentang tanggal akan mengikuti jadwal pertemuan yang disimpan.</p>
                <div data-session-list>
                    @foreach ($sessions as $index => $session)
                        <div class="admin-session-row" data-session-row data-session-index="{{ $index }}">
                            <div class="admin-form-field">
                                <label for="session-date-{{ $index }}">Tanggal</label>
                                <input id="session-date-{{ $index }}" type="date" name="sessions[{{ $index }}][date]" value="{{ $safeValue($session['date'] ?? '') }}" required>
                            </div>
                            <div class="admin-form-field">
                                <label for="session-time-{{ $index }}">Mulai</label>
                                <input id="session-time-{{ $index }}" type="time" name="sessions[{{ $index }}][time]" value="{{ $safeValue($session['time'] ?? '') }}" required>
                            </div>
                            <div class="admin-form-field">
                                <label for="session-end-{{ $index }}">Selesai</label>
                                <input id="session-end-{{ $index }}" type="time" name="sessions[{{ $index }}][end_time]" value="{{ $safeValue($session['end_time'] ?? '') }}" required>
                            </div>
                            <button class="admin-button admin-button-danger" type="button" data-remove-session>Hapus Pertemuan</button>
                        </div>
                    @endforeach
                </div>
                <template data-session-template>
                    <div class="admin-session-row" data-session-row data-session-index="__INDEX__">
                        <div class="admin-form-field"><label for="session-date-__INDEX__">Tanggal</label><input id="session-date-__INDEX__" type="date" name="sessions[__INDEX__][date]" required></div>
                        <div class="admin-form-field"><label for="session-time-__INDEX__">Mulai</label><input id="session-time-__INDEX__" type="time" name="sessions[__INDEX__][time]" required></div>
                        <div class="admin-form-field"><label for="session-end-__INDEX__">Selesai</label><input id="session-end-__INDEX__" type="time" name="sessions[__INDEX__][end_time]" required></div>
                        <button class="admin-button admin-button-danger" type="button" data-remove-session>Hapus Pertemuan</button>
                    </div>
                </template>
                <button class="admin-button admin-button-detail" type="button" data-add-session>Tambah Pertemuan</button>
            </section>
            <div class="admin-form-actions">
                <button class="admin-button admin-button-primary" type="submit">Simpan Perubahan</button>
                <a class="admin-button admin-button-detail" href="{{ route('admin.events.show', $event) }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
