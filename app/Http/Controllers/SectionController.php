<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Department;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Display a listing of sections.
     */
    public function index()
    {
        $sections = Section::with('department')->orderBy('name')->paginate(15);
        return view('modules.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new section.
     */
    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('modules.sections.create', compact('departments'));
    }

    /**
     * Store a newly created section in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sections',
            'department_id' => 'required|exists:departments,id',
            'year_level' => 'required|integer|min:1|max:5',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        Section::create($request->all());

        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully!');
    }

    /**
     * Display the specified section.
     */
    public function show(Section $section)
    {
        $section->load(['department', 'students']);
        return view('modules.sections.show', compact('section'));
    }

    /**
     * Show the form for editing the specified section.
     */
    public function edit(Section $section)
    {
        $departments = Department::orderBy('name')->get();
        return view('modules.sections.edit', compact('section', 'departments'));
    }

    /**
     * Update the specified section in storage.
     */
    public function update(Request $request, Section $section)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sections,name,' . $section->id,
            'department_id' => 'required|exists:departments,id',
            'year_level' => 'required|integer|min:1|max:5',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);

        $section->update($request->all());

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully!');
    }

    /**
     * Remove the specified section from storage.
     */
    public function destroy(Section $section)
    {
        $section->delete();

        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully!');
    }
}