<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Londoni Secondary School — Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="welcome-body">

    <!-- Language Switcher -->
    <div class="welcome-lang">
        <a href="{{ route('language.switch', 'sw') }}"
           class="lang-btn {{ app()->getLocale() === 'sw' ? 'active' : '' }}">SW</a>
        <a href="{{ route('language.switch', 'en') }}"
           class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
    </div>

    <!-- Hero Section -->
    <section class="welcome-hero">
        <div class="welcome-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6 welcome-left">
                    <div class="welcome-badge">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mfumo wa Kisasa' : 'Modern School System' }}
                    </div>
                    <h1 class="welcome-title">
                        Londoni<br>
                        <span class="welcome-title-accent">Secondary</span><br>
                        School
                    </h1>
                    <p class="welcome-subtitle">
                        {{ app()->getLocale() === 'sw'
                            ? 'Mfumo wa kisasa wa kusimamia shule — wanafunzi, walimu, matokeo na ripoti zote mahali pamoja.'
                            : 'Modern school management system — students, teachers, results and reports all in one place.' }}
                    </p>
                    <div class="welcome-actions">
                        <a href="{{ route('login') }}" class="btn-welcome-primary">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            {{ app()->getLocale() === 'sw' ? 'Ingia Mfumoni' : 'Login to System' }}
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="welcome-stats">
                        <div class="welcome-stat">
                            <span class="ws-num">O & A</span>
                            <span class="ws-label">Level</span>
                        </div>
                        <div class="welcome-stat-divider"></div>
                        <div class="welcome-stat">
                            <span class="ws-num">4</span>
                            <span class="ws-label">{{ app()->getLocale() === 'sw' ? 'Aina za Watumiaji' : 'User Roles' }}</span>
                        </div>
                        <div class="welcome-stat-divider"></div>
                        <div class="welcome-stat">
                            <span class="ws-num">SW/EN</span>
                            <span class="ws-label">{{ app()->getLocale() === 'sw' ? 'Lugha' : 'Languages' }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 welcome-right d-none d-lg-flex">
                    <div class="welcome-cards">
                        <!-- Role cards floating -->
                        <div class="role-card role-card-admin">
                            <i class="bi bi-shield-fill-check"></i>
                            <span>Admin</span>
                        </div>
                        <div class="role-card role-card-teacher">
                            <i class="bi bi-person-workspace"></i>
                            <span>{{ app()->getLocale() === 'sw' ? 'Mwalimu' : 'Teacher' }}</span>
                        </div>
                        <div class="role-card role-card-student">
                            <i class="bi bi-person-badge-fill"></i>
                            <span>{{ app()->getLocale() === 'sw' ? 'Mwanafunzi' : 'Student' }}</span>
                        </div>
                        <div class="role-card role-card-parent">
                            <i class="bi bi-person-hearts"></i>
                            <span>{{ app()->getLocale() === 'sw' ? 'Mzazi' : 'Parent' }}</span>
                        </div>
                        <!-- Center emblem -->
                        <div class="welcome-emblem">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="welcome-features py-5">
        <div class="container">
            <h2 class="features-title text-center mb-5">
                {{ app()->getLocale() === 'sw' ? 'Vipengele vya Mfumo' : 'System Features' }}
            </h2>
            <div class="row g-4">
                @php
                $features = app()->getLocale() === 'sw' ? [
                    ['icon' => 'bi-person-badge-fill',     'title' => 'Usajili wa Wanafunzi',   'desc' => 'Sajili wanafunzi wapya, simamia taarifa zao na mikondo yao.'],
                    ['icon' => 'bi-clipboard2-check-fill', 'title' => 'Ingiza Alama',            'desc' => 'Walimu wanaweza kuingiza alama kwa urahisi na mfumo uhesabu moja kwa moja.'],
                    ['icon' => 'bi-award-fill',            'title' => 'Mfumo wa Alama',          'desc' => 'O-Level na A-Level grading, division kwa masomo 7 bora, nafasi automatic.'],
                    ['icon' => 'bi-file-earmark-text-fill','title' => 'Ripoti & Kadi',           'desc' => 'Chapisha kadi za matokeo zenye alama, wastani, division na nafasi.'],
                    ['icon' => 'bi-graph-up-arrow',        'title' => 'Uchambuzi wa Utendaji',   'desc' => 'Linganisha utendaji wa wanafunzi na takwimu za darasa nzima.'],
                    ['icon' => 'bi-globe',                 'title' => 'Lugha Mbili',             'desc' => 'Mfumo unasaidia Kiswahili na Kiingereza kwa watumiaji wote.'],
                ] : [
                    ['icon' => 'bi-person-badge-fill',     'title' => 'Student Registration',   'desc' => 'Register new students, manage their information and class assignments.'],
                    ['icon' => 'bi-clipboard2-check-fill', 'title' => 'Mark Entry',              'desc' => 'Teachers enter marks easily and the system calculates everything automatically.'],
                    ['icon' => 'bi-award-fill',            'title' => 'Grading System',          'desc' => 'O-Level & A-Level grading, division from best 7 subjects, automatic positions.'],
                    ['icon' => 'bi-file-earmark-text-fill','title' => 'Reports & Cards',         'desc' => 'Print report cards showing marks, averages, divisions and positions.'],
                    ['icon' => 'bi-graph-up-arrow',        'title' => 'Performance Analysis',    'desc' => 'Compare student performance and view full class statistics.'],
                    ['icon' => 'bi-globe',                 'title' => 'Bilingual',               'desc' => 'System supports both Swahili and English for all users.'],
                ];
                @endphp

                @foreach($features as $feature)
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi {{ $feature['icon'] }}"></i>
                        </div>
                        <h4 class="feature-title">{{ $feature['title'] }}</h4>
                        <p class="feature-desc">{{ $feature['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="welcome-footer">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Londoni Secondary School Management System.
                {{ app()->getLocale() === 'sw' ? 'Haki zote zimehifadhiwa.' : 'All rights reserved.' }}
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
