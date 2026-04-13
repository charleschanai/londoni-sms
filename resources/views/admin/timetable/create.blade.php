@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ongeza Kipindi' : 'Add Period')
@section('page-title', app()->getLocale() === 'sw' ? 'Ongeza Kipindi cha Ratiba' : 'Add Timetable Period')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    @foreach($errors->all() as $e)<div style="font-size:13px">{{ $e }}</div>@endforeach
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row justify-content-center"><div class="col-lg-8">

<div class="d-flex justify-content-start mb-4">
    <a href="{{ route('admin.timetable.index', ['stream_id' => $selectedStreamId]) }}" class="btn-lsms-outline">
        <i class="bi bi-arrow-left me-1"></i>{{ $sw ? 'Rudi Ratibani' : 'Back to Timetable' }}
    </a>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-calendar-plus-fill me-2" style="color:#2563eb"></i>
            {{ $sw ? 'Taarifa za Kipindi' : 'Period Details' }}
        </h5>
        @if($selectedStream)
        <span class="lsms-badge lsms-badge-blue">{{ $selectedStream->full_name }}</span>
        @endif
    </div>
    <div class="lsms-card-body">
        <form method="POST" action="{{ route('admin.timetable.store') }}" class="lsms-form">
            @csrf
            <div class="row g-3">

                {{-- Stream selector --}}
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-diagram-3-fill me-1"></i>
                            {{ $sw ? 'Mkondo / Darasa' : 'Stream / Class' }} *
                        </label>
                        <select name="stream_id" class="form-select-lsms" required id="streamSelect"
                                onchange="loadSubjects(this.value)">
                            <option value="">-- {{ $sw ? 'Chagua Mkondo' : 'Select Stream' }} --</option>
                            @foreach($streams as $stream)
                            <option value="{{ $stream->id }}"
                                    data-level="{{ $stream->schoolClass?->level_type }}"
                                    {{ $stream->id == $selectedStreamId ? 'selected' : '' }}>
                                {{ $stream->full_name }}
                                @if($stream->combination)({{ strtoupper($stream->combination) }})@endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Subject + Teacher (dynamically populated) --}}
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-book-fill me-1"></i>
                            {{ $sw ? 'Somo' : 'Subject' }} *
                        </label>
                        <select name="subject_id" class="form-select-lsms" required id="subjectSelect"
                                onchange="autoFillTeacher()">
                            <option value="">-- {{ $sw ? 'Chagua Somo' : 'Select Subject' }} --</option>
                            @foreach($streamSubjects as $ss)
                            <option value="{{ $ss->subject_id }}"
                                    data-teacher-id="{{ $ss->teacher_id }}"
                                    data-teacher-name="{{ $ss->teacher_name }}"
                                    {{ old('subject_id') == $ss->subject_id ? 'selected' : '' }}>
                                {{ $sw ? $ss->name_sw : $ss->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Teacher --}}
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-person-workspace me-1"></i>
                            {{ $sw ? 'Mwalimu' : 'Teacher' }} *
                        </label>
                        <select name="teacher_id" class="form-select-lsms @error('teacher_id') is-invalid @enderror"
                                required id="teacherSelect">
                            <option value="">-- {{ $sw ? 'Chaguliwa auto' : 'Auto-filled' }} --</option>
                            @foreach($streamSubjects->unique('teacher_id') as $ss)
                            <option value="{{ $ss->teacher_id }}" {{ old('teacher_id') == $ss->teacher_id ? 'selected' : '' }}>
                                {{ $ss->teacher_name }}
                            </option>
                            @endforeach
                        </select>
                        @error('teacher_id')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                        <div style="font-size:11px;color:#64748b;margin-top:4px">
                            <i class="bi bi-info-circle me-1"></i>
                            {{ $sw ? 'Mwalimu hujazwa kiotomatiki ukichagua somo.' : 'Teacher is auto-filled when you select a subject.' }}
                        </div>
                    </div>
                </div>

                {{-- Day --}}
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-calendar-week me-1"></i>
                            {{ $sw ? 'Siku ya Wiki' : 'Day of Week' }} *
                        </label>
                        <select name="day" class="form-select-lsms" required>
                            <option value="">-- {{ $sw ? 'Chagua Siku' : 'Select Day' }} --</option>
                            @php $daysSw = \App\Models\Timetable::daySwahili(); @endphp
                            @foreach(\App\Models\Timetable::orderedDays() as $day)
                            <option value="{{ $day }}"
                                    {{ old('day', request('day')) === $day ? 'selected' : '' }}>
                                {{ $sw ? ($daysSw[$day] ?? $day) : $day }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Time slot --}}
                <div class="col-md-6">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-clock me-1"></i>
                            {{ $sw ? 'Muda wa Kipindi' : 'Period Time' }} *
                        </label>
                        <select name="start_time" class="form-select-lsms @error('start_time') is-invalid @enderror" required>
                            <option value="">-- {{ $sw ? 'Chagua Muda' : 'Select Time Slot' }} --</option>
                            @foreach($slots as $slot)
                            <option value="{{ $slot['start'] }}"
                                    {{ old('start_time', request('start_time')) === $slot['start'] ? 'selected' : '' }}>
                                {{ $slot['label'] }}
                            </option>
                            @endforeach
                        </select>
                        @error('start_time')<div class="invalid-feedback-lsms">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Room (optional) --}}
                <div class="col-12">
                    <div class="form-group-lsms">
                        <label class="form-label-lsms">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $sw ? 'Chumba / Maabara (si lazima)' : 'Room / Lab (optional)' }}
                        </label>
                        <input type="text" name="room"
                               value="{{ old('room') }}"
                               class="form-control-lsms"
                               placeholder="{{ $sw ? 'mf. Chumba 3, Maabara ya Sayansi' : 'e.g. Room 3, Science Lab' }}">
                    </div>
                </div>

                {{-- Conflict warning note --}}
                <div class="col-12">
                    <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:14px;font-size:12px;color:#9a3412">
                        <div style="font-weight:700;margin-bottom:6px">
                            <i class="bi bi-shield-check me-2"></i>
                            {{ $sw ? 'Mfumo unathibitisha migongano:' : 'Conflict detection is active:' }}
                        </div>
                        <ul style="margin:0;padding-left:18px;line-height:1.8">
                            <li>{{ $sw ? 'Mkondo hauwezi kuwa na vipindi viwili saa moja' : 'A stream cannot have two periods at the same time' }}</li>
                            <li>{{ $sw ? 'Mwalimu hawezi kufundisha madarasa mawili saa moja' : 'A teacher cannot teach two classes simultaneously' }}</li>
                        </ul>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.timetable.index', ['stream_id' => $selectedStreamId]) }}"
                       class="btn-lsms-outline">
                        {{ $sw ? 'Ghairi' : 'Cancel' }}
                    </a>
                    <button type="submit" class="btn-lsms-primary">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        {{ $sw ? 'Ongeza Kipindi' : 'Add Period' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

</div></div>
@endsection

@push('scripts')
<script>
// Auto-fill teacher when subject is selected
function autoFillTeacher() {
    const subjectSelect  = document.getElementById('subjectSelect');
    const teacherSelect  = document.getElementById('teacherSelect');
    const selected       = subjectSelect.options[subjectSelect.selectedIndex];
    const teacherId      = selected?.dataset.teacherId;
    const teacherName    = selected?.dataset.teacherName;

    if (teacherId) {
        // Try to find and select the matching teacher option
        let found = false;
        for (let opt of teacherSelect.options) {
            if (opt.value == teacherId) {
                teacherSelect.value = teacherId;
                found = true;
                break;
            }
        }
        if (!found) {
            // Add it if not present
            const opt = new Option(teacherName, teacherId, true, true);
            teacherSelect.add(opt);
        }
    }
}

// Reload page with new stream to get its subjects
function loadSubjects(streamId) {
    if (streamId) {
        window.location.href = '{{ route("admin.timetable.create") }}?stream_id=' + streamId;
    }
}
</script>
@endpush