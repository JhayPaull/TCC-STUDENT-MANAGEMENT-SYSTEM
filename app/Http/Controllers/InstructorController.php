<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class InstructorController extends Controller
{
    /**
     * Display assigned subjects for the instructor
     */
    public function assignedSubjects()
    {
        $instructor = Auth::user();
        
        // Get faculty record for the current user
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        // Get subjects assigned to this instructor
        $subjects = Subject::where('instructor_id', $faculty->id)->get();
        
        return view('modules.instructor.assigned-subjects', compact('subjects', 'faculty'));
    }
    
    /**
     * Display archived subjects/materials
     */
    public function archived()
    {
        $instructor = Auth::user();
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        // Get archived subjects (assuming there's an archived field or status)
        $archivedSubjects = Subject::where('instructor_id', $faculty->id)
                                  ->where('status', 'archived')
                                  ->get();
        
        return view('modules.instructor.archived', compact('archivedSubjects', 'faculty'));
    }
    
    /**
     * Display trashed items
     */
    public function trash()
    {
        $instructor = Auth::user();
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        // Get trashed subjects (soft deleted)
        $trashedSubjects = Subject::where('instructor_id', $faculty->id)
                                 ->onlyTrashed()
                                 ->get();
        
        return view('modules.instructor.trash', compact('trashedSubjects', 'faculty'));
    }
    
    /**
     * Show subject details and enrolled students
     */
    public function subjectDetails($id)
    {
        $instructor = Auth::user();
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        $subject = Subject::where('id', $id)
                         ->where('instructor_id', $faculty->id)
                         ->firstOrFail();
        
        // Get enrolled students for this subject
        $enrolledStudents = Enrollment::where('subject_id', $subject->id)
                                    ->with('student')
                                    ->get();
        
        return view('modules.instructor.subject-details', compact('subject', 'enrolledStudents', 'faculty'));
    }
    
    /**
     * Restore a trashed subject
     */
    public function restoreSubject($id)
    {
        $instructor = Auth::user();
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        $subject = Subject::where('instructor_id', $faculty->id)
                         ->onlyTrashed()
                         ->findOrFail($id);
        
        $subject->restore();
        
        return redirect()->route('instructor.trash')->with('success', 'Subject restored successfully.');
    }
    
    /**
     * Archive a subject
     */
    public function archiveSubject($id)
    {
        $instructor = Auth::user();
        $faculty = Faculty::where('email', $instructor->email)->first();
        
        if (!$faculty) {
            return redirect()->route('dashboard')->with('error', 'Faculty profile not found.');
        }
        
        $subject = Subject::where('id', $id)
                         ->where('instructor_id', $faculty->id)
                         ->firstOrFail();
        
        $subject->update(['status' => 'archived']);
        
        return redirect()->route('instructor.assigned-subjects')->with('success', 'Subject archived successfully.');
    }
}