<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Attendance Records
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="mt-8 text-2xl">
                        My Attendance Records
                    </div>

                    <div class="mt-6 text-gray-500">
                        View your attendance records across all enrolled subjects.
                    </div>
                </div>

                <div class="p-6">
                    @if($attendances->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($attendances as $attendance)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-no-wrap">
                                                <div class="text-sm leading-5 text-gray-900">{{ $attendance->subject->subject_title ?? $attendance->subject->subject_name ?? 'N/A' }}</div>
                                                <div class="text-sm leading-5 text-gray-500">{{ $attendance->subject->subject_code ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap">
                                                <div class="text-sm leading-5 text-gray-900">{{ $attendance->date->format('M d, Y') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    @if($attendance->status === 'present') bg-green-100 text-green-800
                                                    @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                                                    @elseif($attendance->status === 'late') bg-yellow-100 text-yellow-800
                                                    @else bg-blue-100 text-blue-800 @endif">
                                                    {{ ucfirst($attendance->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap">
                                                <div class="text-sm leading-5 text-gray-900">
                                                    {{ $attendance->remarks ?? 'No remarks' }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <div class="mt-4">
                                {{ $attendances->links() }}
                            </div>
                        </div>
                        
                        <!-- Attendance Summary -->
                        <div class="mt-8 bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Attendance Summary</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-3xl font-bold text-blue-600">{{ $totalAttendance }}</div>
                                    <div class="text-sm text-gray-500">Total Classes</div>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-3xl font-bold text-green-600">{{ $presentAttendance }}</div>
                                    <div class="text-sm text-gray-500">Classes Attended</div>
                                </div>
                                <div class="bg-white p-4 rounded-lg shadow">
                                    <div class="text-3xl font-bold text-orange-600">{{ $attendancePercentage }}%</div>
                                    <div class="text-sm text-gray-500">Attendance Rate</div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="mx-auto h-16 w-16 text-gray-400 mb-4">
                                <i class="bi bi-calendar-x text-5xl"></i>
                            </div>
                            <h3 class="mt-2 text-lg font-medium text-gray-900">No attendance records</h3>
                            <p class="mt-1 text-gray-500">You don't have any attendance records yet.</p>
                            <p class="text-gray-500 mt-2">Attendance records will be added by your instructors.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>