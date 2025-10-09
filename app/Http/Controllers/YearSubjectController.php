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

        // Check if the maximum number of subjects (15) has been reached for this department and year level
        if (YearSubject::hasReachedLimit($request->department_id, $request->year_level)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['subject_id' => 'Maximum of 15 subjects allowed for this department and year level.']);
        }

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

        // Check if the maximum number of subjects (15) has been reached for this department and year level
        // But allow updating if it's the same subject
        if ($yearSubject->department_id != $request->department_id || $yearSubject->year_level != $request->year_level) {
            if (YearSubject::hasReachedLimit($request->department_id, $request->year_level)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['subject_id' => 'Maximum of 15 subjects allowed for this department and year level.']);
            }
        }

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

    /**
     * Get subjects by department for dynamic loading
     */
    public function getSubjectsByDepartment(Request $request)
    {
        $departmentId = $request->get('department_id');
        $subjects = Subject::where('department_id', $departmentId)->get();
        return response()->json($subjects);
    }
}