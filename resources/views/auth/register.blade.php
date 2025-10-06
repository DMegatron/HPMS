@extends('layouts.app')

@section('title', 'Register')

@section('auth-layout', true)

@section('content')
<div x-data="{ isAdmin: false }" class="h-screen flex flex-col">
    <!-- Fixed Header -->
    <div class="text-center mt-8 mb-4 flex-shrink-0">
        <x-application-logo class="h-10 w-10 mx-auto text-indigo-600 mb-2" />
        <h2 class="text-xl font-bold text-gray-900" x-text="isAdmin ? 'Create Admin Account' : 'Create Student Account'">
            Create Student Account
        </h2>
    </div>

    <!-- Scrollable Form Container -->
    <div class="bg-white rounded-lg shadow-xl p-6 flex-1 overflow-y-auto">
        <!-- Registration Type Toggle -->
        <div class="flex justify-center mb-4">
            <div class="bg-gray-100 rounded-lg p-1 flex">
                <button type="button" @click="isAdmin = false" 
                        :class="!isAdmin ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-blue-600'"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition-all duration-200">
                    Student
                </button>
                <button type="button" @click="isAdmin = true"
                        :class="isAdmin ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-600 hover:text-blue-600'"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition-all duration-200">
                    Admin
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf
            
            <!-- Hidden field to indicate admin registration -->
            <input type="hidden" name="is_admin" :value="isAdmin ? '1' : '0'">

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Full Name
                </label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter your full name">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email Address
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="your.email@adamasuniversity.ac.in">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter your password">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Confirm your password">
            </div>

            <!-- Student-specific fields (show only key fields) -->
            <div x-show="!isAdmin" x-transition class="space-y-3 border-t pt-3 mt-4">
                <!-- Student ID -->
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Student ID
                    </label>
                    <input id="student_id" name="student_id" type="text" value="{{ old('student_id') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., 2023001">
                    @error('student_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Room Number -->
                <div>
                    <label for="hostel_room_no" class="block text-sm font-medium text-gray-700 mb-1">
                        Room Number
                    </label>
                    <input id="hostel_room_no" name="hostel_room_no" type="text" value="{{ old('hostel_room_no') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., A-101">
                    @error('hostel_room_no')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Guardian Phone -->
                <div>
                    <label for="guardian_contact_no" class="block text-sm font-medium text-gray-700 mb-1">
                        Guardian Phone
                    </label>
                    <input id="guardian_contact_no" name="guardian_contact_no" type="tel" value="{{ old('guardian_contact_no') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., +91 9876543210">
                    @error('guardian_contact_no')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-4">
                <button type="submit" :class="isAdmin ? 'bg-amber-600 hover:bg-amber-700 focus:ring-amber-500' : 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500'" 
                        class="w-full text-white py-2.5 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition duration-200 font-medium"
                        x-text="isAdmin ? 'Create Admin Account' : 'Create Student Account'">
                    Create Student Account
                </button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="mt-4 text-center">
            <span class="text-sm text-gray-600">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500 ml-1">
                Sign in here
            </a>
        </div>
    </div>
</div>
@endsection
