<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Enroll to Semester & Year') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Semester & Year Enrollment</h1>
                        <p class="text-gray-600 mt-2">Select semester and academic year to enroll in subjects</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="bi bi-person-plus text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <form action="{{ route('student.enroll.process') }}" method="POST">
                @csrf
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Enrollment Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label for="academic_year" class="block text-sm font-medium text-gray-700">Academic Year</label>
                            <select name="academic_year" id="academic_year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="{{ now()->year }}-{{ now()->year + 1 }}">{{ now()->year }}-{{ now()->year + 1 }}</option>
                                <option value="{{ now()->year - 1 }}-{{ now()->year }}">{{ now()->year - 1 }}-{{ now()->year }}</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
                            <select name="semester" id="semester" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="1st">First Semester</option>
                                <option value="2nd">Second Semester</option>
                                <option value="Summer">Summer Semester</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student Information</label>
                            <div class="mt-1 text-sm text-gray-900">
                                <div>{{ $student->name }}</div>
                                <div class="text-gray-500">{{ $student->student_id }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($availableSubjects->count() > 0)
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Available Subjects for Selected Semester & Year</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="select-all" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($availableSubjects as $index => $yearSubject)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if(!in_array($yearSubject->subject->id, $enrolledSubjectIds))
                                                    <input type="checkbox" name="subject_ids[]" value="{{ $yearSubject->subject->id }}" 
                                                           class="subject-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                @else
                                                    <span class="text-green-600">Enrolled</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $yearSubject->subject->subject_code ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $yearSubject->subject->subject_title ?? $yearSubject->subject->subject_name ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ ($yearSubject->subject->subject_lec_unit ?? 0) + ($yearSubject->subject->subject_lab_unit ?? 0) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $yearSubject->department->name ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Year {{ $yearSubject->year_level }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-700 focus:outline-none focus:border-green-700 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <i class="bi bi-check-circle mr-2"></i>
                            Enroll in Selected Subjects
                        </button>
                    </div>
                @else
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                        <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                            <i class="bi bi-book text-5xl"></i>
                        </div>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">No subjects available</h3>
                        <p class="mt-1 text-gray-500">There are no subjects available for your department and year level for the selected semester and academic year.</p>
                        <p class="text-gray-500 mt-2">Contact your registrar for more information.</p>
                    </div>
                @endif
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.subject-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    </script>
</x-app-layout>