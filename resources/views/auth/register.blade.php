@extends('layouts.app')

@section('title', 'Register')

@section('auth-layout', true)

@section('content')
<div class="h-screen flex flex-col">
    <!-- Fixed Header -->
    <div class="text-center mt-8 mb-4 flex-shrink-0">
        <x-application-logo class="h-10 w-10 mx-auto text-indigo-600 mb-2" />
        <h2 class="text-xl font-bold text-gray-900">
            Create Student Account
        </h2>
    </div>

    <!-- Scrollable Form Container -->
    <div class="bg-white rounded-lg shadow-xl p-6 flex-1 overflow-y-auto">

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Personal Details Section -->
            <div class="space-y-3">
                
                <!-- Name and Email - Side by Side -->
                <div class="grid grid-cols-2 gap-3">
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
                               placeholder="xxxx@stu.adamasuniversity.ac.in">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password and Confirm Password - Side by Side -->
                <div class="grid grid-cols-2 gap-3">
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
                </div>
            </div>

            <!-- Student fields -->
            <div class="space-y-4">
                <!-- Academic Details Section -->
                <div class="space-y-3">
                    
                    <!-- Year and Roll Number - Side by Side -->
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Year -->
                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700 mb-1">
                                Year
                            </label>
                            <select id="year" name="year"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select Year</option>
                                <option value="1" {{ old('year') == '1' ? 'selected' : '' }}>1st Year</option>
                                <option value="2" {{ old('year') == '2' ? 'selected' : '' }}>2nd Year</option>
                                <option value="3" {{ old('year') == '3' ? 'selected' : '' }}>3rd Year</option>
                                <option value="4" {{ old('year') == '4' ? 'selected' : '' }}>4th Year</option>
                                <option value="5" {{ old('year') == '5' ? 'selected' : '' }}>5th Year</option>
                            </select>
                            @error('year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Roll Number -->
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Roll Number
                            </label>
                            <input id="student_id" name="student_id" type="text" value="{{ old('student_id') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="UG/02/BTCSE/2022/102">
                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Course and Department - Side by Side -->
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Course -->
                        <div>
                            <label for="course" class="block text-sm font-medium text-gray-700 mb-1">
                                Course
                            </label>
                            <input id="course" name="course" type="text" value="{{ old('course') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="e.g., B.Tech">
                            @error('course')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Department -->
                        <div>
                            <label for="department" class="block text-sm font-medium text-gray-700 mb-1">
                                Department
                            </label>
                            <input id="department" name="department" type="text" value="{{ old('department') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="e.g., Computer Science & Engineering">
                            @error('department')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Hostel Details Section -->
                <div class="space-y-3">
                    
                    <!-- Hostel Selection and Room Number - Side by Side -->
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Hostel Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Hostel
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="hostel_name" value="Boys Hostel" {{ old('hostel_name') == 'Boys Hostel' ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-700">Boys Hostel</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="hostel_name" value="Old Girls Hostel" {{ old('hostel_name') == 'Old Girls Hostel' ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-700">Old Girls Hostel</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="hostel_name" value="New Girls Hostel" {{ old('hostel_name') == 'New Girls Hostel' ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-700">New Girls Hostel</span>
                                </label>
                            </div>
                            @error('hostel_name')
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
                                   placeholder="310">
                            @error('hostel_room_no')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Guardian Name and Relation - Side by Side -->
                <div class="grid grid-cols-2 gap-3">
                    <!-- Guardian Name -->
                    <div>
                        <label for="guardian_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Guardian Name
                        </label>
                        <input id="guardian_name" name="guardian_name" type="text" value="{{ old('guardian_name') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Enter guardian's full name">
                        @error('guardian_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Relation with Student -->
                    <div>
                        <label for="guardian_relation" class="block text-sm font-medium text-gray-700 mb-1">
                            Relation with Student
                        </label>
                        <input id="guardian_relation" name="guardian_relation" type="text" value="{{ old('guardian_relation') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="e.g., Father, Mother, Guardian">
                        @error('guardian_relation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Guardian Phone (Full Width) -->
                <div>
                    <label for="guardian_contact_no" class="block text-sm font-medium text-gray-700 mb-1">
                        Guardian Contact Number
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
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 text-white py-2.5 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition duration-200 font-medium">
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
