
@extends('layouts.member')

@section('title', 'Pengaturan Pengguna')

@section(
    'auto-open-dialog',
    $errors->passwordUpdate->any()
        ? 'change-password'
        : ($errors->accountDelete->any() ? 'delete-account' : '')
)

@section('content')
    <section class="account-page settings-page">
        <div class="account-page__container">

            <div class="account-page__heading">
                <h1>Pengaturan Pengguna</h1>
                <p>Kelola keamanan dan pengaturan akun BRAVE kamu.</p>
            </div>

            @if (session('status'))
                <div class="account-alert account-alert--success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <section class="account-card settings-card">
                <div class="account-card__header">
                    <h2>Keamanan Akun</h2>
                </div>

                <div class="settings-action-row">
                    <div class="settings-action-row__description">
                        <h3>Password</h3>
                        <p>
                            Perbarui password secara berkala untuk menjaga
                            keamanan akun kamu.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="account-button account-button--secondary"
                        data-dialog-open="change-password"
                    >
                        Ubah Password
                    </button>
                </div>
            </section>

            <section class="account-card danger-zone-card">
                <div class="account-card__header">
                    <h2>Zona Berbahaya</h2>
                </div>

                <p class="danger-zone-card__description">
                    Menghapus akun akan mengakhiri akses kamu ke BRAVE.
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <button
                    type="button"
                    class="account-button account-button--danger"
                    data-dialog-open="delete-account"
                >
                    Hapus Akun
                </button>
            </section>

        </div>
    </section>

    <dialog
        class="account-dialog"
        id="changePasswordDialog"
        data-dialog="change-password"
        aria-labelledby="changePasswordTitle"
    >
        <div class="account-dialog__content">

            <div class="account-dialog__header">
                <div>
                    <h2 id="changePasswordTitle">Ubah Password</h2>
                    <p>Masukkan password saat ini dan password baru kamu.</p>
                </div>

                <button
                    type="button"
                    class="account-dialog__close"
                    data-dialog-close
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <form
                action="{{ route('settings.password.update') }}"
                method="POST"
                class="account-form"
            >
                @csrf
                @method('PUT')

                <div class="account-form__group">
                    <label for="currentPassword">Password saat ini</label>

                    <div class="account-form__password">
                        <input
                            type="password"
                            id="currentPassword"
                            name="current_password"
                            autocomplete="current-password"
                            required
                            data-required-message="Password saat ini wajib diisi."
                            class="@error('current_password', 'passwordUpdate') is-invalid @enderror"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="currentPassword"
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <svg data-eye-open viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg data-eye-closed viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3.1 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8"/>
                            </svg>
                        </button>
                    </div>

                    @error('current_password', 'passwordUpdate')
                        <small class="account-form__error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="account-form__group">
                    <label for="newPassword">Password baru</label>

                    <div class="account-form__password">
                        <input
                            type="password"
                            id="newPassword"
                            name="password"
                            autocomplete="new-password"
                            required
                            data-required-message="Password baru wajib diisi."
                            class="@error('password', 'passwordUpdate') is-invalid @enderror"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="newPassword"
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <svg data-eye-open viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg data-eye-closed viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3.1 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8"/>
                            </svg>
                        </button>
                    </div>

                    @error('password', 'passwordUpdate')
                        <small class="account-form__error">{{ $message }}</small>
                    @enderror

                    <small class="account-form__hint">
                        Minimal 8 karakter, mengandung huruf dan angka.
                    </small>
                </div>

                <div class="account-form__group">
                    <label for="confirmPassword">Konfirmasi password baru</label>

                    <div class="account-form__password">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                            data-required-message="Konfirmasi password baru wajib diisi."
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="confirmPassword"
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <svg data-eye-open viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg data-eye-closed viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3.1 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.8 10.8 0 0 0 4-.8"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="account-dialog__actions">
                    <button
                        type="button"
                        class="account-button account-button--secondary"
                        data-dialog-close
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="account-button account-button--primary"
                    >
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog
        class="account-dialog account-dialog--delete"
        id="deleteAccountDialog"
        data-dialog="delete-account"
        aria-labelledby="deleteAccountTitle"
    >
        <div class="account-dialog__content">

            <div class="account-dialog__header">
                <div>
                    <h2 id="deleteAccountTitle">Hapus Akun?</h2>
                    <p>
                        Kamu akan kehilangan akses ke akun BRAVE.
                        Pastikan keputusanmu sudah benar.
                    </p>
                </div>

                <button
                    type="button"
                    class="account-dialog__close"
                    data-dialog-close
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <form
                action="{{ route('settings.account.destroy') }}"
                method="POST"
                class="account-form"
            >
                @csrf
                @method('DELETE')


                <div class="account-form__group">
                    <label for="deleteCurrentPassword">
                        Masukkan password saat ini untuk konfirmasi
                    </label>

                    <input
                        type="password"
                        id="deleteCurrentPassword"
                        name="current_password"
                        autocomplete="current-password"
                        class="@error('current_password', 'accountDelete') is-invalid @enderror"
                    >

                    @error('current_password', 'accountDelete')
                        <small class="account-form__error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="account-dialog__actions">
                    <button
                        type="button"
                        class="account-button account-button--secondary"
                        data-dialog-close
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="account-button account-button--danger"
                    >
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </dialog>
@endsection
