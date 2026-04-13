<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Stream;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function index()
    {
        $teacherId    = auth()->id();
        $allStreamIds = $this->myStreamIds($teacherId);
        $assignments  = session('teacher_assignments_' . $teacherId, []);

        $streams  = Stream::whereIn('id', $allStreamIds)->with('schoolClass')->get();
        $subjects = DB::table('stream_subjects')
            ->where('teacher_id', $teacherId)
            ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
            ->select('subjects.id', 'subjects.name', 'subjects.name_sw')
            ->distinct()->get();

        return view('teacher.assignments.index', compact('assignments', 'streams', 'subjects'));
    }

    public function create()
    {
        $teacherId    = auth()->id();
        $allStreamIds = $this->myStreamIds($teacherId);
        $streams  = Stream::whereIn('id', $allStreamIds)->with('schoolClass')->get();
        $subjects = DB::table('stream_subjects')
            ->where('teacher_id', $teacherId)
            ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
            ->select('subjects.id', 'subjects.name', 'subjects.name_sw')
            ->distinct()->get();

        return view('teacher.assignments.create', compact('streams', 'subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'subject_id'  => 'required',
            'stream_id'   => 'required',
            'deadline'    => 'required|date',
        ]);

        $teacherId   = auth()->id();
        $assignments = session('teacher_assignments_' . $teacherId, []);

        $streamName = Stream::with('schoolClass')->find($data['stream_id'])?->full_name ?? '';
        $subjectName = DB::table('subjects')->where('id', $data['subject_id'])
            ->value(app()->getLocale() === 'sw' ? 'name_sw' : 'name') ?? '';

        $assignments[] = [
            'id'          => time(),
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'subject_id'  => $data['subject_id'],
            'subject_name'=> $subjectName,
            'stream_id'   => $data['stream_id'],
            'stream_name' => $streamName,
            'deadline'    => $data['deadline'],
            'created_at'  => now()->toDateTimeString(),
        ];

        session(['teacher_assignments_' . $teacherId => $assignments]);

        return redirect()->route('teacher.assignments.index')
            ->with('success', app()->getLocale() === 'sw' ? 'Kazi imeundwa!' : 'Assignment created!');
    }

    public function destroy($id)
    {
        $teacherId   = auth()->id();
        $assignments = session('teacher_assignments_' . $teacherId, []);
        $assignments = array_filter($assignments, fn($a) => $a['id'] != $id);
        session(['teacher_assignments_' . $teacherId => array_values($assignments)]);

        return back()->with('success', app()->getLocale() === 'sw' ? 'Imefutwa.' : 'Deleted.');
    }

    private function myStreamIds($teacherId)
    {
        return DB::table('stream_subjects')
            ->where('teacher_id', $teacherId)
            ->pluck('stream_id')
            ->merge(Stream::where('class_teacher_id', $teacherId)->pluck('id'))
            ->unique()->values();
    }
}