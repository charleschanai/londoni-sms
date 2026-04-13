@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ratiba za Walimu' : 'Teacher Schedules')
@section('page-title', app()->getLocale() === 'sw' ? 'Ratiba za Walimu' : 'Teacher Schedules')

@push('styles')
<style>
.tv-grid{display:grid;grid-template-columns:90px repeat(5,1fr);border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.tv-header{background:#064e3b;color:#fff;padding:10px 8px;text-align:center;font-size:12px;font-weight:700}
.tv-time{background:#f8fafc;padding:10px 6px;text-align:center;font-size:10px;font-weight:700;color:#475569;font-family:monospace;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;min-height:70px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.tv-cell{border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;padding:6px;min-height:70px;background:#fff}
.tv-period{height:100%;border-radius:8px;padding:8px;background:linear-gradient(135deg,#dcfce7,#f0fdf4);border:1px solid #86efac;font-size:11px}
.tv-subj{font-size:12px;font-weight:800;color:#166534;margin-bottom:2px}
.tv-class{font-size:10px;color:#16a34a;font-weight:600}
.tv-time-lbl{font-size:9px;color:#166534;margin-top:2px}
.tv-free{display:flex;align-items:center;justify-content:center;height:100%;color:#e2e8f0;font-size:11px;font-style:italic}
</style>
@endpush

@section('content')
@php $sw = app()->getLocale() === 'sw'; $today = now()->format('l'); $daysSw = \App\Models\Timetable::daySwahili(); $slots = \App\Models\Timetable::periodSlots(); @endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('admin.timetable.index') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
    <button onclick="window.print()" class="btn-lsms-outline">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha' : 'Print' }}
    </button>
</div>

{{-- Teacher selector --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body" style="padding:14px 18px">
        <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
            <label style="font-size:13px;font-weight:700;color:#475569">
                <i class="bi bi-person-workspace me-1" style="color:#16a34a"></i>
                {{ $sw ? 'Chagua Mwalimu:' : 'Select Teacher:' }}
            </label>
            <select name="teacher_id" class="form-select-lsms" style="max-width:280px" onchange="this.form.submit()">
                @foreach($teachers as $t)
                <option value="{{ $t->id }}" {{ $t->id == $selectedTeacherId ? 'selected' : '' }}>
                    {{ $t->name }}
                </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if($selectedTeacherId)
@php
    $teacher = $teachers->firstWhere('id', $selectedTeacherId);
    $totalPeriods = collect($timetable)->flatten()->count();
@endphp

<div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
    <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#064e3b,#047857);color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800">
        {{ strtoupper(substr($teacher?->name ?? 'T', 0, 1)) }}
    </div>
    <div>
        <div style="font-size:16px;font-weight:800">{{ $teacher?->name }}</div>
        <div style="font-size:12px;color:#64748b">
            {{ $totalPeriods }} {{ $sw ? 'vipindi kwa wiki' : 'periods per week' }}
        </div>
    </div>
</div>

@if($totalPeriods > 0)
{{-- Teacher's timetable grid --}}
<div class="lsms-card" style="overflow-x:auto">
    <div class="lsms-card-body p-0" style="padding:16px !important">
        <div class="tv-grid">
            <div class="tv-header">{{ $sw ? 'Wakati' : 'Time' }}</div>
            @foreach(\App\Models\Timetable::orderedDays() as $day)
            <div class="tv-header" style="{{ $day===$today ? 'background:#15803d' : '' }}">
                {{ $sw ? ($daysSw[$day]??$day) : $day }}
                @if($day===$today)<span style="display:block;font-size:9px;opacity:.75">{{ $sw?'Leo':'Today' }}</span>@endif
            </div>
            @endforeach

            @foreach($slots as $si => $slot)
            {{-- Break rows --}}
            @if($si === 3)
            @foreach(range(0,5) as $bi)
            <div style="{{ $bi===0 ? 'background:#fffbeb;padding:6px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;font-size:9px;color:#92400e;display:flex;align-items:center;justify-content:center;gap:4px' : 'background:#fffbeb;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;' }}">
                @if($bi===0)<i class="bi bi-cup-hot"></i><span>{{ $sw?'Chai':'Break' }}</span>@endif
            </div>
            @endforeach
            @endif
            @if($si === 5)
            @foreach(range(0,5) as $bi)
            <div style="{{ $bi===0 ? 'background:#fefce8;padding:6px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;font-size:9px;color:#713f12;display:flex;align-items:center;justify-content:center;gap:4px' : 'background:#fefce8;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;' }}">
                @if($bi===0)<i class="bi bi-egg-fried"></i><span>{{ $sw?'Chakula':'Lunch' }}</span>@endif
            </div>
            @endforeach
            @endif

            <div class="tv-time">
                <span style="font-weight:800">{{ $slot['start'] }}</span>
                <span style="font-size:9px;margin-top:2px">{{ $slot['end'] }}</span>
            </div>

            @foreach(\App\Models\Timetable::orderedDays() as $day)
            @php
                $period = collect($timetable[$day] ?? [])->firstWhere('start_time', $slot['start'].':00');
            @endphp
            <div class="tv-cell">
                @if($period)
                <div class="tv-period">
                    <div class="tv-subj">{{ $sw ? $period->subject->name_sw : $period->subject->name }}</div>
                    <div class="tv-class">
                        <i class="bi bi-diagram-3 me-1"></i>{{ $period->stream?->full_name ?? '—' }}
                    </div>
                    @if($period->room)
                    <div class="tv-time-lbl"><i class="bi bi-geo-alt me-1"></i>{{ $period->room }}</div>
                    @endif
                </div>
                @else
                <div class="tv-free">{{ $sw ? 'Huru' : 'Free' }}</div>
                @endif
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>

{{-- Weekly summary --}}
<div class="row g-3 mt-2">
    @foreach(\App\Models\Timetable::orderedDays() as $day)
    @php $dp = collect($timetable[$day] ?? [])->count(); @endphp
    <div class="col">
        <div style="text-align:center;background:{{ $dp>0?'#f0fdf4':'#f8fafc' }};border-radius:10px;padding:12px;border:1px solid {{ $dp>0?'#bbf7d0':'#e2e8f0' }}">
            <div style="font-size:18px;font-weight:800;color:{{ $dp>0?'#16a34a':'#94a3b8' }}">{{ $dp }}</div>
            <div style="font-size:10px;color:#64748b;font-weight:600">{{ $sw ? ($daysSw[$day]??$day) : substr($day,0,3) }}</div>
        </div>
    </div>
    @endforeach
</div>

@else
<div class="lsms-card mt-2">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-calendar3" style="font-size:3rem;opacity:.3"></i>
        <p class="mt-3">{{ $sw ? 'Mwalimu huyu hana vipindi vilivyopangwa bado.' : 'This teacher has no timetable periods yet.' }}</p>
    </div>
</div>
@endif
@endif
@endsection