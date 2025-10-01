<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Enrollment
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <h1 class="text-2xl"><strong>Edit Student Enrollment</strong></h1>
                <p>Modify enrollment details for the selected student and subject.</p>
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="border-red-600 bg-red-100 p-3 rounded mb-4" style="color: red">
                        <strong>Errors:</strong>
                        <ul class="mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('enrollment.update', $enrollment) }}" method="post">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="student_id">Student: <span class="text-red-500">*</span></label>
                            <select name="student_id" id="student_id" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                                <option value="">-- Select Student --</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $enrollment->student_id) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="subject_id">Subject/Course: <span class="text-red-500">*</span></label>
                            <select name="subject_id" id="subject_id" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                                <option value="">-- Select Subject --</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id', $enrollment->subject_id) == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->subject_code }} - {{ $subject->subject_title }} ({{ $subject->subject_total_unit }} units)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="academic_year">Academic Year: <span class="text-red-500">*</span></label>
                            <input id="academic_year" name="academic_year" type="text" 
                                class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                                placeholder="e.g., 2024-2025" value="{{ old('academic_year', $enrollment->academic_year) }}" required>
                        </div>

                        <div>
                            <label for="semester">Semester: <span class="text-red-500">*</span></label>
                            <select name="semester" id="semester" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                                <option value="">-- Select Semester --</option>
                                <option value="1st" {{ old('semester', $enrollment->semester) == '1st' ? 'selected' : '' }}>1st Semester</option>
                                <option value="2nd" {{ old('semester', $enrollment->semester) == '2nd' ? 'selected' : '' }}>2nd Semester</option>
                                <option value="Summer" {{ old('semester', $enrollment->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                            </select>
                        </div>

                        <div>
                            <label for="enrollment_date">Enrollment Date: <span class="text-red-500">*</span></label>
                            <input id="enrollment_date" name="enrollment_date" type="date" 
                                class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                                value="{{ old('enrollment_date', $enrollment->enrollment_date->format('Y-m-d')) }}" required>
                        </div>

                        <div>
                            <label for="status">Status: <span class="text-red-500">*</span></label>
                            <select name="status" id="status" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                                <option value="">-- Select Status --</option>
                                <option value="active" {{ old('status', $enrollment->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ old('status', $enrollment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="dropped" {{ old('status', $enrollment->status) == 'dropped' ? 'selected' : '' }}>Dropped</option>
                                <option value="withdrawn" {{ old('status', $enrollment->status) == 'withdrawn' ? 'selected' : '' }}>Withdrawn</option>
                            </select>
                        </div>
                    </div>

                    <hr class="mt-6 mb-6">
                    
                    <div class="flex space-x-4">
                        <button type="reset" class="border shadow-md rounded-lg text-white px-6 py-2"
                            style="background-color: #6b7280;">
                            Reset
                        </button>
                        <button type="submit" class="border shadow-md rounded-lg text-white px-6 py-2"
                            style="background-color: #2563eb;">
                            Update Enrollment
                        </button>
                        <a href="{{ route('enrollment.show', $enrollment) }}" class="border shadow-md rounded-lg text-white px-6 py-2 inline-block"
                            style="background-color: #10b981; text-decoration: none;">
                            View Details
                        </a>
                        <a href="{{ route('enrollment.index') }}" class="border shadow-md rounded-lg text-white px-6 py-2 inline-block"
                            style="background-color: #6b7280; text-decoration: none;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>