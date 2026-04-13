@extends('layouts.guest')
@section('title', app()->getLocale() === 'sw' ? 'Badilisha Neno la Siri' : 'Reset Password')

@section('auth-content')
<div class="auth-form-header">
    <h2 class="auth-form-title">
        {{ app()->getLocale() === 'sw' ? 'Badilisha Neno la Siri' : 'Reset Password' }}
    </h2>
    <p class="auth-form-subtitle">
        {{ app()->getLocale() === 'sw'
            ? 'Weka neno jipya la siri lenye usalama.'
            : 'Enter a new secure password below.' }}
    </p>
</div>

<form method="POST" action="{{ route('password.update') }}" class="auth-form">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group-lsms">
        <label class="form-label-lsms">
            <i class="bi bi-envelope-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email' }}
        </label>
        <input type="email" name="email" value="{{ $email ?? old('email') }}"
               class="form-control-lsms @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback-lsms">{{ $message }}</div> @enderror
    </div>

    <div class="form-group-lsms">
        <label class="form-label-lsms">
            <i class="bi bi-lock-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Neno Jipya la Siri' : 'New Password' }}
        </label>
        <div class="input-password-wrap">
            <input type="password" name="password" id="pw1"
                   class="form-control-lsms @error('password') is-invalid @enderror"
                   placeholder="•••••••• (min 8)" required>
            <button type="button" class="toggle-password" onclick="togglePw('pw1','eye1')">
                <i class="bi bi-eye" id="eye1"></i>
            </button>
        </div>
        @error('password') <div class="invalid-feedback-lsms">{{ $message }}</div> @enderror
    </div>

    <div class="form-group-lsms">
        <label class="form-label-lsms">
            <i class="bi bi-lock-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Thibitisha Neno Jipya' : 'Confirm New Password' }}
        </label>
        <div class="input-password-wrap">
            <input type="password" name="password_confirmation" id="pw2"
                   class="form-control-lsms" placeholder="••••••••" required>
            <button type="button" class="toggle-password" onclick="togglePw('pw2','eye2')">
                <i class="bi bi-eye" id="eye2"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-auth-submit">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ app()->getLocale() === 'sw' ? 'HIFADHI NENO JIPYA' : 'SAVE NEW PASSWORD' }}
    </button>
</form>

<script>
function togglePw(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.classList.toggle('bi-eye');
    ico.classList.toggle('bi-eye-slash');
}
</script>
@endsection
