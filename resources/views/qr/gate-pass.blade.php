@extends('layouts.app')

@section('title', 'Gate Pass QR Code')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Gate Pass QR Code</h1>
                        <p class="text-gray-600">Present this QR code at the gate</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                    Back to Dashboard
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- QR Code Display -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <div class="text-center">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Scan QR Code</h2>
                    <div class="bg-white p-4 rounded-xl border-4 border-blue-500 inline-block mb-4">
                        <div class="w-64 h-64 flex items-center justify-center">
                            {!! $gatePass->getQrCodeSvg() !!}
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-sm text-gray-600">Pass ID: <span class="font-mono font-semibold">{{ $gatePass->qr_code }}</span></p>
                        <div class="flex justify-center gap-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                @if($gatePass->pass_type === 'standard') bg-green-100 text-green-800
                                @else bg-orange-100 text-orange-800 @endif">
                                {{ ucfirst($gatePass->pass_type) }} Pass
                            </span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Approved
                            </span>
                            @if($gatePass->is_expired)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Expired
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Download Button -->
                <div class="mt-6">
                    <a href="{{ route('qr.gatepass.download', $gatePass->id) }}" 
                       class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download QR Code
                    </a>
                </div>
            </div>

            <!-- Pass Details -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Pass Details</h2>
                
                <div class="space-y-4">
                    <!-- Student Info -->
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Student Information</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-semibold text-gray-900">{{ $gatePass->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Student ID:</span>
                                <span class="font-mono font-semibold text-gray-900">{{ $gatePass->user->student_id ?? 'N/A' }}</span>
                            </div>
                            @if($gatePass->user->hostel_room_no)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Room:</span>
                                    <span class="font-semibold text-gray-900">{{ $gatePass->user->hostel_room_no }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Pass Timing -->
                    <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                        <h3 class="text-sm font-semibold text-green-900 mb-2">Pass Timing</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Exit Time:</span>
                                <span class="font-semibold text-gray-900">{{ $gatePass->from_datetime->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Entry Time:</span>
                                <span class="font-semibold text-gray-900">{{ $gatePass->to_datetime->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold text-gray-900">{{ $gatePass->from_datetime->diffForHumans($gatePass->to_datetime, true) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
                        <h3 class="text-sm font-semibold text-purple-900 mb-2">Purpose</h3>
                        <p class="text-sm text-gray-700">{{ $gatePass->purpose }}</p>
                    </div>

                    <!-- Approval Status -->
                    @if($gatePass->actual_exit_time)
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">Scan History</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex items-center text-green-600">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Exited: {{ $gatePass->actual_exit_time->format('M d, h:i A') }}
                                </div>
                                @if($gatePass->actual_entry_time)
                                    <div class="flex items-center text-blue-600">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Returned: {{ $gatePass->actual_entry_time->format('M d, h:i A') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Important Notice -->
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-yellow-900 mb-1">Important</h4>
                            <p class="text-xs text-yellow-800">Present this QR code to security at the gate. Return before the entry time to avoid penalties.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
