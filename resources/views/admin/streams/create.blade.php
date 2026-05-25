@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mkondo Mpya' : 'New Stream')
@section('page-title', app()->getLocale() === 'sw' ? 'Unda Mkondo Mpya' : 'Create New Stream')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-diagram-3-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mkondo' : 'Stream Details' }}
        </h5>
        <a href="{{ route('admin.streams.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.streams.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Darasa' : 'Class' }} *</label>
                        <select name="class_id" id="classSelect" class="form-select-lsms @error('class_id') is-invalid @enderror" required>
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Darasa' : 'Select Class' }} --</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}"
                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('class_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Herufi ya Mkondo' : 'Stream Letter' }} *</label>
                        <select name="name" class="form-select-lsms @error('name') is-invalid @enderror" required>
                            <option value="">--</option>
                            @foreach(['A','B','C'] as $letter)
                            <option value="{{ $letter }}" {{ old('name') === $letter ? 'selected' : '' }}>{{ $letter }}</option>
                            @endforeach
                        </select>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.streams.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Darasa' : 'Class' }} *</label>
                        <select name="class_id" id="classSelect" class="form-select-lsms @error('class_id') is-invalid @enderror" required>
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Darasa' : 'Select Class' }} --</option>
                            <optgroup label="O-Level">
                                @foreach($classes->where('level_type','o_level') as $class)
                                <option value="{{ $class->id }}" data-level="{{ $class->level_type }}"
                                        {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="A-Level">
                                @foreach($classes->where('level_type','a_level') as $class)
                                <option value="{{ $class->id }}" data-level="{{ $class->level_type }}"
                                        {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('class_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Herufi ya Mkondo' : 'Stream Letter' }} *</label>
                        <select name="name" class="form-select-lsms @error('name') is-invalid @enderror" required>
                            <option value="">--</option>
                            @foreach(['A','B','C','D','E','F'] as $letter)
                            <option value="{{ $letter }}" {{ old('name') === $letter ? 'selected' : '' }}>{{ $letter }}</option>
                            @endforeach
                        </select>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Academic Year' }} *</label>
                        <select name="academic_year_id" class="form-select-lsms @error('academic_year_id') is-invalid @enderror" required>
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id', ($ay->is_current ? $ay->id : '')) == $ay->id ? 'selected' : '' }}>
                                {{ $ay->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwalimu wa Darasa' : 'Class Teacher' }}</label>
                        <select name="class_teacher_id" class="form-select-lsms">
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Mwalimu' : 'Select Teacher' }} --</option>
                            @foreach($teachers as $teacher)
                            <option value="{{ $teacher->user->id }}" {{ old('class_teacher_id') == $teacher->user->id ? 'selected' : '' }}>
                                {{ $teacher->full_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.streams.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Mkondo' : 'Create Stream' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div></div>
@endsection
@endsection
