@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ratiba ya Vipindi' : 'Timetable Management')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Ratiba ya Vipindi' : 'Timetable Management')

@push('styles')
<style>
.tt-grid{display:grid;grid-template-columns:80px repeat(5,1fr);gap:0;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.tt-header{background:#1e3a8a;color:#fff;padding:10px 8px;text-align:center;font-size:12px;font-weight:700;letter-spacing:.3px}
.tt-time-col{background:#f8fafc;padding:10px 8px;text-align:center;font-size:11px;font-weight:700;color:#475569;font-family:monospace;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:72px}
.tt-cell{border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;padding:6px;min-height:72px;background:#fff;transition:background .15s}
.tt-cell:hover{background:#f0f9ff}
.tt-cell:last-child{border-right:none}
.tt-period-card{height:100%;border-radius:8px;padding:8px;display:flex;flex-direction:column;justify-content:space-between;position:relative;font-size:11px}
.tt-period-card.o-level{background:linear-gradient(135deg,#dbeafe,#eff6ff);border:1px solid #93c5fd}
.tt-period-card.a-level{background:linear-gradient(135deg,#ede9fe,#f5f3ff);border:1px solid #c4b5fd}
.tt-period-subject{font-size:12px;font-weight:800;color:#1e293b;margin-bottom:3px;line-height:1.2}
.tt-period-teacher{font-size:10px;color:#475569}
.tt-period-room{font-size:10px;color:#94a3b8}
.tt-period-del{position:absolute;top:4px;right:4px;width:18px;height:18px;border-radius:50%;background:#fee2e2;color:#dc2626;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:9px;opacity:0;transition:opacity .15s}
.tt-period-card:hover .tt-period-del{opacity:1}
.tt-empty{display:flex;align-items:center;justify-content:center;height:100%;color:#cbd5e1;font-size:18px}
.tt-add-btn{display:flex;align-items:center;justify-content:center;height:100%;cursor:pointer;color:#cbd5e1;font-size:20px;transition:all .15s}
.tt-add-btn:hover{color:#2563eb;background:#eff6ff;border-radius:8px}
.day-col-today{background:#fafff4 !important}
.day-header-today{background:#15803d !important}
.break-row .tt-cell{background:#fffbeb;min-height:32px}
.break-row .tt-time-col{background:#fffbeb;min-height:32px;font-size:10px;color:#92400e}
.tt-legend{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.tt-legend-item{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600}
.tt-legend-dot{width:14px;height:14px;border-radius:4px}
@media(max-width:900px){.tt-grid{grid-template-columns:60px repeat(5,1fr)}.tt-period-subject{font-size:10px}.tt-period-teacher{display:none}}
</style>
@endpush

@section('content')
@php
$sw    = app()->getLocale() === 'sw';
$today = now()->format('l');
$daysSw = \App\Models\Timetable::daySwahili();
@endphp

{{-- Flash --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Header actions --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.timetable.overview') }}" class="btn-lsms-outline">
            <i class="bi bi-grid-3x3-gap-fill me-1"></i>{{ $sw ? 'Muhtasari Wote' : 'All Streams Overview' }}
        </a>
        <a href="{{ route('admin.timetable.teacher') }}" class="btn-lsms-outline">
            <i class="bi bi-person-workspace me-1"></i>{{ $sw ? 'Ratiba ya Walimu' : 'Teacher Schedules' }}
        </a>
    </div>
    @if($selectedStream)
    <a href="{{ route('admin.timetable.create', ['stream_id' => $selectedStream->id]) }}" class="btn-lsms-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>{{ $sw ? 'Ongeza Kipindi' : 'Add Period' }}
    </a>
    @endif
</div>

{{-- Stream selector --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body" style="padding:14px 18px">
        <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
            <label style="font-size:13px;font-weight:700;color:#475569;white-space:nowrap">
                <i class="bi bi-diagram-3-fill me-1" style="color:#2563eb"></i>
                {{ $sw ? 'Chagua Mkondo:' : 'Select Stream:' }}
            </label>
            <select name="stream_id" class="form-select-lsms" style="max-width:260px" onchange="this.form.submit()">
                @foreach($streams as $stream)
                <option value="{{ $stream->id }}" {{ $stream->id == $selectedStreamId ? 'selected' : '' }}>
                    {{ $stream->full_name }}
                    @if($stream->combination) ({{ strtoupper($stream->combination) }}) @endif
                </option>
                @endforeach
            </select>
            @if($selectedStream)
            <span class="lsms-badge lsms-badge-blue">
                {{ $selectedStream->schoolClass?->level_type === 'a_level' ? 'A-Level' : 'O-Level' }}
            </span>
            @php
                $totalPeriods = collect($timetable)->flatten()->count();
            @endphp
            <span class="lsms-badge lsms-badge-green">
                {{ $totalPeriods }} {{ $sw ? 'vipindi' : 'periods' }}
            </span>
            @endif
        </form>
    </div>
</div>

@if($selectedStream)

{{-- Legend --}}
<div class="tt-legend mb-3">
    <div class="tt-legend-item">
        <div class="tt-legend-dot" style="background:linear-gradient(135deg,#dbeafe,#eff6ff);border:1px solid #93c5fd"></div>
        <span>O-Level</span>
    </div>
    <div class="tt-legend-item">
        <div class="tt-legend-dot" style="background:linear-gradient(135deg,#ede9fe,#f5f3ff);border:1px solid #c4b5fd"></div>
        <span>A-Level</span>
    </div>
    <div class="tt-legend-item">
        <div class="tt-legend-dot" style="background:#fffbeb;border:1px solid #fde68a"></div>
        <span>{{ $sw ? 'Mapumziko' : 'Break' }}</span>
    </div>
    @if(collect($timetable)->flatten()->count() === 0)
    <span style="font-size:12px;color:#dc2626;font-weight:600">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ $sw ? 'Ratiba bado haijajazwa.' : 'No timetable set yet.' }}
    </span>
    @endif
</div>

{{-- TIMETABLE GRID --}}
<div class="lsms-card" style="overflow-x:auto">
    <div class="lsms-card-body p-0" style="padding:16px !important">
        <div class="tt-grid">
            {{-- Header row --}}
            <div class="tt-header" style="border-radius:0">{{ $sw ? 'Wakati' : 'Time' }}</div>
            @foreach($days as $day)
            <div class="tt-header {{ $day === $today ? 'day-header-today' : '' }}">
                {{ $sw ? ($daysSw[$day] ?? $day) : $day }}
                @if($day === $today)
                <span style="display:block;font-size:9px;opacity:.8;font-weight:500">{{ $sw ? 'Leo' : 'Today' }}</span>
                @endif
            </div>
            @endforeach

            {{-- Period rows --}}
            @foreach($slots as $si => $slot)
            {{-- Add break row before period 4 (11:00) --}}
            @if($si === 3)
            <div class="break-row" style="grid-column:1/-1;display:contents">
                <div class="tt-time-col break-row" style="background:#fffbeb;font-size:9px;color:#92400e;min-height:28px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0">
                    <i class="bi bi-cup-hot"></i><span>{{ $sw ? 'Chai' : 'Break' }}</span>
                </div>
                @foreach($days as $day)
                <div style="background:#fffbeb;min-height:28px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center">
                    <span style="font-size:10px;color:#92400e;font-weight:600">
                        10:30 – 11:00 &nbsp;{{ $sw ? 'Mapumziko ya Chai' : 'Tea Break' }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Add lunch break row before period 6 (14:00) --}}
            @if($si === 5)
            <div class="break-row" style="grid-column:1/-1;display:contents">
                <div class="tt-time-col break-row" style="background:#fefce8;font-size:9px;color:#713f12;min-height:28px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0">
                    <i class="bi bi-egg-fried"></i><span>{{ $sw ? 'Chakula' : 'Lunch' }}</span>
                </div>
                @foreach($days as $day)
                <div style="background:#fefce8;min-height:28px;border-bottom:1px solid #e2e8f0;border-right:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center">
                    <span style="font-size:10px;color:#713f12;font-weight:600">
                        13:00 – 14:00 &nbsp;{{ $sw ? 'Mapumziko ya Chakula' : 'Lunch Break' }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Time label --}}
            <div class="tt-time-col">
                <span style="font-size:11px;font-weight:800">{{ $slot['start'] }}</span>
                <span style="font-size:9px;margin-top:2px">{{ $slot['end'] }}</span>
            </div>

            {{-- Cells for each day --}}
            @foreach($days as $day)
            @php
                $isToday = $day === $today;
                $period  = collect($timetable[$day] ?? [])->firstWhere('start_time', $slot['start'].':00');
                $levelType = $selectedStream->schoolClass?->level_type ?? 'o_level';
            @endphp
            <div class="tt-cell {{ $isToday ? 'day-col-today' : '' }}">
                @if($period)
                {{-- Filled period --}}
                <div class="tt-period-card {{ $levelType }}">
                    <div>
                        <div class="tt-period-subject">
                            {{ app()->getLocale() === 'sw' ? $period->subject->name_sw : $period->subject->name }}
                        </div>
                        <div class="tt-period-teacher">
                            <i class="bi bi-person-fill me-1"></i>{{ $period->teacher->name ?? '—' }}
                        </div>
                        @if($period->room)
                        <div class="tt-period-room"><i class="bi bi-geo-alt me-1"></i>{{ $period->room }}</div>
                        @endif
                    </div>
                    {{-- Delete button --}}
                    <form method="POST" action="{{ route('admin.timetable.destroy', $period) }}"
                          onsubmit="return confirm('{{ $sw ? 'Futa kipindi hiki?' : 'Remove this period?' }}')">
                        @csrf @method('DELETE')
                        <button type="submit" class="tt-period-del" title="{{ $sw ? 'Futa' : 'Remove' }}">
                            <i class="bi bi-x"></i>
                        </button>
                    </form>
                </div>
                @else
                {{-- Empty cell - click to add --}}
                <a href="{{ route('admin.timetable.create', ['stream_id'=>$selectedStream->id,'day'=>$day,'start_time'=>$slot['start']]) }}"
                   class="tt-add-btn" title="{{ $sw ? 'Ongeza kipindi' : 'Add period' }}">
                    <i class="bi bi-plus-circle"></i>
                </a>
                @endif
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>

{{-- Summary stats --}}
@php
    $teacherSummary = collect($timetable)->flatten()
        ->groupBy(fn($p) => $p->teacher->name ?? 'Unknown')
        ->map->count();
    $subjectSummary = collect($timetable)->flatten()
        ->groupBy(fn($p) => app()->getLocale()==='sw' ? $p->subject->name_sw : $p->subject->name)
        ->map->count();
@endphp

@if($teacherSummary->count())
<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-person-workspace me-2" style="color:#2563eb"></i>
                    {{ $sw ? 'Vipindi kwa Mwalimu' : 'Periods per Teacher' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @foreach($teacherSummary->sortDesc() as $teacher => $count)
                <div style="display:flex;align-items:center;gap:12px;padding:10px 16px;border-bottom:1px solid #f1f5f9">
                    <div style="width:30px;height:30px;border-radius:50%;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800">
                        {{ strtoupper(substr($teacher,0,1)) }}
                    </div>
                    <span style="flex:1;font-size:13px;font-weight:600">{{ $teacher }}</span>
                    <span class="lsms-badge lsms-badge-blue">{{ $count }} {{ $sw ? 'vipindi/wiki' : 'periods/week' }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-book-fill me-2" style="color:#16a34a"></i>
                    {{ $sw ? 'Vipindi kwa Somo' : 'Periods per Subject' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @foreach($subjectSummary->sortDesc() as $subject => $count)
                <div style="display:flex;align-items:center;padding:10px 16px;border-bottom:1px solid #f1f5f9;gap:12px">
                    <span style="flex:1;font-size:13px;font-weight:600">{{ $subject }}</span>
                    <span class="lsms-badge lsms-badge-green">{{ $count }} {{ $sw ? 'vipindi/wiki' : 'periods/week' }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

@else
<div class="lsms-card mt-4">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-calendar3" style="font-size:3rem;opacity:.3"></i>
        <p class="mt-3">{{ $sw ? 'Chagua mkondo kutoka orodha hapo juu.' : 'Select a stream from the dropdown above.' }}</p>
    </div>
</div>
@endif

@endsection