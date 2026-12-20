@extends('layouts.auth')

@section('title', config('app.alias') . ' | Konfirmasi Password')

@section('content')
<h5 class="mb-2" style="font-weight: 600; color: var(--text-dark);">{{ __('Confirm Password') }}</h5>
<p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 14px;">
    {{ __('Please confirm your password before continuing.') }}
</p>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="mb-4">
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
                autocomplete="current-password"
                style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);"
            >
        </div>
        @error('password')
            <div class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </div>
        @enderror
    </div>

    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary btn-lg">
            {{ __('Confirm Password') }}
        </button>
    </div>

    @if (Route::has('password.request'))
        <div class="text-center" style="color: var(--text-muted); font-size: 14px;">
            <a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
        </div>
    @endif
</form>
@endsection
