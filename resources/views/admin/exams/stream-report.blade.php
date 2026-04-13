@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ripoti ya Mkondo' : 'Stream Report')
@section('page-title', $stream->full_name . ' — ' . $exam->local_name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('admin.exams.show', $exam) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
    <button onclick="window.print()" class="btn-lsms-primary">
        <i class="bi bi-printer-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Chapisha' : 'Print' }}
    </button>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $stats['total_students'] }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Jumla' : 'Total' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-graph-up"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ number_format($stats['avg_marks'] ?? 0, 1) }}%</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-arrow-up-circle"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ number_format($stats['highest'] ?? 0, 1) }}%</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Juu Zaidi' : 'Highest' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-card-icon"><i class="bi bi-award-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $stats['divisions']['I'] + $stats['divisions']['II'] }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Div I+II' : 'Div I+II' }}</span>
            </div>
        </div>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-list-ol me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Orodha ya Wanafunzi kwa Nafasi' : 'Students Ranked by Position' }}
        </h5>
        <div class="d-flex gap-2">
            @foreach(['I'=>'success','II'=>'primary','III'=>'info','IV'=>'warning','0'=>'secondary'] as $div => $color)
                <span class="lsms-badge">Div {{ $div }}: {{ $stats['divisions'][$div] }}</span>
            @endforeach
        </div>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th style="width:60px">{{ app()->getLocale() === 'sw' ? 'Nafasi' : 'Pos' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mwanafunzi' : 'Student' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Nambari' : 'Adm No' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Pointi (7 Bora)' : 'Points (Best 7)' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Divisheni' : 'Division' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summaries as $summary)
                    <tr class="{{ $summary->position <= 3 ? 'top-position' : '' }}">
                        <td>
                            <div class="position-badge pos-{{ min($summary->position, 4) }}">
                                @if($summary->position <= 3)
                                    @php $medals = [1=>'🥇', 2=>'🥈', 3=>'🥉']; @endphp
                                    {{ $medals[$summary->position] }}
                                @else
                                    {{ $summary->position }}
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="table-student">
                                <div class="table-avatar table-avatar-sm">
                                    {{ strtoupper(substr($summary->student->first_name, 0, 1)) }}
                                </div>
                                <span class="fw-600">{{ $summary->student->full_name }}</span>
                            </div>
                        </td>
                        <td><code class="adm-code">{{ $summary->student->admission_number }}</code></td>
                        <td>
                            <span class="fw-700 {{ $summary->average_marks >= 65 ? 'text-success' : ($summary->average_marks >= 45 ? 'text-warning' : 'text-danger') }}">
                                {{ number_format($summary->average_marks, 1) }}%
                            </span>
                        </td>
                        <td><span class="lsms-badge">{{ $summary->best7_points }}</span></td>
                        <td>
                            @php
                                $divColors = ['I'=>'div-badge-I','II'=>'div-badge-II','III'=>'div-badge-III','IV'=>'div-badge-IV','0'=>'div-badge-0'];
                            @endphp
                            <span class="div-badge {{ $divColors[$summary->division] ?? '' }}">
                                {{ $summary->division }}
                            </span>
                        </td>
                        <td>{{ $summary->subjects_count }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4">
                        <div class="empty-state">
                            <i class="bi bi-bar-chart"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Matokeo bado hayahesabiwi.' : 'Results not yet computed.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
