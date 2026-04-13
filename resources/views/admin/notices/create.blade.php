@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Tangazo Jipya' : 'New Notice')
@section('page-title', app()->getLocale() === 'sw' ? 'Andika Tangazo' : 'Write Notice')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-megaphone-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Tangazo Jipya' : 'New Notice' }}
        </h5>
        <a href="{{ route('admin.notices.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.notices.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Kichwa cha Tangazo' : 'Notice Title' }} *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="form-control-lsms @error('title') is-invalid @enderror"
                               placeholder="{{ app()->getLocale() === 'sw' ? 'Kichwa cha tangazo...' : 'Notice title...' }}" required>
                        @error('title')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Maudhui ya Tangazo' : 'Notice Content' }} *</label>
                        <textarea name="content" rows="5"
                                  class="form-control-lsms @error('content') is-invalid @enderror"
                                  placeholder="{{ app()->getLocale() === 'sw' ? 'Andika tangazo hapa...' : 'Write the notice content here...' }}"
                                  required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Walengwa' : 'Target Audience' }} *</label>
                        <select name="audience" class="form-select-lsms @error('audience') is-invalid @enderror" required>
                            <option value="all"      {{ old('audience')==='all'      ? 'selected':'' }}>{{ app()->getLocale() === 'sw' ? 'Wote' : 'Everyone' }}</option>
                            <option value="teachers" {{ old('audience')==='teachers' ? 'selected':'' }}>{{ app()->getLocale() === 'sw' ? 'Walimu' : 'Teachers' }}</option>
                            <option value="students" {{ old('audience')==='students' ? 'selected':'' }}>{{ app()->getLocale() === 'sw' ? 'Wanafunzi' : 'Students' }}</option>
                            <option value="parents"  {{ old('audience')==='parents'  ? 'selected':'' }}>{{ app()->getLocale() === 'sw' ? 'Wazazi' : 'Parents' }}</option>
                        </select>
                        @error('audience')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Muda wa Mwisho' : 'Expiry Date' }}</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="form-control-lsms">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end pb-1">
                    <label class="subject-check-label w-100">
                        <input type="checkbox" name="is_active" value="1" class="subject-check-input"
                               {{ old('is_active', true) ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Chapisha sasa hivi' : 'Publish immediately' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.notices.index') }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-send-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Tuma Tangazo' : 'Post Notice' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
