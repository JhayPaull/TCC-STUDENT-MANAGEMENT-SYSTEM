<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Section
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <h1 class="text-2xl"><strong>Create New Section</strong></h1>
                <p>You can create new section here.</p>
                <hr class="mt-6 mb-6">

                @if($errors->any())
                    <div class="border-red-600 mb-4" style="color: red">
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('sections.store') }}" method="post">
                    @csrf
                    <div>
                        <label for="name">Section Name : </label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Section Name here.." required>
                    </div>
                    <div class="mt-3">
                        <label for="department_id">Department: </label>
                        <select name="department_id" id="department_id" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                            <option value="">-- Select department --</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-3">
                        <label for="year_level">Year Level : </label>
                        <select name="year_level" id="year_level" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                            <option value="">-- Select year level --</option>
                            <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
                            <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
                            <option value="5" {{ old('year_level') == '5' ? 'selected' : '' }}>5th Year</option>
                        </select>
                    </div>
                    <div class="mt-3">
                        <label for="capacity">Capacity : </label>
                        <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity') }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Section capacity.." required>
                    </div>
                    <div class="mt-3">
                        <label for="description">Description : </label>
                        <textarea id="description" name="description" rows="3" class="mt-3 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Section Description here..">{{ old('description') }}</textarea>
                    </div>
                    <hr class="mt-6 mb-6">
                    <a href="{{ route('sections.index') }}" class="border shadow-md rounded-lg text-white"
                        style="background-color: #6b7280; padding: 8px; text-decoration: none; display: inline-block;"
                        >Cancel</a>
                    <button type="reset" class="border shadow-md rounded-lg text-white"
                        style="background-color: #ff4433; padding: 8px;"
                        >Reset</button>
                    <button type="submit" class="border shadow-md rounded-lg text-white"
                        style="background-color: #2563eb; padding: 8px;"
                        >Create</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>