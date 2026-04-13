@extends('layouts.app')
@section('title', $student->full_name . ' — ' . $exam->local_name)
@section('page-title', $student->first_name . app()->getLocale() === 'sw' ? ' — Matokeo' : ' — Results')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('parent.child.results', $student) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
    <a href="{{ route('parent.child.report-card', [$student, $exam]) }}" class="btn-lsms-primary" target="_blank">
        <i class="bi bi-printer-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Chapisha Kadi' : 'Print Report Card' }}
    </a>
</div>

{{-- Student mini header --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <div class="d-flex align-items-center gap-14">
            <div class="child-avatar">{{ strtoupper(substr($student->first_name, 0, 1)) }}</div>
            <div>
                <h5 class="mb-0 fw-700">{{ $student->full_name }}</h5>
                <span class="text-muted small">{{ $student->admission_number }} &bull; {{ $student->stream?->full_name }}</span>
            </div>
        </div>
    </div>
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
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Divisheni' : 'Division' }}</span>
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
            <div class="stat-card-icon"><i class="bi bi-book-fill"></i></div>
            <div class="stat-card-body">
                <span class="stat-num">{{ $summary->subjects_count }}</span>
                <span class="stat-label">{{ app()->getLocale() === 'sw' ? 'Masomo' : 'Subjects' }}</span>
            </div>
        </div>
    </div>
</div>
@endif

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-table me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Alama kwa Somo' : 'Subject Marks' }}
            — <span class="text-primary">{{ $exam->local_name }}</span>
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
                        <th>{{ app()->getLocale() === 'sw' ? 'Maoni' : 'Remarks' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $i => $result)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="fw-600">{{ app()->getLocale() === 'sw' ? $result->subject->name_sw : $result->subject->name }}</span></td>
                        <td>
                            @if($result->marks !== null)
                                <span class="marks-display-pill">{{ number_format($result->marks, 1) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($result->grade)
                                <span class="grade-badge grade-{{ $result->grade }}">{{ $result->grade }}</span>
                            @else —
                            @endif
                        </td>
                        <td class="text-muted small">
                            @php $r = ['A'=>(app()->getLocale()==='sw'?'Bora Sana':'Excellent'),'B'=>(app()->getLocale()==='sw'?'Nzuri Sana':'Very Good'),'C'=>(app()->getLocale()==='sw'?'Wastani':'Average'),'D'=>(app()->getLocale()==='sw'?'Hafifu':'Below Average'),'F'=>(app()->getLocale()==='sw'?'Imefeli':'Fail')]; @endphp
                            {{ $r[$result->grade] ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">
                        <div class="empty-state"><i class="bi bi-inbox"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna alama.' : 'No marks available.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
