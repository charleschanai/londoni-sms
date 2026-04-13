@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Kazi za Mtoto' : "Child's Assignments")
@section('page-title', ($student->first_name ?? '') . ' — ' . (app()->getLocale() === 'sw' ? 'Kazi za Nyumbani' : 'Assignments'))

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="mb-4">
    <a href="{{ route('parent.dashboard', ['child_id'=>$student->id]) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
</div>

@php
    $pending = collect($assignments)->filter(fn($a) => !\Carbon\Carbon::parse($a['deadline'])->isPast());
    $overdue = collect($assignments)->filter(fn($a) =>  \Carbon\Carbon::parse($a['deadline'])->isPast());
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card stat-card-blue"><div class="stat-card-icon"><i class="bi bi-journal-check"></i></div><div class="stat-card-body"><span class="stat-num">{{ count($assignments) }}</span><span class="stat-label">{{ $sw?'Kazi Zote':'Total' }}</span></div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-card-green"><div class="stat-card-icon"><i class="bi bi-hourglass-split"></i></div><div class="stat-card-body"><span class="stat-num">{{ $pending->count() }}</span><span class="stat-label">{{ $sw?'Zinaendelea':'Pending' }}</span></div></div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#991b1b,#ef4444);color:#fff;border-radius:14px;padding:18px;position:relative;overflow:hidden"><div class="stat-card-icon"><i class="bi bi-exclamation-triangle-fill"></i></div><div class="stat-card-body"><span class="stat-num">{{ $overdue->count() }}</span><span class="stat-label">{{ $sw?'Zimepita':'Overdue' }}</span></div></div>
    </div>
</div>

@forelse($assignments as $a)
@php $isOverdue = \Carbon\Carbon::parse($a['deadline'])->isPast(); $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($a['deadline']), false); @endphp
<div class="lsms-card mb-3" style="border-left:4px solid {{ $isOverdue?'#ef4444':'#22c55e' }}">
    <div class="lsms-card-body">
        <div class="d-flex align-items-start gap-3 flex-wrap">
            <div style="width:44px;height:44px;border-radius:12px;background:{{ $isOverdue?'#fee2e2':'#dbeafe' }};color:{{ $isOverdue?'#991b1b':'#1e40af' }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
                <i class="bi bi-journal-text"></i>
            </div>
            <div style="flex:1">
                <div style="font-size:15px;font-weight:800;margin-bottom:4px">{{ $a['title'] }}</div>
                @if(!empty($a['description']))<div style="font-size:13px;color:#475569;margin-bottom:8px">{{ $a['description'] }}</div>@endif
                <div style="display:flex;flex-wrap:wrap;gap:8px">
                    <span class="lsms-badge lsms-badge-blue"><i class="bi bi-book me-1"></i>{{ $a['subject_name'] }}</span>
                </div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:13px;font-weight:700;color:{{ $isOverdue?'#dc2626':'#1e293b' }}">
                    <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($a['deadline'])->format('d/m/Y') }}
                </div>
                @if($isOverdue)
                <div style="font-size:11px;color:#dc2626;font-weight:700"><i class="bi bi-exclamation-circle me-1"></i>{{ $sw?'Imepita!':'Overdue!' }}</div>
                @else
                <div style="font-size:11px;color:#64748b">{{ $sw?'Zimebaki siku':'Days left' }}: <strong>{{ $daysLeft }}</strong></div>
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="lsms-card"><div class="lsms-card-body text-center py-5">
    <div class="empty-state"><i class="bi bi-journal-check"></i><p>{{ $sw?'Hakuna kazi za nyumbani.':'No assignments.' }}</p></div>
</div></div>
@endforelse
@endsection