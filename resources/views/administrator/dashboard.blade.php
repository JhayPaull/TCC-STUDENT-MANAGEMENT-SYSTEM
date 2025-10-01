<!-- Administrator Dashboard -->
<div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Administrator Dashboard</h1>
            <p class="text-red-100 mt-2">Complete system control and management</p>
        </div>
        <div class="bg-white bg-opacity-20 p-4 rounded-full">
            <i class="bi bi-shield-check text-4xl"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Total Users</h3>
                <p class="text-3xl font-bold text-red-600">{{ App\Models\User::count() }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="bi bi-people-fill text-2xl text-red-600"></i>
            </div>
        </div>
    </div>

    <!-- Registrars Card -->
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Registrars</h3>
                <p class="text-3xl font-bold text-blue-600">{{ App\Models\User::where('role', 'Registrar')->count() }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="bi bi-person-gear text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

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
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">System Administration</h3>
        <div class="space-y-3">
            <a href="{{ route('user-management.index') }}" class="block w-full bg-red-600 text-white text-center py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
                <i class="bi bi-people-fill me-2"></i>Manage All Users
            </a>
            <a href="{{ route('registrar-management.index') }}" class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-person-gear me-2"></i>Manage Registrars
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">User Creation</h3>
        <div class="space-y-3">
            <a href="{{ route('registrar.user-creation-dashboard') }}" class="block w-full bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-person-plus-fill me-2"></i>Create New Users
            </a>
            <a href="{{ route('enrollment.index') }}" class="block w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="bi bi-person-plus me-2"></i>Enrollment Process
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">System Overview</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span>Departments:</span>
                <span class="font-medium">{{ App\Models\Department::count() }}</span>
            </div>
            <div class="flex justify-between">
                <span>Subjects:</span>
                <span class="font-medium">{{ App\Models\Subject::count() }}</span>
            </div>
            <div class="flex justify-between">
                <span>Courses:</span>
                <span class="font-medium">{{ App\Models\Course::count() }}</span>
            </div>
        </div>
    </div>
</div>