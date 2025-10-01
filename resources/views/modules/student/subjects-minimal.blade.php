<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Subjects
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">My Enrolled Subjects</h1>
                        <p class="text-gray-600 mt-2">Academic Year: {{ now()->format('Y') }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="bi bi-layers text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            @if(isset($error))
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                    <div class="mx-auto h-16 w-16 text-yellow-400 mb-4">
                        <i class="bi bi-exclamation-triangle text-5xl"></i>
                    </div>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Warning</h3>
                    <p class="mt-1 text-gray-500">{{ $error }}</p>
                    <p class="text-gray-500 mt-2">Please contact the administrator if this issue persists.</p>
                    
                    <div class="mt-6">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="bi bi-arrow-left mr-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            @elseif(isset($enrollments) && count($enrollments) > 0)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instructor</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($enrollments as $index => $enrollment)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $enrollment->subject->code ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $enrollment->subject->name ?? $enrollment->subject->title ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ ($enrollment->subject->lec_unit ?? 0) + ($enrollment->subject->lab_unit ?? 0) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $enrollment->section->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $enrollment->instructor->name ?? 'TBA' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $enrollment->schedule ?? 'TBA' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                            <a href="{{ route('student.subject.details', $enrollment->subject->id ?? 0) }}" 
                                               class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Summary Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-blue-100 p-3 mr-4">
                                <i class="bi bi-book text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-blue-600">{{ $enrollments->count() }}</div>
                                <div class="text-sm text-blue-600">Total Subjects</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-green-100 p-3 mr-4">
                                <i class="bi bi-clipboard-data text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-green-600">
                                    {{ $enrollments->sum(function($enrollment) { 
                                        return ($enrollment->subject->lec_unit ?? 0) + ($enrollment->subject->lab_unit ?? 0);
                                    }) }}
                                </div>
                                <div class="text-sm text-green-600">Total Units</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-purple-100 p-3 mr-4">
                                <i class="bi bi-calendar text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-purple-600">{{ now()->format('Y') }}</div>
                                <div class="text-sm text-purple-600">Academic Year</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                    <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                        <i class="bi bi-book text-5xl"></i>
                    </div>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">No enrolled subjects</h3>
                    <p class="mt-1 text-gray-500">You haven't enrolled in any subjects yet.</p>
                    <p class="text-gray-500 mt-2">Contact your registrar to enroll in subjects.</p>
                    
                    <div class="mt-6">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="bi bi-arrow-left mr-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>