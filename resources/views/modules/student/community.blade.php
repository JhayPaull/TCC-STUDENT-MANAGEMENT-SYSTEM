<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Community') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Community Forum</h1>
                        <p class="text-gray-600 mt-2">Connect with fellow students and participate in discussions</p>
                    </div>
                    <div class="bg-teal-100 p-3 rounded-full">
                        <i class="bi bi-chat-dots text-2xl text-teal-600"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Community Categories -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium text-gray-900">Discussion Categories</h3>
                            <button class="bg-teal-600 hover:bg-teal-700 text-white py-2 px-4 rounded-md text-sm font-medium transition duration-150">
                                Create New Post
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 cursor-pointer hover:bg-blue-100 transition-colors">
                                <div class="flex items-center">
                                    <i class="bi bi-chat-dots text-blue-600 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-blue-900">General Discussion</h4>
                                        <p class="text-sm text-blue-600">24 active topics</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 cursor-pointer hover:bg-green-100 transition-colors">
                                <div class="flex items-center">
                                    <i class="bi bi-book text-green-600 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-green-900">Study Groups</h4>
                                        <p class="text-sm text-green-600">12 active groups</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 cursor-pointer hover:bg-purple-100 transition-colors">
                                <div class="flex items-center">
                                    <i class="bi bi-calendar-event text-purple-600 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-purple-900">Events</h4>
                                        <p class="text-sm text-purple-600">8 upcoming events</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-6">Recent Discussions</h4>
                        
                        <div class="space-y-6">
                            <!-- Sample posts -->
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 cursor-pointer transition-colors">
                                <div class="flex items-start space-x-4">
                                    <img class="h-10 w-10 rounded-full bg-gray-300" src="https://via.placeholder.com/40" alt="User avatar">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <h5 class="font-medium text-gray-900">Study group for Math 201</h5>
                                            <span class="text-xs text-gray-500">2 hours ago</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-2">Looking for students to form a study group for the upcoming Math 201 midterm exam. Anyone interested?</p>
                                        <div class="flex items-center mt-3 space-x-4 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <i class="bi bi-chat mr-1"></i>
                                                5 replies
                                            </span>
                                            <span class="flex items-center">
                                                <i class="bi bi-heart mr-1"></i>
                                                12 likes
                                            </span>
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full">Study Groups</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 cursor-pointer transition-colors">
                                <div class="flex items-start space-x-4">
                                    <img class="h-10 w-10 rounded-full bg-gray-300" src="https://via.placeholder.com/40" alt="User avatar">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <h5 class="font-medium text-gray-900">Campus Wi-Fi issues</h5>
                                            <span class="text-xs text-gray-500">4 hours ago</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-2">Has anyone else been experiencing slow internet connection in the library? It's been affecting my research work.</p>
                                        <div class="flex items-center mt-3 space-x-4 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <i class="bi bi-chat mr-1"></i>
                                                8 replies
                                            </span>
                                            <span class="flex items-center">
                                                <i class="bi bi-heart mr-1"></i>
                                                6 likes
                                            </span>
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full">General</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 cursor-pointer transition-colors">
                                <div class="flex items-start space-x-4">
                                    <img class="h-10 w-10 rounded-full bg-gray-300" src="https://via.placeholder.com/40" alt="User avatar">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <h5 class="font-medium text-gray-900">Annual Science Fair 2024</h5>
                                            <span class="text-xs text-gray-500">1 day ago</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-2">Exciting news! The annual science fair is scheduled for next month. Registration is now open for all students who want to participate.</p>
                                        <div class="flex items-center mt-3 space-x-4 text-xs text-gray-500">
                                            <span class="flex items-center">
                                                <i class="bi bi-chat mr-1"></i>
                                                15 replies
                                            </span>
                                            <span class="flex items-center">
                                                <i class="bi bi-heart mr-1"></i>
                                                23 likes
                                            </span>
                                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Events</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Load more button -->
                        <div class="text-center mt-8">
                            <button class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-6 rounded-md text-sm font-medium transition duration-150">
                                Load More Discussions
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div>
                    <!-- Trending Topics -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Trending Topics</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-800 rounded-full text-xs flex items-center justify-center">1</span>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Midterm Study Tips</h4>
                                    <p class="text-xs text-gray-500">42 discussions</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-800 rounded-full text-xs flex items-center justify-center">2</span>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">New Campus Cafe Menu</h4>
                                    <p class="text-xs text-gray-500">38 discussions</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-800 rounded-full text-xs flex items-center justify-center">3</span>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Scholarship Opportunities</h4>
                                    <p class="text-xs text-gray-500">31 discussions</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-800 rounded-full text-xs flex items-center justify-center">4</span>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Internship Programs</h4>
                                    <p class="text-xs text-gray-500">27 discussions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Upcoming Events -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Upcoming Events</h3>
                        
                        <div class="space-y-4">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Career Fair</h4>
                                    <span class="text-xs text-gray-500">Oct 15</span>
                                </div>
                                <p class="text-xs text-gray-600">Meet potential employers and explore career opportunities</p>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Research Symposium</h4>
                                    <span class="text-xs text-gray-500">Oct 22</span>
                                </div>
                                <p class="text-xs text-gray-600">Showcase your research projects and network with peers</p>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Study Abroad Info Session</h4>
                                    <span class="text-xs text-gray-500">Oct 28</span>
                                </div>
                                <p class="text-xs text-gray-600">Learn about international study opportunities</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>