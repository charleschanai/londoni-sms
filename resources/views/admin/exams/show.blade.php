@extends('layouts.app')
@section('title', $exam->local_name)
@section('page-title', $exam->local_name)

@section('content')

{{-- Exam Header --}}
<div class="exam-detail-header mb-4">
    <div class="row align-items-center g-3">
        <div class="col-auto">
            <a href="{{ route('admin.exams.index') }}" class="btn-lsms-outline">
                <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
            </a>
        </div>
        <div class="col">
            <div class="exam-meta-pills">
                <span class="exam-meta-pill">
                    <i class="bi bi-calendar3 me-1"></i>{{ $exam->term->name ?? '' }}
                </span>
                <span class="exam-meta-pill">
                    <i class="bi bi-layers me-1"></i>{{ $exam->academicYear->name ?? '' }}
                </span>
                @if($exam->exam_date)
                <span class="exam-meta-pill">
                    <i class="bi bi-calendar-event me-1"></i>{{ $exam->exam_date->format('d/m/Y') }}
                </span>
                @endif
            </div>
        </div>
        <div class="col-auto d-flex gap-2">
            <form method="POST" action="{{ route('admin.exams.compute', $exam) }}">
                @csrf
                <button type="submit" class="btn-lsms-outline"
                        onclick="return confirm('{{ app()->getLocale() === 'sw' ? 'Hesabu matokeo yote?' : 'Recompute all results?' }}')">
                    <i class="bi bi-calculator-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Hesabu Matokeo' : 'Compute Results' }}
                </button>
            </form>
            @if($exam->is_published)
            <form method="POST" action="{{ route('admin.exams.unpublish', $exam) }}">
                @csrf
                <button type="submit" class="btn-lsms-outline text-warning">
                    <i class="bi bi-eye-slash-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Ficha' : 'Unpublish' }}
                </button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.exams.publish', $exam) }}">
                @csrf
                <button type="submit" class="btn-lsms-primary">
                    <i class="bi bi-send-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Chapisha Matokeo' : 'Publish Results' }}
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

{{-- Streams Results Table --}}
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-bar-chart-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Matokeo kwa Mikondo' : 'Results by Stream' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mkondo' : 'Stream' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Average' }}</th>
                        <th>Div I</th>
                        <th>Div II</th>
                        <th>Div III</th>
                        <th>Div IV</th>
                        <th>Div 0</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Tazama' : 'View' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($streams as $stream)
                    @php $stats = $streamStats[$stream->id] ?? ['total_students'=>0,'avg_marks'=>0,'highest'=>0,'lowest'=>0,'divisions'=>['I'=>0,'II'=>0,'III'=>0,'IV'=>0,'0'=>0]]; @endphp
                    <tr>
                        <td>
                            <span class="fw-600">{{ $stream->full_name }}</span>
                            @if($stream->combination)
                                <small class="d-block text-muted">{{ strtoupper($stream->combination) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="lsms-badge lsms-badge-blue">{{ $stream->students_count }}</span>
                        </td>
                        <td>
                            @if($stats['avg_marks'])
                                <span class="fw-700 text-primary">{{ number_format($stats['avg_marks'], 1) }}%</span>
                            @else —
                            @endif
                        </td>
                        <td><span class="div-badge div-I">{{ $stats['divisions']['I'] }}</span></td>
                        <td><span class="div-badge div-II">{{ $stats['divisions']['II'] }}</span></td>
                        <td><span class="div-badge div-III">{{ $stats['divisions']['III'] }}</span></td>
                        <td><span class="div-badge div-IV">{{ $stats['divisions']['IV'] }}</span></td>
                        <td><span class="div-badge div-0">{{ $stats['divisions']['0'] }}</span></td>
                        <td>
                            <a href="{{ route('admin.exams.stream-report', [$exam, $stream]) }}"
                               class="btn-sm-lsms">
                                <i class="bi bi-eye me-1"></i>
                                {{ app()->getLocale() === 'sw' ? 'Ripoti' : 'Report' }}
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
