@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ripoti ya Shule Nzima' : 'School-Wide Report')
@section('page-title', app()->getLocale() === 'sw' ? 'Ripoti ya Shule Nzima' : 'School-Wide Performance Report')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <a href="{{ route('admin.reports') }}" class="btn-lsms-outline">
            <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <button onclick="window.print()" class="btn-lsms-primary">
        <i class="bi bi-printer-fill me-2"></i>{{ $sw ? 'Chapisha Ripoti' : 'Print Report' }}
    </button>
</div>

{{-- School header for print --}}
<div class="lsms-card mb-4" style="border-top:4px solid #2563eb">
    <div class="lsms-card-body text-center" style="padding:24px">
        <h3 style="font-size:22px;font-weight:800;color:#1e3a8a;margin-bottom:4px">
            {{ session('school_setting_school_name', 'Londoni Secondary School') }}
        </h3>
        <p style="font-size:13px;color:#64748b;margin:0">
            {{ session('school_setting_school_address', 'Songea, Tanzania') }}
            @if(session('school_setting_school_phone'))
            &nbsp;|&nbsp; {{ session('school_setting_school_phone') }}
            @endif
        </p>
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #e2e8f0">
            <span style="font-size:16px;font-weight:700;color:#1e293b">
                {{ $sw ? 'RIPOTI YA SHULE NZIMA' : 'SCHOOL-WIDE PERFORMANCE REPORT' }}
            </span>
            <br>
            <span style="font-size:13px;color:#64748b">
                {{ $sw ? 'Mwaka wa Masomo' : 'Academic Year' }}: {{ $currentYear?->name ?? '—' }}
                &nbsp;|&nbsp; {{ $sw ? 'Tarehe' : 'Generated' }}: {{ now()->format('d/m/Y H:i') }}
            </span>
        </div>
    </div>
</div>

{{-- Per exam detailed breakdown --}}
@forelse($reportData as $row)
@php
    $exam     = $row['exam'];
    $divs     = $row['divisions'];
    $total    = $row['total'];
    $passed   = ($divs['I']??0)+($divs['II']??0)+($divs['III']??0)+($divs['IV']??0);
    $passRate = $total > 0 ? round($passed/$total*100) : 0;
@endphp
<div class="lsms-card mb-4">
    <div class="lsms-card-header" style="background:#f8fafc">
        <h5 class="lsms-card-title">
            <i class="bi bi-clipboard2-check-fill me-2" style="color:#2563eb"></i>
            {{ $exam->local_name }}
            <span class="lsms-badge lsms-badge-blue ms-2">{{ ucfirst($exam->type) }}</span>
            @if($exam->exam_date)
            <span class="ms-2" style="font-size:12px;color:#64748b;font-weight:500">{{ $exam->exam_date->format('d/m/Y') }}</span>
            @endif
        </h5>
        <span class="lsms-badge lsms-badge-green">{{ $passRate }}% {{ $sw ? 'Wamefaulu' : 'Pass Rate' }}</span>
    </div>
    <div class="lsms-card-body">
        {{-- Key stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div style="text-align:center;background:#f0f9ff;border-radius:10px;padding:14px;border:1px solid #bae6fd">
                    <div style="font-size:26px;font-weight:800;color:#0369a1">{{ $total }}</div>
                    <div style="font-size:12px;color:#0369a1;font-weight:600">{{ $sw ? 'Wanafunzi' : 'Students' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="text-align:center;background:#f0fdf4;border-radius:10px;padding:14px;border:1px solid #bbf7d0">
                    <div style="font-size:26px;font-weight:800;color:#15803d">{{ $row['avg'] }}%</div>
                    <div style="font-size:12px;color:#15803d;font-weight:600">{{ $sw ? 'Wastani' : 'Average' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="text-align:center;background:#f0fdf4;border-radius:10px;padding:14px;border:1px solid #bbf7d0">
                    <div style="font-size:26px;font-weight:800;color:#16a34a">{{ $row['highest'] }}%</div>
                    <div style="font-size:12px;color:#16a34a;font-weight:600">{{ $sw ? 'Alama ya Juu' : 'Highest' }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div style="text-align:center;background:#fff5f5;border-radius:10px;padding:14px;border:1px solid #fecaca">
                    <div style="font-size:26px;font-weight:800;color:#dc2626">{{ $row['lowest'] }}%</div>
                    <div style="font-size:12px;color:#dc2626;font-weight:600">{{ $sw ? 'Alama ya Chini' : 'Lowest' }}</div>
                </div>
            </div>
        </div>

        {{-- Division breakdown --}}
        <div style="margin-top:8px">
            <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">
                {{ $sw ? 'Mgawanyo wa Divisheni' : 'Division Breakdown' }}
            </div>
            <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px">
                @foreach(['I'=>'#22c55e','II'=>'#3b82f6','III'=>'#06b6d4','IV'=>'#f59e0b','0'=>'#ef4444'] as $d=>$col)
                @php $count = $divs[$d] ?? 0; $pct = $total > 0 ? round($count/$total*100) : 0; @endphp
                <div style="text-align:center;border-radius:10px;padding:12px 8px;border:1px solid {{ $col }}30;background:{{ $col }}10">
                    <div style="font-size:20px;font-weight:800;color:{{ $col }}">{{ $count }}</div>
                    <div style="font-size:11px;color:{{ $col }};font-weight:700">Div {{ $d }}</div>
                    <div style="font-size:10px;color:#94a3b8">{{ $pct }}%</div>
                </div>
                @endforeach
            </div>

            {{-- Pass rate bar --}}
            <div style="margin-top:14px">
                <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;margin-bottom:6px">
                    <span style="color:#475569">{{ $sw ? 'Asilimia ya Kufaulu (Div I–IV)' : 'Pass Rate (Div I–IV)' }}</span>
                    <span style="color:{{ $passRate >= 80 ? '#16a34a' : ($passRate >= 60 ? '#d97706' : '#dc2626') }}">{{ $passRate }}%</span>
                </div>
                <div style="height:10px;background:#f1f5f9;border-radius:5px;overflow:hidden">
                    <div style="height:100%;width:{{ $passRate }}%;background:{{ $passRate >= 80 ? '#22c55e' : ($passRate >= 60 ? '#f59e0b' : '#ef4444') }};border-radius:5px;transition:width .6s"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5">
        <div class="empty-state">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <p>{{ $sw ? 'Bado hakuna mitihani iliyochapishwa.' : 'No published exams yet.' }}</p>
        </div>
    </div>
</div>
@endforelse
@endsection