@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Dashibodi ya Mzazi' : 'Parent Dashboard')
@section('page-title', '')

@push('styles')
<style>
:root{
  --pd-blue:#2563eb;--pd-blue-lt:#dbeafe;
  --pd-green:#16a34a;--pd-green-lt:#dcfce7;
  --pd-orange:#d97706;--pd-orange-lt:#fef3c7;
  --pd-red:#dc2626;--pd-red-lt:#fee2e2;
  --pd-purple:#7c3aed;--pd-purple-lt:#ede9fe;
  --pd-radius:14px;--pd-shadow:0 1px 3px rgba(0,0,0,.07),0 4px 12px rgba(0,0,0,.05);
}
.pd-wrap{display:flex;flex-direction:column;gap:20px}
.pd-row{display:grid;gap:16px}
.pd-row-4{grid-template-columns:repeat(4,1fr)}
.pd-row-3{grid-template-columns:repeat(3,1fr)}
.pd-row-2{grid-template-columns:repeat(2,1fr)}
.pd-row-73{grid-template-columns:2fr 1fr}

/* Card */
.pd-card{background:#fff;border-radius:var(--pd-radius);border:1px solid #e2e8f0;box-shadow:var(--pd-shadow);overflow:hidden}
.pd-card-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e2e8f0}
.pd-card-title{font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;margin:0}
.pd-card-body{padding:18px}
.pd-card-body.p0{padding:0}

