@extends('layouts.app')

@section('title', 'Hostel Leave Pass Request')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
        <div class="bg-indigo-600 text-white text-center py-4">
            <h1 class="text-2xl font-semibold">Leave Pass Request Form</h1>
            <p class="text-sm text-indigo-100">Apply for a hostel leave with proper details</p>
        </div>

        <div class="p-6 sm:p-8">
            <form action="#" method="POST" class="space-y-6">
                @csrf

                <!-- From Date -->
                <div>
                    <label for="from_date" class="block text-sm font-medium text-gray-700">From Date</label>
                    <input type="date" id="from_date" name="from_date" 
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <!-- To Date -->
                <div>
                    <label for="to_date" class="block text-sm font-medium text-gray-700">To Date</label>
                    <input type="date" id="to_date" name="to_date" 
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <!-- Destination -->
                <div>
                    <label for="destination" class="block text-sm font-medium text-gray-700">Destination</label>
                    <input type="text" id="destination" name="destination" placeholder="Enter the place you’ll be visiting" 
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                </div>

                <!-- Reason -->
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700">Reason for Leave</label>
                    <textarea id="reason" name="reason" rows="3" placeholder="Explain why you’re applying for leave"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-4">
                    <a href="{{ route('dashboard') }}" 
                       class="text-gray-600 hover:text-gray-800 transition-colors duration-200">Cancel</a>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors duration-200 shadow-sm">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
