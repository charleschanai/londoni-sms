<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Londoni SMS') — Londoni Secondary School</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Animate.css for animations -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <!-- AOS - Animate On Scroll -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="lsms-body">

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="lsms-wrapper">
        <!-- ─── SIDEBAR ──────────────────────────────────────────────── -->
        <aside class="lsms-sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="school-logo">
                    <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
                    <div class="school-info">
                        <span class="school-short">LONDONI</span>
                        <span class="school-type">{{ __('messages.school_name') }}</span>
                    </div>
                </div>
                <button class="sidebar-close d-lg-none" id="sidebarClose">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="sidebar-user">
                <img src="{{ auth()->user()->profile_photo_url }}" alt="avatar" class="sidebar-avatar">
                <div class="sidebar-user-info">
                    <span class="sidebar-username">{{ auth()->user()->name }}</span>
                    <span class="sidebar-role badge">
                        @switch(auth()->user()->role)
                            @case('admin')    {{ __('messages.admin') }}    @break
                            @case('teacher')  {{ __('messages.teacher') }}  @break
                            @case('student')  {{ __('messages.student') }}  @break
                            @case('parent')   {{ __('messages.parent') }}   @break
                        @endswitch
                    </span>
                </div>
            </div>

            <nav class="sidebar-nav">
                @include('partials.sidebar-' . auth()->user()->role)
            </nav>

            <div class="sidebar-footer">
                <!-- Language Switcher -->
                <div class="lang-switcher">
                    <a href="{{ route('language.switch', 'sw') }}"
                       class="lang-btn {{ app()->getLocale() === 'sw' ? 'active' : '' }}">SW</a>
                    <a href="{{ route('language.switch', 'en') }}"
                       class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>{{ __('messages.logout') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ─── MAIN CONTENT ─────────────────────────────────────────── -->
        <main class="lsms-main">
            <!-- Top Navbar -->
            <header class="lsms-topbar">
                <button class="topbar-toggle d-lg-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-title">
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('breadcrumb')
                    <nav aria-label="breadcrumb" class="d-none d-md-block">
                        <ol class="breadcrumb mb-0">
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                    @endif
                </div>
                <div class="topbar-actions">
                    <div class="topbar-time d-none d-md-flex">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ now()->format('d M Y') }}</span>
                    </div>
                    <div class="dropdown">
                        <button class="topbar-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->profile_photo_url }}" class="topbar-avatar" alt="">
                            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            @if(auth()->user()->isTeacher())
                            <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">
                                <i class="bi bi-person me-2"></i>{{ __('messages.profile') }}</a></li>
                            @elseif(auth()->user()->isStudent())
                            <li><a class="dropdown-item" href="{{ route('student.profile') }}">
                                <i class="bi bi-person me-2"></i>{{ __('messages.profile') }}</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-left me-2"></i>{{ __('messages.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="flash-container px-4 pt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <div class="lsms-content p-4">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <!-- AOS - Animate On Scroll -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Add animate.css classes dynamically
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on hover
            document.querySelectorAll('.card').forEach(card => {
                card.classList.add('animate__animated');
            });

            // Add fade-in to alerts
            document.querySelectorAll('.alert').forEach(alert => {
                alert.classList.add('animate__fadeInDown');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
