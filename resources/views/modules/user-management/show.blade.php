<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>User Information</strong></h1>
                        <p>View detailed information about this user.</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('user-management.edit', $userManagement) }}" class="text-white p-2 rounded-lg border" style="background-color: orange;">
                            Edit User
                        </a>
                        <a href="{{ route('user-management.index') }}" class="text-white p-2 rounded-lg border" style="background-color: #6b7280;">
                            Back to List
                        </a>
                    </div>
                </div>
                
                <hr class="mt-6 mb-6">

                @if(session('success'))
                    <div class="border-green-600 bg-green-100 p-3 rounded mb-4" style="color: green">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <p class="text-lg font-semibold">{{ $userManagement->name }}</p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <p class="text-lg">{{ $userManagement->email }}</p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Generated ID</label>
                            <p class="text-lg">{{ $userManagement->generated_id ?? 'Not assigned' }}</p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <p class="text-lg">{{ $userManagement->username ?? 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <span class="px-3 py-2 rounded-full text-sm font-medium
                                @if($userManagement->role == 'Administrator') bg-red-100 text-red-800
                                @elseif($userManagement->role == 'Registrar') bg-blue-100 text-blue-800
                                @elseif($userManagement->role == 'Faculty') bg-green-100 text-green-800
                                @else bg-purple-100 text-purple-800
                                @endif">
                                {{ $userManagement->role ?? 'Student' }}
                            </span>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <span class="px-3 py-2 rounded-full text-sm font-medium
                                {{ ($userManagement->status ?? 'active') == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($userManagement->status ?? 'active') }}
                            </span>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Joined Date</label>
                            <p class="text-lg">{{ $userManagement->created_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Updated</label>
                            <p class="text-lg">{{ $userManagement->updated_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>

                @if($userManagement->id !== auth()->id())
                    <hr class="mt-6 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4">User Actions</h3>
                        <div class="flex flex-wrap gap-3">
                            <form action="{{ route('user-management.toggle-status', $userManagement) }}" method="POST" class="inline-block">
                                @csrf
                                @php
                                    $isActive = ($userManagement->status ?? 'active') == 'active';
                                    $buttonClass = $isActive ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700';
                                    $buttonText = $isActive ? 'Deactivate User' : 'Activate User';
                                @endphp
                                <button type="submit" class="px-4 py-2 rounded-lg text-white {{ $buttonClass }}">
                                    {{ $buttonText }}
                                </button>
                            </form>

                            <form action="{{ route('user-management.reset-password', $userManagement) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg text-white bg-yellow-600 hover:bg-yellow-700" onclick="return confirm('Are you sure you want to reset this user\'s password to default?')">
                                    Reset Password
                                </button>
                            </form>

                            <form action="{{ route('user-management.destroy', $userManagement) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-lg text-white bg-red-600 hover:bg-red-700" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                    Delete User
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>