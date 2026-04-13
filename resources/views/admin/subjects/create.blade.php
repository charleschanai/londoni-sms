@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Somo' : 'Add Subject')
@section('page-title', app()->getLocale() === 'sw' ? 'Ongeza Somo Jipya' : 'Add New Subject')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-book-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Somo' : 'Subject Details' }}
        </h5>
        <a href="{{ route('admin.subjects.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.subjects.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (Kiingereza)' : 'Name (English)' }} *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control-lsms @error('name') is-invalid @enderror"
                               placeholder="e.g. Mathematics" required>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina (Kiswahili)' : 'Name (Kiswahili)' }} *</label>
                        <input type="text" name="name_sw" value="{{ old('name_sw') }}"
                               class="form-control-lsms @error('name_sw') is-invalid @enderror"
                               placeholder="mf. Hisabati" required>
                        @error('name_sw')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Kanuni Fupi' : 'Subject Code' }} *</label>
                        <input type="text" name="code" value="{{ old('code') }}"
                               class="form-control-lsms @error('code') is-invalid @enderror"
                               placeholder="e.g. MTH" style="text-transform:uppercase" required>
                        @error('code')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Ngazi' : 'Level' }} *</label>
                        <select name="level_type" class="form-select-lsms @error('level_type') is-invalid @enderror" required>
                            <option value="">--</option>
                            <option value="o_level" {{ old('level_type')==='o_level' ? 'selected' : '' }}>O-Level</option>
                            <option value="a_level" {{ old('level_type')==='a_level' ? 'selected' : '' }}>A-Level</option>
                            <option value="both"    {{ old('level_type')==='both'    ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Zote Mbili' : 'Both' }}</option>
                        </select>
                        @error('level_type')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end pb-1">
                    <label class="subject-check-label w-100">
                        <input type="checkbox" name="is_core" value="1" class="subject-check-input"
                               {{ old('is_core') ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Somo la Lazima (Core)' : 'Core Subject' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.subjects.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Somo' : 'Save Subject' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
