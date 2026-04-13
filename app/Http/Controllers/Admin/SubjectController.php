<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount(['results', 'streams'])->get()->groupBy('level_type');
        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'name_sw'    => 'required|string|max:100',
            'code'       => 'required|string|max:10|unique:subjects,code',
            'level_type' => 'required|in:o_level,a_level,both',
            'is_core'    => 'boolean',
        ]);

        Subject::create($data);

        return redirect()->route('admin.subjects.index')
            ->with('success', __('messages.created_success'));
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'name_sw'    => 'required|string|max:100',
            'code'       => 'required|string|max:10|unique:subjects,code,' . $subject->id,
            'level_type' => 'required|in:o_level,a_level,both',
            'is_core'    => 'boolean',
        ]);

        $subject->update($data);

        return redirect()->route('admin.subjects.index')
            ->with('success', __('messages.updated_success'));
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', __('messages.deleted_success'));
    }
}
