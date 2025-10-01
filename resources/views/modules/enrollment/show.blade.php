<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Enrollment Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Enrollment Information</strong></h1>
                        <p>View detailed enrollment information.</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('enrollment.edit', $enrollment) }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg">
                            Edit Enrollment
                        </a>
                        <a href="{{ route('enrollment.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <hr class="mt-6 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Student Information</h3>
                        <div class="space-y-2">
                            <p><strong>Name:</strong> {{ $enrollment->student->name }}</p>
                            <p><strong>Email:</strong> {{ $enrollment->student->email }}</p>
                            <p><strong>Department:</strong> {{ $enrollment->student->department->name }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-3">Subject Information</h3>
                        <div class="space-y-2">
                            <p><strong>Code:</strong> {{ $enrollment->subject->subject_code }}</p>
                            <p><strong>Title:</strong> {{ $enrollment->subject->subject_title }}</p>
                            <p><strong>Units:</strong> {{ $enrollment->subject->subject_total_unit }}</p>
                            <p><strong>Department:</strong> {{ $enrollment->subject->department->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-lg mb-3">Enrollment Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p><strong>Academic Year:</strong></p>
                            <p>{{ $enrollment->academic_year }}</p>
                        </div>
                        <div>
                            <p><strong>Semester:</strong></p>
                            <p>{{ $enrollment->semester }}</p>
                        </div>
                        <div>
                            <p><strong>Enrollment Date:</strong></p>
                            <p>{{ $enrollment->enrollment_date->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <p><strong>Status:</strong></p>
                            <span class="px-2 py-1 rounded text-xs font-medium
                                @if($enrollment->status == 'active') bg-green-100 text-green-800
                                @elseif($enrollment->status == 'completed') bg-blue-100 text-blue-800
                                @elseif($enrollment->status == 'dropped') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($enrollment->status) }}
                            </span>
                        </div>
                        <div>
                            <p><strong>Created:</strong></p>
                            <p>{{ $enrollment->created_at->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <p><strong>Last Updated:</strong></p>
                            <p>{{ $enrollment->updated_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>