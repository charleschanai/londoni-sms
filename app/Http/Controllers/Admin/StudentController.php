<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Student, Stream, AcademicYear};
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['user', 'stream.schoolClass'])->where('is_active', true);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('admission_number', 'like', "%$search%");
            });
        }

        if ($streamId = $request->get('stream_id')) {
            $query->where('current_stream_id', $streamId);
        }

        $students = $query->orderBy('first_name')->paginate(25);
        $streams  = Stream::with('schoolClass')
            ->where('academic_year_id', AcademicYear::current()?->id)
            ->get();

        return view('admin.students.index', compact('students', 'streams'));
    }

    public function show(Student $student)
    {
        $student->load(['user', 'stream.schoolClass', 'summaries.exam', 'results.subject']);
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $streams = Stream::with('schoolClass')->get();
        return view('admin.students.edit', compact('student', 'streams'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'middle_name'       => 'nullable|string|max:100',
            'date_of_birth'     => 'required|date',
            'gender'            => 'required|in:male,female',
            'current_stream_id' => 'required|exists:streams,id',
            'address'           => 'nullable|string',
        ]);

        $student->update($data);
        $student->user->update(['name' => "{$data['first_name']} {$data['last_name']}"]);

        return redirect()->route('admin.students.show', $student)
            ->with('success', __('messages.updated_success'));
    }

    public function promote(Request $request, Student $student)
    {
        $data = $request->validate([
            'new_stream_id' => 'required|exists:streams,id',
        ]);

        $student->update(['current_stream_id' => $data['new_stream_id']]);

        return back()->with('success', __('messages.student_promoted'));
    }
}
