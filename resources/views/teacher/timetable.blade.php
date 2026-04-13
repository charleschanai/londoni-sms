@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ratiba Yangu' : 'My Timetable')
@section('page-title', app()->getLocale() === 'sw' ? 'Ratiba Yangu ya Kufundisha' : 'My Teaching Timetable')

@push('styles')
<style>
.tt-grid{display:grid;grid-template-columns:100px repeat(5,1fr);border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.tt-hdr{background:#064e3b;color:#fff;padding:10px 8px;text-align:center;font-size:12px;font-weight:700}
.tt-hdr-today{background:#15803d}
.tt-time{background:#f8fafc;padding:10px 8px;text-align:center;font-size:11px;font-weight:700;color:#475569;font-family:monospace;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;min-height:80px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.tt-cell{border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;padding:6px;min-height:80px;background:#fff}
.tt-cell.today-col{background:#f0fdf4}
.tt-period{height:100%;border-radius:8px;padding:8px;background:linear-gradient(135deg,#dcfce7,#f0fdf4);border:1px solid #86efac;font-size:11px;display:flex;flex-direction:column;gap:3px}
.tt-period.now{background:linear-gradient(135deg,#dbeafe,#eff6ff);border-color:#93c5fd}
.tt-period.done{opacity:.5}
.tt-p-sub{font-size:12px;font-weight:800;color:#166534}
.tt-p-sub.now{color:#1e40af}
.tt-p-cls{font-size:10px;color:#16a34a;font-weight:600}
.tt-p-room{font-size:9px;color:#64748b}
.tt-p-now{display:inline-block;background:#2563eb;color:#fff;font-size:9px;font-weight:800;padding:2px 6px;border-radius:6px;margin-top:2px}
.tt-free{display:flex;align-items:center;justify-content:center;height:100%;color:#e2e8f0;font-size:20px}
.tt-break{background:#fffbeb!important}
.tt-lunch{background:#fefce8!important}
.break-lbl{font-size:9px;color:#92400e;font-weight:700;text-align:center;padding:4px}
.day-free-col{background:#fafafa!important;opacity:.6}
@media(max-width:900px){.tt-grid{grid-template-columns:70px repeat(5,1fr)}.tt-p-sub{font-size:10px}.tt-p-cls{display:none}}
</style>
@endpush

@section('content')
@php
$sw     = app()->getLocale() === 'sw';
$today  = now()->format('l');
$nowMin = (int)now()->format('H')*60+(int)now()->format('i');
$days   = \App\Models\Timetable::orderedDays();
$daysSw = \App\Models\Timetable::daySwahili();
$slots  = \App\Models\Timetable::periodSlots();

// Which days have periods?
$activeDays = collect($days)->filter(fn($d) => isset($timetable[$d]))->values();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <span class="lsms-badge lsms-badge-green">
            <i class="bi bi-calendar-check-fill me-1"></i>
            {{ $periodCount }} {{ $sw ? 'vipindi kwa wiki' : 'periods/week' }}
        </span>
        <span class="lsms-badge lsms-badge-blue">
            {{ $activeDays->count() }}/5 {{ $sw ? 'siku za kufundisha' : 'teaching days' }}
        </span>
        @if($activeDays->count() < 5)
        <span style="font-size:11px;color:#64748b">
            <i class="bi bi-info-circle me-1"></i>
            {{ $sw ? 'Siku zisizo na rangi huna kipindi.' : 'Greyed days have no classes.' }}
        </span>
        @endif
    </div>
    <button onclick="window.print()" class="btn-lsms-outline">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha' : 'Print' }}
    </button>
</div>

@if($periodCount > 0)

{{-- FULL GRID --}}
<div class="lsms-card mb-4" style="overflow-x:auto">
    <div class="lsms-card-body p-0" style="padding:16px !important">
        <div class="tt-grid">
            {{-- Header --}}
            <div class="tt-hdr">{{ $sw ? 'Wakati' : 'Time' }}</div>
            @foreach($days as $day)
            @php $hasPeriods = isset($timetable[$day]); @endphp
            <div class="tt-hdr {{ $day===$today ? 'tt-hdr-today' : '' }}" style="{{ !$hasPeriods ? 'opacity:.5' : '' }}">
                {{ $sw ? ($daysSw[$day]??$day) : $day }}
                @if($day===$today)<span style="display:block;font-size:9px;opacity:.75">{{ $sw?'Leo':'Today' }}</span>@endif
                @if(!$hasPeriods)<span style="display:block;font-size:9px;opacity:.6">{{ $sw?'(Huru)':'(Free)' }}</span>@endif
            </div>
            @endforeach

            {{-- Slot rows --}}
            @foreach($slots as $si => $slot)
            {{-- Tea break before period index 3 (11:00) --}}
            @if($si === 3)
            <div class="tt-time tt-break"><span class="break-lbl"><i class="bi bi-cup-hot"></i><br>{{ $sw?'Chai':'Break' }}<br>10:30–11:00</span></div>
            @foreach($days as $day)
            <div class="tt-cell tt-break {{ $day===$today?'today-col':'' }}">
                <div class="break-lbl">{{ $sw?'Mapumziko ya Chai':'Tea Break' }}</div>
            </div>
            @endforeach
            @endif
            {{-- Lunch break before period index 5 (14:00) --}}
            @if($si === 5)
            <div class="tt-time tt-lunch"><span class="break-lbl"><i class="bi bi-egg-fried"></i><br>{{ $sw?'Chakula':'Lunch' }}<br>13:00–14:00</span></div>
            @foreach($days as $day)
            <div class="tt-cell tt-lunch {{ $day===$today?'today-col':'' }}">
                <div class="break-lbl">{{ $sw?'Mapumziko ya Chakula':'Lunch Break' }}</div>
            </div>
            @endforeach
            @endif

            {{-- Time label --}}
            <div class="tt-time">
                <span style="font-weight:800;font-size:12px">{{ $slot['start'] }}</span>
                <span style="font-size:9px;margin-top:3px;color:#94a3b8">{{ $slot['end'] }}</span>
            </div>

            {{-- Day cells --}}
            @foreach($days as $day)
            @php
                $hasPeriods = isset($timetable[$day]);
                $period = collect($timetable[$day] ?? [])->firstWhere('start', $slot['start']);
                [$sh,$sm] = explode(':',$slot['start']);
                [$eh,$em] = explode(':',$slot['end']);
                $sMin = intval($sh)*60+intval($sm);
                $eMin = intval($eh)*60+intval($em);
                $isNow  = $day===$today && $nowMin>=$sMin && $nowMin<$eMin;
                $isDone = $day===$today && $nowMin>=$eMin;
            @endphp
            <div class="tt-cell {{ $day===$today?'today-col':'' }} {{ !$hasPeriods?'day-free-col':'' }}">
                @if($period)
                <div class="tt-period {{ $isNow?'now':($isDone?'done':'') }}">
                    <div class="tt-p-sub {{ $isNow?'now':'' }}">
                        {{ $period['subject'] }}
                    </div>
                    <div class="tt-p-cls">
                        <i class="bi bi-diagram-3 me-1"></i>{{ $period['class'] }}
                    </div>
                    @if(!empty($period['room']))
                    <div class="tt-p-room"><i class="bi bi-geo-alt me-1"></i>{{ $period['room'] }}</div>
                    @endif
                    @if($isNow)<span class="tt-p-now">{{ $sw?'Sasa':'NOW' }}</span>@endif
                </div>
                @else
                <div class="tt-free">{{ $hasPeriods ? '' : '' }}</div>
                @endif
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>

{{-- WEEKLY SUMMARY CARDS --}}
<div class="row g-3 mb-4">
    @foreach($days as $day)
    @php $dp = collect($timetable[$day] ?? [])->count(); $isToday = $day===$today; @endphp
    <div class="col">
        <div style="text-align:center;background:{{ $dp>0?'#f0fdf4':'#f8fafc' }};border-radius:10px;padding:12px 8px;border:2px solid {{ $isToday?'#16a34a':($dp>0?'#bbf7d0':'#e2e8f0') }}">
            <div style="font-size:22px;font-weight:800;color:{{ $dp>0?'#16a34a':'#94a3b8' }}">{{ $dp }}</div>
            <div style="font-size:10px;color:#64748b;font-weight:600">{{ $sw?($daysSw[$day]??$day):substr($day,0,3) }}</div>
            @if($isToday)<div style="font-size:9px;background:#16a34a;color:#fff;border-radius:4px;padding:1px 6px;margin-top:4px;display:inline-block">{{ $sw?'Leo':'Today' }}</div>@endif
        </div>
    </div>
    @endforeach
</div>

{{-- SUBJECT-WISE BREAKDOWN --}}
@php
    $allPeriods = collect($timetable)->flatten(1);
    $bySubject  = $allPeriods->groupBy('subject');
@endphp
@if($bySubject->count())
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-book-fill me-2" style="color:#d97706"></i>
            {{ $sw ? 'Muhtasari wa Vipindi kwa Somo' : 'Periods Breakdown by Subject' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        @foreach($bySubject as $subject => $periods)
        <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid #f1f5f9">
            <div style="width:38px;height:38px;border-radius:10px;background:#dcfce7;color:#166534;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                <i class="bi bi-book-fill"></i>
            </div>
            <div style="flex:1">
                <div style="font-size:13px;font-weight:700">{{ $subject }}</div>
                <div style="font-size:11px;color:#64748b">
                    @foreach($periods->groupBy('class') as $cls => $clsPeriods)
                    <span class="lsms-badge lsms-badge-blue me-1" style="font-size:10px">{{ $cls }}</span>
                    @endforeach
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-size:18px;font-weight:800;color:#16a34a">{{ $periods->count() }}</div>
                <div style="font-size:10px;color:#64748b">{{ $sw ? 'vipindi/wiki' : 'periods/week' }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@else
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-calendar3" style="font-size:3rem;opacity:.3"></i>
        <h5 class="mt-3">{{ $sw ? 'Ratiba Haijaanzishwa' : 'No Timetable Yet' }}</h5>
        <p>{{ $sw ? 'Omba msimamizi auunde ratiba yako ya vipindi.' : 'Ask the admin to create your timetable.' }}</p>
    </div>
</div>
@endif
@endsection