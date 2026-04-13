@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Unda Kazi Mpya' : 'Create Assignment')
@section('page-title', app()->getLocale() === 'sw' ? 'Unda Kazi ya Nyumbani' : 'Create New Assignment')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

<div class="row justify-content-center"><div class="col-lg-8">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-journal-plus me-2"></i>
            {{ $sw ? 'Taarifa za Kazi' : 'Assignment Details' }}
        </h5>
        <a href="{{ route('teacher.assignments.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('teacher.assignments.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Kichwa cha Kazi' : 'Assignment Title' }} *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="form-control-lsms @error('title') is-invalid @enderror"
                               placeholder="{{ $sw ? 'mf. Fanya mazoezi ya chapter 5' : 'e.g. Complete exercises chapter 5' }}" required>
                        @error('title')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Maelezo ya Kazi' : 'Description' }}</label>
                        <textarea name="description" rows="3" class="form-control-lsms"
                                  placeholder="{{ $sw ? 'Maelezo ya kina ya kazi...' : 'Detailed instructions...' }}">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Somo' : 'Subject' }} *</label>
                        <select name="subject_id" class="form-select-lsms @error('subject_id') is-invalid @enderror" required>
                            <option value="">-- {{ $sw ? 'Chagua Somo' : 'Select Subject' }} --</option>
                            @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $sw ? $subject->name_sw : $subject->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('subject_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Darasa / Mkondo' : 'Class / Stream' }} *</label>
                        <select name="stream_id" class="form-select-lsms @error('stream_id') is-invalid @enderror" required>
                            <option value="">-- {{ $sw ? 'Chagua Darasa' : 'Select Class' }} --</option>
                            @foreach($streams as $stream)
                            <option value="{{ $stream->id }}" {{ old('stream_id') == $stream->id ? 'selected' : '' }}>
                                {{ $stream->full_name }}
                            </option>
                            @endforeach
                        </select>
                        @error('stream_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ $sw ? 'Tarehe ya Mwisho (Deadline)' : 'Deadline' }} *</label>
                        <input type="date" name="deadline"
                               value="{{ old('deadline', now()->addDays(7)->format('Y-m-d')) }}"
                               min="{{ now()->format('Y-m-d') }}"
                               class="form-control-lsms @error('deadline') is-invalid @enderror" required>
                        @error('deadline')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('teacher.assignments.index') }}" class="btn-lsms-outline">
                        {{ $sw ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ $sw ? 'Tuma Kazi' : 'Post Assignment' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection