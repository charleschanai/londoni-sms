@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Hariri Muhula' : 'Edit Term')
@section('page-title', app()->getLocale() === 'sw' ? 'Hariri Muhula' : 'Edit Term')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-pencil-square me-2"></i>{{ $term->name }}</h5>
        <a href="{{ route('admin.terms.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.terms.update', $term) }}" class="lsms-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka' : 'Academic Year' }} *</label>
                        <select name="academic_year_id" class="form-select-lsms" required>
                            @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ $term->academic_year_id == $ay->id ? 'selected' : '' }}>
                                {{ $ay->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina' : 'Name' }} *</label>
                        <select name="name" class="form-select-lsms" required>
                            <option value="Term I"   {{ $term->name === 'Term I'   ? 'selected' : '' }}>Term I</option>
                            <option value="Term II"  {{ $term->name === 'Term II'  ? 'selected' : '' }}>Term II</option>
                            <option value="Term III" {{ $term->name === 'Term III' ? 'selected' : '' }}>Term III</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaanza' : 'Start Date' }} *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $term->start_date->format('Y-m-d')) }}" class="form-control-lsms" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Unaisha' : 'End Date' }} *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $term->end_date->format('Y-m-d')) }}" class="form-control-lsms" required>
                    </div>
                </div>
                <div class="col-12">
                    <label class="subject-check-label" style="max-width:280px">
                        <input type="checkbox" name="is_current" value="1" class="subject-check-input"
                               {{ $term->is_current ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Muhula Unaoendelea' : 'Current Term' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.terms.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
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
