<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — {{ app()->getLocale() === 'sw' ? 'Ukurasa Haupatikani' : 'Page Not Found' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f4f8; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-box { text-align: center; max-width: 440px; padding: 48px 32px; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.1); }
        .error-code { font-size: 80px; font-weight: 800; color: #3b82f6; line-height: 1; }
        .error-icon { font-size: 48px; color: #93c5fd; margin: 12px 0; }
        .error-title { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .error-msg { font-size: 14px; color: #64748b; margin-bottom: 24px; }
        .error-btn { display: inline-flex; align-items: center; gap: 8px; background: #1e3a8a; color: #fff; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; }
        .error-btn:hover { background: #1e40af; color: #fff; }
    </style>
</head>
<body>
<div class="error-box">
    <div class="error-code">404</div>
    <div class="error-icon"><i class="bi bi-search"></i></div>
    <h2 class="error-title">{{ app()->getLocale() === 'sw' ? 'Ukurasa Haupatikani' : 'Page Not Found' }}</h2>
    <p class="error-msg">{{ app()->getLocale() === 'sw' ? 'Ukurasa ulioutafuta haupo au umehamishwa.' : 'The page you are looking for does not exist or has been moved.' }}</p>
    <a href="{{ auth()->check() ? url('/') : route('login') }}" class="error-btn">
        <i class="bi bi-house-fill"></i>
        {{ app()->getLocale() === 'sw' ? 'Rudi Nyumbani' : 'Go Home' }}
    </a>
</div>
</body>
</html>
