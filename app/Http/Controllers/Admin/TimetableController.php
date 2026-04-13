<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Timetable, Stream, Subject, AcademicYear, SchoolClass};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    // ── INDEX: show full timetable for selected stream ─────────────
    public function index(Request $request)
    {
        $currentYear = AcademicYear::current();
        $streams     = Stream::where('academic_year_id', $currentYear?->id)
            ->with('schoolClass')
            ->orderBy('class_id')
            ->get();

        $selectedStreamId = $request->get('stream_id', $streams->first()?->id);
        $selectedStream   = $streams->firstWhere('id', $selectedStreamId);

        // Load timetable for selected stream
        $timetable = [];
        $conflicts = [];

        if ($selectedStream) {
            $entries = Timetable::where('stream_id', $selectedStreamId)
                ->where('is_active', true)
                ->with(['subject','teacher'])
                ->get();

            // Organize by day
            foreach (Timetable::orderedDays() as $day) {
                $timetable[$day] = $entries
                    ->where('day', $day)
                    ->sortBy('start_time')
                    ->values();
            }
        }

        $slots     = Timetable::periodSlots();
        $days      = Timetable::orderedDays();

        return view('admin.timetable.index', compact(
            'streams','selectedStream','selectedStreamId',
            'timetable','slots','days','currentYear'
        ));
    }

    // ── CREATE: show form to add a period ─────────────────────────
    public function create(Request $request)
    {
        $currentYear = AcademicYear::current();
        $streams     = Stream::where('academic_year_id', $currentYear?->id)
            ->with('schoolClass')->orderBy('class_id')->get();

        $selectedStreamId = $request->get('stream_id');
        $selectedStream   = $streams->firstWhere('id', $selectedStreamId);

        // Subjects assigned to this stream
        $streamSubjects = collect();
        if ($selectedStream) {
            $streamSubjects = DB::table('stream_subjects')
                ->where('stream_id', $selectedStreamId)
                ->join('subjects','subjects.id','=','stream_subjects.subject_id')
                ->join('users','users.id','=','stream_subjects.teacher_id')
                ->select('subjects.id as subject_id','subjects.name','subjects.name_sw',
                    'users.id as teacher_id','users.name as teacher_name')
                ->get();
        }

        $slots = Timetable::periodSlots();
        $days  = Timetable::orderedDays();

        return view('admin.timetable.create', compact(
            'streams','selectedStream','selectedStreamId',
            'streamSubjects','slots','days','currentYear'
        ));
    }

    // ── STORE: save new period ─────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'stream_id'   => 'required|exists:streams,id',
            'subject_id'  => 'required|exists:subjects,id',
            'teacher_id'  => 'required|exists:users,id',
            'day'         => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time'  => 'required',
            'room'        => 'nullable|string|max:50',
        ]);

        // Auto-compute end_time from the period slot definition
        $slot = collect(Timetable::periodSlots())->firstWhere('start', $data['start_time']);
        $data['end_time'] = $slot['end'] ?? date('H:i', strtotime($data['start_time']) + 3600);
        $data['academic_year_id'] = AcademicYear::current()?->id;

        // ── Conflict check 1: same stream + day + time ─────────────
        $streamConflict = Timetable::where('stream_id', $data['stream_id'])
            ->where('day', $data['day'])
            ->where('start_time', $data['start_time'])
            ->where('is_active', true)
            ->first();

        if ($streamConflict) {
            $sw = app()->getLocale() === 'sw';
            return back()->withInput()->withErrors([
                'start_time' => $sw
                    ? "Darasa lina kipindi kingine saa hiyo hiyo ({$data['day']} {$data['start_time']})."
                    : "This stream already has a period at {$data['day']} {$data['start_time']}.",
            ]);
        }

        // ── Conflict check 2: teacher already teaching somewhere ───
        $teacherConflict = Timetable::where('teacher_id', $data['teacher_id'])
            ->where('day', $data['day'])
            ->where('start_time', $data['start_time'])
            ->where('is_active', true)
            ->with('stream.schoolClass')
            ->first();

        if ($teacherConflict) {
            $sw = app()->getLocale() === 'sw';
            $where = $teacherConflict->stream?->full_name ?? '';
            return back()->withInput()->withErrors([
                'teacher_id' => $sw
                    ? "Mwalimu huyu ana kipindi kingine saa hiyo hiyo ($where — {$data['day']} {$data['start_time']})."
                    : "This teacher already has a class at {$data['day']} {$data['start_time']} ({$where}).",
            ]);
        }

        Timetable::create($data);

        DashboardController::logActivity('timetable_added', "Added timetable period: {$data['day']} {$data['start_time']}");

        return redirect()
            ->route('admin.timetable.index', ['stream_id' => $data['stream_id']])
            ->with('success', app()->getLocale() === 'sw'
                ? 'Kipindi kimeongezwa kwenye ratiba!'
                : 'Period added to timetable!');
    }

    // ── DESTROY: remove a period ───────────────────────────────────
    public function destroy(Timetable $timetable)
    {
        $streamId = $timetable->stream_id;
        $timetable->delete();

        DashboardController::logActivity('timetable_deleted', "Removed timetable period");

        return redirect()
            ->route('admin.timetable.index', ['stream_id' => $streamId])
            ->with('success', app()->getLocale() === 'sw'
                ? 'Kipindi kimefutwa!'
                : 'Period removed!');
    }

    // ── OVERVIEW: all streams full week ───────────────────────────
    public function overview()
    {
        $currentYear = AcademicYear::current();
        $streams     = Stream::where('academic_year_id', $currentYear?->id)
            ->with('schoolClass')
            ->withCount([
                'timetables as periods_count' => fn($q) => $q->where('is_active', true)
            ])
            ->orderBy('class_id')
            ->get();

        $totalPeriods = Timetable::where('is_active', true)->count();
        $days         = Timetable::orderedDays();

        return view('admin.timetable.overview', compact('streams','days','totalPeriods','currentYear'));
    }

    // ── TEACHER TIMETABLE (admin view of a teacher's schedule) ────
    public function teacherView(Request $request)
    {
        $currentYear = AcademicYear::current();

        $teachers = DB::table('users')
            ->where('role','teacher')
            ->orderBy('name')
            ->get();

        $selectedTeacherId = $request->get('teacher_id', $teachers->first()?->id);

        $timetable = [];
        if ($selectedTeacherId) {
            $entries = Timetable::where('teacher_id', $selectedTeacherId)
                ->where('is_active', true)
                ->with(['subject','stream.schoolClass'])
                ->get();

            foreach (Timetable::orderedDays() as $day) {
                $timetable[$day] = $entries
                    ->where('day', $day)
                    ->sortBy('start_time')
                    ->values();
            }
        }

        $slots    = Timetable::periodSlots();
        $days     = Timetable::orderedDays();

        return view('admin.timetable.teacher-view', compact(
            'teachers','selectedTeacherId','timetable','slots','days','currentYear'
        ));
    }
}