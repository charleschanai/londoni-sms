@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Mwalimu' : 'Add Teacher')
@section('page-title', app()->getLocale() === 'sw' ? 'Sajili Mwalimu Mpya' : 'Register New Teacher')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-person-workspace me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mwalimu' : 'Teacher Information' }}
        </h5>
        <a href="{{ route('admin.users.index', ['role'=>'teacher']) }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.users.store-teacher') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Kwanza' : 'First Name' }} *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                               class="form-control-lsms @error('first_name') is-invalid @enderror" required>
                        @error('first_name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Familia' : 'Last Name' }} *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                               class="form-control-lsms @error('last_name') is-invalid @enderror" required>
                        @error('last_name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Barua Pepe' : 'Email Address' }} *</label>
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
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }} *</label>
                        <select name="gender" class="form-select-lsms @error('gender') is-invalid @enderror" required>
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua' : 'Select' }} --</option>
                            <option value="male"   {{ old('gender')==='male'   ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Mwanaume' : 'Male' }}</option>
                            <option value="female" {{ old('gender')==='female' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Mwanamke' : 'Female' }}</option>
                        </select>
                        @error('gender')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Kuingia' : 'Joining Date' }} *</label>
                        <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}"
                               class="form-control-lsms @error('joining_date') is-invalid @enderror" required>
                        @error('joining_date')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Elimu / Sifa' : 'Qualification' }}</label>
                        <input type="text" name="qualification" value="{{ old('qualification') }}"
                               class="form-control-lsms" placeholder="{{ app()->getLocale() === 'sw' ? 'mf. B.Ed Mathematics' : 'e.g. B.Ed Mathematics' }}">
                    </div>
                </div>

                {{-- Subjects --}}
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-book me-1"></i>
                            {{ app()->getLocale() === 'sw' ? 'Masomo Anayofundisha' : 'Teaching Subjects' }}
                        </label>
                        <div class="subjects-checkboxes">
                            @foreach($subjects as $subject)
                            <label class="subject-check-label">
                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                       {{ in_array($subject->id, old('subjects', [])) ? 'checked' : '' }}
                                       class="subject-check-input">
                                <span>{{ app()->getLocale() === 'sw' ? $subject->name_sw : $subject->name }}</span>
                                <small class="text-muted">({{ strtoupper($subject->level_type === 'o_level' ? 'O' : 'A') }})</small>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-box info-box-blue">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw'
                            ? 'Neno la siri litatengenezwa kiotomatiki na kutumwa kwa mwalimu.'
                            : 'A temporary password will be auto-generated and shown after registration.' }}
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.users.index', ['role'=>'teacher']) }}" class="btn-lsms-outline">
                        {{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Mwalimu' : 'Register Teacher' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

</div>
</div>
@endsection
