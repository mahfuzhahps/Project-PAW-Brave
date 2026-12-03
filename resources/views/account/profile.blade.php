
@extends('layouts.member')

@section('title', 'Profil Pengguna')

@section('content')
    @php
        $nameParts = preg_split('/\s+/', trim($user->name)) ?: [];

        $initials = collect($nameParts)
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $roleLabels = [
            'mahasiswa' => 'Mahasiswa',
            'admin' => 'Administrator',
        ];

        $roleLabel = $roleLabels[$user->role] ?? ucfirst($user->role);
    @endphp

    <section class="account-page profile-page">
        <div class="account-page__container">

            <div class="account-page__heading">
                <h1>Profil Pengguna</h1>
                <p>Lihat informasi akun BRAVE kamu.</p>
            </div>

            <section class="profile-identity-card">
                <div class="profile-identity-card__avatar">
                    {{ $initials ?: 'U' }}
                </div>

                <div class="profile-identity-card__info">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>

                    <span class="profile-identity-card__role">
                        {{ $roleLabel }}
                    </span>
                </div>
            </section>

            <section class="account-card profile-details-card">
                <div class="account-card__header">
                    <h2>Informasi Akun</h2>
                </div>

                <div class="profile-detail-row">
                    <span class="profile-detail-row__label">Nama lengkap</span>
                    <span class="profile-detail-row__value">{{ $user->name }}</span>
                </div>

                <div class="profile-detail-row">
                    <span class="profile-detail-row__label">Alamat email</span>
                    <span class="profile-detail-row__value">{{ $user->email }}</span>
                </div>

                <div class="profile-detail-row">
                    <span class="profile-detail-row__label">Jenis akun</span>
                    <span class="profile-detail-row__value">{{ $roleLabel }}</span>
                </div>

                <div class="profile-detail-row">
                    <span class="profile-detail-row__label">Status akun</span>

                    <span class="profile-detail-row__value">
                        <span class="account-status">
                            <span class="account-status__dot"></span>
                            Aktif
                        </span>
                    </span>
                </div>
            </section>

        </div>
    </section>
@endsection