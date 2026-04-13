@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ripoti' : 'Reports')
@section('page-title', app()->getLocale() === 'sw' ? 'Ripoti za Shule' : 'School Reports')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

{{-- Filters --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label-lsms">{{ $sw ? 'Chagua Mtihani' : 'Select Exam' }}</label>
                <select name="exam_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">-- {{ $sw ? 'Mitihani Yote' : 'All Exams' }} --</option>
                    @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                        {{ $exam->local_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label-lsms">{{ $sw ? 'Chagua Mkondo' : 'Select Stream' }}</label>
                <select name="stream_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">-- {{ $sw ? 'Mikondo Yote' : 'All Streams' }} --</option>
                    @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.reports.school') }}" class="btn-lsms-outline w-100" style="justify-content:center">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>
                    {{ $sw ? 'Ripoti ya Shule' : 'School Report' }}
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-clipboard2-check-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $exams->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Mitihani Yote' : 'Total Exams' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $schoolAverage }}%</span>
                <span class="stat-label">{{ $sw ? 'Wastani wa Shule' : 'School Average' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $streams->count() }}</span>
                <span class="stat-label">{{ $sw ? 'Mikondo' : 'Streams' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-card-icon"><i class="bi bi-award-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $latestExam?->local_name ?? '—' }}</span>
                <span class="stat-label">{{ $sw ? 'Mtihani wa Hivi Karibuni' : 'Latest Exam' }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Per exam breakdown --}}
@if(request('exam_id') && request('stream_id'))
@php
    $selectedExam   = $exams->firstWhere('id', request('exam_id'));
    $selectedStream = $streams->firstWhere('id', request('stream_id'));
    $summaries = \App\Models\ResultSummary::where('exam_id', request('exam_id'))
        ->where('stream_id', request('stream_id'))
        ->with('student')->orderBy('position')->get();
    $grading = app(\App\Services\GradingService::class);
    $stats = $grading->streamStats(request('stream_id'), request('exam_id'));
@endphp

<div class="lsms-card mb-4">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-bar-chart-fill me-2"></i>
            {{ $selectedExam?->local_name }} — {{ $selectedStream?->full_name }}
        </h5>
        <button onclick="window.print()" class="btn-lsms-outline btn-sm">
            <i class="bi bi-printer-fill me-1"></i>{{ $sw ? 'Chapisha' : 'Print' }}
        </button>
    </div>
    <div class="lsms-card-body">
        <div class="row g-3 mb-4">
            <div class="col-3"><div class="text-center"><div style="font-size:24px;font-weight:800;color:#2563eb">{{ number_format($stats['avg_marks']??0,1) }}%</div><div class="text-muted small">{{ $sw ? 'Wastani' : 'Average' }}</div></div></div>
            <div class="col-3"><div class="text-center"><div style="font-size:24px;font-weight:800;color:#22c55e">{{ number_format($stats['highest']??0,1) }}%</div><div class="text-muted small">{{ $sw ? 'Juu' : 'Highest' }}</div></div></div>
            <div class="col-3"><div class="text-center"><div style="font-size:24px;font-weight:800;color:#ef4444">{{ number_format($stats['lowest']??0,1) }}%</div><div class="text-muted small">{{ $sw ? 'Chini' : 'Lowest' }}</div></div></div>
            <div class="col-3"><div class="text-center"><div style="font-size:24px;font-weight:800;color:#7c3aed">{{ $stats['total_students']??0 }}</div><div class="text-muted small">{{ $sw ? 'Wanafunzi' : 'Students' }}</div></div></div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @foreach(['I','II','III','IV','0'] as $d)
            @if($stats['divisions'][$d] ?? 0)
            <span class="div-badge div-{{ $d }}">Div {{ $d }}: {{ $stats['divisions'][$d] }}</span>
            @endif
            @endforeach
        </div>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-list-ol me-2"></i>
            {{ $sw ? 'Nafasi za Wanafunzi' : 'Student Rankings' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ $sw ? 'Nafasi' : 'Pos' }}</th>
                        <th>{{ $sw ? 'Mwanafunzi' : 'Student' }}</th>
                        <th>{{ $sw ? 'Nambari' : 'Adm No' }}</th>
                        <th>{{ $sw ? 'Wastani' : 'Average' }}</th>
                        <th>{{ $sw ? 'Pointi' : 'Points' }}</th>
                        <th>Div</th>
                        <th>{{ $sw ? 'Kadi' : 'Card' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summaries as $sum)
                    <tr>
                        <td>
                            <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:{{ $sum->position<=3?'16':'12' }}px;font-weight:800;background:{{ $sum->position===1?'#fef3c7':($sum->position===2?'#f1f5f9':($sum->position===3?'#fde8d8':'#f8fafc')) }}">
                                {{ $sum->position<=3 ? ['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$sum->position] : $sum->position }}
                            </div>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="width:30px;height:30px;border-radius:50%;background:#1e40af;color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800">
                                    {{ strtoupper(substr($sum->student->first_name,0,1)) }}
                                </div>
                                <span class="fw-600" style="font-size:13px">{{ $sum->student->full_name }}</span>
                            </div>
                        </td>
                        <td><code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px">{{ $sum->student->admission_number }}</code></td>
                        <td><span class="fw-700 {{ $sum->average_marks >= 65 ? 'text-success' : ($sum->average_marks >= 45 ? 'text-warning' : 'text-danger') }}">{{ number_format($sum->average_marks,1) }}%</span></td>
                        <td><span class="lsms-badge">{{ $sum->best7_points }}</span></td>
                        <td><span class="div-badge div-{{ $sum->division }}">{{ $sum->division }}</span></td>
                        <td>
                            <a href="{{ route('student.report-card', [$selectedExam]) }}" class="btn-sm-lsms" target="_blank">
                                <i class="bi bi-printer me-1"></i>{{ $sw ? 'Chapisha' : 'Print' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">{{ $sw ? 'Hakuna matokeo.' : 'No results.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@else

{{-- All exams summary table --}}
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-table me-2"></i>
            {{ $sw ? 'Muhtasari wa Mitihani Yote' : 'All Exams Summary' }}
        </h5>
        <a href="{{ route('admin.reports.school') }}" class="btn-lsms-primary btn-sm">
            <i class="bi bi-building me-1"></i>{{ $sw ? 'Ripoti ya Shule Nzima' : 'Full School Report' }}
        </a>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ $sw ? 'Mtihani' : 'Exam' }}</th>
                        <th>{{ $sw ? 'Aina' : 'Type' }}</th>
                        <th>{{ $sw ? 'Tarehe' : 'Date' }}</th>
                        <th>{{ $sw ? 'Wanafunzi' : 'Students' }}</th>
                        <th>{{ $sw ? 'Wastani' : 'Average' }}</th>
                        @foreach(['I','II','III','IV','0'] as $d)
                        <th>Div {{ $d }}</th>
                        @endforeach
                        <th>{{ $sw ? 'Hali' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                    @php
                        $divData = $divTotals[$exam->id] ?? [];
                        $total   = array_sum($divData);
                        $avg     = round(\App\Models\ResultSummary::where('exam_id',$exam->id)->avg('average_marks') ?? 0, 1);
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('admin.exams.show', $exam) }}" class="fw-700" style="color:#2563eb;text-decoration:none">
                                {{ $exam->local_name }}
                            </a>
                        </td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ ucfirst($exam->type) }}</span></td>
                        <td style="font-size:12px">{{ $exam->exam_date?->format('d/m/Y') ?? '—' }}</td>
                        <td><span class="fw-600">{{ $total }}</span></td>
                        <td>
                            <span class="fw-700 {{ $avg >= 65 ? 'text-success' : ($avg >= 45 ? 'text-warning' : 'text-danger') }}">
                                {{ $avg }}%
                            </span>
                        </td>
                        @foreach(['I','II','III','IV','0'] as $d)
                        <td>
                            @if($divData[$d] ?? 0)
                            <span class="div-badge div-{{ $d }}" style="padding:1px 7px;font-size:10px">{{ $divData[$d] }}</span>
                            @else
                            <span class="text-muted">0</span>
                            @endif
                        </td>
                        @endforeach
                        <td>
                            @if($exam->is_published)
                            <span class="status-badge status-active"><i class="bi bi-check-circle-fill me-1"></i>{{ $sw ? 'Imechapishwa' : 'Published' }}</span>
                            @else
                            <span class="status-badge status-inactive"><i class="bi bi-lock-fill me-1"></i>{{ $sw ? 'Imefungwa' : 'Unpublished' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center py-5">
                        <div class="empty-state"><i class="bi bi-clipboard2"></i><p>{{ $sw ? 'Hakuna mitihani.' : 'No exams.' }}</p></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection