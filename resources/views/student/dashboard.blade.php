@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Dashibodi Yangu' : 'My Dashboard')
@section('page-title', '')

@push('styles')
<style>
/* ── DASHBOARD VARS ──────────────────────────────────────────── */
:root {
  --sd-blue:   #2563eb; --sd-blue-lt:  #dbeafe;
  --sd-green:  #16a34a; --sd-green-lt: #dcfce7;
  --sd-orange: #d97706; --sd-orange-lt:#fef3c7;
  --sd-red:    #dc2626; --sd-red-lt:   #fee2e2;
  --sd-purple: #7c3aed; --sd-purple-lt:#ede9fe;
  --sd-teal:   #0891b2; --sd-teal-lt:  #cffafe;
  --sd-card:   #ffffff;
  --sd-bg:     #f0f4f8;
  --sd-border: #e2e8f0;
  --sd-text:   #1e293b;
  --sd-muted:  #64748b;
  --sd-radius: 14px;
  --sd-shadow: 0 1px 3px rgba(0,0,0,.07),0 4px 12px rgba(0,0,0,.05);
}

/* ── LAYOUT ─────────────────────────────────────────────────── */
.sd-wrap { display:flex; flex-direction:column; gap:20px; }
.sd-row  { display:grid; gap:16px; }
.sd-row-4 { grid-template-columns:repeat(4,1fr); }
.sd-row-3 { grid-template-columns:repeat(3,1fr); }
.sd-row-2 { grid-template-columns:repeat(2,1fr); }
.sd-row-73{ grid-template-columns:2fr 1fr; }
.sd-row-37{ grid-template-columns:1fr 2fr; }

/* ── CARD BASE ──────────────────────────────────────────────── */
.sd-card {
  background:var(--sd-card); border-radius:var(--sd-radius);
  border:1px solid var(--sd-border); box-shadow:var(--sd-shadow);
  overflow:hidden;
}
.sd-card-head {
  display:flex; align-items:center; justify-content:space-between;
  padding:14px 18px; border-bottom:1px solid var(--sd-border);
}
.sd-card-title {
  font-size:14px; font-weight:700; color:var(--sd-text);
  display:flex; align-items:center; gap:8px; margin:0;
}
.sd-card-title i { font-size:16px; }
.sd-card-body { padding:18px; }
.sd-card-body.p0 { padding:0; }

