@extends('layouts.app')

@section('title', 'Hostel Gate Pass Request')

@section('content')
<div class="max-w-4xl mx-auto mt-4 lg:mt-10 mb-16 px-4 lg:px-8 py-6 lg:py-8 bg-white rounded-xl lg:rounded-2xl shadow-md" x-data="gatePassForm()">
    <h2 class="text-xl lg:text-2xl font-semibold text-gray-800 mb-4 lg:mb-6 text-center">
        Hostel Gate Pass Request
    </h2>

    <p class="text-sm lg:text-base text-gray-600 text-center mb-6 lg:mb-8">
        Fill in the details below to request permission for leaving or entering the hostel premises.
    </p>

    <form action="{{ route('gatePass.store') }}" method="POST" class="space-y-6" @submit="validateForm">
        @csrf

        <!-- Student Details Section -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 lg:p-6 rounded-xl border border-blue-100">
            <h3 class="text-base lg:text-lg font-semibold text-gray-800 mb-3 lg:mb-4 flex items-center">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Student Information
            </h3>
            
            <div class="space-y-3 lg:space-y-4">
            <!-- Name (Full Width) -->
            <div class="col-span-full">
                <label for="name" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name" 
                    value="{{ auth()->user()->name }}"
                    class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                    readonly>
            </div>

            <div class="grid grid-cols-12 gap-3 lg:gap-4 col-span-full">
                <!-- Student ID -->
                <div class="col-span-5 lg:col-span-4">
                    <label for="student_id" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Student ID</label>
                    <input type="text" id="student_id" name="student_id" 
                        value="{{ auth()->user()->student_id }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Room Number -->
                <div class="col-span-5 lg:col-span-4">
                    <label for="room_no" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Room No</label>
                    <input type="text" id="room_no" name="room_no" 
                        value="{{ auth()->user()->hostel_room_no }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Year -->
                <div class="col-span-2 lg:col-span-4">
                    <label for="year" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Year</label>
                    <input type="text" id="year" name="year" 
                        value="{{ auth()->user()->year }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>
            </div>

            <!-- Course and Department (2 columns) -->
            <div class="grid grid-cols-2 gap-3 lg:gap-4 col-span-full">
                <!-- Course -->
                <div>
                    <label for="course" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Course</label>
                    <input type="text" id="course" name="course" 
                        value="{{ auth()->user()->course }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Department -->
                <div>
                    <label for="department" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Department</label>
                    <input type="text" id="department" name="department" 
                        value="{{ auth()->user()->department }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>
            </div>

            <!-- Guardian Name and Contact (2 columns) -->
            <div class="grid grid-cols-2 gap-3 lg:gap-4 col-span-full">
                <!-- Guardian Name -->
                <div>
                    <label for="guardian_name" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Guardian Name</label>
                    <input type="text" id="guardian_name" name="guardian_name" 
                        value="{{ auth()->user()->guardian_name }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>

                <!-- Guardian Contact -->
                <div>
                    <label for="guardian_contact" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">Guardian Contact</label>
                    <input type="text" id="guardian_contact" name="guardian_contact" 
                        value="{{ auth()->user()->guardian_contact_no }}"
                        class="w-full text-sm rounded-lg border-gray-300 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500"
                        readonly>
                </div>
            </div>
            </div>
        </div>

        <!-- Pass Details Section -->
        <div class="space-y-4 lg:space-y-6">
            <h3 class="text-base lg:text-lg font-semibold text-gray-800 flex items-center">
                <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Pass Details
            </h3>

            <!-- Destination -->
            <div>
                <label for="place" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                    Destination <span class="text-red-500">*</span>
                </label>
                <input type="text" id="place" name="place" value="{{ old('place') }}"
                    class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Where are you going? (e.g., City Hospital, Home, Mall)" required>
                @error('place')
                    <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pass Date Selection -->
            <div>
                <label class="block text-xs lg:text-sm font-medium text-gray-700 mb-2">
                    Pass Date <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3 lg:gap-4">
                    <button type="button" 
                        @click="selectDate('today')"
                        :class="selectedDate === 'today' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                        class="px-4 lg:px-6 py-2 lg:py-3 rounded-lg border-2 text-sm lg:text-base font-medium transition flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <path d="M16 2v4M8 2v4M3 10h18"></path>
                            <circle cx="12" cy="15.5" r="1.5" fill="currentColor" stroke="none"></circle>
                        </svg>
                        <span>Today</span>
                    </button>
                    <button type="button"
                        @click="selectDate('tomorrow')"
                        :class="selectedDate === 'tomorrow' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                        class="px-4 lg:px-6 py-2 lg:py-3 rounded-lg border-2 text-sm lg:text-base font-medium transition flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <path d="M16 2v4M8 2v4M3 10h18"></path>
                            <circle cx="12" cy="15.5" r="1.5" fill="currentColor" stroke="none"></circle>
                        </svg>
                        <span>Tomorrow</span>
                    </button>
                </div>
                <input type="hidden" name="pass_date" x-model="passDate">
                <p x-show="selectedDate" class="text-xs lg:text-sm text-indigo-600 mt-2 font-medium" x-text="dateDisplay"></p>
                @error('pass_date')
                    <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                <!-- Exit Time -->
                <div>
                    <label for="exit_time" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                        Exit Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="exit_time" name="exit_time" 
                        value="{{ old('exit_time') }}"
                        x-model="exitTime"
                        @change="calculateDuration"
                        class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    <p class="text-[10px] lg:text-xs text-gray-500 mt-1">When you plan to leave the hostel</p>
                    @error('exit_time')
                        <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Entry Time -->
                <div>
                    <label for="entry_time" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                        Return Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" id="entry_time" name="entry_time" 
                        value="{{ old('entry_time') }}"
                        x-model="entryTime"
                        @change="calculateDuration"
                        class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    <p class="text-[10px] lg:text-xs text-gray-500 mt-1">When you expect to return (same day)</p>
                    @error('entry_time')
                        <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p x-show="timeError" class="text-red-600 text-xs lg:text-sm mt-1" x-text="timeError"></p>
                </div>
            </div>

            <!-- Duration Display -->
            <div x-show="duration" class="p-3 lg:p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center text-blue-800">
                    <svg class="w-4 h-4 lg:w-5 lg:h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm lg:text-base font-medium">Total Duration: <span x-text="duration"></span></span>
                </div>
            </div>

            <!-- Guardian Approval Notice -->
            @if(isset($requiresGuardianApproval) && $requiresGuardianApproval)
                <div class="mb-4 lg:mb-6 p-3 lg:p-4 rounded-lg bg-blue-50 border-l-4 border-blue-500 text-blue-800">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6 mr-2 lg:mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h3 class="text-sm lg:text-base font-semibold mb-1">Additional Pass - Guardian Approval Required</h3>
                            <p class="text-xs lg:text-sm">Since you already have a gate pass this week, your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} will need to approve this additional request along with the warden.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Warning for 4+ hours or weekday -->
            <div x-show="showGuardianAlert" 
                 x-transition
                 class="mb-4 lg:mb-6 p-3 lg:p-4 rounded-lg bg-amber-50 border-l-4 border-amber-500 text-amber-800">
                <div class="flex items-start">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6 mr-2 lg:mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="text-sm lg:text-base font-semibold mb-1">Guardian Approval Required</h3>
                        <p class="text-xs lg:text-sm" x-text="guardianAlertMessage"></p>
                    </div>
                </div>
            </div>

            <!-- Flash message -->
            @if (session('success'))
                <div class="mb-4 p-3 lg:p-4 rounded bg-green-100 text-green-800 text-sm lg:text-base">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-xs lg:text-sm font-medium text-gray-700 mb-1">
                    Reason for Leave <span class="text-red-500">*</span>
                </label>
                <textarea id="reason" name="reason" rows="4"
                    class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Please provide a detailed reason for leaving (e.g., medical appointment, family emergency, personal work, etc.)" 
                    required>{{ old('reason') }}</textarea>
                <p class="text-[10px] lg:text-xs text-gray-500 mt-1">Minimum 10 characters required</p>
                @error('reason')
                    <p class="text-red-600 text-xs lg:text-sm mt-1">{{ $message }}</p>
                @enderror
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
function gatePassForm() {
    return {
        selectedDate: '',
        passDate: '',
        dateDisplay: '',
        exitTime: '',
        entryTime: '',
        duration: '',
        timeError: '',
        showGuardianAlert: false,
        guardianAlertMessage: '',

        selectDate(type) {
            this.selectedDate = type;
            const date = new Date();
            
            if (type === 'tomorrow') {
                date.setDate(date.getDate() + 1);
            }
            
            this.passDate = date.toISOString().split('T')[0];
            
            // Format display date
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            this.dateDisplay = `Selected: ${date.toLocaleDateString('en-US', options)}`;
            
            // Check if selected date is a weekday and show alert immediately
            const dayOfWeek = date.getDay(); // 0=Sunday, 6=Saturday
            const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
            
            if (!isWeekend) {
                this.showGuardianAlert = true;
                this.guardianAlertMessage = `This is a weekday pass. Your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} will need to approve this request along with the warden.`;
            } else {
                this.showGuardianAlert = false;
            }
            
            this.calculateDuration();
        },

        calculateDuration() {
            this.timeError = '';

            if (this.passDate && this.exitTime && this.entryTime) {
                // Create date objects for exit and entry times
                const exitDateTime = new Date(`${this.passDate}T${this.exitTime}`);
                const entryDateTime = new Date(`${this.passDate}T${this.entryTime}`);

                // Check if times are valid
                if (isNaN(exitDateTime.getTime()) || isNaN(entryDateTime.getTime())) {
                    this.timeError = 'Invalid time format';
                    this.duration = '';
                    return;
                }

                // Check if entry time is after exit time
                if (entryDateTime <= exitDateTime) {
                    this.timeError = 'Return time must be after exit time';
                    this.duration = '';
                    return;
                }

                // Check if pass is for today and exit time is in the past
                const now = new Date();
                const today = new Date().toISOString().split('T')[0];
                if (this.passDate === today && exitDateTime < now) {
                    this.timeError = 'Exit time cannot be in the past';
                    this.duration = '';
                    return;
                }

                // Calculate duration
                const diffMs = entryDateTime - exitDateTime;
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

                // Determine day of week (1=Monday, 7=Sunday)
                const dayOfWeek = exitDateTime.getDay(); // 0=Sunday, 6=Saturday
                const isWeekend = dayOfWeek === 0 || dayOfWeek === 6; // Sunday or Saturday
                
                // Show guardian alert for weekdays (any duration) or weekends >4 hours
                if (!isWeekend) {
                    this.showGuardianAlert = true;
                    this.guardianAlertMessage = `This is a weekday pass. Your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} will need to approve this request along with the warden.`;
                } else if (diffHours > 4 || (diffHours === 4 && diffMinutes > 0)) {
                    this.showGuardianAlert = true;
                    this.guardianAlertMessage = `Your leave duration exceeds 4 hours. Your guardian ({{ auth()->user()->guardian_name }}) at {{ auth()->user()->guardian_contact_no }} will need to approve this extended absence along with the warden.`;
                } else {
                    this.showGuardianAlert = false;
                }
            }
        },

        validateForm(event) {
            if (this.timeError) {
                event.preventDefault();
                alert('Please fix the time errors before submitting.');
                return false;
            }

            if (!this.selectedDate) {
                event.preventDefault();
                alert('Please select either Today or Tomorrow.');
                return false;
            }

            if (!this.passDate || !this.exitTime || !this.entryTime) {
                event.preventDefault();
                alert('Please fill in pass date, exit time, and return time.');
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
