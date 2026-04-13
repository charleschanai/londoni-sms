@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Muhula' : 'Add Term')
@section('page-title', app()->getLocale() === 'sw' ? 'Ongeza Muhula Mpya' : 'Add New Term')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-calendar-plus me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Muhula' : 'Term Details' }}
        </h5>
        <a href="{{ route('admin.terms.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.terms.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka wa Masomo' : 'Academic Year' }} *</label>
                        <select name="academic_year_id" class="form-select-lsms @error('academic_year_id') is-invalid @enderror" required>
                            <option value="">--</option>
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id') == $ay->id ? 'selected' : ($ay->is_current ? 'selected' : '') }}>
                                {{ $ay->name }} {{ $ay->is_current ? '(Current)' : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Muhula' : 'Term Name' }} *</label>
                        <select name="name" class="form-select-lsms @error('name') is-invalid @enderror" required>
                            <option value="">--</option>
                            <option value="Term I"   {{ old('name') === 'Term I'   ? 'selected' : '' }}>Term I</option>
                            <option value="Term II"  {{ old('name') === 'Term II'  ? 'selected' : '' }}>Term II</option>
                            <option value="Term III" {{ old('name') === 'Term III' ? 'selected' : '' }}>Term III</option>
                        </select>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaanza' : 'Start Date' }} *</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                               class="form-control-lsms @error('start_date') is-invalid @enderror" required>
                        @error('start_date')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaisha' : 'End Date' }} *</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}"
                               class="form-control-lsms @error('end_date') is-invalid @enderror" required>
                        @error('end_date')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-12">
                    <label class="subject-check-label" style="max-width:280px">
                        <input type="checkbox" name="is_current" value="1" class="subject-check-input"
                               {{ old('is_current') ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Weka kama muhula unaoendelea' : 'Set as current term' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.terms.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Muhula' : 'Save Term' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
