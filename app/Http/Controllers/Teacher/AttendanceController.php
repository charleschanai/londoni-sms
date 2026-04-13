<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Student, Stream};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacherId    = auth()->id();
        $allStreamIds = $this->myStreamIds($teacherId);
        $streams      = Stream::whereIn('id', $allStreamIds)->with('schoolClass')->get();

        $students = collect();
        $selectedStream = null;
        $selectedDate   = $request->get('date', now()->format('Y-m-d'));

        if ($streamId = $request->get('stream_id')) {
            $selectedStream = Stream::with('schoolClass')->find($streamId);
            $students = Student::where('current_stream_id', $streamId)
                ->where('is_active', true)
                ->with('user')
                ->orderBy('first_name')
                ->get();
        }

        // Load saved attendance for this stream+date
        $savedAttendance = session('attendance_' . $streamId . '_' . $selectedDate, []);

        return view('teacher.attendance.index', compact(
            'streams', 'students', 'selectedStream', 'selectedDate', 'savedAttendance'
        ));
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'stream_id'  => 'required',
            'date'       => 'required|date',
            'attendance' => 'required|array',
        ]);

        $key = 'attendance_' . $data['stream_id'] . '_' . $data['date'];
        session([$key => $data['attendance']]);

        // Store summary
        $summary = session('attendance_summary', []);
        $streamName = Stream::with('schoolClass')->find($data['stream_id'])?->full_name ?? '';
        $summary[] = [
            'stream_id'   => $data['stream_id'],
            'stream_name' => $streamName,
            'date'        => $data['date'],
            'present'     => count(array_filter($data['attendance'], fn($v) => $v === 'present')),
            'absent'      => count(array_filter($data['attendance'], fn($v) => $v === 'absent')),
            'total'       => count($data['attendance']),
        ];
        session(['attendance_summary' => array_slice($summary, -50)]); // keep last 50

        return redirect()->route('teacher.attendance.index')
            ->with('success', app()->getLocale() === 'sw'
                ? 'Mahudhurio yamehifadhiwa!'
                : 'Attendance saved successfully!');
    }

    public function report()
    {
        $summary = session('attendance_summary', []);
        return view('teacher.attendance.report', compact('summary'));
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