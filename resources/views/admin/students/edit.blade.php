@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Hariri Mwanafunzi' : 'Edit Student')
@section('page-title', app()->getLocale() === 'sw' ? 'Hariri Taarifa za Mwanafunzi' : 'Edit Student Info')

@section('content')
<div class="row justify-content-center"><div class="col-lg-9">
<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-pencil-square me-2"></i>{{ $student->full_name }}
        </h5>
        <a href="{{ route('admin.students.show', $student) }}" class="btn-lsms-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i>{{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
        </a>
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="lsms-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Kwanza' : 'First Name' }} *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}"
                               class="form-control-lsms @error('first_name') is-invalid @enderror" required>
                        @error('first_name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Kati' : 'Middle Name' }}</label>
                        <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}"
                               class="form-control-lsms">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jina la Familia' : 'Last Name' }} *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}"
                               class="form-control-lsms @error('last_name') is-invalid @enderror" required>
                        @error('last_name')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Tarehe ya Kuzaliwa' : 'Date of Birth' }} *</label>
                        <input type="date" name="date_of_birth"
                               value="{{ old('date_of_birth', $student->date_of_birth->format('Y-m-d')) }}"
                               class="form-control-lsms @error('date_of_birth') is-invalid @enderror" required>
                        @error('date_of_birth')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Jinsi' : 'Gender' }} *</label>
                        <select name="gender" class="form-select-lsms" required>
                            <option value="male"   {{ $student->gender === 'male'   ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Mvulana' : 'Male' }}</option>
                            <option value="female" {{ $student->gender === 'female' ? 'selected' : '' }}>{{ app()->getLocale() === 'sw' ? 'Msichana' : 'Female' }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Mkondo' : 'Stream' }} *</label>
                        <select name="current_stream_id" class="form-select-lsms" required>
                            @foreach($streams->groupBy(fn($s) => $s->schoolClass->name) as $cn => $ss)
                            <optgroup label="{{ $cn }}">
                                @foreach($ss as $st)
                                <option value="{{ $st->id }}" {{ $student->current_stream_id == $st->id ? 'selected' : '' }}>
                                    {{ $st->full_name }}
                                </option>
                                @endforeach
                            </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">{{ app()->getLocale() === 'sw' ? 'Makazi' : 'Address' }}</label>
                        <textarea name="address" rows="2" class="form-control-lsms">{{ old('address', $student->address) }}</textarea>
                    </div>
                </div>
                <div class="col-12 d-flex gap-3 justify-content-end">
                    <a href="{{ route('admin.students.show', $student) }}" class="btn-lsms-outline">{{ app()->getLocale() === 'sw' ? 'Ghairi' : 'Cancel' }}</a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ app()->getLocale() === 'sw' ? 'Hifadhi Mabadiliko' : 'Save Changes' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
