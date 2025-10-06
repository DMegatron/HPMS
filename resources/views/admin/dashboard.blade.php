@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
    <div class="w-full px-4 py-8">
        <!-- Enhanced Header -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-1">Admin Dashboard</h1>
                        <p class="text-gray-600">Manage hostel pass applications and monitor student activities</p>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl px-4 py-3 border border-green-200">
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                                <div class="absolute inset-0 w-3 h-3 bg-green-400 rounded-full animate-ping"></div>
                            </div>
                            <div>
                                <span class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</span>
                                <div class="text-xs text-green-700 font-medium">Administrator • Online</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Flash Messages -->
        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-xl p-4 mb-6" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-2 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-green-800 font-semibold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-600 hover:text-green-800 p-1 rounded-lg hover:bg-green-100 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 rounded-xl p-4 mb-6" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-red-100 p-2 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-red-800 font-semibold">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-600 hover:text-red-800 p-1 rounded-lg hover:bg-red-100 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Enhanced Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Students -->
            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Total Students</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalStudents }}</p>
                        <div class="flex items-center mt-2">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                            <span class="text-xs text-gray-500 font-medium">Registered Users</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-4 rounded-2xl group-hover:from-blue-200 group-hover:to-blue-300 transition-colors">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Pending Approvals</p>
                        <p class="text-3xl font-bold text-orange-600 mt-1">{{ $pendingGatePasses + $pendingLeavePasses }}</p>
                        <div class="flex items-center mt-2 space-x-3">
                            <span class="text-xs text-gray-500 font-medium">{{ $pendingGatePasses }} Gate</span>
                            <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                            <span class="text-xs text-gray-500 font-medium">{{ $pendingLeavePasses }} Leave</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-orange-100 to-orange-200 p-4 rounded-2xl group-hover:from-orange-200 group-hover:to-orange-300 transition-colors">
                        <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Today's Applications -->
            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Today's Applications</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $todayGatePasses + $todayLeavePasses }}</p>
                        <div class="flex items-center mt-2 space-x-3">
                            <span class="text-xs text-gray-500 font-medium">{{ $todayGatePasses }} Gate</span>
                            <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                            <span class="text-xs text-gray-500 font-medium">{{ $todayLeavePasses }} Leave</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-green-100 to-green-200 p-4 rounded-2xl group-hover:from-green-200 group-hover:to-green-300 transition-colors">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Passes -->
            <div class="group bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Active Passes</p>
                        <p class="text-3xl font-bold text-purple-600 mt-1">{{ $activeGatePasses + $activeLeavePasses }}</p>
                        <div class="flex items-center mt-2 space-x-3">
                            <span class="text-xs text-gray-500 font-medium">{{ $activeGatePasses }} Gate</span>
                            <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                            <span class="text-xs text-gray-500 font-medium">{{ $activeLeavePasses }} Leave</span>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-100 to-purple-200 p-4 rounded-2xl group-hover:from-purple-200 group-hover:to-purple-300 transition-colors">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Gate Pass Applications -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        Recent Gate Pass Applications
                        <span class="ml-auto bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-full">{{ $recentGatePasses->count() }}</span>
                    </h3>
                </div>
                <div class="p-6">
                    @if($recentGatePasses->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentGatePasses->take(5) as $gatePass)
                                <div class="group border border-gray-200 rounded-xl p-4 hover:border-blue-300 hover:shadow-md transition-all duration-200 bg-gradient-to-r hover:from-blue-50 hover:to-transparent">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center">
                                                        <span class="text-blue-700 font-semibold text-sm">{{ substr($gatePass->user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-900">{{ $gatePass->user->name }}</h4>
                                                        <p class="text-xs text-gray-500">{{ $gatePass->user->student_id ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <span class="px-3 py-1 text-xs font-bold rounded-full
                                                    @if($gatePass->status === 'pending') bg-yellow-100 text-yellow-800 border border-yellow-200
                                                    @elseif($gatePass->status === 'approved') bg-green-100 text-green-800 border border-green-200
                                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                                    {{ ucfirst($gatePass->status) }}
                                                </span>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                                <p class="text-sm text-gray-700 font-medium mb-1">
                                                    <span class="text-gray-500">Date:</span> {{ $gatePass->from_datetime->format('M j, Y') }} at {{ $gatePass->from_datetime->format('H:i') }}
                                                </p>
                                                @if($gatePass->purpose)
                                                    <p class="text-sm text-gray-600">
                                                        <span class="text-gray-500">Purpose:</span> {{ Str::limit($gatePass->purpose, 40) }}
                                                    </p>
                                                @endif
                                            </div>
                                            @if($gatePass->status === 'pending')
                                                <div class="flex space-x-2">
                                                    <form action="{{ route('admin.gatepass.approve', $gatePass->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.gatepass.reject', $gatePass->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md">
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">No gate pass applications found</p>
                            <p class="text-gray-400 text-sm mt-1">Applications will appear here when students submit them</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Leave Pass Applications -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-violet-50 p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <div class="bg-purple-100 p-2 rounded-lg mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"/>
                            </svg>
                        </div>
                        Recent Leave Pass Applications
                        <span class="ml-auto bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-1 rounded-full">{{ $recentLeavePasses->count() }}</span>
                    </h3>
                </div>
                <div class="p-6">
                    @if($recentLeavePasses->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentLeavePasses->take(5) as $leavePass)
                                <div class="group border border-gray-200 rounded-xl p-4 hover:border-purple-300 hover:shadow-md transition-all duration-200 bg-gradient-to-r hover:from-purple-50 hover:to-transparent">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center">
                                                        <span class="text-purple-700 font-semibold text-sm">{{ substr($leavePass->user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-semibold text-gray-900">{{ $leavePass->user->name }}</h4>
                                                        <p class="text-xs text-gray-500">{{ $leavePass->user->student_id ?? 'N/A' }}</p>
                                                    </div>
                                                </div>
                                                <span class="px-3 py-1 text-xs font-bold rounded-full
                                                    @if($leavePass->status === 'pending') bg-yellow-100 text-yellow-800 border border-yellow-200
                                                    @elseif($leavePass->status === 'approved') bg-green-100 text-green-800 border border-green-200
                                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                                    {{ ucfirst($leavePass->status) }}
                                                </span>
                                            </div>
                                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                                <p class="text-sm text-gray-700 font-medium mb-1">
                                                    <span class="text-gray-500">Duration:</span> {{ $leavePass->from_date->format('M j') }} - {{ $leavePass->to_date->format('M j, Y') }}
                                                </p>
                                                @if($leavePass->purpose)
                                                    <p class="text-sm text-gray-600">
                                                        <span class="text-gray-500">Purpose:</span> {{ Str::limit($leavePass->purpose, 40) }}
                                                    </p>
                                                @endif
                                                @if($leavePass->destination)
                                                    <p class="text-sm text-gray-600">
                                                        <span class="text-gray-500">Destination:</span> {{ Str::limit($leavePass->destination, 30) }}
                                                    </p>
                                                @endif
                                            </div>
                                            @if($leavePass->status === 'pending')
                                                <div class="flex space-x-2">
                                                    <form action="{{ route('admin.leavepass.approve', $leavePass->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.leavepass.reject', $leavePass->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md">
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"/>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">No leave pass applications found</p>
                            <p class="text-gray-400 text-sm mt-1">Applications will appear here when students submit them</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enhanced Quick Actions -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 flex items-center">
                    <div class="bg-indigo-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    Quick Actions
                    <span class="ml-auto bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-1 rounded-full">3</span>
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="group border border-gray-200 rounded-xl p-4 hover:border-blue-300 hover:shadow-md transition-all duration-200 bg-gradient-to-br hover:from-blue-50 hover:to-blue-100">
                        <div class="flex items-center">
                            <div class="bg-blue-100 group-hover:bg-blue-200 p-3 rounded-xl mr-4 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h2m2 0h6a2 2 0 002-2V7a2 2 0 00-2-2h-6m2 0V3a2 2 0 00-2-2H9a2 2 0 00-2 2v2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 group-hover:text-blue-800 transition-colors">View All Applications</h4>
                                <p class="text-sm text-gray-600 group-hover:text-blue-600 transition-colors">Review all pending requests</p>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="group border border-gray-200 rounded-xl p-4 hover:border-green-300 hover:shadow-md transition-all duration-200 bg-gradient-to-br hover:from-green-50 hover:to-green-100">
                        <div class="flex items-center">
                            <div class="bg-green-100 group-hover:bg-green-200 p-3 rounded-xl mr-4 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 group-hover:text-green-800 transition-colors">Generate Reports</h4>
                                <p class="text-sm text-gray-600 group-hover:text-green-600 transition-colors">View analytics and reports</p>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="group border border-gray-200 rounded-xl p-4 hover:border-purple-300 hover:shadow-md transition-all duration-200 bg-gradient-to-br hover:from-purple-50 hover:to-purple-100">
                        <div class="flex items-center">
                            <div class="bg-purple-100 group-hover:bg-purple-200 p-3 rounded-xl mr-4 transition-colors">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 group-hover:text-purple-800 transition-colors">System Settings</h4>
                                <p class="text-sm text-gray-600 group-hover:text-purple-600 transition-colors">Configure system preferences</p>
                            </div>
                        </div>
                    </a>
            </div>
        </div>
    </div>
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
