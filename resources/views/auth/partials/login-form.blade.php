@php
    $omitHeader ??= false;
    $hideRoleHints ??= false;
@endphp

@unless($omitHeader)
<div class="auth-form-header">
    <h2 class="auth-form-title">
        {{ app()->getLocale() === 'sw' ? 'Karibu Tena!' : 'Welcome Back!' }}
    </h2>
    <p class="auth-form-subtitle">
        {{ app()->getLocale() === 'sw'
            ? 'Ingiza taarifa zako ili uendelee'
            : 'Enter your credentials to continue' }}
    </p>
</div>
@endunless

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('login.post') }}" class="auth-form" id="loginForm">
    @csrf

    <!-- Email -->
    <div class="form-group-lsms">
        <label class="form-label-lsms">
            <i class="bi bi-envelope-fill me-1"></i>
            {{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email Address' }}
        </label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               class="form-control-lsms @error('email') is-invalid @enderror"
               placeholder="{{ app()->getLocale() === 'sw' ? 'mfano@shule.ac.tz' : 'example@school.ac.tz' }}"
               autocomplete="email"
               required>
        @error('email')
            <div class="invalid-feedback-lsms">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group-lsms">
        <div class="form-label-row">
            <label class="form-label-lsms">
                <i class="bi bi-lock-fill me-1"></i>
                {{ app()->getLocale() === 'sw' ? 'Neno la Siri' : 'Password' }}
            </label>
            <a href="{{ route('password.request') }}" class="forgot-link">
                {{ app()->getLocale() === 'sw' ? 'Umesahau?' : 'Forgot?' }}
            </a>
        </div>
        <div class="input-password-wrap">
            <input type="password"
                   name="password"
                   id="passwordInput"
                   class="form-control-lsms @error('password') is-invalid @enderror"
                   placeholder="••••••••"
                   autocomplete="current-password"
                   required>
            <button type="button" class="toggle-password" onclick="togglePassword()">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback-lsms">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="form-check-lsms">
        <input type="checkbox" name="remember" id="remember" class="form-check-input-lsms">
        <label for="remember">
            {{ app()->getLocale() === 'sw' ? 'Nikumbuke' : 'Remember me' }}
        </label>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-auth-submit" id="loginBtn">
        <span class="btn-text">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'INGIA' : 'LOGIN' }}
        </span>
        <span class="btn-loading d-none">
            <span class="spinner-border spinner-border-sm me-2"></span>
            {{ app()->getLocale() === 'sw' ? 'Tafadhali subiri...' : 'Please wait...' }}
        </span>
    </button>
</form>

@unless($hideRoleHints)
<div class="auth-role-hints mt-4">
    <p class="hints-label">
        {{ app()->getLocale() === 'sw' ? 'Ingia kama:' : 'Login as:' }}
    </p>
    <div class="role-hints-grid">
        <div class="role-hint">
            <i class="bi bi-shield-fill-check"></i>
            <span>Admin</span>
        </div>
        <div class="role-hint">
            <i class="bi bi-person-workspace"></i>
            <span>{{ app()->getLocale() === 'sw' ? 'Mwalimu' : 'Teacher' }}</span>
        </div>
        <div class="role-hint">
            <i class="bi bi-person-badge-fill"></i>
            <span>{{ app()->getLocale() === 'sw' ? 'Mwanafunzi' : 'Student' }}</span>
        </div>
        <div class="role-hint">
            <i class="bi bi-person-hearts"></i>
            <span>{{ app()->getLocale() === 'sw' ? 'Mzazi' : 'Parent' }}</span>
        </div>
    </div>
</div>
@endunless

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
document.getElementById('loginForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    if (btn) {
        btn.querySelector('.btn-text')?.classList.add('d-none');
        btn.querySelector('.btn-loading')?.classList.remove('d-none');
        setTimeout(function() { btn.disabled = true; }, 0);
    }
});
</script>
