<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Course History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Academic History</h1>
                        <p class="text-gray-600 mt-2">Student: {{ $student->name }}</p>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-full">
                        <i class="bi bi-clock-history text-2xl text-indigo-600"></i>
                    </div>
                </div>
            </div>

            @if($courseHistory->count() > 0)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Title</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Completed</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Academic Year</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($courseHistory as $index => $grade)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $grade->subject->code }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $grade->subject->title }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                                @if($grade->grade >= 75) bg-green-100 text-green-800 
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ $grade->grade }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $grade->subject->lec_unit + $grade->subject->lab_unit }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $grade->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                            @if($grade->grade >= 75)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    Passed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                                    Failed
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ $grade->academic_year ?? $grade->created_at->format('Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Enhanced Summary Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-blue-100 p-3 mr-4">
                                <i class="bi bi-collection text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-blue-600">{{ $courseHistory->count() }}</div>
                                <div class="text-sm text-blue-600">Total Subjects</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-green-100 p-3 mr-4">
                                <i class="bi bi-check-circle text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-green-600">{{ $courseHistory->where('grade', '>=', 75)->count() }}</div>
                                <div class="text-sm text-green-600">Subjects Passed</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-red-100 p-3 mr-4">
                                <i class="bi bi-x-circle text-red-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-red-600">{{ $courseHistory->where('grade', '<', 75)->count() }}</div>
                                <div class="text-sm text-red-600">Subjects Failed</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                        <div class="flex items-center">
                            <div class="rounded-full bg-purple-100 p-3 mr-4">
                                <i class="bi bi-calculator text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-purple-600">
                                    {{ $courseHistory->count() > 0 ? number_format($courseHistory->avg('grade'), 2) : '0.00' }}
                                </div>
                                <div class="text-sm text-purple-600">Overall Average</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                    <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                        <i class="bi bi-clock-history text-5xl"></i>
                    </div>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">No course history</h3>
                    <p class="mt-1 text-gray-500">You don't have any completed courses yet.</p>
                    <p class="text-gray-500 mt-2">Your academic history will appear here once you complete your first course.</p>
                    
                    <div class="mt-6">
                        <a href="{{ route('student.subjects') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="bi bi-book mr-2"></i>
                            View My Subjects
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>