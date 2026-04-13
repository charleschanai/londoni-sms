@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Arifa' : 'Notifications')
@section('page-title', app()->getLocale() === 'sw' ? 'Arifa na Ujumbe' : 'Notifications')

@section('content')
@php
$sw      = app()->getLocale() === 'sw';
$unread  = collect($notifications)->filter(fn($n) => !$n['read'])->count();
$byType  = collect($notifications)->groupBy('type');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        @if($unread > 0)
        <span class="lsms-badge" style="background:#fee2e2;color:#991b1b;font-size:13px;padding:6px 14px">
            <i class="bi bi-bell-fill me-2"></i>
            {{ $unread }} {{ $sw ? 'arifa mpya' : 'new notifications' }}
        </span>
        @else
        <span class="lsms-badge lsms-badge-green">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ $sw ? 'Umesoma kila kitu' : 'All caught up' }}
        </span>
        @endif
    </div>
</div>

{{-- Grouped by type --}}
@php
    $typeLabels = [
        'result'     => [$sw?'Matokeo Mapya':'New Results',     'bi-award-fill',          '#2563eb'],
        'notice'     => [$sw?'Matangazo ya Shule':'Announcements','bi-megaphone-fill',      '#d97706'],
        'assignment' => [$sw?'Kazi za Nyumbani':'Assignments',   'bi-journal-check',        '#16a34a'],
    ];
@endphp

@forelse($notifications as $notif)
@php
    $typeInfo = $typeLabels[$notif['type']] ?? [$notif['type'],'bi-bell-fill','#475569'];
    [$typeName, $typeIcon, $typeColor] = $typeInfo;
@endphp
<div class="lsms-card mb-3" style="border-left:4px solid {{ $notif['read'] ? '#e2e8f0' : $typeColor }};{{ $notif['read'] ? 'opacity:.7' : '' }}">
    <div class="lsms-card-body">
        <div style="display:flex;align-items:flex-start;gap:14px">
            <div style="width:44px;height:44px;border-radius:12px;background:{{ $notif['read'] ? '#f1f5f9' : 'rgba('.hexdec(substr($typeColor,1,2)).','.hexdec(substr($typeColor,3,2)).','.hexdec(substr($typeColor,5,2)).',.1)' }};color:{{ $notif['read'] ? '#94a3b8' : $typeColor }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
                <i class="bi {{ $typeIcon }}"></i>
            </div>
            <div style="flex:1">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;flex-wrap:wrap">
                    <span style="font-size:14px;font-weight:800;color:#1e293b">{{ $notif['title'] }}</span>
                    @if(!$notif['read'])
                    <span style="width:8px;height:8px;border-radius:50%;background:{{ $typeColor }};display:inline-block"></span>
                    @endif
                    <span class="lsms-badge" style="background:#f1f5f9;color:#475569;font-size:10px">{{ $typeName }}</span>
                </div>
                <div style="font-size:13px;color:#475569;margin-bottom:6px">{{ $notif['message'] }}</div>
                <div style="font-size:11px;color:#94a3b8">
                    <i class="bi bi-clock me-1"></i>{{ $notif['time'] }}
                </div>
            </div>
            @if($notif['type'] === 'result')
            <a href="{{ route('student.results') }}" class="btn-sm-lsms">
                <i class="bi bi-eye me-1"></i>{{ $sw ? 'Ona' : 'View' }}
            </a>
            @elseif($notif['type'] === 'assignment')
            <a href="{{ route('student.assignments') }}" class="btn-sm-lsms">
                <i class="bi bi-eye me-1"></i>{{ $sw ? 'Ona' : 'View' }}
            </a>
            @endif
        </div>
    </div>
</div>
@empty
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5">
        <div class="empty-state">
            <i class="bi bi-bell-slash" style="font-size:3rem;opacity:.3"></i>
            <h5 class="mt-3">{{ $sw ? 'Hakuna Arifa' : 'No Notifications' }}</h5>
            <p class="text-muted">{{ $sw ? 'Arifa zitaonekana hapa.' : 'Notifications will appear here.' }}</p>
        </div>
    </div>
</div>
@endforelse
@endsection