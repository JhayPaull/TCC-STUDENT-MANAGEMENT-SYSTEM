<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index()
    {
        $courses = Course::with('department')->orderBy('name')->paginate(15);
        return view('modules.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('modules.courses.create', compact('departments'));
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:1000',
            'duration_years' => 'required|integer|min:1|max:6',
            'total_units' => 'required|integer|min:1',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        $course->load(['department', 'subjects']);
        return view('modules.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        $departments = Department::orderBy('name')->get();
        return view('modules.courses.edit', compact('course', 'departments'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:1000',
            'duration_years' => 'required|integer|min:1|max:6',
            'total_units' => 'required|integer|min:1',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}