/* Banner */
.pd-banner{background:linear-gradient(135deg,#581c87 0%,#7c3aed 50%,#8b5cf6 100%);border-radius:var(--pd-radius);padding:22px 28px;color:#fff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden}
.pd-banner::before{content:'';position:absolute;right:-50px;top:-50px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.06)}
.pd-banner-info h2{font-size:20px;font-weight:800;margin:0 0 4px}
.pd-banner-info p{font-size:13px;opacity:.85;margin:0}
.pd-banner-stats{display:flex;gap:24px;z-index:1}
.pd-bs{text-align:center}
.pd-bs-val{display:block;font-size:26px;font-weight:800;line-height:1}
.pd-bs-lbl{font-size:10px;opacity:.75;font-weight:500}

/* Child selector */
.child-selector{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.child-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;border:2px solid #e2e8f0;background:#f8fafc;color:#475569;text-decoration:none;transition:all .15s}
.child-pill.active{background:linear-gradient(135deg,#581c87,#7c3aed);color:#fff;border-color:#7c3aed}
.child-pill:hover:not(.active){border-color:#7c3aed;color:#7c3aed}
.child-pill-avatar{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800}
.child-pill.active .child-pill-avatar{background:rgba(255,255,255,.2);color:#fff}
.child-pill:not(.active) .child-pill-avatar{background:#7c3aed;color:#fff}

/* Stats */
.pd-stat{border-radius:var(--pd-radius);padding:16px;position:relative;overflow:hidden;transition:transform .2s;color:#fff}
.pd-stat:hover{transform:translateY(-2px)}
.pd-stat-blue  {background:linear-gradient(135deg,#1e40af,#3b82f6)}
.pd-stat-green {background:linear-gradient(135deg,#15803d,#22c55e)}
.pd-stat-orange{background:linear-gradient(135deg,#b45309,#f59e0b)}
.pd-stat-purple{background:linear-gradient(135deg,#6d28d9,#8b5cf6)}
.pd-stat-teal  {background:linear-gradient(135deg,#0e7490,#06b6d4)}
.pd-stat-icon{font-size:20px;opacity:.9;margin-bottom:8px}
.pd-stat-val{font-size:26px;font-weight:800;display:block;line-height:1}
.pd-stat-lbl{font-size:11px;font-weight:600;opacity:.85;margin-top:3px;display:block}
.pd-stat-bg{position:absolute;right:-8px;top:50%;transform:translateY(-50%);font-size:64px;opacity:.12}

/* Alert */
.pd-alert{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:10px;font-size:13px;font-weight:500;margin-bottom:8px}
.pd-alert:last-child{margin-bottom:0}
.pd-alert-danger {background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.pd-alert-warning{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
.pd-alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.pd-alert i{font-size:16px;flex-shrink:0;margin-top:1px}

/* Div + grade badges */
.div-badge{display:inline-block;padding:3px 10px;border-radius:6px;font-weight:800;font-size:11px}
.div-I{background:#dcfce7;color:#166534}.div-II{background:#dbeafe;color:#1e40af}
.div-III{background:#cffafe;color:#155e75}.div-IV{background:#fef9c3;color:#713f12}
.div-0{background:#fee2e2;color:#991b1b}
.gb{display:inline-block;padding:2px 8px;border-radius:4px;font-weight:800;font-size:11px}
.gb-A{background:#dcfce7;color:#166534}.gb-B{background:#dbeafe;color:#1e40af}
.gb-C{background:#cffafe;color:#155e75}.gb-D{background:#fef9c3;color:#713f12}
.gb-F{background:#fee2e2;color:#991b1b}

/* Buttons */
.pd-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;border:none;transition:all .15s;font-family:inherit;text-decoration:none}
.pd-btn-purple{background:#7c3aed;color:#fff}.pd-btn-purple:hover{background:#6d28d9;color:#fff}
.pd-btn-blue  {background:#2563eb;color:#fff}.pd-btn-blue:hover{background:#1d4ed8;color:#fff}
.pd-btn-outline{background:transparent;color:#7c3aed;border:1.5px solid #7c3aed}
.pd-btn-outline:hover{background:#7c3aed;color:#fff}
.pd-btn-sm{padding:5px 10px;font-size:11px}

/* Badge */
.pd-badge{display:inline-block;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700}
.pd-badge-purple{background:#ede9fe;color:#5b21b6}
.pd-badge-blue  {background:#dbeafe;color:#1e40af}
.pd-badge-green {background:#dcfce7;color:#166534}
.pd-badge-orange{background:#fef3c7;color:#92400e}
.pd-badge-red   {background:#fee2e2;color:#991b1b}

/* Progress */
.pd-progress{height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden}
.pd-progress-fill{height:100%;border-radius:4px}

/* Sub best/worst */
.sub-hl{border-radius:10px;padding:14px;border:1px solid}
.sub-hl.best{border-color:#bbf7d0;background:#f0fdf4}
.sub-hl.worst{border-color:#fecaca;background:#fff5f5}
.sub-hl-lbl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px}
.sub-hl-name{font-size:13px;font-weight:700;margin-bottom:4px}
.sub-hl-marks{font-size:24px;font-weight:800}

/* Rank row */
.rank-row{display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid #f1f5f9}
.rank-row:last-child{border-bottom:none}
.rank-row.is-child{background:#faf5ff;border-left:3px solid #7c3aed}

/* Timetable */
.tt-tab{padding:6px 14px;border-radius:8px 8px 0 0;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;color:#64748b;border:1px solid transparent;border-bottom:none;background:transparent;font-family:inherit;transition:all .15s}
.tt-tab.active{background:#fff;border-color:#e2e8f0;color:#7c3aed;margin-bottom:-1px}
.tt-period{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:8px;margin-bottom:6px;border:1px solid #e2e8f0;background:#f8fafc}
.tt-period.current{background:#faf5ff;border-color:#ddd6fe}
.tt-time{font-size:11px;font-weight:700;color:#64748b;min-width:100px;font-family:monospace}

/* Fee card */
.fee-bar-wrap{height:10px;background:#f1f5f9;border-radius:5px;overflow:hidden;margin:10px 0}
.fee-bar-fill{height:100%;border-radius:5px;background:linear-gradient(90deg,#7c3aed,#a78bfa)}

/* Attendance circle */
.att-circle-wrap{display:flex;justify-content:center;padding:10px 0}
.att-circle{position:relative;width:110px;height:110px}
.att-circle-pct{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center}

/* Chart */
.pd-chart{position:relative;height:200px}
.pd-chart-sm{height:160px}

/* Responsive */
@media(max-width:1199px){.pd-row-4{grid-template-columns:repeat(2,1fr)}.pd-row-73{grid-template-columns:1fr}}
@media(max-width:767px){.pd-row-3,.pd-row-2{grid-template-columns:1fr}.pd-row-4{grid-template-columns:1fr 1fr}.pd-banner{flex-direction:column}}
</style>
@endpush

@section('content')
@php
$sw    = app()->getLocale() === 'sw';
$today = now()->format('l');
$nowMin= (int)now()->format('H')*60+(int)now()->format('i');
@endphp

@if(!$child)
<div class="pd-card" style="text-align:center;padding:60px 20px">
    <i class="bi bi-person-x" style="font-size:3rem;color:#94a3b8;display:block;margin-bottom:16px"></i>
    <h4>{{ $sw ? 'Hakuna mtoto aliyesajiliwa kwenye akaunti yako.' : 'No children linked to your account.' }}</h4>
    <p class="text-muted">{{ $sw ? 'Wasiliana na msimamizi wa shule.' : 'Please contact the school admin.' }}</p>
</div>
@else

<div class="pd-wrap">

{{-- ═══ 1. CHILD SELECTOR ══════════════════════════════════════════ --}}
@if($children->count() > 1)
<div class="pd-card">
    <div class="pd-card-body" style="padding:14px 18px">
        <div style="font-size:12px;font-weight:700;color:#64748b;margin-bottom:10px">
            <i class="bi bi-person-fill me-2"></i>
            {{ $sw ? 'Chagua Mwanafunzi:' : 'Select Child:' }}
        </div>
        <div class="child-selector">
            @foreach($children as $c)
            <a href="{{ route('parent.dashboard', ['child_id'=>$c->id]) }}"
               class="child-pill {{ $c->id == $selectedId ? 'active' : '' }}">
                <div class="child-pill-avatar">{{ strtoupper(substr($c->first_name,0,1)) }}</div>
                {{ $c->full_name }}
                <span style="font-size:10px;opacity:.75">{{ $c->stream?->full_name ?? '' }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ═══ 2. WELCOME BANNER ══════════════════════════════════════════ --}}
<div class="pd-banner">
    <div class="pd-banner-info">
        <h2>
            <i class="bi bi-person-heart me-2" style="opacity:.8"></i>
            {{ $sw ? 'Habari, '.$parent->name.'!' : 'Hello, '.$parent->name.'!' }}
        </h2>
        <p>
            {{ $sw ? 'Unafuatilia maendeleo ya:' : 'Monitoring:' }}
            <strong>{{ $child->full_name }}</strong>
            &nbsp;|&nbsp; {{ $child->stream?->full_name ?? '—' }}
            &nbsp;|&nbsp; {{ $child->admission_number }}
        </p>
        <p style="margin-top:6px">
            <span style="background:rgba(255,255,255,.15);padding:3px 10px;border-radius:8px;font-size:12px">
                {{ $child->stream?->schoolClass?->level_type === 'a_level' ? 'A-Level' : 'O-Level' }}
            </span>
            <span style="margin-left:8px;font-size:12px;opacity:.8">
                {{ $sw ? 'Mwaka wa Masomo 2024' : 'Academic Year 2024' }}
            </span>
        </p>
    </div>
    @if($latestSummary)
    <div class="pd-banner-stats">
        <div class="pd-bs">
            <span class="pd-bs-val">{{ number_format($latestSummary->average_marks,1) }}%</span>
            <span class="pd-bs-lbl">{{ $sw ? 'Wastani' : 'Average' }}</span>
        </div>
        <div class="pd-bs">
            <span class="pd-bs-val">{{ $latestSummary->division }}</span>
            <span class="pd-bs-lbl">Division</span>
        </div>
        <div class="pd-bs">
            <span class="pd-bs-val">{{ $latestSummary->position ?? '—' }}</span>
            <span class="pd-bs-lbl">{{ $sw ? 'Nafasi' : 'Position' }}</span>
        </div>
    </div>
    @endif
</div>

{{-- ═══ 3. ALERTS ═══════════════════════════════════════════════════ --}}
@if(count($alerts))
<div>
    @foreach($alerts as $alert)
    <div class="pd-alert pd-alert-{{ $alert['type'] }}">
        <i class="bi {{ $alert['icon'] }}"></i>
        <span>{{ $alert['message'] }}</span>
    </div>
    @endforeach
</div>
@endif

{{-- ═══ 4. STAT CARDS ══════════════════════════════════════════════ --}}
<div class="pd-row pd-row-4">
    <div class="pd-stat pd-stat-purple">
        <div class="pd-stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <span class="pd-stat-val">{{ $latestSummary ? number_format($latestSummary->average_marks,1).'%' : '—' }}</span>
        <span class="pd-stat-lbl">{{ $sw ? 'Wastani wa Alama' : 'Average Score' }}</span>
        <div class="pd-stat-bg"><i class="bi bi-graph-up-arrow"></i></div>
    </div>
    <div class="pd-stat pd-stat-blue">
        <div class="pd-stat-icon"><i class="bi bi-award-fill"></i></div>
        <span class="pd-stat-val">{{ $latestSummary ? 'Div '.$latestSummary->division : '—' }}</span>
        <span class="pd-stat-lbl">Division</span>
        <div class="pd-stat-bg"><i class="bi bi-award-fill"></i></div>
    </div>
    <div class="pd-stat pd-stat-green">
        <div class="pd-stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
        <span class="pd-stat-val">{{ $attendance['percentage'] }}%</span>
        <span class="pd-stat-lbl">{{ $sw ? 'Mahudhurio' : 'Attendance' }}</span>
        <div class="pd-stat-bg"><i class="bi bi-calendar-check-fill"></i></div>
    </div>
    <div class="pd-stat pd-stat-orange">
        <div class="pd-stat-icon"><i class="bi bi-journal-check"></i></div>
        <span class="pd-stat-val">{{ $pendingAssignments->count() }}</span>
        <span class="pd-stat-lbl">{{ $sw ? 'Kazi Zinazosubiri' : 'Pending Tasks' }}</span>
        <div class="pd-stat-bg"><i class="bi bi-journal-check"></i></div>
    </div>
</div>

{{-- ═══ 5. PERFORMANCE CHART + BEST/WORST ══════════════════════════ --}}
<div class="pd-row pd-row-73">

    {{-- Trend chart --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-bar-chart-line-fill" style="color:#7c3aed"></i>
                {{ $sw ? 'Mwenendo wa Matokeo' : 'Performance Trend' }}
            </h5>
            <span class="pd-badge pd-badge-purple">{{ $summaries->count() }} {{ $sw ? 'Mitihani' : 'Exams' }}</span>
        </div>
        <div class="pd-card-body">
            @if($summaries->count() > 0)
            <div class="pd-chart"><canvas id="trendChart"></canvas></div>
            @else
            <div class="text-center py-4 text-muted">
                <i class="bi bi-bar-chart" style="font-size:2.5rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Best/worst + Attendance --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Best & Worst --}}
        @if($bestSubject && $worstSubject)
        <div class="pd-card">
            <div class="pd-card-head">
                <h5 class="pd-card-title">
                    <i class="bi bi-star-half" style="color:#f59e0b"></i>
                    {{ $sw ? 'Masomo Bora/Dhaifu' : 'Best & Weakest Subject' }}
                </h5>
            </div>
            <div class="pd-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div class="sub-hl best">
                        <div class="sub-hl-lbl" style="color:#16a34a">🏆 {{ $sw ? 'Bora' : 'Best' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $bestSubject->subject->name_sw : $bestSubject->subject->name }}</div>
                        <div class="sub-hl-marks" style="color:#16a34a">{{ number_format($bestSubject->marks,1) }}%</div>
                        <span class="gb gb-{{ $bestSubject->grade }}">{{ $bestSubject->grade }}</span>
                    </div>
                    <div class="sub-hl worst">
                        <div class="sub-hl-lbl" style="color:#dc2626">⚠️ {{ $sw ? 'Dhaifu' : 'Weak' }}</div>
                        <div class="sub-hl-name">{{ $sw ? $worstSubject->subject->name_sw : $worstSubject->subject->name }}</div>
                        <div class="sub-hl-marks" style="color:#dc2626">{{ number_format($worstSubject->marks,1) }}%</div>
                        <span class="gb gb-{{ $worstSubject->grade }}">{{ $worstSubject->grade }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Attendance Circle --}}
        <div class="pd-card" style="flex:1">
            <div class="pd-card-head">
                <h5 class="pd-card-title">
                    <i class="bi bi-calendar-check-fill" style="color:#16a34a"></i>
                    {{ $sw ? 'Mahudhurio' : 'Attendance' }}
                </h5>
                @php $attPct = $attendance['percentage']; @endphp
                @if($attPct < 80)
                <span class="pd-badge pd-badge-red">{{ $sw ? 'Chini' : 'Low' }}</span>
                @else
                <span class="pd-badge pd-badge-green">{{ $sw ? 'Nzuri' : 'Good' }}</span>
                @endif
            </div>
            <div class="pd-card-body">
                <div class="att-circle-wrap">
                    <div class="att-circle">
                        @php
                            $r = 45; $circ = 2*M_PI*$r; $dash = ($attPct/100)*$circ;
                            $attColor = $attPct >= 80 ? '#22c55e' : ($attPct >= 60 ? '#f59e0b' : '#ef4444');
                        @endphp
                        <svg width="110" height="110" viewBox="0 0 110 110">
                            <circle cx="55" cy="55" r="{{ $r }}" fill="none" stroke="#f1f5f9" stroke-width="10"/>
                            <circle cx="55" cy="55" r="{{ $r }}" fill="none" stroke="{{ $attColor }}" stroke-width="10"
                                stroke-dasharray="{{ round($dash,1) }} {{ round($circ,1) }}"
                                stroke-linecap="round" transform="rotate(-90 55 55)"/>
                        </svg>
                        <div class="att-circle-pct">
                            <span style="font-size:20px;font-weight:800;color:{{ $attColor }}">{{ $attPct }}%</span>
                        </div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:8px">
                    <div style="text-align:center;background:#f0fdf4;border-radius:8px;padding:8px">
                        <div style="font-size:18px;font-weight:800;color:#16a34a">{{ $attendance['present'] }}</div>
                        <div style="font-size:10px;color:#166534">{{ $sw ? 'Alikuwepo' : 'Present' }}</div>
                    </div>
                    <div style="text-align:center;background:#fff5f5;border-radius:8px;padding:8px">
                        <div style="font-size:18px;font-weight:800;color:#dc2626">{{ $attendance['absent'] }}</div>
                        <div style="font-size:10px;color:#991b1b">{{ $sw ? 'Alikosekana' : 'Absent' }}</div>
                    </div>
                </div>
                <div class="mt-2">
                    <a href="{{ route('parent.child.attendance', $child) }}" class="pd-btn pd-btn-outline pd-btn-sm w-100" style="justify-content:center">
                        <i class="bi bi-bar-chart me-1"></i>{{ $sw ? 'Taarifa Kamili' : 'Full Report' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ 6. SUBJECT MARKS + CLASS RANKING ═══════════════════════════ --}}
<div class="pd-row pd-row-73">

    {{-- Subject bar chart --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-bar-chart-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Alama kwa Somo' : 'Subject Performance' }}
                @if($latestSummary)
                <span class="pd-badge pd-badge-blue ms-2">{{ $latestSummary->exam->local_name }}</span>
                @endif
            </h5>
            <a href="{{ route('parent.child.results', $child) }}" class="pd-btn pd-btn-outline pd-btn-sm">
                {{ $sw ? 'Matokeo Yote' : 'All Results' }} →
            </a>
        </div>
        <div class="pd-card-body">
            @if(count($subjectLabels))
            <div class="pd-chart"><canvas id="subjectChart"></canvas></div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-bar-chart" style="font-size:2.5rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Bado hakuna alama.' : 'No marks yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Class ranking --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-list-ol" style="color:#f59e0b"></i>
                {{ $sw ? 'Nafasi Darasani' : 'Class Ranking' }}
            </h5>
            @if($latestSummary)
            <span class="pd-badge pd-badge-orange">#{{ $latestSummary->position }}/{{ $streamTotal }}</span>
            @endif
        </div>
        <div class="pd-card-body p0">
            @forelse($top10 as $rank)
            @php $isChild = $rank->student_id === $child->id; @endphp
            <div class="rank-row {{ $isChild ? 'is-child' : '' }}">
                <div style="width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:{{ $rank->position<=3?'16':'12' }}px;font-weight:800;flex-shrink:0;background:{{ $rank->position===1?'#fef3c7':($rank->position===2?'#f1f5f9':($rank->position===3?'#fde8d8':'#f8fafc')) }}">
                    {{ $rank->position<=3?['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$rank->position]:$rank->position }}
                </div>
                <div style="flex:1;font-size:12px;font-weight:600">
                    {{ $rank->student->full_name }}
                    @if($isChild)<span class="pd-badge pd-badge-purple ms-1" style="font-size:9px">{{ $sw?'Mtoto':'Child' }}</span>@endif
                </div>
                <span style="font-size:12px;font-weight:700;color:#2563eb">{{ number_format($rank->average_marks,1) }}%</span>
                <span class="div-badge div-{{ $rank->division }}" style="font-size:10px;padding:1px 6px">{{ $rank->division }}</span>
            </div>
            @empty
            <div class="text-center py-4 text-muted small">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- ═══ 7. EXAMS + TIMETABLE ════════════════════════════════════════ --}}
<div class="pd-row pd-row-73">

    {{-- Published exams list --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-clipboard2-check-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Mitihani na Matokeo' : 'Exams & Results' }}
            </h5>
        </div>
        <div class="pd-card-body p0">
            @forelse($publishedExams as $exam)
            @php $sum = $summaries->firstWhere('exam_id', $exam->id); @endphp
            <div style="display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid #f1f5f9;flex-wrap:wrap">
                <div style="width:40px;height:40px;border-radius:10px;background:#ede9fe;color:#5b21b6;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
                <div style="flex:1;min-width:140px">
                    <div style="font-size:13px;font-weight:700">{{ $exam->local_name }}</div>
                    <div style="font-size:11px;color:#64748b">{{ $exam->term->name ?? '' }} • {{ $exam->exam_date?->format('d/m/Y') ?? '' }}</div>
                </div>
                @if($sum)
                <div style="text-align:center">
                    <div style="font-size:16px;font-weight:800;color:#1e3a8a">{{ number_format($sum->average_marks,1) }}%</div>
                    <span class="div-badge div-{{ $sum->division }}" style="font-size:10px;padding:1px 8px">{{ $sum->division }}</span>
                </div>
                @endif
                <div style="display:flex;gap:6px">
                    <a href="{{ route('parent.child.results.exam', [$child, $exam]) }}" class="pd-btn pd-btn-outline pd-btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('parent.child.report-card', [$child, $exam]) }}" class="pd-btn pd-btn-purple pd-btn-sm" target="_blank">
                        <i class="bi bi-printer"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-clipboard2" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2">{{ $sw ? 'Hakuna matokeo yaliyochapishwa.' : 'No published results.' }}</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Timetable + Assignments --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Today's timetable --}}
        <div class="pd-card">
            <div class="pd-card-head">
                <h5 class="pd-card-title">
                    <i class="bi bi-calendar3" style="color:#7c3aed"></i>
                    {{ $sw ? 'Ratiba — Leo' : 'Today\'s Timetable' }}
                </h5>
                <span class="pd-badge pd-badge-purple">{{ $today }}</span>
            </div>
            <div class="pd-card-body" style="padding:12px">
                @if(!empty($timetable[$today]))
                @foreach($timetable[$today] as $p)
                @php
                    [$sh,$sm]=explode(':',$p['start']); [$eh,$em]=explode(':',$p['end']);
                    $sMin=intval($sh)*60+intval($sm); $eMin=intval($eh)*60+intval($em);
                    $isCurrent=$nowMin>=$sMin&&$nowMin<$eMin;
                @endphp
                <div class="tt-period {{ $isCurrent ? 'current' : '' }}" style="margin-bottom:6px">
                    <div class="tt-time">{{ $p['start'] }}–{{ $p['end'] }}</div>
                    <div>
                        <div style="font-size:12px;font-weight:700">{{ $p['subject'] }}</div>
                        <div style="font-size:10px;color:#64748b">{{ $p['teacher'] }}</div>
                    </div>
                    @if($isCurrent)<span style="background:#7c3aed;color:#fff;font-size:9px;font-weight:800;padding:2px 7px;border-radius:8px;white-space:nowrap">{{ $sw?'Sasa':'NOW' }}</span>@endif
                </div>
                @endforeach
                <a href="{{ route('parent.child.timetable', $child) }}" class="pd-btn pd-btn-outline pd-btn-sm w-100 mt-2" style="justify-content:center">
                    {{ $sw ? 'Wiki Nzima' : 'Full Timetable' }} →
                </a>
                @else
                <div class="text-center text-muted py-2 small">{{ $sw ? 'Likizo leo.' : 'No classes today.' }}</div>
                @endif
            </div>
        </div>

        {{-- Assignments overview --}}
        <div class="pd-card">
            <div class="pd-card-head">
                <h5 class="pd-card-title">
                    <i class="bi bi-journal-check" style="color:#d97706"></i>
                    {{ $sw ? 'Kazi za Nyumbani' : 'Assignments' }}
                </h5>
                <a href="{{ route('parent.child.assignments', $child) }}" class="pd-btn pd-btn-outline pd-btn-sm">
                    {{ $sw ? 'Zote' : 'All' }} →
                </a>
            </div>
            <div class="pd-card-body">
                @php $showAssignments = collect($assignments)->take(4); @endphp
                @forelse($showAssignments as $a)
                @php $isOverdue = \Carbon\Carbon::parse($a['deadline'])->isPast(); @endphp
                <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9">
                    <div style="width:8px;height:8px;border-radius:50%;background:{{ $isOverdue?'#ef4444':'#22c55e' }};flex-shrink:0"></div>
                    <div style="flex:1">
                        <div style="font-size:12px;font-weight:700">{{ Str::limit($a['title'],30) }}</div>
                        <div style="font-size:10px;color:#64748b">{{ $a['subject_name'] }}</div>
                    </div>
                    <span style="font-size:10px;font-weight:700;color:{{ $isOverdue?'#dc2626':'#64748b' }}">
                        {{ \Carbon\Carbon::parse($a['deadline'])->format('d/m') }}
                    </span>
                </div>
                @empty
                <div class="text-center text-muted py-2 small">{{ $sw ? 'Hakuna kazi.' : 'No assignments.' }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ═══ 8. FEE INFO + NOTICES ═══════════════════════════════════════ --}}
<div class="pd-row pd-row-2">

    {{-- Fee information --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-cash-coin" style="color:#16a34a"></i>
                {{ $sw ? 'Taarifa za Ada' : 'Fee Information' }}
            </h5>
            <span class="pd-badge pd-badge-orange">{{ $sw ? 'Mwaka 2024' : 'Year 2024' }}</span>
        </div>
        <div class="pd-card-body">
            @php
                $paidPct = round(($feeInfo['paid']/$feeInfo['annual'])*100);
            @endphp
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px">
                <div style="text-align:center;background:#f0fdf4;border-radius:10px;padding:12px;border:1px solid #bbf7d0">
                    <div style="font-size:16px;font-weight:800;color:#16a34a">{{ number_format($feeInfo['annual']) }}</div>
                    <div style="font-size:10px;color:#166534;font-weight:600">{{ $sw ? 'Ada Yote' : 'Annual Fee' }}</div>
                </div>
                <div style="text-align:center;background:#dbeafe;border-radius:10px;padding:12px;border:1px solid #93c5fd">
                    <div style="font-size:16px;font-weight:800;color:#1e40af">{{ number_format($feeInfo['paid']) }}</div>
                    <div style="font-size:10px;color:#1e40af;font-weight:600">{{ $sw ? 'Imelipwa' : 'Paid' }}</div>
                </div>
                <div style="text-align:center;background:#fff5f5;border-radius:10px;padding:12px;border:1px solid #fca5a5">
                    <div style="font-size:16px;font-weight:800;color:#dc2626">{{ number_format($feeInfo['balance']) }}</div>
                    <div style="font-size:10px;color:#991b1b;font-weight:600">{{ $sw ? 'Deni' : 'Balance' }}</div>
                </div>
            </div>
            <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;display:flex;justify-content:space-between">
                <span>{{ $sw ? 'Maendeleo ya Malipo' : 'Payment Progress' }}</span>
                <span style="color:#7c3aed">{{ $paidPct }}%</span>
            </div>
            <div class="fee-bar-wrap">
                <div class="fee-bar-fill" style="width:{{ $paidPct }}%"></div>
            </div>
            <div style="font-size:11px;color:#64748b;margin-top:8px">
                <i class="bi bi-info-circle me-1"></i>
                {{ $sw ? 'Kiswahili: Ada zilizoonyeshwa ni za mfano.' : 'Note: Fee amounts shown are for demonstration.' }}
            </div>
        </div>
    </div>

    {{-- Notices --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <h5 class="pd-card-title">
                <i class="bi bi-megaphone-fill" style="color:#d97706"></i>
                {{ $sw ? 'Matangazo ya Shule' : 'School Announcements' }}
            </h5>
        </div>
        <div class="pd-card-body p0" style="padding:0 16px">
            @forelse($notices as $notice)
            <div style="display:flex;gap:10px;padding:12px 0;border-bottom:1px solid #f1f5f9">
                <div style="width:7px;height:7px;border-radius:50%;background:#7c3aed;flex-shrink:0;margin-top:5px"></div>
                <div>
                    <div style="font-size:13px;font-weight:700;margin-bottom:2px">{{ $notice->title }}</div>
                    <div style="font-size:12px;color:#475569;margin-bottom:4px">{{ Str::limit($notice->content,80) }}</div>
                    <div style="font-size:11px;color:#94a3b8"><i class="bi bi-clock me-1"></i>{{ $notice->created_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4 small">{{ $sw ? 'Hakuna matangazo.' : 'No notices.' }}</div>
            @endforelse
        </div>
    </div>
</div>

</div>{{-- pd-wrap --}}
@endif
@endsection

@push('scripts')
<script>
@if($summaries->count() > 0)
(function(){
    const ctx = document.getElementById('trendChart');
    if (!ctx) return;
    const avgs = {!! json_encode($chartAvgs) !!};
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                data: avgs, borderColor: '#7c3aed',
                backgroundColor: 'rgba(124,58,237,.08)',
                fill: true, tension: 0.4,
                pointRadius: 5, pointBackgroundColor: '#7c3aed', pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false },
                tooltip: { callbacks: { afterLabel: ctx => { const d={!! json_encode($chartDivs) !!}; return 'Div: '+(d[ctx.dataIndex]||'—'); } } }
            },
            scales: {
                y: { min:0, max:100, ticks: { callback: v=>v+'%', font:{size:11} }, grid:{color:'rgba(0,0,0,.04)'} },
                x: { ticks: { font:{size:10} } }
            }
        }
    });
})();
@endif

@if(count($subjectLabels) > 0)
(function(){
    const ctx = document.getElementById('subjectChart');
    if (!ctx) return;
    const marks = {!! json_encode($subjectMarks) !!};
    const colors = marks.map(m => m>=75?'#22c55e':m>=65?'#3b82f6':m>=45?'#f59e0b':m>=30?'#f97316':'#ef4444');
    new Chart(ctx, {
        type: 'bar',
        data: { labels: {!! json_encode($subjectLabels) !!}, datasets: [{ data: marks, backgroundColor: colors, borderRadius: 6 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { min:0, max:100, ticks:{callback:v=>v+'%',font:{size:10}}, grid:{color:'rgba(0,0,0,.04)'} }, x:{ticks:{font:{size:10}}} }
        }
    });
})();
@endif
</script>
@endpush