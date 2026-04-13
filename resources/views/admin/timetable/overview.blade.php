@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Muhtasari wa Ratiba' : 'Timetable Overview')
@section('page-title', app()->getLocale() === 'sw' ? 'Muhtasari wa Ratiba — Mikondo Yote' : 'Timetable Overview — All Streams')

@section('content')
@php $sw = app()->getLocale() === 'sw'; $daysSw = \App\Models\Timetable::daySwahili(); @endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('admin.timetable.index') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
    <div class="d-flex gap-2">
        <span class="lsms-badge lsms-badge-blue">
            {{ $streams->count() }} {{ $sw ? 'Mikondo' : 'Streams' }}
        </span>
        <span class="lsms-badge lsms-badge-green">
            {{ $totalPeriods }} {{ $sw ? 'Vipindi Vyote' : 'Total Periods' }}
        </span>
    </div>
</div>

<div class="row g-4">
    @forelse($streams as $stream)
    @php
        $streamPeriods = \App\Models\Timetable::where('stream_id', $stream->id)
            ->where('is_active', true)->with(['subject','teacher'])->get();
        $pCount = $streamPeriods->count();
        $maxPossible = 5 * count($days); // 5 days × number of slots
        $completeness = $maxPossible > 0 ? round($pCount / $maxPossible * 100) : 0;
    @endphp
    <div class="col-lg-6">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-diagram-3-fill me-2" style="color:#2563eb"></i>
                    {{ $stream->full_name }}
                    @if($stream->combination)
                    <span class="lsms-badge lsms-badge-teal ms-1">{{ strtoupper($stream->combination) }}</span>
                    @endif
                </h5>
                <div class="d-flex gap-2 align-items-center">
                    <span class="lsms-badge {{ $pCount > 0 ? 'lsms-badge-green' : 'lsms-badge-red' }}">
                        {{ $pCount }} {{ $sw ? 'vipindi' : 'periods' }}
                    </span>
                    <a href="{{ route('admin.timetable.index', ['stream_id'=>$stream->id]) }}"
                       class="btn-sm-lsms">
                        <i class="bi bi-pencil-fill me-1"></i>{{ $sw ? 'Hariri' : 'Edit' }}
                    </a>
                </div>
            </div>
            <div class="lsms-card-body">
                {{-- Completeness bar --}}
                <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;color:#475569">
                    <span>{{ $sw ? 'Ujazo wa Ratiba' : 'Schedule Completion' }}</span>
                    <span>{{ $pCount }}/{{ $maxPossible }}</span>
                </div>
                <div style="height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;margin-bottom:12px">
                    <div style="height:100%;width:{{ $completeness }}%;background:{{ $completeness >= 80?'#22c55e':($completeness>=40?'#f59e0b':'#ef4444') }};border-radius:3px;transition:width .6s"></div>
                </div>

                {{-- Mini week grid --}}
                @if($pCount > 0)
                <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:4px">
                    @foreach($days as $day)
                    @php $dayPeriods = $streamPeriods->where('day',$day)->sortBy('start_time'); @endphp
                    <div>
                        <div style="font-size:9px;font-weight:700;text-transform:uppercase;color:#64748b;text-align:center;padding:3px 0;margin-bottom:4px;border-bottom:1px solid #e2e8f0">
                            {{ substr($sw ? ($daysSw[$day]??$day) : $day, 0, 3) }}
                        </div>
                        @forelse($dayPeriods as $p)
                        <div style="background:#dbeafe;border-radius:4px;padding:4px;margin-bottom:3px;font-size:9px">
                            <div style="font-weight:700;color:#1e40af">{{ Str::limit($sw ? $p->subject->name_sw : $p->subject->name, 12) }}</div>
                            <div style="color:#64748b;font-family:monospace">{{ substr($p->start_time,0,5) }}</div>
                        </div>
                        @empty
                        <div style="border-radius:4px;padding:4px;margin-bottom:3px;background:#f8fafc;border:1px dashed #e2e8f0;font-size:9px;color:#cbd5e1;text-align:center">
                            —
                        </div>
                        @endforelse
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-3 text-muted">
                    <i class="bi bi-calendar-x" style="font-size:1.5rem;opacity:.3"></i>
                    <p style="font-size:12px;margin-top:6px">{{ $sw ? 'Ratiba bado haijajazwa.' : 'No timetable set.' }}</p>
                    <a href="{{ route('admin.timetable.create', ['stream_id'=>$stream->id]) }}"
                       class="btn-sm-lsms mt-1">
                        <i class="bi bi-plus-circle me-1"></i>{{ $sw ? 'Anza Kuunda' : 'Start Building' }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="lsms-card"><div class="lsms-card-body text-center py-5 text-muted">
            <i class="bi bi-diagram-3" style="font-size:3rem;opacity:.3"></i>
            <p class="mt-3">{{ $sw ? 'Hakuna mikondo.' : 'No streams found.' }}</p>
        </div></div>
    </div>
    @endforelse
</div>
@endsection