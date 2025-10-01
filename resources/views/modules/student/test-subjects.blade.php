@extends('layouts.student-main-menu')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Test Subjects Page
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-full mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 30px">
            <h3 class="text-lg font-medium text-gray-900">Test Subjects Page</h3>
            <p>This is a test page to verify the route is working.</p>
            
            @if(isset($enrollments))
                <p>Enrollments found: {{ count($enrollments) }}</p>
            @else
                <p>No enrollments data passed.</p>
            @endif
            
            @if(isset($student))
                <p>Student: {{ $student->name ?? 'N/A' }}</p>
            @else
                <p>No student data passed.</p>
            @endif
        </div>
    </div>
</div>
@endsection