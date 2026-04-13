@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Dashibodi ya Mwalimu' : 'Teacher Dashboard')
@section('page-title', '')

@push('styles')
<style>
:root{--td-blue:#2563eb;--td-green:#16a34a;--td-orange:#d97706;--td-red:#dc2626;--td-purple:#7c3aed;--td-teal:#0891b2;--td-r:14px;--td-sh:0 1px 3px rgba(0,0,0,.07),0 4px 12px rgba(0,0,0,.05)}
.td-wrap{display:flex;flex-direction:column;gap:20px}
.td-row{display:grid;gap:16px}
.td-r4{grid-template-columns:repeat(4,1fr)}
.td-r3{grid-template-columns:repeat(3,1fr)}
.td-r2{grid-template-columns:repeat(2,1fr)}
.td-r73{grid-template-columns:2fr 1fr}
/* Card */
.td-c{background:#fff;border-radius:var(--td-r);border:1px solid #e2e8f0;box-shadow:var(--td-sh);overflow:hidden}
.td-ch{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e2e8f0}
.td-ct{font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;margin:0}
.td-cb{padding:18px}.td-cb0{padding:0}
/* Banner */
.td-banner{background:linear-gradient(135deg,#064e3b,#065f46,#047857);border-radius:var(--td-r);padding:22px 28px;color:#fff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;position:relative;overflow:hidden}
.td-banner::before{content:'';position:absolute;right:-40px;top:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.06)}
.td-bi h2{font-size:20px;font-weight:800;margin:0 0 4px}
.td-bi p{font-size:12px;opacity:.8;margin:0}
.td-bs{display:flex;gap:22px;z-index:1}
.td-bs-v{display:block;font-size:24px;font-weight:800;line-height:1;text-align:center}
.td-bs-l{font-size:10px;opacity:.7;font-weight:500;display:block;text-align:center}
/* Stats */
.td-s{border-radius:var(--td-r);padding:16px;position:relative;overflow:hidden;transition:transform .2s;color:#fff}
.td-s:hover{transform:translateY(-2px)}
.td-s-gr{background:linear-gradient(135deg,#15803d,#22c55e)}
.td-s-bl{background:linear-gradient(135deg,#1e40af,#3b82f6)}
.td-s-or{background:linear-gradient(135deg,#b45309,#f59e0b)}
.td-s-pu{background:linear-gradient(135deg,#6d28d9,#8b5cf6)}
.td-s-te{background:linear-gradient(135deg,#0e7490,#06b6d4)}
.td-s-i{font-size:20px;opacity:.9;margin-bottom:8px}
.td-s-v{font-size:26px;font-weight:800;display:block;line-height:1}
.td-s-l{font-size:11px;font-weight:600;opacity:.85;margin-top:3px;display:block}
.td-s-bg{position:absolute;right:-8px;top:50%;transform:translateY(-50%);font-size:60px;opacity:.12}
/* Alert */
.td-alert{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:10px;font-size:13px;font-weight:500;margin-bottom:8px}
.td-alert:last-child{margin-bottom:0}
.td-al-warn{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
.td-al-danger{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.td-al-info{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe}
.td-al-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.td-alert i{font-size:15px;flex-shrink:0;margin-top:1px}
/* Btn */
.td-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;border:none;transition:all .15s;font-family:inherit;text-decoration:none}
.td-btn-gr{background:var(--td-green);color:#fff}.td-btn-gr:hover{background:#15803d;color:#fff}
.td-btn-bl{background:var(--td-blue);color:#fff}.td-btn-bl:hover{background:#1d4ed8;color:#fff}
.td-btn-ol{background:transparent;color:var(--td-blue);border:1.5px solid var(--td-blue)}.td-btn-ol:hover{background:var(--td-blue);color:#fff}
.td-btn-sm{padding:5px 10px;font-size:11px}
/* Badge */
.td-badge{display:inline-block;padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700}
.td-b-bl{background:#dbeafe;color:#1e40af}.td-b-gr{background:#dcfce7;color:#166534}
.td-b-or{background:#fef3c7;color:#92400e}.td-b-pu{background:#ede9fe;color:#5b21b6}
.td-b-te{background:#cffafe;color:#155e75}.td-b-re{background:#fee2e2;color:#991b1b}
/* Subject cards */
.sc-card{border:1px solid #e2e8f0;border-radius:10px;padding:11px;background:#f8fafc;display:flex;align-items:center;gap:10px;transition:all .15s}
.sc-card:hover{border-color:#bfdbfe;background:#eff6ff;box-shadow:0 2px 8px rgba(37,99,235,.1)}
.sc-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.sc-name{font-size:12px;font-weight:700;margin-bottom:2px}
.sc-meta{font-size:10px;color:#64748b}
/* Stream perf cards */
.sp-card{border:1px solid #e2e8f0;border-radius:12px;padding:14px;background:#f8fafc;transition:all .15s}
.sp-card:hover{box-shadow:0 4px 12px rgba(0,0,0,.08);border-color:#bfdbfe}
.sp-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin:10px 0}
.sp-stat{text-align:center;background:#fff;border-radius:8px;padding:7px 4px}
.sp-sv{display:block;font-size:15px;font-weight:800;color:#1e3a8a}
.sp-sl{font-size:9px;color:#64748b;font-weight:600;text-transform:uppercase}
/* Timetable */
.tt-day-tabs{display:flex;gap:4px;overflow-x:auto;padding:12px 14px 0;border-bottom:1px solid #e2e8f0}
.tt-day-tab{padding:6px 14px;border-radius:8px 8px 0 0;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;color:#64748b;border:1px solid transparent;border-bottom:none;background:transparent;font-family:inherit;transition:all .15s}
.tt-day-tab.active{background:#fff;border-color:#e2e8f0;color:#2563eb;margin-bottom:-1px}
.tt-day-tab.has-today{position:relative}
.tt-day-tab.has-today::after{content:'';position:absolute;top:6px;right:6px;width:6px;height:6px;border-radius:50%;background:#22c55e}
.tt-panel{display:none;padding:14px}.tt-panel.show{display:block}
.tt-period{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:8px;margin-bottom:6px;border:1px solid #e2e8f0;background:#f8fafc;transition:all .15s}
.tt-period.now{background:#eff6ff;border-color:#93c5fd;box-shadow:0 2px 8px rgba(37,99,235,.1)}
.tt-period.done{opacity:.5}
.tt-time{font-size:11px;font-weight:700;color:#475569;min-width:100px;font-family:monospace}
.tt-sub{font-size:13px;font-weight:700;flex:1}
.tt-cls{font-size:11px;color:#64748b}
.tt-room{font-size:10px;color:#94a3b8}
.tt-now-pill{background:#2563eb;color:#fff;font-size:10px;font-weight:800;padding:2px 8px;border-radius:8px;white-space:nowrap}
.tt-no-class{text-align:center;padding:20px;color:#94a3b8;font-size:13px}
/* Top performers */
.tp-row{display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid #f1f5f9}
.tp-row:last-child{border-bottom:none}
.tp-num{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;flex-shrink:0}
/* Quick marks */
.qm-form{display:grid;grid-template-columns:1fr 1fr;gap:10px}
/* Progress */
.td-prog{height:7px;background:#f1f5f9;border-radius:4px;overflow:hidden;margin-top:6px}
.td-prog-f{height:100%;border-radius:4px}
/* Div badges */
.div-badge{display:inline-block;padding:2px 8px;border-radius:5px;font-weight:800;font-size:10px}
.div-I{background:#dcfce7;color:#166534}.div-II{background:#dbeafe;color:#1e40af}
.div-III{background:#cffafe;color:#155e75}.div-IV{background:#fef9c3;color:#713f12}
.div-0{background:#fee2e2;color:#991b1b}
/* Chart */
.td-chart{position:relative;height:200px}
/* Responsive */
@media(max-width:1199px){.td-r4{grid-template-columns:repeat(2,1fr)}.td-r73{grid-template-columns:1fr}}
@media(max-width:767px){.td-r3,.td-r2{grid-template-columns:1fr}.td-r4{grid-template-columns:1fr 1fr}.td-banner{flex-direction:column}.qm-form{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php
$sw     = app()->getLocale() === 'sw';
$today  = now()->format('l');
$nowMin = (int)now()->format('H')*60+(int)now()->format('i');
$daysSw = \App\Models\Timetable::daySwahili();
@endphp

<div class="td-wrap">

{{-- ═══ BANNER ══════════════════════════════════════════════════════ --}}
<div class="td-banner">
    <div class="td-bi">
        <h2>
            <i class="bi bi-person-workspace me-2" style="opacity:.8"></i>
            {{ $sw ? 'Karibu, Mwl. '.($teacher?->first_name ?? auth()->user()->name).'!' : 'Welcome, '.$teacher?->first_name.' '.($teacher?->last_name ?? '').'!' }}
        </h2>
        <p>
            {{ $teacher?->employee_id ?? '' }} &bull; {{ $teacher?->qualification ?? 'Teacher' }}
            &bull; {{ now()->format('l, d M Y') }}
        </p>
        <p style="margin-top:6px">
            <span style="background:rgba(255,255,255,.15);padding:3px 10px;border-radius:8px;font-size:11px">
                @if($todayPeriods->count())
                <i class="bi bi-calendar-check me-1"></i>
                {{ $sw ? 'Vipindi vya Leo: ' : "Today's periods: " }}<strong>{{ $todayPeriods->count() }}</strong>
                @else
                <i class="bi bi-calendar-x me-1"></i>
                {{ $sw ? 'Huna vipindi leo' : 'No classes today' }}
                @endif
            </span>
        </p>
    </div>
    <div class="td-bs">
        <div>
            <span class="td-bs-v">{{ $totalClasses }}</span>
            <span class="td-bs-l">{{ $sw ? 'Madarasa' : 'Classes' }}</span>
        </div>
        <div>
            <span class="td-bs-v">{{ $totalStudents }}</span>
            <span class="td-bs-l">{{ $sw ? 'Wanafunzi' : 'Students' }}</span>
        </div>
        <div>
            <span class="td-bs-v">{{ $overallPassRate }}%</span>
            <span class="td-bs-l">Pass Rate</span>
        </div>
    </div>
</div>

{{-- ═══ ALERTS ════════════════════════════════════════════════════════ --}}
@if(count($alerts))
<div>
    @foreach($alerts as $a)
    <div class="td-alert td-al-{{ $a['type'] }}">
        <i class="bi {{ $a['icon'] }}"></i>
        <span>{{ $a['message'] }}</span>
    </div>
    @endforeach
</div>
@endif

{{-- ═══ STAT CARDS ════════════════════════════════════════════════════ --}}
<div class="td-row td-r4">
    <div class="td-s td-s-gr">
        <div class="td-s-i"><i class="bi bi-diagram-3-fill"></i></div>
        <span class="td-s-v">{{ $totalClasses }}</span>
        <span class="td-s-l">{{ $sw ? 'Madarasa Yangu' : 'My Classes' }}</span>
        <div class="td-s-bg"><i class="bi bi-diagram-3-fill"></i></div>
    </div>
    <div class="td-s td-s-bl">
        <div class="td-s-i"><i class="bi bi-people-fill"></i></div>
        <span class="td-s-v">{{ $totalStudents }}</span>
        <span class="td-s-l">{{ $sw ? 'Wanafunzi Wangu' : 'My Students' }}</span>
        <div class="td-s-bg"><i class="bi bi-people-fill"></i></div>
    </div>
    <div class="td-s td-s-or">
        <div class="td-s-i"><i class="bi bi-book-fill"></i></div>
        <span class="td-s-v">{{ $totalSubjects }}</span>
        <span class="td-s-l">{{ $sw ? 'Masomo Yangu' : 'My Subjects' }}</span>
        <div class="td-s-bg"><i class="bi bi-book-fill"></i></div>
    </div>
    <div class="td-s td-s-pu">
        <div class="td-s-i"><i class="bi bi-journal-check"></i></div>
        <span class="td-s-v">{{ $activeAssignments->count() }}</span>
        <span class="td-s-l">{{ $sw ? 'Kazi Zinazoendelea' : 'Active Assignments' }}</span>
        <div class="td-s-bg"><i class="bi bi-journal-check"></i></div>
    </div>
</div>

{{-- ═══ TODAY'S TIMETABLE + QUICK MARKS ══════════════════════════════ --}}
<div class="td-row td-r73">

    {{-- TODAY'S SCHEDULE --}}
    <div class="td-c">
        <div class="td-ch">
            <h5 class="td-ct">
                <i class="bi bi-calendar-day-fill" style="color:#2563eb"></i>
                {{ $sw ? "Ratiba Yako — Leo ($today)" : "Today's Schedule — $today" }}
            </h5>
            <a href="{{ route('teacher.timetable') }}" class="td-btn td-btn-ol td-btn-sm">
                {{ $sw ? 'Wiki Nzima' : 'Full Week' }} →
            </a>
        </div>
        <div class="td-cb">
            @if($todayPeriods->isNotEmpty())
                @foreach($todayPeriods as $p)
                @php
                    [$sh,$sm] = explode(':', $p['start']);
                    [$eh,$em] = explode(':', $p['end']);
                    $sMin = intval($sh)*60+intval($sm);
                    $eMin = intval($eh)*60+intval($em);
                    $isNow  = $nowMin >= $sMin && $nowMin < $eMin;
                    $isDone = $nowMin >= $eMin;
                @endphp
                <div class="tt-period {{ $isNow ? 'now' : ($isDone ? 'done' : '') }}">
                    <div class="tt-time">
                        {{ $p['start'] }} – {{ $p['end'] }}
                    </div>
                    <div style="flex:1">
                        <div class="tt-sub">{{ $p['subject'] }}</div>
                        <div class="tt-cls">
                            <i class="bi bi-diagram-3 me-1"></i>{{ $p['class'] }}
                            @if(!empty($p['room']))
                            <i class="bi bi-geo-alt ms-2 me-1"></i>{{ $p['room'] }}
                            @endif
                        </div>
                    </div>
                    @if($isNow)
                        <span class="tt-now-pill"><i class="bi bi-play-fill me-1"></i>{{ $sw ? 'Sasa' : 'NOW' }}</span>
                    @elseif($isDone)
                        <span style="font-size:11px;color:#94a3b8"><i class="bi bi-check2 me-1"></i>{{ $sw ? 'Imekwisha' : 'Done' }}</span>
                    @else
                        <span style="font-size:11px;color:#94a3b8"><i class="bi bi-hourglass me-1"></i>{{ $sw ? 'Inakuja' : 'Upcoming' }}</span>
                    @endif
                </div>
                @endforeach
            @else
                <div class="tt-no-class">
                    <i class="bi bi-calendar-x" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
                    {{ $sw ? "Huna vipindi leo. Pumzika vizuri! 🎉" : "No classes today. Enjoy your day! 🎉" }}
                </div>
            @endif
        </div>
    </div>

    {{-- QUICK MARK ENTRY --}}
    <div class="td-c">
        <div class="td-ch">
            <h5 class="td-ct">
                <i class="bi bi-pencil-square" style="color:#16a34a"></i>
                {{ $sw ? 'Ingiza Alama Haraka' : 'Quick Mark Entry' }}
            </h5>
        </div>
        <div class="td-cb">
            <form method="GET" action="{{ route('teacher.results.enter') }}" class="qm-form">
                @php
                    // Convert to proper collection of objects for safe access
                    $qmAssignments = collect($assignmentsArr)->map(fn($a) => (object)(array)$a);
                @endphp
                <div>
                    <label style="font-size:11px;font-weight:700;color:#475569;display:block;margin-bottom:4px">
                        {{ $sw ? 'Mkondo *' : 'Stream *' }}
                    </label>
                    <select name="stream_id" class="form-select-lsms" required id="qStream">
                        <option value="">-- {{ $sw ? 'Chagua' : 'Select' }} --</option>
                        @foreach($qmAssignments->unique('stream_id') as $a)
                        <option value="{{ $a->stream_id ?? '' }}">
                            {{ $a->class_name ?? '' }} {{ $a->stream_name ?? '' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;color:#475569;display:block;margin-bottom:4px">
                        {{ $sw ? 'Somo *' : 'Subject *' }}
                    </label>
                    <select name="subject_id" class="form-select-lsms" required id="qSubject">
                        <option value="">-- {{ $sw ? 'Chagua' : 'Select' }} --</option>
                        @foreach($qmAssignments->unique('subject_id') as $a)
                        <option value="{{ $a->subject_id ?? '' }}"
                                data-stream="{{ $a->stream_id ?? '' }}">
                            {{ $sw ? ($a->subject_name_sw ?? '') : ($a->subject_name ?? '') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:11px;font-weight:700;color:#475569;display:block;margin-bottom:4px">
                        {{ $sw ? 'Mtihani *' : 'Exam *' }}
                    </label>
                    <select name="exam_id" class="form-select-lsms" required>
                        <option value="">-- {{ $sw ? 'Chagua' : 'Select' }} --</option>
                        @foreach($allExams as $exam)
                        <option value="{{ $exam->id }}">{{ $exam->local_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;align-items:flex-end">
                    <button type="submit" class="td-btn td-btn-gr w-100" style="justify-content:center">
                        <i class="bi bi-arrow-right-circle-fill"></i>
                        {{ $sw ? 'Endelea' : 'Go' }}
                    </button>
                </div>
            </form>

            {{-- Pending exams warning --}}
            @if($pendingExams->count())
            <div style="margin-top:14px;border-top:1px solid #e2e8f0;padding-top:12px">
                <div style="font-size:11px;font-weight:700;color:#d97706;margin-bottom:8px">
                    <i class="bi bi-clock me-1"></i>{{ $sw ? 'Mitihani inayosubiri:' : 'Pending:' }}
                </div>
                @foreach($pendingExams->take(3) as $exam)
                <div style="display:flex;align-items:center;gap:6px;padding:5px 0;border-bottom:1px solid #f1f5f9;font-size:12px">
                    <span class="td-badge td-b-or" style="font-size:10px">{{ $exam->type }}</span>
                    <span style="flex:1;font-weight:600">{{ $exam->local_name }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══ FULL WEEK TIMETABLE ═══════════════════════════════════════════ --}}
<div class="td-c">
    <div class="td-ch">
        <h5 class="td-ct">
            <i class="bi bi-calendar3" style="color:#7c3aed"></i>
            {{ $sw ? 'Ratiba ya Wiki Nzima' : 'Full Week Timetable' }}
        </h5>
        <span class="td-badge td-b-pu">{{ $today }}</span>
    </div>
    @if(!empty($timetable))
    <div class="tt-day-tabs">
        @foreach(\App\Models\Timetable::orderedDays() as $day)
        @if(isset($timetable[$day]))
        <button class="tt-day-tab {{ $day===$today ? 'active has-today' : '' }}"
                onclick="ttShowDay('{{ $day }}')">
            {{ $sw ? ($daysSw[$day]??$day) : $day }}
        </button>
        @endif
        @endforeach
        {{-- Show free days too --}}
        @foreach(\App\Models\Timetable::orderedDays() as $day)
        @if(!isset($timetable[$day]))
        <button class="tt-day-tab" onclick="ttShowDay('free-{{ $day }}')" style="opacity:.5">
            {{ $sw ? ($daysSw[$day]??$day) : $day }}
            <span style="font-size:9px;display:block;font-weight:500;color:#94a3b8">{{ $sw ? 'Huru' : 'Free' }}</span>
        </button>
        @endif
        @endforeach
    </div>
    <div>
        @foreach(\App\Models\Timetable::orderedDays() as $day)
        @if(isset($timetable[$day]))
        <div class="tt-panel {{ $day===$today ? 'show' : '' }}" id="tt-{{ $day }}">
            @foreach($timetable[$day] as $p)
            @php
                [$sh,$sm]=explode(':',$p['start']);[$eh,$em]=explode(':',$p['end']);
                $sMin=intval($sh)*60+intval($sm);$eMin=intval($eh)*60+intval($em);
                $isNow=$day===$today&&$nowMin>=$sMin&&$nowMin<$eMin;
                $isDone=$day===$today&&$nowMin>=$eMin;
            @endphp
            <div class="tt-period {{ $isNow?'now':($isDone?'done':'') }}">
                <div class="tt-time">{{ $p['start'] }} – {{ $p['end'] }}</div>
                <div style="flex:1">
                    <div class="tt-sub">{{ $p['subject'] }}</div>
                    <div class="tt-cls">
                        <i class="bi bi-diagram-3 me-1"></i>{{ $p['class'] }}
                        @if(!empty($p['room']))<i class="bi bi-geo-alt ms-2 me-1"></i>{{ $p['room'] }}@endif
                    </div>
                </div>
                @if($isNow)<span class="tt-now-pill">{{ $sw?'Sasa':'NOW' }}</span>
                @elseif($isDone)<span style="font-size:11px;color:#94a3b8"><i class="bi bi-check2 me-1"></i>{{ $sw?'Imekwisha':'Done' }}</span>
                @else<span style="font-size:11px;color:#94a3b8"><i class="bi bi-hourglass me-1"></i>{{ $sw?'Inakuja':'Upcoming' }}</span>@endif
            </div>
            @endforeach
        </div>
        @else
        <div class="tt-panel {{ $day===$today?'show':'' }}" id="tt-free-{{ $day }}">
            <div class="tt-no-class">
                <i class="bi bi-calendar-x" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
                {{ $sw ? 'Siku hii huna vipindi.' : 'No periods on this day.' }}
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @else
    <div class="td-cb text-center text-muted">
        <i class="bi bi-calendar3" style="font-size:2.5rem;opacity:.3"></i>
        <p class="mt-2">{{ $sw ? 'Ratiba haijaanzishwa bado. Omba msimamizi auunde.' : 'No timetable set yet. Ask admin to create one.' }}</p>
    </div>
    @endif
</div>

{{-- ═══ CHARTS + DIVISION ═════════════════════════════════════════════ --}}
<div class="td-row td-r73">

    {{-- Stream averages chart --}}
    <div class="td-c">
        <div class="td-ch">
            <h5 class="td-ct">
                <i class="bi bi-bar-chart-fill" style="color:#2563eb"></i>
                {{ $sw ? 'Wastani wa Madarasa' : 'Class Averages' }}
                @if($latestExam)<span class="td-badge td-b-bl ms-2" style="font-weight:500">{{ $latestExam->local_name }}</span>@endif
            </h5>
        </div>
        <div class="td-cb">
            @if(count($streamChartLabels))
            <div class="td-chart"><canvas id="streamChart"></canvas></div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-bar-chart" style="font-size:2rem;opacity:.3"></i>
                <p class="mt-2 small">{{ $sw ? 'Bado hakuna data.' : 'No data yet.' }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Division distribution --}}
    <div class="td-c">
        <div class="td-ch">
            <h5 class="td-ct">
                <i class="bi bi-pie-chart-fill" style="color:#7c3aed"></i>
                {{ $sw ? 'Mgawanyo wa Divisheni' : 'Division Distribution' }}
            </h5>
        </div>
        <div class="td-cb">
            @php $totalDiv = array_sum($divCounts); @endphp
            @if($totalDiv > 0)
            <div style="height:160px;position:relative"><canvas id="divChart"></canvas></div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px">
                @foreach(['I'=>'#22c55e','II'=>'#3b82f6','III'=>'#06b6d4','IV'=>'#f59e0b','0'=>'#ef4444'] as $d=>$col)
                @if($divCounts[$d] ?? 0)
                <div style="font-size:11px;font-weight:700;display:flex;align-items:center;gap:4px">
                    <span style="width:10px;height:10px;border-radius:50%;background:{{ $col }};display:inline-block"></span>
                    Div {{ $d }}: {{ $divCounts[$d] }}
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

{{-- ═══ STREAM PERFORMANCE CARDS ══════════════════════════════════════ --}}
@if(count($streamStats) > 0 && collect($streamStats)->filter(fn($s) => ($s['total_students']??0) > 0)->count())
<div class="td-c">
    <div class="td-ch">
        <h5 class="td-ct">
            <i class="bi bi-speedometer2" style="color:#0891b2"></i>
            {{ $sw ? 'Matokeo ya Madarasa Yangu' : 'My Class Results' }}
        </h5>
        <a href="{{ route('teacher.performance') }}" class="td-btn td-btn-ol td-btn-sm">
            {{ $sw ? 'Uchambuzi Kamili' : 'Full Analysis' }} →
        </a>
    </div>
    <div class="td-cb">
        <div class="td-row td-r3" style="gap:12px">
            @foreach(array_keys($streamStats) as $sid)
            @php
                $stats  = $streamStats[$sid];
                $stream = \App\Models\Stream::with('schoolClass')->find($sid);
                if(!$stream || !($stats['total_students']??0)) continue;
                $passed    = ($stats['divisions']['I']??0)+($stats['divisions']['II']??0)+($stats['divisions']['III']??0)+($stats['divisions']['IV']??0);
                $passRate  = $stats['total_students']>0 ? round($passed/$stats['total_students']*100) : 0;
                $passColor = $passRate >= 80 ? '#22c55e' : ($passRate >= 60 ? '#f59e0b' : '#ef4444');
            @endphp
            <div class="sp-card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <span style="font-size:14px;font-weight:800">{{ $stream->full_name }}</span>
                    @if($stream->combination)<span class="td-badge td-b-te" style="font-size:10px">{{ strtoupper($stream->combination) }}</span>@endif
                </div>
                <div class="sp-stats">
                    <div class="sp-stat">
                        <span class="sp-sv">{{ number_format($stats['avg_marks']??0,1) }}%</span>
                        <span class="sp-sl">{{ $sw ? 'Wastani' : 'Avg' }}</span>
                    </div>
                    <div class="sp-stat">
                        <span class="sp-sv" style="color:#16a34a">{{ number_format($stats['highest']??0,1) }}</span>
                        <span class="sp-sl">{{ $sw ? 'Juu' : 'High' }}</span>
                    </div>
                    <div class="sp-stat">
                        <span class="sp-sv" style="color:#dc2626">{{ number_format($stats['lowest']??0,1) }}</span>
                        <span class="sp-sl">{{ $sw ? 'Chini' : 'Low' }}</span>
                    </div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px">
                        <span style="color:#475569">{{ $sw ? 'Waliofaulu' : 'Pass Rate' }}</span>
                        <span style="color:{{ $passColor }}">{{ $passRate }}%</span>
                    </div>
                    <div class="td-prog">
                        <div class="td-prog-f" style="width:{{ $passRate }}%;background:{{ $passColor }}"></div>
                    </div>
                </div>
                <div style="display:flex;gap:4px;flex-wrap:wrap;margin-top:8px">
                    @foreach(['I','II','III','IV','0'] as $d)
                    @if($stats['divisions'][$d]??0)
                    <span class="div-badge div-{{ $d }}">{{ $d }}: {{ $stats['divisions'][$d] }}</span>
                    @endif
                    @endforeach
                </div>
                @if($latestExam)
                <a href="{{ route('teacher.results.stream', [$sid, $latestExam->id]) }}"
                   class="td-btn td-btn-ol td-btn-sm w-100 mt-2" style="justify-content:center">
                    <i class="bi bi-eye me-1"></i>{{ $sw ? 'Orodha' : 'Rankings' }}
                </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ═══ MY SUBJECTS + TOP PERFORMERS ══════════════════════════════════ --}}
<div class="td-row td-r73">

    {{-- My Subjects --}}
    <div class="td-c">
        <div class="td-ch">
            <h5 class="td-ct">
                <i class="bi bi-book-fill" style="color:#d97706"></i>
                {{ $sw ? 'Masomo Yangu' : 'My Subjects' }}
            </h5>
            <span class="td-badge td-b-or">{{ collect($assignmentsArr)->count() }}</span>
        </div>
        <div class="td-cb" style="padding:12px">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:8px">
                @php
                    $subjList = collect($assignmentsArr)->map(fn($a) => (object)(array)$a)
                        ->unique(fn($a) => ($a->stream_id ?? 0).'-'.($a->subject_id ?? 0));
                @endphp
                @forelse($subjList as $a)
                @php
                    $lt = $a->level_type ?? 'o_level';
                    $bg = $lt==='a_level' ? '#ede9fe' : '#dbeafe';
                    $co = $lt==='a_level' ? '#5b21b6' : '#1e40af';
                    $em = $lt==='a_level' ? '📗' : '📘';
                @endphp
                <div class="sc-card">
                    <div class="sc-icon" style="background:{{ $bg }};color:{{ $co }}">{{ $em }}</div>
                    <div>
                        <div class="sc-name">{{ $sw ? ($a->subject_name_sw ?? '') : ($a->subject_name ?? '') }}</div>
                        <div class="sc-meta">
                            {{ $a->class_name ?? '' }} {{ $a->stream_name ?? '' }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-3 small" style="grid-column:1/-1">
                    {{ $sw ? 'Hujapangiwa masomo bado.' : 'No subjects assigned yet.' }}
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Top Performers + Recent Students --}}
    <div style="display:flex;flex-direction:column;gap:16px">

        {{-- Top Performers --}}
        <div class="td-c">
            <div class="td-ch">
                <h5 class="td-ct">
                    <i class="bi bi-trophy-fill" style="color:#f59e0b"></i>
                    {{ $sw ? 'Wanafunzi Bora 5' : 'Top 5 Performers' }}
                </h5>
            </div>
            <div class="td-cb0">
                @forelse($topPerformers as $tp)
                <div class="tp-row">
                    <div class="tp-num {{ $tp->position===1?'tp-g':($tp->position===2?'tp-s':($tp->position===3?'tp-b':'tp-o')) }}"
                         style="background:{{ $tp->position===1?'#fef3c7':($tp->position===2?'#f1f5f9':($tp->position===3?'#fde8d8':'#f8fafc')) }}">
                        {{ $tp->position<=3?['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$tp->position]:$tp->position }}
                    </div>
                    <div style="flex:1;font-size:12px;font-weight:600">{{ $tp->student->full_name }}</div>
                    <div style="font-size:12px;font-weight:700;color:#2563eb">{{ number_format($tp->average_marks,1) }}%</div>
                    <span class="div-badge div-{{ $tp->division }}" style="padding:1px 6px">{{ $tp->division }}</span>
                </div>
                @empty
                <div class="text-center text-muted py-3 small">{{ $sw ? 'Bado hakuna matokeo.' : 'No results yet.' }}</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Students --}}
        <div class="td-c" style="flex:1">
            <div class="td-ch">
                <h5 class="td-ct">
                    <i class="bi bi-people-fill" style="color:#2563eb"></i>
                    {{ $sw ? 'Wanafunzi Wangu' : 'My Students' }}
                </h5>
                <a href="{{ route('teacher.students') }}" class="td-btn td-btn-ol td-btn-sm">
                    {{ $sw ? 'Wote' : 'All' }} →
                </a>
            </div>
            <div class="td-cb0">
                @forelse($recentStudents->take(5) as $s)
                <div style="display:flex;align-items:center;gap:10px;padding:9px 14px;border-bottom:1px solid #f1f5f9">
                    <div style="width:30px;height:30px;border-radius:50%;background:{{ $s->gender==='female'?'#be185d':'#1e40af' }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex-shrink:0">
                        {{ strtoupper(substr($s->first_name,0,1)) }}
                    </div>
                    <div style="flex:1">
                        <div style="font-size:12px;font-weight:700">{{ $s->full_name }}</div>
                        <div style="font-size:10px;color:#64748b">{{ $s->stream?->full_name ?? '—' }}</div>
                    </div>
                    <code style="font-size:10px;background:#f1f5f9;padding:1px 6px;border-radius:4px">{{ $s->admission_number }}</code>
                </div>
                @empty
                <div class="text-center py-3 text-muted small">{{ $sw ? 'Hakuna wanafunzi.' : 'No students.' }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ═══ NOTICES ════════════════════════════════════════════════════════ --}}
@if($notices->count())
<div class="td-c">
    <div class="td-ch">
        <h5 class="td-ct">
            <i class="bi bi-megaphone-fill" style="color:#d97706"></i>
            {{ $sw ? 'Matangazo ya Shule' : 'School Announcements' }}
        </h5>
    </div>
    <div class="td-cb">
        <div class="td-row td-r3">
            @foreach($notices as $n)
            <div style="border:1px solid #e2e8f0;border-radius:10px;padding:14px;border-left:3px solid #2563eb">
                <div style="font-size:13px;font-weight:700;margin-bottom:4px">{{ $n->title }}</div>
                <div style="font-size:12px;color:#64748b;margin-bottom:8px">{{ Str::limit($n->content,80) }}</div>
                <div style="font-size:11px;color:#94a3b8"><i class="bi bi-clock me-1"></i>{{ $n->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

</div>{{-- td-wrap --}}
@endsection

@push('scripts')
<script>
function ttShowDay(day) {
    document.querySelectorAll('.tt-panel').forEach(p => p.classList.remove('show'));
    document.querySelectorAll('.tt-day-tab').forEach(t => t.classList.remove('active'));
    const p = document.getElementById('tt-' + day);
    if (p) p.classList.add('show');
    document.querySelectorAll('.tt-day-tab').forEach(t => {
        if (t.onclick?.toString().includes("'" + day + "'")) t.classList.add('active');
    });
}

// Filter subjects by stream
document.getElementById('qStream')?.addEventListener('change', function() {
    const sid = this.value;
    document.querySelectorAll('#qSubject option[data-stream]').forEach(o => {
        o.style.display = (!sid || o.dataset.stream == sid) ? '' : 'none';
    });
    document.getElementById('qSubject').value = '';
});

@if(count($streamChartLabels))
(function(){
    const ctx = document.getElementById('streamChart');
    if (!ctx) return;
    const avgs = {!! json_encode($streamChartAvgs) !!};
    const cols = avgs.map(v => v>=65?'#22c55e':v>=45?'#3b82f6':v>=30?'#f59e0b':'#ef4444');
    new Chart(ctx, {
        type: 'bar',
        data: { labels:{!! json_encode($streamChartLabels) !!}, datasets:[{ data:avgs, backgroundColor:cols, borderRadius:6 }] },
        options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}},
            scales:{ y:{min:0,max:100,ticks:{callback:v=>v+'%',font:{size:10}},grid:{color:'rgba(0,0,0,.04)'}}, x:{ticks:{font:{size:10}}} } }
    });
})();
@endif

@if(array_sum($divCounts) > 0)
(function(){
    const ctx = document.getElementById('divChart');
    if (!ctx) return;
    const divs = @json($divCounts);
    new Chart(ctx, {
        type: 'doughnut',
        data: { labels:Object.keys(divs).map(d=>'Div '+d), datasets:[{data:Object.values(divs),backgroundColor:['#22c55e','#3b82f6','#06b6d4','#f59e0b','#ef4444'],borderWidth:3,borderColor:'#fff'}] },
        options: { responsive:true, maintainAspectRatio:false, cutout:'65%', plugins:{legend:{display:false}} }
    });
})();
@endif
</script>
@endpush