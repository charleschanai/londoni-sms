<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ingia') — Londoni Secondary School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="auth-body">

    <div class="auth-wrapper">
        <!-- Left Panel — School Branding -->
        <div class="auth-left d-none d-lg-flex">
            <div class="auth-left-content">
                <div class="auth-headline">
                    <div class="auth-brand-row">
                        <div class="auth-brand-logo">
                            <img src="{{ asset('images/school-logo.png') }}" alt="Gangilonga Logo">
                        </div>
                        <div class="auth-brand-logo">
                            <img src="{{ asset('images/tamisemi.png') }}" alt="TAMISEMI Logo">
                        </div>
                    </div>
                    <h1 class="auth-school-name">Gangilonga<br>English Medium</h1>
                    <p class="auth-school-name-sub">Pre & Primary School</p>
                    <p class="auth-header-motto">Elimu ya Ubora, Maadili na Uaminifu</p>
                    <p class="auth-header-contact">Email: info@gangilonga.ac.tz</p>
                    <p class="auth-header-note">TAMISEMI: Tunashirikiana kwa maendeleo ya elimu ya msingi na ustawi wa kizazi kijacho.</p>
                </div>
                <div class="auth-stats">
                    <div class="auth-stat">
                        <span class="stat-num">O & A</span>
                        <span class="stat-label">Level</span>
                    </div>
                    <div class="auth-stat">
                        <span class="stat-num">4</span>
                        <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Roles' : 'Roles' }}</span>
                    </div>
                    <div class="auth-stat">
                        <span class="stat-num">2</span>
                        <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Lugha' : 'Languages' }}</span>
                    </div>
                </div>
                <div class="auth-decorations">
                    <div class="auth-circle auth-circle-1"></div>
                    <div class="auth-circle auth-circle-2"></div>
                    <div class="auth-circle auth-circle-3"></div>
                </div>
            </div>
        </div>

        <!-- Right Panel — Form -->
        <div class="auth-right">
            <!-- Language Switcher -->
            <div class="auth-lang-switcher">
                <a href="{{ route('language.switch', 'sw') }}"
                   class="lang-btn {{ app()->getLocale() === 'sw' ? 'active' : '' }}">SW</a>
                <a href="{{ route('language.switch', 'en') }}"
                   class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            </div>

            <div class="auth-form-container">
                <!-- Mobile Logo -->
                <div class="auth-mobile-logo d-lg-none">
                    <div class="auth-mobile-brand">
                        <img src="{{ asset('images/school-logo.png') }}" alt="Gangilonga Logo">
                        <img src="{{ asset('images/tamisemi.png') }}" alt="TAMISEMI Logo">
                    </div>
                    <div class="auth-mobile-brand-text">
                        <span>Gangilonga English Medium</span>
                        <small>Elimu ya Ubora, Maadili na Uaminifu</small>
                    </div>
                </div>

                @yield('auth-content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
