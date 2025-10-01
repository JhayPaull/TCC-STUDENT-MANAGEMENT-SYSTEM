<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subject Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Subject Information</h1>
                        <p class="text-gray-600 mt-2">Detailed view of your enrolled subject</p>
                    </div>
                    <a href="{{ route('student.subjects') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Back to Subjects
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-indigo-100 p-3 mr-4">
                            <i class="bi bi-book text-indigo-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Subject Code</div>
                            <div class="text-lg font-semibold">{{ $enrollment->subject->code ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-blue-100 p-3 mr-4">
                            <i class="bi bi-card-heading text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Subject Name</div>
                            <div class="text-lg font-semibold">{{ $enrollment->subject->name ?? $enrollment->subject->title ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-green-100 p-3 mr-4">
                            <i class="bi bi-grid text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Section</div>
                            <div class="text-lg font-semibold">{{ $enrollment->section->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-purple-100 p-3 mr-4">
                            <i class="bi bi-person text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Instructor</div>
                            <div class="text-lg font-semibold">{{ $enrollment->instructor->name ?? 'Not assigned' }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-yellow-100 p-3 mr-4">
                            <i class="bi bi-clipboard-check text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Credits</div>
                            <div class="text-lg font-semibold">{{ ($enrollment->subject->lec_unit ?? 0) + ($enrollment->subject->lab_unit ?? 0) }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="rounded-full bg-red-100 p-3 mr-4">
                            <i class="bi bi-building text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500">Department</div>
                            <div class="text-lg font-semibold">{{ $enrollment->subject->department->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Grades</h3>
                </div>

                @if($grades->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Points</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($grades as $grade)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $grade->activity ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $grade->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $grade->points ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                                @if($grade->grade >= 90) bg-green-100 text-green-800
                                                @elseif($grade->grade >= 80) bg-blue-100 text-blue-800
                                                @elseif($grade->grade >= 75) bg-yellow-100 text-yellow-800
                                                @else bg-red-100 text-red-800
                                                @endif">
                                                {{ $grade->grade ?? 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center text-gray-500">
                        <i class="bi bi-clipboard-x text-4xl mb-3"></i>
                        <p class="text-lg">No grades recorded yet for this subject.</p>
                        <p class="mt-2">Your grades will appear here once they are submitted by your instructor.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>