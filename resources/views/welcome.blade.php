<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('messages.welcome_meta_description') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.school_name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .popup-hover { transition: all 0.3s ease; cursor: pointer; }
        .popup-hover:hover { transform: scale(1.05); text-shadow: 0 0 20px rgba(254, 240, 138, 0.8); color: #fef08a !important; }
        .feature-popup { transition: all 0.3s ease; cursor: pointer; padding: 8px 12px; border-radius: 8px; }
        .feature-popup:hover { transform: translateY(-5px) scale(1.02); background: rgba(255, 255, 255, 0.1); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3); }
        .welcome-visual-core:hover { transform: scale(1.1) !important; box-shadow: 0 12px 40px rgba(255, 255, 255, 0.6) !important; background: rgba(255, 255, 255, 0.3) !important; }
    </style>
</head>
<body class="welcome-body welcome-body-v2">

    <!-- Welcome Banner with School Branding - Top Section -->
    <div class="welcome-banner">
        <div class="welcome-banner-content">
            <div class="welcome-banner-logo">
                <img src="{{ asset('images/school-logo.png') }}" alt="Gangilonga School Logo">
            </div>

            <div class="welcome-banner-text">
                <h2 class="welcome-banner-title">Karibu Gangilonga</h2>
                <p class="welcome-banner-subtitle">Shule ya Kiingereza — Awali na Msingi</p>
                <p class="welcome-banner-tagline">Mfumo wa kisasa wa shule — jamii yenye nguvu na mfumo salama.</p>
                <div class="welcome-banner-info">
                    <p><strong>Motto:</strong> Elimu ya Ubora, Maadili na Uaminifu</p>
                    <p><strong>Email:</strong> info@gangilonga.ac.tz</p>
                    <p class="welcome-banner-note"><strong>TAMISEMI:</strong> Tunashirikiana kwa maendeleo ya elimu ya msingi na ustawi wa kizazi kijacho.</p>
                </div>
            </div>

            <div class="welcome-banner-logo">
                <img src="{{ asset('images/tamisemi.png') }}" alt="TAMISEMI Logo">
            </div>
        </div>
    </div>

    <!-- Clock and Language Switcher -->
    <div class="welcome-top-bar">
        <span class="welcome-system-clock">
            <i class="bi bi-clock me-1"></i>
            <span class="lsms-live-clock" data-lsms-clock="datetime" data-show-seconds="true">{{ now()->timezone(config('app.timezone'))->format('D, d M Y, H:i:s') }}</span>
        </span>
    </div>

    @php
    $welcomeFeatures = [
        ['icon' => 'bi-person-badge-fill', 'title' => 'Registration', 'desc' => 'Students, streams and records in one place.'],
        ['icon' => 'bi-clipboard2-check-fill', 'title' => 'Marks & results', 'desc' => 'Mark entry with automatic averages.'],
        ['icon' => 'bi-file-earmark-text-fill', 'title' => 'Reports', 'desc' => 'Report cards and class summaries.'],
        ['icon' => 'bi-graph-up-arrow', 'title' => 'Insights', 'desc' => 'Performance and attendance tracking.'],
        ['icon' => 'bi-shield-lock-fill', 'title' => 'Secure access', 'desc' => 'Role-based sign-in and a protected digital hub.'],
    ];
    @endphp

    <section class="welcome-hero welcome-hero-photo">
        <div class="welcome-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container welcome-hero-inner">
            <div class="row align-items-center min-vh-100 py-5 welcome-hero-row">
                <div class="col-lg-6 welcome-left position-relative">
                    <div class="welcome-hero-message-frame welcome-hero-message-frame-animated" role="region" aria-label="School welcome message">
                        <h1 class="welcome-title-stack welcome-title-animated mb-0">
                            <span class="wts-line wts-line-welcome" style="display: block; text-align: center; font-size: 1.8rem; margin-bottom: 10px;">
                                Gangilonga English Medium — Pre & Primary School
                            </span>
                            <span class="wts-line wts-line-tag" style="display: block; text-align: center; font-size: 1.2rem; opacity: 0.85;">
                                Welcome to Gangilonga English Medium — Pre & Primary School. A modern school hub — a vibrant learning community and a secure digital system.
                            </span>
                        </h1>
                    </div>

                    <div class="welcome-bottom-features welcome-bottom-features-animated">
                        <p class="welcome-bottom-features-label popup-hover">
                            {{ __('messages.welcome_about_system') }}
                        </p>
                        <ul class="welcome-feature-chips welcome-feature-chips-animated list-unstyled mb-0">
                            @foreach($welcomeFeatures as $wf)
                            <li class="welcome-feature-chip feature-popup">
                                <i class="bi {{ $wf['icon'] }}"></i>
                                <span><strong>{{ $wf['title'] }}</strong> — {{ $wf['desc'] }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                 <div class="col-lg-6 welcome-right d-flex mt-5 mt-lg-0">
                    <div class="welcome-visual welcome-visual-animated">
                        <div class="welcome-orbit welcome-orbit-1"></div>
                        <div class="welcome-orbit welcome-orbit-2"></div>
                        <div class="welcome-orbit welcome-orbit-3"></div>
                        <a href="{{ route('login') }}"
                                class="welcome-visual-core welcome-core-link welcome-core-animated"
                                aria-label="Go to login page"
                                style="color: #fff; border: none; padding: 24px 36px; font-size: 1.4rem; font-weight: 700; width: 160px; height: 160px; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; cursor: pointer; text-decoration: none; pointer-events: auto; z-index: 10;">
                            <i class="bi bi-box-arrow-in-right welcome-core-icon" aria-hidden="true" style="font-size: 1.5rem;"></i>
                            <span class="welcome-core-text" style="letter-spacing: 0.05em;">Login</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="welcome-footer welcome-footer-compact">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} {{ __('messages.school_name') }}.
                All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
