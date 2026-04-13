@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Dashibodi ya Admin' : 'Admin Dashboard')
@section('page-title', '')

@push('styles')
<style>
:root{
  --ad-blue:#2563eb;  --ad-blue-lt:#dbeafe;
  --ad-green:#16a34a; --ad-green-lt:#dcfce7;
  --ad-orange:#d97706;--ad-orange-lt:#fef3c7;
  --ad-red:#dc2626;   --ad-red-lt:#fee2e2;
  --ad-purple:#7c3aed;--ad-purple-lt:#ede9fe;
  --ad-teal:#0891b2;  --ad-teal-lt:#cffafe;
  --ad-radius:14px;
  --ad-shadow:0 1px 3px rgba(0,0,0,.07),0 4px 12px rgba(0,0,0,.05);
}
.ad-wrap{display:flex;flex-direction:column;gap:20px}
.ad-row{display:grid;gap:16px}
.ad-row-4{grid-template-columns:repeat(4,1fr)}
.ad-row-3{grid-template-columns:repeat(3,1fr)}
.ad-row-2{grid-template-columns:repeat(2,1fr)}
.ad-row-73{grid-template-columns:2fr 1fr}
.ad-row-37{grid-template-columns:1fr 2fr}

/* Card */
.ad-card{background:#fff;border-radius:var(--ad-radius);border:1px solid #e2e8f0;box-shadow:var(--ad-shadow);overflow:hidden}
.ad-card-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e2e8f0}
.ad-card-title{font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;margin:0}
.ad-card-body{padding:18px}
.ad-card-body.p0{padding:0}

/* Banner */
.ad-banner{background:linear-gradient(135deg,#1e1b4b 0%,#1e3a8a 40%,#2563eb 100%);border-radius:var(--ad-radius);padding:24px 28px;color:#fff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden}
.ad-banner::before{content:'';position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.05)}
.ad-banner::after{content:'';position:absolute;right:80px;bottom:-80px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.03)}
.ad-banner-left h2{font-size:22px;font-weight:800;margin:0 0 4px}
.ad-banner-left p{font-size:13px;opacity:.8;margin:0}
.ad-banner-right{display:flex;gap:24px;z-index:1}
.ad-bs{text-align:center}
.ad-bs-val{display:block;font-size:28px;font-weight:800;line-height:1}
.ad-bs-lbl{font-size:11px;opacity:.7;font-weight:500}

