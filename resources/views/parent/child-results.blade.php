@extends('layouts.app')
@section('title', $student->full_name)
@section('page-title', $student->first_name . (app()->getLocale() === 'sw' ? ' — Matokeo Yote' : ' — All Results'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('parent.dashboard') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
</div>

{{-- Student info card --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <div class="child-avatar">{{ strtoupper(substr($student->first_name, 0, 1)) }}</div>
            <div>
                <h4 class="fw-700 mb-0">{{ $student->full_name }}</h4>
                <span class="text-muted">{{ $student->admission_number }}</span>
                @if($student->stream)
                <span class="lsms-badge lsms-badge-blue ms-2">{{ $student->stream->full_name }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-clipboard2-check-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Mitihani Iliyochapishwa' : 'Published Exams' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        @forelse($exams as $exam)
        <div class="exam-list-item">
            <div class="exam-info">
                <span class="exam-name fw-600">{{ $exam->local_name }}</span>
                <span class="text-muted small d-block">
                    {{ $exam->term->name ?? '' }} &bull; {{ $exam->academicYear->name ?? '' }}
                    @if($exam->exam_date) &bull; {{ $exam->exam_date->format('d/m/Y') }} @endif
                </span>
            </div>
            <div class="exam-actions">
                <a href="{{ route('parent.child.results.exam', [$student, $exam]) }}" class="btn-sm-lsms">
                    <i class="bi bi-eye me-1"></i>{{ app()->getLocale() === 'sw' ? 'Ona' : 'View' }}
                </a>
                <a href="{{ route('parent.child.report-card', [$student, $exam]) }}" class="btn-sm-lsms btn-sm-outline" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="empty-state py-5">
            <i class="bi bi-clipboard2"></i>
            <p>{{ app()->getLocale() === 'sw' ? 'Hakuna matokeo yaliyochapishwa bado.' : 'No published results yet.' }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
