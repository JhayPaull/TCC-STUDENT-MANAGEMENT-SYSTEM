<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Details - {{ $registrar->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Registrar Profile</strong></h1>
                        <p>View and manage registrar account details.</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('registrar-management.edit', $registrar) }}" class="text-dark p-2 rounded-lg border" style="background-color: #eab308; color: #fff">
                            <i class="bi bi-pencil mr-1"></i>Edit Registrar
                        </a>
                        <a href="{{ route('registrar-management.index') }}" class="text-dark p-2 rounded-lg border" style="background-color: #6b7280; color: #fff">
                            ← Back to Registrars
                        </a>
                    </div>
                </div>
                
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                <!-- Registrar Profile -->
                <div class="space-y-6">
                    <!-- Header Card -->
                    <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 rounded-lg text-white">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                <i class="bi bi-person-gear text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $registrar->name }}</h2>
                                <p class="text-red-100">{{ $registrar->email }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20">
                                        <i class="bi bi-shield-check mr-1"></i>{{ $registrar->role }}
                                    </span>
                                    <span class="ml-2 px-3 py-1 rounded-full text-xs font-medium
                                        {{ $registrar->status == 'active' ? 'bg-green-500 bg-opacity-80' : 'bg-yellow-500 bg-opacity-80' }}">
                                        <i class="bi {{ $registrar->status == 'active' ? 'bi-check-circle' : 'bi-pause-circle' }} mr-1"></i>
                                        {{ ucfirst($registrar->status ?? 'active') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-person-fill mr-2 text-red-600"></i>Personal Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <div class="text-lg text-gray-900">{{ $registrar->name }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <div class="text-lg text-gray-900">{{ $registrar->email }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <div class="text-lg text-gray-900">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-800">
                                        <i class="bi bi-person-gear mr-2"></i>{{ $registrar->role }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Account Status</label>
                                <div class="text-lg text-gray-900">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full 
                                        {{ $registrar->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        <i class="bi {{ $registrar->status == 'active' ? 'bi-check-circle' : 'bi-pause-circle' }} mr-2"></i>
                                        {{ ucfirst($registrar->status ?? 'active') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-info-circle-fill mr-2 text-blue-600"></i>Account Information
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Account ID</label>
                                <div class="text-lg text-gray-900 font-mono">#{{ $registrar->id }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Created Date</label>
                                <div class="text-lg text-gray-900">{{ $registrar->created_at->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $registrar->created_at->format('H:i:s') }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                                <div class="text-lg text-gray-900">{{ $registrar->updated_at->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $registrar->updated_at->format('H:i:s') }}</div>
                            </div>

                            @if($registrar->email_verified_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Verified</label>
                                <div class="text-lg text-green-600">
                                    <i class="bi bi-check-circle mr-1"></i>Verified
                                </div>
                                <div class="text-sm text-gray-500">{{ $registrar->email_verified_at->format('M d, Y H:i') }}</div>
                            </div>
                            @else
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Verified</label>
                                <div class="text-lg text-yellow-600">
                                    <i class="bi bi-exclamation-circle mr-1"></i>Not Verified
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-lightning-fill mr-2 text-yellow-600"></i>Quick Actions
                        </h3>
                        
                        <div class="flex flex-wrap gap-3">
                            <!-- Edit -->
                            <a href="{{ route('registrar-management.edit', $registrar) }}" 
                               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                                <i class="bi bi-pencil mr-2"></i>Edit Information
                            </a>

                            <!-- Toggle Status -->
                            <form action="{{ route('registrar-management.toggle-status', $registrar) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg transition text-white
                                    {{ $registrar->status == 'active' ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700' }}">
                                    <i class="bi {{ $registrar->status == 'active' ? 'bi-pause' : 'bi-play' }} mr-2"></i>
                                    {{ $registrar->status == 'active' ? 'Deactivate Account' : 'Activate Account' }}
                                </button>
                            </form>

                            <!-- Reset Password -->
                            <form action="{{ route('registrar-management.reset-password', $registrar) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to reset this registrar\'s password?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    <i class="bi bi-key mr-2"></i>Reset Password
                                </button>
                            </form>

                            <!-- Delete Account -->
                            @if($registrar->id !== Auth::id())
                            <form action="{{ route('registrar-management.destroy', $registrar) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this registrar? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="bi bi-trash mr-2"></i>Delete Account
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>