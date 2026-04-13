@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ripoti ya Mahudhurio' : 'Attendance Report')
@section('page-title', app()->getLocale() === 'sw' ? 'Ripoti ya Mahudhurio' : 'Attendance Report')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="d-flex justify-content-between mb-4">
    <a href="{{ route('teacher.attendance.index') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
    </a>
    <button onclick="window.print()" class="btn-lsms-primary">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha' : 'Print' }}
    </button>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-file-earmark-bar-graph-fill me-2"></i>
            {{ $sw ? 'Historia ya Mahudhurio' : 'Attendance History' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ $sw ? 'Tarehe' : 'Date' }}</th>
                        <th>{{ $sw ? 'Mkondo' : 'Stream' }}</th>
                        <th>{{ $sw ? 'Waliokuja' : 'Present' }}</th>
                        <th>{{ $sw ? 'Hawakuja' : 'Absent' }}</th>
                        <th>{{ $sw ? 'Jumla' : 'Total' }}</th>
                        <th>{{ $sw ? 'Asilimia' : 'Rate' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(array_reverse($summary) as $row)
                    @php $pct = $row['total'] > 0 ? round($row['present']/$row['total']*100) : 0; @endphp
                    <tr>
                        <td><span class="fw-600">{{ \Carbon\Carbon::parse($row['date'])->format('d/m/Y') }}</span></td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $row['stream_name'] }}</span></td>
                        <td><span class="fw-700 text-success">{{ $row['present'] }}</span></td>
                        <td><span class="fw-700 text-danger">{{ $row['absent'] }}</span></td>
                        <td>{{ $row['total'] }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="flex:1;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden">
                                    <div style="height:100%;width:{{ $pct }}%;background:{{ $pct >= 80 ? '#22c55e' : ($pct >= 60 ? '#f59e0b' : '#ef4444') }};border-radius:3px"></div>
                                </div>
                                <span class="fw-700 small" style="color:{{ $pct >= 80 ? '#16a34a' : ($pct >= 60 ? '#d97706' : '#dc2626') }}">
                                    {{ $pct }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-calendar-x"></i>
                                <p>{{ $sw ? 'Bado haujachukua mahudhurio yoyote.' : 'No attendance records yet.' }}</p>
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