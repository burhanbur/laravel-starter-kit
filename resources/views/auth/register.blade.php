@extends('layouts.auth')

@section('title', config('app.alias') . ' | Register')

@section('content')
<form method="POST" action="{{ route('register') }}" id="registerForm">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Contoh: budi_santoso" required>
        @error('username')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            </span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@example.com" required style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);">
        </div>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter" required style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);">
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </span>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);">
        </div>
    </div>

    <div class="d-grid mb-4">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtnReg">
            <span id="submitTextReg">Daftar Sekarang</span>
        </button>
    </div>

    <div class="text-center" style="color: var(--text-muted); font-size: 14px;">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function ($) {
        $('#registerForm').on('submit', function () {
            $('#submitBtnReg').prop('disabled', true);
            $('#submitTextReg').text('Memproses...');
        });
        $(window).on('pageshow', function () {
            $('#submitBtnReg').prop('disabled', false);
            $('#submitTextReg').text('Daftar Sekarang');
        });
    })(jQuery);
</script>
@endpush
