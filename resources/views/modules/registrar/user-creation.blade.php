<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create New User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Include generated credentials component -->
            @include('components.generated-credentials')
            
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Create New User</strong></h1>
                        <p>Create a new user account with auto-generated credentials.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-white p-2 rounded-lg border" style="background-color: #6b7280;">
                        Back to Dashboard
                    </a>
                </div>
                
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="border-red-600 bg-red-100 p-3 rounded mb-4" style="color: red">
                        <strong>Error:</strong>
                        <ul class="mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('registrar.create-user') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required
                                       placeholder="Enter full name">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required
                                       placeholder="Enter email address">
                            </div>

                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">User Role <span class="text-red-500">*</span></label>
                                <select id="role" 
                                        name="role" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                    <option value="">Select Role</option>
                                    <option value="Student" {{ old('role') == 'Student' ? 'selected' : '' }}>Student</option>
                                    <option value="Faculty" {{ old('role') == 'Faculty' ? 'selected' : '' }}>Faculty</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div id="student-fields">
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender <span class="text-red-500">*</span></label>
                                    <select id="gender" 
                                            name="gender" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="dob" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth <span class="text-red-500">*</span></label>
                                    <input type="date" 
                                           id="dob" 
                                           name="dob" 
                                           value="{{ old('dob') }}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           onchange="calculateAge('dob', 'age')">
                                </div>

                                <div>
                                    <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Age <span class="text-red-500">*</span></label>
                                    <input type="number" 
                                           id="age" 
                                           name="age" 
                                           value="{{ old('age') }}" 
                                           readonly
                                           class="w-full px-3 py-2 border border-gray-300 bg-gray-50 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level <span class="text-red-500">*</span></label>
                                    <select id="year_level" 
                                            name="year_level" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select Year Level</option>
                                        <option value="1" {{ old('year_level') == 1 ? 'selected' : '' }}>1st Year</option>
                                        <option value="2" {{ old('year_level') == 2 ? 'selected' : '' }}>2nd Year</option>
                                        <option value="3" {{ old('year_level') == 3 ? 'selected' : '' }}>3rd Year</option>
                                        <option value="4" {{ old('year_level') == 4 ? 'selected' : '' }}>4th Year</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department <span class="text-red-500">*</span></label>
                                <select id="department_id" 
                                        name="department_id" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-medium text-blue-800 mb-2">Auto-Generated Credentials</h4>
                                <ul class="text-sm text-blue-700 space-y-1">
                                    <li>• Unique ID will be generated automatically</li>
                                    <li>• Secure password will be auto-generated</li>
                                    <li>• User can change password after first login</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-6 mb-6">

                    <div class="flex justify-between items-center">
                        <div class="flex gap-3">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Create User
                            </button>
                            <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                                Cancel
                            </a>
                        </div>

                        <div class="text-sm text-gray-500">
                            <span class="text-red-500">*</span> Required fields
                        </div>
                    </div>
                </form>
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