@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mipangilio ya Mfumo' : 'System Settings')
@section('page-title', app()->getLocale() === 'sw' ? 'Mipangilio ya Mfumo' : 'System Settings')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" class="lsms-form">
    @csrf

    <div class="row g-4">

        {{-- School Information --}}
        <div class="col-lg-8">
            <div class="lsms-card">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-building-fill me-2" style="color:#2563eb"></i>
                        {{ $sw ? 'Taarifa za Shule' : 'School Information' }}
                    </h5>
                </div>
                <div class="lsms-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ $sw ? 'Jina la Shule' : 'School Name' }} *</label>
                                <input type="text" name="school_name" class="form-control-lsms"
                                       value="{{ $settings['school_name'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ $sw ? 'Anwani' : 'Address' }}</label>
                                <input type="text" name="school_address" class="form-control-lsms"
                                       value="{{ $settings['school_address'] }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ $sw ? 'Simu' : 'Phone' }}</label>
                                <input type="text" name="school_phone" class="form-control-lsms"
                                       value="{{ $settings['school_phone'] }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ $sw ? 'Barua pepe' : 'Email' }}</label>
                                <input type="email" name="school_email" class="form-control-lsms"
                                       value="{{ $settings['school_email'] }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ $sw ? 'Kauli mbiu' : 'School Motto' }}</label>
                                <input type="text" name="school_motto" class="form-control-lsms"
                                       value="{{ $settings['school_motto'] }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grading System Display --}}
            <div class="lsms-card mt-4">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-trophy-fill me-2" style="color:#f59e0b"></i>
                        {{ $sw ? 'Mfumo wa Daraja (Tazama tu)' : 'Grading System (Read Only)' }}
                    </h5>
                </div>
                <div class="lsms-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="background:#f8fafc;border-radius:10px;padding:14px;border:1px solid #e2e8f0">
                                <div style="font-size:13px;font-weight:800;margin-bottom:10px;color:#1e3a8a">
                                    <i class="bi bi-mortarboard-fill me-2"></i>O-Level
                                </div>
                                @foreach([['A','75-100','1','#22c55e'],['B','65-74','2','#3b82f6'],['C','45-64','3','#06b6d4'],['D','30-44','4','#f59e0b'],['F','0-29','5','#ef4444']] as [$g,$r,$p,$c])
                                <div style="display:flex;align-items:center;gap:8px;padding:5px 0;border-bottom:1px solid #f1f5f9">
                                    <span style="width:28px;height:28px;border-radius:6px;background:{{ $c }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px">{{ $g }}</span>
                                    <span style="font-size:12px;flex:1">{{ $r }}%</span>
                                    <span style="font-size:11px;color:#64748b">{{ $sw ? 'Pointi' : 'Point' }}: {{ $p }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background:#f8fafc;border-radius:10px;padding:14px;border:1px solid #e2e8f0">
                                <div style="font-size:13px;font-weight:800;margin-bottom:10px;color:#5b21b6">
                                    <i class="bi bi-mortarboard-fill me-2"></i>A-Level
                                </div>
                                @foreach([['A','80-100','1','#22c55e'],['B','70-79','2','#3b82f6'],['C','60-69','3','#06b6d4'],['D','50-59','4','#f59e0b'],['E','40-49','5','#f97316'],['S','30-39','6','#94a3b8'],['F','0-29','7','#ef4444']] as [$g,$r,$p,$c])
                                <div style="display:flex;align-items:center;gap:8px;padding:4px 0;border-bottom:1px solid #f1f5f9">
                                    <span style="width:28px;height:28px;border-radius:6px;background:{{ $c }};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px">{{ $g }}</span>
                                    <span style="font-size:12px;flex:1">{{ $r }}%</span>
                                    <span style="font-size:11px;color:#64748b">{{ $sw ? 'Pointi' : 'Point' }}: {{ $p }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:10px 14px;margin-top:12px;font-size:12px;color:#92400e">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        {{ $sw ? 'Mfumo wa daraja umedhibitiwa na msimamizi wa mfumo (developer). Wasiliana ili kubadilisha.' : 'Grading system is controlled by the system developer. Contact to modify.' }}
                    </div>
                </div>
            </div>

            {{-- Division system --}}
            <div class="lsms-card mt-4">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-award-fill me-2" style="color:#7c3aed"></i>
                        {{ $sw ? 'Mfumo wa Divisheni (O-Level)' : 'Division System (O-Level)' }}
                    </h5>
                </div>
                <div class="lsms-card-body">
                    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">
                        @foreach(['I'=>['7-17','#22c55e'],'II'=>['18-21','#3b82f6'],'III'=>['22-25','#06b6d4'],'IV'=>['26-33','#f59e0b'],'0'=>['34+','#ef4444']] as $div=>[$pts,$color])
                        <div style="text-align:center;padding:14px 8px;border-radius:10px;border:1px solid {{ $color }}20;background:{{ $color }}15">
                            <div style="font-size:20px;font-weight:800;color:{{ $color }}">{{ $div }}</div>
                            <div style="font-size:11px;color:#64748b;margin-top:4px">{{ $pts }} {{ $sw ? 'pointi' : 'points' }}</div>
                            <div style="font-size:10px;color:#94a3b8">{{ $sw ? 'Masomo 7 Bora' : 'Best 7 subjects' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- System preferences --}}
        <div class="col-lg-4">
            <div class="lsms-card">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-gear-fill me-2" style="color:#d97706"></i>
                        {{ $sw ? 'Mipangilio ya Mfumo' : 'System Preferences' }}
                    </h5>
                </div>
                <div class="lsms-card-body">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Lugha ya Msingi' : 'Default Language' }}</label>
                        <select name="default_lang" class="form-select-lsms">
                            <option value="sw" {{ $settings['default_lang']==='sw' ? 'selected' : '' }}>
                                🇹🇿 Kiswahili
                            </option>
                            <option value="en" {{ $settings['default_lang']==='en' ? 'selected' : '' }}>
                                🇬🇧 English
                            </option>
                        </select>
                    </div>
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Eneo la Wakati' : 'Timezone' }}</label>
                        <select name="timezone" class="form-select-lsms">
                            <option value="Africa/Dar_es_Salaam" {{ $settings['timezone']==='Africa/Dar_es_Salaam' ? 'selected' : '' }}>
                                Africa/Dar es Salaam (EAT)
                            </option>
                            <option value="Africa/Nairobi" {{ $settings['timezone']==='Africa/Nairobi' ? 'selected' : '' }}>
                                Africa/Nairobi (EAT)
                            </option>
                            <option value="UTC" {{ $settings['timezone']==='UTC' ? 'selected' : '' }}>
                                UTC
                            </option>
                        </select>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn-lsms-primary">
                            <i class="bi bi-floppy-fill me-2"></i>
                            {{ $sw ? 'Hifadhi Mipangilio' : 'Save Settings' }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- System Info --}}
            <div class="lsms-card mt-4">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-info-circle-fill me-2" style="color:#2563eb"></i>
                        {{ $sw ? 'Taarifa za Mfumo' : 'System Info' }}
                    </h5>
                </div>
                <div class="lsms-card-body p-0">
                    @foreach([
                        [$sw ? 'Mfumo' : 'Framework', 'Laravel 10'],
                        [$sw ? 'Lugha' : 'Language', 'PHP 8.1+'],
                        [$sw ? 'Hifadhidata' : 'Database', 'MySQL'],
                        [$sw ? 'Toleo' : 'Version', 'v1.0.0'],
                        [$sw ? 'Sasa' : 'Current Time', now()->format('d/m/Y H:i')],
                        [$sw ? 'Mwaka wa Masomo' : 'Academic Year', \App\Models\AcademicYear::current()?->name ?? '—'],
                    ] as [$label, $value])
                    <div style="display:flex;justify-content:space-between;padding:10px 16px;border-bottom:1px solid #f1f5f9;font-size:13px">
                        <span style="color:#64748b;font-weight:600">{{ $label }}</span>
                        <span style="font-weight:700">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Backup section --}}
            <div class="lsms-card mt-4">
                <div class="lsms-card-header">
                    <h5 class="lsms-card-title">
                        <i class="bi bi-cloud-arrow-down-fill me-2" style="color:#16a34a"></i>
                        {{ $sw ? 'Hifadhi na Urejesho' : 'Backup & Restore' }}
                    </h5>
                </div>
                <div class="lsms-card-body">
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px;margin-bottom:12px;font-size:13px;color:#166534">
                        <i class="bi bi-shield-check-fill me-2"></i>
                        {{ $sw ? 'Data yako imehifadhiwa katika MySQL. Tumia phpMyAdmin ku-export database.' : 'Your data is stored in MySQL. Use phpMyAdmin to export the database.' }}
                    </div>
                    <a href="http://localhost/phpmyadmin" target="_blank" class="btn-lsms-outline w-100" style="justify-content:center">
                        <i class="bi bi-database-fill-down me-2"></i>
                        {{ $sw ? 'Fungua phpMyAdmin' : 'Open phpMyAdmin' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection