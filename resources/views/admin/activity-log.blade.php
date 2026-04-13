@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Kumbukumbu za Shughuli' : 'Activity Log')
@section('page-title', app()->getLocale() === 'sw' ? 'Kumbukumbu za Shughuli' : 'Activity Log (Audit Trail)')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="d-flex justify-content-end mb-4">
    <button onclick="window.print()" class="btn-lsms-outline">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha' : 'Print' }}
    </button>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-activity me-2" style="color:#7c3aed"></i>
            {{ $sw ? 'Kumbukumbu za Shughuli Zote' : 'All System Activities' }}
            <span class="ms-2 lsms-badge lsms-badge-purple">{{ count($logs) }}</span>
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ $sw ? 'Mtumiaji' : 'User' }}</th>
                        <th>{{ $sw ? 'Jukumu' : 'Role' }}</th>
                        <th>{{ $sw ? 'Shughuli' : 'Action' }}</th>
                        <th>{{ $sw ? 'Maelezo' : 'Description' }}</th>
                        <th>{{ $sw ? 'IP' : 'IP' }}</th>
                        <th>{{ $sw ? 'Wakati' : 'Time' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $i => $log)
                    @php
                        $roleColors = ['admin'=>'lsms-badge-purple','teacher'=>'lsms-badge-green','student'=>'lsms-badge-blue','parent'=>'lsms-badge-orange'];
                        $roleColor  = $roleColors[$log['role']] ?? 'lsms-badge-blue';
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="width:28px;height:28px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800">
                                    {{ strtoupper(substr($log['user'],0,1)) }}
                                </div>
                                <span class="fw-600" style="font-size:13px">{{ $log['user'] }}</span>
                            </div>
                        </td>
                        <td><span class="lsms-badge {{ $roleColor }}">{{ ucfirst($log['role']) }}</span></td>
                        <td>
                            <code style="background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:11px;color:#475569">
                                {{ $log['action'] }}
                            </code>
                        </td>
                        <td style="font-size:13px">{{ $log['description'] }}</td>
                        <td>
                            <code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px">
                                {{ $log['ip'] }}
                            </code>
                        </td>
                        <td>
                            <div style="font-size:12px;font-weight:600">
                                {{ \Carbon\Carbon::parse($log['time'])->format('d/m/Y H:i') }}
                            </div>
                            <div style="font-size:11px;color:#94a3b8">
                                {{ \Carbon\Carbon::parse($log['time'])->diffForHumans() }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-clock-history"></i>
                                <p>{{ $sw ? 'Bado hakuna shughuli zilizorekodiwa.' : 'No activities logged yet.' }}</p>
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