/* ── WELCOME BANNER ─────────────────────────────────────────── */
.sd-banner {
  background:linear-gradient(135deg,#1e3a8a 0%,#2563eb 50%,#3b82f6 100%);
  border-radius:var(--sd-radius); padding:24px 28px;
  color:#fff; display:flex; align-items:center; justify-content:space-between;
  flex-wrap:wrap; gap:16px; position:relative; overflow:hidden;
}
.sd-banner::before {
  content:''; position:absolute; right:-40px; top:-40px;
  width:200px; height:200px; border-radius:50%;
  background:rgba(255,255,255,.06);
}
.sd-banner::after {
  content:''; position:absolute; right:60px; bottom:-60px;
  width:150px; height:150px; border-radius:50%;
  background:rgba(255,255,255,.04);
}
.sd-banner-info h2 { font-size:22px; font-weight:800; margin:0 0 4px; }
.sd-banner-info p  { font-size:13px; opacity:.85; margin:0; }
.sd-banner-stats   { display:flex; gap:24px; z-index:1; }
.sd-bs-item        { text-align:center; }
.sd-bs-val { display:block; font-size:26px; font-weight:800; line-height:1; }
.sd-bs-lbl { font-size:11px; opacity:.75; font-weight:500; }

/* ── STAT CARDS ─────────────────────────────────────────────── */
.sd-stat {
  border-radius:var(--sd-radius); padding:18px 16px;
  position:relative; overflow:hidden; transition:transform .2s;
}
.sd-stat:hover { transform:translateY(-2px); }
.sd-stat-blue   { background:linear-gradient(135deg,#1e40af,#3b82f6); color:#fff; }
.sd-stat-green  { background:linear-gradient(135deg,#15803d,#22c55e); color:#fff; }
.sd-stat-orange { background:linear-gradient(135deg,#b45309,#f59e0b); color:#fff; }
.sd-stat-purple { background:linear-gradient(135deg,#6d28d9,#8b5cf6); color:#fff; }
.sd-stat-teal   { background:linear-gradient(135deg,#0e7490,#06b6d4); color:#fff; }
.sd-stat-icon   { font-size:22px; opacity:.9; margin-bottom:10px; }
.sd-stat-val    { font-size:28px; font-weight:800; display:block; line-height:1; }
.sd-stat-lbl    { font-size:11px; font-weight:600; opacity:.85; margin-top:4px; display:block; }
.sd-stat-bg     { position:absolute; right:-10px; top:50%; transform:translateY(-50%); font-size:68px; opacity:.12; }
.sd-trend       { font-size:11px; font-weight:700; margin-top:8px; display:inline-flex; align-items:center; gap:4px; background:rgba(255,255,255,.2); padding:2px 8px; border-radius:8px; }

/* ── ALERTS ─────────────────────────────────────────────────── */
.sd-alert {
  display:flex; align-items:flex-start; gap:10px;
  padding:12px 14px; border-radius:10px; font-size:13px; font-weight:500;
  margin-bottom:8px;
}
.sd-alert:last-child { margin-bottom:0; }
.sd-alert-danger  { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
.sd-alert-warning { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
.sd-alert-success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.sd-alert i { font-size:16px; flex-shrink:0; margin-top:1px; }

/* ── SUBJECT TABLE ──────────────────────────────────────────── */
.sd-table { width:100%; border-collapse:collapse; font-size:13px; }
.sd-table th { background:#f8fafc; color:#475569; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; padding:9px 14px; text-align:left; border-bottom:1px solid var(--sd-border); }
.sd-table td { padding:10px 14px; border-bottom:1px solid #f1f5f9; }
.sd-table tr:last-child td { border-bottom:none; }
.sd-table tr:hover td { background:#f8fafc; }

/* ── GRADES ─────────────────────────────────────────────────── */
.gb { display:inline-block; padding:3px 10px; border-radius:5px; font-weight:800; font-size:12px; }
.gb-A { background:#dcfce7; color:#166534; }
.gb-B { background:#dbeafe; color:#1e40af; }
.gb-C { background:#cffafe; color:#155e75; }
.gb-D { background:#fef9c3; color:#713f12; }
.gb-E,.gb-S { background:#f1f5f9; color:#475569; }
.gb-F { background:#fee2e2; color:#991b1b; }

/* ── DIVISION BADGES ────────────────────────────────────────── */
.div-badge { display:inline-block; padding:4px 14px; border-radius:6px; font-weight:800; font-size:14px; }
.div-I     { background:#dcfce7; color:#166534; }
.div-II    { background:#dbeafe; color:#1e40af; }
.div-III   { background:#cffafe; color:#155e75; }
.div-IV    { background:#fef9c3; color:#713f12; }
.div-0     { background:#fee2e2; color:#991b1b; }

/* ── SUBJECT CARDS (best/worst) ─────────────────────────────── */
.sub-highlight { border-radius:10px; padding:14px; border:1px solid var(--sd-border); }
.sub-highlight.best   { border-color:#bbf7d0; background:#f0fdf4; }
.sub-highlight.worst  { border-color:#fecaca; background:#fff5f5; }
.sub-hl-label { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; margin-bottom:8px; }
.sub-hl-label.best  { color:#16a34a; }
.sub-hl-label.worst { color:#dc2626; }
.sub-hl-name  { font-size:14px; font-weight:700; margin-bottom:4px; }
.sub-hl-marks { font-size:26px; font-weight:800; }
.sub-hl-marks.best  { color:#16a34a; }
.sub-hl-marks.worst { color:#dc2626; }

/* ── RANKING ─────────────────────────────────────────────────── */
.rank-row {
  display:flex; align-items:center; gap:10px;
  padding:9px 14px; border-bottom:1px solid #f1f5f9;
}
.rank-row:last-child { border-bottom:none; }
.rank-row.me { background:#eff6ff; border-left:3px solid var(--sd-blue); }
.rank-num {
  width:28px; height:28px; border-radius:50%; display:flex;
  align-items:center; justify-content:center; font-weight:800;
  font-size:12px; flex-shrink:0;
}
.rank-num.gold   { background:#fef3c7; color:#92400e; }
.rank-num.silver { background:#f1f5f9; color:#475569; }
.rank-num.bronze { background:#fde8d8; color:#7c2d12; }
.rank-num.other  { background:#f1f5f9; color:#475569; }
.rank-name  { flex:1; font-size:13px; font-weight:600; }
.rank-score { font-size:13px; font-weight:700; color:var(--sd-blue); }

/* ── TIMETABLE ──────────────────────────────────────────────── */
.tt-tabs { display:flex; gap:4px; overflow-x:auto; padding:14px 14px 0; border-bottom:1px solid var(--sd-border); }
.tt-tab  { padding:6px 14px; border-radius:8px 8px 0 0; font-size:12px; font-weight:700; cursor:pointer; white-space:nowrap; color:var(--sd-muted); border:1px solid transparent; border-bottom:none; transition:all .15s; }
.tt-tab.active  { background:#fff; border-color:var(--sd-border); color:var(--sd-blue); margin-bottom:-1px; }
.tt-panels { padding:14px; }
.tt-panel { display:none; }
.tt-panel.show { display:block; }
.tt-period {
  display:flex; align-items:center; gap:12px;
  padding:10px 12px; border-radius:8px; margin-bottom:6px;
  border:1px solid var(--sd-border); background:#f8fafc;
  transition:all .15s;
}
.tt-period.current { background:#eff6ff; border-color:#bfdbfe; }
.tt-period.current .tt-sub { color:var(--sd-blue); }
.tt-time  { font-size:11px; font-weight:700; color:var(--sd-muted); min-width:90px; font-family:monospace; }
.tt-sub   { font-size:13px; font-weight:700; flex:1; }
.tt-teacher{ font-size:11px; color:var(--sd-muted); }
.tt-now-badge { background:#2563eb; color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:8px; }

/* ── ATTENDANCE ─────────────────────────────────────────────── */
.att-circle-wrap { display:flex; justify-content:center; padding:16px 0 8px; }
.att-circle { position:relative; width:110px; height:110px; }
.att-circle svg { transform:rotate(-90deg); }
.att-circle-pct { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:800; color:var(--sd-text); }
.att-stats { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:8px; }
.att-stat  { text-align:center; background:#f8fafc; border-radius:8px; padding:10px; }
.att-stat-val { font-size:20px; font-weight:800; display:block; }
.att-stat-lbl { font-size:11px; color:var(--sd-muted); }

/* ── GOALS ──────────────────────────────────────────────────── */
.goal-item {
  display:flex; align-items:center; gap:10px;
  padding:10px 0; border-bottom:1px solid #f1f5f9;
}
.goal-item:last-of-type { border-bottom:none; }
.goal-check { width:18px; height:18px; border-radius:50%; border:2px solid var(--sd-blue); flex-shrink:0; }
.goal-check.done { background:var(--sd-blue); border-color:var(--sd-blue); display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px; }
.goal-title { flex:1; font-size:13px; font-weight:600; }
.goal-del { background:none; border:none; color:#cbd5e1; cursor:pointer; font-size:14px; padding:0 4px; transition:color .15s; }
.goal-del:hover { color:#ef4444; }

/* ── NOTICES ─────────────────────────────────────────────────── */
.notice-item-sd {
  display:flex; gap:10px; padding:12px 0;
  border-bottom:1px solid #f1f5f9;
}
.notice-item-sd:last-child { border-bottom:none; }
.notice-dot-sd { width:8px; height:8px; border-radius:50%; background:var(--sd-blue); flex-shrink:0; margin-top:5px; }
.notice-title-sd { font-size:13px; font-weight:700; margin:0 0 2px; }
.notice-meta-sd  { font-size:11px; color:var(--sd-muted); }

/* ── EXAM LIST ──────────────────────────────────────────────── */
.exam-item-sd {
  display:flex; align-items:center; gap:12px;
  padding:12px 0; border-bottom:1px solid #f1f5f9;
}
.exam-item-sd:last-child { border-bottom:none; }
.exam-icon-sd { width:40px; height:40px; border-radius:10px; background:var(--sd-blue-lt); color:var(--sd-blue); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.exam-name-sd { font-size:13px; font-weight:700; }
.exam-meta-sd { font-size:11px; color:var(--sd-muted); }
.exam-actions-sd { display:flex; gap:6px; margin-left:auto; }

/* ── BUTTONS ─────────────────────────────────────────────────── */
.sd-btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer; border:none; transition:all .15s; font-family:inherit; text-decoration:none; }
.sd-btn-blue    { background:var(--sd-blue); color:#fff; }
.sd-btn-blue:hover { background:#1d4ed8; color:#fff; }
.sd-btn-outline { background:transparent; color:var(--sd-blue); border:1.5px solid var(--sd-blue); }
.sd-btn-outline:hover { background:var(--sd-blue); color:#fff; }
.sd-btn-sm { padding:5px 10px; font-size:11px; }

/* ── NOTIFICATION BELL ──────────────────────────────────────── */
.notif-bell { position:relative; cursor:pointer; }
.notif-bell i { font-size:20px; color:var(--sd-muted); }
.notif-badge { position:absolute; top:-4px; right:-6px; background:#ef4444; color:#fff; font-size:9px; font-weight:800; width:16px; height:16px; border-radius:50%; display:flex; align-items:center; justify-content:center; }

/* ── PROGRESS BAR ───────────────────────────────────────────── */
.sd-progress { height:8px; background:#f1f5f9; border-radius:4px; overflow:hidden; }
.sd-progress-fill { height:100%; border-radius:4px; transition:width .6s; }

/* ── BADGE ──────────────────────────────────────────────────── */
.sd-badge { display:inline-block; padding:3px 10px; border-radius:6px; font-size:11px; font-weight:700; }
.sd-badge-blue   { background:var(--sd-blue-lt); color:#1e40af; }
.sd-badge-green  { background:var(--sd-green-lt); color:#166534; }
.sd-badge-orange { background:var(--sd-orange-lt); color:#92400e; }
.sd-badge-red    { background:var(--sd-red-lt); color:#991b1b; }

/* ── CHART CONTAINER ────────────────────────────────────────── */
.sd-chart { position:relative; height:200px; }
.sd-chart-sm { height:160px; }

/* ── ACHIEVEMENT CARD ───────────────────────────────────────── */
.ach-card { display:flex; align-items:center; gap:12px; padding:12px; border-radius:10px; background:#f8fafc; border:1px solid var(--sd-border); }
.ach-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }

/* ── RESPONSIVE ─────────────────────────────────────────────── */
@media(max-width:1199px) {
  .sd-row-4 { grid-template-columns:repeat(2,1fr); }
  .sd-row-73,.sd-row-37 { grid-template-columns:1fr; }
}
@media(max-width:767px) {
  .sd-row-3,.sd-row-2 { grid-template-columns:1fr; }
  .sd-row-4 { grid-template-columns:1fr 1fr; }
  .sd-banner { flex-direction:column; }
  .sd-banner-stats { gap:16px; }
  .tt-tabs { gap:2px; }
}
</style>
@endpush

@section('content')
@php
$sw = app()->getLocale() === 'sw';
$div = $latestSummary?->division ?? '—';
$avg = $latestSummary ? number_format($latestSummary->average_marks, 1) : '—';
$pos = $latestSummary?->position ?? '—';
$today = now()->format('l'); // e.g. Monday
$currentHour = (int) now()->format('H');
$currentMin  = (int) now()->format('i');
$currentTotalMin = $currentHour * 60 + $currentMin;
@endphp

<div class="sd-wrap">

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 1. WELCOME BANNER                                           --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-banner">
    <div class="sd-banner-info">
        <h2>{{ $sw ? 'Habari, '.$student->first_name.'! 👋' : 'Hello, '.$student->first_name.'! 👋' }}</h2>
        <p>
            {{ $sw ? 'Darasa: ' : 'Class: ' }}<strong>{{ $student->stream?->full_name ?? '—' }}</strong>
            &nbsp;|&nbsp;
            {{ $student->admission_number }}
            &nbsp;|&nbsp;
            <span class="@if($trend==='improving') text-white @else @endif">
                @if($trend === 'improving') 📈 {{ $sw ? 'Unaboresha!' : 'Improving!' }}
                @elseif($trend === 'declining') 📉 {{ $sw ? 'Unashuka' : 'Declining' }}
                @else 📊 {{ $sw ? 'Thabiti' : 'Stable' }}
                @endif
            </span>
        </p>
    </div>
    @if($latestSummary)
    <div class="sd-banner-stats">
        <div class="sd-bs-item">
            <span class="sd-bs-val">{{ $avg }}%</span>
            <span class="sd-bs-lbl">{{ $sw ? 'Wastani' : 'Average' }}</span>
        </div>
        <div class="sd-bs-item">
            <span class="sd-bs-val">{{ $div }}</span>
            <span class="sd-bs-lbl">{{ $sw ? 'Kiwango' : 'Level' }}</span>
        </div>
        <div class="sd-bs-item">
            <span class="sd-bs-val">{{ $pos }}/{{ $streamTotal }}</span>
            <span class="sd-bs-lbl">{{ $sw ? 'Nafasi' : 'Position' }}</span>
        </div>
    </div>
    @endif
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 2. ALERTS                                                   --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@if(count($alerts))
<div>
    @foreach($alerts as $alert)
    <div class="sd-alert sd-alert-{{ $alert['type'] }}">
        <i class="bi {{ $alert['icon'] }}"></i>
        <span>{{ $alert['message'] }}</span>
    </div>
    @endforeach
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 3. STAT CARDS ROW                                           --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-row sd-row-4">
    <div class="sd-stat sd-stat-blue">
        <div class="sd-stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <span class="sd-stat-val">{{ $avg }}%</span>
        <span class="sd-stat-lbl">{{ $sw ? 'Wastani wa Alama' : 'Average Score' }}</span>
        @if($trend !== 'stable')
        <div class="sd-trend">
            <i class="bi bi-arrow-{{ $trend === 'improving' ? 'up' : 'down' }}-short"></i>
            {{ $sw ? ($trend === 'improving' ? 'Inaboresha' : 'Inashuka') : ucfirst($trend) }}
        </div>
        @endif
        <div class="sd-stat-bg"><i class="bi bi-graph-up-arrow"></i></div>
    </div>

    <div class="sd-stat sd-stat-green">
        <div class="sd-stat-icon"><i class="bi bi-award-fill"></i></div>
        <span class="sd-stat-val">{{ $div !== '—' ? $div : '—' }}</span>
        <span class="sd-stat-lbl">{{ $sw ? 'Kiwango' : 'Level' }}</span>
        @if($latestSummary)
        <div class="sd-trend">
            {{ $latestSummary->exam->name ?? '' }}
        </div>
        @endif
        <div class="sd-stat-bg"><i class="bi bi-award-fill"></i></div>
    </div>
        @endif
        <div class="sd-stat-bg"><i class="bi bi-award-fill"></i></div>
    </div>

    <div class="sd-stat sd-stat-orange">
        <div class="sd-stat-icon"><i class="bi bi-trophy-fill"></i></div>
        <span class="sd-stat-val">{{ $pos }}</span>
        <span class="sd-stat-lbl">{{ $sw ? 'Nafasi Darasani' : 'Class Position' }}</span>
        @if($streamTotal)
        <div class="sd-trend">{{ $sw ? 'Kati ya' : 'Out of' }} {{ $streamTotal }}</div>
        @endif
        <div class="sd-stat-bg"><i class="bi bi-trophy-fill"></i></div>
    </div>

    <div class="sd-stat sd-stat-purple">
        <div class="sd-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        <span class="sd-stat-val">{{ $passedCount }}</span>
        <span class="sd-stat-lbl">{{ $sw ? 'Masomo Aliyofaulu' : 'Subjects Passed' }}</span>
        @if($failedCount > 0)
        <div class="sd-trend"><i class="bi bi-x-circle me-1"></i>{{ $failedCount }} {{ $sw ? 'Imefeli' : 'Failed' }}</div>
        @endif
        <div class="sd-stat-bg"><i class="bi bi-check-circle-fill"></i></div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 4. CHARTS ROW                                               --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-row sd-row-73">

    {{-- Performance Trend Chart --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-bar-chart-line-fill text-primary"></i>
                {{ $sw ? 'Mwenendo wa Matokeo' : 'Performance Trend' }}
            </h5>
            <span class="sd-badge sd-badge-blue">{{ $summaries->count() }} {{ $sw ? 'Mitihani' : 'Exams' }}</span>
        </div>
        <div class="sd-card-body">
            @if($summaries->count() > 0)
            <div class="sd-chart">
                <canvas id="trendChart"></canvas>
            </div>
            @else
            <div class="text-center py-4 text-muted">
                <i class="bi bi-bar-chart" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Best / Worst + Attendance --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Best & Worst Subject --}}
        <div class="sd-card">
            <div class="sd-card-head">
                <h5 class="sd-card-title">
                    <i class="bi bi-star-fill" style="color:#f59e0b"></i>
                    {{ $sw ? 'Masomo Bora/Dhaifu' : 'Best & Worst Subject' }}
                </h5>
            </div>
            <div class="sd-card-body">
                @if($bestSubject && $worstSubject)
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div class="sub-highlight best">
                        <div class="sub-hl-label best">{{ $sw ? 'BORA ZAIDI' : 'BEST' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $bestSubject->subject->name_sw : $bestSubject->subject->name }}</div>
                        <div class="sub-hl-marks best">{{ number_format($bestSubject->marks,1) }}%</div>
                        <span class="gb gb-{{ $bestSubject->grade }}">{{ $bestSubject->grade }}</span>
                    </div>
                    <div class="sub-highlight worst">
                        <div class="sub-hl-label worst">{{ $sw ? 'DHAIFU' : 'WORST' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $worstSubject->subject->name_sw : $worstSubject->subject->name }}</div>
                        <div class="sub-hl-marks worst">{{ number_format($worstSubject->marks,1) }}%</div>
                        <span class="gb gb-{{ $worstSubject->grade }}">{{ $worstSubject->grade }}</span>
                    </div>
                </div>
                @else
                <div class="text-center py-3 text-muted" style="font-size:13px">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $sw ? 'Hakuna matokeo bado.' : 'No results yet.' }}
                </div>
                @endif
            </div>
        </div>

        {{-- AI Prediction Card --}}
        @if($aiPrediction)
        <div class="sd-card ai-prediction-card animate__animated animate__fadeInUp" data-aos="fade-up">
            <div class="sd-card-head" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff">
                <h5 class="sd-card-title" style="color:#fff">
                    <i class="bi bi-robot"></i>
                    {{ $sw ? 'Utabiri wa AI' : 'AI Prediction' }}
                </h5>
                <span class="sd-badge" style="background:rgba(255,255,255,.2);color:#fff">{{ $aiPrediction['confidence'] }}% {{ $sw ? 'Hakika' : 'Confidence' }}</span>
            </div>
            <div class="sd-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                    <div style="text-align:center;padding:10px;background:#f0f9ff;border-radius:8px">
                        <div style="font-size:11px;color:#64748b;margin-bottom:4px">{{ $sw ? 'Daraja Linalotarajiwa' : 'Predicted Grade' }}</div>
                        <div style="font-size:24px;font-weight:800;color:#2563eb">{{ $aiPrediction['grade_prediction'] }}</div>
                    </div>
                    <div style="text-align:center;padding:10px;background:#f0fdf4;border-radius:8px">
                        <div style="font-size:11px;color:#64748b;margin-bottom:4px">{{ $sw ? 'Mwelekeo' : 'Trend' }}</div>
                        <div style="font-size:14px;font-weight:700;color:#16a34a">{{ $sw ? $aiPrediction['trend_sw'] : $aiPrediction['trend'] }}</div>
                    </div>
                </div>
                <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:13px">
                    <i class="bi bi-lightbulb me-2" style="color:#f59e0b"></i>
                    {{ $sw ? $aiPrediction['prediction'] : $aiPrediction['prediction_en'] }}
                </div>
                <div style="margin-top:8px;font-size:11px;color:#64748b">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $sw ? 'Wastani wa sasa:' : 'Current average:' }} {{ $aiPrediction['average'] }}% | {{ $sw ? 'Mitihani:' : 'Exams:' }} {{ $aiPrediction['total_exams'] }}
                </div>
            </div>
        </div>
        @endif
            <div class="sd-card-body">
                @if($bestSubject && $worstSubject)
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div class="sub-highlight best">
                        <div class="sub-hl-label best">🏆 {{ $sw ? 'Bora Zaidi' : 'Best Subject' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $bestSubject->subject->name_sw : $bestSubject->subject->name }}</div>
                        <div class="sub-hl-marks best">{{ number_format($bestSubject->marks, 1) }}%</div>
                        <span class="gb gb-{{ $bestSubject->grade }}">{{ $bestSubject->grade }}</span>
                    </div>
                    <div class="sub-highlight worst">
                        <div class="sub-hl-label worst">⚠️ {{ $sw ? 'Dhaifu Zaidi' : 'Weakest' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $worstSubject->subject->name_sw : $worstSubject->subject->name }}</div>
                        <div class="sub-hl-marks worst">{{ number_format($worstSubject->marks, 1) }}%</div>
                        <span class="gb gb-{{ $worstSubject->grade }}">{{ $worstSubject->grade }}</span>
                    </div>
                </div>
                @else
                <div class="text-center text-muted py-3 small">{{ $sw ? 'Hakuna data.' : 'No data yet.' }}</div>
                @endif
            </div>
        </div>

        {{-- Attendance --}}
        <div class="sd-card" style="flex:1">
            <div class="sd-card-head">
                <h5 class="sd-card-title">
                    <i class="bi bi-calendar-check-fill" style="color:#16a34a"></i>
                    {{ $sw ? 'Mahudhurio' : 'Attendance' }}
                </h5>
                @if($attendance['percentage'] < 80)
                <span class="sd-badge sd-badge-red">{{ $sw ? 'Chini ya kiwango' : 'Below limit' }}</span>
                @else
                <span class="sd-badge sd-badge-green">{{ $sw ? 'Nzuri' : 'Good' }}</span>
                @endif
            </div>
            <div class="sd-card-body">
                <div class="att-circle-wrap">
                    <div class="att-circle">
                        @php
                            $pct = $attendance['percentage'];
                            $r = 45; $circ = 2 * M_PI * $r;
                            $dash = ($pct / 100) * $circ;
                            $color = $pct >= 80 ? '#22c55e' : ($pct >= 60 ? '#f59e0b' : '#ef4444');
                        @endphp
                        <svg width="110" height="110" viewBox="0 0 110 110">
                            <circle cx="55" cy="55" r="{{ $r }}" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                            <circle cx="55" cy="55" r="{{ $r }}" fill="none" stroke="{{ $color }}" stroke-width="10"
                                stroke-dasharray="{{ round($dash,1) }} {{ round($circ,1) }}"
                                stroke-linecap="round"/>
                        </svg>
                        <div class="att-circle-pct">{{ $pct }}%</div>
                    </div>
                </div>
                <div class="att-stats">
                    <div class="att-stat">
                        <span class="att-stat-val" style="color:#16a34a">{{ $attendance['present'] }}</span>
                        <span class="att-stat-lbl">{{ $sw ? 'Siku Aliyohudhuria' : 'Days Present' }}</span>
                    </div>
                    <div class="att-stat">
                        <span class="att-stat-val" style="color:#dc2626">{{ $attendance['absent'] }}</span>
                        <span class="att-stat-lbl">{{ $sw ? 'Siku Alizokosa' : 'Days Absent' }}</span>
                    </div>
                </div>
                @if($attendance['percentage'] < 80)
                <div class="sd-alert sd-alert-warning mt-2" style="font-size:12px">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ $sw ? 'Mahudhurio yako yako chini ya 80%. Hudhuria zaidi!' : 'Attendance below 80%. Please attend more!' }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 5. SUBJECT PERFORMANCE + RANKING                           --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-row sd-row-73">

    {{-- Subject marks bar chart --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-bar-chart-fill text-info"></i>
                {{ $sw ? 'Alama kwa Somo (Mtihani wa Hivi Karibuni)' : 'Subject Performance (Latest Exam)' }}
            </h5>
        </div>
        <div class="sd-card-body">
            @if($latestResults->count())
            <div class="sd-chart">
                <canvas id="subjectChart"></canvas>
            </div>
            @else
            <div class="text-center py-4 text-muted">
                <p>{{ $sw ? 'Hakuna alama bado.' : 'No marks yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Class Ranking Top 10 --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-list-ol" style="color:#f59e0b"></i>
                {{ $sw ? 'Top 10 Darasani' : 'Top 10 in Class' }}
            </h5>
        </div>
        <div class="sd-card-body p0">
            @forelse($top10 as $rank)
            @php $isMe = $rank->student_id === $student->id; @endphp
            <div class="rank-row {{ $isMe ? 'me' : '' }}">
                <div class="rank-num {{ $rank->position===1?'gold':($rank->position===2?'silver':($rank->position===3?'bronze':'other')) }}">
                    @if($rank->position <= 3)
                        {{ ['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$rank->position] }}
                    @else
                        {{ $rank->position }}
                    @endif
                </div>
                <div class="rank-name">
                    {{ $rank->student->full_name }}
                    @if($isMe) <span class="sd-badge sd-badge-blue ms-1" style="font-size:9px">{{ $sw ? 'Wewe' : 'You' }}</span> @endif
                </div>
                <div class="rank-score">{{ number_format($rank->average_marks,1) }}%</div>
                <span class="div-badge div-{{ $rank->division }}" style="font-size:11px;padding:2px 8px">{{ $rank->division }}</span>
            </div>
            @empty
            <div class="text-center py-4 text-muted small">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 6. TIMETABLE + GOALS + ATTENDANCE                          --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-row sd-row-73">

    {{-- Timetable --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-calendar3" style="color:#7c3aed"></i>
                {{ $sw ? 'Ratiba ya Vipindi' : 'Class Timetable' }}
            </h5>
            <span class="sd-badge sd-badge-orange">{{ $today }}</span>
        </div>
        @if(!empty($timetable))
        <div class="tt-tabs" id="ttTabs">
            @foreach($timetable as $day => $periods)
            <div class="tt-tab {{ $day === $today ? 'active' : '' }}" onclick="showDay('{{ $day }}')">{{ $day }}</div>
            @endforeach
        </div>
        <div class="tt-panels" id="ttPanels">
            @foreach($timetable as $day => $periods)
            <div class="tt-panel {{ $day === $today ? 'show' : '' }}" id="day-{{ $day }}">
                @foreach($periods as $period)
                @php
                    [$sh,$sm] = explode(':', $period['start']);
                    [$eh,$em] = explode(':', $period['end']);
                    $sMin = intval($sh)*60+intval($sm);
                    $eMin = intval($eh)*60+intval($em);
                    $isCurrent = $day === $today && $currentTotalMin >= $sMin && $currentTotalMin < $eMin;
                @endphp
                <div class="tt-period {{ $isCurrent ? 'current' : '' }}">
                    <div class="tt-time">{{ $period['start'] }}–{{ $period['end'] }}</div>
                    <div class="tt-sub">{{ $period['subject'] }}</div>
                    <div class="tt-teacher"><i class="bi bi-person me-1"></i>{{ $period['teacher'] }}</div>
                    @if($isCurrent)
                    <span class="tt-now-badge">{{ $sw ? 'Sasa' : 'NOW' }}</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
        @else
        <div class="sd-card-body text-center text-muted py-4">
            <i class="bi bi-calendar3" style="font-size:2rem;opacity:.3"></i>
            <p class="mt-2">{{ $sw ? 'Ratiba haijapatikana.' : 'No timetable available.' }}</p>
        </div>
        @endif
    </div>

    {{-- Goals --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-bullseye" style="color:#dc2626"></i>
                {{ $sw ? 'Malengo Yangu' : 'My Goals' }}
            </h5>
        </div>
        <div class="sd-card-body">
            @if(count($goals))
            @foreach($goals as $goal)
            <div class="goal-item">
                <div class="goal-check {{ $goal['done'] ? 'done' : '' }}">
                    @if($goal['done'])<i class="bi bi-check"></i>@endif
                </div>
                <span class="goal-title">{{ $goal['title'] }}</span>
                <form method="POST" action="{{ route('student.goals.delete', $goal['id']) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="goal-del"><i class="bi bi-x"></i></button>
                </form>
            </div>
            @endforeach
            @else
            <p class="text-muted text-center py-2 small">{{ $sw ? 'Bado hujaweka lengo.' : 'No goals yet.' }}</p>
            @endif

            {{-- Add goal form --}}
            <form method="POST" action="{{ route('student.goals.store') }}" class="mt-3" style="display:flex;gap:6px">
                @csrf
                <input type="text" name="title" class="form-control-lsms" style="font-size:13px;padding:8px 10px;flex:1"
                    placeholder="{{ $sw ? 'Lengo jipya...' : 'New goal...' }}" required>
                <button type="submit" class="sd-btn sd-btn-blue sd-btn-sm">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </form>

            {{-- Goal progress towards Div I --}}
            @if($latestSummary)
            <div class="mt-4">
                <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;margin-bottom:6px">
                    <span>{{ $sw ? 'Maendeleo — Div I' : 'Progress Toward Div I' }}</span>
                    <span>{{ $avg }}% / 75%</span>
                </div>
                @php $progress = min(100, round(($latestSummary->average_marks / 75) * 100)); @endphp
                <div class="sd-progress">
                    <div class="sd-progress-fill" style="width:{{ $progress }}%;background:{{ $progress >= 100 ? '#22c55e' : '#3b82f6' }}"></div>
                </div>
                @if($latestSummary->division === 'I')
                <p class="small mt-1" style="color:#16a34a;font-weight:700">🎉 {{ $sw ? 'Umefika lengo lako!' : 'Goal achieved!' }}</p>
                @else
                <p class="small mt-1 text-muted">{{ $sw ? 'Unahitaji wastani wa 75% kupata Div I.' : 'Need 75% average for Division I.' }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- 7. RESULTS LIST + NOTICES                                   --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="sd-row sd-row-73">

    {{-- Exam Results List --}}
    <div class="sd-card">
        <div class="sd-card-head">
            <h5 class="sd-card-title">
                <i class="bi bi-clipboard2-check-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Mitihani Yote' : 'All Examinations' }}
            </h5>
            <a href="{{ route('student.results') }}" class="sd-btn sd-btn-outline sd-btn-sm">
                {{ $sw ? 'Matokeo Yote' : 'View All' }} →
            </a>
        </div>
        <div class="sd-card-body p0">
            @forelse($publishedExams as $exam)
            @php
                $sum = $summaries->firstWhere('exam_id', $exam->id);
            @endphp
            <div class="exam-item-sd" style="padding:12px 18px">
                <div class="exam-icon-sd"><i class="bi bi-clipboard2-check"></i></div>
                <div>
                    <div class="exam-name-sd">{{ $exam->local_name }}</div>
                    <div class="exam-meta-sd">{{ $exam->term->name ?? '' }} • {{ $exam->exam_date?->format('d/m/Y') ?? '' }}</div>
                </div>
                @if($sum)
                <div style="text-align:center;margin-left:auto;margin-right:10px">
                    <div style="font-size:16px;font-weight:800;color:#1e3a8a">{{ number_format($sum->average_marks,1) }}%</div>
                    <span class="div-badge div-{{ $sum->division }}" style="font-size:10px;padding:1px 8px">{{ $sum->division }}</span>
                </div>
                @endif
                <div class="exam-actions-sd">
                    <a href="{{ route('student.results.exam', $exam->id) }}" class="sd-btn sd-btn-outline sd-btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('student.report-card', $exam->id) }}" class="sd-btn sd-btn-blue sd-btn-sm" target="_blank">
                        <i class="bi bi-printer"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-clipboard2" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Hakuna matokeo yaliyochapishwa.' : 'No published results yet.' }}</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Notices + Most Improved --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Most Improved --}}
        @if($mostImproved)
        <div class="sd-card">
            <div class="sd-card-body">
                <div class="ach-card">
                    <div class="ach-icon" style="background:#fef3c7">🌟</div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#d97706;margin-bottom:3px">
                            {{ $sw ? 'Imeboresha Zaidi' : 'Most Improved' }}
                        </div>
                        <div style="font-size:14px;font-weight:700">{{ $mostImproved->student->full_name }}</div>
                        <div style="font-size:12px;color:#64748b">{{ number_format($mostImproved->average_marks,1) }}% • Div {{ $mostImproved->division }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Notices --}}
        <div class="sd-card" style="flex:1">
            <div class="sd-card-head">
                <h5 class="sd-card-title">
                    <i class="bi bi-megaphone-fill" style="color:#d97706"></i>
                    {{ $sw ? 'Matangazo' : 'Announcements' }}
                </h5>
            </div>
            <div class="sd-card-body p0" style="padding:0 18px">
                @forelse($notices as $notice)
                <div class="notice-item-sd">
                    <div class="notice-dot-sd"></div>
                    <div>
                        <p class="notice-title-sd">{{ $notice->title }}</p>
                        <span class="notice-meta-sd">
                            <i class="bi bi-clock me-1"></i>{{ $notice->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">{{ $sw ? 'Hakuna matangazo.' : 'No notices.' }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

</div>{{-- end sd-wrap --}}
@endsection

@push('scripts')
<script>
// ── TIMETABLE TABS ──────────────────────────────────────────
function showDay(day) {
    document.querySelectorAll('.tt-panel').forEach(p => p.classList.remove('show'));
    document.querySelectorAll('.tt-tab').forEach(t => t.classList.remove('active'));
    const panel = document.getElementById('day-' + day);
    if (panel) panel.classList.add('show');
    document.querySelectorAll('.tt-tab').forEach(t => {
        if (t.textContent.trim() === day) t.classList.add('active');
    });
}

// ── TREND CHART ──────────────────────────────────────────────
@if($summaries->count() > 0)
(function() {
    const ctx = document.getElementById('trendChart');
    if (!ctx) return;

    const labels = {!! json_encode($chartLabels) !!};
    const avgs   = {!! json_encode($chartAvgs) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: '{{ $sw ? "Wastani" : "Average" }}',
                data: avgs,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#2563eb',
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        afterLabel: function(ctx) {
                            const divs = {!! json_encode($chartDivs) !!};
                            return 'Division: ' + (divs[ctx.dataIndex] ?? '—');
                        }
                    }
                }
            },
            scales: {
                y: {
                    min: 0, max: 100,
                    ticks: { callback: v => v + '%', font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,.04)' }
                },
                x: { ticks: { font: { size: 10 } } }
            }
        }
    });
})();
@endif

// ── SUBJECT CHART ─────────────────────────────────────────────
@if($latestResults->count() > 0)
(function() {
    const ctx = document.getElementById('subjectChart');
    if (!ctx) return;

    const labels = {!! json_encode($subjectLabels) !!};
    const marks  = {!! json_encode($subjectMarks) !!};
    const colors = marks.map(m => m >= 75 ? '#22c55e' : m >= 65 ? '#3b82f6' : m >= 45 ? '#f59e0b' : m >= 30 ? '#f97316' : '#ef4444');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                data: marks,
                backgroundColor: colors,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    min: 0, max: 100,
                    ticks: { callback: v => v + '%', font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,.04)' }
                },
                x: { ticks: { font: { size: 10 } } }
            }
        }
    });
})();
@endif
</script>
@endpush