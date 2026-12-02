
@extends('layouts.member')

@section('title', 'Ajukan Event')

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/my-events.css') }}">
@endpush

@section('content')
<div class="brave-main my-events-page">
    <a href="{{ route('my-events.index') }}" class="my-events-back">
        ← Kembali ke Event Saya
    </a>

    <section class="my-events-form-heading">
        <span class="my-events-eyebrow">PUBLIKASIKAN KEGIATANMU</span>
        <h1>Ajukan Event</h1>
        <p>
            Lengkapi informasi event dengan benar. Pengajuanmu akan diperiksa admin
            sebelum ditampilkan di Jelajah Event.
        </p>
    </section>

    @if ($errors->any())
        <div class="my-events-alert my-events-alert-error">
            <strong>Pengajuan belum bisa dikirim.</strong>
            <span>Periksa kembali bagian yang ditandai dan lengkapi data yang masih kurang.</span>
        </div>
    @endif

    <form action="{{ route('my-events.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="my-event-form">
        @csrf

        <section class="my-event-form-section">
            <div class="my-event-form-section-heading">
                <span>01</span>
                <div>
                    <h2>Informasi Event</h2>
                    <p>Informasi dasar mengenai kegiatan yang akan diajukan.</p>
                </div>
            </div>

            <div class="my-event-form-grid">
                <div class="my-event-field my-event-field-wide">
                    <label for="title">Nama event <span>*</span></label>
                    <input id="title" name="title" value="{{ old('title') }}"
                           maxlength="255" placeholder="Contoh: Workshop UI/UX Design" required>
                    @error('title')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="organizer">Penyelenggara <span>*</span></label>
                    <input id="organizer" name="organizer" value="{{ old('organizer') }}"
                           maxlength="255" placeholder="Nama organisasi atau panitia" required>
                    @error('organizer')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="audience">Target peserta <span>*</span></label>
                    <input id="audience" name="audience"
                           value="{{ old('audience', 'Mahasiswa Universitas Brawijaya') }}"
                           maxlength="255" placeholder="Contoh: Mahasiswa UB" required>
                    @error('audience')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="category_id">Kategori event <span>*</span></label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="faculty_id">Fakultas penyelenggara</label>
                    <select id="faculty_id" name="faculty_id">
                        <option value="">Universitas / lintas fakultas</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}"
                                @selected((string) old('faculty_id') === (string) $faculty->id)>
                                {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('faculty_id')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field my-event-field-wide">
                    <label for="description">Deskripsi event <span>*</span></label>
                    <textarea id="description" name="description" rows="6"
                              maxlength="15000"
                              placeholder="Jelaskan gambaran kegiatan, tujuan, dan hal menarik dari event ini..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        <section class="my-event-form-section">
            <div class="my-event-form-section-heading">
                <span>02</span>
                <div>
                    <h2>Jadwal dan Pelaksanaan</h2>
                    <p>Tentukan waktu dan lokasi atau platform kegiatan.</p>
                </div>
            </div>

            <div class="my-event-form-grid">
                <div class="my-event-field">
                    <label for="start_at">Waktu mulai <span>*</span></label>
                    <input id="start_at" type="datetime-local" name="start_at"
                           value="{{ old('start_at') }}" required>
                    @error('start_at')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="end_at">Waktu selesai</label>
                    <input id="end_at" type="datetime-local" name="end_at"
                           value="{{ old('end_at') }}">
                    @error('end_at')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="date_label">Keterangan jadwal <span>*</span></label>
                    <select id="date_label" name="date_label" required>
                        @foreach (['Tanggal event', 'Periode kegiatan', 'Periode pameran', 'Periode lomba', 'Periode seleksi'] as $label)
                            <option value="{{ $label }}"
                                @selected(old('date_label', 'Tanggal event') === $label)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('date_label')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field">
                    <label for="format">Format event <span>*</span></label>
                    <select id="format" name="format" required>
                        <option value="luring" @selected(old('format', 'luring') === 'luring')>Luring</option>
                        <option value="daring" @selected(old('format') === 'daring')>Daring</option>
                        <option value="hybrid" @selected(old('format') === 'hybrid')>Hybrid</option>
                    </select>
                    @error('format')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field" data-format-field="luring hybrid">
                    <label for="location">Lokasi kegiatan <span>*</span></label>
                    <input id="location" name="location" value="{{ old('location') }}"
                           maxlength="255"
                           placeholder="Contoh: Gedung F, Universitas Brawijaya"
                           data-required="true">
                    @error('location')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field" data-format-field="daring hybrid">
                    <label for="platform">Platform daring <span>*</span></label>
                    <input id="platform" name="platform" value="{{ old('platform') }}"
                           maxlength="255" placeholder="Contoh: Zoom Meeting"
                           data-required="true">
                    @error('platform')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field my-event-field-wide" data-format-field="daring hybrid">
                    <label for="meeting_url">Tautan pertemuan (opsional)</label>
                    <input id="meeting_url" type="url" name="meeting_url"
                           value="{{ old('meeting_url') }}" maxlength="2048"
                           placeholder="https://...">
                    @error('meeting_url')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field my-event-field-wide">
                    <label for="schedule_note">Catatan jadwal tambahan (opsional)</label>
                    <textarea id="schedule_note" name="schedule_note" rows="3"
                              maxlength="2000"
                              placeholder="Informasi tambahan terkait jadwal kegiatan...">{{ old('schedule_note') }}</textarea>
                    @error('schedule_note')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        <section class="my-event-form-section">
            <div class="my-event-form-section-heading">
                <span>03</span>
                <div>
                    <h2>Biaya dan Registrasi</h2>
                    <p>Tambahkan informasi biaya dan cara peserta mendaftar.</p>
                </div>
            </div>

            <div class="my-event-form-grid">
                <div class="my-event-field">
                    <label for="fee_type">Jenis biaya <span>*</span></label>
                    <select id="fee_type" name="fee_type" required>
                        <option value="gratis" @selected(old('fee_type', 'gratis') === 'gratis')>Gratis</option>
                        <option value="berbayar" @selected(old('fee_type') === 'berbayar')>Berbayar</option>
                    </select>
                    @error('fee_type')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field" data-paid-field>
                    <label for="price_amount">Biaya pendaftaran (rupiah) <span>*</span></label>
                    <input id="price_amount" type="number" name="price_amount"
                           value="{{ old('price_amount') }}" min="1" step="1"
                           placeholder="Contoh: 50000" data-required="true">
                    @error('price_amount')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field my-event-field-wide">
                    <input type="hidden" name="requires_registration" value="0">
                    <label class="my-event-checkbox">
                        <input id="requires_registration" type="checkbox"
                               name="requires_registration" value="1"
                               @checked((bool) old('requires_registration'))>
                        <span>Peserta wajib melakukan registrasi sebelum mengikuti event</span>
                    </label>
                </div>

                <div class="my-event-field" data-registration-field>
                    <label for="registration_url">Tautan registrasi <span>*</span></label>
                    <input id="registration_url" type="url" name="registration_url"
                           value="{{ old('registration_url') }}" maxlength="2048"
                           placeholder="https://..." data-required="true">
                    @error('registration_url')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="my-event-field" data-registration-field>
                    <label for="registration_deadline">Batas pendaftaran</label>
                    <input id="registration_deadline" type="date"
                           name="registration_deadline"
                           value="{{ old('registration_deadline') }}">
                    @error('registration_deadline')
                        <small class="my-event-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        <section class="my-event-form-section">
            <div class="my-event-form-section-heading">
                <span>04</span>
                <div>
                    <h2>Poster Event</h2>
                    <p>Unggah poster agar informasi event lebih mudah dikenali.</p>
                </div>
            </div>

            <div class="my-event-field">
                <label for="poster">Poster (opsional)</label>
                <input id="poster" type="file" name="poster"
                       accept="image/jpeg,image/png,image/webp">
                <small class="my-event-field-help">
                    Format JPG, PNG, atau WEBP dengan ukuran maksimal 4 MB.
                </small>
                @error('poster')
                    <small class="my-event-field-error">{{ $message }}</small>
                @enderror
            </div>
        </section>

        <div class="my-event-form-footer">
            <p>
                Pastikan informasi yang kamu masukkan sudah benar sebelum mengirim pengajuan.
            </p>

            <div>
                <a href="{{ route('my-events.index') }}" class="my-events-secondary-button">
                    Batal
                </a>
                <button type="submit" class="my-events-button">
                    Kirim Pengajuan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const format = document.getElementById('format');
    const feeType = document.getElementById('fee_type');
    const registration = document.getElementById('requires_registration');

    const updateFormat = () => {
        document.querySelectorAll('[data-format-field]').forEach((field) => {
            const active = field.dataset.formatField.split(' ').includes(format.value);
            field.hidden = !active;

            const input = field.querySelector('[data-required]');

            if (input) {
                input.required = active;
            }
        });
    };

    const updateFee = () => {
        const field = document.querySelector('[data-paid-field]');
        const active = feeType.value === 'berbayar';

        field.hidden = !active;
        field.querySelector('input').required = active;
    };

    const updateRegistration = () => {
        document.querySelectorAll('[data-registration-field]').forEach((field) => {
            field.hidden = !registration.checked;

            const input = field.querySelector('[data-required]');

            if (input) {
                input.required = registration.checked;
            }
        });
    };

    format.addEventListener('change', updateFormat);
    feeType.addEventListener('change', updateFee);
    registration.addEventListener('change', updateRegistration);

    updateFormat();
    updateFee();
    updateRegistration();
});
</script>
@endpush