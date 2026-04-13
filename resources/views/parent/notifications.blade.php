@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Arifa' : 'Notifications')
@section('page-title', app()->getLocale() === 'sw' ? 'Arifa na Ujumbe' : 'Notifications')

@section('content')
@php $sw = app()->getLocale() === 'sw'; $unread = collect($notifications)->filter(fn($n) => !$n['read'])->count(); @endphp

<div class="d-flex justify-content-between mb-4">
    @if($unread > 0)
    <span class="lsms-badge" style="background:#fee2e2;color:#991b1b;font-size:13px;padding:6px 14px">
        <i class="bi bi-bell-fill me-2"></i>{{ $unread }} {{ $sw?'arifa mpya':'new notifications' }}
    </span>
    @else
    <span class="lsms-badge lsms-badge-green"><i class="bi bi-check-circle-fill me-1"></i>{{ $sw?'Umesoma kila kitu':'All caught up' }}</span>
    @endif
</div>

@forelse($notifications as $notif)
@php
    $colors = ['result'=>'#2563eb','attendance'=>'#dc2626','notice'=>'#d97706','assignment'=>'#16a34a'];
    $icons  = ['result'=>'bi-award-fill','attendance'=>'bi-calendar-x-fill','notice'=>'bi-megaphone-fill','assignment'=>'bi-journal-check'];
    $color  = $colors[$notif['type']] ?? '#475569';
    $icon   = $icons[$notif['type']]  ?? 'bi-bell-fill';
@endphp
<div class="lsms-card mb-3" style="border-left:4px solid {{ $notif['read']?'#e2e8f0':$color }};{{ $notif['read']?'opacity:.7':'' }}">
    <div class="lsms-card-body">
        <div style="display:flex;align-items:flex-start;gap:14px">
            <div style="width:44px;height:44px;border-radius:12px;background:{{ $notif['read']?'#f1f5f9':'rgba(0,0,0,.06)' }};color:{{ $notif['read']?'#94a3b8':$color }};display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div style="flex:1">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                    <span style="font-size:14px;font-weight:800;color:#1e293b">{{ $notif['title'] }}</span>
                    @if(!$notif['read'])<span style="width:8px;height:8px;border-radius:50%;background:{{ $color }};display:inline-block"></span>@endif
                    @if($notif['child'])<span class="lsms-badge" style="background:#ede9fe;color:#5b21b6;font-size:10px"><i class="bi bi-person me-1"></i>{{ $notif['child'] }}</span>@endif
                </div>
                <div style="font-size:13px;color:#475569;margin-bottom:6px">{{ $notif['message'] }}</div>
                <div style="font-size:11px;color:#94a3b8"><i class="bi bi-clock me-1"></i>{{ $notif['time'] }}</div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="lsms-card"><div class="lsms-card-body text-center py-5">
    <div class="empty-state"><i class="bi bi-bell-slash"></i><p>{{ $sw?'Hakuna arifa.':'No notifications.' }}</p></div>
</div></div>
@endforelse
@endsection