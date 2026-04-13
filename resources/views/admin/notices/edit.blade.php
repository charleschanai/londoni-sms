@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Hariri Tangazo' : 'Edit Notice')
@section('page-title', app()->getLocale() === 'sw' ? 'Hariri Tangazo' : 'Edit Notice')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-pencil-square me-2"></i>{{ Str::limit($notice->title, 40) }}</h5>
        <a href="{{ route('admin.notices.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.notices.update', $notice) }}" class="lsms-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Kichwa' : 'Title' }} *</label>
                        <input type="text" name="title" value="{{ old('title', $notice->title) }}"
                               class="form-control-lsms @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Maudhui' : 'Content' }} *</label>
                        <textarea name="content" rows="5" class="form-control-lsms" required>{{ old('content', $notice->content) }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Walengwa' : 'Audience' }} *</label>
                        <select name="audience" class="form-select-lsms" required>
                            <option value="all"      {{ $notice->audience === 'all'      ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Wote' : 'Everyone' }}</option>
                            <option value="teachers" {{ $notice->audience === 'teachers' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Walimu' : 'Teachers' }}</option>
                            <option value="students" {{ $notice->audience === 'students' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }}</option>
                            <option value="parents"  {{ $notice->audience === 'parents'  ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Wazazi' : 'Parents' }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Muda wa Mwisho' : 'Expiry Date' }}</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at', $notice->expires_at?->format('Y-m-d')) }}" class="form-control-lsms">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end pb-1">
                    <label class="subject-check-label w-100">
                        <input type="checkbox" name="is_active" value="1" class="subject-check-input"
                               {{ $notice->is_active ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Hai (Active)' : 'Active' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.notices.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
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
