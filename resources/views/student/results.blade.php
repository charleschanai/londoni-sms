@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Matokeo Yangu' : 'My Results')
@section('page-title', app()->getLocale() === 'sw' ? 'Matokeo Yangu Yote' : 'All My Results')

@section('content')

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-clipboard2-check-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Mitihani Iliyochapishwa' : 'Published Examinations' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        @forelse($exams as $exam)
        @php
            $summary = \App\Models\ResultSummary::where('student_id', $student->id)
                ->where('exam_id', $exam->id)->first();
        @endphp
        <div class="exam-list-item exam-list-item-rich">
            <div class="eli-left">
                <div class="eli-icon">
                    <i class="bi bi-clipboard2-check-fill"></i>
                </div>
                <div>
                    <span class="fw-700">{{ $exam->local_name }}</span>
                    <div class="text-muted small mt-1">
                        <i class="bi bi-calendar3 me-1"></i>{{ $exam->term->name ?? '' }}
                        @if($exam->exam_date)
                        &bull; {{ $exam->exam_date->format('d/m/Y') }}
                        @endif
                    </div>
                </div>
            </div>

            @if($summary)
            <div class="eli-stats">
                <div class="eli-stat">
                    <span class="eli-val">{{ number_format($summary->average_marks, 1) }}%</span>
                    <span class="eli-lbl">{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</span>
                </div>
                <div class="eli-stat">
                    <span class="eli-val div-color-{{ strtolower($summary->division) }}">{{ $summary->division }}</span>
                    <span class="eli-lbl">Div</span>
                </div>
                <div class="eli-stat">
                    <span class="eli-val">{{ $summary->position ?? '—' }}</span>
                    <span class="eli-lbl">{{ app()->getLocale() === 'sw' ? 'Nafasi' : 'Pos' }}</span>
                </div>
            </div>
            @else
            <div class="text-muted small">{{ app()->getLocale() === 'sw' ? 'Matokeo hayajapatikana' : 'No results computed' }}</div>
            @endif

            <div class="eli-actions">
                <a href="{{ route('student.results.exam', $exam) }}" class="btn-sm-lsms">
                    <i class="bi bi-eye me-1"></i>{{ app()->getLocale() === 'sw' ? 'Ona' : 'View' }}
                </a>
                <a href="{{ route('student.report-card', $exam) }}" class="btn-sm-lsms btn-sm-outline" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="empty-state py-5">
            <i class="bi bi-clipboard2" style="font-size:3rem;opacity:0.3"></i>
            <h5 class="mt-3">{{ app()->getLocale() === 'sw' ? 'Hakuna Matokeo' : 'No Results Yet' }}</h5>
            <p class="text-muted">{{ app()->getLocale() === 'sw' ? 'Matokeo yatachapishwa na msimamizi.' : 'Results will be published by the administrator.' }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
