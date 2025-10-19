@extends('layouts.app')

@section('title', 'Hostel Leave Pass Request')

@section('content')
<div class="max-w-4xl mx-auto mt-4 lg:mt-10 mb-16 px-4 lg:px-8 py-6 lg:py-8 bg-white rounded-xl lg:rounded-2xl shadow-md">
    <h2 class="text-xl lg:text-2xl font-semibold text-gray-800 mb-4 lg:mb-6 text-center">
        Hostel Leave Pass Request
    </h2>

    <p class="text-sm lg:text-base text-gray-600 text-center mb-6 lg:mb-8">
        Fill in the following details to request leave permission from the hostel.
    </p>

    <!-- Flash message -->
    @if (session('success'))
        <div class="mb-4 p-3 lg:p-4 rounded bg-green-100 text-green-800 text-sm lg:text-base">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('leavePass.store') }}" method="POST" class="space-y-6" x-data="leavePassForm()">
        @csrf

        <!-- Student Information -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 lg:p-6 rounded-xl border border-blue-100">
            <h3 class="text-base lg:text-lg font-semibold text-gray-800 mb-3 lg:mb-4 flex items-center">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Student Information
            </h3>

            <div class="space-y-3 lg:space-y-4">
                <!-- Full Name (Full Width) -->
                <div>
                    <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" value="{{ auth()->user()->name }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                </div>

                <!-- Student ID, Room, Year (on same line) -->
                <div class="grid grid-cols-12 gap-3 lg:gap-4">
                    <div class="col-span-5 lg:col-span-4">
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Student ID</label>
                        <input type="text" value="{{ auth()->user()->student_id }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                    <div class="col-span-5 lg:col-span-4">
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Room No</label>
                        <input type="text" value="{{ auth()->user()->hostel_room_no }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                    <div class="col-span-2 lg:col-span-4">
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Year</label>
                        <input type="text" value="{{ auth()->user()->year }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                </div>

                <!-- Course and Department (2 columns) -->
                <div class="grid grid-cols-2 gap-3 lg:gap-4">
                    <div>
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Course</label>
                        <input type="text" value="{{ auth()->user()->course }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                    <div>
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Department</label>
                        <input type="text" value="{{ auth()->user()->department }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                </div>

                <!-- Guardian Name and Contact (2 columns) -->
                <div class="grid grid-cols-2 gap-3 lg:gap-4">
                    <div>
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Guardian Name</label>
                        <input type="text" value="{{ auth()->user()->guardian_name }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                    <div>
                        <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Guardian Contact</label>
                        <input type="text" value="{{ auth()->user()->guardian_contact_no }}" class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" readonly>
                    </div>
                </div>

                <!-- Address (Full Width) -->
                <div>
                    <label for="address" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Address</label>
                    <input type="text" id="address" name="address" 
                        value="{{ auth()->user()->address }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500" 
                        readonly>
                </div>
            </div>
        </div>

        <!-- Leave Details -->
        <div class="space-y-4 lg:space-y-6">
            <h3 class="text-base lg:text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Leave Details
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                <!-- Exit Date -->
                <div>
                    <label for="exit_date" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                        Exit Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="exit_date" name="exit_date" 
                        x-model="exitDate"
                        @change="validateDates"
                        class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" 
                        required>
                    @error('exit_date')
                        <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Entry Date -->
                <div>
                    <label for="entry_date" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                        Entry Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="entry_date" name="entry_date" 
                        x-model="entryDate"
                        @change="validateDates"
                        :min="exitDate"
                        class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" 
                        required>
                    @error('entry_date')
                        <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p x-show="dateError" class="text-red-600 text-xs lg:text-sm mt-1" x-text="dateError"></p>
                </div>
            </div>

            <!-- Destination -->
            <div>
                <label for="place" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                    Destination <span class="text-red-500">*</span>
                </label>
                <input type="text" id="place" name="place" value="{{ old('place') }}"
                    class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Where will you go (e.g., Home, Relative's House, etc.)" required>
                @error('place')
                    <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                    Reason for Leave <span class="text-red-500">*</span>
                </label>
                <textarea id="reason" name="reason" rows="4"
                    class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Provide a clear reason for your leave request..." required>{{ old('reason') }}</textarea>
                <p class="text-[10px] lg:text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                @error('reason')
                    <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Permission Choice -->
            <div>
                <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-2">
                    Permission Required From <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center space-x-4 lg:space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="permission" value="Coordinator" class="text-indigo-600 focus:ring-indigo-500" required>
                        <span class="ml-2 text-sm lg:text-base text-gray-700">Coordinator</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="permission" value="HOD" class="text-indigo-600 focus:ring-indigo-500" required>
                        <span class="ml-2 text-sm lg:text-base text-gray-700">HOD</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-between mt-6 lg:mt-8 pt-4 lg:pt-6 border-t">
            <a href="{{ route('dashboard') }}"
                class="text-gray-600 hover:text-gray-800 transition text-xs lg:text-sm font-medium flex items-center">
                <svg class="w-3 h-3 lg:w-4 lg:h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Back to Dashboard
            </a>
            <button type="submit"
                class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-6 lg:px-8 py-2 lg:py-3 rounded-lg text-sm lg:text-base font-medium transition transform hover:scale-105 shadow-md">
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
