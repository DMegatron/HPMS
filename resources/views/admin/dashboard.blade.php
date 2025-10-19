@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-3 lg:py-6 px-3 lg:px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-16">
    <div class="space-y-4 lg:space-y-6 lg:space-y-8">
        
        <!-- Welcome Section -->
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl lg:rounded-3xl shadow-md lg:shadow-2xl p-3 lg:p-6 lg:p-8">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-32 translate-x-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-24 -translate-x-24"></div>
            
            <div class="relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white text-base lg:text-2xl lg:text-3xl font-bold">Hey, {{ auth()->user()->name }}!</p>
                        <h1 class="text-white/90 text-[10px] lg:text-sm">Here's your pass management hub</h1>
                    </div>
                    <div class="inline-flex items-center gap-1.5 lg:gap-2 bg-white/20 backdrop-blur-sm rounded-lg px-2 py-1 lg:px-3 lg:py-2 border border-white/30">
                        <span class="relative flex h-2 w-2 lg:h-2.5 lg:w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 lg:h-2.5 lg:w-2.5 bg-green-400"></span>
                        </span>
                        <p class="text-[10px] lg:text-xs font-bold text-white whitespace-nowrap">System Admin</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-2xl p-4 shadow-lg" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-xl bg-green-100">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-green-800 font-semibold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800 p-2 rounded-xl hover:bg-green-100 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 rounded-2xl p-4 shadow-lg" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-xl bg-red-100">
                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-red-800 font-semibold">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-600 hover:text-red-800 p-2 rounded-xl hover:bg-red-100 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-4 lg:grid-cols-4 gap-2 lg:gap-5">
            <!-- Total Students -->
            <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl lg:rounded-2xl shadow-md lg:shadow-lg p-2 lg:p-6 border-2 border-blue-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-blue-200/30 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative">
                    <div class="flex items-center gap-1.5 lg:gap-4">
                        <div class="p-1.5 lg:p-3 rounded-lg lg:rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg">
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM6 20c0-3.31 2.69-6 6-6s6 2.69 6 6H6z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[8px] lg:text-sm font-semibold text-blue-700 mb-0 lg:mb-1 leading-tight">Students</p>
                            <p class="text-sm lg:text-3xl font-bold text-gray-900 leading-tight">{{ $totalStudents }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl lg:rounded-2xl shadow-md lg:shadow-lg p-2 lg:p-6 border-2 border-amber-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-amber-200/30 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative">
                    <div class="flex items-center gap-1.5 lg:gap-4">
                        <div class="p-1.5 lg:p-3 rounded-lg lg:rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white shadow-lg">
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[8px] lg:text-sm font-semibold text-amber-700 mb-0 lg:mb-1 leading-tight">Pending</p>
                            <p class="text-sm lg:text-3xl font-bold text-gray-900 leading-tight">{{ $pendingGatePasses + $pendingLeavePasses }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Applications -->
            <div class="relative overflow-hidden bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl lg:rounded-2xl shadow-md lg:shadow-lg p-2 lg:p-6 border-2 border-green-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-green-200/30 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative">
                    <div class="flex items-center gap-1.5 lg:gap-4">
                        <div class="p-1.5 lg:p-3 rounded-lg lg:rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-lg">
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[8px] lg:text-sm font-semibold text-green-700 mb-0 lg:mb-1 leading-tight">Today</p>
                            <p class="text-sm lg:text-3xl font-bold text-gray-900 leading-tight">{{ $todayGatePasses + $todayLeavePasses }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Passes -->
            <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl lg:rounded-2xl shadow-md lg:shadow-lg p-2 lg:p-6 border-2 border-purple-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-purple-200/30 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative">
                    <div class="flex items-center gap-1.5 lg:gap-4">
                        <div class="p-1.5 lg:p-3 rounded-lg lg:rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 text-white shadow-lg">
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[8px] lg:text-sm font-semibold text-purple-700 mb-0 lg:mb-1 leading-tight">Active</p>
                            <p class="text-sm lg:text-3xl font-bold text-gray-900 leading-tight">{{ $activeGatePasses + $activeLeavePasses }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 lg:gap-8 min-h-[calc(100vh-500px)]" x-data="{ activeTab: 'gate' }">
            
            <!-- Mobile Tabs -->
            <div class="lg:hidden col-span-1 flex gap-2 mb-2">
                <button @click="activeTab = 'gate'" :class="activeTab === 'gate' ? 'bg-blue-500 text-white' : 'bg-white text-gray-600'" class="flex-1 py-3 px-4 rounded-xl font-bold transition-all duration-200 border-2" :style="activeTab === 'gate' ? 'border-color: rgb(59 130 246);' : 'border-color: rgb(229 231 235);'">
                    Gate Pass
                </button>
                <button @click="activeTab = 'leave'" :class="activeTab === 'leave' ? 'bg-purple-500 text-white' : 'bg-white text-gray-600'" class="flex-1 py-3 px-4 rounded-xl font-bold transition-all duration-200 border-2" :style="activeTab === 'leave' ? 'border-color: rgb(168 85 247);' : 'border-color: rgb(229 231 235);'">
                    Leave Pass
                </button>
            </div>

            <!-- Gate Pass Applications -->
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-md lg:shadow-2xl border border-gray-100 overflow-hidden flex flex-col min-h-[400px] lg:min-h-[600px]" x-show="activeTab === 'gate' || window.innerWidth >= 1024">
                <div class="px-4 lg:px-6 lg:px-8 py-3 lg:py-5 border-b border-gray-100">
                    <div class="flex items-center gap-2 lg:gap-3">
                        <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg lg:rounded-xl flex items-center justify-center lg:flex hidden">
                            <svg class="w-4 h-4 lg:w-5 lg:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-base lg:text-xl lg:text-2xl font-bold text-gray-900">Gate Pass</h2>
                        <span class="ml-auto px-2 lg:px-3 py-1 lg:py-1.5 rounded-lg lg:rounded-xl text-[10px] lg:text-xs font-bold bg-blue-100 text-blue-800 border-2 border-blue-200">{{ $recentGatePasses->count() }}</span>
                    </div>
                </div>
                <div class="p-3 lg:p-6 lg:p-8 flex-1 overflow-y-auto">
                    @if($recentGatePasses->count() > 0)
                        <div class="space-y-3 lg:space-y-4">
                            @foreach($recentGatePasses->take(5) as $gatePass)
                                <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl lg:rounded-2xl p-3 lg:p-4 border-2 border-blue-200 hover:shadow-lg transition-all duration-300">
                                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                                    <div class="relative">
                                        <div class="flex items-center justify-between mb-2 lg:mb-3">
                                            <div class="flex items-center gap-2 lg:gap-3">
                                                <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg lg:rounded-xl flex items-center justify-center text-white font-bold text-xs lg:text-sm">
                                                    {{ substr($gatePass->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-sm lg:text-base text-gray-900">{{ $gatePass->user->name }}</h4>
                                                    <p class="text-[10px] lg:text-xs text-gray-600">{{ $gatePass->user->student_id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <span class="px-2 lg:px-3 py-1 lg:py-1.5 text-[10px] lg:text-xs font-bold rounded-lg lg:rounded-xl
                                                @if($gatePass->status === 'pending') bg-gradient-to-r from-amber-400 to-yellow-400 text-white shadow
                                                @elseif($gatePass->status === 'approved') bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow
                                                @else bg-gradient-to-r from-red-500 to-rose-500 text-white shadow @endif">
                                                {{ ucfirst($gatePass->status) }}
                                            </span>
                                        </div>
                                        <div class="bg-white/60 backdrop-blur rounded-lg lg:rounded-xl p-2 lg:p-3 mb-2 lg:mb-3 space-y-1">
                                            <p class="text-xs lg:text-sm font-medium text-gray-900">
                                                <span class="text-gray-600">Date:</span> {{ $gatePass->from_datetime->format('M j, Y • h:i A') }}
                                            </p>
                                            @if($gatePass->purpose)
                                                <p class="text-xs lg:text-sm text-gray-700">
                                                    <span class="text-gray-600">Purpose:</span> {{ Str::limit($gatePass->purpose, 60) }}
                                                </p>
                                            @endif
                                        </div>
                                        @if($gatePass->status === 'pending')
                                            <div class="flex gap-2">
                                                <form action="{{ route('admin.gatepass.approve', $gatePass->id) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-3 lg:px-4 py-2 lg:py-2.5 rounded-lg lg:rounded-xl text-xs lg:text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                                        Approve
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.gatepass.reject', $gatePass->id) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white px-3 lg:px-4 py-2 lg:py-2.5 rounded-lg lg:rounded-xl text-xs lg:text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 lg:py-12">
                            <div class="w-12 h-12 lg:w-16 lg:h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 lg:mb-4">
                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="text-sm lg:text-base text-gray-700 font-bold">No gate pass applications</p>
                            <p class="text-xs lg:text-sm text-gray-500 mt-1">Applications will appear here</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Leave Pass Applications -->
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-md lg:shadow-2xl border border-gray-100 overflow-hidden flex flex-col min-h-[400px] lg:min-h-[600px]" x-show="activeTab === 'leave' || window.innerWidth >= 1024">
                <div class="px-4 lg:px-6 lg:px-8 py-3 lg:py-5 border-b border-gray-100">
                    <div class="flex items-center gap-2 lg:gap-3">
                        <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg lg:rounded-xl lg:flex items-center justify-center hidden">
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <!-- Calendar outline -->
                                <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <!-- Calendar rings -->
                                <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <!-- Paper-plane (leave) symbol centered over calendar -->
                                <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                            </svg>
                        </div>
                        <h2 class="text-base lg:text-xl lg:text-2xl font-bold text-gray-900">Leave Pass</h2>
                        <span class="ml-auto px-2 lg:px-3 py-1 lg:py-1.5 rounded-lg lg:rounded-xl text-[10px] lg:text-xs font-bold bg-purple-100 text-purple-800 border-2 border-purple-200">{{ $recentLeavePasses->count() }}</span>
                    </div>
                </div>
                <div class="p-3 lg:p-6 lg:p-8 flex-1 overflow-y-auto">
                    @if($recentLeavePasses->count() > 0)
                        <div class="space-y-3 lg:space-y-4">
                            @foreach($recentLeavePasses->take(5) as $leavePass)
                                <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl lg:rounded-2xl p-3 lg:p-4 border-2 border-purple-200 hover:shadow-lg transition-all duration-300">
                                    <div class="absolute top-0 right-0 w-24 h-24 bg-purple-200/30 rounded-full -translate-y-12 translate-x-12"></div>
                                    <div class="relative">
                                        <div class="flex items-center justify-between mb-2 lg:mb-3">
                                            <div class="flex items-center gap-2 lg:gap-3">
                                                <div class="w-8 h-8 lg:w-10 lg:h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg lg:rounded-xl flex items-center justify-center text-white font-bold text-xs lg:text-sm">
                                                    {{ substr($leavePass->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-900 text-sm lg:text-base">{{ $leavePass->user->name }}</h4>
                                                    <p class="text-[10px] lg:text-xs text-gray-600">{{ $leavePass->user->student_id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <span class="px-2 lg:px-3 py-1 lg:py-1.5 text-[10px] lg:text-xs font-bold rounded-lg lg:rounded-xl
                                                @if($leavePass->status === 'pending') bg-gradient-to-r from-amber-400 to-yellow-400 text-white shadow
                                                @elseif($leavePass->status === 'approved') bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow
                                                @else bg-gradient-to-r from-red-500 to-rose-500 text-white shadow @endif">
                                                {{ ucfirst($leavePass->status) }}
                                            </span>
                                        </div>
                                        <div class="bg-white/60 backdrop-blur rounded-lg lg:rounded-xl p-2 lg:p-3 mb-2 lg:mb-3 space-y-1">
                                            <p class="text-xs lg:text-sm font-medium text-gray-900">
                                                <span class="text-gray-600">Duration:</span> {{ $leavePass->from_date->format('M j') }} - {{ $leavePass->to_date->format('M j, Y') }}
                                            </p>
                                            @if($leavePass->purpose)
                                                <p class="text-xs lg:text-sm text-gray-700">
                                                    <span class="text-gray-600">Purpose:</span> {{ Str::limit($leavePass->purpose, 60) }}
                                                </p>
                                            @endif
                                            @if($leavePass->destination)
                                                <p class="text-xs lg:text-sm text-gray-700">
                                                    <span class="text-gray-600">Destination:</span> {{ Str::limit($leavePass->destination, 40) }}
                                                </p>
                                            @endif
                                        </div>
                                        @if($leavePass->status === 'pending')
                                            <div class="flex gap-2">
                                                <form action="{{ route('admin.leavepass.approve', $leavePass->id) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-3 lg:px-4 py-2 lg:py-2.5 rounded-lg lg:rounded-xl text-xs lg:text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                                        Approve
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.leavepass.reject', $leavePass->id) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white px-3 lg:px-4 py-2 lg:py-2.5 rounded-lg lg:rounded-xl text-xs lg:text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 lg:py-12">
                            <div class="w-12 h-12 lg:w-16 lg:h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 lg:mb-4">
                                <svg class="w-4 h-4 lg:w-6 lg:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <path d="M8 2v4M16 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.5 12.5l15-5-7 7 2.5 5-4.5-7z" fill="currentColor" stroke="none" opacity="0.95"/>
                                </svg>
                            </div>
                            <p class="text-sm lg:text-base text-gray-700 font-bold">No leave pass applications</p>
                            <p class="text-xs lg:text-sm text-gray-500 mt-1">Applications will appear here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-hide flash messages after 8 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('[x-data]');
        alerts.forEach(alert => {
            if (alert.__x && alert.__x.$data && alert.__x.$data.show !== undefined) {
                alert.__x.$data.show = false;
            }
        });
    }, 8000);
</script>
@endpush
@endsection
