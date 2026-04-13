@extends('layouts.app')
@section('title', $student->full_name)
@section('page-title', $student->full_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex gap-2">
        <a href="{{ route('admin.students.index') }}" class="btn-lsms-outline">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
        <a href="{{ route('admin.students.edit', $student) }}" class="btn-lsms-primary">
            <i class="bi bi-pencil-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Hariri' : 'Edit' }}
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Info Card --}}
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="student-profile-header">
                <div class="student-avatar-lg">{{ strtoupper(substr($student->first_name, 0, 1)) }}</div>
                <h4 class="student-profile-name">{{ $student->full_name }}</h4>
                <span class="student-adm-badge">{{ $student->admission_number }}</span>
                @if($student->stream)
                    <div class="student-class-badge mt-2">
                        <i class="bi bi-diagram-3-fill me-1"></i>{{ $student->stream->full_name }}
                    </div>
                @endif
            </div>
            <div class="student-profile-details">
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email' }}</span>
                    <span class="detail-value small">{{ $student->user->email }}</span>
                </div>
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }}</span>
                    <span class="detail-value">
                        <span class="gender-badge gender-{{ $student->gender }}">
                            {{ $student->gender === 'male' ? (app()->getLocale() === 'sw' ? 'Mvulana' : 'Male') : (app()->getLocale() === 'sw' ? 'Msichana' : 'Female') }}
                        </span>
                    </span>
                </div>
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Kuzaliwa' : 'Date of Birth' }}</span>
                    <span class="detail-value">{{ $student->date_of_birth->format('d/m/Y') }}</span>
                </div>
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Alikuja' : 'Admitted' }}</span>
                    <span class="detail-value">{{ $student->admission_date->format('d/m/Y') }}</span>
                </div>
                @if($student->parent)
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Mzazi' : 'Parent' }}</span>
                    <span class="detail-value small">{{ $student->parent->name }}</span>
                </div>
                @endif
                @if($student->address)
                <div class="profile-detail-row">
                    <span class="detail-label">{{ app()->getLocale() === 'sw' ? 'Makazi' : 'Address' }}</span>
                    <span class="detail-value small">{{ $student->address }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Promote Student --}}
        <div class="lsms-card mt-4">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-arrow-up-circle-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Pandisha Darasa' : 'Promote Student' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('admin.students.promote', $student) }}" class="lsms-form">
                    @csrf
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mkondo Mpya' : 'New Stream' }}</label>
                        <select name="new_stream_id" class="form-select-lsms" required>
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua' : 'Select' }} --</option>
                            @foreach(\App\Models\Stream::with('schoolClass')->get() as $s)
                                @if($s->id !== $student->current_stream_id)
                                <option value="{{ $s->id }}">{{ $s->full_name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-lsms-primary w-100"
                            onclick="return confirm('{{ app()->getLocale() === 'sw' ? 'Pandisha mwanafunzi?' : 'Promote student?' }}')">
                        <i class="bi bi-arrow-up-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Pandisha' : 'Promote' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Results History --}}
    <div class="col-lg-8">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-award-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Historia ya Matokeo' : 'Results History' }}
                </h5>
            </div>
            <div class="lsms-card-body p-0">
                @forelse($student->summaries->sortByDesc('id') as $summary)
                <div class="result-history-row">
                    <div class="rh-exam">
                        <span class="fw-600">{{ $summary->exam->local_name }}</span>
                        <span class="text-muted small d-block">{{ $summary->exam->term->name ?? '' }}</span>
                    </div>
                    <div class="rh-stats">
                        <div class="rh-stat">
                            <span class="rh-val">{{ number_format($summary->average_marks, 1) }}%</span>
                            <span class="rh-lbl">{{ app()->getLocale() === 'sw' ? 'Wastani' : 'Avg' }}</span>
                        </div>
                        <div class="rh-stat">
                            <span class="rh-val div-badge-{{ $summary->division }}">{{ $summary->division }}</span>
                            <span class="rh-lbl">Div</span>
                        </div>
                        <div class="rh-stat">
                            <span class="rh-val">{{ $summary->position ?? '—' }}</span>
                            <span class="rh-lbl">{{ app()->getLocale() === 'sw' ? 'Nafasi' : 'Pos' }}</span>
                        </div>
                    </div>
                    <div class="rh-actions">
                        @if($summary->exam->is_published)
                        <a href="{{ route('admin.exams.stream-report', [$summary->exam_id, $summary->stream_id]) }}"
                           class="btn-sm-lsms">
                            <i class="bi bi-eye me-1"></i>{{ app()->getLocale() === 'sw' ? 'Ripoti' : 'Report' }}
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty-state py-5">
                    <i class="bi bi-clipboard2"></i>
                    <p>{{ app()->getLocale() === 'sw' ? 'Hakuna matokeo bado.' : 'No results yet.' }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
