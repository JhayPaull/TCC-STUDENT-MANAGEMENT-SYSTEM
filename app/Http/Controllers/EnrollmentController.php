<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Department;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of enrollments.
     */
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'subject'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('modules.enrollment.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new enrollment.
     */
    public function create()
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('subject_title')->get();
        $departments = Department::orderBy('name')->get();
        
        return view('modules.enrollment.create', compact('students', 'subjects', 'departments'));
    }

    /**
     * Store a newly created enrollment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'enrollment_date' => 'required|date',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:1st,2nd,Summer',
        ]);

        // Check if student is already enrolled in this subject for this academic year and semester
        $existingEnrollment = Enrollment::where('student_id', $request->student_id)
            ->where('subject_id', $request->subject_id)
            ->where('academic_year', $request->academic_year)
            ->where('semester', $request->semester)
            ->first();

        if ($existingEnrollment) {
            return back()->withErrors([
                'enrollment' => 'Student is already enrolled in this subject for the selected academic year and semester.'
            ])->withInput();
        }

        Enrollment::create([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'enrollment_date' => $request->enrollment_date,
            'academic_year' => $request->academic_year,
            'semester' => $request->semester,
            'status' => 'active'
        ]);

        return redirect()->route('enrollment.index')
            ->with('success', 'Student enrolled successfully!');
    }

    /**
     * Display the specified enrollment.
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'subject']);
        return view('modules.enrollment.show', compact('enrollment'));
    }

    /**
     * Show the form for editing the specified enrollment.
     */
    public function edit(Enrollment $enrollment)
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('subject_title')->get();
        
        return view('modules.enrollment.edit', compact('enrollment', 'students', 'subjects'));
    }

    /**
     * Update the specified enrollment in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'enrollment_date' => 'required|date',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:1st,2nd,Summer',
            'status' => 'required|in:active,completed,dropped,withdrawn'
        ]);

        $enrollment->update($request->all());

        return redirect()->route('enrollment.index')
            ->with('success', 'Enrollment updated successfully!');
    }

    /**
     * Remove the specified enrollment from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollment.index')
            ->with('success', 'Enrollment deleted successfully!');
    }

    /**
     * Get enrollment statistics for dashboard
     */
    public function getEnrollmentStats()
    {
        $stats = [
            'total_enrollments' => Enrollment::count(),
            'active_enrollments' => Enrollment::where('status', 'active')->count(),
            'completed_enrollments' => Enrollment::where('status', 'completed')->count(),
            'current_semester_enrollments' => Enrollment::where('academic_year', now()->year)
                ->where('semester', $this->getCurrentSemester())->count()
        ];

        return $stats;
    }

    private function getCurrentSemester()
    {
        $month = now()->month;
        
        if ($month >= 6 && $month <= 10) {
            return '1st';
        } elseif ($month >= 11 || $month <= 3) {
            return '2nd';
        } else {
            return 'Summer';
        }
    }
}