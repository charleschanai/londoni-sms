@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ingiza Alama' : 'Enter Marks')
@section('page-title', app()->getLocale() === 'sw' ? 'Ingiza Alama za Wanafunzi' : 'Student Marks Entry')

@section('content')

<div class="lsms-card mb-4">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-funnel-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Chagua Mkondo, Somo na Mtihani' : 'Select Stream, Subject & Exam' }}
        </h5>
    </div>
    <div class="lsms-card-body">
        <form method="GET" action="{{ route('teacher.results.enter') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mkondo' : 'Stream' }} *</label>
                <select name="stream_id" id="streamSelect" class="form-select-lsms" required>
                    <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Mkondo' : 'Select Stream' }} --</option>
                    @foreach($assignments->unique('stream_id') as $as)
                    <option value="{{ $as->stream_id }}" {{ request('stream_id') == $as->stream_id ? 'selected' : '' }}>
                        {{ $as->class_name }} {{ $as->stream_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Somo' : 'Subject' }} *</label>
                <select name="subject_id" class="form-select-lsms" required>
                    <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Somo' : 'Select Subject' }} --</option>
                    @foreach($assignments->unique('subject_id') as $as)
                    <option value="{{ $as->subject_id }}" {{ request('subject_id') == $as->subject_id ? 'selected' : '' }}>
                        {{ app()->getLocale() === 'sw' ? $as->subject_name_sw : $as->subject_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mtihani' : 'Exam' }} *</label>
                <select name="exam_id" class="form-select-lsms" required>
                    <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua' : 'Select' }} --</option>
                    @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                        {{ $exam->local_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn-lsms-primary w-100">
                    <i class="bi bi-arrow-right-circle-fill"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Assignment Table --}}
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-table me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Masomo Yaliyopewa' : 'My Assigned Subjects' }}
        </h5>
    </div>
    <div class="lsms-card-body p-0">
        <div class="table-responsive">
            <table class="lsms-table">
                <thead>
                    <tr>
                        <th>{{ app()->getLocale() === 'sw' ? 'Darasa' : 'Class' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Mkondo' : 'Stream' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Somo' : 'Subject' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Ngazi' : 'Level' }}</th>
                        <th>{{ app()->getLocale() === 'sw' ? 'Vitendo' : 'Action' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $as)
                    <tr>
                        <td>{{ $as->class_name }}</td>
                        <td><span class="lsms-badge lsms-badge-blue">{{ $as->stream_name }}</span></td>
                        <td>
                            <span class="fw-600">
                                {{ app()->getLocale() === 'sw' ? $as->subject_name_sw : $as->subject_name }}
                            </span>
                        </td>
                        <td>
                            <span class="lsms-badge {{ $as->level_type === 'o_level' ? 'lsms-badge-green' : 'lsms-badge-orange' }}">
                                {{ $as->level_type === 'o_level' ? 'O-Level' : 'A-Level' }}
                            </span>
                        </td>
                        <td>
                            @if($exams->count())
                            <a href="{{ route('teacher.results.enter', ['stream_id'=>$as->stream_id,'subject_id'=>$as->subject_id,'exam_id'=>$exams->first()->id]) }}"
                               class="btn-sm-lsms">
                                <i class="bi bi-pencil-square me-1"></i>
                                {{ app()->getLocale() === 'sw' ? 'Ingiza' : 'Enter Marks' }}
                            </a>
                            @else
                            <span class="text-muted small">{{ app()->getLocale() === 'sw' ? 'Hakuna mitihani' : 'No exams available' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5">
                        <div class="empty-state">
                            <i class="bi bi-book"></i>
                            <p>{{ app()->getLocale() === 'sw' ? 'Hujapewa masomo yoyote bado.' : 'No subjects assigned yet.' }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
