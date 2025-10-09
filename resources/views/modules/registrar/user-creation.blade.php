<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Creation Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Include generated credentials component -->
            @include('components.generated-credentials')
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="bg-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">Create New User</h3>
                    <p class="text-blue-100 text-sm">Create student or faculty accounts with auto-generated credentials</p>
                </div>
                
                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-4">
                            <div class="font-medium text-red-600">Whoops! Something went wrong.</div>
                            <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registrar.create-user') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="name" name="name" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           placeholder="Enter user's full name" value="{{ old('name') }}">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                           placeholder="Enter user's email" value="{{ old('email') }}">
                                </div>
                                
                                <div>
                                    <label for="role" class="block text-sm font-medium text-gray-700">User Role <span class="text-red-500">*</span></label>
                                    <select id="role" name="role" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Role</option>
                                        <option value="Student" {{ old('role') == 'Student' ? 'selected' : '' }}>Student</option>
                                        <option value="Faculty" {{ old('role') == 'Faculty' ? 'selected' : '' }}>Faculty/Instructor</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <div id="student-fields">
                                    <div>
                                        <label for="student_gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                        <select id="student_gender" name="gender"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Select Gender</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label for="student_dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                        <input type="date" id="student_dob" name="dob"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                               onchange="calculateAge('student_dob', 'student_age')" value="{{ old('dob') }}">
                                    </div>
                                    
                                    <div>
                                        <label for="student_age" class="block text-sm font-medium text-gray-700">Age</label>
                                        <input type="number" id="student_age" name="age" readonly
                                               class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm" value="{{ old('age') }}">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="department_id" class="block text-sm font-medium text-gray-700">Department <span class="text-red-500">*</span></label>
                                    <select id="department_id" name="department_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="pt-4">
                            <button type="submit" 
                                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="bi bi-person-plus mr-2"></i>
                                Create User Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Information Panel -->
            <div class="mt-8 bg-gray-50 overflow-hidden shadow sm:rounded-lg">
                <div class="px-6 py-4">
                    <h3 class="text-lg font-medium text-gray-900">Auto-Generation Information</h3>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-semibold text-gray-800">Student ID Format</h4>
                            <p class="text-sm text-gray-600 mt-1">Format: <code class="bg-gray-200 px-2 py-1 rounded">YYYY0001</code></p>
                            <p class="text-xs text-gray-500">Example: {{ date('Y') }}0001, {{ date('Y') }}0002, etc.</p>
                        </div>
                        <div>
                            <h4 class="text-md font-semibold text-gray-800">Faculty ID Format</h4>
                            <p class="text-sm text-gray-600 mt-1">Format: <code class="bg-gray-200 px-2 py-1 rounded">YYYY0001</code></p>
                            <p class="text-xs text-gray-500">Example: {{ date('Y') }}0001, {{ date('Y') }}0002, etc.</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h4 class="text-md font-semibold text-gray-800">Password Policy</h4>
                        <p class="text-sm text-gray-600 mt-1">Passwords are automatically generated and can be changed by users after first login.</p>
                        <p class="text-xs text-gray-500">Generated passwords follow a memorable format for easier communication.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function calculateAge(dobId, ageId) {
            const dobInput = document.getElementById(dobId);
            const ageInput = document.getElementById(ageId);
            const dob = new Date(dobInput.value);
            const today = new Date();
            
            let age = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }
            
            ageInput.value = age;
        }
        
        // Show/hide student-specific fields based on role selection
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const studentFields = document.getElementById('student-fields');
            
            function toggleStudentFields() {
                if (roleSelect.value === 'Student') {
                    studentFields.style.display = 'block';
                } else {
                    studentFields.style.display = 'none';
                }
            }
            
            roleSelect.addEventListener('change', toggleStudentFields);
            toggleStudentFields(); // Initialize on page load
        });
    </script>
</x-app-layout>