@extends('layouts.auth')

@section('title', config('app.alias') . ' | Verifikasi Email')

@section('content')
<h5 class="mb-3" style="font-weight: 600; color: var(--text-dark);">{{ __('Verify Your Email Address') }}</h5>

@if (session('resent'))
    <div class="alert alert-success" role="alert">
        {{ __('A fresh verification link has been sent to your email address.') }}
    </div>
@endif

<p style="color: var(--text-muted); margin-bottom: 1.5rem;">
    {{ __('Before proceeding, please check your email for a verification link.') }}
    {{ __('If you did not receive the email') }},
</p>

<form method="POST" action="{{ route('verification.resend') }}">
    @csrf
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            {{ __('Click Here to Request Another') }}
        </button>
    </div>
</form>

<div class="text-center mt-4" style="color: var(--text-muted); font-size: 14px;">
    <a href="{{ route('login') }}">Kembali ke Login</a>
</div>
@endsection
