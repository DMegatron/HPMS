@extends('layouts.app')

@section('title', 'Welcome')

@section('body-class', 'bg-gradient-to-br from-blue-50 via-white to-indigo-50')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                Hostel Pass
                <span class="text-indigo-600">Management System</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Streamline your hostel exit and leave management with our digital pass system. 
                Students can apply for passes, wardens can approve them, and security can track entries and exits with QR codes.
            </p>
            
            @guest
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-8 py-3 text-lg rounded-lg hover:bg-indigo-700 transition-colors duration-200">
                        Get Started - Register
                    </a>
                    <a href="{{ route('login') }}" class="bg-gray-200 text-gray-700 px-8 py-3 text-lg rounded-lg hover:bg-gray-300 transition-colors duration-200">
                        Already have account? Login
                    </a>
                </div>
            @else
                <a href="{{ url('/dashboard') }}" class="bg-indigo-600 text-white px-8 py-3 text-lg rounded-lg hover:bg-indigo-700 transition-colors duration-200">
                    Go to Dashboard
                </a>
            @endguest
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">How It Works</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Our system handles two types of passes with different approval processes
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Gate Pass -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-8">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Gate Pass</h3>
                    <p class="text-gray-600">For short-term exits from hostel</p>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-lg p-4">
                        <h4 class="font-semibold text-green-700 mb-2">🟢 Standard Permission (Warden Only)</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Once per weekend</li>
                            <li>• Maximum 4 hours duration</li>
                            <li>• Weekends only</li>
                        </ul>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4">
                        <h4 class="font-semibold text-orange-700 mb-2">🟡 Special Permission (Guardian + Warden)</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• More than once per weekend</li>
                            <li>• More than 4 hours duration</li>
                            <li>• Weekday exits</li>
                        </ul>
                    </div>

                    <div class="bg-blue-100 rounded-lg p-4">
                        <h4 class="font-semibold text-blue-800 mb-2">📱 QR Code Tracking</h4>
                        <p class="text-sm text-blue-700">Entry and exit times recorded by security</p>
                    </div>
                </div>
            </div>

            <!-- Leave Pass -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-8">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11m-6 0h8m-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2h2"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Leave Pass</h3>
                    <p class="text-gray-600">For extended absences from hostel</p>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-lg p-4">
                        <h4 class="font-semibold text-purple-700 mb-2">📋 Required Approvals</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Coordinator or HOD approval</li>
                            <li>• Warden approval</li>
                            <li>• Guardian consent</li>
                        </ul>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4">
                        <h4 class="font-semibold text-purple-700 mb-2">⏱️ Duration</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Multiple days</li>
                            <li>• Extended periods</li>
                            <li>• Academic leave</li>
                        </ul>
                    </div>

                    <div class="bg-purple-100 rounded-lg p-4">
                        <h4 class="font-semibold text-purple-800 mb-2">📱 QR Code Tracking</h4>
                        <p class="text-sm text-purple-700">Exit time recorded by security</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Roles -->
<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">System Users</h2>
            <p class="text-lg text-gray-600">Different roles for different responsibilities</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Students -->
            <div class="bg-white rounded-xl p-8 shadow-sm border border-gray-200">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Students</h3>
                    <p class="text-gray-600">Apply for passes and track status</p>
                </div>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li>• Apply for gate passes</li>
                    <li>• Apply for leave passes</li>
                    <li>• View pass history</li>
                    <li>• Download QR codes</li>
                    <li>• Track approval status</li>
                </ul>
            </div>

            <!-- Wardens -->
            <div class="bg-white rounded-xl p-8 shadow-sm border border-gray-200">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Wardens (Admin)</h3>
                    <p class="text-gray-600">Review and approve pass applications</p>
                </div>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li>• Review pass applications</li>
                    <li>• Approve or reject requests</li>
                    <li>• Monitor student movements</li>
                    <li>• Generate reports</li>
                    <li>• Manage system settings</li>
                </ul>
            </div>

            <!-- Security -->
            <div class="bg-white rounded-xl p-8 shadow-sm border border-gray-200">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V6a1 1 0 00-1-1H5a1 1 0 00-1 1v1a1 1 0 001 1zm12 0h2a1 1 0 001-1V6a1 1 0 00-1-1h-2a1 1 0 00-1 1v1a1 1 0 001 1zM5 20h2a1 1 0 001-1v-1a1 1 0 00-1-1H5a1 1 0 00-1 1v1a1 1 0 001 1z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Security</h3>
                    <p class="text-gray-600">Scan QR codes and track movements</p>
                </div>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li>• Scan QR codes at gate</li>
                    <li>• Record entry times</li>
                    <li>• Record exit times</li>
                    <li>• Verify pass validity</li>
                    <li>• Alert for violations</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Access Information -->
<div class="py-20 bg-indigo-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-8">Access Requirements</h2>
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="bg-white bg-opacity-10 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-white mb-4">Authorized Email Domains</h3>
                <div class="space-y-2 text-indigo-100">
                    <p>📧 @adamasuniversity.ac.in</p>
                    <p>📧 @riceindia.org</p>
                </div>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-6">
                <h3 class="text-xl font-semibold text-white mb-4">Admin Access</h3>
                <div class="text-indigo-100">
                    <p>👑 warden.boyshostel@adamasuniversity.ac.in</p>
                    <p class="text-sm mt-2">Full administrative privileges</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush
@endsection