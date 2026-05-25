<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Student, Exam, Result, ResultSummary, Stream, Subject, Notice, Timetable, AcademicYear};
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(protected GradingService $grading) {}

    // ── HELPERS ──────────────────────────────────────────────────────
    protected function myStreamIds(): \Illuminate\Support\Collection
    {
        return DB::table('stream_subjects')
            ->where('teacher_id', auth()->id())
            ->pluck('stream_id')
            ->merge(Stream::where('class_teacher_id', auth()->id())->pluck('id'))
            ->unique()->values();
    }

    protected function myAssignments(): array
    {
        $tid = auth()->id();
        return DB::table('stream_subjects')
            ->where('teacher_id', $tid)
            ->join('streams',  'streams.id',  '=', 'stream_subjects.stream_id')
            ->join('classes',  'classes.id',  '=', 'streams.class_id')
            ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
            ->select(
                'subjects.id   as subject_id',
                'subjects.name as subject_name',
                'subjects.name_sw as subject_name_sw',
                'subjects.id   as subject_id',
                'subjects.name as subject_name',
                'subjects.name_sw as subject_name_sw',

                'streams.id    as stream_id',
                'streams.name  as stream_name',
                'classes.id    as class_id',
                'classes.name  as class_name'
            )
            ->orderBy('classes.level')->orderBy('streams.name')
            ->get()->toArray();
    }

    // Build timetable from DB (real data)
    protected function buildTimetable(): array
    {
        $entries = Timetable::where('teacher_id', auth()->id())
            ->where('is_active', true)
            ->with(['subject', 'stream.schoolClass'])
            ->get();

        if ($entries->isEmpty()) return [];

        $tt = [];
        foreach (Timetable::orderedDays() as $day) {
            $dayEntries = $entries->where('day', $day)->sortBy('start_time')->values();
            if ($dayEntries->isEmpty()) continue;
            foreach ($dayEntries as $e) {
                $tt[$day][] = [
                    'start'     => substr($e->start_time, 0, 5),
                    'end'       => substr($e->end_time, 0, 5),
                    'subject'   => app()->getLocale() === 'sw' ? $e->subject->name_sw : $e->subject->name,
                    'class'     => $e->stream?->full_name ?? '—',
                    'stream_id' => $e->stream_id,
                    'room'      => $e->room,
                ];
            }
        }
        return $tt;
    }

    // ── MAIN DASHBOARD ───────────────────────────────────────────────
    public function index()
    {
        $teacher   = auth()->user()->teacher;
        $teacherId = auth()->id();
        $sw        = app()->getLocale() === 'sw';

        $allStreamIds  = $this->myStreamIds();
        $assignments   = collect($this->myAssignments());
        $assignmentsArr= $this->myAssignments(); // array version for views

        // ── Stats ────────────────────────────────────────────────────
        $myStreams = Stream::whereIn('id', $allStreamIds)
            ->with('schoolClass')->withCount('students')->get();

        $totalStudents = Student::whereIn('current_stream_id', $allStreamIds)->count();
        $totalSubjects = $assignments->pluck('subject_id')->unique()->count();
        $totalClasses  = $allStreamIds->count();

        // ── Exams ────────────────────────────────────────────────────
        $allExams     = Exam::latest()->limit(10)->get();
        $pendingExams = Exam::where('is_published', false)->latest()->get();

        // ── Latest published exam stats ───────────────────────────────
        $latestExam = Exam::where('is_published', true)->latest()->first();
        $streamStats = [];
        if ($latestExam) {
            foreach ($allStreamIds as $sid) {
                $streamStats[$sid] = $this->grading->streamStats($sid, $latestExam->id);
            }
        }

        // ── Overall pass rate ────────────────────────────────────────
        $overallPassRate = 0;
        $totalWithResults = 0;
        if ($latestExam) {
            foreach ($allStreamIds as $sid) {
                $stats = $streamStats[$sid] ?? [];
                $pass  = ($stats['divisions']['I']??0)+($stats['divisions']['II']??0)
                        +($stats['divisions']['III']??0)+($stats['divisions']['IV']??0);
                $overallPassRate  += $pass;
                $totalWithResults += ($stats['total_students'] ?? 0);
            }
            if ($totalWithResults > 0) {
                $overallPassRate = round(($overallPassRate / $totalWithResults) * 100);
            }
        }

        // ── Top performers ───────────────────────────────────────────
        $topPerformers = collect();
        if ($latestExam && $allStreamIds->count()) {
            $topPerformers = ResultSummary::whereIn('stream_id', $allStreamIds)
                ->where('exam_id', $latestExam->id)
                ->with('student')
                ->orderByDesc('average_marks')
                ->limit(5)->get();
        }

        // ── Division counts across all streams ────────────────────────
        $divCounts = ['I'=>0,'II'=>0,'III'=>0,'IV'=>0,'0'=>0];
        foreach ($streamStats as $stats) {
            foreach ($divCounts as $d => $_) {
                $divCounts[$d] += $stats['divisions'][$d] ?? 0;
            }
        }

        // ── Charts ───────────────────────────────────────────────────
        $streamChartLabels = [];
        $streamChartAvgs   = [];
        if ($latestExam) {
            foreach ($allStreamIds as $sid) {
                $stream = Stream::with('schoolClass')->find($sid);
                $avg    = $streamStats[$sid]['avg_marks'] ?? 0;
                if ($avg > 0 && $stream) {
                    $streamChartLabels[] = $stream->schoolClass->name . ' ' . $stream->name;
                    $streamChartAvgs[]   = round($avg, 1);
                }
            }
        }

        // ── Recent students ───────────────────────────────────────────
        $recentStudents = Student::whereIn('current_stream_id', $allStreamIds)
            ->with(['user', 'stream.schoolClass'])
            ->latest()->limit(6)->get();

        // ── Timetable (real DB data) ──────────────────────────────────
        $timetable = $this->buildTimetable();

        // ── Today's schedule ─────────────────────────────────────────
        $today = now()->format('l');
        $todayPeriods = collect($timetable[$today] ?? []);

        // ── Assignments created by this teacher ───────────────────────
        $myCreatedAssignments = session('teacher_assignments_' . $teacherId, []);
        $activeAssignments    = collect($myCreatedAssignments)->filter(
            fn($a) => !\Carbon\Carbon::parse($a['deadline'])->isPast()
        );

        // ── Notices ───────────────────────────────────────────────────
        $notices = Notice::where('is_active', true)
            ->whereIn('audience', ['all', 'teachers'])
            ->latest()->limit(4)->get();

        // ── Alerts ───────────────────────────────────────────────────
        $alerts = [];
        if ($pendingExams->count()) {
            $alerts[] = ['type'=>'warning','icon'=>'bi-clock-fill',
                'message'=>$sw?"Mitihani {$pendingExams->count()} bado haijachapishwa.":"There are {$pendingExams->count()} exam(s) pending publication."];
        }
        foreach ($allStreamIds as $sid) {
            $fail = $streamStats[$sid]['divisions']['0'] ?? 0;
            if ($fail > 0) {
                $stream = Stream::with('schoolClass')->find($sid);
                $alerts[] = ['type'=>'danger','icon'=>'bi-exclamation-triangle-fill',
                    'message'=>$sw?"Wanafunzi $fail wamepata Division Zero — {$stream?->full_name}":"$fail student(s) with Division Zero in {$stream?->full_name}"];
                break;
            }
        }
        if ($todayPeriods->isEmpty()) {
            $alerts[] = ['type'=>'info','icon'=>'bi-calendar-check',
                'message'=>$sw?"Huna vipindi leo ($today)!":"No classes scheduled for today ($today)!"];
        }

        return view('teacher.dashboard', compact(
            'teacher','myStreams','assignments','assignmentsArr',
            'allStreamIds','totalStudents','totalSubjects','totalClasses',
            'allExams','pendingExams','latestExam',
            'streamStats','overallPassRate',
            'recentStudents','topPerformers',
            'divCounts','streamChartLabels','streamChartAvgs',
            'timetable','today','todayPeriods',
            'myCreatedAssignments','activeAssignments',
            'notices','alerts'
        ));
    }

    // ── STUDENTS LIST ────────────────────────────────────────────────
    public function students(Request $request)
    {
        $allStreamIds = $this->myStreamIds();
        $query = Student::whereIn('current_stream_id', $allStreamIds)
            ->with(['user', 'stream.schoolClass']);
        if ($sid = $request->get('stream_id')) $query->where('current_stream_id', $sid);
        if ($q = $request->get('search')) {
            $query->where(fn($sq) => $sq
                ->where('first_name','like',"%$q%")
                ->orWhere('last_name','like',"%$q%")
                ->orWhere('admission_number','like',"%$q%")
            );
        }
        $students = $query->orderBy('first_name')->paginate(20);
        $streams  = Stream::whereIn('id', $allStreamIds)->with('schoolClass')->get();
        return view('teacher.students', compact('students','streams'));
    }

    public function studentProfile(Student $student)
    {
        $allStreamIds = $this->myStreamIds();
        abort_unless($allStreamIds->contains($student->current_stream_id), 403);
        $student->load(['stream.schoolClass','user']);
        $summaries     = ResultSummary::where('student_id',$student->id)->with('exam')->orderBy('created_at')->get();
        $latestResults = Result::where('student_id',$student->id)
            ->when($summaries->last(), fn($q) => $q->where('exam_id',$summaries->last()->exam_id))
            ->with('subject')->get();
        return view('teacher.student-profile', compact('student','summaries','latestResults'));
    }

    // ── PERFORMANCE ──────────────────────────────────────────────────
    public function performance()
    {
        $allStreamIds = $this->myStreamIds();
        $exams   = Exam::where('is_published',true)->latest()->get();
        $streams = Stream::whereIn('id',$allStreamIds)->with('schoolClass')->get();
        return view('teacher.performance', compact('exams','streams'));
    }

    // ── TIMETABLE PAGE ───────────────────────────────────────────────
    public function timetable()
    {
        $timetable   = $this->buildTimetable();
        $slots       = Timetable::periodSlots();
        $periodCount = collect($timetable)->flatten(1)->count();
        return view('teacher.timetable', compact('timetable','slots','periodCount'));
    }
}