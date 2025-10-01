<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Enrollment Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Student Enrollments</strong></h1>
                        <p>Manage student course enrollments here.</p>
                    </div>
                    <a href="{{ route('enrollment.create') }}" class="text-dark p-2 rounded-lg border justify-end" style="background-color: #2563eb; color: #fff">
                        + Enroll Student
                    </a>
                </div>
                
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                <table class="table table-bordered p-2 w-full rounded-lg border">
                    <thead class="bg-gray rounded-lg">
                        <th class="bg-gray-200 p-2">#</th>
                        <th class="bg-gray-200 text-start p-2">Student Name</th>
                        <th class="bg-gray-200 text-start p-2">Subject</th>
                        <th class="bg-gray-200 p-2">Academic Year</th>
                        <th class="bg-gray-200 p-2">Semester</th>
                        <th class="bg-gray-200 p-2">Enrollment Date</th>
                        <th class="bg-gray-200 p-2">Status</th>
                        <th class="bg-gray-200 p-2">Actions</th>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $index => $enrollment)
                            <tr class="border">
                                <td class="p-2 border text-center">{{ $enrollments->firstItem() + $index }}.</td>
                                <td class="p-2 border">{{ $enrollment->student->name }}</td>
                                <td class="p-2 border">{{ $enrollment->subject->subject_code }} - {{ $enrollment->subject->subject_title }}</td>
                                <td class="p-2 border text-center">{{ $enrollment->academic_year }}</td>
                                <td class="p-2 border text-center">{{ $enrollment->semester }}</td>
                                <td class="p-2 border text-center">{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                                <td class="p-2 border text-center">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        @if($enrollment->status == 'active') bg-green-100 text-green-800
                                        @elseif($enrollment->status == 'completed') bg-blue-100 text-blue-800
                                        @elseif($enrollment->status == 'dropped') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </td>
                                <td class="p-2 border text-center">
                                    <a href="{{ route('enrollment.show', $enrollment) }}" class="p-1 border rounded-lg mr-1" style="background-color: #10b981; color: #fff; padding: 5px 10px;">View</a>
                                    <a href="{{ route('enrollment.edit', $enrollment) }}" class="p-1 border rounded-lg mr-1" style="background-color: orange; color: #fff; padding: 5px 10px;">Edit</a>
                                    <form action="{{ route('enrollment.destroy', $enrollment) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 border rounded-lg" style="background-color: #ef4444; color: #fff; padding: 5px 10px;" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center p-4">No enrollments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                @if($enrollments->hasPages())
                    <div class="mt-6">
                        {{ $enrollments->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>