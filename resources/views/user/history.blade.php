@extends('layouts.app')

@section('content')
<div class="min-h-screen w-full" x-data="{ activeTab: 'gate' }">
    <div class="w-full px-3 lg:px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-16">
        <!-- History Content -->
        <div class="min-h-screen py-4 lg:py-6">
            <!-- Header Section -->
            <div class="mb-4 lg:mb-6">
                <div class="bg-white/80 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-md lg:shadow-2xl p-3 lg:p-5 lg:p-6 border-2 border-indigo-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-lg lg:text-2xl lg:text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                Pass History
                            </h1>
                            <p class="text-xs lg:text-sm text-gray-600 mt-1">View all your gate passes and leave passes</p>
                        </div>
                        <div class="flex items-center space-x-1 lg:space-x-2 px-2 lg:px-4 py-1 lg:py-2 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg lg:rounded-xl border-2 border-indigo-200">
                            <svg class="w-4 h-4 lg:w-5 lg:h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="text-xs lg:text-sm font-semibold text-gray-700">{{ $gatePasses->count() + $leavePasses->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs - Mobile Only -->
            <div class="lg:hidden mb-4">
                <div class="flex gap-3">
                    <button @click="activeTab = 'gate'" :class="activeTab === 'gate' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-500'" class="flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all">
                        Gate Pass
                    </button>
                    <button @click="activeTab = 'leave'" :class="activeTab === 'leave' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-500'" class="flex-1 py-3 px-4 rounded-xl font-semibold text-sm transition-all">
                        Leave Pass
                    </button>
                </div>
            </div>

        <!-- History Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 lg:gap-8">
            <!-- Gate Passes Section -->
            <div x-show="activeTab === 'gate' || window.innerWidth >= 1024" class="bg-white/80 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-2xl border-2 border-blue-100 overflow-hidden flex flex-col" x-data="{ gatePassPage: 1, gatePassesPerPage: 3, get totalGatePages() { return Math.ceil({{ $gatePasses->count() }} / this.gatePassesPerPage); }, get paginatedGatePasses() { const start = (this.gatePassPage - 1) * this.gatePassesPerPage; const end = start + this.gatePassesPerPage; return Array.from(document.querySelectorAll('.gate-pass-item')).slice(start, end); }, updateGateVisibility() { document.querySelectorAll('.gate-pass-item').forEach((item, index) => { const start = (this.gatePassPage - 1) * this.gatePassesPerPage; const end = start + this.gatePassesPerPage; if (index >= start && index < end) { item.style.display = 'block'; } else { item.style.display = 'none'; } }); } }" x-init="updateGateVisibility()" @gate-page-changed.window="updateGateVisibility()">
                <!-- Mobile Title -->
                <div class="lg:hidden bg-white px-4 py-3 border-b-2 border-blue-100">
                    <h2 class="text-base font-bold text-gray-800">Gate Pass</h2>
                </div>

                <!-- Desktop Header -->
                <div class="hidden lg:block bg-gradient-to-br from-blue-50 to-indigo-50 px-3 lg:px-5 lg:px-6 py-3 lg:py-4 border-b-2 border-blue-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 lg:space-x-3">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg lg:rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm lg:text-lg font-bold text-gray-800">Gate Passes</h2>
                                <p class="text-[10px] lg:text-xs text-gray-600">{{ $gatePasses->count() }} total</p>
                            </div>
                        </div>
                        
                        <!-- Pagination Controls -->
                        @if($gatePasses->count() > 3)
                        <div class="flex items-center space-x-1 lg:space-x-2">
                            <button @click="if(gatePassPage > 1) { gatePassPage--; updateGateVisibility(); }" :disabled="gatePassPage === 1" :class="gatePassPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-blue-200'" class="p-1 lg:p-1.5 bg-white rounded-lg border-2 border-blue-300 transition-colors">
                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <span class="text-[10px] lg:text-xs font-semibold text-gray-700 min-w-[40px] lg:min-w-[50px] text-center" x-text="gatePassPage + ' / ' + totalGatePages"></span>
                            <button @click="if(gatePassPage < totalGatePages) { gatePassPage++; updateGateVisibility(); }" :disabled="gatePassPage === totalGatePages" :class="gatePassPage === totalGatePages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-blue-200'" class="p-1 lg:p-1.5 bg-white rounded-lg border-2 border-blue-300 transition-colors">
                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="flex-1 p-3 lg:p-4 space-y-3 lg:space-y-4 min-h-[780px]">
                    @forelse($gatePasses as $pass)
                        <div class="gate-pass-item bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl lg:rounded-2xl p-3 lg:p-4 border-2 border-blue-200 hover:shadow-lg transition-all duration-300">
                            <!-- Pass Header -->
                            <div class="flex items-start justify-between mb-2 lg:mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-1 lg:space-x-2 mb-1 lg:mb-2">
                                        <span class="px-2 lg:px-3 py-0.5 lg:py-1 text-[10px] lg:text-xs font-bold rounded-lg
                                            @if($pass->status === 'approved') bg-gradient-to-r from-green-500 to-emerald-600 text-white
                                            @elseif($pass->status === 'pending') bg-gradient-to-r from-amber-500 to-orange-600 text-white
                                            @elseif($pass->status === 'rejected') bg-gradient-to-r from-red-500 to-rose-600 text-white
                                            @else bg-gradient-to-r from-gray-500 to-slate-600 text-white
                                            @endif">
                                            {{ ucfirst($pass->status) }}
                                        </span>
                                        <span class="px-1.5 lg:px-2 py-0.5 lg:py-1 text-[10px] lg:text-xs font-semibold rounded-lg bg-blue-200 text-blue-800">
                                            {{ ucfirst($pass->pass_type) }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] lg:text-xs text-gray-500">{{ $pass->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                @if($pass->status === 'approved' && $pass->qr_code && !$pass->is_expired)
                                    <a href="{{ route('qr.gatepass.show', ['id' => $pass->id, 'from' => 'history']) }}" class="flex items-center gap-1 px-2 lg:px-3 py-1 lg:py-1.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-[10px] lg:text-xs font-bold rounded-lg hover:shadow-lg transition-all duration-200">
                                        <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
                                        </svg>
                                        QR
                                    </a>
                                @endif
                            </div>

                            <!-- Pass Details -->
                            <div class="space-y-1.5 lg:space-y-2">
                                <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                    <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Purpose</p>
                                    <p class="text-[10px] lg:text-xs text-gray-800 line-clamp-2">{{ $pass->purpose }}</p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-1.5 lg:gap-2">
                                    <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Exit</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ \Carbon\Carbon::parse($pass->from_datetime)->format('M d, h:i A') }}</p>
                                    </div>
                                    <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Entry</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ \Carbon\Carbon::parse($pass->to_datetime)->format('M d, h:i A') }}</p>
                                    </div>
                                </div>

                                @if($pass->pass_type === 'special' && $pass->guardian_contact)
                                    <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Guardian Contact</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ $pass->guardian_contact }}</p>
                                    </div>
                                @endif

                                @if($pass->warden_remarks)
                                    <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Warden Remarks</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ $pass->warden_remarks }}</p>
                                    </div>
                                @endif

                                @if($pass->guardian_remarks)
                                    <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Guardian Remarks</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ $pass->guardian_remarks }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">No gate passes yet</p>
                            <p class="text-xs text-gray-400 mt-1">Your gate pass applications will appear here</p>
                            <a href="{{ route('gatePass') }}" class="mt-4 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-sm font-bold rounded-lg hover:shadow-lg transition-all duration-200">
                                Apply for Gate Pass
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Leave Passes Section -->
                        <!-- Leave Passes Section -->
            <div x-show="activeTab === 'leave' || window.innerWidth >= 1024" class="bg-white/80 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-2xl border-2 border-purple-100 overflow-hidden flex flex-col" x-data="{ leavePassPage: 1, leavePassesPerPage: 3, get totalLeavePages() { return Math.ceil({{ $leavePasses->count() }} / this.leavePassesPerPage); }, get paginatedLeavePasses() { const start = (this.leavePassPage - 1) * this.leavePassesPerPage; const end = start + this.leavePassesPerPage; return Array.from(document.querySelectorAll('.leave-pass-item')).slice(start, end); }, updateLeaveVisibility() { document.querySelectorAll('.leave-pass-item').forEach((item, index) => { const start = (this.leavePassPage - 1) * this.leavePassesPerPage; const end = start + this.leavePassesPerPage; if (index >= start && index < end) { item.style.display = 'block'; } else { item.style.display = 'none'; } }); } }" x-init="updateLeaveVisibility()" @leave-page-changed.window="updateLeaveVisibility()">
                <!-- Mobile Title -->
                <div class="lg:hidden bg-white px-4 py-3 border-b-2 border-purple-100">
                    <h2 class="text-base font-bold text-gray-800">Leave Pass</h2>
                </div>

                <!-- Desktop Header -->
                <div class="hidden lg:block bg-gradient-to-br from-purple-50 to-pink-50 px-3 lg:px-5 lg:px-6 py-3 lg:py-4 border-b-2 border-purple-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 lg:space-x-3">
                            <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg lg:rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 lg:w-5 lg:h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm lg:text-lg font-bold text-gray-800">Leave Passes</h2>
                                <p class="text-[10px] lg:text-xs text-gray-600">{{ $leavePasses->count() }} total</p>
                            </div>
                        </div>
                        
                        <!-- Pagination Controls -->
                        @if($leavePasses->count() > 3)
                        <div class="flex items-center space-x-1 lg:space-x-2">
                            <button @click="if(leavePassPage > 1) { leavePassPage--; updateLeaveVisibility(); }" :disabled="leavePassPage === 1" :class="leavePassPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-purple-200'" class="p-1 lg:p-1.5 bg-white rounded-lg border-2 border-purple-300 transition-colors">
                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <span class="text-[10px] lg:text-xs font-semibold text-gray-700 min-w-[40px] lg:min-w-[50px] text-center" x-text="leavePassPage + ' / ' + totalLeavePages"></span>
                            <button @click="if(leavePassPage < totalLeavePages) { leavePassPage++; updateLeaveVisibility(); }" :disabled="leavePassPage === totalLeavePages" :class="leavePassPage === totalLeavePages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-purple-200'" class="p-1 lg:p-1.5 bg-white rounded-lg border-2 border-purple-300 transition-colors">
                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="flex-1 p-3 lg:p-4 space-y-3 lg:space-y-4 min-h-[780px]">
                    @forelse($leavePasses as $pass)
                        <div class="leave-pass-item bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl lg:rounded-2xl p-3 lg:p-4 border-2 border-purple-200 hover:shadow-lg transition-all duration-300">
                            <!-- Pass Header -->
                            <div class="flex items-start justify-between mb-2 lg:mb-3">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-1 lg:space-x-2 mb-1 lg:mb-2">
                                        <span class="px-2 lg:px-3 py-0.5 lg:py-1 text-[10px] lg:text-xs font-bold rounded-lg
                                            @if($pass->status === 'approved') bg-gradient-to-r from-green-500 to-emerald-600 text-white
                                            @elseif($pass->status === 'pending') bg-gradient-to-r from-amber-500 to-orange-600 text-white
                                            @elseif($pass->status === 'rejected') bg-gradient-to-r from-red-500 to-rose-600 text-white
                                            @else bg-gradient-to-r from-gray-500 to-slate-600 text-white
                                            @endif">
                                            {{ ucfirst($pass->status) }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] lg:text-xs text-gray-500">{{ $pass->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                @if($pass->status === 'approved' && $pass->qr_code && !$pass->is_expired)
                                    <a href="{{ route('qr.leavepass.show', ['id' => $pass->id, 'from' => 'history']) }}" class="flex items-center gap-1 px-2 lg:px-3 py-1 lg:py-1.5 bg-gradient-to-r from-purple-500 to-pink-600 text-white text-[10px] lg:text-xs font-bold rounded-lg hover:shadow-lg transition-all duration-200">
                                        <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
                                        </svg>
                                        QR
                                    </a>
                                @endif
                            </div>

                            <!-- Pass Details -->
                            <div class="space-y-1.5 lg:space-y-2">
                                <!-- Destination & Purpose on same line -->
                                <div class="bg-white/60 rounded-lg p-2 lg:p-2.5 grid grid-cols-2 gap-2 lg:gap-3">
                                    <div>
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Destination</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800 line-clamp-1">{{ $pass->destination }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Purpose</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800 line-clamp-1">{{ $pass->purpose }}</p>
                                    </div>
                                </div>
                                
                                <!-- From Date & To Date on same line -->
                                <div class="bg-white/60 rounded-lg p-2 lg:p-2.5 grid grid-cols-2 gap-2 lg:gap-3">
                                    <div>
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">From</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ \Carbon\Carbon::parse($pass->from_date)->format('M d, Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">To</p>
                                        <p class="text-[10px] lg:text-xs text-gray-800">{{ \Carbon\Carbon::parse($pass->to_date)->format('M d, Y') }}</p>
                                    </div>
                                </div>

                                <!-- Guardian Contact (full width) -->
                                <div class="bg-white/60 rounded-lg p-2 lg:p-2.5">
                                    <p class="text-[9px] lg:text-[10px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Guardian Contact</p>
                                    <p class="text-[10px] lg:text-xs text-gray-800">{{ $pass->guardian_contact }}</p>
                                </div>

                                <!-- Approval Status -->
                                <div class="grid grid-cols-3 gap-1 lg:gap-2">
                                    <div class="bg-white/60 rounded-lg p-1.5 lg:p-2 text-center">
                                        <p class="text-[8px] lg:text-[9px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Coordinator</p>
                                        <div class="flex items-center justify-center">
                                            @if($pass->coordinator_approved)
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                            @else
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="bg-white/60 rounded-lg p-1.5 lg:p-2 text-center">
                                        <p class="text-[8px] lg:text-[9px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Warden</p>
                                        <div class="flex items-center justify-center">
                                            @if($pass->warden_approved)
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                            @else
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="bg-white/60 rounded-lg p-1.5 lg:p-2 text-center">
                                        <p class="text-[8px] lg:text-[9px] font-semibold text-gray-500 uppercase mb-0.5 lg:mb-1">Guardian</p>
                                        <div class="flex items-center justify-center">
                                            @if($pass->guardian_approved)
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                            @else
                                                <svg class="w-3 h-3 lg:w-4 lg:h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-8 lg:py-12 text-center">
                            <div class="w-12 h-12 lg:w-16 lg:h-16 bg-purple-100 rounded-full flex items-center justify-center mb-3 lg:mb-4">
                                <svg class="w-4 h-4 lg:w-6 lg:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                </svg>
                            </div>
                            <p class="text-sm lg:text-base text-gray-500 font-medium">No leave passes yet</p>
                            <p class="text-[10px] lg:text-xs text-gray-400 mt-1">Your leave pass applications will appear here</p>
                            <a href="{{ route('leavePass') }}" class="mt-3 lg:mt-4 px-3 lg:px-4 py-1.5 lg:py-2 bg-gradient-to-r from-purple-500 to-pink-600 text-white text-xs lg:text-sm font-bold rounded-lg hover:shadow-lg transition-all duration-200">
                                Apply for Leave Pass
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
