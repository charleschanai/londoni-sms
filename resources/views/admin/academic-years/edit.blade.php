@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Hariri Mwaka' : 'Edit Year')
@section('page-title', app()->getLocale() === 'sw' ? 'Hariri Mwaka wa Masomo' : 'Edit Academic Year')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-pencil-square me-2"></i>{{ $academicYear->name }}</h5>
        <a href="{{ route('admin.academic-years.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.academic-years.update', $academicYear) }}" class="lsms-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Year Name' }} *</label>
                        <input type="text" name="name" value="{{ old('name', $academicYear->name) }}"
                               class="form-control-lsms @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaanza' : 'Start Date' }} *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $academicYear->start_date->format('Y-m-d')) }}"
                               class="form-control-lsms" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaisha' : 'End Date' }} *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $academicYear->end_date->format('Y-m-d')) }}"
                               class="form-control-lsms" required>
                    </div>
                </div>
                <div class="col-12">
                    <label class="subject-check-label" style="max-width:260px">
                        <input type="checkbox" name="is_current" value="1" class="subject-check-input"
                               {{ old('is_current', $academicYear->is_current) ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Mwaka wa Sasa' : 'Current Year' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.academic-years.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ app()->getLocale() === 'sw' ? 'Sasisha' : 'Update' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
