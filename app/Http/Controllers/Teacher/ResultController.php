<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Exam, Stream, Student, Subject, Result};
use App\Services\GradingService;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function __construct(protected GradingService $grading) {}

    // Show streams/subjects teacher can enter marks for
    public function index()
    {
        $assignments = \DB::table('stream_subjects')
            ->where('teacher_id', auth()->id())
            ->join('streams', 'streams.id', '=', 'stream_subjects.stream_id')
            ->join('classes', 'classes.id', '=', 'streams.class_id')
            ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
            ->select(
                'streams.id as stream_id',
                'streams.name as stream_name',
                'classes.name as class_name',
                'classes.level_type',
                'subjects.id as subject_id',
                'subjects.name as subject_name',
                'subjects.name_sw as subject_name_sw'
            )
            ->get();

        $exams = Exam::latest()->get();

        return view('teacher.results.index', compact('assignments', 'exams'));
    }

    // Show mark entry form for specific stream + subject + exam
    public function enterMarks(Request $request)
    {
        $request->validate([
            'stream_id'  => 'required|exists:streams,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_id'    => 'required|exists:exams,id',
        ]);

        // Verify teacher is assigned to this stream+subject
        $assigned = \DB::table('stream_subjects')
            ->where('stream_id', $request->stream_id)
            ->where('subject_id', $request->subject_id)
            ->where('teacher_id', auth()->id())
            ->exists();

        // Also allow class teacher to enter marks for their stream
        $isClassTeacher = Stream::where('id', $request->stream_id)
            ->where('class_teacher_id', auth()->id())
            ->exists();

        abort_unless($assigned || $isClassTeacher, 403);

        $students = Student::where('current_stream_id', $request->stream_id)
            ->where('is_active', true)
            ->with(['user'])
            ->orderBy('first_name')
            ->get();

        $stream  = Stream::with('schoolClass')->findOrFail($request->stream_id);
        $subject = Subject::findOrFail($request->subject_id);
        $exam    = Exam::findOrFail($request->exam_id);

        // Load existing marks
        $existingResults = Result::where('exam_id', $exam->id)
            ->where('subject_id', $subject->id)
            ->where('stream_id', $stream->id)
            ->pluck('marks', 'student_id');

        return view('teacher.results.enter-marks', compact('students', 'stream', 'subject', 'exam', 'existingResults'));
    }

    // Save marks
    public function saveMarks(Request $request)
    {
        $request->validate([
            'stream_id'   => 'required|exists:streams,id',
            'subject_id'  => 'required|exists:subjects,id',
            'exam_id'     => 'required|exists:exams,id',
            'marks'       => 'required|array',
            'marks.*'     => 'nullable|numeric|min:0|max:100',
        ]);

        $stream  = Stream::with('schoolClass')->findOrFail($request->stream_id);
        $levelType = $stream->schoolClass->level_type;

        foreach ($request->marks as $studentId => $marks) {
            if ($marks === null || $marks === '') continue;

            $marksVal = (float) $marks;

            $gradeData = $this->grading->getPrimaryGrade($marksVal);

            $result = Result::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'exam_id'    => $request->exam_id,
                    'subject_id' => $request->subject_id,
                    'stream_id'  => $request->stream_id,
                ],
                [
                    'marks'       => $marksVal,
                    'grade'       => $gradeData['grade'],
                    'grade_point' => $gradeData['point'],
                    'entered_by'  => auth()->id(),
                ]
            );
        }

        // Recompute summaries for this exam+stream
        $this->grading->computeStreamResults($request->stream_id, $request->exam_id);

        return redirect()->route('teacher.results.index')
            ->with('success', __('messages.marks_saved'));
    }
}

        // Recompute summaries for all students in this stream
        $this->grading->computeStreamResults($request->stream_id, $request->exam_id);

        return back()->with('success', __('messages.marks_saved'));
    }

    // View stream results
    public function streamResults(Stream $stream, Exam $exam)
    {
        $summaries = \App\Models\ResultSummary::where('exam_id', $exam->id)
            ->where('stream_id', $stream->id)
            ->with('student.user')
            ->orderBy('position')
            ->get();

        $stats = $this->grading->streamStats($stream->id, $exam->id);

        return view('teacher.results.stream-results', compact('stream', 'exam', 'summaries', 'stats'));
    }
}
