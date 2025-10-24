@extends('layouts.app')

@section('title', 'Leave Pass QR Code')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-rose-50 py-8 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/20 p-8 mb-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-pink-500 rounded-2xl blur-lg opacity-60 animate-pulse"></div>
                        <div class="relative bg-gradient-to-br from-purple-500 to-pink-600 p-4 rounded-2xl shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Your Leave Pass</h1>
                        <p class="text-gray-600 text-sm mt-1">Extended absence authorization</p>
                    </div>
                </div>
                <a href="{{ request()->get('from') === 'history' ? route('history') : route('dashboard') }}" class="group flex items-center gap-2 bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-700 px-6 py-3 rounded-xl transition-all duration-300 shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- QR Code Display -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 p-8">
                <div class="text-center">
                    @if($leavePass->is_expired)
                        <!-- Expired Pass Message -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full mb-6">
                            <span class="relative flex h-3 w-3">
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-gray-500"></span>
                            </span>
                            <span class="text-sm font-medium text-gray-700">Pass Expired</span>
                        </div>
                        
                        <div class="relative inline-block mb-6">
                            <div class="relative bg-gradient-to-br from-gray-100 to-gray-200 p-6 rounded-3xl shadow-xl border-4 border-gray-400">
                                <div class="w-64 h-64 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-32 h-32 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-gray-600 font-semibold">QR Code Not Available</p>
                                        <p class="text-sm text-gray-500 mt-2">This pass has expired</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Active Pass QR Code -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-6">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-purple-500"></span>
                            </span>
                            <span class="text-sm font-medium text-purple-900">Ready to Scan</span>
                        </div>
                        
                        <div class="relative inline-block mb-6">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-pink-400 rounded-3xl blur-2xl opacity-30 animate-pulse"></div>
                            <div class="relative bg-gradient-to-br from-white to-purple-50 p-6 rounded-3xl shadow-xl border-4 border-purple-500">
                                <div class="w-64 h-64 flex items-center justify-center">
                                    {!! $leavePass->getQrCodeSvg() !!}
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="space-y-3 mb-6">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Pass ID</p>
                        <p class="font-mono font-bold text-lg text-gray-800">{{ $leavePass->qr_code }}</p>
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="px-4 py-2 text-xs font-bold rounded-full bg-gradient-to-r from-purple-400 to-pink-500 text-white shadow-md">
                                Leave Pass
                            </span>
                            <span class="px-4 py-2 text-xs font-bold rounded-full bg-gradient-to-r from-green-400 to-emerald-500 text-white shadow-md">
                                ✓ Approved
                            </span>
                            @if($leavePass->is_expired)
                                <span class="px-4 py-2 text-xs font-bold rounded-full bg-gradient-to-r from-gray-400 to-gray-500 text-white shadow-md">
                                    ⏱️ Expired
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="mt-8 bg-gradient-to-r from-purple-50 to-pink-50 border-2 border-purple-200 rounded-2xl p-5 shadow-md">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center">
                                <span class="text-xl">ℹ️</span>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-purple-900 mb-2">Multi-Day Leave</h4>
                            <p class="text-xs text-purple-800 leading-relaxed">This is an extended leave pass. Keep this QR code accessible throughout your leave period for verification.</p>
                        </div>
                    </div>
                </div>

                <!-- Download Button -->
                @if(!$leavePass->is_expired)
                    <div class="mt-8">
                        <a href="{{ route('qr.leavepass.download', $leavePass->id) }}" 
                           class="group w-full bg-gradient-to-r from-purple-500 via-pink-500 to-rose-500 hover:from-purple-600 hover:via-pink-600 hover:to-rose-600 text-white px-6 py-4 rounded-2xl font-bold transition-all duration-300 transform hover:scale-105 hover:shadow-2xl flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Download QR Code
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pass Details -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Leave Details</h2>
                </div>
                
                <div class="space-y-4">
                    <!-- Student Info -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-5 border-2 border-purple-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">👤</span>
                            <h3 class="text-sm font-bold text-purple-900 uppercase tracking-wide">Student Info</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Name</span>
                                <span class="font-bold text-gray-900">{{ $leavePass->user->name }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Student ID</span>
                                <span class="font-mono font-bold text-purple-600">{{ $leavePass->user->student_id ?? 'N/A' }}</span>
                            </div>
                            @if($leavePass->user->hostel_room_no)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 font-medium">Room</span>
                                    <span class="font-bold text-gray-900">{{ $leavePass->user->hostel_room_no }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Leave Period -->
                    <div class="bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl p-5 border-2 border-pink-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">📅</span>
                            <h3 class="text-sm font-bold text-pink-900 uppercase tracking-wide">Leave Period</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">From</span>
                                <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($leavePass->from_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Until</span>
                                <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($leavePass->to_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Duration</span>
                                <span class="font-bold text-pink-600">
                                    {{ \Carbon\Carbon::parse($leavePass->from_date)->diffInDays(\Carbon\Carbon::parse($leavePass->to_date)) + 1 }} 
                                    {{ \Carbon\Carbon::parse($leavePass->from_date)->diffInDays(\Carbon\Carbon::parse($leavePass->to_date)) == 0 ? 'day' : 'days' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Destination -->
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-5 border-2 border-blue-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">📍</span>
                            <h3 class="text-sm font-bold text-blue-900 uppercase tracking-wide">Destination</h3>
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $leavePass->destination }}</p>
                    </div>

                    <!-- Purpose -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-5 border-2 border-green-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">📝</span>
                            <h3 class="text-sm font-bold text-green-900 uppercase tracking-wide">Purpose</h3>
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $leavePass->purpose }}</p>
                    </div>

                    <!-- Guardian Contact -->
                    <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-5 border-2 border-orange-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">📞</span>
                            <h3 class="text-sm font-bold text-orange-900 uppercase tracking-wide">Emergency Contact</h3>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Contact</span>
                                <span class="font-mono font-bold text-orange-600">{{ $leavePass->guardian_contact }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Approval Status -->
                    <div class="bg-gradient-to-br from-slate-50 to-gray-50 rounded-2xl p-5 border-2 border-slate-200 shadow-md">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">✅</span>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Approvals</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white">
                                <span class="text-gray-600 font-medium">👨‍👩‍👧 Guardian</span>
                                @if($leavePass->guardian_approved)
                                    <span class="flex items-center gap-1 text-green-600 font-bold">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Approved
                                    </span>
                                @else
                                    <span class="text-amber-600 font-bold">⏳ Pending</span>
                                @endif
                            </div>
                            @if(isset($leavePass->coordinator_approved))
                                <div class="flex items-center justify-between p-2 rounded-lg bg-white">
                                    <span class="text-gray-600 font-medium">👔 Coordinator</span>
                                    @if($leavePass->coordinator_approved)
                                        <span class="flex items-center gap-1 text-green-600 font-bold">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Approved
                                        </span>
                                    @else
                                        <span class="text-amber-600 font-bold">⏳ Pending</span>
                                    @endif
                                </div>
                            @endif
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white">
                                <span class="text-gray-600 font-medium">🛡️ Warden</span>
                                @if($leavePass->warden_approved)
                                    <span class="flex items-center gap-1 text-green-600 font-bold">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Approved
                                    </span>
                                @else
                                    <span class="text-amber-600 font-bold">⏳ Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warning Notice -->
                <div class="mt-6 bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-2xl p-5 shadow-md">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-yellow-500 rounded-xl flex items-center justify-center">
                                <span class="text-xl">⚠️</span>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-amber-900 mb-2">Travel Safe!</h4>
                            <p class="text-xs text-amber-800 leading-relaxed">Keep your emergency contact reachable throughout your leave. Return by <strong>{{ \Carbon\Carbon::parse($leavePass->to_date)->format('M d, Y') }}</strong>. Have a safe journey!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
