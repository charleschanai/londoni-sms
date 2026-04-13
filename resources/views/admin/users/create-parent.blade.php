@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Mzazi' : 'Add Parent')
@section('page-title', app()->getLocale() === 'sw' ? 'Sajili Mzazi/Mlezi Mpya' : 'Register New Parent/Guardian')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-person-hearts me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mzazi' : 'Parent Information' }}
        </h5>
        <a href="{{ route('admin.users.index', ['role'=>'parent']) }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.users.store-parent') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina Kamili' : 'Full Name' }} *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control-lsms @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email' }} *</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control-lsms @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Simu' : 'Phone' }}</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control-lsms">
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-person-badge me-1"></i>
                            {{ app()->getLocale() === 'sw' ? 'Watoto (Chagua)' : 'Link Children' }}
                        </label>
                        <div class="subjects-checkboxes">
                            @foreach($students as $student)
                            <label class="subject-check-label">
                                <input type="checkbox" name="students[]" value="{{ $student->id }}"
                                       {{ in_array($student->id, old('students', [])) ? 'checked' : '' }}
                                       class="subject-check-input">
                                <span>{{ $student->full_name }}</span>
                                <small class="text-muted">({{ $student->admission_number }})</small>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.users.index', ['role'=>'parent']) }}" class="btn-lsms-outline">
                        {{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Mzazi' : 'Register Parent' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
