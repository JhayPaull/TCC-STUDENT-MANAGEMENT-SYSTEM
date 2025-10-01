<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assigned Subjects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">My Assigned Subjects</h3>
                        <div class="text-sm text-gray-500">
                            Instructor: {{ $faculty->name }}
                        </div>
                    </div>

                    @if($subjects->count() > 0)
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($subjects as $subject)
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $subject->code }}</h4>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Active
                                            </span>
                                        </div>
                                        
                                        <h5 class="text-md font-medium text-gray-800 mb-2">{{ $subject->title }}</h5>
                                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($subject->description, 100) }}</p>
                                        
                                        <div class="space-y-2 text-sm text-gray-500">
                                            <div class="flex justify-between">
                                                <span>Lecture Units:</span>
                                                <span class="font-medium">{{ $subject->lec_unit }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Lab Units:</span>
                                                <span class="font-medium">{{ $subject->lab_unit }}</span>
                                            </div>
                                            @if($subject->department)
                                                <div class="flex justify-between">
                                                    <span>Department:</span>
                                                    <span class="font-medium">{{ $subject->department->name }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="mt-6 flex space-x-3">
                                            <a href="{{ route('instructor.subject.details', $subject->id) }}" 
                                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium transition duration-150">
                                                View Details
                                            </a>
                                            <form action="{{ route('instructor.subject.archive', $subject->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" 
                                                        class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-md text-sm font-medium transition duration-150"
                                                        onclick="return confirm('Are you sure you want to archive this subject?')">
                                                    Archive
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="mx-auto h-12 w-12 text-gray-400">
                                <i class="bi bi-folder2-open text-4xl"></i>
                            </div>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No assigned subjects</h3>
                            <p class="mt-1 text-sm text-gray-500">You don't have any subjects assigned to you yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>