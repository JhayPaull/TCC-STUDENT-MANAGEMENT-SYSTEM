<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('modules.user-management.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('modules.user-management.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:Administrator,Registrar,Faculty,Student',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('user-management.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Display the specified user.
     */
    public function show(User $userManagement)
    {
        return view('modules.user-management.show', compact('userManagement'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $userManagement)
    {
        return view('modules.user-management.edit', compact('userManagement'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $userManagement)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($userManagement->id)],
            'role' => 'required|in:Administrator,Registrar,Faculty,Student',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $userManagement->update($updateData);

        return redirect()->route('user-management.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $userManagement)
    {
        // Prevent deleting the current user
        if ($userManagement->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        try {
            // Delete related records first to avoid foreign key constraints
            if ($userManagement->role === 'Student') {
                // Find and delete student record by generated_id
                $student = Student::where('student_id', $userManagement->generated_id)->first();
                if ($student) {
                    // Delete any grades associated with this student
                    $student->grades()->delete();
                    $student->delete();
                }
            } elseif ($userManagement->role === 'Faculty') {
                // Find and delete faculty record by generated_id
                $faculty = Faculty::where('faculty_id', $userManagement->generated_id)->first();
                if ($faculty) {
                    $faculty->delete();
                }
            }

            // Delete the user account
            $userManagement->delete();

            return redirect()->route('user-management.index')
                ->with('success', 'User and all related records deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete user: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle user status (active/inactive).
     */
    public function toggleStatus(User $userManagement)
    {
        $userManagement->update([
            'status' => $userManagement->status === 'active' ? 'inactive' : 'active'
        ]);

        $status = $userManagement->status === 'active' ? 'activated' : 'deactivated';
        
        return back()->with('success', "User {$status} successfully!");
    }

    /**
     * Reset user password.
     */
    public function resetPassword(User $userManagement)
    {
        $newPassword = 'password123'; // Default password
        
        $userManagement->update([
            'password' => Hash::make($newPassword)
        ]);

        return back()->with('success', "Password reset successfully! New password: {$newPassword}");
    }
}