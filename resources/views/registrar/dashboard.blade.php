<!-- Registrar Dashboard -->
<div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Registrar Dashboard</h1>
            <p class="text-blue-100 mt-2">Student and faculty management</p>
        </div>
        <div class="bg-white bg-opacity-20 p-4 rounded-full">
            <i class="bi bi-person-gear text-4xl"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Faculty Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Faculty</h3>
                <p class="text-3xl font-bold text-green-600">{{ App\Models\User::where('role', 'Faculty')->count() }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="bi bi-person-check text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <!-- Students Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Students</h3>
                <p class="text-3xl font-bold text-purple-600">{{ App\Models\User::where('role', 'Student')->count() }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="bi bi-person text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Departments Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Departments</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ App\Models\Department::count() }}</p>
            </div>
            <div class="bg-indigo-100 p-3 rounded-full">
                <i class="bi bi-houses text-2xl text-indigo-600"></i>
            </div>
        </div>
    </div>

    <!-- Subjects Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Subjects</h3>
                <p class="text-3xl font-bold text-orange-600">{{ App\Models\Subject::count() }}</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="bi bi-collection text-2xl text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">User Management</h3>
        <div class="space-y-3">
            <a href="{{ route('registrar.user-creation-dashboard') }}" class="block w-full bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-person-plus-fill me-2"></i>Create Users
            </a>
            <a href="{{ route('user-management.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-pencil-square me-2"></i>Manage Users
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Management</h3>
        <div class="space-y-3">
            <a href="{{ route('faculty.index') }}" class="block w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="bi bi-person-bounding-box me-2"></i>Manage Faculty
            </a>
            <a href="{{ route('students.index') }}" class="block w-full bg-purple-600 text-white text-center py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                <i class="bi bi-people me-2"></i>Manage Students
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">System Modules</h3>
        <div class="space-y-3">
            <a href="{{ route('subjects.index') }}" class="block w-full bg-orange-600 text-white text-center py-2 px-4 rounded-lg hover:bg-orange-700 transition-colors">
                <i class="bi bi-collection me-2"></i>Manage Subjects
            </a>
            <a href="{{ route('departments.index') }}" class="block w-full bg-teal-600 text-white text-center py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                <i class="bi bi-houses me-2"></i>Manage Departments
            </a>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activities</h3>
    <div class="space-y-3">
        <div class="flex items-center justify-between py-2 border-b">
            <div class="flex items-center">
                <i class="bi bi-person-plus text-green-500 me-3"></i>
                <span class="text-sm">User creation dashboard is ready for new registrations</span>
            </div>
            <span class="text-xs text-gray-500">Today</span>
        </div>
        <div class="flex items-center justify-between py-2 border-b">
            <div class="flex items-center">
                <i class="bi bi-shield-check text-blue-500 me-3"></i>
                <span class="text-sm">System running smoothly</span>
            </div>
            <span class="text-xs text-gray-500">Today</span>
        </div>
    </div>
</div>