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
                        <h1 class="text-2xl font-bold text-gray-900">My Subjects</h1>
                        <p class="text-gray-600 mt-2">Student subject enrollment information</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="bi bi-book text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                @if(isset($error))
                    <div class="alert alert-warning mb-6">
                        <div class="flex items-center">
                            <i class="bi bi-exclamation-triangle text-yellow-500 text-xl mr-3"></i>
                            <strong class="text-yellow-800">Warning!</strong>
                        </div>
                        <p class="mt-2 text-yellow-700">{{ $error }}</p>
                    </div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border border-gray-200 rounded-lg p-5">
                        <div class="flex items-center">
                            <div class="rounded-full bg-blue-100 p-3 mr-4">
                                <i class="bi bi-person text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Student</h3>
                                @if(isset($student))
                                    <p class="text-lg font-semibold text-gray-900">{{ $student->name ?? 'N/A' }}</p>
                                @else
                                    <p class="text-lg font-semibold text-gray-900">Not available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg p-5">
                        <div class="flex items-center">
                            <div class="rounded-full bg-green-100 p-3 mr-4">
                                <i class="bi bi-collection text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Enrollments</h3>
                                @if(isset($enrollments))
                                    <p class="text-lg font-semibold text-gray-900">{{ count($enrollments) }}</p>
                                @else
                                    <p class="text-lg font-semibold text-gray-900">0</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                @if(isset($message))
                    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-blue-800">{{ $message }}</p>
                    </div>
                @endif
                
                <div class="mt-8">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>