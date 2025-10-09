<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use App\Services\IdGenerationService;
use App\Services\PasswordGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RegistrarController extends Controller
{
    /**
     * Display a listing of registrars.
     */
    public function index()
    {
        $registrars = User::where('role', 'Registrar')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('modules.registrar-management.index', compact('registrars'));
    }

    /**
     * Show the form for creating a new registrar.
     */
    public function create()
    {
        return view('modules.registrar-management.create');
    }

    /**
     * Store a newly created registrar in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Registrar',
            'status' => $request->status,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('registrar-management.index')
            ->with('success', 'Registrar created successfully!');
    }

    /**
     * Display the specified registrar.
     */
    public function show(User $registrar)
    {
        // Ensure we're only showing registrars
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        return view('modules.registrar-management.show', compact('registrar'));
    }

    /**
     * Show the form for editing the specified registrar.
     */
    public function edit(User $registrar)
    {
        // Ensure we're only editing registrars
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        return view('modules.registrar-management.edit', compact('registrar'));
    }

    /**
     * Update the specified registrar in storage.
     */
    public function update(Request $request, User $registrar)
    {
        // Ensure we're only updating registrars
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($registrar->id)],
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $registrar->update($updateData);

        return redirect()->route('registrar-management.index')
            ->with('success', 'Registrar updated successfully!');
    }

    /**
     * Remove the specified registrar from storage.
     */
    public function destroy(User $registrar)
    {
        // Ensure we're only deleting registrars
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        // Prevent deleting the current user if they are a registrar
        if ($registrar->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $registrar->delete();

        return redirect()->route('registrar-management.index')
            ->with('success', 'Registrar deleted successfully!');
    }

    /**
     * Toggle registrar status (active/inactive).
     */
    public function toggleStatus(User $registrar)
    {
        // Ensure we're only toggling registrar status
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        $newStatus = $registrar->status === 'active' ? 'inactive' : 'active';
        
        $registrar->update([
            'status' => $newStatus
        ]);

        $status = $newStatus === 'active' ? 'activated' : 'deactivated';
        
        return back()->with('success', "Registrar {$status} successfully!");
    }

    /**
     * Reset registrar password.
     */
    public function resetPassword(User $registrar)
    {
        // Ensure we're only resetting registrar passwords
        if ($registrar->role !== 'Registrar') {
            abort(404);
        }

        $newPassword = 'registrar123'; // Default password for registrars
        
        $registrar->update([
            'password' => Hash::make($newPassword)
        ]);

        return back()->with('success', "Password reset successfully! New password: {$newPassword}");
    }

    /**
     * Get registrar statistics for dashboard.
     */
    public function getRegistrarStats()
    {
        $stats = [
            'total' => User::where('role', 'Registrar')->count(),
            'active' => User::where('role', 'Registrar')->where('status', 'active')->count(),
            'inactive' => User::where('role', 'Registrar')->where('status', 'inactive')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Show the user creation dashboard for admin/registrar
     */
    public function userCreationDashboard()
    {
        $departments = \App\Models\Department::all();
        return view('modules.registrar.user-creation', compact('departments'));
    }

    /**
     * Create a new user (student or faculty) with auto-generated ID and password
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:Student,Faculty',
            'department_id' => 'required|exists:departments,id',
            // Student-specific validation
            'gender' => 'nullable|required_if:role,Student|in:Male,Female',
            'dob' => 'nullable|required_if:role,Student|date',
            'age' => 'nullable|required_if:role,Student|integer|min:16|max:100',
            'year_level' => 'nullable|required_if:role,Student|integer|min:1|max:4',
        ]);

        if ($request->role === 'Student') {
            return $this->createStudent($request);
        } else {
            return $this->createFaculty($request);
        }
    }

    /**
     * Create a new student with auto-generated ID and password
     */
    public function createStudent(Request $request)
    {
        // If called directly from the old route, validate differently
        if ($request->route()->getName() === 'registrar.create-student') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'gender' => 'required|string|in:Male,Female',
                'dob' => 'required|date',
                'age' => 'required|integer|min:16|max:100',
                'department_id' => 'required|exists:departments,id',
                'year_level' => 'required|integer|min:1|max:4',
            ]);
        }

        // Generate unique student ID and password
        $studentId = IdGenerationService::generateUniqueId('student');
        $generatedPassword = PasswordGenerationService::generateUserFriendlyPassword();

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'Student',
            'status' => 'active',
            'generated_id' => $studentId,
            'original_password' => $generatedPassword,
            'email_verified_at' => now(),
        ]);

        // Create student record
        Student::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'email' => $request->email,
            'dob' => $request->dob,
            'age' => $request->age,
            'student_id' => $studentId,
            'department_id' => $request->department_id,
            'year_level' => $request->year_level,
        ]);

        return redirect()->back()->with([
            'success' => 'Student created successfully!',
            'generated_credentials' => [
                'student_id' => $studentId,
                'password' => $generatedPassword,
                'email' => $request->email,
            ]
        ]);
    }

    /**
     * Create a new faculty with auto-generated ID and password
     */
    public function createFaculty(Request $request)
    {
        // If called directly from the old route, validate differently
        if ($request->route()->getName() === 'registrar.create-faculty') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'department_id' => 'required|exists:departments,id',
            ]);
        }

        // Generate unique faculty ID and password
        $facultyId = IdGenerationService::generateUniqueId('faculty');
        $generatedPassword = PasswordGenerationService::generateUserFriendlyPassword();

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($generatedPassword),
            'role' => 'Faculty',
            'status' => 'active',
            'generated_id' => $facultyId,
            'original_password' => $generatedPassword,
            'email_verified_at' => now(),
        ]);

        // Create faculty record
        Faculty::create([
            'name' => $request->name,
            'faculty_id' => $facultyId,
            'email' => $request->email,
            'department_id' => $request->department_id,
        ]);

        return redirect()->back()->with([
            'success' => 'Faculty/Instructor created successfully!',
            'generated_credentials' => [
                'faculty_id' => $facultyId,
                'password' => $generatedPassword,
                'email' => $request->email,
            ]
        ]);
    }
}