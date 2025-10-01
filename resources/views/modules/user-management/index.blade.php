<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>System Users</strong></h1>
                        <p>Manage system users and their roles here.</p>
                    </div>
                    <a href="{{ route('user-management.create') }}" class="text-dark p-2 rounded-lg border justify-end" style="background-color: #2563eb; color: #fff">
                        + Add New User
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
                        <strong>Error:</strong> {{ $errors->first() }}
                    </div>
                @endif

                <table class="table table-bordered p-2 w-full rounded-lg border">
                    <thead class="bg-gray rounded-lg">
                        <th class="bg-gray-200 p-2">#</th>
                        <th class="bg-gray-200 text-start p-2">Name</th>
                        <th class="bg-gray-200 text-start p-2">Email</th>
                        <th class="bg-gray-200 p-2">Role</th>
                        <th class="bg-gray-200 p-2">Status</th>
                        <th class="bg-gray-200 p-2">Joined Date</th>
                        <th class="bg-gray-200 p-2">Actions</th>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr class="border">
                                <td class="p-2 border text-center">{{ $users->firstItem() + $index }}.</td>
                                <td class="p-2 border">{{ $user->name }}</td>
                                <td class="p-2 border">{{ $user->email }}</td>
                                <td class="p-2 border text-center">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        @if($user->role == 'Admin') bg-red-100 text-red-800
                                        @elseif($user->role == 'Registrar') bg-blue-100 text-blue-800
                                        @elseif($user->role == 'Faculty') bg-green-100 text-green-800
                                        @else bg-purple-100 text-purple-800
                                        @endif">
                                        {{ $user->role ?? 'Student' }}
                                    </span>
                                </td>
                                <td class="p-2 border text-center">
                                    @if(isset($user->status))
                                        <span class="px-2 py-1 rounded text-xs font-medium
                                            {{ $user->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($user->status ?? 'active') }}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    @endif
                                </td>
                                <td class="p-2 border text-center">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="p-2 border text-center">
                                    <div class="flex flex-wrap gap-1 justify-center">
                                        <a href="{{ route('user-management.show', $user) }}" class="p-1 border rounded-lg" style="background-color: #10b981; color: #fff; padding: 3px 8px; font-size: 12px;">View</a>
                                        <a href="{{ route('user-management.edit', $user) }}" class="p-1 border rounded-lg" style="background-color: orange; color: #fff; padding: 3px 8px; font-size: 12px;">Edit</a>
                                        
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('user-management.toggle-status', $user) }}" method="POST" class="inline-block">
                                                @csrf
                                                @php
                                                    $isActive = ($user->status ?? 'active') == 'active';
                                                    $buttonClass = $isActive ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700';
                                                    $buttonText = $isActive ? 'Deactivate' : 'Activate';
                                                @endphp
                                                <button type="submit" class="p-1 border rounded-lg text-white {{ $buttonClass }}" style="padding: 3px 8px; font-size: 12px;">
                                                    {{ $buttonText }}
                                                </button>
                                            </form>
                                            
                                            <form action="{{ route('user-management.reset-password', $user) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" class="p-1 border rounded-lg" style="background-color: #f59e0b; color: #fff; padding: 3px 8px; font-size: 12px;" onclick="return confirm('Are you sure you want to reset this user\'s password to default?')">Reset</button>
                                            </form>
                                            
                                            <form action="{{ route('user-management.destroy', $user) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1 border rounded-lg" style="background-color: #ef4444; color: #fff; padding: 3px 8px; font-size: 12px;" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center p-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                @if($users->hasPages())
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>