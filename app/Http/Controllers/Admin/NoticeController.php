<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::with('creator')->latest()->paginate(15);
        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'content'    => 'required|string',
            'audience'   => 'required|in:all,teachers,students,parents',
            'is_active'  => 'boolean',
            'expires_at' => 'nullable|date|after:today',
        ]);

        $data['created_by'] = auth()->id();
        Notice::create($data);

        return redirect()->route('admin.notices.index')
            ->with('success', __('messages.created_success'));
    }

    public function edit(Notice $notice)
    {
        return view('admin.notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:200',
            'content'    => 'required|string',
            'audience'   => 'required|in:all,teachers,students,parents',
            'is_active'  => 'boolean',
            'expires_at' => 'nullable|date',
        ]);

        $notice->update($data);
        return redirect()->route('admin.notices.index')
            ->with('success', __('messages.updated_success'));
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return back()->with('success', __('messages.deleted_success'));
    }
}
