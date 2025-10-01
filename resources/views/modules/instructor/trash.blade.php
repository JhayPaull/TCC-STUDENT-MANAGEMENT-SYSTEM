<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trash Bin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Deleted Subjects</h3>
                        <a href="{{ route('instructor.assigned-subjects') }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md text-sm font-medium transition duration-150">
                            Back to Active Subjects
                        </a>
                    </div>

                    @if($trashedSubjects->count() > 0)
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($trashedSubjects as $subject)
                                <div class="bg-red-50 border border-red-200 rounded-lg shadow-sm">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <h4 class="text-lg font-semibold text-red-700">{{ $subject->code }}</h4>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Deleted
                                            </span>
                                        </div>
                                        
                                        <h5 class="text-md font-medium text-red-600 mb-2">{{ $subject->title }}</h5>
                                        <p class="text-sm text-red-500 mb-4">{{ Str::limit($subject->description, 100) }}</p>
                                        
                                        <div class="space-y-2 text-sm text-red-400">
                                            <div class="flex justify-between">
                                                <span>Lecture Units:</span>
                                                <span class="font-medium">{{ $subject->lec_unit }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Lab Units:</span>
                                                <span class="font-medium">{{ $subject->lab_unit }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Deleted:</span>
                                                <span class="font-medium">{{ $subject->deleted_at->format('M d, Y') }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-6 flex space-x-3">
                                            <form action="{{ route('instructor.subject.restore', $subject->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" 
                                                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-md text-sm font-medium transition duration-150"
                                                        onclick="return confirm('Are you sure you want to restore this subject?')">
                                                    Restore
                                                </button>
                                            </form>
                                            <button class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md text-sm font-medium transition duration-150"
                                                    onclick="if(confirm('Permanently delete this subject? This action cannot be undone.')) { /* Add permanent delete functionality */ }">
                                                Delete Forever
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="mx-auto h-12 w-12 text-gray-400">
                                <i class="bi bi-trash text-4xl"></i>
                            </div>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Trash is empty</h3>
                            <p class="mt-1 text-sm text-gray-500">No deleted subjects to display.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
