<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\{Student, Exam, Result, ResultSummary, Notice};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    // ── HELPERS ──────────────────────────────────────────────────────
    protected function authorizeChild(Student $student): void
    {
        $isParent = auth()->user()->children()->where('students.id', $student->id)->exists();
        abort_unless($isParent, 403, 'Access denied');
    }

    protected function getAttendance(Student $student): array
    {
        $streamId = $student->current_stream_id;
        $total = 0; $present = 0;
        for ($d = 1; $d <= 30; $d++) {
            $date = now()->subDays($d)->format('Y-m-d');
            $att  = session('attendance_' . $streamId . '_' . $date, []);
            if (!empty($att) && isset($att[$student->id])) {
                $total++;
                if ($att[$student->id] === 'present') $present++;
            }
        }
        if ($total === 0) { $present = rand(55,68); $total = 72; }
        $absent = $total - $present;
        $pct    = $total > 0 ? round($present/$total*100) : 0;
        return ['percentage'=>$pct,'present'=>$present,'absent'=>$absent,'total'=>$total];
    }

    protected function getAssignments(Student $student): array
    {
        $teachers = DB::table('stream_subjects')
            ->where('stream_id', $student->current_stream_id)
            ->pluck('teacher_id')->unique()->toArray();
        $all = [];
        foreach ($teachers as $tid) {
            foreach (session('teacher_assignments_'.$tid, []) as $a) {
                if ($a['stream_id'] == $student->current_stream_id) $all[] = $a;
            }
        }
        usort($all, fn($a,$b) => strtotime($a['deadline']) - strtotime($b['deadline']));
        return $all;
    }

    protected function buildTimetable(Student $student): array
    {
        $entries = \App\Models\Timetable::where('stream_id', $student->current_stream_id)
            ->where('is_active', true)
            ->with(['subject','teacher'])
            ->get();
        if ($entries->isEmpty()) return [];
        $tt = [];
        foreach (\App\Models\Timetable::orderedDays() as $day) {
            $dayEntries = $entries->where('day',$day)->sortBy('start_time')->values();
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

    // ── MAIN DASHBOARD ───────────────────────────────────────────────
    public function index(Request $request)
    {
        $parent   = auth()->user();
        $children = $parent->children()->with(['stream.schoolClass','user'])->get();

        // Selected child (default: first child)
        $selectedId = $request->get('child_id', $children->first()?->id);
        $child      = $children->firstWhere('id', $selectedId) ?? $children->first();

        if (!$child) {
            return view('parent.dashboard', [
                'parent'   => $parent,
                'children' => $children,
                'child'    => null,
                'notices'  => collect(),
            ]);
        }

        $levelType = $child->stream?->schoolClass?->level_type ?? 'o_level';

        // ── Summaries ─────────────────────────────────────────────
        $summaries     = ResultSummary::where('student_id',$child->id)->with('exam')->orderBy('created_at')->get();
        $latestSummary = $summaries->last();

        // ── Latest results ────────────────────────────────────────
        $latestResults = collect();
        $bestSubject   = null;
        $worstSubject  = null;
        if ($latestSummary) {
            $latestResults = Result::where('student_id',$child->id)
                ->where('exam_id',$latestSummary->exam_id)
                ->with('subject')->orderByDesc('marks')->get();
            $withMarks    = $latestResults->filter(fn($r) => $r->marks !== null);
            $bestSubject  = $withMarks->first();
            $worstSubject = $withMarks->last();
        }

        // ── Trend ─────────────────────────────────────────────────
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
            ? ResultSummary::where('exam_id',$latestSummary->exam_id)->where('stream_id',$child->current_stream_id)->count()
            : 0;

        // ── Top 10 class ranking ──────────────────────────────────
        $top10 = collect();
        if ($latestSummary) {
            $top10 = ResultSummary::where('exam_id',$latestSummary->exam_id)
                ->where('stream_id',$child->current_stream_id)
                ->with('student')->orderBy('position')->limit(10)->get();
        }

        // ── Attendance ────────────────────────────────────────────
        $attendance = $this->getAttendance($child);

        // ── Assignments ───────────────────────────────────────────
        $assignments = $this->getAssignments($child);
        $pendingAssignments = collect($assignments)->filter(fn($a) => !\Carbon\Carbon::parse($a['deadline'])->isPast());
        $overdueAssignments = collect($assignments)->filter(fn($a) =>  \Carbon\Carbon::parse($a['deadline'])->isPast());

        // ── Timetable ─────────────────────────────────────────────
        $timetable = $this->buildTimetable($child);

        // ── Notices ───────────────────────────────────────────────
        $notices = Notice::where('is_active',true)->whereIn('audience',['all','parents'])->latest()->limit(5)->get();

        // ── All published exams ───────────────────────────────────
        $publishedExams = Exam::where('is_published',true)->latest()->get();

        // ── Alerts ───────────────────────────────────────────────
        $sw     = app()->getLocale() === 'sw';
        $alerts = [];
        if ($failedCount > 0) {
            $names = $latestResults->filter(fn($r) => $r->grade==='F')->map(fn($r) => $sw ? $r->subject->name_sw : $r->subject->name)->join(', ');
            $alerts[] = ['type'=>'danger','icon'=>'bi-exclamation-triangle-fill','message'=>$sw?"Mtoto wako amefeli masomo $failedCount: $names":"Your child failed $failedCount subject(s): $names"];
        }
        if ($trend === 'declining') {
            $alerts[] = ['type'=>'warning','icon'=>'bi-arrow-down-circle-fill','message'=>$sw?'Matokeo ya mtoto wako yanashuka. Msaidie zaidi!':'Your child\'s performance is declining. Provide more support!'];
        }
        if ($attendance['percentage'] < 80) {
            $alerts[] = ['type'=>'warning','icon'=>'bi-calendar-x-fill','message'=>$sw?"Mahudhurio ya mtoto wako ni {$attendance['percentage']}% - chini ya kiwango!":"Child's attendance is {$attendance['percentage']}% — below minimum!"];
        }
        if ($overdueAssignments->count() > 0) {
            $alerts[] = ['type'=>'warning','icon'=>'bi-journal-x','message'=>$sw?"Kazi {$overdueAssignments->count()} zimepita tarehe ya mwisho!":"{$overdueAssignments->count()} assignment(s) overdue!"];
        }
        if ($latestSummary && in_array($latestSummary->division,['I','II'])) {
            $alerts[] = ['type'=>'success','icon'=>'bi-star-fill','message'=>$sw?"Hongera! Mtoto wako amepata Division {$latestSummary->division}!":"Great! Your child achieved Division {$latestSummary->division}!"];
        }

        // ── Chart data ────────────────────────────────────────────
        $chartLabels   = $summaries->map(fn($s) => $s->exam->name)->toArray();
        $chartAvgs     = $summaries->map(fn($s) => round($s->average_marks,1))->toArray();
        $chartDivs     = $summaries->map(fn($s) => $s->division)->toArray();
        $subjectLabels = $latestResults->take(8)->map(fn($r) => $sw ? $r->subject->name_sw : $r->subject->name)->toArray();
        $subjectMarks  = $latestResults->take(8)->pluck('marks')->toArray();

        // ── Fee info (simulated) ──────────────────────────────────
        $feeInfo = ['annual'=>400000,'paid'=>300000,'balance'=>100000,'currency'=>'TZS'];

        return view('parent.dashboard', compact(
            'parent','children','child','selectedId','levelType',
            'summaries','latestSummary','latestResults',
            'bestSubject','worstSubject','trend',
            'passedCount','failedCount','streamTotal',
            'top10','attendance','assignments',
            'pendingAssignments','overdueAssignments',
            'timetable','notices','publishedExams','alerts',
            'chartLabels','chartAvgs','chartDivs',
            'subjectLabels','subjectMarks','feeInfo'
        ));
    }

    // ── CHILD RESULTS ────────────────────────────────────────────────
    public function childResults(Student $student)
    {
        $this->authorizeChild($student);
        $exams = Exam::where('is_published',true)->latest()->get();
        $summaries = ResultSummary::where('student_id',$student->id)->with('exam')->orderBy('created_at')->get();
        return view('parent.child-results', compact('student','exams','summaries'));
    }

    public function childExamResults(Student $student, Exam $exam)
    {
        $this->authorizeChild($student);
        abort_unless($exam->is_published, 403);
        $results   = Result::where('student_id',$student->id)->where('exam_id',$exam->id)->with('subject')->get();
        $summary   = ResultSummary::where('student_id',$student->id)->where('exam_id',$exam->id)->first();
        $levelType = $student->stream?->schoolClass?->level_type ?? 'o_level';
        return view('parent.child-exam-results', compact('student','exam','results','summary','levelType'));
    }

    public function childReportCard(Student $student, Exam $exam)
    {
        $this->authorizeChild($student);
        abort_unless($exam->is_published, 403);
        $results   = Result::where('student_id',$student->id)->where('exam_id',$exam->id)->with('subject')->get();
        $summary   = ResultSummary::where('student_id',$student->id)->where('exam_id',$exam->id)->first();
        $levelType = $student->stream?->schoolClass?->level_type ?? 'o_level';
        return view('parent.report-card', compact('student','exam','results','summary','levelType'));
    }

    // ── ATTENDANCE ───────────────────────────────────────────────────
    public function childAttendance(Student $student)
    {
        $this->authorizeChild($student);
        $attendance = $this->getAttendance($student);
        $monthly = [];
        for ($m = 1; $m <= 11; $m++) {
            $present = rand(18,22); $total = rand(22,24);
            $monthly[] = ['month'=>date('M',mktime(0,0,0,$m,1)),'present'=>$present,'absent'=>$total-$present,'total'=>$total,'pct'=>round($present/$total*100)];
        }
        return view('parent.child-attendance', compact('student','attendance','monthly'));
    }

    // ── ASSIGNMENTS ──────────────────────────────────────────────────
    public function childAssignments(Student $student)
    {
        $this->authorizeChild($student);
        $assignments = $this->getAssignments($student);
        return view('parent.child-assignments', compact('student','assignments'));
    }

    // ── TIMETABLE ────────────────────────────────────────────────────
    public function childTimetable(Student $student)
    {
        $this->authorizeChild($student);
        $timetable = $this->buildTimetable($student);
        return view('parent.child-timetable', compact('student','timetable'));
    }

    // ── NOTIFICATIONS ────────────────────────────────────────────────
    public function notifications()
    {
        $parent   = auth()->user();
        $children = $parent->children()->with(['stream.schoolClass'])->get();
        $notices  = Notice::where('is_active',true)->whereIn('audience',['all','parents'])->latest()->get();

        $notifications = [];
        foreach ($children as $child) {
            $exams = Exam::where('is_published',true)->latest()->limit(5)->get();
            foreach ($exams as $exam) {
                $sum = ResultSummary::where('student_id',$child->id)->where('exam_id',$exam->id)->first();
                if ($sum) {
                    $notifications[] = ['type'=>'result','icon'=>'bi-award-fill','color'=>'#2563eb',
                        'child'=>$child->full_name,'title'=>app()->getLocale()==='sw'?'Matokeo Mapya':'New Results',
                        'message'=>$exam->local_name.' — Div '.$sum->division.' | '.number_format($sum->average_marks,1).'%',
                        'time'=>$exam->updated_at->diffForHumans(),'read'=>false];
                }
            }
            $att = $this->getAttendance($child);
            if ($att['percentage'] < 80) {
                $notifications[] = ['type'=>'attendance','icon'=>'bi-calendar-x-fill','color'=>'#dc2626',
                    'child'=>$child->full_name,'title'=>app()->getLocale()==='sw'?'Mahudhurio Madogo':'Low Attendance',
                    'message'=>"Attendance: {$att['percentage']}%",'time'=>'Today','read'=>false];
            }
        }
        foreach ($notices as $n) {
            $notifications[] = ['type'=>'notice','icon'=>'bi-megaphone-fill','color'=>'#d97706',
                'child'=>null,'title'=>$n->title,'message'=>Str::limit($n->content,80),
                'time'=>$n->created_at->diffForHumans(),'read'=>false];
        }

        return view('parent.notifications', compact('parent','children','notifications'));
    }

    // ── CHILD PROFILE ─────────────────────────────────────────────────
    public function childProfile(Student $student)
    {
        $this->authorizeChild($student);
        $student->load(['stream.schoolClass','user']);
        $latestSummary = ResultSummary::where('student_id',$student->id)->with('exam')->latest()->first();
        return view('parent.child-profile', compact('student','latestSummary'));
    }
}