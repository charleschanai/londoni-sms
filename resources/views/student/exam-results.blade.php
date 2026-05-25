@extends('layouts.app')
@section('title', $exam->local_name)
@section('page-title', $exam->local_name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('student.results') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
    <a href="{{ route('student.report-card', $exam) }}" class="btn-lsms-primary" target="_blank">
        <i class="bi bi-printer-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Chapisha Kadi' : 'Print Report Card' }}
    </a>
</div>

@if($summary)
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-percent"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ number_format($summary->average_marks, 1) }}%</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-award-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $summary->division }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Kiwango' : 'Level' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-trophy-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $summary->position ?? '—' }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Nafasi' : 'Position' }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-card-icon"><i class="bi bi-star-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $summary->best7_points }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Pointi' : 'Points' }}</span>
            </div>
        </div>
    </div>
</div>
@endif

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-table me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Alama kwa Somo' : 'Marks by Subject' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Somo' : 'Subject' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Alama' : 'Marks' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Daraja' : 'Grade' }}</th>
                        @if($levelType === 'o_level')
                        <th>{{ app()->getLocale() === 'sw' ? 'Pointi' : 'Points' }}</th>
                        @endif
                        <th>{{ app()->getLocale() === 'sw' ? 'Maoni' : 'Remarks' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $i => $result)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <span class="fw-600">
                                {{ app()->getLocale() === 'sw' ? $result->subject->name_sw : $result->subject->name }}
                            </span>
                        </td>
                        <td>
                            @if($result->marks !== null)
                                <span class="marks-display-pill">{{ number_format($result->marks, 1) }}</span>
                            @else
                                <span class="text-muted">{{ app()->getLocale() === 'sw' ? 'Haijawekwa' : 'Not entered' }}</span>
                            @endif
                        </td>
                        <td>
                            @if($result->grade)
                                <span class="grade-badge grade-{{ $result->grade }}">{{ $result->grade }}</span>
                            @else —
                            @endif
                        </td>
                        <td>{{ $result->grade_point ?? '—' }}</td>
                        <td style="color:#64748b;font-size:12px">
                            @php
                                $remarks = [
                                    'A' => (app()->getLocale() === 'sw' ? 'Bora Sana' : 'Excellent'),
                                    'B' => (app()->getLocale() === 'sw' ? 'Nzuri Sana' : 'Very Good'),
                                    'C' => (app()->getLocale() === 'sw' ? 'Nzuri' : 'Good'),
                                    'D' => (app()->getLocale() === 'sw' ? 'Wastani' : 'Satisfactory'),
                                    'F' => (app()->getLocale() === 'sw' ? 'Imefeli' : 'Fail'),
                                ];
                                echo $remarks[$result->grade] ?? '—';
                            @endphp
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            {{ app()->getLocale() === 'sw' ? 'Hakuna matokeo bado.' : 'No results yet.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
