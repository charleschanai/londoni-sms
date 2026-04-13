@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Mahudhurio' : 'Attendance')
@section('page-title', app()->getLocale() === 'sw' ? 'Simamia Mahudhurio' : 'Attendance Management')

@section('content')
@php $sw = app()->getLocale() === 'sw'; @endphp

{{-- Filter --}}
<div class="lsms-card mb-4">
    <div class="lsms-card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label-lsms">{{ $sw ? 'Mkondo' : 'Stream' }}</label>
                <select name="stream_id" class="form-select-lsms" onchange="this.form.submit()">
                    <option value="">-- {{ $sw ? 'Chagua Mkondo' : 'Select Stream' }} --</option>
                    @foreach($streams as $stream)
                    <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                        {{ $stream->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label-lsms">{{ $sw ? 'Tarehe' : 'Date' }}</label>
                <input type="date" name="date" value="{{ request('date', now()->format('Y-m-d')) }}"
                       class="form-control-lsms" onchange="this.form.submit()">
            </div>
            <div class="col-md-4">
                <a href="{{ route('teacher.attendance.report') }}" class="btn-lsms-outline w-100">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    {{ $sw ? 'Ripoti ya Mahudhurio' : 'Attendance Report' }}
                </a>
            </div>
        </form>
    </div>
</div>

@if($selectedStream && $students->count())
<form method="POST" action="{{ route('teacher.attendance.save') }}" class="lsms-form">
    @csrf
    <input type="hidden" name="stream_id" value="{{ $selectedStream->id }}">
    <input type="hidden" name="date" value="{{ $selectedDate }}">

    <div class="lsms-card">
        <div class="lsms-card-header">
            <h5 class="lsms-card-title">
                <i class="bi bi-calendar-check-fill me-2"></i>
                {{ $selectedStream->full_name }} —
                {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn-sm-lsms" onclick="markAll('present')" style="background:#dcfce7;color:#166534">
                    <i class="bi bi-check-all me-1"></i>{{ $sw ? 'Wote Wako' : 'Mark All Present' }}
                </button>
                <button type="button" class="btn-sm-lsms" onclick="markAll('absent')" style="background:#fee2e2;color:#991b1b">
                    <i class="bi bi-x-lg me-1"></i>{{ $sw ? 'Wote Hawako' : 'Mark All Absent' }}
                </button>
            </div>
        </div>
        <div class="lsms-card-body p-0">
            <div class="table-responsive">
                <table class="lsms-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ $sw ? 'Mwanafunzi' : 'Student' }}</th>
                            <th>{{ $sw ? 'Nambari' : 'Adm No' }}</th>
                            <th style="width:200px">{{ $sw ? 'Mahudhurio' : 'Attendance' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        @php $saved = $savedAttendance[$student->id] ?? 'present'; @endphp
                        <tr id="row-{{ $student->id }}" class="{{ $saved === 'absent' ? 'att-row-absent' : 'att-row-present' }}">
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="table-student">
                                    <div class="table-avatar table-avatar-sm"
                                         style="background:{{ $student->gender==='female'?'#be185d':'#1e40af' }}">
                                        {{ strtoupper(substr($student->first_name,0,1)) }}
                                    </div>
                                    <span class="fw-600">{{ $student->full_name }}</span>
                                </div>
                            </td>
                            <td><code class="adm-code">{{ $student->admission_number }}</code></td>
                            <td>
                                <div class="att-toggle-group">
                                    <label class="att-toggle {{ $saved === 'present' ? 'att-present' : '' }}"
                                           onclick="setAttendance({{ $student->id }}, 'present')">
                                        <input type="radio" name="attendance[{{ $student->id }}]"
                                               value="present" {{ $saved === 'present' ? 'checked' : '' }} hidden>
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        {{ $sw ? 'Yuko' : 'Present' }}
                                    </label>
                                    <label class="att-toggle {{ $saved === 'absent' ? 'att-absent' : '' }}"
                                           onclick="setAttendance({{ $student->id }}, 'absent')">
                                        <input type="radio" name="attendance[{{ $student->id }}]"
                                               value="absent" {{ $saved === 'absent' ? 'checked' : '' }} hidden>
                                        <i class="bi bi-x-circle-fill me-1"></i>
                                        {{ $sw ? 'Hayuko' : 'Absent' }}
                                    </label>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lsms-card-body border-top d-flex justify-content-between align-items-center">
            <div id="attSummary" class="text-muted small"></div>
            <button type="submit" class="btn-lsms-primary">
                <i class="bi bi-floppy-fill me-2"></i>
                {{ $sw ? 'Hifadhi Mahudhurio' : 'Save Attendance' }}
            </button>
        </div>
    </div>
</form>

@push('styles')
<style>
.att-toggle-group { display:flex; gap:6px; }
.att-toggle { display:inline-flex; align-items:center; padding:5px 12px; border-radius:8px; cursor:pointer; font-size:12px; font-weight:700; border:1.5px solid #e2e8f0; background:#f8fafc; color:#94a3b8; transition:all .15s; }
.att-toggle.att-present { background:#dcfce7; border-color:#86efac; color:#166534; }
.att-toggle.att-absent  { background:#fee2e2; border-color:#fca5a5; color:#991b1b; }
.att-row-absent td { background:#fff5f5 !important; }
.att-row-present td { background:#f0fdf4 !important; }
</style>
@endpush

@push('scripts')
<script>
function setAttendance(studentId, status) {
    const row = document.getElementById('row-' + studentId);
    row.className = status === 'present' ? 'att-row-present' : 'att-row-absent';

    const labels = row.querySelectorAll('.att-toggle');
    labels.forEach(l => {
        l.classList.remove('att-present', 'att-absent');
        const input = l.querySelector('input');
        if (input.value === status) {
            input.checked = true;
            l.classList.add('att-' + status);
        }
    });
    updateSummary();
}

function markAll(status) {
    document.querySelectorAll('[id^="row-"]').forEach(row => {
        const id = row.id.replace('row-', '');
        setAttendance(id, status);
    });
}

function updateSummary() {
    const present = document.querySelectorAll('.att-row-present').length;
    const absent  = document.querySelectorAll('.att-row-absent').length;
    const total   = present + absent;
    const pct     = total > 0 ? Math.round(present/total*100) : 0;
    document.getElementById('attSummary').innerHTML =
        `✅ {{ $sw ? 'Wako' : 'Present' }}: <strong>${present}</strong> &nbsp; ❌ {{ $sw ? 'Hawako' : 'Absent' }}: <strong>${absent}</strong> &nbsp; 📊 {{ $sw ? 'Asilimia' : 'Rate' }}: <strong>${pct}%</strong>`;
}
updateSummary();
</script>
@endpush

@elseif(request('stream_id'))
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-people" style="font-size:2.5rem;opacity:.3"></i>
        <p class="mt-2">{{ $sw ? 'Hakuna wanafunzi kwenye mkondo huu.' : 'No students in this stream.' }}</p>
    </div>
</div>
@else
<div class="lsms-card">
    <div class="lsms-card-body text-center py-5 text-muted">
        <i class="bi bi-calendar-check" style="font-size:2.5rem;opacity:.3"></i>
        <p class="mt-2">{{ $sw ? 'Chagua mkondo na tarehe kuona wanafunzi.' : 'Select a stream and date to take attendance.' }}</p>
    </div>
</div>
@endif
@endsection