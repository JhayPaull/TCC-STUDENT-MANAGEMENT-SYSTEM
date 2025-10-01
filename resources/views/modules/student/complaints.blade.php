<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Support') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Student Support Center</h1>
                        <p class="text-gray-600 mt-2">Get help with academic and administrative issues</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="bi bi-headset text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Support Categories -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Support Categories</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition-colors cursor-pointer">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                                        <i class="bi bi-mortarboard text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Academic Issues</h4>
                                        <p class="text-sm text-gray-600">Grades, subjects, instructors</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition-colors cursor-pointer">
                                <div class="flex items-center">
                                    <div class="bg-green-100 p-3 rounded-full mr-4">
                                        <i class="bi bi-credit-card text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Financial Aid</h4>
                                        <p class="text-sm text-gray-600">Tuition, scholarships, fees</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition-colors cursor-pointer">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 p-3 rounded-full mr-4">
                                        <i class="bi bi-calendar-event text-purple-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Scheduling</h4>
                                        <p class="text-sm text-gray-600">Class schedules, exams</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-5 hover:bg-gray-50 transition-colors cursor-pointer">
                                <div class="flex items-center">
                                    <div class="bg-orange-100 p-3 rounded-full mr-4">
                                        <i class="bi bi-shield-lock text-orange-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Technical Support</h4>
                                        <p class="text-sm text-gray-600">Portal access, passwords</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Complaint Form -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Submit a Request</h3>
                        
                        <form>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                    <select id="category" name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">Select a category</option>
                                        <option value="academic">Academic Issues</option>
                                        <option value="financial">Financial Aid</option>
                                        <option value="scheduling">Scheduling</option>
                                        <option value="technical">Technical Support</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                    <input type="text" id="subject" name="subject" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                </div>
                                
                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea id="description" name="description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                                </div>
                                
                                <div>
                                    <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority Level</label>
                                    <select id="priority" name="priority" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md font-medium transition duration-150">
                                        Submit Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Recent Requests -->
                <div>
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Recent Requests</h3>
                        
                        <div class="space-y-4">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Grade Inquiry</h4>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        In Progress
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Request for grade clarification in Math 201</p>
                                <p class="text-xs text-gray-500">Submitted 2 days ago</p>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Schedule Change</h4>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Resolved
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Request to change class schedule</p>
                                <p class="text-xs text-gray-500">Submitted 1 week ago</p>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900 text-sm">Technical Issue</h4>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        New
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Unable to access student portal</p>
                                <p class="text-xs text-gray-500">Submitted 3 hours ago</p>
                            </div>
                        </div>
                        
                        <div class="mt-6 text-center">
                            <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                View all requests →
                            </a>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="bi bi-telephone text-gray-500 mr-3"></i>
                                <span class="text-sm text-gray-600">(123) 456-7890</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="bi bi-envelope text-gray-500 mr-3"></i>
                                <span class="text-sm text-gray-600">support@university.edu</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="bi bi-geo-alt text-gray-500 mr-3"></i>
                                <span class="text-sm text-gray-600">Student Services Building, Room 101</span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="bi bi-clock text-gray-500 mr-3"></i>
                                <span class="text-sm text-gray-600">Mon-Fri: 8:00 AM - 5:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>