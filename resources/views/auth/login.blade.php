@extends('layouts.app')

@section('title', 'Login')

@section('auth-layout', true)

@section('content')
<div>
    <div class="text-center mb-8">
        <x-application-logo class="h-12 w-12 mx-auto text-indigo-600 mb-4" />
        <h2 class="text-2xl font-bold text-gray-900">
            Login to your account
        </h2>
    </div>

    <div class="bg-white rounded-lg shadow-xl p-8">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Registration No.
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter your email">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter your password">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Login
                </button>
            </div>
        </form>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div class="mt-4 text-center">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Forgot your password ?</h3>
                <p class="text-xs text-gray-600">
                    No worries, click 
                    <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-500">here</a> 
                    to reset your password.
                </p>
            </div>
        @endif

        <!-- Register Link -->
        @if (Route::has('register'))
            <div class="mt-6 text-center">
                <span class="text-sm text-gray-600">Don't have an account?</span>
                <a href="{{ route('register') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500 ml-1">
                    Register here
                </a>
            </div>
        @endif
    </div>

    <!-- Access Information -->
    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-800">
                    <strong>Access Restricted:</strong> Only emails from @adamasuniversity.ac.in and @riceindia.org domains are allowed.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
