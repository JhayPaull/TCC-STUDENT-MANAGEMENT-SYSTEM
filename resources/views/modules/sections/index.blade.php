<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            List of Sections
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <a href="{{ route('sections.create') }}" class="text-dark p-2 rounded-lg border justify-end" style="background-color: #2563eb; color: #fff">
                    + Add Section
                </a>
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="table table-bordered p-2 w-full rounded-lg border">
                    <thead class="bg-gray rounded-lg">
                        <th class="bg-gray-200">#</th>
                        <th class="bg-gray-200 text-start">Section Name</th>
                        <th class="bg-gray-200 text-start">Department</th>
                        <th class="bg-gray-200">Year Level</th>
                        <th class="bg-gray-200">Capacity</th>
                        <th class="bg-gray-200">Current Enrollment</th>
                        <th class="bg-gray-200">Available Spots</th>
                        <th class="bg-gray-200 text-start">Description</th>
                        <th class="bg-gray-200">Actions</th>
                    </thead>
                    <tbody>
                        @forelse ($sections as $index => $section)
                            <tr class="border">
                                <td class="p-2 text-center border">{{ ($sections->currentPage() - 1) * $sections->perPage() + $index + 1 }}.</td>
                                <td class="p-2 border">{{ $section->name }}</td>
                                <td class="p-2 border">{{ $section->department->name }}</td>
                                <td class="p-2 border text-center">{{ $section->year_level }}</td>
                                <td class="p-2 border text-center">{{ $section->capacity }}</td>
                                <td class="p-2 border text-center">{{ $section->current_enrollment }}</td>
                                <td class="p-2 border text-center">{{ $section->available_spots }}</td>
                                <td class="p-2 border">{{ Str::limit($section->description, 50) ?: 'N/A' }}</td>
                                <td class="p-2 border text-center">
                                    <div class="flex gap-1 justify-center">
                                        <form action="{{ route('sections.show', $section->id) }}" method="GET" class="inline">
                                            <button type="submit" class="p-1 border rounded-lg" style="background-color: #2563eb; color: #fff; padding: 5px; padding-right: 10px; padding-left: 10px">View</button>
                                        </form>
                                        <form action="{{ route('sections.edit', $section->id) }}" method="GET" class="inline">
                                            <button type="submit" class="p-1 border rounded-lg" style="background-color: orange; color: #fff; padding: 5px; padding-right: 10px; padding-left: 10px">Edit</button>
                                        </form>
                                        <form action="{{ route('sections.destroy', $section->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this section?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 border rounded-lg" style="background-color: red; color: #fff; padding: 5px; padding-right: 10px; padding-left: 10px">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="border">
                                <td colspan="9" class="p-2 border text-center">No sections found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $sections->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>