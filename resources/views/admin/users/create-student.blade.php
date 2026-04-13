@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Mwanafunzi' : 'Add Student')
@section('page-title', app()->getLocale() === 'sw' ? 'Sajili Mwanafunzi Mpya' : 'Register New Student')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-9">

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-person-badge-fill me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Taarifa za Mwanafunzi' : 'Student Information' }}
        </h5>
        <a href="{{ route('admin.students.index') }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.users.store-student') }}" class="lsms-form">
            @csrf
            <div class="row g-3">
                {{-- Personal Info --}}
                <div class="col-12"><h6 class="form-section-title">
                    <i class="bi bi-person me-2"></i>{{ app()->getLocale() === 'sw' ? 'Taarifa Binafsi' : 'Personal Details' }}
                </h6></div>

                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Kwanza' : 'First Name' }} *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                               class="form-control-lsms @error('first_name') is-invalid @enderror" required>
                        @error('first_name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Kati' : 'Middle Name' }}</label>
                        <input type="text" name="middle_name" value="{{ old('middle_name') }}" class="form-control-lsms">
                    </div>
                </div>
                <div class="col-md-4">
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
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Kuzaliwa' : 'Date of Birth' }} *</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                               class="form-control-lsms @error('date_of_birth') is-invalid @enderror" required>
                        @error('date_of_birth')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }} *</label>
                        <select name="gender" class="form-select-lsms @error('gender') is-invalid @enderror" required>
                            <option value="">--</option>
                            <option value="male"   {{ old('gender')==='male'   ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Mvulana' : 'Male' }}</option>
                            <option value="female" {{ old('gender')==='female' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Msichana' : 'Female' }}</option>
                        </select>
                        @error('gender')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Academic Info --}}
                <div class="col-12 mt-2"><h6 class="form-section-title">
                    <i class="bi bi-book me-2"></i>{{ app()->getLocale() === 'sw' ? 'Taarifa za Masomo' : 'Academic Details' }}
                </h6></div>

                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mkondo / Darasa' : 'Stream / Class' }} *</label>
                        <select name="stream_id" class="form-select-lsms @error('stream_id') is-invalid @enderror" required>
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Mkondo' : 'Select Stream' }} --</option>
                            @foreach($streams->groupBy(fn($s) => $s->schoolClass->name) as $className => $classStreams)
                            <optgroup label="{{ $className }}">
                                @foreach($classStreams as $stream)
                                <option value="{{ $stream->id }}" {{ old('stream_id') == $stream->id ? 'selected' : '' }}>
                                    {{ $stream->full_name }}
                                    @if($stream->combination) — {{ strtoupper($stream->combination) }} @endif
                                </option>
                                @endforeach
                            </optgroup>
                            @endforeach
                        </select>
                        @error('stream_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Usajili' : 'Admission Date' }} *</label>
                        <input type="date" name="admission_date" value="{{ old('admission_date', date('Y-m-d')) }}"
                               class="form-control-lsms @error('admission_date') is-invalid @enderror" required>
                        @error('admission_date')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mzazi / Mlezi' : 'Parent / Guardian' }}</label>
                        <select name="parent_id" class="form-select-lsms">
                            <option value="">-- {{ app()->getLocale() === 'sw' ? 'Chagua Mzazi' : 'Select Parent' }} --</option>
                            @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Makazi' : 'Address' }}</label>
                        <textarea name="address" rows="2" class="form-control-lsms">{{ old('address') }}</textarea>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-box info-box-blue">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw'
                            ? 'Nambari ya usajili itatengenezwa kiotomatiki. Neno la siri la muda litaonyeshwa baada ya usajili.'
                            : 'Admission number will be auto-generated. A temporary password will be shown after registration.' }}
                    </div>
                </div>

                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.students.index') }}" class="btn-lsms-outline">
                        {{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Sajili Mwanafunzi' : 'Register Student' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

</div>
</div>
@endsection
