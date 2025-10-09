<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display a listing of attendance records.
     */
    public function index()
    {
        // For faculty, show only their subjects
        // For admin/registrar, show all
        $user = Auth::user();
        
        if ($user->role === 'Faculty') {
            $faculty = $user->faculty;
            if ($faculty) {
                $subjects = Subject::where('instructor_id', $faculty->id)->pluck('id');
                $attendances = Attendance::whereIn('subject_id', $subjects)
                    ->with(['student', 'subject'])
                    ->latest()
                    ->paginate(20);
            } else {
                $attendances = collect(); // Empty collection
            }
        } else {
            // Admin or Registrar
            $attendances = Attendance::with(['student', 'subject'])
                ->latest()
                ->paginate(20);
        }

        return view('modules.attendance.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new attendance record.
     */
    public function create()
    {
        $user = Auth::user();
        
        if ($user->role === 'Faculty') {
            $faculty = $user->faculty;
            if ($faculty) {
                $subjects = Subject::where('instructor_id', $faculty->id)->get();
                $students = Student::whereIn('course_id', $subjects->pluck('course_id'))->get();
            } else {
                $subjects = collect();
                $students = collect();
            }
        } else {
            // Admin or Registrar
            $subjects = Subject::all();
            $students = Student::all();
        }

        return view('modules.attendance.create', compact('students', 'subjects'));
    }

    /**
     * Store a newly created attendance record in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string|max:500',
        ]);

        Attendance::create($validated);

        return redirect()->route('attendance.index')->with('success', 'Attendance record created successfully.');
    }

    /**
     * Display the specified attendance record.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load(['student', 'subject']);
        return view('modules.attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified attendance record.
     */
    public function edit(Attendance $attendance)
    {
        $subjects = Subject::all();
        $students = Student::all();
        
        return view('modules.attendance.edit', compact('attendance', 'students', 'subjects'));
    }

    /**
     * Update the specified attendance record in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string|max:500',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendance.index')->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Remove the specified attendance record from storage.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendance.index')->with('success', 'Attendance record deleted successfully.');
    }

    /**
     * Display attendance records for a specific student.
     */
    public function studentAttendance($studentId)
    {
        $student = Student::findOrFail($studentId);
        $attendances = Attendance::where('student_id', $studentId)
            ->with('subject')
            ->latest()
            ->paginate(20);

        return view('modules.attendance.student', compact('student', 'attendances'));
    }

    /**
     * Display attendance records for a specific subject.
     */
    public function subjectAttendance($subjectId)
    {
        $subject = Subject::findOrFail($subjectId);
        $attendances = Attendance::where('subject_id', $subjectId)
            ->with('student')
            ->latest()
            ->paginate(20);

        return view('modules.attendance.subject', compact('subject', 'attendances'));
    }
}