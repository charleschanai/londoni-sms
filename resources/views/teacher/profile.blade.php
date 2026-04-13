@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Wasifu Wangu' : 'My Profile')
@section('page-title', app()->getLocale() === 'sw' ? 'Wasifu Wangu' : 'My Profile')

@section('content')
<div class="row g-4">
    {{-- Profile Card --}}
    <div class="col-lg-4">
        <div class="lsms-card">
            <div class="lsms-card-body text-center py-4">
                <div class="profile-photo-wrap mb-3">
                    <img src="{{ auth()->user()->profile_photo_url }}" class="profile-photo-lg" alt="avatar">
                    <div class="profile-role-badge">
                        <i class="bi bi-person-workspace"></i>
                        {{ app()->getLocale() === 'sw' ? 'Mwalimu' : 'Teacher' }}
                    </div>
                </div>
                <h4 class="fw-700 mb-1">{{ $teacher?->full_name ?? auth()->user()->name }}</h4>
                <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>
                @if($teacher?->employee_id)
                <code class="adm-code">{{ $teacher->employee_id }}</code>
                @endif
                @if($teacher?->qualification)
                <p class="mt-2 small text-muted">{{ $teacher->qualification }}</p>
                @endif

                <div class="profile-subjects mt-3">
                    @foreach(auth()->user()->teacher?->subjects ?? collect() as $subject)
                        <span class="lsms-badge lsms-badge-blue mb-1">
                            {{ app()->getLocale() === 'sw' ? $subject->name_sw : $subject->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Form --}}
    <div class="col-lg-8">
        <div class="lsms-card">
            <div class="lsms-card-header">
                <h5 class="lsms-card-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    {{ app()->getLocale() === 'sw' ? 'Sasisha Taarifa' : 'Update Information' }}
                </h5>
            </div>
            <div class="lsms-card-body">
                <form method="POST" action="{{ route('teacher.profile.update') }}" enctype="multipart/form-data" class="lsms-form">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Simu' : 'Phone' }}</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                       class="form-control-lsms">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Lugha' : 'Language' }}</label>
                                <select name="language" class="form-select-lsms">
                                    <option value="sw" {{ auth()->user()->language === 'sw' ? 'selected':'' }}>Kiswahili</option>
                                    <option value="en" {{ auth()->user()->language === 'en' ? 'selected':'' }}>English</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Sifa / Elimu' : 'Qualification' }}</label>
                                <input type="text" name="qualification"
                                       value="{{ old('qualification', $teacher?->qualification) }}"
                                       class="form-control-lsms"
                                       placeholder="e.g. B.Ed Mathematics">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Makazi' : 'Address' }}</label>
                                <textarea name="address" rows="2" class="form-control-lsms">{{ old('address', $teacher?->address) }}</textarea>
                            </div>
                        </div>

                        <div class="col-12"><h6 class="form-section-title"><i class="bi bi-image me-2"></i>{{ app()->getLocale() === 'sw' ? 'Picha ya Wasifu' : 'Profile Photo' }}</h6></div>
                        <div class="col-12">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Pakia Picha Mpya' : 'Upload New Photo' }}</label>
                                <input type="file" name="profile_photo" accept="image/*" class="form-control-lsms">
                            </div>
                        </div>

                        <div class="col-12"><h6 class="form-section-title"><i class="bi bi-lock me-2"></i>{{ app()->getLocale() === 'sw' ? 'Badilisha Neno la Siri' : 'Change Password' }}</h6></div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Neno la Sasa' : 'Current Password' }}</label>
                                <input type="password" name="current_password"
                                       class="form-control-lsms @error('current_password') is-invalid @enderror"
                                       placeholder="••••••••">
                                @error('current_password')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Neno Jipya' : 'New Password' }}</label>
                                <input type="password" name="new_password"
                                       class="form-control-lsms" placeholder="••••••••">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-lsms">
                                <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Thibitisha' : 'Confirm' }}</label>
                                <input type="password" name="new_password_confirmation"
                                       class="form-control-lsms" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn-lsms-primary">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ app()->getLocale() === 'sw' ? 'Hifadhi Mabadiliko' : 'Save Changes' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
