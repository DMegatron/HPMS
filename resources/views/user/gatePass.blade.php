@extends('layouts.app')

@section('title', 'Hostel Gate Pass Request')

@section('content')
<div class="max-w-4xl mx-auto mt-10 mb-16 p-8 bg-white rounded-2xl shadow-md" x-data="gatePassForm()">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
        Hostel Gate Pass Request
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

    <!-- Guardian Approval Notice -->
    @if(isset($requiresGuardianApproval) && $requiresGuardianApproval)
        <div class="mb-6 p-4 rounded-lg bg-blue-50 border-l-4 border-blue-500 text-blue-800">
            <div class="flex items-start">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="font-semibold mb-1">Additional Pass - Guardian Approval Required</h3>
                    <p class="text-sm">Since you already have a gate pass this week, your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} will need to approve this additional request along with the warden.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Warning for 4+ hours -->
    <div x-show="showGuardianAlert" 
         x-transition
         class="mb-6 p-4 rounded-lg bg-amber-50 border-l-4 border-amber-500 text-amber-800">
        <div class="flex items-start">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="font-semibold mb-1">Extended Duration Notice</h3>
                <p class="text-sm">Your leave duration exceeds 4 hours. A notification will be automatically sent to your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} informing them about this extended absence.</p>
            </div>
        </div>
    </div>

    <form action="{{ route('gatePass.store') }}" method="POST" class="space-y-6" @submit="validateForm">
        @csrf

        <!-- Student Details Section -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Student Information
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="name" name="name" 
                        value="{{ auth()->user()->name }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Student ID/Roll -->
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Student ID</label>
                    <input type="text" id="student_id" name="student_id" 
                        value="{{ auth()->user()->student_id }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Room Number -->
                <div>
                    <label for="room_no" class="block text-sm font-medium text-gray-700 mb-1">Room Number</label>
                    <input type="text" id="room_no" name="room_no" 
                        value="{{ auth()->user()->hostel_room_no }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Course -->
                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-1">Course</label>
                    <input type="text" id="course" name="course" 
                        value="{{ auth()->user()->course }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Year -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                    <input type="text" id="year" name="year" 
                        value="{{ auth()->user()->year }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Department -->
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <input type="text" id="department" name="department" 
                        value="{{ auth()->user()->department }}"
                        class="w-full rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>
            </div>
        </div>

        <!-- Pass Details Section -->
        <div class="space-y-6">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Pass Details
            </h3>

            <!-- Destination -->
            <div>
                <label for="place" class="block text-sm font-medium text-gray-700 mb-1">
                    Destination <span class="text-red-500">*</span>
                </label>
                <input type="text" id="place" name="place" value="{{ old('place') }}"
                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Where are you going? (e.g., City Hospital, Home, Mall)" required>
                @error('place')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Exit Time -->
                <div>
                    <label for="exit_time" class="block text-sm font-medium text-gray-700 mb-1">
                        Exit Date & Time <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="exit_time" name="exit_time" 
                        value="{{ old('exit_time') }}"
                        x-model="exitTime"
                        @change="calculateDuration"
                        :min="minDateTime"
                        class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    <p class="text-xs text-gray-500 mt-1">When you plan to leave the hostel</p>
                    @error('exit_time')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Entry Time -->
                <div>
                    <label for="entry_time" class="block text-sm font-medium text-gray-700 mb-1">
                        Expected Return Date & Time <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="entry_time" name="entry_time" 
                        value="{{ old('entry_time') }}"
                        x-model="entryTime"
                        @change="calculateDuration"
                        :min="exitTime || minDateTime"
                        class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    <p class="text-xs text-gray-500 mt-1">When you expect to return</p>
                    @error('entry_time')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p x-show="timeError" class="text-red-600 text-sm mt-1" x-text="timeError"></p>
                </div>
            </div>

            <!-- Duration Display -->
            <div x-show="duration" class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center text-blue-800">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Total Duration: <span x-text="duration"></span></span>
                </div>
            </div>

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">
                    Reason for Leave <span class="text-red-500">*</span>
                </label>
                <textarea id="reason" name="reason" rows="4"
                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Please provide a detailed reason for leaving (e.g., medical appointment, family emergency, personal work, etc.)" 
                    required>{{ old('reason') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                @error('reason')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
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
function gatePassForm() {
    return {
        exitTime: '',
        entryTime: '',
        duration: '',
        timeError: '',
        showGuardianAlert: false,
        minDateTime: new Date().toISOString().slice(0, 16),

        calculateDuration() {
            this.timeError = '';
            this.showGuardianAlert = false;

            if (this.exitTime && this.entryTime) {
                const exit = new Date(this.exitTime);
                const entry = new Date(this.entryTime);

                // Check if entry time is after exit time
                if (entry <= exit) {
                    this.timeError = 'Return time must be after exit time';
                    this.duration = '';
                    return;
                }

                // Calculate duration
                const diffMs = entry - exit;
                const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
                const diffMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));

                // Format duration display
                if (diffHours > 0) {
                    this.duration = `${diffHours} hour${diffHours !== 1 ? 's' : ''}`;
                    if (diffMinutes > 0) {
                        this.duration += ` ${diffMinutes} minute${diffMinutes !== 1 ? 's' : ''}`;
                    }
                } else {
                    this.duration = `${diffMinutes} minute${diffMinutes !== 1 ? 's' : ''}`;
                }

                // Show guardian alert if duration > 4 hours
                if (diffHours >= 4) {
                    this.showGuardianAlert = true;
                }
            }
        },

        validateForm(event) {
            if (this.timeError) {
                event.preventDefault();
                alert('Please fix the time errors before submitting.');
                return false;
            }

            if (!this.exitTime || !this.entryTime) {
                event.preventDefault();
                alert('Please fill in both exit and return times.');
                return false;
            }

            const reason = document.getElementById('reason').value;
            if (reason.length < 10) {
                event.preventDefault();
                alert('Please provide a more detailed reason (at least 10 characters).');
                return false;
            }

            return true;
        }
    }
}
</script>
@endpush
@endsection
