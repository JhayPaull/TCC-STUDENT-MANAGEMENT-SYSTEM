<!-- Student Main Menu (Top Navigation) -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-purple-600">
                        Student Portal
                    </a>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium 
                              {{ request()->routeIs('dashboard') ? 'border-purple-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                        Dashboard
                    </a>
                    
                    <!-- Manage Modules Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium 
                                       {{ request()->routeIs('student.subjects') || request()->routeIs('student.enroll') || request()->routeIs('student.course-history') ? 'border-purple-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Manage Modules
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                            <div class="py-1">
                                <a href="{{ route('student.enroll') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="bi bi-person-plus mr-2"></i>Enroll to Semester
                                </a>
                                <a href="{{ route('student.subjects') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="bi bi-layers mr-2"></i>My Subjects
                                </a>
                                <a href="{{ route('student.course-history') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="bi bi-clock-history mr-2"></i>Course History
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Components Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium 
                                       {{ request()->routeIs('student.complaints') || request()->routeIs('student.community') ? 'border-purple-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                            Components
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                            <div class="py-1">
                                <a href="{{ route('student.complaints') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="bi bi-headset mr-2"></i>Complaint
                                </a>
                                <a href="{{ route('student.community') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="bi bi-chat-dots mr-2"></i>Community
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <!-- Quick Stats -->
                <div class="flex items-center space-x-4 mr-6">
                    <div class="text-center">
                        <div class="text-sm font-bold text-purple-600">{{ $enrollmentCount ?? 0 }}</div>
                        <div class="text-xs text-gray-500">Subjects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm font-bold text-green-600">{{ number_format($averageGrade ?? 0.00, 2) }}</div>
                        <div class="text-xs text-gray-500">GPA</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm font-bold text-blue-600">{{ $completedCount ?? 0 }}</div>
                        <div class="text-xs text-gray-500">Completed</div>
                    </div>
                </div>
                
                <!-- User Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <div>
                        <button @click="open = !open" class="flex text-sm rounded-full focus:outline-none">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <img class="h-8 w-8 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                            @else
                                <div class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                        </button>
                    </div>
                    
                    <div x-show="open" 
                         @click.away="open = false"
                         class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                        <div class="py-1">
                            <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                <div class="font-medium">{{ Auth::user()->name }}</div>
                                <div class="text-gray-500 text-xs">{{ Auth::user()->generated_id ?? 'Student' }}</div>
                            </div>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="bi bi-person-gear mr-2"></i>Profile Settings
                            </a>
                            <form method="POST" action="{{ route('custom.logout') }}" x-data>
                                @csrf
                                <a href="{{ route('custom.logout') }}" 
                                   @click.prevent="$root.submit();" 
                                   class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                    <i class="bi bi-box-arrow-right mr-2"></i>Log Out
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile menu button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none" onclick="toggleMobileMenu()">
                    <i class="bi bi-list text-xl"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div class="sm:hidden hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('dashboard') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                Dashboard
            </a>
            
            <!-- Mobile Manage Modules -->
            <a href="{{ route('student.enroll') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('student.enroll') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                <i class="bi bi-person-plus mr-2"></i>Enroll to Semester
            </a>
            <a href="{{ route('student.subjects') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('student.subjects') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                <i class="bi bi-layers mr-2"></i>My Subjects
            </a>
            <a href="{{ route('student.course-history') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('student.course-history') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                <i class="bi bi-clock-history mr-2"></i>Course History
            </a>
            
            <!-- Mobile Components -->
            <a href="{{ route('student.complaints') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('student.complaints') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                <i class="bi bi-headset mr-2"></i>Complaint
            </a>
            <a href="{{ route('student.community') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium 
                      {{ request()->routeIs('student.community') ? 'bg-purple-50 border-purple-500 text-purple-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }}">
                <i class="bi bi-chat-dots mr-2"></i>Community
            </a>
            
            <!-- Mobile User Menu -->
            <div class="border-t border-gray-200 pt-4 pb-3">
                <div class="flex items-center px-4">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <img class="h-10 w-10 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    @else
                        <div class="h-10 w-10 rounded-full bg-purple-600 flex items-center justify-center text-white font-semibold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="ml-3">
                        <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                        <i class="bi bi-person-gear mr-2"></i>Profile Settings
                    </a>
                    <form method="POST" action="{{ route('custom.logout') }}" x-data>
                        @csrf
                        <a href="{{ route('custom.logout') }}" 
                           @click.prevent="$root.submit();" 
                           class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                            <i class="bi bi-box-arrow-right mr-2"></i>Log Out
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
</script>