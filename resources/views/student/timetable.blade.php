@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ratiba Yangu' : 'My Timetable')
@section('page-title', app()->getLocale() === 'sw' ? 'Ratiba ya Masomo' : 'Class Timetable')

@push('styles')
<style>
.st-grid{display:grid;grid-template-columns:100px repeat(5,1fr);border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.st-hdr{background:#1e3a8a;color:#fff;padding:10px 8px;text-align:center;font-size:12px;font-weight:700}
.st-hdr-today{background:#16a34a}
.st-time{background:#f8fafc;padding:10px 8px;text-align:center;font-size:11px;font-weight:700;color:#475569;font-family:monospace;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;min-height:80px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.st-cell{border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;padding:6px;min-height:80px;background:#fff}
.st-cell.today-col{background:#eff6ff}
.st-period{height:100%;border-radius:8px;padding:8px;background:linear-gradient(135deg,#dbeafe,#eff6ff);border:1px solid #93c5fd;font-size:11px;display:flex;flex-direction:column;gap:3px}
.st-period.now{background:linear-gradient(135deg,#dcfce7,#f0fdf4);border-color:#86efac}
.st-period.done{opacity:.5}
.st-p-sub{font-size:12px;font-weight:800;color:#1e40af}
.st-p-sub.now{color:#166534}
.st-p-tcr{font-size:10px;color:#475569}
.st-p-room{font-size:9px;color:#94a3b8}
.st-p-now{display:inline-block;background:#16a34a;color:#fff;font-size:9px;font-weight:800;padding:2px 6px;border-radius:6px;margin-top:2px}
.st-free{display:flex;align-items:center;justify-content:center;height:100%;color:#e2e8f0;font-size:18px}
@media(max-width:900px){.st-grid{grid-template-columns:70px repeat(5,1fr)}.st-p-tcr{display:none}}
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
$totalPeriods = collect($timetable)->flatten(1)->count();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <span class="lsms-badge lsms-badge-blue">
            <i class="bi bi-calendar3 me-1"></i>
            {{ $student->stream?->full_name ?? '—' }}
        </span>
        <span class="lsms-badge lsms-badge-green">
            {{ $totalPeriods }} {{ $sw ? 'vipindi kwa wiki' : 'periods per week' }}
        </span>
        <span class="lsms-badge" style="background:#fef3c7;color:#92400e">
            {{ $sw ? 'Leo:' : 'Today:' }} {{ $sw ? ($daysSw[$today]??$today) : $today }}
        </span>
    </div>
    <button onclick="window.print()" class="btn-lsms-outline">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha' : 'Print' }}
    </button>
</div>

@if($totalPeriods > 0)
<div class="lsms-card mb-4" style="overflow-x:auto">
    <div class="lsms-card-body p-0" style="padding:16px !important">
        <div class="st-grid">
            <div class="st-hdr">{{ $sw ? 'Wakati' : 'Time' }}</div>
            @foreach($days as $day)
            <div class="st-hdr {{ $day===$today ? 'st-hdr-today' : '' }}">
                {{ $sw ? ($daysSw[$day]??$day) : $day }}
                @if($day===$today)<span style="display:block;font-size:9px;opacity:.75">{{ $sw?'Leo':'Today' }}</span>@endif
            </div>
            @endforeach

            @foreach($slots as $si => $slot)
            @if($si===3)
            <div class="st-time" style="background:#fffbeb"><span style="font-size:9px;color:#92400e;font-weight:700;text-align:center"><i class="bi bi-cup-hot"></i><br>{{ $sw?'Chai':'Break' }}<br>10:30–11:00</span></div>
            @foreach($days as $day)<div class="st-cell {{ $day===$today?'today-col':'' }}" style="background:#fffbeb"><div style="font-size:9px;color:#92400e;text-align:center;padding:6px;font-weight:700">{{ $sw?'Mapumziko ya Chai':'Tea Break' }}</div></div>@endforeach
            @endif
            @if($si===5)
            <div class="st-time" style="background:#fefce8"><span style="font-size:9px;color:#713f12;font-weight:700;text-align:center"><i class="bi bi-egg-fried"></i><br>{{ $sw?'Chakula':'Lunch' }}<br>13:00–14:00</span></div>
            @foreach($days as $day)<div class="st-cell {{ $day===$today?'today-col':'' }}" style="background:#fefce8"><div style="font-size:9px;color:#713f12;text-align:center;padding:6px;font-weight:700">{{ $sw?'Mapumziko ya Chakula':'Lunch Break' }}</div></div>@endforeach
            @endif

            <div class="st-time">
                <span style="font-weight:800;font-size:12px">{{ $slot['start'] }}</span>
                <span style="font-size:9px;margin-top:2px;color:#94a3b8">{{ $slot['end'] }}</span>
            </div>
            @foreach($days as $day)
            @php
                $p = collect($timetable[$day]??[])->firstWhere('start',$slot['start']);
                [$sh,$sm]=explode(':',$slot['start']);[$eh,$em]=explode(':',$slot['end']);
                $sMin=intval($sh)*60+intval($sm);$eMin=intval($eh)*60+intval($em);
                $isNow=$day===$today&&$nowMin>=$sMin&&$nowMin<$eMin;
                $isDone=$day===$today&&$nowMin>=$eMin;
            @endphp
            <div class="st-cell {{ $day===$today?'today-col':'' }}">
                @if($p)
                <div class="st-period {{ $isNow?'now':($isDone?'done':'') }}">
                    <div class="st-p-sub {{ $isNow?'now':'' }}">{{ $p['subject'] }}</div>
                    <div class="st-p-tcr"><i class="bi bi-person me-1"></i>{{ $p['teacher'] }}</div>
                    @if(!empty($p['room']))<div class="st-p-room"><i class="bi bi-geo-alt me-1"></i>{{ $p['room'] }}</div>@endif
                    @if($isNow)<span class="st-p-now">{{ $sw?'Sasa':'NOW' }}</span>@endif
                </div>
                @else
                <div class="st-free">—</div>
                @endif
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>

{{-- Weekly stats --}}
<div class="row g-3">
    @foreach($days as $day)
    @php $dp = collect($timetable[$day]??[])->count(); @endphp
    <div class="col">
        <div style="text-align:center;background:{{ $dp>0?'#eff6ff':'#f8fafc' }};border-radius:10px;padding:12px 6px;border:2px solid {{ $day===$today?'#2563eb':($dp>0?'#bfdbfe':'#e2e8f0') }}">
            <div style="font-size:20px;font-weight:800;color:{{ $dp>0?'#2563eb':'#94a3b8' }}">{{ $dp }}</div>
            <div style="font-size:10px;color:#64748b;font-weight:600">{{ $sw?($daysSw[$day]??$day):substr($day,0,3) }}</div>
            @if($day===$today)<div style="font-size:9px;background:#2563eb;color:#fff;border-radius:4px;padding:1px 6px;margin-top:4px;display:inline-block">{{ $sw?'Leo':'Today' }}</div>@endif
        </div>
    </div>
    @endforeach
</div>
@else
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-calendar3" style="font-size:3rem;opacity:.3"></i>
        <h5 class="mt-3">{{ $sw ? 'Ratiba Haijaanzishwa' : 'No Timetable Yet' }}</h5>
        <p>{{ $sw ? 'Ratiba bado haijaundwa na msimamizi.' : 'Timetable has not been created by admin yet.' }}</p>
    </div>
</div>
@endif
@endsection