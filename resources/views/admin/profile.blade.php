@extends('layouts.admin')

@section('page-title', 'Admin Profile')

@section('extra-css')
<style>
    /* Custom styles synchronized with the dashboard.html file */
    .sidebar-dark {
        background-color: #1f0a4d; /* Slightly lighter purple for inputs */
    }

    /* Using color definitions from dashboard.html script for consistency */
    .text-accent-red { color: #ef4444; }
    .bg-accent-purple { background-color: #7c3aed; }
    .hover\:bg-purple-600:hover { background-color: #6d28d9; } /* Slightly darker accent */
    .focus\:ring-purple-500 { --tw-ring-color: #8b5cf6; }
    .border-purple-700 { border-color: #7c3aed; } /* Using accent for stronger border focus */
    .border-purple-800 { border-color: #4c1d95; } /* Darker border for dividers */

    /* Style for date input to match dark theme */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); /* Makes the calendar icon white */
        cursor: pointer;
    }

    /* Custom select arrow */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
</style>
@endsection

@section('page-content')
<div class="flex justify-between items-end mb-8">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-100">Admin Profile</h1>
    <span class="text-purple-400 text-sm font-medium">Manage Your Account</span>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="mb-6 p-4 bg-green-600/20 border border-green-500 text-green-300 rounded-xl">
        {{ session('success') }}
    </div>
@endif

<!-- Profile Update Form Container -->
<div class="max-w-6xl mx-auto stat-card p-8 md:p-12 rounded-2xl shadow-xl">

    <h2 class="text-2xl font-semibold mb-8 text-purple-300 border-b border-purple-800 pb-3">Personal Details</h2>

    <!-- Profile Display Header -->
    <div class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-8 mb-10 pb-6 border-b border-purple-800">
        <img
            src="https://placehold.co/80x80/7c3aed/ffffff?text={{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}"
            alt="Admin Profile"
            class="rounded-full w-20 h-20 object-cover border-4 border-purple-400 flex-shrink-0"
        >
        <div class="grid grid-cols-2 md:grid-cols-3 gap-y-2 gap-x-6 w-full">
            <!-- Full Name -->
            <div>
                <p class="text-xs font-medium text-gray-400">Full Name</p>
                <p class="text-xl font-bold text-gray-100">{{ $admin->name ?? 'ADMIN' }}</p>
            </div>
            <!-- Role -->
            <div>
                <p class="text-xs font-medium text-gray-400">Role</p>
                <p class="text-xl font-bold text-purple-400">{{ $admin->role ?? 'Super Admin' }}</p>
            </div>
            <!-- Country -->
            <div>
                <p class="text-xs font-medium text-gray-400">Country</p>
                <p class="text-sm text-gray-300">{{ $admin->country ?? 'United States' }}</p>
            </div>
            <!-- Email -->
            <div>
                <p class="text-xs font-medium text-gray-400">Email</p>
                <p class="text-sm text-gray-300">{{ $admin->email ?? 'admin@example.com' }}</p>
            </div>
            <!-- Phone Number -->
            <div>
                <p class="text-xs font-medium text-gray-400">Phone</p>
                <p class="text-sm text-gray-300">{{ $admin->phone ?? '+1 (555) 123-4567' }}</p>
            </div>
            <!-- Status -->
            <div>
                <p class="text-xs font-medium text-gray-400">Status</p>
                <p class="text-sm text-green-400">Active</p>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        <h3 class="text-xl font-semibold mb-6 text-gray-100">Update Profile Information</h3>

        <!-- Two-Column Form Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-10">
            
            <!-- Column 1: Core Details -->
            <div>
                <!-- Name Field -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $admin->name) }}"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                        required
                    >
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Email Field (Display Only) -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email Address (Cannot be changed)</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ $admin->email }}"
                        class="w-full bg-sidebar-dark text-gray-500 border border-purple-700 rounded-xl py-3 px-4 transition duration-200 cursor-not-allowed"
                        disabled
                    >
                </div>

                <!-- Phone Number Field -->
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        value="{{ old('phone', $admin->phone) }}"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                        required
                    >
                    @error('phone')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Column 2: Additional Details -->
            <div>
                <!-- Country Field -->
                <div class="mb-6">
                    <label for="country" class="block text-sm font-medium text-gray-400 mb-2">Country</label>
                    <select
                       
                        name="country"
                        id="country"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 appearance-none"
                        required
                    >
                        <option value="{{ old('country', $admin->country) }}" selected>{{ old('country', $admin->country) }}</option>
                        <option value="United States" {{ old('country', $admin->country) == 'United States' ? 'selected' : '' }}>United States</option>
                        <option value="United Kingdom" {{ old('country', $admin->country) == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                        <option value="Canada" {{ old('country', $admin->country) == 'Canada' ? 'selected' : '' }}>Canada</option>
                        <option value="Australia" {{ old('country', $admin->country) == 'Australia' ? 'selected' : '' }}>Australia</option>
                        <option value="Germany" {{ old('country', $admin->country) == 'Germany' ? 'selected' : '' }}>Germany</option>
                        <option value="France" {{ old('country', $admin->country) == 'France' ? 'selected' : '' }}>France</option>
                        <option value="Japan" {{ old('country', $admin->country) == 'Japan' ? 'selected' : '' }}>Japan</option>
                        <option value="Brazil" {{ old('country', $admin->country) == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                        <option value="India" {{ old('country', $admin->country) == 'India' ? 'selected' : '' }}>India</option>
                        <option value="China" {{ old('country', $admin->country) == 'China' ? 'selected' : '' }}>China</option>
                        <option value="South Africa" {{ old('country', $admin->country) == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                        <option value="Mexico" {{ old('country', $admin->country) == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                        <option value="Italy" {{ old('country', $admin->country) == 'Italy' ? 'selected' : '' }}>Italy</option>
                        <option value="Spain" {{ old('country', $admin->country) == 'Spain' ? 'selected' : '' }}>Spain</option>
                        <option value="Netherlands" {{ old('country', $admin->country) == 'Netherlands' ? 'selected' : '' }}>Netherlands</option>
                        <option value="Switzerland" {{ old('country', $admin->country) == 'Switzerland' ? 'selected' : '' }}>Switzerland</option>
                        <option value="Sweden" {{ old('country', $admin->country) == 'Sweden' ? 'selected' : '' }}>Sweden</option>
                        <option value="Norway" {{ old('country', $admin->country) == 'Norway' ? 'selected' : '' }}>Norway</option>
                        <option value="Denmark" {{ old('country', $admin->country) == 'Denmark' ? 'selected' : '' }}>Denmark</option>
                        <option value="Finland" {{ old('country', $admin->country) == 'Finland' ? 'selected' : '' }}>Finland</option>
                        <option value="New Zealand" {{ old('country', $admin->country) == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                        <option value="Singapore" {{ old('country', $admin->country) == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                        <option value="South Korea" {{ old('country', $admin->country) == 'South Korea' ? 'selected' : '' }}>South Korea</option>
                        <option value="United Arab Emirates" {{ old('country', $admin->country) == 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                        <option value="Saudi Arabia" {{ old('country', $admin->country) == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                    </select>
                    @error('country')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role Field -->
                <div class="mb-6">
                    <label for="role" class="block text-sm font-medium text-gray-400 mb-2">Role</label>
                    <select
                        name="role"
                        id="role"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 appearance-none"
                        required
                    >
                        <option value="admin" {{ old('role', $admin->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ old('role', $admin->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="agent" {{ old('role', $admin->role) == 'agent' ? 'selected' : '' }}>Agent</option>
                    </select>
                    @error('role')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gender Field -->
                <div class="mb-6">
                    <label for="gender" class="block text-sm font-medium text-gray-400 mb-2">Gender</label>
                    <select
                        name="gender"
                        id="gender"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 appearance-none"
                        required
                    >
                        <option value="male" {{ old('gender', $admin->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $admin->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $admin->gender) == 'other' ? 'selected' : '' }}>Other</option>
                        <option value="prefer_not_to_say" {{ old('gender', $admin->gender) == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                    </select>
                    @error('gender')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- DOB Field -->
                <div class="mb-6">
                    <label for="dob" class="block text-sm font-medium text-gray-400 mb-2">Date of Birth</label>
                    <input
                        type="date"
                        name="dob"
                        id="dob"
                        value="{{ old('dob', $admin->dob) }}"
                        class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                        required
                    >
                    @error('dob')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>
        
        <div class="border-t border-purple-800 my-8"></div>

        <h2 class="text-2xl font-semibold mb-8 text-purple-300 border-b border-purple-800 pb-3">Update Password</h2>

        <!-- Password Fields -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-10">
            <!-- Current Password Field -->
            <div class="mb-6">
                <label for="current_password" class="block text-sm font-medium text-gray-400 mb-2">Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                    placeholder="Enter current password"
                >
            </div>

            <!-- New Password Field -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-400 mb-2">New Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                    placeholder="Enter new password"
                >
                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm New Password Field -->
            <div class="mb-8">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-400 mb-2">Confirm New Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="w-full bg-sidebar-dark text-gray-200 border border-purple-700 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                    placeholder="Confirm new password"
                >
            </div>
        </div>

        <!-- Update Profile Button -->
        <div class="flex justify-end mt-4">
            <button
                type="submit"
                class="px-8 py-3 bg-accent-purple text-white font-bold rounded-xl shadow-lg hover:bg-purple-600 transition duration-300 focus:outline-none focus:ring-4 focus:ring-purple-500/50"
            >
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@section('extra-js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add any profile-specific JavaScript here
        console.log('Profile page loaded');
        
        // Example: Add real-time validation or enhancements
        const countrySelect = document.getElementById('country');
        if (countrySelect) {
            countrySelect.addEventListener('change', function() {
                console.log('Country selected:', this.value);
            });
        }
    });
</script>
@endsection