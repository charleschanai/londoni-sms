@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Mwaka' : 'Add Academic Year')
@section('page-title', app()->getLocale() === 'sw' ? 'Ongeza Mwaka wa Masomo' : 'Add Academic Year')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title"><i class="bi bi-calendar2-plus-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mwaka' : 'Year Details' }}
        </h5>
        <a href="{{ route('admin.academic-years.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.academic-years.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mwaka (mf. 2024)' : 'Year Name (e.g. 2024)' }} *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control-lsms @error('name') is-invalid @enderror"
                               placeholder="2024" required>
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
                    <label class="subject-check-label" style="max-width:260px">
                        <input type="checkbox" name="is_current" value="1" class="subject-check-input"
                               {{ old('is_current') ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'sw' ? 'Weka kama mwaka wa sasa' : 'Set as current year' }}</span>
                    </label>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.academic-years.index') }}" class="btn-lsms-outline">
                        {{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi' : 'Save' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
