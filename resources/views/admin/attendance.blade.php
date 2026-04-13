@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ufuatiliaji wa Mahudhurio' : 'Attendance Monitoring')
@section('page-title', app()->getLocale() === 'sw' ? 'Ufuatiliaji wa Mahudhurio' : 'Attendance Monitoring')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

{{-- Summary Cards --}}
@php
    $allPcts = collect($attendanceSummary)->pluck('pct');
    $avgPct  = $allPcts->count() ? round($allPcts->avg()) : 0;
    $lowStreams = $allPcts->filter(fn($p) => $p < 80)->count();
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $streams->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Mikondo Yote' : 'Total Streams' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-diagram-3-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $avgPct }}%</span>
                <span class="stat-label">{{ $sw ? 'Wastani wa Mahudhurio' : 'Average Attendance' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-calendar-check-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $streams->sum('students_count') }}</span>
                <span class="stat-label">{{ $sw ? 'Jumla ya Wanafunzi' : 'Total Students' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#991b1b,#ef4444);color:#fff;border-radius:14px;padding:18px;position:relative;overflow:hidden">
            <div class="stat-card-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $lowStreams }}</span>
                <span class="stat-label">{{ $sw ? 'Mikondo Chini 80%' : 'Streams Below 80%' }}</span>
            </div>
            <div class="stat-card-bg-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
        </div>
    </div>
</div>

{{-- Attendance table --}}
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-table me-2"></i>
            {{ $sw ? 'Mahudhurio kwa Mkondo' : 'Attendance by Stream' }}
        </h5>
        <button onclick="window.print()" class="btn-lsms-outline btn-sm">
            <i class="bi bi-printer-fill me-1"></i>{{ $sw ? 'Chapisha' : 'Print' }}
        </button>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ $sw ? 'Mkondo' : 'Stream' }}</th>
                        <th>{{ $sw ? 'Kidato' : 'Form' }}</th>
                        <th>{{ $sw ? 'Wanafunzi' : 'Students' }}</th>
                        <th>{{ $sw ? 'Waliokuja' : 'Present' }}</th>
                        <th>{{ $sw ? 'Hawakuja' : 'Absent' }}</th>
                        <th style="min-width:180px">{{ $sw ? 'Asilimia' : 'Rate' }}</th>
                        <th>{{ $sw ? 'Hali' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($streams as $stream)
                    @php
                        $att   = $attendanceSummary[$stream->id] ?? ['pct'=>0,'present'=>0,'absent'=>0];
                        $pct   = $att['pct'];
                        $color = $pct >= 80 ? '#22c55e' : ($pct >= 60 ? '#f59e0b' : '#ef4444');
                    @endphp
                    <tr>
                        <td>
                            <span class="fw-700">{{ $stream->full_name }}</span>
                            @if($stream->combination)
                            <span class="lsms-badge lsms-badge-teal ms-1" style="font-size:10px">{{ strtoupper($stream->combination) }}</span>
                            @endif
                        </td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $stream->schoolClass->name }}</span></td>
                        <td><span class="fw-600">{{ $stream->students_count }}</span></td>
                        <td><span class="fw-700 text-success">{{ $att['present'] }}</span></td>
                        <td><span class="fw-700 text-danger">{{ $att['absent'] }}</span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="flex:1;height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden">
                                    <div style="height:100%;width:{{ $pct }}%;background:{{ $color }};border-radius:4px;transition:width .6s"></div>
                                </div>
                                <span style="font-size:13px;font-weight:800;min-width:38px;color:{{ $color }}">{{ $pct }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($pct >= 80)
                            <span class="status-badge status-active">
                                <i class="bi bi-check-circle-fill me-1"></i>{{ $sw ? 'Nzuri' : 'Good' }}
                            </span>
                            @elseif($pct >= 60)
                            <span class="status-badge" style="background:#fef3c7;color:#92400e">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $sw ? 'Ya Kati' : 'Fair' }}
                            </span>
                            @else
                            <span class="status-badge status-inactive">
                                <i class="bi bi-x-circle-fill me-1"></i>{{ $sw ? 'Mbaya' : 'Poor' }}
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-calendar-x"></i>
                                <p>{{ $sw ? 'Hakuna mikondo.' : 'No streams found.' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection