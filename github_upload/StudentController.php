<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\YearSubject;
use App\Models\Attendance; // Added Attendance model
use App\Services\IdGenerationService;
use App\Services\PasswordGenerationService;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('modules.students.index', compact('students'));
    }

    public function createForm()
    {
        $departments = Department::all();

        return view('modules.students.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'age' => 'required|integer',
            'department_id' => 'required|integer|exists:departments,id',
        ]);

        // Check if the current user is admin or registrar
        $currentUser = Auth::user();
        if (in_array($currentUser->role, ['Administrator', 'Registrar'])) {
            // Auto-generate student ID and password for admin/registrar creation
            $studentId = IdGenerationService::generateUniqueId('student');
            $generatedPassword = PasswordGenerationService::generateUserFriendlyPassword();

            // Create user account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($generatedPassword),
                'role' => 'Student',
                'status' => 'active',
                'generated_id' => $studentId,
                'original_password' => $generatedPassword,
                'email_verified_at' => now(),
            ]);

            // Create student record
            Student::create([
                'name' => $validated['name'],
                'gender' => $validated['gender'],
                'email' => $validated['email'],
                'dob' => $validated['dob'],
                'age' => $validated['age'],
                'student_id' => $studentId,
                'department_id' => $validated['department_id'],
            ]);

            return redirect()->route('students.form.store')->with([
                'success' => 'Student created successfully!',
                'generated_credentials' => [
                    'student_id' => $studentId,
                    'password' => $generatedPassword,
                    'email' => $validated['email'],
                ]
            ]);
        } else {
            // Regular student creation (existing logic)
            Student::create([
                'name' => $validated['name'],
                'gender' => $validated['gender'],
                'email' => $validated['email'],
                'dob' => $validated['dob'],
                'age' => $validated['age'],
                'department_id' => $validated['department_id'],
            ]);

            return redirect()->route('students.form.store')->with('success', 'Student added successfully');
        }
    }

    public function showGrades($id)
    {
        $student = Student::with('department')->findOrFail($id);

        $grades = Grade::where('student_id', $id)
                    ->with('subject.department')
                    ->latest()
                    ->get();

        $department = $grades->isNotEmpty()
                    ? $grades->first()->subject->department
                    : null;

        return view('modules.students.show', compact('grades', 'student', 'department'));
    }
    
    /**
     * Display student's attendance records
     */
    public function attendance()
    {
        $user = Auth::user();
        Log::info('Accessing attendance for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Get attendance records for this student
        $attendances = Attendance::where('student_id', $student->id)
                                ->with(['subject'])
                                ->latest()
                                ->paginate(20);
        
        // Get attendance statistics
        $totalAttendance = Attendance::where('student_id', $student->id)->count();
        $presentAttendance = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendancePercentage = $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100, 2) : 0;
        
        // Get statistics for sidebar
        $stats = $this->getStudentStats($student);
        
        return view('modules.student.attendance', array_merge(
            compact('attendances', 'student', 'totalAttendance', 'presentAttendance', 'attendancePercentage'),
            $stats
        ));
    }
    
    /**
     * Get student statistics for sidebar
     */
    private function getStudentStats($student)
    {
        $enrollments = Enrollment::where('student_id', $student->id)->get();
        $grades = Grade::where('student_id', $student->id)->get();
        
        // Get attendance statistics
        $totalAttendance = Attendance::where('student_id', $student->id)->count();
        $presentAttendance = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendancePercentage = $totalAttendance > 0 ? ($presentAttendance / $totalAttendance) * 100 : 0;
        
        return [
            'enrollmentCount' => $enrollments->count(),
            'completedCount' => $grades->where('grade', '>=', 75)->count(),
            'averageGrade' => $grades->count() > 0 ? $grades->avg('grade') : 0.00,
            'attendancePercentage' => round($attendancePercentage, 2),
            'totalAttendance' => $totalAttendance
        ];
    }
    
    /**
     * Get student record from authenticated user
     */
    private function getAuthenticatedStudent()
    {
        $user = Auth::user();
        Log::info('Getting authenticated student for user: ' . $user->id . ' with generated_id: ' . ($user->generated_id ?? 'null'));
        
        // First try the relationship (this should work if data is correct)
        $student = $user->student;
        if ($student) {
            Log::info('Found student via relationship: ' . $student->id);
            return $student;
        }
        
        // Fallback: try to find by student_id field
        if ($user->generated_id) {
            $student = Student::where('student_id', $user->generated_id)->first();
            if ($student) {
                Log::info('Found student by student_id: ' . $student->id);
                return $student;
            }
        }
        
        // Last resort: try to find by email
        $student = Student::where('email', $user->email)->first();
        if ($student) {
            Log::info('Found student by email: ' . $student->id);
            return $student;
        }
        
        Log::warning('No student found for user: ' . $user->id);
        return null;
    }
    
    /**
     * Display student's enrolled subjects
     */
    public function mySubjects()
    {
        try {
            $user = Auth::user();
            
            // Debug information
            Log::info('Accessing mySubjects for user: ' . $user->id);
            Log::info('User role: ' . $user->role);
            Log::info('User generated_id: ' . ($user->generated_id ?? 'null'));
            Log::info('User email: ' . $user->email);
            
            $student = $this->getAuthenticatedStudent();
            
            if (!$student) {
                Log::error('Student profile not found for user: ' . $user->id);
                // Instead of redirecting, let's show a simple page
                return view('modules.student.subjects-minimal', [
                    'student' => null,
                    'enrollments' => collect(),
                    'error' => 'Student profile not found. Please contact administrator.'
                ]);
            }
            
            Log::info('Student found: ' . $student->id . ' with student_id: ' . $student->student_id);
            
            // Get enrolled subjects for this student
            $enrollments = Enrollment::where('student_id', $student->id)
                                    ->with(['subject', 'section', 'course'])
                                    ->get();
            
            // Get year subjects for this student's department and year level
            // Limit to 15 subjects maximum
            $yearSubjects = YearSubject::where('department_id', $student->department_id)
                                     ->where('year_level', $student->year_level ?? 1)
                                     ->with('subject')
                                     ->limit(15)
                                     ->get();
            
            Log::info('Found ' . $enrollments->count() . ' enrollments for student: ' . $student->id);
            Log::info('Found ' . $yearSubjects->count() . ' year subjects for student: ' . $student->id);
            
            // Get statistics for sidebar
            $stats = $this->getStudentStats($student);
            
            // Add debug info
            Log::info('Rendering subjects view with data: ', [
                'student_id' => $student->id,
                'enrollments_count' => $enrollments->count(),
                'year_subjects_count' => $yearSubjects->count(),
                'stats' => $stats
            ]);
            
            // Try to render the full subjects view, fallback to minimal if there are issues
            try {
                return view('modules.student.subjects', array_merge(
                    compact('enrollments', 'student', 'yearSubjects'),
                    $stats
                ));
            } catch (Exception $viewException) {
                Log::error('Error rendering full subjects view: ' . $viewException->getMessage());
                // Fallback to minimal view
                return view('modules.student.subjects-minimal', array_merge(
                    compact('enrollments', 'student', 'yearSubjects'),
                    $stats,
                    ['error' => 'There was an issue loading the full subjects page.']
                ));
            }
        } catch (Exception $e) {
            Log::error('Error in mySubjects: ' . $e->getMessage());
            // Show a simple error page instead of letting it 404
            return view('modules.student.subjects-minimal', [
                'student' => null,
                'enrollments' => collect(),
                'yearSubjects' => collect(),
                'error' => 'An error occurred while loading your subjects. Please try again later.'
            ]);
        }
    }
    
    /**
     * Display student's course history
     */
    public function courseHistory()
    {
        $user = Auth::user();
        Log::info('Accessing courseHistory for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Get completed courses and grades
        $courseHistory = Grade::where('student_id', $student->id)
                            ->with(['subject', 'student'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        
        Log::info('Found ' . $courseHistory->count() . ' grades for student: ' . $student->id);
        
        // Get statistics for sidebar
        $stats = $this->getStudentStats($student);
        
        return view('modules.student.course-history', array_merge(
            compact('courseHistory', 'student'),
            $stats
        ));
    }
    
    /**
     * Display student complaints
     */
    public function complaints()
    {
        $user = Auth::user();
        Log::info('Accessing complaints for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Get statistics for sidebar
        $stats = $this->getStudentStats($student);
        
        // For now, return a simple view - you can implement complaints model later
        return view('modules.student.complaints', array_merge(
            compact('student'),
            $stats
        ));
    }
    
    /**
     * Display student community/forums
     */
    public function community()
    {
        $user = Auth::user();
        Log::info('Accessing community for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Get statistics for sidebar
        $stats = $this->getStudentStats($student);
        
        // For now, return a simple view - you can implement community features later
        return view('modules.student.community', array_merge(
            compact('student'),
            $stats
        ));
    }
    
    /**
     * Display enrollment form for student
     */
    public function enroll()
    {
        $user = Auth::user();
        Log::info('Accessing enrollment for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Get available subjects for this student's department and year level
        $availableSubjects = YearSubject::where('department_id', $student->department_id)
                                     ->where('year_level', $student->year_level ?? 1)
                                     ->with('subject')
                                     ->get();
        
        // Get already enrolled subjects
        $enrolledSubjectIds = Enrollment::where('student_id', $student->id)
                                     ->pluck('subject_id')
                                     ->toArray();
        
        // Get statistics for sidebar
        $stats = $this->getStudentStats($student);
        
        return view('modules.student.enroll', array_merge(
            compact('student', 'availableSubjects', 'enrolledSubjectIds'),
            $stats
        ));
    }
    
    /**
     * Process student enrollment
     */
    public function processEnroll(Request $request)
    {
        $user = Auth::user();
        Log::info('Processing enrollment for user: ' . $user->id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Validate request
        $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'exists:subjects,id',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:1st,2nd,Summer',
        ]);
        
        // Enroll student in selected subjects
        $enrollmentDate = now();
        $enrolledCount = 0;
        
        foreach ($request->subject_ids as $subjectId) {
            // Check if student is already enrolled in this subject for this academic year and semester
            $existingEnrollment = Enrollment::where('student_id', $student->id)
                ->where('subject_id', $subjectId)
                ->where('academic_year', $request->academic_year)
                ->where('semester', $request->semester)
                ->first();
            
            if (!$existingEnrollment) {
                Enrollment::create([
                    'student_id' => $student->id,
                    'subject_id' => $subjectId,
                    'enrollment_date' => $enrollmentDate,
                    'academic_year' => $request->academic_year,
                    'semester' => $request->semester,
                    'status' => 'active'
                ]);
                
                $enrolledCount++;
            }
        }
        
        return redirect()->route('student.subjects')
            ->with('success', "Successfully enrolled in {$enrolledCount} subjects!");
    }
    
    /**
     * Show subject details for student
     */
    public function subjectDetails($id)
    {
        $user = Auth::user();
        Log::info('Accessing subjectDetails for user: ' . $user->id . ' and subject: ' . $id);
        
        $student = $this->getAuthenticatedStudent();
        
        if (!$student) {
            Log::error('Student profile not found for user: ' . $user->id);
            return redirect()->route('dashboard')->with('error', 'Student profile not found. Please contact administrator.');
        }
        
        // Verify student is enrolled in this subject
        $enrollment = Enrollment::where('student_id', $student->id)
                               ->where('subject_id', $id)
                               ->with(['subject', 'section'])
                               ->first();
        
        if (!$enrollment) {
            Log::error('Student not enrolled in subject: ' . $id);
            return redirect()->route('student.subjects')->with('error', 'You are not enrolled in this subject.');
        }
        
        // Get grades for this subject
        $grades = Grade::where('student_id', $student->id)
                      ->where('subject_id', $id)
                      ->get();
        
        Log::info('Found ' . $grades->count() . ' grades for subject: ' . $id);
        
        return view('modules.student.subject-details', compact('enrollment', 'grades', 'student'));
    }
}