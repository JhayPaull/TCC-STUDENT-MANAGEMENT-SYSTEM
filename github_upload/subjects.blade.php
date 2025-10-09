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
                        <p class="text-gray-600 mt-2">Subjects enrolled across different semesters and academic years</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('student.enroll') }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <i class="bi bi-person-plus mr-2"></i>
                            Enroll to Semester
                        </a>
                        <button onclick="window.print()" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="bi bi-printer mr-2"></i>
                            Print
                        </button>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="bi bi-layers text-2xl text-purple-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($enrollments) && count($enrollments) > 0)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Enrolled Subjects</h2>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $enrollment->subject->subject_code ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $enrollment->subject->subject_title ?? $enrollment->subject->subject_name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ ($enrollment->subject->subject_lec_unit ?? 0) + ($enrollment->subject->subject_lab_unit ?? 0) }}</td>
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
            @endif

            @if(isset($yearSubjects) && count($yearSubjects) > 0)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Available Subjects for Your Year Level</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Units</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Academic Year</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($yearSubjects as $index => $yearSubject)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $yearSubject->subject->subject_code ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $yearSubject->subject->subject_title ?? $yearSubject->subject->subject_name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ ($yearSubject->subject->subject_lec_unit ?? 0) + ($yearSubject->subject->subject_lab_unit ?? 0) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $yearSubject->department->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Year {{ $yearSubject->year_level }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $yearSubject->academic_year }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if((!isset($enrollments) || count($enrollments) == 0) && (!isset($yearSubjects) || count($yearSubjects) == 0))
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-12 text-center">
                    <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                        <i class="bi bi-book text-5xl"></i>
                    </div>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">No subjects available</h3>
                    <p class="mt-1 text-gray-500">You haven't enrolled in any subjects yet and there are no year subjects assigned.</p>
                    <p class="text-gray-500 mt-2">Contact your registrar to enroll in subjects or check back later.</p>
                    
                    <div class="mt-6">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="bi bi-arrow-left mr-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            @endif

            <!-- Summary Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 card-hover">
                    <div class="flex items-center">
                        <div class="rounded-full bg-blue-100 p-3 mr-4">
                            <i class="bi bi-book text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-blue-600">{{ $enrollments->count() ?? 0 }}</div>
                            <div class="text-sm text-blue-600">Enrolled Subjects</div>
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
                                    return ($enrollment->subject->subject_lec_unit ?? 0) + ($enrollment->subject->subject_lab_unit ?? 0);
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
        </div>
    </div>
    
    <!-- Print Styles -->
    <style type="text/css" media="print">
        @page {
            size: A4;
            margin: 1cm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
        }
        
        .print-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .print-header img {
            max-height: 50px;
            margin-bottom: 10px;
        }
        
        .print-header h1 {
            font-size: 18px;
            margin: 0;
            color: #000;
        }
        
        .print-header p {
            font-size: 14px;
            margin: 5px 0;
            color: #000;
        }
        
        .student-info {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #000;
        }
        
        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .student-info td {
            padding: 5px;
            border: 1px solid #000;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .no-print {
            display: none !important;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
    
    <!-- Print Header Content -->
    <div class="print-header no-print">
        <img src="{{ asset('assets/images/brand/logo.png') }}" alt="School Logo" onerror="this.style.display='none'">
        <h1>School Name</h1>
        <p>Student Subject Enrollment Report</p>
        <p>Date: {{ now()->format('F d, Y') }}</p>
    </div>
    
    <!-- Student Information for Print -->
    <div class="student-info no-print">
        <table>
            <tr>
                <td><strong>Student Name:</strong></td>
                <td>{{ $student->name ?? 'N/A' }}</td>
                <td><strong>Student ID:</strong></td>
                <td>{{ $student->student_id ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Department:</strong></td>
                <td>{{ $student->department->name ?? 'N/A' }}</td>
                <td><strong>Year Level:</strong></td>
                <td>{{ $student->year_level ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>
</x-app-layout>