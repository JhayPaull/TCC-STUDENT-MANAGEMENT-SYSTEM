<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Manage Registrars</strong></h1>
                        <p>Control and manage all registrar accounts from this interface.</p>
                    </div>
                    <a href="{{ route('registrar-management.create') }}" class="text-dark p-2 rounded-lg border justify-end" style="background-color: #dc2626; color: #fff">
                        + Add New Registrar
                    </a>
                </div>
                
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="border-red-600 bg-red-100 p-3 rounded mb-4" style="color: red">
                        <strong>Error!</strong>
                        <ul class="mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Registrar Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-red-600">Total Registrars</p>
                                <p class="text-2xl font-bold text-red-800">{{ $registrars->total() }}</p>
                            </div>
                            <div class="bg-red-100 p-3 rounded-full">
                                <i class="bi bi-person-gear text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600">Active Registrars</p>
                                <p class="text-2xl font-bold text-green-800">{{ $registrars->where('status', 'active')->count() }}</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="bi bi-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-yellow-600">Inactive Registrars</p>
                                <p class="text-2xl font-bold text-yellow-800">{{ $registrars->where('status', 'inactive')->count() }}</p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="bi bi-x-circle text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registrars Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-2 border text-left font-medium text-gray-900">ID</th>
                                <th class="p-2 border text-left font-medium text-gray-900">Name</th>
                                <th class="p-2 border text-left font-medium text-gray-900">Email</th>
                                <th class="p-2 border text-center font-medium text-gray-900">Status</th>
                                <th class="p-2 border text-center font-medium text-gray-900">Created Date</th>
                                <th class="p-2 border text-center font-medium text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse($registrars as $registrar)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2 border">{{ $registrar->id }}</td>
                                    <td class="p-2 border">{{ $registrar->name }}</td>
                                    <td class="p-2 border">{{ $registrar->email }}</td>
                                    <td class="p-2 border text-center">
                                        <span class="px-2 py-1 rounded text-xs font-medium
                                            {{ $registrar->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($registrar->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="p-2 border text-center">{{ $registrar->created_at->format('M d, Y') }}</td>
                                    <td class="p-2 border text-center">
                                        <div class="flex justify-center space-x-2">
                                            <!-- View Button -->
                                            <a href="{{ route('registrar-management.show', $registrar) }}" 
                                               class="inline-flex items-center px-2 py-1 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition">
                                                <i class="bi bi-eye mr-1"></i>View
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <a href="{{ route('registrar-management.edit', $registrar) }}" 
                                               class="inline-flex items-center px-2 py-1 bg-yellow-600 text-white text-xs font-medium rounded hover:bg-yellow-700 transition">
                                                <i class="bi bi-pencil mr-1"></i>Edit
                                            </a>
                                            
                                            <!-- Toggle Status Button -->
                                            <form action="{{ route('registrar-management.toggle-status', $registrar) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded transition
                                                    {{ $registrar->status == 'active' ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700' }} text-white">
                                                    <i class="bi {{ $registrar->status == 'active' ? 'bi-pause' : 'bi-play' }} mr-1"></i>
                                                    {{ $registrar->status == 'active' ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            
                                            <!-- Reset Password Button -->
                                            <form action="{{ route('registrar-management.reset-password', $registrar) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-2 py-1 bg-purple-600 text-white text-xs font-medium rounded hover:bg-purple-700 transition">
                                                    <i class="bi bi-key mr-1"></i>Reset
                                                </button>
                                            </form>
                                            
                                            <!-- Delete Button -->
                                            <form action="{{ route('registrar-management.destroy', $registrar) }}" method="POST" class="inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this registrar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition">
                                                    <i class="bi bi-trash mr-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <i class="bi bi-person-gear text-4xl text-gray-300 mb-2"></i>
                                            <p class="text-lg font-medium">No Registrars Found</p>
                                            <p class="text-sm">Create your first registrar to get started.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($registrars->hasPages())
                    <div class="mt-6">
                        {{ $registrars->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>