@extends('layouts.app')

@section('title', 'Hostel Gate Pass Request')

@section('content')
<div class="max-w-3xl mx-auto mt-10 p-8 bg-white rounded-2xl shadow-md">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
        🏫 Hostel Gate Pass Request
    </h2>

    <p class="text-gray-600 text-center mb-8">
        Fill in the details below to request permission for leaving or entering the hostel premises.
    </p>

    <!-- Flash message -->
    @if (session('success'))
        <div class="mb-4 p-4 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <form action="" method="POST" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Enter your full name" required>
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Roll Number -->
        <div>
            <label for="roll_number" class="block text-sm font-medium text-gray-700">Roll Number</label>
            <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number', auth()->user()->roll_number ?? '') }}"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="e.g. 23CSE045" required>
            @error('roll_number')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Place -->
        <div>
            <label for="place" class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" id="place" name="place" value="{{ old('place') }}"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Where are you going?" required>
            @error('place')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Exit Time -->
        <div>
            <label for="exit_time" class="block text-sm font-medium text-gray-700">Exit Time</label>
            <input type="datetime-local" id="exit_time" name="exit_time" value="{{ old('exit_time') }}"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('exit_time')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Entry Time -->
        <div>
            <label for="entry_time" class="block text-sm font-medium text-gray-700">Expected Return Time</label>
            <input type="datetime-local" id="entry_time" name="entry_time" value="{{ old('entry_time') }}"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                required>
            @error('entry_time')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Reason -->
        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700">Reason</label>
            <textarea id="reason" name="reason" rows="3"
                class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Briefly explain why you need to leave (e.g., medical visit, personal work, etc.)" required>{{ old('reason') }}</textarea>
            @error('reason')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-between mt-8">
            <a href="{{ route('dashboard') }}"
                class="text-gray-600 hover:text-gray-800 transition text-sm underline">
                ← Back to Dashboard
            </a>
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                Submit Request
            </button>
        </div>
    </form>
</div>
@endsection
