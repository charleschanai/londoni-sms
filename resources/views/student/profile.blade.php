@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wasifu Wangu' : 'My Profile')
@section('page-title', app()->getLocale() === 'sw' ? 'Wasifu Wangu' : 'My Profile')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="lsms-card-body text-center py-4">
                <div class="profile-photo-wrap mb-3">
                    <img src="{{ auth()->user()->profile_photo_url }}" class="profile-photo-lg" alt="">
                    <div class="profile-role-badge">
                        <i class="bi bi-person-badge-fill"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mwanafunzi' : 'Student' }}
                    </div>
                </div>
                <h4 class="fw-700 mb-1">{{ $student?->full_name ?? auth()->user()->name }}</h4>
                <code class="adm-code">{{ $student?->admission_number }}</code>
                @if($student?->stream)
                <div class="mt-2">
                    <span class="lsms-badge lsms-badge-blue">{{ $student->stream->full_name }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-gear-fill me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Mipangilio ya Akaunti' : 'Account Settings' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('student.profile') }}" enctype="multipart/form-data" class="lsms-form">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Lugha' : 'Language' }}</label>
                                <select name="language" class="form-select-lsms">
                                    <option value="sw" {{ auth()->user()->language === 'sw' ? 'selected' : '' }}>Kiswahili</option>
                                    <option value="en" {{ auth()->user()->language === 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Pakia Picha' : 'Upload Photo' }}</label>
                                <input type="file" name="profile_photo" accept="image/*" class="form-control-lsms">
                            </div>
                        </div>
                        <div class="col-12"><h6 class="form-section-title"><i class="bi bi-lock me-2"></i>{{ app()->getLocale() === 'sw' ? 'Badilisha Neno la Siri' : 'Change Password' }}</h6></div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Neno la Zamani' : 'Current Password' }}</label>
                                <input type="password" name="current_password"
                                       class="form-control-lsms @error('current_password') is-invalid @enderror">
                                @error('current_password')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Neno Jipya' : 'New Password' }}</label>
                                <input type="password" name="new_password" class="form-control-lsms">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Thibitisha' : 'Confirm' }}</label>
                                <input type="password" name="new_password_confirmation" class="form-control-lsms">
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn-lsms-primary">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ app()->getLocale() === 'sw' ? 'Hifadhi' : 'Save Changes' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
