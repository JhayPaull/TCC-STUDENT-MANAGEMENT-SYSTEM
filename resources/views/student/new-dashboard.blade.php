<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 mb-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">Student Dashboard</h1>
                        <p class="text-purple-100 mt-2">Welcome, {{ Auth::user()->name }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 p-4 rounded-full">
                        <i class="bi bi-person text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Enrolled Subjects Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Enrolled Subjects</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ $enrollmentCount ?? 0 }}</p>
                            <p class="text-sm text-gray-500">Current semester</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="bi bi-collection text-2xl text-purple-600"></i>
                        </div>
                    </div>
                </div>

                <!-- GPA Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">GPA</h3>
                            <p class="text-3xl font-bold text-green-600">{{ number_format($averageGrade ?? 0.00, 2) }}</p>
                            <p class="text-sm text-gray-500">Grade point average</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="bi bi-trophy text-2xl text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Completed Courses Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Completed</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $completedCount ?? 0 }}</p>
                            <p class="text-sm text-gray-500">Courses completed</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="bi bi-check-circle text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Attendance Card -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Attendance</h3>
                            <p class="text-3xl font-bold text-orange-600">{{ $attendancePercentage ?? 0 }}%</p>
                            <p class="text-sm text-gray-500">Classes attended</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-full">
                            <i class="bi bi-calendar-check text-2xl text-orange-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">My Subjects</h3>
                    <div class="space-y-3">
                        <a href="{{ route('student.subjects') }}" class="block w-full bg-purple-600 text-white text-center py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="bi bi-layers me-2"></i>View My Subjects
                        </a>
                        <p class="text-sm text-gray-600 mt-2">
                            View subjects assigned to you by the registrar and check your grades.
                        </p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Course History</h3>
                    <div class="space-y-3">
                        <a href="{{ route('student.course-history') }}" class="block w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="bi bi-clock-history me-2"></i>View Course History
                        </a>
                        <p class="text-sm text-gray-600 mt-2">
                            See all courses you've taken with completion status and grades.
                        </p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Resources</h3>
                    <div class="space-y-3">
                        <a href="{{ route('student.complaints') }}" class="block w-full bg-orange-600 text-white text-center py-2 px-4 rounded-lg hover:bg-orange-700 transition-colors">
                            <i class="bi bi-headset me-2"></i>Student Support
                        </a>
                        <a href="{{ route('student.community') }}" class="block w-full bg-teal-600 text-white text-center py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                            <i class="bi bi-chat-dots me-2"></i>Community
                        </a>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Attendance</h3>
                    <div class="space-y-3">
                        <a href="#" class="block w-full bg-orange-600 text-white text-center py-2 px-4 rounded-lg hover:bg-orange-700 transition-colors">
                            <i class="bi bi-calendar-check me-2"></i>View Attendance
                        </a>
                        <p class="text-sm text-gray-600 mt-2">
                            Check your attendance records for all subjects.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activities</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-2 border-b">
                        <div class="flex items-center">
                            <i class="bi bi-book text-purple-500 me-3"></i>
                            <span class="text-sm">You enrolled in {{ $enrollmentCount ?? 0 }} subjects this semester</span>
                        </div>
                        <span class="text-xs text-gray-500">Current</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b">
                        <div class="flex items-center">
                            <i class="bi bi-calendar-check text-green-500 me-3"></i>
                            <span class="text-sm">Grades for previous semester have been published</span>
                        </div>
                        <span class="text-xs text-gray-500">Recent</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b">
                        <div class="flex items-center">
                            <i class="bi bi-info-circle text-blue-500 me-3"></i>
                            <span class="text-sm">Your attendance rate is {{ $attendancePercentage ?? 0 }}%</span>
                        </div>
                        <span class="text-xs text-gray-500">Current</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <div class="flex items-center">
                            <i class="bi bi-info-circle text-blue-500 me-3"></i>
                            <span class="text-sm">Check your course history for academic progress</span>
                        </div>
                        <span class="text-xs text-gray-500">Tip</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>