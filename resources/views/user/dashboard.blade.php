<!-- Student Dashboard -->
<div class="w-full space-y-6 lg:space-y-8 pt-6 pb-8">
    <!-- Welcome Section -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 rounded-3xl shadow-2xl text-white p-5 lg:p-6">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-32 translate-x-32"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl translate-y-48 -translate-x-48"></div>
        
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold">Hey, {{ auth()->user()->name }}!</h1>
                        <p class="text-blue-100 mt-1 text-xs lg:text-sm">Here's your pass management hub</p>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col lg:flex-row gap-2 lg:gap-3 lg:flex-shrink-0">
                <!-- Hostel Status -->
                <div class="bg-white/20 backdrop-blur-xl rounded-xl px-3 py-2 border border-white/30 flex items-center gap-2">
                    <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-300 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
                    </span>
                    <div>
                        <p class="text-xs font-bold leading-tight whitespace-nowrap">In Campus</p>
                        <p class="text-[10px] text-blue-100 leading-tight whitespace-nowrap">Hostel Status</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 10000)" x-transition class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 10000)" x-transition class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-lg p-6 border-2 border-blue-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-20 h-20 bg-blue-200/30 rounded-full -translate-y-10 translate-x-10"></div>
            <div class="relative">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-blue-700 mb-1">Gate Passes</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $gatePassStats['total'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl shadow-lg p-6 border-2 border-purple-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-20 h-20 bg-purple-200/30 rounded-full -translate-y-10 translate-x-10"></div>
            <div class="relative">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 text-white shadow-lg">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <!-- Calendar outline -->
                            <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            <!-- Calendar rings -->
                            <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <!-- Paper-plane (leave) symbol centered over calendar -->
                            <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-purple-700 mb-1">Leave Passes</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $leavePassStats['total'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl shadow-lg p-6 border-2 border-green-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-20 h-20 bg-green-200/30 rounded-full -translate-y-10 translate-x-10"></div>
            <div class="relative">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-green-700 mb-1">Approved</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $gatePassStats['approved'] + $leavePassStats['approved'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 to-yellow-50 rounded-2xl shadow-lg p-6 border-2 border-amber-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-20 h-20 bg-amber-200/30 rounded-full -translate-y-10 translate-x-10"></div>
            <div class="relative">
                <div class="flex items-center gap-4">
                    <div class="p-3 rounded-2xl bg-gradient-to-br from-amber-500 to-yellow-600 text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-amber-700 mb-1">Pending</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $gatePassStats['pending'] + $leavePassStats['pending'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100">
        <!-- Header -->
        <div class="px-6 lg:px-8 py-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                    <span class="text-xl">⚡</span>
                </div>
                <h2 class="text-xl lg:text-2xl font-bold text-gray-900">Quick Actions</h2>
            </div>
        </div>

        <!-- Quick Actions Grid -->
        <div class="p-6 lg:p-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                
                <!-- Gate Pass QR -->
                @php
                    $latestGatePass = auth()->user()->gatePasses()->where('status', 'approved')->whereNotNull('qr_code')->latest()->first();
                @endphp
                @if($latestGatePass)
                    <a href="{{ route('qr.gatepass.show', $latestGatePass->id) }}" class="group relative overflow-hidden bg-gradient-to-br from-cyan-50 to-blue-50 rounded-2xl border-2 border-cyan-200 p-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-900 group-hover:text-cyan-600 transition-colors truncate">Gate Pass</h3>
                                <p class="text-xs text-gray-600 truncate">QR Code</p>
                            </div>
                        </div>
                    </a>
                @else
                    <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-slate-50 rounded-2xl border-2 border-gray-200 p-4 opacity-50">
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-gray-400 to-slate-500 text-white shadow-lg flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-500 truncate">Gate Pass</h3>
                                <p class="text-xs text-gray-400 truncate">No QR</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Leave Pass QR -->
                @php
                    $latestLeavePass = auth()->user()->leavePasses()->where('status', 'approved')->whereNotNull('qr_code')->latest()->first();
                @endphp
                @if($latestLeavePass)
                    <a href="{{ route('qr.leavepass.show', $latestLeavePass->id) }}" class="group relative overflow-hidden bg-gradient-to-br from-violet-50 to-purple-50 rounded-2xl border-2 border-violet-200 p-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-violet-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-900 group-hover:text-violet-600 transition-colors truncate">Leave Pass</h3>
                                <p class="text-xs text-gray-600 truncate">QR Code</p>
                            </div>
                        </div>
                    </a>
                @else
                    <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-slate-50 rounded-2xl border-2 border-gray-200 p-4 opacity-50">
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-gray-400 to-slate-500 text-white shadow-lg flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-500 truncate">Leave Pass</h3>
                                <p class="text-xs text-gray-400 truncate">No QR</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Apply for Gate Pass -->
                @if($hasOverlappingPass)
                    <div class="relative overflow-hidden bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl border-2 border-red-200 p-4 opacity-60 cursor-not-allowed">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-red-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-red-400 to-rose-500 text-white shadow-lg flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-red-600 truncate">Gate Pass</h3>
                                <p class="text-xs text-red-500 truncate">Blocked</p>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('gatePass') }}" class="group relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border-2 border-blue-200 p-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-200/30 rounded-full -translate-y-12 translate-x-12 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors truncate">Gate Pass</h3>
                                <p class="text-xs text-gray-600 truncate">Apply Now</p>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Apply for Leave Pass -->
                @if($hasBlockingLeavePass)
                    <div class="relative overflow-hidden bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl border-2 border-red-200 p-4 opacity-60 cursor-not-allowed">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-red-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-red-400 to-rose-500 text-white shadow-lg flex-shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-red-600 truncate">Leave Pass</h3>
                                <p class="text-xs text-red-500 truncate">Blocked</p>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('leavePass') }}" class="group relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border-2 border-purple-200 p-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-purple-200/30 rounded-full -translate-y-12 translate-x-12 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative flex items-center gap-3">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-bold text-gray-900 group-hover:text-purple-600 transition-colors truncate">Leave Pass</h3>
                                <p class="text-xs text-gray-600 truncate">Apply Now</p>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- View Pass History -->
                <a href="#" class="group relative overflow-hidden bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl border-2 border-green-200 p-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-200/30 rounded-full -translate-y-12 translate-x-12 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative flex items-center gap-3">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold text-gray-900 group-hover:text-green-600 transition-colors truncate">History</h3>
                            <p class="text-xs text-gray-600 truncate">View All</p>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </div>

    <!-- Recent Activities & Current Status -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-8">
        <!-- Recent Activities -->
        <div class="xl:col-span-2 bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100" x-data="{ activityPage: 1, activitiesPerPage: 4, get totalActivityPages() { return Math.ceil({{ $recentGatePasses->count() + $recentLeavePasses->count() }} / this.activitiesPerPage); }, updateActivityVisibility() { document.querySelectorAll('.activity-item').forEach((item, index) => { const start = (this.activityPage - 1) * this.activitiesPerPage; const end = start + this.activitiesPerPage; if (index >= start && index < end) { item.style.display = 'block'; } else { item.style.display = 'none'; } }); } }" x-init="updateActivityVisibility()">
            <div class="px-6 lg:px-8 py-5 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <span class="text-xl">📊</span>
                        </div>
                        <h2 class="text-xl lg:text-2xl font-bold text-gray-900">Recent Activities</h2>
                    </div>
                    
                    <!-- Pagination Controls -->
                    @if($recentGatePasses->count() + $recentLeavePasses->count() > 4)
                    <div class="flex items-center space-x-2">
                        <button @click="if(activityPage > 1) { activityPage--; updateActivityVisibility(); }" :disabled="activityPage === 1" :class="activityPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-indigo-100'" class="p-1.5 bg-white rounded-lg border-2 border-indigo-300 transition-colors">
                            <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <span class="text-xs font-semibold text-gray-700 min-w-[50px] text-center" x-text="activityPage + ' / ' + totalActivityPages"></span>
                        <button @click="if(activityPage < totalActivityPages) { activityPage++; updateActivityVisibility(); }" :disabled="activityPage === totalActivityPages" :class="activityPage === totalActivityPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-indigo-100'" class="p-1.5 bg-white rounded-lg border-2 border-indigo-300 transition-colors">
                            <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            <div class="p-6 lg:p-8 min-h-[700px]">
                <div class="space-y-4">
                    @if($recentGatePasses->count() > 0 || $recentLeavePasses->count() > 0)
                        <!-- Recent Gate Passes -->
                        @foreach($recentGatePasses as $pass)
                            <div class="activity-item group relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border-2 border-blue-200 p-5 hover:shadow-xl transition-all duration-300">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                                <div class="relative flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="text-base font-bold text-gray-900">Gate Pass</p>
                                            <div class="flex gap-2">
                                                <span class="px-3 py-1 text-xs font-bold rounded-full shadow-md
                                                    @if($pass->status === 'pending') bg-gradient-to-r from-amber-400 to-yellow-500 text-white
                                                    @elseif($pass->status === 'approved') bg-gradient-to-r from-green-400 to-emerald-500 text-white
                                                    @elseif($pass->status === 'rejected') bg-gradient-to-r from-red-400 to-rose-500 text-white
                                                    @else bg-gradient-to-r from-gray-400 to-gray-500 text-white @endif">
                                                    {{ ucfirst($pass->status) }}
                                                </span>
                                                @if($pass->is_expired)
                                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-gray-400 text-white shadow-md">
                                                        ⏱️ Expired
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-700 mb-2 leading-relaxed">{{ Str::limit($pass->purpose, 60) }}</p>
                                        <div class="flex items-center text-xs text-gray-600 mb-2">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="font-medium">{{ $pass->from_datetime->format('M d, h:i A') }} - {{ $pass->to_datetime->format('h:i A') }}</span>
                                        </div>
                                        @if($pass->actual_entry_time)
                                            <div class="flex items-center gap-1 text-xs text-green-600 font-medium mb-2">
                                                <span>✅</span>
                                                <span>Checked in: {{ $pass->actual_entry_time->format('M d, h:i A') }}</span>
                                            </div>
                                        @endif
                                        <div class="flex items-center justify-between">
                                            @if($pass->status === 'approved' && $pass->qr_code)
                                                <a href="{{ route('qr.gatepass.show', $pass->id) }}" class="inline-flex items-center gap-1 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                    </svg>
                                                    View QR
                                                </a>
                                            @endif
                                            <p class="text-xs text-gray-500 ml-auto">⏰ {{ $pass->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Recent Leave Passes -->
                        @foreach($recentLeavePasses as $pass)
                            <div class="activity-item group relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border-2 border-purple-200 p-5 hover:shadow-xl transition-all duration-300">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-purple-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                                <div class="relative flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg">
                                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                <!-- Calendar outline -->
                                                <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                                <!-- Calendar rings -->
                                                <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <!-- Paper-plane (leave) symbol centered over calendar -->
                                                <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="text-base font-bold text-gray-900">Leave Pass</p>
                                            <div class="flex gap-2">
                                                <span class="px-3 py-1 text-xs font-bold rounded-full shadow-md
                                                    @if($pass->status === 'pending') bg-gradient-to-r from-amber-400 to-yellow-500 text-white
                                                    @elseif($pass->status === 'approved') bg-gradient-to-r from-green-400 to-emerald-500 text-white
                                                    @elseif($pass->status === 'rejected') bg-gradient-to-r from-red-400 to-rose-500 text-white
                                                    @else bg-gradient-to-r from-gray-400 to-gray-500 text-white @endif">
                                                    {{ ucfirst($pass->status) }}
                                                </span>
                                                @if($pass->is_expired)
                                                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-gray-400 text-white shadow-md">
                                                        ⏱️ Expired
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-700 mb-2 leading-relaxed">{{ Str::limit($pass->purpose ?? 'Leave request', 60) }}</p>
                                        <div class="flex items-center text-xs text-gray-600 mb-2">
                                            <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2" fill="none"/>
                                                <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 10h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span class="font-medium">{{ $pass->from_date->format('M d, Y') }} → {{ $pass->to_date->format('M d, Y') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            @if($pass->status === 'approved' && $pass->qr_code)
                                                <a href="{{ route('qr.leavepass.show', $pass->id) }}" class="inline-flex items-center gap-1 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                    </svg>
                                                    View QR
                                                </a>
                                            @endif
                                            <p class="text-xs text-gray-500 ml-auto">⏰ {{ $pass->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Placeholder for no activities -->
                        <div class="text-center py-12">
                            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mb-4">
                                <span class="text-4xl">📋</span>
                            </div>
                            <p class="text-lg font-semibold text-gray-900 mb-2">No Recent Activities</p>
                            <p class="text-sm text-gray-500">Your pass applications will appear here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Current Status -->
        <div class="xl:col-span-1 bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                        <span class="text-xl">📍</span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Your Profile</h2>
                </div>
            </div>
            <div class="p-6">
                <!-- Active Passes -->
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-lg">🎯</span>
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Active Passes</h3>
                    </div>
                    
                    @if($activeGatePasses->count() > 0 || $activeLeavePasses->count() > 0)
                        <div class="space-y-3">
                            <!-- Active Gate Passes -->
                            @foreach($activeGatePasses as $pass)
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-4 border-2 border-blue-200 hover:shadow-xl transition-all duration-300 group">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1">
                                            <div class="flex items-center flex-wrap gap-2 mb-2">
                                                <h4 class="text-sm font-bold text-gray-900">Gate Pass</h4>
                                                <span class="px-2.5 py-1 text-xs font-bold bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl shadow">✓ Active</span>
                                            </div>
                                            <p class="text-xs font-medium text-gray-700 line-clamp-2 mb-2">{{ $pass->purpose }}</p>
                                            <div class="flex items-center gap-1 text-xs text-blue-600 font-medium mb-3">
                                                <span>{{ $pass->from_datetime->format('M d, h:i A') }} - {{ $pass->to_datetime->format('h:i A') }}</span>
                                            </div>
                                            @if($pass->qr_code)
                                                <a href="{{ route('qr.gatepass.show', $pass->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-blue-700 bg-white hover:bg-blue-50 border-2 border-blue-300 rounded-xl transition-all duration-200 hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                                                    <span>📱</span>
                                                    Show QR Code
                                                </a>
                                            @endif
                                        </div>
                                        @if($pass->pass_type === 'special')
                                            <span class="px-2.5 py-1.5 text-xs font-bold bg-gradient-to-r from-amber-400 to-orange-400 text-white rounded-xl shadow whitespace-nowrap">⭐ Extended</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            <!-- Active Leave Passes -->
                            @foreach($activeLeavePasses as $pass)
                                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-4 border-2 border-purple-200 hover:shadow-xl transition-all duration-300 group">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1">
                                            <div class="flex items-center flex-wrap gap-2 mb-2">
                                                <h4 class="text-sm font-bold text-gray-900">Leave Pass</h4>
                                                <span class="px-2.5 py-1 text-xs font-bold bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl shadow">✓ Active</span>
                                            </div>
                                            <p class="text-xs font-medium text-gray-700 line-clamp-2 mb-2">{{ $pass->purpose ?? 'Extended leave' }}</p>
                                            <div class="flex items-center gap-1 text-xs text-purple-600 font-medium mb-3">
                                                <span>{{ $pass->from_date->format('M d, Y') }} - {{ $pass->to_date->format('M d, Y') }}</span>
                                            </div>
                                            @if($pass->qr_code)
                                                <a href="{{ route('qr.leavepass.show', $pass->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-purple-700 bg-white hover:bg-purple-50 border-2 border-purple-300 rounded-xl transition-all duration-200 hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                                                    <span>📱</span>
                                                    Show QR Code
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl border-2 border-dashed border-gray-300">
                            <span class="text-4xl mb-2 block">📭</span>
                            <p class="text-sm font-bold text-gray-700">No active passes</p>
                            <p class="text-xs text-gray-500 mt-1">Approved passes will show up here</p>
                        </div>
                    @endif
                </div>

                <!-- Gate Pass Eligibility Status -->
                @if($hasOverlappingPass)
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl p-4 border-2 border-red-200 mb-4">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center">
                                <span class="text-xl">🚫</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-red-900 mb-1">Gate Pass Blocked</h3>
                                <p class="text-xs text-red-700 font-medium mb-2">Wait for your current pass to expire before applying for another</p>
                                @if($overlappingPasses->first())
                                    <div class="bg-white/60 backdrop-blur rounded-xl p-2 text-xs">
                                        <span class="text-red-600 font-medium">⏰ Expires: </span>
                                        <span class="font-bold text-red-900">{{ $overlappingPasses->first()->to_datetime->format('M d, h:i A') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-4 border-2 border-green-200 mb-4">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                <span class="text-xl">✅</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-green-900 mb-1">Gate Pass Available</h3>
                                <p class="text-xs text-green-700 font-medium mb-2">You can apply for a gate pass now</p>
                                <div class="bg-white/60 backdrop-blur rounded-xl p-2 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-green-700">🕐</span>
                                        <span class="text-green-800"><span class="font-bold">Weekend ≤4hrs:</span> Warden only</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-green-700">📅</span>
                                        <span class="text-green-800"><span class="font-bold">Weekend >4hrs/Weekdays:</span> Guardian + Warden</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Leave Pass Eligibility Status -->
                @if($hasBlockingLeavePass)
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-2xl p-4 border-2 border-red-200">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center">
                                <span class="text-xl">🚫</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-red-900 mb-1">Leave Pass Blocked</h3>
                                @if($hasPendingLeavePass)
                                    <p class="text-xs text-red-700 font-medium mb-2">You have a pending leave pass request</p>
                                    <div class="bg-white/60 backdrop-blur rounded-xl p-2 text-xs">
                                        <span class="text-red-600 font-medium">⏳ Status: </span>
                                        <span class="font-bold text-red-900">Waiting for approval</span>
                                    </div>
                                @elseif($hasActiveLeavePass)
                                    <p class="text-xs text-red-700 font-medium mb-2">You have an active leave pass</p>
                                    <div class="bg-white/60 backdrop-blur rounded-xl p-2 text-xs">
                                        <span class="text-red-600 font-medium">⏰ Ends: </span>
                                        <span class="font-bold text-red-900">{{ $hasActiveLeavePass->to_date->format('M d, Y') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-4 border-2 border-green-200">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                <span class="text-xl">✅</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-bold text-green-900 mb-1">Leave Pass Available</h3>
                                <p class="text-xs text-green-700 font-medium mb-2">You can apply for a leave pass now</p>
                                <div class="bg-white/60 backdrop-blur rounded-xl p-2 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-green-700">📋</span>
                                        <span class="text-green-800">Multi-day absence</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-green-700">✓</span>
                                        <span class="text-green-800">3-level approval needed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pass Guidelines -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-100">
        <div class="px-6 py-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <span class="text-xl">📖</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Pass Guidelines</h2>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
                <!-- Gate Pass Guidelines -->
                <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-2xl border-2 border-blue-200 hover:shadow-xl transition-all duration-300 group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-200/30 rounded-full -mr-12 -mt-12"></div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl">🎫</span>
                            <h3 class="text-base font-bold text-gray-900">Gate Pass Rules</h3>
                        </div>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-green-500 font-bold flex-shrink-0">✓</span>
                                <span class="text-gray-700"><span class="font-bold text-green-700">Weekend ≤4hrs:</span> Warden only</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-amber-500 font-bold flex-shrink-0">!</span>
                                <span class="text-gray-700"><span class="font-bold text-amber-700">Weekend >4hrs:</span> Guardian + Warden</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-red-500 font-bold flex-shrink-0">⚠</span>
                                <span class="text-gray-700"><span class="font-bold text-red-700">Weekdays:</span> Guardian + Warden</span>
                            </li>
                            <li class="flex items-start gap-2 bg-blue-100/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-blue-600 font-bold flex-shrink-0">ℹ</span>
                                <span class="text-gray-700">Auto-expires after entry time</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Leave Pass Guidelines -->
                <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-2xl border-2 border-purple-200 hover:shadow-xl transition-all duration-300 group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-purple-200/30 rounded-full -mr-12 -mt-12"></div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl">📅</span>
                            <h3 class="text-base font-bold text-gray-900">Leave Pass Rules</h3>
                        </div>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-purple-600 font-bold flex-shrink-0">1️⃣</span>
                                <span class="text-gray-700"><span class="font-bold text-purple-700">Coordinator/HOD</span> first</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-purple-600 font-bold flex-shrink-0">2️⃣</span>
                                <span class="text-gray-700"><span class="font-bold text-purple-700">Warden</span> second</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-purple-600 font-bold flex-shrink-0">3️⃣</span>
                                <span class="text-gray-700"><span class="font-bold text-purple-700">Guardian</span> last</span>
                            </li>
                            <li class="flex items-start gap-2 bg-purple-100/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-purple-600 font-bold flex-shrink-0">ℹ</span>
                                <span class="text-gray-700">Auto-expires after return date</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Additional Guidelines for larger screens -->
                <div class="hidden xl:block relative overflow-hidden bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border-2 border-green-200 hover:shadow-xl transition-all duration-300 group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-200/30 rounded-full -mr-12 -mt-12"></div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl">💡</span>
                            <h3 class="text-base font-bold text-gray-900">Pro Tips</h3>
                        </div>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-green-600 font-bold flex-shrink-0">⏰</span>
                                <span class="text-gray-700">Apply 24hrs in advance</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-green-600 font-bold flex-shrink-0">📋</span>
                                <span class="text-gray-700">Save approval screenshots</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-green-600 font-bold flex-shrink-0">🔔</span>
                                <span class="text-gray-700">Check email for updates</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Emergency Guidelines for very large screens -->
                <div class="hidden 2xl:block relative overflow-hidden bg-gradient-to-br from-red-50 to-rose-50 p-6 rounded-2xl border-2 border-red-200 hover:shadow-xl transition-all duration-300 group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-red-200/30 rounded-full -mr-12 -mt-12"></div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl">🚨</span>
                            <h3 class="text-base font-bold text-gray-900">Emergencies</h3>
                        </div>
                        <ul class="space-y-3 text-sm">
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-red-600 font-bold flex-shrink-0">☎️</span>
                                <span class="text-gray-700">Contact warden ASAP</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-red-600 font-bold flex-shrink-0">📞</span>
                                <span class="text-gray-700 text-xs">Emergency: +91-XXXX-XXXX</span>
                            </li>
                            <li class="flex items-start gap-2 bg-white/60 backdrop-blur rounded-xl p-2.5">
                                <span class="text-red-600 font-bold flex-shrink-0">⚡</span>
                                <span class="text-gray-700">Report if delayed 2+ hrs</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>