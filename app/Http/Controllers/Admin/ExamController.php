<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Exam, Term, AcademicYear, Stream, ResultSummary};
use App\Services\GradingService;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct(protected GradingService $grading) {}

    public function index()
    {
        $exams = Exam::with(['term', 'academicYear'])->latest()->paginate(15);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $terms        = Term::with('academicYear')->get();
        $academicYears = AcademicYear::all();
        return view('admin.exams.create', compact('terms', 'academicYears'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:200',
            'name_sw'          => 'required|string|max:200',
            'type'             => 'required|in:midterm,terminal,annual,mock,cat',
            'term_id'          => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'exam_date'        => 'nullable|date',
        ]);

        Exam::create($data);

        return redirect()->route('admin.exams.index')
            ->with('success', __('messages.exam_created'));
    }

    public function show(Exam $exam)
    {
        $streams = Stream::withCount('students')
            ->where('academic_year_id', $exam->academic_year_id)
            ->with('schoolClass')
            ->get();

        $streamStats = [];
        foreach ($streams as $stream) {
            $streamStats[$stream->id] = $this->grading->streamStats($stream->id, $exam->id);
        }

        return view('admin.exams.show', compact('exam', 'streams', 'streamStats'));
    }

    public function computeAll(Exam $exam)
    {
        $streams = Stream::where('academic_year_id', $exam->academic_year_id)->get();

        foreach ($streams as $stream) {
            $this->grading->computeStreamResults($stream->id, $exam->id);
        }

        return back()->with('success', __('messages.results_computed'));
    }

    public function publish(Exam $exam)
    {
        $exam->update(['is_published' => true]);
        return back()->with('success', __('messages.exam_published'));
    }

    public function unpublish(Exam $exam)
    {
        $exam->update(['is_published' => false]);
        return back()->with('success', __('messages.exam_unpublished'));
    }

    // Overall report by stream for admin
    public function streamReport(Exam $exam, Stream $stream)
    {
        $summaries = ResultSummary::where('exam_id', $exam->id)
            ->where('stream_id', $stream->id)
            ->with(['student'])
            ->orderBy('position')
            ->get();

        $stats = $this->grading->streamStats($stream->id, $exam->id);

        return view('admin.exams.stream-report', compact('exam', 'stream', 'summaries', 'stats'));
    }
}
