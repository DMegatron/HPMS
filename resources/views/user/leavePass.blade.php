@extends('layouts.app')

@section('title', 'Hostel Leave Pass Request')

@section('content')
<div class="max-w-4xl mx-auto mt-10 mb-16 p-8 bg-white rounded-2xl shadow-md">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
        Hostel Leave Pass Request
    </h2>

    <p class="text-gray-600 text-center mb-8">
        Fill in the following details to request leave permission from the hostel.
    </p>

    <!-- Flash message -->
    @if (session('success'))
        <div class="mb-4 p-4 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('leavePass.store') }}" method="POST" class="space-y-6" x-data="leavePassForm()">
        @csrf

        <!-- Student Information -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Student Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <x-input-field label="Full Name" :value="auth()->user()->name" readonly />
                <x-input-field label="Student Roll No" :value="auth()->user()->student_id" readonly />
                <x-input-field label="Room No" :value="auth()->user()->hostel_room_no" readonly />
                <x-input-field label="Course" :value="auth()->user()->course" readonly />
                <x-input-field label="Year" :value="auth()->user()->year" readonly />
                <x-input-field label="Department" :value="auth()->user()->department" readonly />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <x-input-field label="Guardian Name" :value="auth()->user()->guardian_name" readonly />
                <x-input-field label="Guardian Contact No" :value="auth()->user()->guardian_contact_no" readonly />
            </div>

            <div class="mt-4">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <input type="text" id="address" name="address" 
                    value="{{ auth()->user()->address }}"
                    class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" 
                    readonly>
            </div>
        </div>

        <!-- Leave Details -->
        <div class="space-y-6">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Leave Details
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Exit Date -->
                <div>
                    <label for="exit_date" class="block text-sm font-medium text-gray-700 mb-1">
                        Exit Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="exit_date" name="exit_date" 
                        x-model="exitDate"
                        @change="validateDates"
                        class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" 
                        required>
                    @error('exit_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Entry Date -->
                <div>
                    <label for="entry_date" class="block text-sm font-medium text-gray-700 mb-1">
                        Entry Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="entry_date" name="entry_date" 
                        x-model="entryDate"
                        @change="validateDates"
                        :min="exitDate"
                        class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" 
                        required>
                    @error('entry_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p x-show="dateError" class="text-red-600 text-sm mt-1" x-text="dateError"></p>
                </div>
            </div>

            <!-- Destination -->
            <div>
                <label for="place" class="block text-sm font-medium text-gray-700 mb-1">
                    Destination <span class="text-red-500">*</span>
                </label>
                <input type="text" id="place" name="place" value="{{ old('place') }}"
                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Where will you go (e.g., Home, Relative’s House, etc.)" required>
                @error('place')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">
                    Reason for Leave <span class="text-red-500">*</span>
                </label>
                <textarea id="reason" name="reason" rows="4"
                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Provide a clear reason for your leave request..." required>{{ old('reason') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                @error('reason')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Permission Choice -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Permission Required From <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="permission" value="Coordinator" class="text-indigo-600 focus:ring-indigo-500" required>
                        <span class="ml-2 text-gray-700">Coordinator</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="permission" value="HOD" class="text-indigo-600 focus:ring-indigo-500" required>
                        <span class="ml-2 text-gray-700">HOD</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-between mt-8 pt-6 border-t">
            <a href="{{ route('dashboard') }}"
                class="text-gray-600 hover:text-gray-800 transition text-sm font-medium flex items-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Back to Dashboard
            </a>
            <button type="submit"
                class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-8 py-3 rounded-lg font-medium transition transform hover:scale-105 shadow-md">
                Submit Request
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function leavePassForm() {
    return {
        exitDate: '',
        entryDate: '',
        dateError: '',

        validateDates() {
            this.dateError = '';
            if (this.exitDate && this.entryDate) {
                const exit = new Date(this.exitDate);
                const entry = new Date(this.entryDate);
                if (entry <= exit) {
                    this.dateError = 'Entry date must be after exit date';
                }
            }
        }
    }
}
</script>
@endpush
@endsection

<!-- ✅ Optional Blade component for cleaner inputs -->
@once
@push('components')
@php
// Reusable Input Field Component (inline)
@endphp
@component('components.input-field')
@endcomponent
@endpush
@endonce
