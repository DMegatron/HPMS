@extends('layouts.app')

@section('title', 'Leave Pass QR Code')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-purple-50 to-pink-100 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Leave Pass QR Code</h1>
                        <p class="text-gray-600">Extended leave pass verification</p>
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
                    <div class="bg-white p-4 rounded-xl border-4 border-purple-500 inline-block mb-4">
                        <div class="w-64 h-64 flex items-center justify-center">
                            {!! $leavePass->getQrCodeSvg() !!}
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-sm text-gray-600">Pass ID: <span class="font-mono font-semibold">{{ $leavePass->qr_code }}</span></p>
                        <div class="flex justify-center gap-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                Leave Pass
                            </span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Approved
                            </span>
                            @if($leavePass->is_expired)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Expired
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="mt-6 bg-purple-50 border border-purple-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-purple-600 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-purple-900 mb-1">Extended Leave</h4>
                            <p class="text-xs text-purple-800">This is a multi-day leave pass. Keep this accessible during your leave period.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pass Details -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Leave Details</h2>
                
                <div class="space-y-4">
                    <!-- Student Info -->
                    <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
                        <h3 class="text-sm font-semibold text-purple-900 mb-2">Student Information</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-semibold text-gray-900">{{ $leavePass->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Student ID:</span>
                                <span class="font-mono font-semibold text-gray-900">{{ $leavePass->user->student_id ?? 'N/A' }}</span>
                            </div>
                            @if($leavePass->user->hostel_room_no)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Room:</span>
                                    <span class="font-semibold text-gray-900">{{ $leavePass->user->hostel_room_no }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Leave Period -->
                    <div class="bg-pink-50 rounded-xl p-4 border border-pink-100">
                        <h3 class="text-sm font-semibold text-pink-900 mb-2">Leave Period</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">From Date:</span>
                                <span class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($leavePass->from_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">To Date:</span>
                                <span class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($leavePass->to_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-semibold text-gray-900">
                                    {{ \Carbon\Carbon::parse($leavePass->from_date)->diffInDays(\Carbon\Carbon::parse($leavePass->to_date)) + 1 }} 
                                    {{ \Carbon\Carbon::parse($leavePass->from_date)->diffInDays(\Carbon\Carbon::parse($leavePass->to_date)) == 0 ? 'day' : 'days' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Destination -->
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Destination</h3>
                        <p class="text-sm text-gray-700">{{ $leavePass->destination }}</p>
                    </div>

                    <!-- Purpose -->
                    <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                        <h3 class="text-sm font-semibold text-green-900 mb-2">Purpose</h3>
                        <p class="text-sm text-gray-700">{{ $leavePass->purpose }}</p>
                    </div>

                    <!-- Guardian Contact -->
                    <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
                        <h3 class="text-sm font-semibold text-orange-900 mb-2">Emergency Contact</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Contact:</span>
                                <span class="font-mono font-semibold text-gray-900">{{ $leavePass->guardian_contact }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Approval Status -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-900 mb-2">Approval Status</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Guardian:</span>
                                @if($leavePass->guardian_approved)
                                    <span class="flex items-center text-green-600">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Approved
                                    </span>
                                @else
                                    <span class="text-yellow-600">Pending</span>
                                @endif
                            </div>
                            @if(isset($leavePass->coordinator_approved))
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Coordinator:</span>
                                    @if($leavePass->coordinator_approved)
                                        <span class="flex items-center text-green-600">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Approved
                                        </span>
                                    @else
                                        <span class="text-yellow-600">Pending</span>
                                    @endif
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Warden:</span>
                                @if($leavePass->warden_approved)
                                    <span class="flex items-center text-green-600">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Approved
                                    </span>
                                @else
                                    <span class="text-yellow-600">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warning Notice -->
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-yellow-900 mb-1">Important</h4>
                            <p class="text-xs text-yellow-800">Keep guardian/emergency contact reachable during leave period. Return by the specified date.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
