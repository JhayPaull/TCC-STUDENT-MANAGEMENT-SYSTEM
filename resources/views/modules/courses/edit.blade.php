<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Course
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <h1 class="text-2xl"><strong>Edit Course</strong></h1>
                <p>You can edit course information here.</p>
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

                <form action="{{ route('courses.update', $course->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="name">Course Name : </label>
                        <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Course Name here.." required>
                    </div>
                    <div class="mt-3">
                        <label for="code">Course Code : </label>
                        <input id="code" name="code" type="text" value="{{ old('code', $course->code) }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Course Code here.." required>
                    </div>
                    <div class="mt-3">
                        <label for="department_id">Department: </label>
                        <select name="department_id" id="department_id" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full" required>
                            <option value="">-- Select department --</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ (old('department_id', $course->department_id) == $department->id) ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-3">
                        <label for="description">Description : </label>
                        <textarea id="description" name="description" rows="3" class="mt-3 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Course Description here..">{{ old('description', $course->description) }}</textarea>
                    </div>
                    <div class="mt-3">
                        <label for="duration_years">Duration (Years) : </label>
                        <input id="duration_years" name="duration_years" type="number" min="1" max="6" value="{{ old('duration_years', $course->duration_years) }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Duration in years.." required>
                    </div>
                    <div class="mt-3">
                        <label for="total_units">Total Units : </label>
                        <input id="total_units" name="total_units" type="number" min="1" value="{{ old('total_units', $course->total_units) }}" class="mt-2 border-gray-300 rounded-lg shadow-sm w-full"
                            placeholder="Total units.." required>
                    </div>
                    <hr class="mt-6 mb-6">
                    <a href="{{ route('courses.show', $course->id) }}" class="border shadow-md rounded-lg text-white"
                        style="background-color: #6b7280; padding: 8px; text-decoration: none; display: inline-block;"
                        >Cancel</a>
                    <button type="reset" class="border shadow-md rounded-lg text-white"
                        style="background-color: #ff4433; padding: 8px;"
                        >Reset</button>
                    <button type="submit" class="border shadow-md rounded-lg text-white"
                        style="background-color: #2563eb; padding: 8px;"
                        >Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>