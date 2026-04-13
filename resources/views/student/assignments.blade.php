@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Kazi Zangu' : 'My Assignments')
@section('page-title', app()->getLocale() === 'sw' ? 'Kazi za Nyumbani' : 'Assignments & Homework')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

{{-- Summary Cards --}}
@php
    $pending  = collect($assignments)->filter(fn($a) => !\Carbon\Carbon::parse($a['deadline'])->isPast());
    $overdue  = collect($assignments)->filter(fn($a) =>  \Carbon\Carbon::parse($a['deadline'])->isPast());
    $dueToday = collect($assignments)->filter(fn($a) =>  \Carbon\Carbon::parse($a['deadline'])->isToday());
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-journal-check"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ count($assignments) }}</span>
                <span class="stat-label">{{ $sw ? 'Kazi Zote' : 'Total' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-journal-check"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $pending->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Zinaendelea' : 'Pending' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-card-icon"><i class="bi bi-calendar-day"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $dueToday->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Leo' : 'Due Today' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-calendar-day"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#991b1b,#ef4444);color:#fff;border-radius:14px;padding:18px;position:relative;overflow:hidden">
            <div class="stat-card-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $overdue->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Zimepita' : 'Overdue' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
        </div>
    </div>
</div>

{{-- Overdue Alert --}}
@if($overdue->count())
<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
    <div>
        <strong>{{ $sw ? 'Onyo!' : 'Warning!' }}</strong>
        {{ $sw ? "Kazi {$overdue->count()} zimepita tarehe ya mwisho!" : "{$overdue->count()} assignment(s) are overdue!" }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Assignments List --}}
@forelse($assignments as $a)
@php
    $isOverdue  = \Carbon\Carbon::parse($a['deadline'])->isPast();
    $isDueToday = \Carbon\Carbon::parse($a['deadline'])->isToday();
    $daysLeft   = now()->diffInDays(\Carbon\Carbon::parse($a['deadline']), false);
    $borderColor= $isOverdue ? '#ef4444' : ($isDueToday ? '#f59e0b' : '#e2e8f0');
@endphp
<div class="lsms-card mb-3" style="border-left:4px solid {{ $borderColor }}">
    <div class="lsms-card-body">
        <div class="d-flex align-items-start gap-3 flex-wrap">
            <div style="width:44px;height:44px;border-radius:12px;background:{{ $isOverdue ? '#fee2e2' : '#dbeafe' }};color:{{ $isOverdue ? '#991b1b' : '#1e40af' }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
                <i class="bi bi-journal-text"></i>
            </div>
            <div style="flex:1;min-width:200px">
                <div style="font-size:16px;font-weight:800;margin-bottom:4px">{{ $a['title'] }}</div>
                @if(!empty($a['description']))
                <div style="font-size:13px;color:#475569;margin-bottom:8px">{{ $a['description'] }}</div>
                @endif
                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                    <span class="lsms-badge lsms-badge-blue">
                        <i class="bi bi-book me-1"></i>{{ $a['subject_name'] }}
                    </span>
                    <span class="lsms-badge" style="background:#f1f5f9;color:#475569">
                        <i class="bi bi-diagram-3 me-1"></i>{{ $a['stream_name'] }}
                    </span>
                    <span style="font-size:12px;color:#64748b">
                        <i class="bi bi-person me-1"></i>{{ $sw ? 'Mwalimu' : 'Teacher' }}
                    </span>
                </div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:13px;font-weight:700;color:{{ $isOverdue ? '#dc2626' : ($isDueToday ? '#d97706' : '#1e293b') }}">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ \Carbon\Carbon::parse($a['deadline'])->format('d/m/Y') }}
                </div>
                @if($isOverdue)
                <div style="font-size:11px;font-weight:700;color:#dc2626;margin-top:4px">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $sw ? 'Imepita tarehe!' : 'Overdue!' }}
                </div>
                @elseif($isDueToday)
                <div style="font-size:11px;font-weight:700;color:#d97706;margin-top:4px">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $sw ? 'Leo ndiyo mwisho!' : 'Due today!' }}
                </div>
                @else
                <div style="font-size:11px;color:#64748b;margin-top:4px">
                    {{ $sw ? 'Zimebaki siku' : 'Days left' }}: <strong>{{ $daysLeft }}</strong>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5">
        <div class="empty-state">
            <i class="bi bi-journal-check" style="font-size:3rem;opacity:.3"></i>
            <h5 class="mt-3">{{ $sw ? 'Hakuna Kazi za Nyumbani' : 'No Assignments' }}</h5>
            <p class="text-muted">{{ $sw ? 'Mwalimu hajatoa kazi yoyote bado.' : 'No assignments posted by teachers yet.' }}</p>
        </div>
    </div>
</div>
@endforelse
@endsection