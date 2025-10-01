<!-- Faculty Dashboard -->
<div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Faculty Dashboard</h1>
            <p class="text-green-100 mt-2">Welcome, {{ Auth::user()->name }}</p>
        </div>
        <div class="bg-white bg-opacity-20 p-4 rounded-full">
            <i class="bi bi-person-check text-4xl"></i>
        </div>
    </div>
</div>

<!-- Profile Information -->
<div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Your Profile</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->name }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Faculty ID</label>
            <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->generated_id ?? 'N/A' }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->email }}</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">My Subjects</h3>
        <div class="space-y-3">
            <a href="{{ route('instructor.assigned-subjects') }}" class="block w-full bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-folder2-open me-2"></i>View Assigned Subjects
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Tools</h3>
        <div class="space-y-3">
            <a href="{{ route('instructor.archived') }}" class="block w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="bi bi-archive me-2"></i>Archived Items
            </a>
            <a href="{{ route('instructor.trash') }}" class="block w-full bg-gray-600 text-white text-center py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="bi bi-trash me-2"></i>Trash Bin
            </a>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Profile</h3>
        <div class="space-y-3">
            <a href="{{ route('profile.show') }}" class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-person-gear me-2"></i>Edit Profile
            </a>
        </div>
    </div>
</div>

<!-- Faculty Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">My Subjects</h3>
                <p class="text-3xl font-bold text-green-600">0</p>
                <p class="text-sm text-gray-500">Assigned subjects</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="bi bi-collection text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Students</h3>
                <p class="text-3xl font-bold text-blue-600">0</p>
                <p class="text-sm text-gray-500">Total students</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="bi bi-people text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Activities</h3>
                <p class="text-3xl font-bold text-purple-600">0</p>
                <p class="text-sm text-gray-500">Recent activities</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="bi bi-activity text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message -->
<div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Welcome to Faculty Portal</h3>
    <p class="text-gray-600">
        Welcome to your faculty dashboard! Here you can manage your assigned subjects, 
        view student information, and access various teaching tools. Use the navigation 
        menu on the left to explore all available features.
    </p>
    <div class="mt-4 flex space-x-4">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
            Faculty Portal
        </span>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
            Teaching Tools
        </span>
    </div>
</div>