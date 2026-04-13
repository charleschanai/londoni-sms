<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Term, AcademicYear};
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function index()
    {
        $terms = Term::with('academicYear')->latest()->paginate(15);
        return view('admin.terms.index', compact('terms'));
    }

    public function create()
    {
        $academicYears = AcademicYear::all();
        return view('admin.terms.create', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name'             => 'required|string|max:50',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'is_current'       => 'boolean',
        ]);

        if (!empty($data['is_current'])) {
            Term::where('is_current', true)->update(['is_current' => false]);
        }

        Term::create($data);

        return redirect()->route('admin.terms.index')
            ->with('success', __('messages.created_success'));
    }

    public function edit(Term $term)
    {
        $academicYears = AcademicYear::all();
        return view('admin.terms.edit', compact('term', 'academicYears'));
    }

    public function update(Request $request, Term $term)
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'name'             => 'required|string|max:50',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'is_current'       => 'boolean',
        ]);

        if (!empty($data['is_current'])) {
            Term::where('is_current', true)
                ->where('id', '!=', $term->id)
                ->update(['is_current' => false]);
        }

        $term->update($data);

        return redirect()->route('admin.terms.index')
            ->with('success', __('messages.updated_success'));
    }

    public function destroy(Term $term)
    {
        $term->delete();
        return back()->with('success', __('messages.deleted_success'));
    }
}
