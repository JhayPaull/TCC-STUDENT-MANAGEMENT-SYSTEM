<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use App\Services\IdGenerationService;
use App\Services\PasswordGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FacultyController extends Controller
{

    public function index()
    {
        $faculties = Faculty::with('department')->latest()->get();

        return view('modules.faculty.index', compact('faculties'));
    }

    public function createForm()
    {
        $departments = Department::all();

        return view('modules.faculty.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'department_id' => 'required|integer|exists:departments,id'
        ]);

        // Check if the current user is admin or registrar
        $currentUser = Auth::user();
        if (in_array($currentUser->role, ['Administrator', 'Registrar'])) {
            // Auto-generate faculty ID and password for admin/registrar creation
            $facultyId = IdGenerationService::generateUniqueId('faculty');
            $generatedPassword = PasswordGenerationService::generateUserFriendlyPassword();

            // Create user account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($generatedPassword),
                'role' => 'Faculty',
                'status' => 'active',
                'generated_id' => $facultyId,
                'original_password' => $generatedPassword,
                'email_verified_at' => now(),
            ]);

            // Create faculty record
            Faculty::create([
                'name' => $validated['name'],
                'faculty_id' => $facultyId,
                'email' => $validated['email'],
                'department_id' => $validated['department_id'],
            ]);

            return redirect()->route('faculty.form.store')->with([
                'success' => 'Faculty/Instructor created successfully!',
                'generated_credentials' => [
                    'faculty_id' => $facultyId,
                    'password' => $generatedPassword,
                    'email' => $validated['email'],
                ]
            ]);
        } else {
            // Regular faculty creation (existing logic)
            Faculty::create([
                'name' => $validated['name'],
                'department_id' => $validated['department_id'],
            ]);

            return redirect()->route('faculty.form.store')->with('success', 'Faculty added successfully');
        }
    }
}
