@extends('layouts.main')

@section('title', config('app.alias') . ' | Profil Saya')

@push('styles')
<style>
    .sk-profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        background: rgba(59, 130, 246, 0.14);
        color: #2563eb;
        margin-right: 16px;
        flex-shrink: 0;
    }
    .sk-profile-header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
</style>
@endpush

@section('content')
    @php
        $words = explode(' ', trim($user->name ?? ''));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= mb_strtoupper(mb_substr($w, 0, 1));
        }
        $initials = $initials ?: 'U';
    @endphp

    <div class="mb-4">
        <x-card>
            <div class="sk-profile-header">
                <div class="sk-profile-avatar">{{ $initials }}</div>
                <div>
                    <h4 class="font-weight-bold fw-bold mb-1">{{ $user->name }}</h4>
                    <div class="text-muted small mb-1">
                        {{ '@' . $user->username }} &bull; {{ $user->email }}
                    </div>
                    <div>
                        @forelse($user->roles as $role)
                            <span class="badge badge-primary mr-1">{{ $role->name }}</span>
                        @empty
                            <span class="badge badge-secondary">Tanpa Peran</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-card>
    </div>

    <div class="row">
        <div class="col-lg-7 col-12 mb-4">
            <x-card title="Informasi Profil">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label class="font-weight-bold fw-semibold mb-1" for="profile_name">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="profile_name" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
                                @error('name')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label class="font-weight-bold fw-semibold mb-1" for="profile_username">Username <span class="text-danger">*</span></label>
                                <input type="text" id="profile_username" name="username" class="form-control" required value="{{ old('username', $user->username) }}">
                                @error('username')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label class="font-weight-bold fw-semibold mb-1" for="profile_email">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" id="profile_email" name="email" class="form-control" required value="{{ old('email', $user->email) }}">
                                @error('email')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label class="font-weight-bold fw-semibold mb-1" for="profile_phone">Nomor Telepon</label>
                                <input type="text" id="profile_phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                                @error('phone')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save mr-1"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="col-lg-5 col-12 mb-4">
            <x-card title="Ubah Password">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="font-weight-bold fw-semibold mb-1" for="current_password">Password Saat Ini <span class="text-danger">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required placeholder="Masukkan password saat ini">
                        @error('current_password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold fw-semibold mb-1" for="new_password">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" id="new_password" name="password" class="form-control" required placeholder="Minimal 8 karakter">
                        @error('password')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold fw-semibold mb-1" for="password_confirmation">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="Ulangi password baru">
                    </div>

                    <div class="mt-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fa fa-key mr-1"></i> Perbarui Password
                        </button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection
