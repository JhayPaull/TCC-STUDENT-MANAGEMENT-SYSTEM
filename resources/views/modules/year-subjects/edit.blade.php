<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Year Subject') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="mt-8 text-2xl">
                        Edit Year Subject
                    </div>

                    <div class="mt-6 text-gray-500">
                        Update the year subject assignment.
                    </div>
                </div>

                <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1">
                    <div class="p-6">
                        <form method="POST" action="{{ route('year-subjects.update', $yearSubject) }}" id="yearSubjectForm">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-label for="department_id" value="{{ __('Department') }}" />
                                    <select id="department_id" name="department_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                        <option value="">Select Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" {{ (old('department_id', $yearSubject->department_id) == $department->id) ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-label for="subject_id" value="{{ __('Subject') }}" />
                                    <select id="subject_id" name="subject_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                        <option value="">Select Subject</option>
                                        <!-- Options will be populated dynamically -->
                                    </select>
                                    <div id="subjectLimitWarning" class="text-yellow-600 text-xs mt-1 hidden">
                                        Maximum of 15 subjects allowed per department and year level.
                                    </div>
                                    @error('subject_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-label for="year_level" value="{{ __('Year Level') }}" />
                                    <select id="year_level" name="year_level" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                        <option value="">Select Year Level</option>
                                        <option value="1" {{ (old('year_level', $yearSubject->year_level) == 1) ? 'selected' : '' }}>1st Year</option>
                                        <option value="2" {{ (old('year_level', $yearSubject->year_level) == 2) ? 'selected' : '' }}>2nd Year</option>
                                        <option value="3" {{ (old('year_level', $yearSubject->year_level) == 3) ? 'selected' : '' }}>3rd Year</option>
                                        <option value="4" {{ (old('year_level', $yearSubject->year_level) == 4) ? 'selected' : '' }}>4th Year</option>
                                    </select>
                                    @error('year_level')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-label for="academic_year" value="{{ __('Academic Year') }}" />
                                    <input id="academic_year" type="text" name="academic_year" value="{{ old('academic_year', $yearSubject->academic_year) }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required placeholder="e.g., 2025-2026" />
                                    @error('academic_year')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('year-subjects.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition mr-2">
                                    Cancel
                                </a>

                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                    Update Year Subject
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const departmentSelect = document.getElementById('department_id');
            const subjectSelect = document.getElementById('subject_id');
            const yearLevelSelect = document.getElementById('year_level');
            const subjectLimitWarning = document.getElementById('subjectLimitWarning');
            const form = document.getElementById('yearSubjectForm');
            
            // Set current subject ID from PHP
            const currentSubjectId = <?php echo json_encode($yearSubject->subject_id ?? null); ?>;

            // Function to populate subjects based on department
            function populateSubjects(selectedDepartmentId) {
                // Clear existing options except the first one
                while (subjectSelect.options.length > 1) {
                    subjectSelect.remove(1);
                }
                
                if (selectedDepartmentId) {
                    // Add loading option
                    const loadingOption = document.createElement('option');
                    loadingOption.text = 'Loading subjects...';
                    loadingOption.disabled = true;
                    subjectSelect.add(loadingOption);
                    
                    // Fetch subjects for the selected department
                    fetch(`/year-subjects/subjects-by-department?department_id=${selectedDepartmentId}`)
                        .then(response => response.json())
                        .then(subjects => {
                            // Remove loading option
                            subjectSelect.remove(1);
                            
                            // Add default option
                            const defaultOption = document.createElement('option');
                            defaultOption.value = '';
                            defaultOption.text = 'Select Subject';
                            subjectSelect.add(defaultOption);
                            
                            // Add subject options
                            subjects.forEach(subject => {
                                const option = document.createElement('option');
                                option.value = subject.id;
                                option.text = subject.subject_code + ' - ' + subject.subject_title;
                                if (subject.id == currentSubjectId) {
                                    option.selected = true;
                                }
                                subjectSelect.add(option);
                            });
                            
                            // Check subject limit
                            checkSubjectLimit();
                        })
                        .catch(error => {
                            console.error('Error fetching subjects:', error);
                            // Remove loading option
                            subjectSelect.remove(1);
                            
                            // Add default option
                            const defaultOption = document.createElement('option');
                            defaultOption.value = '';
                            defaultOption.text = 'Select Subject';
                            subjectSelect.add(defaultOption);
                        });
                } else {
                    // Add default option
                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.text = 'Select Subject';
                    subjectSelect.add(defaultOption);
                }
            }

            // Filter subjects based on selected department
            departmentSelect.addEventListener('change', function() {
                const selectedDepartmentId = this.value;
                populateSubjects(selectedDepartmentId);
            });

            // Check subject limit when year level changes
            yearLevelSelect.addEventListener('change', function() {
                checkSubjectLimit();
            });

            // Check subject limit function
            function checkSubjectLimit() {
                const departmentId = departmentSelect.value;
                const yearLevel = yearLevelSelect.value;
                
                if (departmentId && yearLevel) {
                    // In a real implementation, you would make an AJAX call to check the limit
                    // For now, we'll just show the warning
                    subjectLimitWarning.classList.remove('hidden');
                } else {
                    subjectLimitWarning.classList.add('hidden');
                }
            }

            // Initialize on page load
            if (departmentSelect.value) {
                populateSubjects(departmentSelect.value);
            }
        });
    </script>
</x-app-layout>