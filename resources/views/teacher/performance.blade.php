@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Uchambuzi wa Matokeo' : 'Performance Analysis')
@section('page-title', app()->getLocale() === 'sw' ? 'Uchambuzi wa Matokeo' : 'Performance Analysis')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="form-label-lsms">{{ $sw ? 'Mtihani' : 'Exam' }}</label>
                <select name="exam_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">{{ $sw ? '— Chagua Mtihani —' : '— Select Exam —' }}</option>
                    @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>{{ $exam->local_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label-lsms">{{ $sw ? 'Mkondo' : 'Stream' }}</label>
                <select name="stream_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">{{ $sw ? '— Mikondo Yote —' : '— All Streams —' }}</option>
                    @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>{{ $stream->full_name }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

@if(request('exam_id') && request('stream_id'))
@php
    $grading = app(\App\Services\GradingService::class);
    $stats = $grading->streamStats(request('stream_id'), request('exam_id'));
    $summaries = \App\Models\ResultSummary::where('exam_id', request('exam_id'))
        ->where('stream_id', request('stream_id'))
        ->with('student')->orderBy('position')->get();
@endphp
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="stat-card stat-card-blue"><div class="stat-card-icon"><i class="bi bi-people-fill"></i></div><div class="stat-card-body"><span class="stat-num">{{ $stats['total_students'] }}</span><span class="stat-label">{{ $sw ? 'Wanafunzi' : 'Students' }}</span></div></div></div>
    <div class="col-md-3"><div class="stat-card stat-card-green"><div class="stat-card-icon"><i class="bi bi-graph-up"></i></div><div class="stat-card-body"><span class="stat-num">{{ number_format($stats['avg_marks']??0,1) }}%</span><span class="stat-label">{{ $sw ? 'Wastani' : 'Average' }}</span></div></div></div>
    <div class="col-md-3"><div class="stat-card stat-card-orange"><div class="stat-card-icon"><i class="bi bi-arrow-up"></i></div><div class="stat-card-body"><span class="stat-num">{{ number_format($stats['highest']??0,1) }}%</span><span class="stat-label">{{ $sw ? 'Juu Zaidi' : 'Highest' }}</span></div></div></div>
    <div class="col-md-3"><div class="stat-card stat-card-purple"><div class="stat-card-icon"><i class="bi bi-arrow-down"></i></div><div class="stat-card-body"><span class="stat-num">{{ number_format($stats['lowest']??0,1) }}%</span><span class="stat-label">{{ $sw ? 'Chini Zaidi' : 'Lowest' }}</span></div></div></div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-list-ol me-2"></i>{{ $sw ? 'Orodha ya Wanafunzi' : 'Student Rankings' }}</h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead><tr>
                    <th>{{ $sw ? 'Nafasi' : 'Pos' }}</th>
                    <th>{{ $sw ? 'Mwanafunzi' : 'Student' }}</th>
                    <th>{{ $sw ? 'Wastani' : 'Average' }}</th>
                    <th>{{ $sw ? 'Pointi' : 'Points' }}</th>
                    <th>Div</th>
                </tr></thead>
                <tbody>
                @forelse($summaries as $s)
                <tr>
                    <td><div class="position-badge pos-{{ min($s->position,4) }}">{{ $s->position <= 3 ? ['1'=>'🥇','2'=>'🥈','3'=>'🥉'][$s->position] : $s->position }}</div></td>
                    <td><div class="table-student"><div class="table-avatar table-avatar-sm">{{ strtoupper(substr($s->student->first_name,0,1)) }}</div><span class="fw-600">{{ $s->student->full_name }}</span></div></td>
                    <td><span class="fw-700 {{ $s->average_marks >= 65 ? 'text-success' : ($s->average_marks >= 45 ? 'text-warning' : 'text-danger') }}">{{ number_format($s->average_marks,1) }}%</span></td>
                    <td><span class="lsms-badge">{{ $s->best7_points }}</span></td>
                    <td><span class="div-badge div-{{ $s->division }}">{{ $s->division }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4"><div class="empty-state"><i class="bi bi-bar-chart"></i><p>{{ $sw ? 'Hakuna matokeo.' : 'No results.' }}</p></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-bar-chart-fill" style="font-size:3rem;opacity:.2"></i>
        <p class="mt-3">{{ $sw ? 'Chagua mtihani na mkondo kutazama uchambuzi.' : 'Select an exam and stream to view analysis.' }}</p>
    </div>
</div>
@endif
@endsection