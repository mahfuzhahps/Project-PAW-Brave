@extends('admin.layouts.app')

@section('title', ($inspectionNote ? 'Ubah' : 'Tambah').' Catatan Pemeriksaan | BRAVE')

@section('content')
    <a class="admin-detail-back" href="{{ route('admin.events.show', $event) }}">← Kembali ke Detail Pengajuan</a>
    <div class="admin-page-heading admin-form-heading">
        <h1>{{ $inspectionNote ? 'Ubah' : 'Tambah' }} Catatan Pemeriksaan</h1>
        <p>{{ $event->title }} · Khusus Admin</p>
    </div>
    <section class="admin-table-card admin-detail-card">
        <form class="admin-form" method="POST"
              action="{{ route($inspectionNote ? 'admin.events.notes.update' : 'admin.events.notes.store', $event) }}">
            @csrf
            @if ($inspectionNote)
                @method('PUT')
            @endif
            <div class="admin-form-field">
                <label for="content">Isi catatan pemeriksaan</label>
                <textarea id="content" name="content" rows="7" maxlength="5000" required aria-describedby="note-help">{{ is_string(old('content', $inspectionNote?->content)) ? old('content', $inspectionNote?->content) : '' }}</textarea>
                <p id="note-help" class="admin-form-help">Maksimal satu catatan per event. Catatan hanya dapat dilihat dan dikelola Admin.</p>
            </div>
            <div class="admin-form-actions">
                <button class="admin-button admin-button-primary" type="submit">Simpan Catatan</button>
                <a class="admin-button admin-button-detail" href="{{ route('admin.events.show', $event) }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