/* Stat cards */
.ad-stat{border-radius:var(--ad-radius);padding:16px;position:relative;overflow:hidden;transition:transform .2s;color:#fff}
.ad-stat:hover{transform:translateY(-2px)}
.ad-stat-blue  {background:linear-gradient(135deg,#1e40af,#3b82f6)}
.ad-stat-green {background:linear-gradient(135deg,#15803d,#22c55e)}
.ad-stat-orange{background:linear-gradient(135deg,#b45309,#f59e0b)}
.ad-stat-purple{background:linear-gradient(135deg,#6d28d9,#8b5cf6)}
.ad-stat-teal  {background:linear-gradient(135deg,#0e7490,#06b6d4)}
.ad-stat-red   {background:linear-gradient(135deg,#991b1b,#ef4444)}
.ad-stat-indigo{background:linear-gradient(135deg,#3730a3,#6366f1)}
.ad-stat-pink  {background:linear-gradient(135deg,#9d174d,#ec4899)}
.ad-stat-icon{font-size:20px;opacity:.9;margin-bottom:8px}
.ad-stat-val{font-size:26px;font-weight:800;display:block;line-height:1}
.ad-stat-lbl{font-size:11px;font-weight:600;opacity:.85;margin-top:3px;display:block}
.ad-stat-sub{font-size:10px;opacity:.7;margin-top:6px;display:block}
.ad-stat-bg{position:absolute;right:-8px;top:50%;transform:translateY(-50%);font-size:64px;opacity:.12}
.ad-stat-link{position:absolute;bottom:10px;right:12px;font-size:10px;font-weight:700;opacity:.8;text-decoration:none;color:#fff}

/* Alert */
.ad-alert{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:10px;font-size:13px;font-weight:500;margin-bottom:8px}
.ad-alert:last-child{margin-bottom:0}
.ad-alert-danger {background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.ad-alert-warning{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
.ad-alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.ad-alert-info   {background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe}
.ad-alert i{font-size:16px;flex-shrink:0;margin-top:1px}

/* Table */
.ad-table{width:100%;border-collapse:collapse;font-size:13px}
.ad-table th{background:#f8fafc;color:#475569;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;padding:9px 14px;text-align:left;border-bottom:1px solid #e2e8f0}
.ad-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9}
.ad-table tr:last-child td{border-bottom:none}
.ad-table tr:hover td{background:#f8fafc}

/* Buttons */
.ad-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;border:none;transition:all .15s;font-family:inherit;text-decoration:none}
.ad-btn-blue  {background:#2563eb;color:#fff}.ad-btn-blue:hover{background:#1d4ed8;color:#fff}
.ad-btn-green {background:#16a34a;color:#fff}.ad-btn-green:hover{background:#15803d;color:#fff}
.ad-btn-outline{background:transparent;color:#2563eb;border:1.5px solid #2563eb}
.ad-btn-outline:hover{background:#2563eb;color:#fff}
.ad-btn-sm{padding:5px 10px;font-size:11px}
.ad-btn-danger{background:#dc2626;color:#fff}.ad-btn-danger:hover{background:#991b1b;color:#fff}

/* Badge */
.ad-badge{display:inline-block;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700}
.ad-badge-blue  {background:#dbeafe;color:#1e40af}
.ad-badge-green {background:#dcfce7;color:#166534}
.ad-badge-orange{background:#fef3c7;color:#92400e}
.ad-badge-red   {background:#fee2e2;color:#991b1b}
.ad-badge-purple{background:#ede9fe;color:#5b21b6}
.ad-badge-teal  {background:#cffafe;color:#155e75}

/* Division badges */
.div-badge{display:inline-block;padding:3px 10px;border-radius:6px;font-weight:800;font-size:11px}
.div-I{background:#dcfce7;color:#166534}.div-II{background:#dbeafe;color:#1e40af}
.div-III{background:#cffafe;color:#155e75}.div-IV{background:#fef9c3;color:#713f12}
.div-0{background:#fee2e2;color:#991b1b}

/* Progress */
.ad-progress{height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden}
.ad-progress-fill{height:100%;border-radius:4px;transition:width .6s}

/* Quick actions */
.qa-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
.qa-btn{display:flex;flex-direction:column;align-items:center;gap:8px;padding:16px 10px;border-radius:12px;font-size:12px;font-weight:700;cursor:pointer;border:none;transition:all .15s;font-family:inherit;text-decoration:none}
.qa-btn i{font-size:22px}
.qa-btn:hover{transform:translateY(-2px);box-shadow:0 4px 16px rgba(0,0,0,.12)}
.qa-blue  {background:#dbeafe;color:#1e40af}.qa-blue:hover{background:#1e40af;color:#fff}
.qa-green {background:#dcfce7;color:#166534}.qa-green:hover{background:#166534;color:#fff}
.qa-orange{background:#fef3c7;color:#92400e}.qa-orange:hover{background:#d97706;color:#fff}
.qa-purple{background:#ede9fe;color:#5b21b6}.qa-purple:hover{background:#5b21b6;color:#fff}
.qa-teal  {background:#cffafe;color:#155e75}.qa-teal:hover{background:#0891b2;color:#fff}
.qa-red   {background:#fee2e2;color:#991b1b}.qa-red:hover{background:#dc2626;color:#fff}

/* Activity log */
.act-row{display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid #f1f5f9}
.act-row:last-child{border-bottom:none}
.act-dot{width:8px;height:8px;border-radius:50%;background:#3b82f6;flex-shrink:0;margin-top:5px}
.act-user{font-size:12px;font-weight:700}
.act-desc{font-size:12px;color:#64748b}
.act-time{font-size:10px;color:#94a3b8;margin-top:2px}

/* Submission progress */
.sub-row{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9}
.sub-row:last-child{border-bottom:none}
.sub-info{flex:1;min-width:0}
.sub-title{font-size:12px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sub-meta{font-size:10px;color:#64748b}
.sub-pct{font-size:12px;font-weight:800;min-width:36px;text-align:right}

/* Chart */
.ad-chart{position:relative;height:200px}
.ad-chart-sm{height:160px}

/* Responsive */
@media(max-width:1199px){
  .ad-row-4{grid-template-columns:repeat(2,1fr)}
  .ad-row-73,.ad-row-37{grid-template-columns:1fr}
}
@media(max-width:767px){
  .ad-row-3,.ad-row-2{grid-template-columns:1fr}
  .ad-row-4{grid-template-columns:1fr 1fr}
  .ad-banner{flex-direction:column}
  .qa-grid{grid-template-columns:repeat(3,1fr)}
}
</style>
@endpush

@section('content')
@php
$sw = app()->getLocale() === 'sw';
$currentTime = now()->format('H:i');
$greeting = (int)now()->format('H') < 12
    ? ($sw ? 'Habari za Asubuhi' : 'Good Morning')
    : ((int)now()->format('H') < 17
        ? ($sw ? 'Habari za Mchana' : 'Good Afternoon')
        : ($sw ? 'Habari za Jioni' : 'Good Evening'));
@endphp

<div class="ad-wrap">

{{-- ═══ 1. WELCOME BANNER ═══════════════════════════════════════════ --}}
<div class="ad-banner">
    <div class="ad-banner-left">
        <h2>
            <i class="bi bi-shield-fill-check me-2" style="opacity:.8"></i>
            {{ $greeting }}, {{ auth()->user()->name }}!
        </h2>
        <p>
            Admin Control Panel &nbsp;•&nbsp;
            @if($currentYear)
            {{ $sw ? 'Mwaka wa Masomo:' : 'Academic Year:' }} <strong>{{ $currentYear->name }}</strong>
            @endif
            &nbsp;•&nbsp; {{ now()->format('d M Y, H:i') }}
        </p>
    </div>
    <div class="ad-banner-right">
        <div class="ad-bs">
            <span class="ad-bs-val">{{ number_format($stats['total_students']) }}</span>
            <span class="ad-bs-lbl">{{ $sw ? 'Wanafunzi' : 'Students' }}</span>
        </div>
        <div class="ad-bs">
            <span class="ad-bs-val">{{ $schoolAverage }}%</span>
            <span class="ad-bs-lbl">{{ $sw ? 'Wastani wa Shule' : 'School Avg' }}</span>
        </div>
        <div class="ad-bs">
            <span class="ad-bs-val">{{ $passRate }}%</span>
            <span class="ad-bs-lbl">{{ $sw ? 'Pass Rate' : 'Pass Rate' }}</span>
        </div>
    </div>
</div>

{{-- ═══ 2. ALERTS ════════════════════════════════════════════════════ --}}
@if(count($alerts))
<div>
    @foreach($alerts as $alert)
    <div class="ad-alert ad-alert-{{ $alert['type'] }}">
        <i class="bi {{ $alert['icon'] }}"></i>
        <span>{{ $alert['message'] }}</span>
    </div>
    @endforeach
</div>
@endif

{{-- ═══ 3. STAT CARDS (8 cards) ══════════════════════════════════════ --}}
<div class="ad-row ad-row-4">
    <a href="{{ route('admin.students.index') }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-blue">
            <div class="ad-stat-icon"><i class="bi bi-person-badge-fill"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_students']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Wanafunzi' : 'Students' }}</span>
            <span class="ad-stat-sub">{{ $sw ? 'Wote waliopo' : 'Currently enrolled' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-person-badge-fill"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.users.index', ['role'=>'teacher']) }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-green">
            <div class="ad-stat-icon"><i class="bi bi-person-workspace"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_teachers']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Walimu' : 'Teachers' }}</span>
            <span class="ad-stat-sub">{{ $sw ? 'Wanaofanya kazi' : 'Active staff' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-person-workspace"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.users.index', ['role'=>'parent']) }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-orange">
            <div class="ad-stat-icon"><i class="bi bi-person-hearts"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_parents']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Wazazi' : 'Parents' }}</span>
            <span class="ad-stat-sub">{{ $sw ? 'Waliosajiliwa' : 'Registered' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-person-hearts"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.streams.index') }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-purple">
            <div class="ad-stat-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_streams']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Mikondo' : 'Streams' }}</span>
            <span class="ad-stat-sub">{{ $sw ? 'Mwaka huu' : 'This year' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-diagram-3-fill"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.subjects.index') }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-teal">
            <div class="ad-stat-icon"><i class="bi bi-book-fill"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_subjects']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Masomo' : 'Subjects' }}</span>
            <span class="ad-stat-sub">O-Level + A-Level</span>
            <div class="ad-stat-bg"><i class="bi bi-book-fill"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.exams.index') }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-indigo">
            <div class="ad-stat-icon"><i class="bi bi-clipboard2-check-fill"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_exams']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Mitihani' : 'Exams' }}</span>
            <span class="ad-stat-sub">{{ $stats['published_exams'] }} {{ $sw ? 'yaliyochapishwa' : 'published' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-clipboard2-check-fill"></i></div>
        </div>
    </a>
    <a href="{{ route('admin.reports') }}" style="text-decoration:none">
        <div class="ad-stat ad-stat-pink">
            <div class="ad-stat-icon"><i class="bi bi-bar-chart-fill"></i></div>
            <span class="ad-stat-val">{{ number_format($stats['total_results']) }}</span>
            <span class="ad-stat-lbl">{{ $sw ? 'Rekodi za Matokeo' : 'Result Records' }}</span>
            <span class="ad-stat-sub">{{ $sw ? 'Zimehifadhiwa' : 'Stored' }}</span>
            <div class="ad-stat-bg"><i class="bi bi-bar-chart-fill"></i></div>
        </div>
    </a>
    <div class="ad-stat ad-stat-red">
        <div class="ad-stat-icon"><i class="bi bi-award-fill"></i></div>
        <span class="ad-stat-val">{{ $passRate }}%</span>
        <span class="ad-stat-lbl">{{ $sw ? 'Pass Rate' : 'Pass Rate' }}</span>
        <span class="ad-stat-sub">{{ $sw ? 'Mtihani wa hivi karibuni' : 'Latest exam' }}</span>
        <div class="ad-stat-bg"><i class="bi bi-award-fill"></i></div>
    </div>
</div>

{{-- ═══ 4. CHARTS ROW ════════════════════════════════════════════════ --}}
<div class="ad-row ad-row-73">

    {{-- Trend chart --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-graph-up-arrow" style="color:#2563eb"></i>
                {{ $sw ? 'Mwenendo wa Wastani wa Shule' : 'School Performance Trend' }}
            </h5>
            @if($latestExam)
            <span class="ad-badge ad-badge-blue">{{ $latestExam->local_name }}</span>
            @endif
        </div>
        <div class="ad-card-body">
            @if(count($trendLabels))
            <div class="ad-chart">
                <canvas id="trendChart"></canvas>
            </div>
            @else
            <div class="text-center py-4 text-muted">
                <i class="bi bi-graph-up" style="font-size:2.5rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Bado hakuna data ya matokeo.' : 'No performance data yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Division distribution --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-pie-chart-fill" style="color:#7c3aed"></i>
                {{ $sw ? 'Mgawanyo wa Divisheni' : 'Division Distribution' }}
            </h5>
        </div>
        <div class="ad-card-body">
            @php $totalDiv = array_sum($divisionStats ?? []); @endphp
            @if($totalDiv > 0)
            <div class="ad-chart-sm" style="position:relative">
                <canvas id="divChart"></canvas>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">
                @foreach(['I'=>'#22c55e','II'=>'#3b82f6','III'=>'#06b6d4','IV'=>'#f59e0b','0'=>'#ef4444'] as $d=>$col)
                @if($divisionStats[$d] ?? 0)
                <div style="display:flex;align-items:center;gap:5px;font-size:12px;font-weight:700">
                    <span style="width:10px;height:10px;border-radius:50%;background:{{ $col }};display:inline-block"></span>
                    Div {{ $d }}: {{ $divisionStats[$d] }}
                    <span style="color:#94a3b8;font-weight:400">({{ $totalDiv ? round($divisionStats[$d]/$totalDiv*100) : 0 }}%)</span>
                </div>
                @endif
                @endforeach
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-pie-chart" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2 small">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══ 5. QUICK ACTIONS + RESULTS SUBMISSION ═══════════════════════ --}}
<div class="ad-row ad-row-73">

    {{-- Results submission progress --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-clipboard2-pulse-fill" style="color:#d97706"></i>
                {{ $sw ? 'Maendeleo ya Kuingiza Alama' : 'Mark Entry Progress' }}
                @if($latestExam)
                <span class="ad-badge ad-badge-orange ms-2">{{ $latestExam->local_name }}</span>
                @endif
            </h5>
            @if($latestExam)
            <form method="POST" action="{{ route('admin.exams.compute', $latestExam) }}" class="d-inline">
                @csrf
                <button type="submit" class="ad-btn ad-btn-green ad-btn-sm">
                    <i class="bi bi-calculator-fill"></i>{{ $sw ? 'Hesabu' : 'Compute' }}
                </button>
            </form>
            @endif
        </div>
        <div class="ad-card-body p0" style="padding:14px 18px">
            @forelse($submissionProgress as $prog)
            <div class="sub-row">
                <div class="sub-info">
                    <div class="sub-title">{{ $prog['subject'] }} — {{ $prog['stream'] }}</div>
                    <div class="sub-meta">
                        <i class="bi bi-person me-1"></i>{{ $prog['teacher'] }}
                        &bull; {{ $prog['entered'] }}/{{ $prog['total'] }} {{ $sw ? 'wanafunzi' : 'students' }}
                    </div>
                    <div class="ad-progress mt-1">
                        <div class="ad-progress-fill" style="width:{{ $prog['pct'] }}%;background:{{ $prog['pct']>=100 ? '#22c55e' : ($prog['pct']>=50 ? '#f59e0b' : '#ef4444') }}"></div>
                    </div>
                </div>
                <div class="sub-pct" style="color:{{ $prog['pct']>=100 ? '#16a34a' : ($prog['pct']>=50 ? '#d97706' : '#dc2626') }}">
                    {{ $prog['pct'] }}%
                </div>
                @if($prog['complete'])
                <i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:16px"></i>
                @else
                <i class="bi bi-clock-fill" style="color:#f59e0b;font-size:16px"></i>
                @endif
            </div>
            @empty
            <div class="text-center text-muted py-3 small">
                <i class="bi bi-clipboard2-pulse" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
                {{ $sw ? 'Hakuna mtihani wa sasa.' : 'No active exam data.' }}
            </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-lightning-fill" style="color:#f59e0b"></i>
                {{ $sw ? 'Vitendo vya Haraka' : 'Quick Actions' }}
            </h5>
        </div>
        <div class="ad-card-body">
            <div class="qa-grid">
                <a href="{{ route('admin.users.create-student') }}" class="qa-btn qa-blue">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>{{ $sw ? 'Mwanafunzi Mpya' : 'Add Student' }}</span>
                </a>
                <a href="{{ route('admin.users.create-teacher') }}" class="qa-btn qa-green">
                    <i class="bi bi-person-workspace"></i>
                    <span>{{ $sw ? 'Mwalimu Mpya' : 'Add Teacher' }}</span>
                </a>
                <a href="{{ route('admin.exams.create') }}" class="qa-btn qa-orange">
                    <i class="bi bi-clipboard2-plus-fill"></i>
                    <span>{{ $sw ? 'Mtihani Mpya' : 'New Exam' }}</span>
                </a>
                <a href="{{ route('admin.streams.create') }}" class="qa-btn qa-purple">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span>{{ $sw ? 'Mkondo Mpya' : 'New Stream' }}</span>
                </a>
                <a href="{{ route('admin.notices.create') }}" class="qa-btn qa-teal">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>{{ $sw ? 'Tangazo' : 'Announce' }}</span>
                </a>
                <a href="{{ route('admin.reports') }}" class="qa-btn qa-red">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>{{ $sw ? 'Ripoti' : 'Reports' }}</span>
                </a>
            </div>

            {{-- Pending exams --}}
            @if($pendingExams->count())
            <div style="margin-top:16px;border-top:1px solid #e2e8f0;padding-top:14px">
                <div style="font-size:12px;font-weight:700;color:#d97706;margin-bottom:8px">
                    <i class="bi bi-clock me-1"></i>
                    {{ $sw ? 'Mitihani inayosubiri kuchapishwa:' : 'Pending publication:' }}
                </div>
                @foreach($pendingExams->take(3) as $exam)
                <div style="display:flex;align-items:center;gap:8px;padding:6px 0;border-bottom:1px solid #f1f5f9">
                    <span class="ad-badge ad-badge-orange" style="font-size:10px">{{ $exam->type }}</span>
                    <span style="font-size:12px;font-weight:600;flex:1">{{ $exam->local_name }}</span>
                    <form method="POST" action="{{ route('admin.exams.publish', $exam) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="ad-btn ad-btn-green ad-btn-sm" style="padding:3px 8px;font-size:10px">
                            <i class="bi bi-send-fill"></i>{{ $sw ? 'Chapisha' : 'Publish' }}
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══ 6. STREAMS CHART + TOP STREAMS ══════════════════════════════ --}}
<div class="ad-row ad-row-73">

    {{-- Students per stream bar chart --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-bar-chart-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Wanafunzi kwa Mkondo' : 'Students per Stream' }}
            </h5>
            <a href="{{ route('admin.streams.index') }}" class="ad-btn ad-btn-outline ad-btn-sm">
                {{ $sw ? 'Simamia' : 'Manage' }} →
            </a>
        </div>
        <div class="ad-card-body">
            @if($streamCounts->count())
            <div class="ad-chart">
                <canvas id="streamChart"></canvas>
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-diagram-3" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2 small">{{ $sw ? 'Hakuna mikondo.' : 'No streams found.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Top performing streams --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-trophy-fill" style="color:#f59e0b"></i>
                {{ $sw ? 'Mikondo Bora' : 'Top Performing Streams' }}
            </h5>
        </div>
        <div class="ad-card-body p0">
            @forelse($topStreams as $i => $ts)
            @php $stream = \App\Models\Stream::with('schoolClass')->find($ts->stream_id); @endphp
            <div style="display:flex;align-items:center;gap:10px;padding:10px 16px;border-bottom:1px solid #f1f5f9">
                <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:{{ $i<3?'16':'12' }}px;flex-shrink:0;background:{{ $i===0?'#fef3c7':($i===1?'#f1f5f9':($i===2?'#fde8d8':'#f8fafc')) }}">
                    {{ $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':($i+1))) }}
                </div>
                <div style="flex:1">
                    <div style="font-size:13px;font-weight:700">{{ $stream?->full_name ?? '—' }}</div>
                    <div style="font-size:11px;color:#64748b">{{ $ts->total }} {{ $sw ? 'wanafunzi' : 'students' }}</div>
                </div>
                <div style="font-size:14px;font-weight:800;color:#1e3a8a">{{ round($ts->avg, 1) }}%</div>
            </div>
            @empty
            <div class="text-center text-muted py-4 small">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ═══ 7. RECENT STUDENTS + ACTIVITY LOG ══════════════════════════ --}}
<div class="ad-row ad-row-73">

    {{-- Recent Students --}}
    <div class="ad-card">
        <div class="ad-card-head">
            <h5 class="ad-card-title">
                <i class="bi bi-person-plus-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Wanafunzi wa Hivi Karibuni' : 'Recently Enrolled Students' }}
            </h5>
            <a href="{{ route('admin.students.index') }}" class="ad-btn ad-btn-outline ad-btn-sm">
                {{ $sw ? 'Wote' : 'View All' }} →
            </a>
        </div>
        <div class="ad-card-body p0">
            <div class="table-responsive">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>{{ $sw ? 'Jina' : 'Name' }}</th>
                            <th>{{ $sw ? 'Nambari' : 'Adm No' }}</th>
                            <th>{{ $sw ? 'Darasa' : 'Class' }}</th>
                            <th>{{ $sw ? 'Vitendo' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $student->gender==='female'?'#be185d':'#1e40af' }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;flex-shrink:0">
                                        {{ strtoupper(substr($student->first_name,0,1)) }}
                                    </div>
                                    <span style="font-weight:700;font-size:13px">{{ $student->full_name }}</span>
                                </div>
                            </td>
                            <td><code style="background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:11px">{{ $student->admission_number }}</code></td>
                            <td>
                                @if($student->stream)
                                <span class="ad-badge ad-badge-blue">{{ $student->stream->full_name }}</span>
                                @else
                                <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.students.show', $student) }}" class="ad-btn ad-btn-outline ad-btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">{{ $sw ? 'Hakuna wanafunzi.' : 'No students.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Activity Log + Notices --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Activity Log --}}
        <div class="ad-card">
            <div class="ad-card-head">
                <h5 class="ad-card-title">
                    <i class="bi bi-activity" style="color:#7c3aed"></i>
                    {{ $sw ? 'Shughuli za Hivi Karibuni' : 'Recent Activities' }}
                </h5>
                <a href="{{ route('admin.activity-log') }}" class="ad-btn ad-btn-outline ad-btn-sm">
                    {{ $sw ? 'Zote' : 'All' }} →
                </a>
            </div>
            <div class="ad-card-body">
                @forelse($recentActivities as $log)
                <div class="act-row">
                    <div class="act-dot" style="background:{{ $log['role']==='admin'?'#2563eb':($log['role']==='teacher'?'#16a34a':'#d97706') }}"></div>
                    <div>
                        <div class="act-user">{{ $log['user'] }}</div>
                        <div class="act-desc">{{ $log['description'] }}</div>
                        <div class="act-time">{{ \Carbon\Carbon::parse($log['time'])->diffForHumans() }} &bull; {{ $log['ip'] }}</div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-3 small">
                    <i class="bi bi-clock-history" style="font-size:1.5rem;opacity:.3;display:block;margin-bottom:6px"></i>
                    {{ $sw ? 'Bado hakuna shughuli.' : 'No activities logged yet.' }}
                </div>
                @endforelse
            </div>
        </div>

        {{-- Notices --}}
        <div class="ad-card">
            <div class="ad-card-head">
                <h5 class="ad-card-title">
                    <i class="bi bi-megaphone-fill" style="color:#d97706"></i>
                    {{ $sw ? 'Matangazo' : 'Notices' }}
                </h5>
                <a href="{{ route('admin.notices.create') }}" class="ad-btn ad-btn-outline ad-btn-sm">
                    <i class="bi bi-plus"></i>{{ $sw ? 'Ongeza' : 'New' }}
                </a>
            </div>
            <div class="ad-card-body p0" style="padding:0 16px">
                @forelse($notices as $notice)
                <div style="display:flex;align-items:flex-start;gap:10px;padding:11px 0;border-bottom:1px solid #f1f5f9">
                    <div style="width:7px;height:7px;border-radius:50%;background:#3b82f6;flex-shrink:0;margin-top:5px"></div>
                    <div>
                        <div style="font-size:13px;font-weight:700;margin-bottom:2px">{{ $notice->title }}</div>
                        <div style="font-size:11px;color:#94a3b8">
                            <i class="bi bi-clock me-1"></i>{{ $notice->created_at->diffForHumans() }}
                            &bull;
                            @php $audLabels=['all'=>($sw?'Wote':'All'),'teachers'=>($sw?'Walimu':'Teachers'),'students'=>($sw?'Wanafunzi':'Students'),'parents'=>($sw?'Wazazi':'Parents')]; @endphp
                            {{ $audLabels[$notice->audience] ?? $notice->audience }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-3 small">{{ $sw ? 'Hakuna matangazo.' : 'No notices.' }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

</div>{{-- end ad-wrap --}}
@endsection

@push('scripts')
<script>
// Trend Chart
@if(count($trendLabels))
(function(){
    const ctx = document.getElementById('trendChart');
    if (!ctx) return;
    const avgs = {!! json_encode($trendAvgs) !!};
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($trendLabels) !!},
            datasets: [{
                label: '{{ $sw ? "Wastani" : "Average" }}',
                data: avgs,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,.08)',
                fill: true, tension: 0.4,
                pointRadius: 5, pointBackgroundColor: '#2563eb',
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y + '%' } }
            },
            scales: {
                y: { min: 0, max: 100, ticks: { callback: v => v + '%', font: { size: 11 } }, grid: { color: 'rgba(0,0,0,.04)' } },
                x: { ticks: { font: { size: 10 } } }
            }
        }
    });
})();
@endif

// Division doughnut
@if(array_sum($divisionStats ?? []) > 0)
(function(){
    const ctx = document.getElementById('divChart');
    if (!ctx) return;
    const divs = @json($divisionStats);
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(divs).map(d => 'Div ' + d),
            datasets: [{ data: Object.values(divs), backgroundColor: ['#22c55e','#3b82f6','#06b6d4','#f59e0b','#ef4444'], borderWidth: 3, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false } } }
    });
})();
@endif

// Stream bar chart
@if($streamCounts->count())
(function(){
    const ctx = document.getElementById('streamChart');
    if (!ctx) return;
    const labels = {!! json_encode($streamCounts->map(fn($s) => $s->schoolClass->name . ' ' . $s->name)->toArray()) !!};
    const counts = {!! json_encode($streamCounts->pluck('students_count')->toArray()) !!};
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{ label: '{{ $sw ? "Wanafunzi" : "Students" }}', data: counts, backgroundColor: 'rgba(59,130,246,.8)', borderRadius: 6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } }, x: { ticks: { font: { size: 10 } } } }
        }
    });
})();
@endif
</script>
@endpush