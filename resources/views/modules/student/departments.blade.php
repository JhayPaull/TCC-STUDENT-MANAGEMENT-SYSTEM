<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Departments') }}
        </h2>
    </x-slot>

    <x-slot name="headerActions">
        <div class="flex space-x-3">
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                <i class="bi bi-printer mr-2"></i>
                Print
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Departments List</h1>
                        <p class="text-gray-600 mt-2">Browse all academic departments</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="bi bi-building text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center">
                        <div class="rounded-full bg-blue-100 p-3 mr-4">
                            <i class="bi bi-building text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-blue-600">{{ $departments->count() }}</div>
                            <div class="text-sm text-blue-600">Total Departments</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center">
                        <div class="rounded-full bg-green-100 p-3 mr-4">
                            <i class="bi bi-book text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-green-600">{{ $departments->sum(function($dept) { return $dept->subjects->count(); }) }}</div>
                            <div class="text-sm text-green-600">Total Subjects</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center">
                        <div class="rounded-full bg-purple-100 p-3 mr-4">
                            <i class="bi bi-person-badge text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-purple-600">{{ $departments->sum(function($dept) { return $dept->faculty->count(); }) }}</div>
                            <div class="text-sm text-purple-600">Total Faculty</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Departments Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($departments as $department)
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                        <div class="p-6">
                            <!-- Department Header -->
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0">
                                    <div class="h-12 w-12 rounded-lg bg-gradient-to-r from-purple-500 to-blue-600 flex items-center justify-center">
                                        <i class="bi bi-building text-white text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $department->name }}</h3>
                                    <p class="text-sm text-gray-500">Department</p>
                                </div>
                            </div>

                            <!-- Department Stats -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">
                                        <i class="bi bi-book mr-2"></i>Subjects
                                    </span>
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ $department->subjects->count() }}
                                    </span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">
                                        <i class="bi bi-person-badge mr-2"></i>Faculty
                                    </span>
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ $department->faculty->count() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Subjects List -->
                            @if($department->subjects->count() > 0)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Recent Subjects:</h4>
                                    <div class="space-y-1">
                                        @foreach($department->subjects->take(3) as $subject)
                                            <div class="text-xs text-gray-600 flex items-center">
                                                <i class="bi bi-dot text-purple-600 mr-1"></i>
                                                {{ $subject->name }}
                                            </div>
                                        @endforeach
                                        @if($department->subjects->count() > 3)
                                            <div class="text-xs text-gray-500 italic">
                                                +{{ $department->subjects->count() - 3 }} more subjects
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Faculty List -->
                            @if($department->faculty->count() > 0)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Faculty Members:</h4>
                                    <div class="space-y-1">
                                        @foreach($department->faculty->take(2) as $faculty)
                                            <div class="text-xs text-gray-600 flex items-center">
                                                <i class="bi bi-person-circle text-blue-600 mr-1"></i>
                                                {{ $faculty->user->name ?? 'N/A' }}
                                            </div>
                                        @endforeach
                                        @if($department->faculty->count() > 2)
                                            <div class="text-xs text-gray-500 italic">
                                                +{{ $department->faculty->count() - 2 }} more faculty
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                            <i class="bi bi-building text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Departments Found</h3>
                            <p class="text-gray-500">There are currently no departments available to display.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>