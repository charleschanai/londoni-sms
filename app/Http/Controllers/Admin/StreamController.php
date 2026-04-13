<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{SchoolClass, Stream, AcademicYear, Subject, User, Teacher};
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function index()
    {
        $currentYear = AcademicYear::current();
        $streams = Stream::with(['schoolClass', 'classTeacher', 'students'])
            ->where('academic_year_id', $currentYear?->id)
            ->withCount('students')
            ->get()
            ->groupBy('class_id');

        $classes = SchoolClass::orderBy('level')->get();

        return view('admin.streams.index', compact('streams', 'classes', 'currentYear'));
    }

    public function create()
    {
        $classes      = SchoolClass::orderBy('level')->get();
        $academicYears = AcademicYear::all();
        $teachers     = Teacher::with('user')->where('is_active', true)->get();

        return view('admin.streams.create', compact('classes', 'academicYears', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id'         => 'required|exists:classes,id',
            'name'             => 'required|string|max:5',
            'combination'      => 'nullable|string',
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_teacher_id' => 'nullable|exists:users,id',
        ]);

        Stream::create($data);

        return redirect()->route('admin.streams.index')
            ->with('success', __('messages.stream_created'));
    }

    public function show(Stream $stream)
    {
        $stream->load(['schoolClass', 'students.user', 'classTeacher', 'subjects.teachers']);
        $allSubjects = Subject::all();
        $teachers    = Teacher::with('user')->where('is_active', true)->get();

        return view('admin.streams.show', compact('stream', 'allSubjects', 'teachers'));
    }

    public function assignSubjects(Request $request, Stream $stream)
    {
        $data = $request->validate([
            'subjects'   => 'required|array',
            'subjects.*' => 'exists:subjects,id',
            'teachers'   => 'nullable|array',
        ]);

        $sync = [];
        foreach ($data['subjects'] as $subjectId) {
            $sync[$subjectId] = [
                'teacher_id' => $request->input("teachers.$subjectId") ?? null,
            ];
        }

        $stream->subjects()->sync($sync);

        return back()->with('success', __('messages.subjects_assigned'));
    }
}
