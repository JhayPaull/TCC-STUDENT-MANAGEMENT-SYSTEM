<?php

namespace App\Http\Controllers;

use App\Models\YearSubject;
use App\Models\Department;
use App\Models\Subject;
use Illuminate\Http\Request;

class YearSubjectController extends Controller
{
    /**
     * Display a listing of the year subjects.
     */
    public function index()
    {
        $yearSubjects = YearSubject::with(['department', 'subject'])->paginate(15);
        return view('modules.year-subjects.index', compact('yearSubjects'));
    }

    /**
     * Show the form for creating a new year subject.
     */
    public function create()
    {
        $departments = Department::all();
        $subjects = Subject::all();
        return view('modules.year-subjects.create', compact('departments', 'subjects'));
    }

    /**
     * Store a newly created year subject in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'subject_id' => 'required|exists:subjects,id',
            'year_level' => 'required|integer|min:1|max:4',
            'academic_year' => 'required|string|max:9', // e.g., 2025-2026
        ]);

        YearSubject::create($request->all());

        return redirect()->route('year-subjects.index')
            ->with('success', 'Year subject created successfully!');
    }

    /**
     * Display the specified year subject.
     */
    public function show(YearSubject $yearSubject)
    {
        return view('modules.year-subjects.show', compact('yearSubject'));
    }

    /**
     * Show the form for editing the specified year subject.
     */
    public function edit(YearSubject $yearSubject)
    {
        $departments = Department::all();
        $subjects = Subject::all();
        return view('modules.year-subjects.edit', compact('yearSubject', 'departments', 'subjects'));
    }

    /**
     * Update the specified year subject in storage.
     */
    public function update(Request $request, YearSubject $yearSubject)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'subject_id' => 'required|exists:subjects,id',
            'year_level' => 'required|integer|min:1|max:4',
            'academic_year' => 'required|string|max:9', // e.g., 2025-2026
        ]);

        $yearSubject->update($request->all());

        return redirect()->route('year-subjects.index')
            ->with('success', 'Year subject updated successfully!');
    }

    /**
     * Remove the specified year subject from storage.
     */
    public function destroy(YearSubject $yearSubject)
    {
        $yearSubject->delete();

        return redirect()->route('year-subjects.index')
            ->with('success', 'Year subject deleted successfully!');
    }
}