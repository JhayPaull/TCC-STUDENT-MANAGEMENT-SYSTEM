<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Section Information
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <strong style="font-size: 24px;">{{ $section->name }}</strong>
                        <p class="text-gray-600 mt-2">Department: {{ $section->department->name }}</p>
                        <p class="text-gray-600">Year Level: {{ $section->year_level }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('sections.edit', $section->id) }}" class="border shadow-md rounded-lg text-white" style="background-color: orange; padding: 8px; text-decoration: none;">
                            Edit Section
                        </a>
                        <a href="{{ route('sections.index') }}" class="border shadow-md rounded-lg text-white" style="background-color: #6b7280; padding: 8px; text-decoration: none;">
                            Back to List
                        </a>
                    </div>
                </div>

                <hr class="mt-6 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Section Details</h3>
                        <div class="space-y-2">
                            <p><strong>Capacity:</strong> {{ $section->capacity }} students</p>
                            <p><strong>Current Enrollment:</strong> {{ $section->current_enrollment }} students</p>
                            <p><strong>Available Spots:</strong> {{ $section->available_spots }} students</p>
                            <p><strong>Status:</strong> 
                                @if($section->isAtCapacity())
                                    <span class="text-red-600 font-semibold">Full</span>
                                @else
                                    <span class="text-green-600 font-semibold">Available</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Description</h3>
                        <p class="text-gray-700">{{ $section->description ?: 'No description available.' }}</p>
                    </div>
                </div>

                <div class="w-full">
                    <table class="table table-bordered p-2 w-full rounded-lg border">
                        <thead>
                            <th colspan="4" style="background-color: #2563eb; color: #fff;">Students in this Section</th>
                        </thead>
                        <thead class="bg-gray rounded-lg">
                            <th class="bg-gray-200">#</th>
                            <th class="bg-gray-200 text-start">Student Name</th>
                            <th class="bg-gray-200 text-start">Email</th>
                            <th class="bg-gray-200 text-start">Age</th>
                        </thead>
                        <tbody>
                            @forelse ($section->students as $student)
                                <tr class="border">
                                    <td class="p-2 border text-center">{{ $loop->iteration }}.</td>
                                    <td class="p-2 border">{{ $student->name }}</td>
                                    <td class="p-2 border">{{ $student->email }}</td>
                                    <td class="p-2 border text-center">{{ $student->age }}</td>
                                </tr>
                            @empty
                                <tr class="border">
                                    <td colspan="4" class="p-2 border text-center">No students enrolled in this section.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>