@extends('layouts.guest')
@section('title', app()->getLocale() === 'sw' ? 'Nisaidie Neno la Siri' : 'Forgot Password')

@section('auth-content')
<div class="auth-form-header">
    <div class="auth-back-btn mb-3">
        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Rudi Kuingia' : 'Back to Login' }}
        </a>
    </div>
    <h2 class="auth-form-title">
        {{ app()->getLocale() === 'sw' ? 'Sahau Neno la Siri?' : 'Forgot Password?' }}
    </h2>
    <p class="auth-form-subtitle">
        {{ app()->getLocale() === 'sw'
            ? 'Weka barua pepe yako. Tutakutumia kiungo cha kubadilisha neno la siri.'
            : 'Enter your email address and we\'ll send you a password reset link.' }}
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="auth-form">
    @csrf
    <div class="form-group-lsms">
        <label class="form-label-lsms">
            <i class="bi bi-envelope-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email Address' }}
        </label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               class="form-control-lsms @error('email') is-invalid @enderror"
               placeholder="{{ app()->getLocale() === 'sw' ? 'barua pepe yako' : 'your email address' }}"
               required>
        @error('email')
            <div class="invalid-feedback-lsms">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn-auth-submit">
        <i class="bi bi-send-fill me-2"></i>
        {{ app()->getLocale() === 'sw' ? 'TUMA KIUNGO' : 'SEND RESET LINK' }}
    </button>
</form>
@endsection
