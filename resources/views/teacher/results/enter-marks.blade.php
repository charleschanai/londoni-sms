@extends('layouts.app')
@section('title', app()->getLocale() === 'sw' ? 'Ingiza Alama' : 'Enter Marks')
@section('page-title', app()->getLocale() === 'sw' ? 'Ingiza Alama' : 'Enter Marks')

@section('content')
<div class="marks-entry-header mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <div class="me-subject-badge">
                <i class="bi bi-book-fill me-2"></i>
                {{ app()->getLocale() === 'sw' ? $subject->name_sw : $subject->name }}
            </div>
        </div>
        <div class="col-auto">
            <div class="me-stream-badge">
                <i class="bi bi-diagram-3-fill me-2"></i>
                {{ $stream->full_name }}
            </div>
        </div>
        <div class="col-auto">
            <div class="me-exam-badge">
                <i class="bi bi-clipboard2-check me-2"></i>
                {{ $exam->local_name }}
            </div>
        </div>
        <div class="col ms-auto text-end">
            <a href="{{ route('teacher.results.index') }}" class="btn-lsms-outline">
                <i class="bi bi-arrow-left me-1"></i>
                {{ app()->getLocale() === 'sw' ? 'Rudi' : 'Back' }}
            </a>
        </div>
    </div>
</div>

