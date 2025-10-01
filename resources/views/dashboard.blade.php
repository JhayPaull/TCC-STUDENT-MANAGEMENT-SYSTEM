<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @php
                $user = Auth::user();
                $role = $user->role ?? 'Student';
            @endphp
            
            @if($role === 'Administrator')
                <!-- Administrator Dashboard -->
                @include('administrator.dashboard')
            @elseif($role === 'Registrar')
                <!-- Registrar Dashboard -->
                @include('registrar.dashboard')
            @elseif($role === 'Faculty')
                <!-- Faculty Dashboard -->
                @include('faculty.dashboard')
            @elseif($role === 'Student')
                <!-- Student Dashboard -->
                @include('student.dashboard')
            @else
                <!-- Default Dashboard for unrecognized roles -->
                @include('student.dashboard')
            @endif
        </div>
    </div>
</x-app-layout>