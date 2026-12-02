@if (strtolower($event['status']) === 'pending')
<dialog id="approve-event-dialog" class="admin-dialog admin-confirm-dialog admin-confirm-dialog-success" aria-labelledby="approve-event-title" aria-describedby="approve-event-description">
<button type="button" class="admin-dialog-close" data-close-dialog aria-label="Tutup konfirmasi persetujuan" autofocus>
@include('admin.partials.icon', ['name' => 'close'])
</button>
<div class="admin-dialog-header">
<span class="admin-dialog-symbol" aria-hidden="true">
@include('admin.partials.icon', ['name' => 'check'])
</span>
<h2 id="approve-event-title">Setujui event?</h2>
<p id="approve-event-description">Event akan berstatus Approved dan bisa dibuka dari katalog publik.</p>
</div>
<form action="{{ route('admin.events.approve', $event['id']) }}" method="POST">
@csrf
@method('PATCH')
<div class="admin-form-actions admin-dialog-footer">
<button type="button" class="admin-button admin-button-detail" data-close-dialog>Batal</button>
<button type="submit" class="admin-button admin-button-primary">Setujui Event</button>
</div>
</form>
</dialog>

<dialog id="reject-event-dialog" class="admin-dialog admin-confirm-dialog admin-confirm-dialog-danger" aria-labelledby="reject-event-title" aria-describedby="reject-event-description" @if ($errors->has('rejection_reason')) data-open-on-load @endif>
    <button type="button" class="admin-dialog-close" data-close-dialog aria-label="Tutup konfirmasi penolakan" autofocus>
        @include('admin.partials.icon', ['name' => 'close'])
    </button>
    <div class="admin-dialog-header">
        <span class="admin-dialog-symbol" aria-hidden="true">
            @include('admin.partials.icon', ['name' => 'close'])
        </span>
        <h2 id="reject-event-title">Tolak event?</h2>
        <p id="reject-event-description">Event akan berstatus Rejected. Tulis alasan agar penyelenggara dapat memperbaiki pengajuannya.</p>
    </div>
    <form action="{{ route('admin.events.reject', $event['id']) }}" method="POST" class="admin-form">
        @csrf
        @method('PATCH')
        <div class="admin-form-field admin-dialog-fields">
            <label for="rejection_reason">Alasan penolakan</label>
            <textarea id="rejection_reason" name="rejection_reason" rows="4" maxlength="2000" required @error('rejection_reason') aria-invalid="true" aria-describedby="rejection-reason-error" @enderror>{{ is_string(old('rejection_reason')) ? old('rejection_reason') : '' }}</textarea>
            @error('rejection_reason')
                <p id="rejection-reason-error" class="admin-field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-form-actions admin-dialog-footer">
            <button type="button" class="admin-button admin-button-detail" data-close-dialog>Batal</button>
            <button type="submit" class="admin-button admin-button-danger">Tolak Event</button>
        </div>
    </form>
</dialog>

@endif

<dialog id="delete-event-dialog" class="admin-dialog admin-confirm-dialog admin-confirm-dialog-danger" aria-labelledby="delete-event-title" aria-describedby="delete-event-description">
    <button type="button" class="admin-dialog-close" data-close-dialog aria-label="Tutup konfirmasi hapus event" autofocus>
        @include('admin.partials.icon', ['name' => 'close'])
    </button>
    <div class="admin-dialog-header">
        <span class="admin-dialog-symbol" aria-hidden="true">
            <svg class="brave-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M3 6h18M9 6V4h6v2M5 6l1 14h12l1-14M10 10v6m4-6v6" />
            </svg>
        </span>
        <h2 id="delete-event-title">Hapus event?</h2>
        <p id="delete-event-description">Event <strong>{{ $event['title'] }}</strong>, catatan pemeriksaan, dan event tersimpan terkait akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>
    </div>
    <form action="{{ route('admin.events.destroy', $event['id']) }}" method="POST">
        @csrf
        @method('DELETE')
        <div class="admin-form-actions admin-dialog-footer">
            <button type="button" class="admin-button admin-button-detail" data-close-dialog>Batal</button>
            <button type="submit" class="admin-button admin-button-danger">Hapus Event</button>
        </div>
    </form>
</dialog>

@if ($inspectionNote)
<dialog id="delete-note-dialog" class="admin-dialog admin-confirm-dialog admin-confirm-dialog-danger" aria-labelledby="delete-note-title" aria-describedby="delete-note-description">
<button type="button" class="admin-dialog-close" data-close-dialog aria-label="Tutup konfirmasi hapus catatan" autofocus>
@include('admin.partials.icon', ['name' => 'close'])
</button>
<div class="admin-dialog-header">
<span class="admin-dialog-symbol" aria-hidden="true">
<svg class="brave-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
<path d="M3 6h18M9 6V4h6v2M5 6l1 14h12l1-14M10 10v6m4-6v6" />
</svg>
</span>
<h2 id="delete-note-title">Hapus catatan pemeriksaan?</h2>
<p id="delete-note-description">Catatan pemeriksaan akan dihapus. Setelah itu, Admin dapat menambahkan catatan baru pada event ini.</p>
</div>
<form action="{{ route('admin.events.notes.destroy', $event['id']) }}" method="POST">
@csrf
@method('DELETE')
<div class="admin-form-actions admin-dialog-footer">
<button type="button" class="admin-button admin-button-detail" data-close-dialog>Batal</button>
<button type="submit" class="admin-button admin-button-danger">Hapus Catatan</button>
</div>
</form>
</dialog>
@endif