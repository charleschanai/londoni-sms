@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mahudhurio Yangu' : 'My Attendance')
@section('page-title', app()->getLocale() === 'sw' ? 'Mahudhurio Yangu' : 'My Attendance')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="row g-4">

    {{-- Attendance Circle + Stats --}}
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-calendar-check-fill me-2" style="color:#16a34a"></i>
                    {{ $sw ? 'Muhtasari' : 'Summary' }}
                </h5>
                @if($attendance['percentage'] < 80)
                <span class="lsms-badge" style="background:#fee2e2;color:#991b1b">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $sw ? 'Chini ya kiwango' : 'Low' }}
                </span>
                @else
                <span class="lsms-badge lsms-badge-green">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ $sw ? 'Nzuri' : 'Good' }}
                </span>
                @endif
            </div>
            <div class="lsms-card-body text-center">
                @php
                    $pct   = $attendance['percentage'];
                    $r     = 60; $circ = 2 * M_PI * $r;
                    $dash  = ($pct/100)*$circ;
                    $color = $pct >= 80 ? '#22c55e' : ($pct >= 60 ? '#f59e0b' : '#ef4444');
                @endphp
                <div style="display:flex;justify-content:center;margin:12px 0">
                    <div style="position:relative;width:140px;height:140px">
                        <svg width="140" height="140" viewBox="0 0 140 140">
                            <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="#f1f5f9" stroke-width="12" transform="rotate(-90 70 70)"/>
                            <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="{{ $color }}" stroke-width="12"
                                stroke-dasharray="{{ round($dash,1) }} {{ round($circ,1) }}"
                                stroke-linecap="round" transform="rotate(-90 70 70)"/>
                        </svg>
                        <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center">
                            <span style="font-size:28px;font-weight:800;color:{{ $color }}">{{ $pct }}%</span>
                            <span style="font-size:11px;color:#64748b;font-weight:600">{{ $sw ? 'Mahudhurio' : 'Attendance' }}</span>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <div style="background:#f0fdf4;border-radius:10px;padding:12px;border:1px solid #bbf7d0">
                            <div style="font-size:24px;font-weight:800;color:#16a34a">{{ $attendance['present'] }}</div>
                            <div style="font-size:11px;color:#166534;font-weight:600">{{ $sw ? 'Siku Aliyohudhuria' : 'Days Present' }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:#fff5f5;border-radius:10px;padding:12px;border:1px solid #fecaca">
                            <div style="font-size:24px;font-weight:800;color:#dc2626">{{ $attendance['absent'] }}</div>
                            <div style="font-size:11px;color:#991b1b;font-weight:600">{{ $sw ? 'Siku Alizokosa' : 'Days Absent' }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8fafc;border-radius:10px;padding:10px;border:1px solid #e2e8f0">
                            <div style="font-size:16px;font-weight:700;color:#1e293b">{{ $attendance['total'] }}</div>
                            <div style="font-size:11px;color:#64748b">{{ $sw ? 'Jumla ya Siku' : 'Total School Days' }}</div>
                        </div>
                    </div>
                </div>

                @if($pct < 80)
                <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:12px;margin-top:14px;font-size:13px;color:#92400e;font-weight:500;text-align:left">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $sw
                        ? 'Mahudhurio yako yako chini ya 80%. Unahitaji kuhudhuria shule mara nyingi zaidi!'
                        : 'Your attendance is below 80%. You need to attend school more regularly!' }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Monthly Chart --}}
    <div class="col-lg-8">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#2563eb"></i>
                    {{ $sw ? 'Mahudhurio kwa Mwezi' : 'Monthly Attendance' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <div style="height:220px;position:relative">
                    <canvas id="attChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Monthly breakdown table --}}
        <div class="lsms-card mt-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-table me-2"></i>
                    {{ $sw ? 'Maelezo ya Kila Mwezi' : 'Monthly Breakdown' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                <div class="table-responsive">
                    <table class="lsms-table">
                        <thead>
                            <tr>
                                <th>{{ $sw ? 'Mwezi' : 'Month' }}</th>
                                <th>{{ $sw ? 'Waliokuja' : 'Present' }}</th>
                                <th>{{ $sw ? 'Hawakuja' : 'Absent' }}</th>
                                <th>{{ $sw ? 'Jumla' : 'Total' }}</th>
                                <th>{{ $sw ? 'Asilimia' : 'Rate' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthly as $m)
                            <tr>
                                <td><span class="fw-600">{{ $m['month'] }}</span></td>
                                <td><span class="fw-700 text-success">{{ $m['present'] }}</span></td>
                                <td><span class="fw-700 text-danger">{{ $m['absent'] }}</span></td>
                                <td>{{ $m['total'] }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden">
                                            <div style="height:100%;width:{{ $m['pct'] }}%;background:{{ $m['pct']>=80?'#22c55e':($m['pct']>=60?'#f59e0b':'#ef4444') }};border-radius:3px"></div>
                                        </div>
                                        <span style="font-size:12px;font-weight:700;min-width:34px;color:{{ $m['pct']>=80?'#16a34a':($m['pct']>=60?'#d97706':'#dc2626') }}">{{ $m['pct'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const ctx = document.getElementById('attChart');
    if (!ctx) return;
    const monthly = @json($monthly);
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: monthly.map(m => m.month),
            datasets: [
                {
                    label: '{{ $sw ? "Waliokuja" : "Present" }}',
                    data: monthly.map(m => m.present),
                    backgroundColor: 'rgba(34,197,94,.8)',
                    borderRadius: 5,
                    stack: 'att',
                },
                {
                    label: '{{ $sw ? "Hawakuja" : "Absent" }}',
                    data: monthly.map(m => m.absent),
                    backgroundColor: 'rgba(239,68,68,.7)',
                    borderRadius: 5,
                    stack: 'att',
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
            scales: {
                y: { stacked: true, ticks: { stepSize: 5, font: { size: 10 } }, grid: { color: 'rgba(0,0,0,.04)' } },
                x: { stacked: true, ticks: { font: { size: 10 } } }
            }
        }
    });
})();
</script>
@endpush