<div class="lsms-card">
    <div class="lsms-card-header">
        <h5 class="lsms-card-title">
            <i class="bi bi-pencil-square me-2"></i>
            {{ app()->getLocale() === 'sw' ? 'Orodha ya Wanafunzi' : 'Student Marks List' }}
            <span class="ms-2 lsms-badge lsms-badge-blue">{{ $students->count() }}
                {{ app()->getLocale() === 'sw' ? 'wanafunzi' : 'students' }}</span>
        </h5>
        <div class="marks-header-info">
            <span class="marks-range-info">
                <i class="bi bi-info-circle me-1"></i>
                {{ app()->getLocale() === 'sw' ? 'Alama: 0 — 100' : 'Marks: 0 — 100' }}
            </span>
        </div>
    </div>

    <div class="lsms-card-body">
        {{-- Grade Legend --}}
        @php
            $isALevel = $stream->schoolClass->level_type === 'a_level';
        @endphp
        <div class="grade-legend mb-4">
            <span class="grade-legend-title">{{ app()->getLocale() === 'sw' ? 'Mfumo wa Daraja:' : 'Grading Scale:' }}</span>
            @if(!$isALevel)
                <span class="grade-pill grade-A">A (75–100)</span>
                <span class="grade-pill grade-B">B (65–74)</span>
                <span class="grade-pill grade-C">C (45–64)</span>
                <span class="grade-pill grade-D">D (30–44)</span>
                <span class="grade-pill grade-F">F (0–29)</span>
            @else
                <span class="grade-pill grade-A">A (80–100)</span>
                <span class="grade-pill grade-B">B (70–79)</span>
                <span class="grade-pill grade-C">C (60–69)</span>
                <span class="grade-pill grade-D">D (50–59)</span>
                <span class="grade-pill grade-F">F (0–29)</span>
            @endif
        </div>

        <form method="POST" action="{{ route('teacher.results.save') }}" id="marksForm">
            @csrf
            <input type="hidden" name="stream_id" value="{{ $stream->id }}">
            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">

            <div class="table-responsive">
                <table class="lsms-table marks-table">
                    <thead>
                        <tr>
                            <th style="width:50px">#</th>
                            <th>{{ app()->getLocale() === 'sw' ? 'Jina la Mwanafunzi' : 'Student Name' }}</th>
                            <th style="width:120px">{{ app()->getLocale() === 'sw' ? 'Nambari' : 'Adm No' }}</th>
                            <th style="width:160px">
                                {{ app()->getLocale() === 'sw' ? 'Alama (0–100)' : 'Marks (0–100)' }}
                            </th>
                            <th style="width:100px">{{ app()->getLocale() === 'sw' ? 'Daraja' : 'Grade' }}</th>
                        </tr>
                    </thead>
                    <tbody id="marksTableBody">
                        @foreach($students as $i => $student)
                        <tr class="marks-row" data-student="{{ $student->id }}">
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="table-student">
                                    <div class="table-avatar table-avatar-sm">
                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-600">{{ $student->full_name }}</span>
                                        <br>
                                        <span class="text-muted small">{{ $student->gender === 'male' ? (app()->getLocale() === 'sw' ? 'Mvulana' : 'Male') : (app()->getLocale() === 'sw' ? 'Msichana' : 'Female') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><code class="adm-code">{{ $student->admission_number }}</code></td>
                            <td>
                                <input
                                    type="number"
                                    name="marks[{{ $student->id }}]"
                                    value="{{ $existingResults[$student->id] ?? '' }}"
                                    min="0"
                                    max="100"
                                    step="0.5"
                                    class="marks-input"
                                    placeholder="—"
                                    data-level="{{ $stream->schoolClass->level_type }}"
                                    onchange="updateGradeDisplay(this, {{ $student->id }})"
                                    oninput="updateGradeDisplay(this, {{ $student->id }})"
                                >
                            </td>
                            <td>
                                <span class="grade-display" id="grade-{{ $student->id }}">
                                    @php
                                        $existingMark = $existingResults[$student->id] ?? null;
                                        if ($existingMark !== null) {
                                            if (!$isALevel) {
                                                $g = $existingMark >= 75 ? 'A' : ($existingMark >= 65 ? 'B' : ($existingMark >= 45 ? 'C' : ($existingMark >= 30 ? 'D' : 'F')));
                                            } else {
                                                $g = $existingMark >= 80 ? 'A' : ($existingMark >= 70 ? 'B' : ($existingMark >= 60 ? 'C' : ($existingMark >= 50 ? 'D' : ($existingMark >= 40 ? 'E' : ($existingMark >= 30 ? 'S' : 'F')))));
                                            }
                                            echo "<span class='grade-badge grade-$g'>$g</span>";
                                        } else {
                                            echo '—';
                                        }
                                    @endphp
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bulk Entry Helper -->
            <div class="marks-footer mt-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="marks-quick-fill">
                            <label class="form-label-lsms me-2">
                                {{ app()->getLocale() === 'sw' ? 'Jaza Haraka (Alama moja kwa wote):' : 'Quick Fill (same marks for all):' }}
                            </label>
                            <div class="input-group" style="max-width:200px">
                                <input type="number" id="bulkMarkValue" class="form-control-lsms" min="0" max="100" placeholder="e.g. 65">
                                <button type="button" class="btn-lsms-outline" onclick="fillAllMarks()">
                                    {{ app()->getLocale() === 'sw' ? 'Jaza' : 'Fill' }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <button type="submit" class="btn-lsms-primary btn-lg-lsms" id="saveMarksBtn">
                            <i class="bi bi-floppy-fill me-2"></i>
                            {{ app()->getLocale() === 'sw' ? 'HIFADHI ALAMA' : 'SAVE MARKS' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isALevel = {{ $isALevel ? 'true' : 'false' }};

function getGrade(marks) {
    if (marks === '' || marks === null || isNaN(marks)) return null;
    marks = parseFloat(marks);
    if (isALevel) {
        if (marks >= 80) return 'A';
        if (marks >= 70) return 'B';
        if (marks >= 60) return 'C';
        if (marks >= 50) return 'D';
        if (marks >= 40) return 'E';
        if (marks >= 30) return 'S';
        return 'F';
    } else {
        if (marks >= 75) return 'A';
        if (marks >= 65) return 'B';
        if (marks >= 45) return 'C';
        if (marks >= 30) return 'D';
        return 'F';
    }
}

function updateGradeDisplay(input, studentId) {
    const val   = input.value;
    const grade = getGrade(val);
    const span  = document.getElementById('grade-' + studentId);
    if (grade) {
        span.innerHTML = `<span class="grade-badge grade-${grade}">${grade}</span>`;
    } else {
        span.innerHTML = '—';
    }
    // Highlight row based on grade
    const row = input.closest('tr');
    row.className = 'marks-row' + (grade === 'F' ? ' row-fail' : grade === 'A' ? ' row-excel' : '');
}

function fillAllMarks() {
    const val = document.getElementById('bulkMarkValue').value;
    if (!val) return;
    document.querySelectorAll('.marks-input').forEach(input => {
        input.value = val;
        const studentId = input.closest('tr').dataset.student;
        updateGradeDisplay(input, studentId);
    });
}

document.getElementById('marksForm').addEventListener('submit', function() {
    const btn = document.getElementById('saveMarksBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ app()->getLocale() === "sw" ? "Inahifadhi..." : "Saving..." }}';
});

// Initialize existing marks
document.querySelectorAll('.marks-input').forEach(input => {
    if (input.value) {
        const studentId = input.closest('tr').dataset.student;
        updateGradeDisplay(input, studentId);
    }
});
</script>
@endpush
