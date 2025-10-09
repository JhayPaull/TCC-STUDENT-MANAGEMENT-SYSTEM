<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\YearSubjectController;
use App\Http\Controllers\AttendanceController; // Added Attendance Controller
use App\Models\Student;
use App\Models\User;
use App\Models\Enrollment;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $role = $user->role ?? 'Student';
        
        // If student, get their stats for sidebar
        if ($role === 'Student') {
            $student = $user->student; // Use the relationship
            if ($student) {
                $enrollments = App\Models\Enrollment::where('student_id', $student->id)->get();
                $grades = App\Models\Grade::where('student_id', $student->id)->get();
                
                $enrollmentCount = $enrollments->count();
                $completedCount = $grades->where('grade', '>=', 75)->count();
                $averageGrade = $grades->count() > 0 ? $grades->avg('grade') : 0.00;
                
                // Use the new student dashboard
                return view('student.new-dashboard', compact('enrollmentCount', 'completedCount', 'averageGrade'));
            }
        }
        
        return view('dashboard');
    })->name('dashboard');

    // Test route for debugging student subjects issue
    Route::get('/test-student-debug', function () {
        $user = Auth::user();
        Log::info('Test route - User authenticated: ' . $user->id);
        Log::info('Test route - User role: ' . $user->role);
        Log::info('Test route - User generated_id: ' . $user->generated_id);
        
        $student = $user->student;
        Log::info('Test route - Student record found: ' . ($student ? 'Yes' : 'No'));
        if ($student) {
            Log::info('Test route - Student ID: ' . $student->id);
            Log::info('Test route - Student student_id: ' . $student->student_id);
        }
        
        // Also try to find by email
        $studentByEmail = App\Models\Student::where('email', $user->email)->first();
        Log::info('Test route - Student by email found: ' . ($studentByEmail ? 'Yes' : 'No'));
        if ($studentByEmail) {
            Log::info('Test route - Student by email ID: ' . $studentByEmail->id);
            Log::info('Test route - Student by email student_id: ' . $studentByEmail->student_id);
        }
        
        // Try to find by student_id field
        if ($user->generated_id) {
            $studentByStudentId = Student::where('student_id', $user->generated_id)->first();
            Log::info('Test route - Student by student_id found: ' . ($studentByStudentId ? 'Yes' : 'No'));
            if ($studentByStudentId) {
                Log::info('Test route - Student by student_id ID: ' . $studentByStudentId->id);
                Log::info('Test route - Student by student_id student_id: ' . $studentByStudentId->student_id);
            }
        }
        
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'generated_id' => $user->generated_id,
            ],
            'student_relationship' => $student ? [
                'id' => $student->id,
                'name' => $student->name,
                'student_id' => $student->student_id,
            ] : null,
            'student_by_student_id' => $studentByStudentId ?? null,
            'student_by_email' => $studentByEmail ? [
                'id' => $studentByEmail->id,
                'name' => $studentByEmail->name,
                'student_id' => $studentByEmail->student_id,
                'email' => $studentByEmail->email,
            ] : null,
        ]);
    });
    
    // Simple test route to check if StudentController can be instantiated
    Route::get('/test-student-controller', function () {
        try {
            $controller = app()->make('App\Http\Controllers\StudentController');
            return response()->json(['status' => 'success', 'message' => 'StudentController instantiated successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    });
    
    // Test route to check student relationship
    Route::get('/test-student-relationship', function () {
        $user = Auth::user();
        Log::info('Testing student relationship for user: ' . $user->id);
        
        // Check all users with role Student
        $studentUsers = User::where('role', 'Student')->get();
        Log::info('Found ' . $studentUsers->count() . ' student users');
        
        foreach ($studentUsers as $stuUser) {
            Log::info('User: ' . $stuUser->id . ' with generated_id: ' . ($stuUser->generated_id ?? 'null'));
            $studentRecord = $stuUser->student;
            Log::info('Student record: ' . ($studentRecord ? $studentRecord->id : 'null'));
        }
        
        // Check all students
        $allStudents = Student::all();
        Log::info('Found ' . $allStudents->count() . ' total students');
        
        foreach ($allStudents as $student) {
            Log::info('Student: ' . $student->id . ' with student_id: ' . $student->student_id);
        }
        
        return response()->json([
            'message' => 'Check logs for relationship information'
        ]);
    });

    // Add a test route for student subjects
    Route::get('/test-student-subjects', function () {
        $user = Auth::user();
        Log::info('Testing student subjects for user: ' . $user->id);
        
        // Try to get student record
        $student = $user->student;
        Log::info('Student record via relationship: ' . ($student ? $student->id : 'null'));
        
        if (!$student && $user->generated_id) {
            $student = Student::where('student_id', $user->generated_id)->first();
            Log::info('Student record via generated_id: ' . ($student ? $student->id : 'null'));
        }
        
        if (!$student) {
            $student = Student::where('email', $user->email)->first();
            Log::info('Student record via email: ' . ($student ? $student->id : 'null'));
        }
        
        if ($student) {
            $enrollments = Enrollment::where('student_id', $student->id)->get();
            Log::info('Found ' . $enrollments->count() . ' enrollments');
            
            return response()->json([
                'user' => $user,
                'student' => $student,
                'enrollments' => $enrollments,
                'enrollment_count' => $enrollments->count()
            ]);
        } else {
            return response()->json([
                'error' => 'No student record found',
                'user' => $user
            ]);
        }
    });
    
    // Direct test of student subjects route logic
    Route::get('/test-direct-student-subjects', function () {
        $user = Auth::user();
        Log::info('Direct test of student subjects for user: ' . $user->id);
        
        // Replicate the logic from StudentController::mySubjects
        $student = $user->student;
        if (!$student && $user->generated_id) {
            $student = Student::where('student_id', $user->generated_id)->first();
        }
        if (!$student) {
            $student = Student::where('email', $user->email)->first();
        }
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found']);
        }
        
        $enrollments = Enrollment::where('student_id', $student->id)
                                ->with(['subject', 'section', 'course'])
                                ->get();
        
        return response()->json([
            'student' => $student,
            'enrollments' => $enrollments,
            'enrollment_count' => $enrollments->count()
        ]);
    });
    
    // Test route using the test view
    Route::get('/test-student-subjects-view', function () {
        $user = Auth::user();
        Log::info('Test view for student subjects for user: ' . $user->id);
        
        // Try to get student record
        $student = $user->student;
        if (!$student && $user->generated_id) {
            $student = Student::where('student_id', $user->generated_id)->first();
        }
        if (!$student) {
            $student = Student::where('email', $user->email)->first();
        }
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found']);
        }
        
        $enrollments = Enrollment::where('student_id', $student->id)
                                ->with(['subject', 'section', 'course'])
                                ->get();
        
        // Use the test view instead of the regular subjects view
        return view('modules.student.test-subjects', compact('enrollments', 'student'));
    });
    
    // Direct test of the controller method
    Route::get('/test-student-subjects-controller', function () {
        $controller = app()->make(StudentController::class);
        try {
            $response = $controller->mySubjects();
            return response()->json(['status' => 'success', 'type' => get_class($response)]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    });
    
    // Test with simple view
    Route::get('/test-simple-subjects', function () {
        $user = Auth::user();
        
        // Try to get student record
        $student = $user->student;
        if (!$student && $user->generated_id) {
            $student = Student::where('student_id', $user->generated_id)->first();
        }
        if (!$student) {
            $student = Student::where('email', $user->email)->first();
        }
        
        $enrollments = collect(); // Empty collection as default
        if ($student) {
            $enrollments = Enrollment::where('student_id', $student->id)->get();
        }
        
        return view('modules.student.simple-subjects', compact('student', 'enrollments'));
    });
    
    // Public test route for subjects (no auth required)
    Route::get('/public-test-subjects', function () {
        // Create a mock student for testing
        $student = Student::first();
        $enrollments = $student ? Enrollment::where('student_id', $student->id)->get() : collect();
        
        return view('modules.student.simple-subjects', compact('student', 'enrollments'));
    });
    
    // Simple test route to verify student subjects route registration
    Route::get('/student/subjects/working', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'Student subjects route is registered and working',
            'route' => route('student.subjects'),
            'user_authenticated' => Auth::check()
        ]);
    })->name('student.subjects.working');

    // Direct test route that completely bypasses controller
    Route::get('/student/subjects/direct', function () {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        
        return view('modules.student.subjects-minimal', [
            'student' => null,
            'enrollments' => collect(),
            'message' => 'This is a direct test route for student subjects'
        ]);
    })->middleware(['auth:sanctum', 'verified'])->name('student.subjects.direct');

    // Simple redirect to ensure the URL works
    Route::get('/student/subjects/redirect', function () {
        return redirect()->route('student.subjects');
    });

    // Student module routes
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/form/store', [StudentController::class, 'createForm'])->name('students.form.store');
    Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/student/{id}', [StudentController::class, 'showGrades'])->name('student.show');
    
    // Student Portal Routes
    Route::prefix('student')->name('student.')->middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
        Route::get('/subjects', [StudentController::class, 'mySubjects'])->name('subjects');
        Route::get('/enroll', [StudentController::class, 'enroll'])->name('enroll');
        Route::post('/enroll', [StudentController::class, 'processEnroll'])->name('enroll.process');
        Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
        Route::get('/course-history', [StudentController::class, 'courseHistory'])->name('course-history');
        Route::get('/complaints', [StudentController::class, 'complaints'])->name('complaints');
        Route::get('/community', [StudentController::class, 'community'])->name('community');
        Route::get('/departments', [DepartmentController::class, 'studentIndex'])->name('departments');
        Route::get('/subject/{id}', [StudentController::class, 'subjectDetails'])->name('subject.details');
    });
    
    // Fallback route in case the main student subjects route has issues
    Route::get('/student/subjects/fallback', function () {
        try {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login');
            }
            
            // Try to get student data
            $student = $user->student;
            if (!$student && $user->generated_id) {
                $student = Student::where('student_id', $user->generated_id)->first();
            }
            
            $enrollments = collect();
            if ($student) {
                $enrollments = Enrollment::where('student_id', $student->id)->get();
            }
            
            return view('modules.student.simple-subjects', compact('student', 'enrollments'));
        } catch (Exception $e) {
            Log::error('Fallback route error: ' . $e->getMessage());
            return view('modules.student.simple-subjects', [
                'student' => null,
                'enrollments' => collect(),
                'error' => 'Unable to load subjects at this time.'
            ]);
        }
    })->name('student.subjects.fallback');
    
    // Instructor Portal Routes
    Route::prefix('instructor')->name('instructor.')->group(function () {
        Route::get('/assigned-subjects', [InstructorController::class, 'assignedSubjects'])->name('assigned-subjects');
        Route::get('/archived', [InstructorController::class, 'archived'])->name('archived');
        Route::get('/trash', [InstructorController::class, 'trash'])->name('trash');
        Route::get('/subject/{id}', [InstructorController::class, 'subjectDetails'])->name('subject.details');
        Route::post('/subject/{id}/archive', [InstructorController::class, 'archiveSubject'])->name('subject.archive');
        Route::post('/subject/{id}/restore', [InstructorController::class, 'restoreSubject'])->name('subject.restore');
    });

    // Subject module routes
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/form/store', [SubjectController::class, 'createForm'])->name('subjects.form.store');
    Route::post('/subjects/store', [SubjectController::class, 'store'])->name('subjects.store');

    // Faculty module routes
    Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty.index');
    Route::get('/faculty/form/store', [FacultyController::class, 'createForm'])->name('faculty.form.store');
    Route::post('/faculty/store', [FacultyController::class, 'store'])->name('faculty.store');

    // Department module routes
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/form/store', fn () => view('modules.departments.create'))->name('departments.form.store');
    Route::post('/departments/store', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/department/{id}', [DepartmentController::class, 'showInfo'])->name('department.show');

    // Grade module routes
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/form/store', [GradeController::class, 'createForm'])->name('grades.form.store');
    Route::post('/grades/store', [GradeController::class, 'store'])->name('grades.store');

    // Enrollment Process routes
    Route::resource('enrollment', EnrollmentController::class);
    
    // User Management routes
    Route::resource('user-management', UserManagementController::class);
    Route::post('/user-management/{user_management}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('user-management.toggle-status');
    Route::post('/user-management/{user_management}/reset-password', [UserManagementController::class, 'resetPassword'])->name('user-management.reset-password');
    
    // Registrar Management routes (Administrator only)
    Route::middleware(['admin.only'])->group(function () {
        Route::resource('registrar-management', RegistrarController::class);
        Route::post('/registrar-management/{registrar}/toggle-status', [RegistrarController::class, 'toggleStatus'])->name('registrar-management.toggle-status');
        Route::post('/registrar-management/{registrar}/reset-password', [RegistrarController::class, 'resetPassword'])->name('registrar-management.reset-password');
        Route::get('/registrar-stats', [RegistrarController::class, 'getRegistrarStats'])->name('registrar.stats');
    });
    
    // Student and Faculty Creation routes (Admin and Registrar only)
    Route::middleware(['admin.or.registrar'])->group(function () {
        Route::get('/user-creation-dashboard', [RegistrarController::class, 'userCreationDashboard'])->name('registrar.user-creation-dashboard');
        Route::post('/create-user', [RegistrarController::class, 'createUser'])->name('registrar.create-user');
        Route::post('/create-student', [RegistrarController::class, 'createStudent'])->name('registrar.create-student');
        Route::post('/create-faculty', [RegistrarController::class, 'createFaculty'])->name('registrar.create-faculty');
    });
    
    // Year Subjects routes (Admin and Registrar only)
    Route::middleware(['admin.or.registrar'])->group(function () {
        Route::resource('year-subjects', YearSubjectController::class);
        Route::get('/year-subjects/subjects-by-department', [YearSubjectController::class, 'getSubjectsByDepartment'])->name('year-subjects.subjects-by-department');
    });
    
    // Section Management routes
    Route::resource('sections', SectionController::class);
    
    // Course Management routes
    Route::resource('courses', CourseController::class);

    // Attendance module routes
    Route::resource('attendance', AttendanceController::class);
    Route::get('/attendance/student/{studentId}', [AttendanceController::class, 'studentAttendance'])->name('attendance.student');
    Route::get('/attendance/subject/{subjectId}', [AttendanceController::class, 'subjectAttendance'])->name('attendance.subject');
    
    // Custom logout route for instructors to prevent 419 errors
    Route::post('/instructor/logout', function () {
        auth()->guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        return redirect('/');
    })->name('instructor.logout');
    
    // Custom logout route to prevent 419 errors
    Route::post('/logout', function () {
        auth()->guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        return redirect('/');
    })->name('custom.logout');

});