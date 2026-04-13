<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Notice, Stream};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function index()
    {
        $teacherId    = auth()->id();
        $allStreamIds = $this->myStreamIds($teacherId);
        $streams      = Stream::whereIn('id', $allStreamIds)->with('schoolClass')->get();

        $myAnnouncements = Notice::where('created_by', $teacherId)
            ->latest()->paginate(10);

        $schoolNotices = Notice::where('is_active', true)
            ->whereIn('audience', ['all', 'teachers'])
            ->where('created_by', '!=', $teacherId)
            ->latest()->limit(5)->get();

        return view('teacher.announcements.index', compact(
            'myAnnouncements', 'schoolNotices', 'streams'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:200',
            'content'  => 'required|string',
            'audience' => 'required|in:all,teachers,students,parents',
        ]);

        Notice::create([
            'title'      => $data['title'],
            'content'    => $data['content'],
            'audience'   => $data['audience'],
            'created_by' => auth()->id(),
            'is_active'  => true,
        ]);

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Tangazo limetumwa!'
            : 'Announcement posted!');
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