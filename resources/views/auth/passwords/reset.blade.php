@extends('layouts.auth')

@section('title', config('app.alias') . ' | Reset Password')

@section('content')
<h5 class="mb-2" style="font-weight: 600; color: var(--text-dark);">{{ __('Reset Password') }}</h5>
<p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 14px;">
    Buat password baru untuk akun Anda.
</p>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label for="email" class="form-label">{{ __('Email Address') }}</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            </span>
            <input
                id="email"
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                name="email"
                value="{{ $email ?? old('email') }}"
                required
                autocomplete="email"
                autofocus
                placeholder="nama@example.com"
                style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);"
            >
        </div>
        @error('email')
            <div class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">{{ __('Password') }}</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </span>
            <input
                id="password"
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Password baru"
                style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);"
            >
        </div>
        @error('password')
            <div class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </span>
            <input
                id="password-confirm"
                type="password"
                class="form-control"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
                style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);"
            >
        </div>
    </div>

    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            {{ __('Reset Password') }}
        </button>
    </div>

    <div class="text-center" style="color: var(--text-muted); font-size: 14px;">
        Ingat password Anda? <a href="{{ route('login') }}">Masuk</a>
    </div>
</form>
@endsection
