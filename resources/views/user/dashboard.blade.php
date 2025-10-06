<!-- Student Dashboard -->
<div class="w-full space-y-4 lg:space-y-6 pt-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg shadow-lg text-white p-4 lg:p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1">
                <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="text-blue-100 mt-1 text-sm lg:text-base">Manage your hostel passes and track your requests</p>
                <div class="mt-3 flex flex-wrap gap-4 text-xs lg:text-sm text-blue-200">
                    @if(auth()->user()->student_id)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.829 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                            </svg>
                            ID: {{ auth()->user()->student_id }}
                        </span>
                    @endif
                    @if(auth()->user()->course && auth()->user()->year)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            {{ auth()->user()->course }} - {{ auth()->user()->year }}
                        </span>
                    @endif
                    @if(auth()->user()->hostel_room_no)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Room: {{ auth()->user()->hostel_room_no }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="lg:block">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 lg:p-4">
                    <div class="text-left lg:text-right">
                        <p class="text-xs text-blue-200 mb-1">Student Details</p>
                        <p class="text-sm lg:text-base font-semibold">{{ auth()->user()->student_id ?? 'Not Set' }}</p>
                        @if(auth()->user()->department)
                            <p class="text-xs text-blue-200 mt-1">{{ auth()->user()->department }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-6">
        <div class="bg-white rounded-lg shadow p-3 lg:p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-2 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Gate Passes</p>
                    <p class="text-lg lg:text-2xl font-semibold text-gray-900">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 lg:p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"></path>
                    </svg>
                </div>
                <div class="ml-2 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Leave Passes</p>
                    <p class="text-lg lg:text-2xl font-semibold text-gray-900">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 lg:p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-2 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Approved</p>
                    <p class="text-lg lg:text-2xl font-semibold text-gray-900">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 lg:p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-2 lg:p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-2 lg:ml-4">
                    <p class="text-xs lg:text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-lg lg:text-2xl font-semibold text-gray-900">0</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow">
    <!-- Header -->
    <div class="px-4 lg:px-6 py-3 lg:py-4 border-b border-gray-200">
        <h2 class="text-base lg:text-lg font-semibold text-gray-900">Quick Actions</h2>
    </div>

    <!-- Quick Actions Grid -->
    <div class="p-4 lg:p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            
            <!-- Apply for Gate Pass -->
            <a href="#" class="group block p-4 lg:p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-blue-500 text-white group-hover:bg-blue-600 transition-colors">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <h3 class="text-sm lg:text-lg font-medium text-gray-900 group-hover:text-blue-700">Apply for Gate Pass</h3>
                        <p class="text-xs lg:text-sm text-gray-600">Request permission for short-term exit</p>
                    </div>
                </div>
            </a>

            <!-- Apply for Leave Pass -->
            <a href="#" class="group block p-4 lg:p-6 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg border border-purple-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-purple-500 text-white group-hover:bg-purple-600 transition-colors">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"></path>
                        </svg>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <h3 class="text-sm lg:text-lg font-medium text-gray-900 group-hover:text-purple-700">Apply for Leave Pass</h3>
                        <p class="text-xs lg:text-sm text-gray-600">Request permission for extended leave</p>
                    </div>
                </div>
            </a>

            <!-- View Pass History -->
            <a href="#" class="group block p-4 lg:p-6 bg-gradient-to-r from-green-50 to-green-100 rounded-lg border border-green-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-2 lg:p-3 rounded-full bg-green-500 text-white group-hover:bg-green-600 transition-colors">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div class="ml-3 lg:ml-4">
                        <h3 class="text-sm lg:text-lg font-medium text-gray-900 group-hover:text-green-700">View Pass History</h3>
                        <p class="text-xs lg:text-sm text-gray-600">Check your previous applications</p>
                    </div>
                </div>
            </a>

        </div>
    </div>
</div>

    <!-- Recent Activities & Current Status -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 lg:gap-6">
        <!-- Recent Activities -->
        <div class="xl:col-span-2 bg-white rounded-lg shadow">
            <div class="px-4 lg:px-6 py-3 lg:py-4 border-b border-gray-200">
                <h2 class="text-base lg:text-lg font-semibold text-gray-900">Recent Activities</h2>
            </div>
            <div class="p-4 lg:p-6">
                <div class="space-y-4">
                    <!-- Placeholder for no activities -->
                    <div class="text-center py-8">
                        <div class="mx-auto h-12 w-12 text-gray-400">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">No recent activities</p>
                        <p class="text-xs text-gray-400 mt-1">Your pass applications and updates will appear here</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Status -->
        <div class="xl:col-span-1 bg-white rounded-lg shadow">
            <div class="px-4 lg:px-6 py-3 lg:py-4 border-b border-gray-200">
                <h2 class="text-base lg:text-lg font-semibold text-gray-900">Current Status</h2>
            </div>
            <div class="p-4 lg:p-6">
                <!-- Student Information -->
                <div class="mb-6 border-b border-gray-200 pb-4">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Student Information</h3>
                    <div class="space-y-2 text-xs lg:text-sm">
                        @if(auth()->user()->student_id)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Student ID:</span>
                                <span class="font-medium">{{ auth()->user()->student_id }}</span>
                            </div>
                        @endif
                        @if(auth()->user()->hostel_room_no)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Room Number:</span>
                                <span class="font-medium">{{ auth()->user()->hostel_room_no }}</span>
                            </div>
                        @endif
                        @if(auth()->user()->course && auth()->user()->year)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Course:</span>
                                <span class="font-medium">{{ auth()->user()->course }} - {{ auth()->user()->year }}</span>
                            </div>
                        @endif
                        @if(auth()->user()->department)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Department:</span>
                                <span class="font-medium text-xs">{{ auth()->user()->department }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Hostel Status -->
                <div class="mb-6 border-b border-gray-200 pb-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Hostel Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                            In Hostel
                        </span>
                    </div>
                </div>

                <!-- Guardian Information -->
                @if(auth()->user()->guardian_name)
                <div class="mb-6 border-b border-gray-200 pb-4">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Emergency Contact</h3>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="space-y-1 text-xs lg:text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium">{{ auth()->user()->guardian_name }}</span>
                            </div>
                            @if(auth()->user()->guardian_relation)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Relation:</span>
                                    <span class="font-medium capitalize">{{ auth()->user()->guardian_relation }}</span>
                                </div>
                            @endif
                            @if(auth()->user()->guardian_contact_no)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Contact:</span>
                                    <span class="font-medium">{{ auth()->user()->guardian_contact_no }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Active Passes -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Active Passes</h3>
                    <div class="text-center py-4">
                        <p class="text-sm text-gray-500">No active passes</p>
                        <p class="text-xs text-gray-400 mt-1">Apply for a gate pass or leave pass to get started</p>
                    </div>
                </div>

                <!-- Weekend Gate Pass Eligibility -->
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Weekend Gate Pass</h3>
                            <div class="mt-1 text-sm text-blue-700">
                                <p>You're eligible for a standard weekend gate pass (4 hours max)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pass Guidelines -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-4 lg:px-6 py-3 lg:py-4 border-b border-gray-200">
            <h2 class="text-base lg:text-lg font-semibold text-gray-900">Pass Guidelines</h2>
        </div>
        <div class="p-4 lg:p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4 lg:gap-6">
                <!-- Gate Pass Guidelines -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 lg:p-6 rounded-lg border border-blue-200">
                    <h3 class="text-sm lg:text-base font-medium text-gray-900 mb-3 flex items-center">
                        <div class="w-5 h-5 lg:w-6 lg:h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                            <svg class="w-3 h-3 lg:w-4 lg:h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        Gate Pass Rules
                    </h3>
                    <ul class="space-y-2 text-xs lg:text-sm text-gray-600">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2 text-sm">✓</span>
                            <span><strong>Standard:</strong> Weekends only, max 4 hours, warden approval</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-orange-500 mr-2 text-sm">!</span>
                            <span><strong>Special:</strong> Weekdays/longer duration needs guardian + warden approval</span>
                        </li>
                    </ul>
                </div>

                <!-- Leave Pass Guidelines -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 lg:p-6 rounded-lg border border-purple-200">
                    <h3 class="text-sm lg:text-base font-medium text-gray-900 mb-3 flex items-center">
                        <div class="w-5 h-5 lg:w-6 lg:h-6 bg-purple-100 rounded-full flex items-center justify-center mr-2">
                            <svg class="w-3 h-3 lg:w-4 lg:h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"></path>
                            </svg>
                        </div>
                        Leave Pass Rules
                    </h3>
                    <ul class="space-y-2 text-xs lg:text-sm text-gray-600">
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2 font-bold">1</span>
                            <span><strong>Coordinator/HOD</strong> approval required first</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2 font-bold">2</span>
                            <span><strong>Warden</strong> approval required second</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2 font-bold">3</span>
                            <span><strong>Guardian</strong> consent required last</span>
                        </li>
                    </ul>
                </div>

                <!-- Additional Guidelines for larger screens -->
                <div class="hidden xl:block bg-gradient-to-br from-green-50 to-green-100 p-4 lg:p-6 rounded-lg border border-green-200">
                    <h3 class="text-sm lg:text-base font-medium text-gray-900 mb-3 flex items-center">
                        <div class="w-5 h-5 lg:w-6 lg:h-6 bg-green-100 rounded-full flex items-center justify-center mr-2">
                            <svg class="w-3 h-3 lg:w-4 lg:h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        General Guidelines
                    </h3>
                    <ul class="space-y-2 text-xs lg:text-sm text-gray-600">
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">⏰</span>
                            <span>Apply at least 24 hours in advance</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-500 mr-2">📋</span>
                            <span>Keep digital copies of all approvals</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-orange-500 mr-2">🔔</span>
                            <span>Check email for approval notifications</span>
                        </li>
                    </ul>
                </div>

                <!-- Emergency Guidelines for very large screens -->
                <div class="hidden 2xl:block bg-gradient-to-br from-red-50 to-red-100 p-4 lg:p-6 rounded-lg border border-red-200">
                    <h3 class="text-sm lg:text-base font-medium text-gray-900 mb-3 flex items-center">
                        <div class="w-5 h-5 lg:w-6 lg:h-6 bg-red-100 rounded-full flex items-center justify-center mr-2">
                            <svg class="w-3 h-3 lg:w-4 lg:h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        Emergency Procedures
                    </h3>
                    <ul class="space-y-2 text-xs lg:text-sm text-gray-600">
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2">🚨</span>
                            <span>Contact warden immediately for emergencies</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-orange-500 mr-2">📞</span>
                            <span>Emergency contact: +91-XXXX-XXXX</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-yellow-500 mr-2">⚡</span>
                            <span>Report back within 2 hours if delayed</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>