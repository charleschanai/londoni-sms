@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Hariri Somo' : 'Edit Subject')
@section('page-title', app()->getLocale() === 'sw' ? 'Hariri Somo' : 'Edit Subject')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-pencil-square me-2"></i>{{ $subject->name }}</h5>
        <a href="{{ route('admin.subjects.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="lsms-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (EN)' : 'Name (EN)' }} *</label>
                        <input type="text" name="name" value="{{ old('name', $subject->name) }}"
                               class="form-control-lsms @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (SW)' : 'Name (SW)' }} *</label>
                        <input type="text" name="name_sw" value="{{ old('name_sw', $subject->name_sw) }}"
                               class="form-control-lsms @error('name_sw') is-invalid @enderror" required>
                        @error('name_sw')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Kanuni' : 'Code' }} *</label>
                        <input type="text" name="code" value="{{ old('code', $subject->code) }}"
                               class="form-control-lsms @error('code') is-invalid @enderror" required>
                        @error('code')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Ngazi' : 'Level' }} *</label>
                        <select name="level_type" class="form-select-lsms" required>
                            <option value="o_level" {{ $subject->level_type === 'o_level' ? 'selected' : '' }}>O-Level</option>
                            <option value="a_level" {{ $subject->level_type === 'a_level' ? 'selected' : '' }}>A-Level</option>
                            <option value="both"    {{ $subject->level_type === 'both'    ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Zote Mbili' : 'Both' }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end pb-1">
                    <label class="subject-check-label w-100">
                        <input type="checkbox" name="is_core" value="1" class="subject-check-input"
                               {{ $subject->is_core ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Core Subject' : 'Core Subject' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.subjects.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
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
