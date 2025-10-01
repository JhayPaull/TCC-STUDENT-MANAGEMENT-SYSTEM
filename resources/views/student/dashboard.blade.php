<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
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

            <!-- Quick Actions - Moved to Sidebar Navigation -->
            <!-- Student Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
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

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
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

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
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
            </div>

            <!-- Academic Progress -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Progress</h3>
                @php
                    $enrollmentCount = $enrollmentCount ?? 0;
                    $totalPossibleSubjects = 30; // Assume 30 subjects for a full degree
                    $progressPercentage = $totalPossibleSubjects > 0 ? min(($enrollmentCount / $totalPossibleSubjects) * 100, 100) : 0;
                @endphp
                <div class="bg-gray-200 rounded-full h-2 mb-4">
                    <div class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: <?php echo $progressPercentage; ?>%"></div>
                </div>
                @if($enrollmentCount > 0)
                    <p class="text-sm text-gray-600">You are enrolled in {{ $enrollmentCount }} subject{{ $enrollmentCount > 1 ? 's' : '' }}. Keep up the great work!</p>
                @else
                    <p class="text-sm text-gray-600">You haven't enrolled in any subjects yet. Contact your registrar to get started!</p>
                @endif
            </div>

            <!-- Welcome Message -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Welcome to Student Portal</h3>
                <p class="text-gray-600">
                    Welcome to your student dashboard! Here you can view your enrolled subjects, 
                    track your academic progress, and access various student services. Use the 
                    navigation menu above to explore all available features.
                </p>
                <div class="mt-4 flex space-x-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        Student Portal
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        Academic Tracking
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Student Services
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>