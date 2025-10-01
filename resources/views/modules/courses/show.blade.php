<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Course Information
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <strong style="font-size: 24px;">{{ $course->name }}</strong>
                        <p class="text-gray-600 mt-2">Course Code: {{ $course->code }}</p>
                        <p class="text-gray-600">Department: {{ $course->department->name }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('courses.edit', $course->id) }}" class="border shadow-md rounded-lg text-white" style="background-color: orange; padding: 8px; text-decoration: none;">
                            Edit Course
                        </a>
                        <a href="{{ route('courses.index') }}" class="border shadow-md rounded-lg text-white" style="background-color: #6b7280; padding: 8px; text-decoration: none;">
                            Back to List
                        </a>
                    </div>
                </div>

                <hr class="mt-6 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Course Details</h3>
                        <div class="space-y-2">
                            <p><strong>Duration:</strong> {{ $course->duration_years }} years</p>
                            <p><strong>Total Units:</strong> {{ $course->total_units }}</p>
                            <p><strong>Enrolled Students:</strong> {{ $course->enrolled_students_count }}</p>
                            <p><strong>Total Subjects:</strong> {{ $course->subjects_count }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Description</h3>
                        <p class="text-gray-700">{{ $course->description ?: 'No description available.' }}</p>
                    </div>
                </div>

                <div style="display: flex; gap: 20px;">
                    <table class="table table-bordered p-2 w-full rounded-lg border">
                        <thead>
                            <th colspan="4" style="background-color: #2563eb; color: #fff;">Course Subjects</th>
                        </thead>
                        <thead class="bg-gray rounded-lg">
                            <th class="bg-gray-200">#</th>
                            <th class="bg-gray-200 text-start">Code</th>
                            <th class="bg-gray-200 text-start">Title</th>
                            <th class="bg-gray-200">Units</th>
                        </thead>
                        <tbody>
                            @forelse ($course->subjects as $subject)
                                <tr class="border">
                                    <td class="p-2 border text-center">{{ $loop->iteration }}.</td>
                                    <td class="p-2 border">{{ $subject->subject_code }}</td>
                                    <td class="p-2 border">{{ $subject->subject_title }}</td>
                                    <td class="p-2 border text-center">{{ $subject->subject_total_unit }}</td>
                                </tr>
                            @empty
                                <tr class="border">
                                    <td colspan="4" class="p-2 border text-center">No subjects found for this course.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <table class="table table-bordered p-2 w-full rounded-lg border">
                        <thead>
                            <th colspan="3" style="background-color: #2563eb; color: #fff;">Enrolled Students</th>
                        </thead>
                        <thead class="bg-gray rounded-lg">
                            <th class="bg-gray-200">#</th>
                            <th class="bg-gray-200 text-start">Student Name</th>
                            <th class="bg-gray-200 text-start">Email</th>
                        </thead>
                        <tbody>
                            @forelse ($course->students as $student)
                                <tr class="border">
                                    <td class="p-2 border text-center">{{ $loop->iteration }}.</td>
                                    <td class="p-2 border">{{ $student->name }}</td>
                                    <td class="p-2 border">{{ $student->email }}</td>
                                </tr>
                            @empty
                                <tr class="border">
                                    <td colspan="3" class="p-2 border text-center">No students enrolled in this course.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>