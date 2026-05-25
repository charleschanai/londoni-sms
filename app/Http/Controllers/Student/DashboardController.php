<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Exam, Result, ResultSummary, Notice};
use App\Services\{GradingService, AIService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    protected AIService $aiService;

    public function __construct(protected GradingService $grading, AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    // ─────────────────────────────────────────────────────────────────
    // DASHBOARD
    // ─────────────────────────────────────────────────────────────────
    public function index()
    {
        $student   = auth()->user()->student;
        if (!$student) abort(404);
        $student->load(['stream.schoolClass','stream.subjects']);

        $publishedExams = Exam::where('is_published',true)->latest()->get();
        $summaries      = ResultSummary::where('student_id',$student->id)->with('exam')->orderBy('created_at')->get();
        $latestSummary  = $summaries->last();

        $latestResults  = collect();
        $bestSubject    = null;
        $worstSubject   = null;
        if ($latestSummary) {
            $latestResults = Result::where('student_id',$student->id)
                ->where('exam_id',$latestSummary->exam_id)
                ->with('subject')->orderByDesc('marks')->get();
            $withMarks    = $latestResults->filter(fn($r) => $r->marks !== null);
            $bestSubject  = $withMarks->first();
            $worstSubject = $withMarks->last();
        }

        // Trend
        $trend = 'stable';
        if ($summaries->count() >= 2) {
            $avgs  = $summaries->pluck('average_marks');
            $last  = $avgs->last();
            $prev  = $avgs->slice($avgs->count()-2,1)->first() ?? $last;
            $trend = $last > $prev ? 'improving' : ($last < $prev ? 'declining' : 'stable');
        }

        $passedCount = $latestResults->filter(fn($r) => $r->grade && $r->grade !== 'F')->count();
        $failedCount = $latestResults->filter(fn($r) => $r->grade === 'F')->count();

        $streamTotal = $latestSummary
            ? ResultSummary::where('exam_id',$latestSummary->exam_id)->where('stream_id',$student->current_stream_id)->count()
            : 0;

        $top10 = collect();
        if ($latestSummary) {
            $top10 = ResultSummary::where('exam_id',$latestSummary->exam_id)
                ->where('stream_id',$student->current_stream_id)
                ->with('student')->orderBy('position')->limit(10)->get();
        }

        // Most improved
        $mostImproved = null;
        if ($summaries->count() >= 2) {
            $ids   = $summaries->pluck('exam_id')->slice(-2)->values();
            if ($ids->count() === 2) {
                $prev2 = ResultSummary::where('exam_id',$ids[0])->where('stream_id',$student->current_stream_id)->pluck('average_marks','student_id');
                $last2 = ResultSummary::where('exam_id',$ids[1])->where('stream_id',$student->current_stream_id)->with('student')->get();
                $best = null; $bestDiff = 0;
                foreach ($last2 as $s) {
                    $diff = $s->average_marks - ($prev2[$s->student_id] ?? $s->average_marks);
                    if ($diff > $bestDiff) { $bestDiff = $diff; $best = $s; }
                }
                $mostImproved = $best;
            }
        }

        // Alerts
        $alerts = $this->buildAlerts($student, $latestSummary, $latestResults, $trend, $failedCount);

        // Timetable
        $timetable = $this->buildTimetable($student);

        // Attendance (simulated)
        $attendance = $this->getAttendance($student);

        // Goals
        $goals = session('student_goals_'.$student->id, [
            ['id'=>1,'title'=> app()->getLocale()==='sw' ? 'Pata Grade A' : 'Achieve Grade A','done'=>false],
        ]);

        // Assignments from teachers
        $assignments = $this->getAssignments($student);

        $notices = Notice::where('is_active',true)->whereIn('audience',['all','students'])->latest()->limit(5)->get();

        // Chart data
        $chartLabels   = $summaries->map(fn($s) => $s->exam->name)->toArray();
        $chartAvgs     = $summaries->map(fn($s) => round($s->average_marks,1))->toArray();
        $chartDivs     = $summaries->map(fn($s) => $s->division)->toArray();
        $subjectLabels = $latestResults->take(8)->map(fn($r) => app()->getLocale()==='sw' ? $r->subject->name_sw : $r->subject->name)->toArray();
        $subjectMarks  = $latestResults->take(8)->pluck('marks')->toArray();

        // AI Prediction
        $aiPrediction = null;
        if ($student) {
            $aiPrediction = $this->aiService->predictStudentPerformance($student->id);
        }

        return view('student.dashboard', compact(
            'student','publishedExams','summaries','latestSummary',
            'latestResults','bestSubject','worstSubject','trend',
            'passedCount','failedCount','streamTotal',
            'top10','mostImproved','alerts','timetable',
            'attendance','goals','assignments','notices',
            'chartLabels','chartAvgs','chartDivs',
            'subjectLabels','subjectMarks','aiPrediction'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // RESULTS
    // ─────────────────────────────────────────────────────────────────
    public function results()
    {
        $student = auth()->user()->student;
        $exams   = Exam::where('is_published',true)->latest()->get();
        return view('student.results', compact('student','exams'));
    }

    public function examResults(Exam $exam)
    {
        $student = auth()->user()->student;
        abort_unless($exam->is_published, 403);
        $results   = Result::where('student_id',$student->id)->where('exam_id',$exam->id)->with('subject')->orderBy('subject_id')->get();
        $summary   = ResultSummary::where('student_id',$student->id)->where('exam_id',$exam->id)->first();
        return view('student.exam-results', compact('student','exam','results','summary'));
    }

    public function reportCard(Exam $exam)
    {
        $student = auth()->user()->student;
        abort_unless($exam->is_published, 403);
        $results   = Result::where('student_id',$student->id)->where('exam_id',$exam->id)->with('subject')->orderBy('subject_id')->get();
        $summary   = ResultSummary::where('student_id',$student->id)->where('exam_id',$exam->id)->first();
        return view('student.report-card', compact('student','exam','results','summary'));
    }

    // ─────────────────────────────────────────────────────────────────
    // TIMETABLE
    // ─────────────────────────────────────────────────────────────────
    public function timetable()
    {
        $student   = auth()->user()->student;
        $timetable = $this->buildTimetable($student);
        return view('student.timetable', compact('student','timetable'));
    }

    // ─────────────────────────────────────────────────────────────────
    // ASSIGNMENTS
    // ─────────────────────────────────────────────────────────────────
    public function assignments()
    {
        $student     = auth()->user()->student;
        $assignments = $this->getAssignments($student);
        return view('student.assignments', compact('student','assignments'));
    }

    // ─────────────────────────────────────────────────────────────────
    // ATTENDANCE
    // ─────────────────────────────────────────────────────────────────
    public function attendance()
    {
        $student    = auth()->user()->student;
        $attendance = $this->getAttendance($student);

        // Build monthly breakdown from DB or simulate
        $monthly = [];
        for ($m = 1; $m <= 11; $m++) {
            $monthStr  = str_pad($m, 2, '0', STR_PAD_LEFT);
            $dateStart = "2024-{$monthStr}-01";
            $dateEnd   = date('Y-m-t', strtotime($dateStart));

            if (\Illuminate\Support\Facades\Schema::hasTable('attendance_records')) {
                $total   = DB::table('attendance_records')
                    ->where('student_id', $student->id)
                    ->whereBetween('date', [$dateStart, $dateEnd])
                    ->count();
                $present = DB::table('attendance_records')
                    ->where('student_id', $student->id)
                    ->where('status', 'present')
                    ->whereBetween('date', [$dateStart, $dateEnd])
                    ->count();
            } else {
                $present = rand(18, 22);
                $total   = rand(22, 24);
            }

            if ($total === 0) { $present = rand(18,22); $total = rand(22,24); }

            $monthly[] = [
                'month'   => date('M', mktime(0, 0, 0, $m, 1)),
                'present' => $present,
                'absent'  => $total - $present,
                'total'   => $total,
                'pct'     => round($present / $total * 100),
            ];
        }

        return view('student.attendance', compact('student', 'attendance', 'monthly'));
    }

    // ─────────────────────────────────────────────────────────────────
    // ACHIEVEMENTS
    // ─────────────────────────────────────────────────────────────────
    public function achievements()
    {
        $student  = auth()->user()->student;
        $summaries= ResultSummary::where('student_id',$student->id)->with('exam')->orderBy('created_at')->get();
        $latestSummary = $summaries->last();

        $streamTotal = $latestSummary
            ? ResultSummary::where('exam_id',$latestSummary->exam_id)->where('stream_id',$student->current_stream_id)->count()
            : 0;

        $top10 = collect();
        if ($latestSummary) {
            $top10 = ResultSummary::where('exam_id',$latestSummary->exam_id)
                ->where('stream_id',$student->current_stream_id)
                ->with('student')->orderBy('position')->limit(10)->get();
        }

        // Badges earned
        $badges = $this->computeBadges($student, $summaries, $latestSummary);

        return view('student.achievements', compact('student','summaries','latestSummary','streamTotal','top10','badges'));
    }

    // ─────────────────────────────────────────────────────────────────
    // NOTIFICATIONS
    // ─────────────────────────────────────────────────────────────────
    public function notifications()
    {
        $student      = auth()->user()->student;
        $notices      = Notice::where('is_active',true)->whereIn('audience',['all','students'])->latest()->get();
        $latestSummary= ResultSummary::where('student_id',$student->id)->with('exam')->latest()->first();

        $notifications = [];

        // New results notifications
        $exams = Exam::where('is_published',true)->latest()->limit(5)->get();
        foreach ($exams as $exam) {
            $sum = ResultSummary::where('student_id',$student->id)->where('exam_id',$exam->id)->first();
            if ($sum) {
                $notifications[] = [
                    'type'    => 'result',
                    'icon'    => 'bi-award-fill',
                    'color'   => '#2563eb',
                    'title'   => app()->getLocale()==='sw' ? 'Matokeo Mapya' : 'New Results Available',
                    'message' => $exam->local_name.' — '.$sum->division.' | '.number_format($sum->average_marks,1).'%',
                    'time'    => $exam->updated_at->diffForHumans(),
                    'read'    => false,
                ];
            }
        }

        // Notices
        foreach ($notices as $n) {
            $notifications[] = [
                'type'    => 'notice',
                'icon'    => 'bi-megaphone-fill',
                'color'   => '#d97706',
                'title'   => $n->title,
                'message' => Str::limit($n->content, 80),
                'time'    => $n->created_at->diffForHumans(),
                'read'    => false,
            ];
        }

        // Assignments
        $assignments = $this->getAssignments($student);
        foreach (array_slice($assignments, 0, 3) as $a) {
            $isOverdue = \Carbon\Carbon::parse($a['deadline'])->isPast();
            $notifications[] = [
                'type'    => 'assignment',
                'icon'    => $isOverdue ? 'bi-exclamation-circle-fill' : 'bi-journal-check',
                'color'   => $isOverdue ? '#dc2626' : '#16a34a',
                'title'   => app()->getLocale()==='sw' ? 'Kazi: '.$a['title'] : 'Assignment: '.$a['title'],
                'message' => ($isOverdue
                    ? (app()->getLocale()==='sw' ? 'Imepita tarehe! ' : 'Overdue! ')
                    : (app()->getLocale()==='sw' ? 'Deadline: ' : 'Due: ')
                ).(\Carbon\Carbon::parse($a['deadline'])->format('d/m/Y')),
                'time'    => \Carbon\Carbon::parse($a['created_at'])->diffForHumans(),
                'read'    => $isOverdue,
            ];
        }

        return view('student.notifications', compact('student','notifications'));
    }

    // ─────────────────────────────────────────────────────────────────
    // GOALS
    // ─────────────────────────────────────────────────────────────────
    public function storeGoal(Request $request)
    {
        $student = auth()->user()->student;
        $goals   = session('student_goals_'.$student->id, []);
        $goals[] = ['id'=>time(),'title'=>$request->input('title',''),'done'=>false];
        session(['student_goals_'.$student->id => $goals]);
        return back()->with('success', app()->getLocale()==='sw' ? 'Lengo limeongezwa!' : 'Goal added!');
    }

    public function deleteGoal(Request $request, $id)
    {
        $student = auth()->user()->student;
        $goals   = session('student_goals_'.$student->id, []);
        $goals   = array_filter($goals, fn($g) => $g['id'] != $id);
        session(['student_goals_'.$student->id => array_values($goals)]);
        return back()->with('success', app()->getLocale()==='sw' ? 'Lengo limefutwa.' : 'Goal removed.');
    }

    // ─────────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────────
    protected function buildTimetable($student): array
    {
        $entries = \App\Models\Timetable::where('stream_id', $student->current_stream_id)
            ->where('is_active', true)
            ->with(['subject','teacher'])
            ->get();

        if ($entries->isEmpty()) return [];

        $tt = [];
        foreach (\App\Models\Timetable::orderedDays() as $day) {
            $dayEntries = $entries->where('day', $day)->sortBy('start_time')->values();
            if ($dayEntries->isEmpty()) continue;
            $periods = [];
            foreach ($dayEntries as $e) {
                $periods[] = [
                    'start'   => substr($e->start_time,0,5),
                    'end'     => substr($e->end_time,0,5),
                    'subject' => app()->getLocale()==='sw' ? $e->subject->name_sw : $e->subject->name,
                    'teacher' => $e->teacher?->name ?? '—',
                    'room'    => $e->room,
                ];
            }
            $tt[$day] = $periods;
        }
        return $tt;
    }

    protected function getAttendance($student): array
    {
        // Try persistent DB table first (populated by seeder or attendance controller)
        if (\Illuminate\Support\Facades\Schema::hasTable('attendance_records')) {
            $total   = DB::table('attendance_records')->where('student_id', $student->id)->count();
            $present = DB::table('attendance_records')->where('student_id', $student->id)->where('status', 'present')->count();
            if ($total > 0) {
                $absent = $total - $present;
                $pct    = round($present / $total * 100);
                return ['percentage' => $pct, 'present' => $present, 'absent' => $absent, 'total' => $total];
            }
        }
        // Fallback: teacher session attendance
        $streamId = $student->current_stream_id;
        $total = 0; $present = 0;
        for ($d = 1; $d <= 60; $d++) {
            $date = now()->subDays($d)->format('Y-m-d');
            $att  = session('attendance_' . $streamId . '_' . $date, []);
            if (!empty($att) && isset($att[$student->id])) {
                $total++;
                if ($att[$student->id] === 'present') $present++;
            }
        }
        if ($total === 0) { $present = rand(55, 68); $total = 72; }
        $absent = $total - $present;
        $pct    = $total > 0 ? round($present / $total * 100) : 0;
        return ['percentage' => $pct, 'present' => $present, 'absent' => $absent, 'total' => $total];
    }

    protected function getAssignments($student): array
    {
        // Try persistent DB table first (populated by seeder)
        if (\Illuminate\Support\Facades\Schema::hasTable('assignments')) {
            $rows = DB::table('assignments')
                ->where('stream_id', $student->current_stream_id)
                ->join('subjects', 'subjects.id', '=', 'assignments.subject_id')
                ->select('assignments.*', 'subjects.name_sw as sub_sw', 'subjects.name as sub_en')
                ->orderBy('deadline')
                ->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(fn($r) => [
                    'id'           => $r->id,
                    'title'        => $r->title,
                    'description'  => $r->description,
                    'subject_name' => app()->getLocale() === 'sw' ? $r->sub_sw : $r->sub_en,
                    'stream_id'    => $r->stream_id,
                    'stream_name'  => '',
                    'deadline'     => $r->deadline,
                    'created_at'   => $r->created_at,
                ])->toArray();
            }
        }
        // Fallback: teacher session assignments
        $teachers = DB::table('stream_subjects')
            ->where('stream_id', $student->current_stream_id)
            ->pluck('teacher_id')->unique()->toArray();
        $all = [];
        foreach ($teachers as $tid) {
            foreach (session('teacher_assignments_' . $tid, []) as $a) {
                if ($a['stream_id'] == $student->current_stream_id) $all[] = $a;
            }
        }
        usort($all, fn($a, $b) => strtotime($a['deadline']) - strtotime($b['deadline']));
        return $all;
    }

    protected function buildAlerts($student, $latestSummary, $latestResults, $trend, $failedCount): array
    {
        $sw = app()->getLocale()==='sw';
        $alerts = [];

        if ($failedCount > 0) {
            $failedNames = $latestResults->filter(fn($r) => $r->grade==='F')
                ->map(fn($r) => $sw ? $r->subject->name_sw : $r->subject->name)->join(', ');
            $alerts[] = ['type'=>'danger','icon'=>'bi-exclamation-triangle-fill',
                'message'=>$sw ? "Umefeli masomo $failedCount: $failedNames. Jifunze zaidi!" : "Failed $failedCount subject(s): $failedNames. Study harder!"];
        }
        if ($trend==='declining') {
            $alerts[] = ['type'=>'warning','icon'=>'bi-arrow-down-circle-fill',
                'message'=>$sw ? 'Matokeo yako yanashuka. Jifunze zaidi!' : 'Your performance is declining. Study more!'];
        }
        if ($latestSummary && in_array($latestSummary->division,['Fail'])) {
            $alerts[] = ['type'=>'danger','icon'=>'bi-x-octagon-fill',
                'message'=>$sw ? 'Umefeli. Unahitaji msaada wa haraka!' : 'Failed. Seek urgent academic support!'];
        }
        if ($latestSummary && in_array($latestSummary->division,['Distinction', 'Merit'])) {
            $alerts[] = ['type'=>'success','icon'=>'bi-star-fill',
                'message'=>$sw ? "Hongera! Umepata {$latestSummary->division}. Endelea hivyo!" : "Congratulations! {$latestSummary->division}. Keep it up!"];
        }
        return $alerts;
    }

    protected function computeBadges($student, $summaries, $latestSummary): array
    {
        $sw = app()->getLocale()==='sw';
        $badges = [];
        if ($latestSummary?->division === 'Distinction') {
            $badges[] = ['icon'=>'🏆','title'=>$sw?'Bingwa wa Darasa':'Class Champion','color'=>'#f59e0b','desc'=>$sw?'Umepata Distinction':'Achieved Distinction'];
        }
        if ($latestSummary?->position === 1) {
            $badges[] = ['icon'=>'🥇','title'=>$sw?'Kwanza Darasani':'Top of Class','color'=>'#eab308','desc'=>$sw?'Nafasi ya 1 darasani':'Ranked #1 in class'];
        }
        if ($summaries->count() >= 3) {
            $improving = true;
            $avgs = $summaries->pluck('average_marks');
            for ($i = 1; $i < $avgs->count(); $i++) {
                if ($avgs[$i] <= $avgs[$i-1]) { $improving = false; break; }
            }
            if ($improving) {
                $badges[] = ['icon'=>'📈','title'=>$sw?'Inaboresha':'Consistent Improver','color'=>'#22c55e','desc'=>$sw?'Unaboresha kila wakati':'Improving every exam'];
            }
        }
        if ($latestSummary && $latestSummary->average_marks >= 81) {
            $badges[] = ['icon'=>'⭐','title'=>$sw?'Mwanafunzi Bora':'Excellence Award','color'=>'#3b82f6','desc'=>$sw?'Wastani 81%+':'Average above 81%'];
        }
        if ($summaries->count() >= 5) {
            $badges[] = ['icon'=>'📚','title'=>$sw?'Mwanafunzi Makini':'Dedicated Student','color'=>'#7c3aed','desc'=>$sw?'Amefanya mitihani 5+':'Completed 5+ exams'];
        }
        if (empty($badges)) {
            $badges[] = ['icon'=>'🌱','title'=>$sw?'Anaanza Safari':'Getting Started','color'=>'#64748b','desc'=>$sw?'Endelea kujifunza!':'Keep learning!'];
        }
        return $badges;
    }
}