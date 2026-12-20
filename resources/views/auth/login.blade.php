@extends('layouts.auth')

@section('title', config('app.alias') . ' | Login')

@section('content')
<form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
    @csrf

    <div class="mb-4">
        <label for="identity" class="form-label">Email atau Username</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-regular fa-user" aria-hidden="true"></i>
            </span>
            <input
                type="text"
                class="form-control @error('identity') is-invalid @enderror"
                id="identity"
                name="identity"
                placeholder="Masukkan email atau username Anda"
                required
                value="{{ old('identity') ?? '' }}"
                style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid var(--border);"
            >
        </div>
        @error('identity')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <div class="invalid-feedback d-none" id="emailClientError">
            <i class="fa-solid fa-circle-exclamation me-1"></i>Masukkan email atau username Anda
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text input-icon">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
            </span>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                placeholder="Masukkan password Anda"
                required
            >
            <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                <i class="fa-regular fa-eye" id="toggleIcon" aria-hidden="true"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
            <label class="form-check-label" for="remember" style="font-size: 14px; color: var(--text-muted);">
                Ingat saya
            </label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="font-size: 14px;">Lupa password?</a>
        @endif
    </div>

    <div class="d-grid mb-4">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
            <span id="submitText">Masuk Sekarang</span>
        </button>
    </div>

    <div class="divider">
        <span class="divider-text">atau masuk dengan</span>
    </div>

    <div class="row g-2 mb-4">
        <div class="col-12">
            <button type="button" class="btn social-btn w-100">
                <i class="fa fa-key me-2" style="color: var(--primary);"></i>SSO
            </button>
        </div>
    </div>

    @if (Route::has('register'))
        <div class="text-center" style="color: var(--text-muted); font-size: 14px;">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    @endif
</form>
@endsection

@push('scripts')
<script>
    (function($){
        'use strict';

        $(document).ready(function(){
            const $identity = $('#identity');
            const $password = $('#password');
            const $submit = $('#submitBtn');
            const $spinner = $('#submitSpinner');
            const $submitText = $('#submitText');
            const $togglePassword = $('#togglePassword');
            const $toggleIcon = $('#toggleIcon');

            // Auto focus on identity field
            setTimeout(function(){ $identity.trigger('focus'); }, 300);

            // Re-enable submit button when navigating back from browser cache
            $(window).on('pageshow', function () {
                $submit.prop('disabled', false);
                $spinner.addClass('d-none');
                $submitText.text('Masuk Sekarang');
            });

            // Toggle password visibility
            $togglePassword.on('click', function(){
                const isPassword = $password.attr('type') === 'password';
                $toggleIcon.css('transform', 'scale(0.8)');

                setTimeout(function(){
                    $password.attr('type', isPassword ? 'text' : 'password');
                    $toggleIcon
                        .removeClass('fa-eye fa-eye-slash')
                        .addClass(isPassword ? 'fa-eye-slash' : 'fa-eye')
                        .css('transform', 'scale(1)');
                }, 150);
            });

            // Form submission with loading state
            $('#loginForm').on('submit', function(){
                $submit.prop('disabled', true);
                $spinner.removeClass('d-none');
                $submitText.text('Memproses...');
            });
        });
    })(jQuery);
</script>
@endpush
