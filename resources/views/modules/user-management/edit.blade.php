<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl"><strong>Edit User Information</strong></h1>
                        <p>Update user details and permissions.</p>
                    </div>
                    <a href="{{ route('user-management.index') }}" class="text-white p-2 rounded-lg border" style="background-color: #6b7280;">
                        Back to List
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
                        <strong>Error:</strong>
                        <ul class="mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user-management.update', $userManagement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $userManagement->name) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $userManagement->email) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       required>
                            </div>

                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">User Role <span class="text-red-500">*</span></label>
                                <select id="role" 
                                        name="role" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                    <option value="">Select Role</option>
                                    <option value="Administrator" {{ old('role', $userManagement->role) == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                                    <option value="Registrar" {{ old('role', $userManagement->role) == 'Registrar' ? 'selected' : '' }}>Registrar</option>
                                    <option value="Faculty" {{ old('role', $userManagement->role) == 'Faculty' ? 'selected' : '' }}>Faculty</option>
                                    <option value="Student" {{ old('role', $userManagement->role) == 'Student' ? 'selected' : '' }}>Student</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <p class="text-sm text-gray-500 mt-1">Leave blank to keep current password</p>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-700 mb-2">Current Status</h4>
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    {{ ($userManagement->status ?? 'active') == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($userManagement->status ?? 'active') }}
                                </span>
                                <p class="text-sm text-gray-500 mt-2">Use action buttons below to change status</p>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-6 mb-6">

                    <div class="flex justify-between items-center">
                        <div class="flex gap-3">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Update User
                            </button>
                            <a href="{{ route('user-management.show', $userManagement) }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                                Cancel
                            </a>
                        </div>

                        @if($userManagement->id !== auth()->id())
                            <div class="flex gap-2">
                                <form action="{{ route('user-management.toggle-status', $userManagement) }}" method="POST" class="inline-block">
                                    @csrf
                                    @php
                                        $isActive = ($userManagement->status ?? 'active') == 'active';
                                        $buttonClass = $isActive ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700';
                                        $buttonText = $isActive ? 'Deactivate' : 'Activate';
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
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>