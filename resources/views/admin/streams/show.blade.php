@extends('layouts.app')
@section('title', $stream->full_name)
@section('page-title', $stream->full_name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div class="d-flex gap-2 flex-wrap">
        <span class="exam-meta-pill">
            <i class="bi bi-layers me-1"></i>
            {{ $stream->schoolClass->level_type === 'o_level' ? 'O-Level' : 'A-Level' }}
        </span>
        @if($stream->combination)
        <span class="exam-meta-pill">
            <i class="bi bi-collection me-1"></i>{{ strtoupper($stream->combination) }}
        </span>
        @endif
        @if($stream->classTeacher)
        <span class="exam-meta-pill">
            <i class="bi bi-person-workspace me-1"></i>{{ $stream->classTeacher->name }}
        </span>
        @endif
        <span class="exam-meta-pill">
            <i class="bi bi-people-fill me-1"></i>
            {{ $stream->students->count() }} {{ app()->getLocale() === 'sw' ? 'wanafunzi' : 'students' }}
        </span>
    </div>
    <a href="{{ route('admin.streams.index') }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
    </a>
</div>

<div class="row g-4">
    {{-- Assign Subjects --}}
    <div class="col-lg-7">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-book-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Panga Masomo' : 'Assign Subjects' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('admin.streams.assign-subjects', $stream) }}" class="lsms-form">
                    @csrf
                    <div class="subjects-assign-table">
                        <div class="sa-header">
                            <span>{{ app()->getLocale() === 'sw' ? 'Somo' : 'Subject' }}</span>
                            <span>{{ app()->getLocale() === 'sw' ? 'Chagua' : 'Include' }}</span>
                            <span>{{ app()->getLocale() === 'sw' ? 'Mwalimu' : 'Teacher' }}</span>
                        </div>
                        @php
                            $levelType       = $stream->schoolClass->level_type;
                            $assignedIds     = $stream->subjects->pluck('id')->toArray();
                            $assignedTeachers= $stream->subjects->pluck('pivot.teacher_id','id')->toArray();
                            $filteredSubjects= $allSubjects->filter(fn($s) => $s->level_type === $levelType || $s->level_type === 'both');
                        @endphp
                        @foreach($filteredSubjects as $subject)
                        <div class="sa-row">
                            <span class="sa-subject-name">
                                {{ app()->getLocale() === 'sw' ? $subject->name_sw : $subject->name }}
                                @if($subject->is_core)
                                    <span class="lsms-badge lsms-badge-orange" style="font-size:10px">Core</span>
                                @endif
                            </span>
                            <span>
                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                       class="subject-check-input"
                                       id="sub_{{ $subject->id }}"
                                       {{ in_array($subject->id, $assignedIds) ? 'checked' : '' }}>
                            </span>
                            <span>
                                <select name="teachers[{{ $subject->id }}]" class="form-select-lsms form-select-sm-lsms">
                                    <option value="">—</option>
                                    @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->user->id }}"
                                            {{ ($assignedTeachers[$subject->id] ?? null) == $teacher->user->id ? 'selected' : '' }}>
                                        {{ $teacher->full_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </span>
                        </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn-lsms-primary">
                            <i class="bi bi-floppy-fill me-2"></i>
                            {{ app()->getLocale() === 'sw' ? 'Hifadhi Masomo' : 'Save Subjects' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Students in Stream --}}
    <div class="col-lg-5">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-people-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }}
                    <span class="ms-2 lsms-badge lsms-badge-blue">{{ $stream->students->count() }}</span>
                </h5>
            </div>
            <div class="lsms-card-body p-0" style="max-height:480px;overflow-y:auto">
                @forelse($stream->students as $student)
                <div class="stream-student-row">
                    <div class="table-student">
                        <div class="table-avatar table-avatar-sm"
                             style="background:{{ $student->gender === 'female' ? '#be185d' : '#1e40af' }}">
                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <span class="fw-600 small">{{ $student->full_name }}</span>
                            <br><code class="adm-code" style="font-size:10px">{{ $student->admission_number }}</code>
                        </div>
                    </div>
                    <a href="{{ route('admin.students.show', $student) }}" class="action-btn action-btn-info">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                </div>
                @empty
                <div class="empty-state py-4">
                    <i class="bi bi-person-slash"></i>
                    <p>{{ app()->getLocale() === 'sw' ? 'Hakuna wanafunzi.' : 'No students yet.' }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
