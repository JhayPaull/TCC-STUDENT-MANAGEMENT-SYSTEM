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
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Student Creation Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="bg-blue-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white">Create New Student</h3>
                        <p class="text-blue-100 text-sm">Auto-generate student ID and login credentials</p>
                    </div>
                    
                    <div class="p-6">
                        <form action="{{ route('registrar.create-student') }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label for="student_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" id="student_name" name="name" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="Enter student's full name">
                            </div>
                            
                            <div>
                                <label for="student_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" id="student_email" name="email" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       placeholder="Enter student's email">
                            </div>
                            
                            <div>
                                <label for="student_gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                <select id="student_gender" name="gender" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="student_dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" id="student_dob" name="dob" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                       onchange="calculateAge('student_dob', 'student_age')">
                            </div>
                            
                            <div>
                                <label for="student_age" class="block text-sm font-medium text-gray-700">Age</label>
                                <input type="number" id="student_age" name="age" readonly
                                       class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm">
                            </div>
                            
                            <div>
                                <label for="student_department" class="block text-sm font-medium text-gray-700">Department</label>
                                <select id="student_department" name="department_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="pt-4">
                                <button type="submit" 
                                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="bi bi-person-plus mr-2"></i>
                                    Create Student Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Faculty Creation Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="bg-purple-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white">Create New Faculty/Instructor</h3>
                        <p class="text-purple-100 text-sm">Auto-generate faculty ID and login credentials</p>
                    </div>
                    
                    <div class="p-6">
                        <form action="{{ route('registrar.create-faculty') }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <div>
                                <label for="faculty_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" id="faculty_name" name="name" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                       placeholder="Enter faculty's full name">
                            </div>
                            
                            <div>
                                <label for="faculty_email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" id="faculty_email" name="email" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                       placeholder="Enter faculty's email">
                            </div>
                            
                            <div>
                                <label for="faculty_department" class="block text-sm font-medium text-gray-700">Department</label>
                                <select id="faculty_department" name="department_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="pt-4 mt-16">
                                <button type="submit" 
                                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                    <i class="bi bi-person-badge mr-2"></i>
                                    Create Faculty Account
                                </button>
                            </div>
                        </form>
                    </div>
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
    </script>
</x-app-layout>