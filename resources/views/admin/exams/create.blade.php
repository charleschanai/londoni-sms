@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Unda Mtihani' : 'Create Exam')
@section('page-title', app()->getLocale() === 'sw' ? 'Unda Mtihani Mpya' : 'Create New Exam')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-clipboard2-plus-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mtihani' : 'Exam Details' }}
        </h5>
        <a href="{{ route('admin.exams.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.exams.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (Kiingereza)' : 'Name (English)' }} *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control-lsms @error('name') is-invalid @enderror"
                               placeholder="e.g. Midterm Examination" required>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (Kiswahili)' : 'Name (Kiswahili)' }} *</label>
                        <input type="text" name="name_sw" value="{{ old('name_sw') }}"
                               class="form-control-lsms @error('name_sw') is-invalid @enderror"
                               placeholder="mf. Mtihani wa Katikati ya Muhula" required>
                        @error('name_sw')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Aina ya Mtihani' : 'Exam Type' }} *</label>
                        <select name="type" class="form-select-lsms @error('type') is-invalid @enderror" required>
                            <option value="">--</option>
                            <option value="midterm"  {{ old('type')==='midterm'  ? 'selected':'' }}>Midterm</option>
                            <option value="terminal" {{ old('type')==='terminal' ? 'selected':'' }}>Terminal</option>
                            <option value="annual"   {{ old('type')==='annual'   ? 'selected':'' }}>Annual</option>
                            <option value="mock"     {{ old('type')==='mock'     ? 'selected':'' }}>Mock</option>
                            <option value="cat"      {{ old('type')==='cat'      ? 'selected':'' }}>CAT</option>
                        </select>
                        @error('type')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Mtihani' : 'Exam Date' }}</label>
                        <input type="date" name="exam_date" value="{{ old('exam_date') }}" class="form-control-lsms">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka wa Masomo' : 'Academic Year' }} *</label>
                        <select name="academic_year_id" class="form-select-lsms @error('academic_year_id') is-invalid @enderror" required>
                            <option value="">--</option>
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id', $ay->is_current ? $ay->id : '') == $ay->id ? 'selected' : '' }}>
                                {{ $ay->name }} {{ $ay->is_current ? '✓' : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Muhula' : 'Term' }} *</label>
                        <select name="term_id" class="form-select-lsms @error('term_id') is-invalid @enderror" required>
                            <option value="">--</option>
                            @foreach($terms as $term)
                            <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                                {{ $term->name }} ({{ $term->academicYear->name ?? '' }})
                            </option>
                            @endforeach
                        </select>
                        @error('term_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.exams.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Mtihani' : 'Create Exam' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
