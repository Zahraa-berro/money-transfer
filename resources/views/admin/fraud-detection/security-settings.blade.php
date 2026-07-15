{{-- resources/views/admin/fraud-detection/security-settings.blade.php --}}
@extends('layouts.admin')

@section('page-title', 'Security Settings')

@section('page-content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-white">Security Settings</h1>
        <a href="{{ route('admin.fraud-detection.index') }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="stat-card rounded-xl p-6">
        <form method="POST" action="{{ route('admin.security-settings.update') }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Login Security -->
                <div class="col-span-2">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-purple-700 pb-2">Login Security</h3>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="max_failed_login_attempts">
                        Max Failed Login Attempts
                    </label>
                    <input type="number" id="max_failed_login_attempts" name="max_failed_login_attempts" 
                           value="{{ old('max_failed_login_attempts', $settings->max_failed_login_attempts) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="10" required>
                    <p class="text-gray-400 text-xs mt-1">Number of failed attempts before account lock</p>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="reset_offense_after_days">
                        Reset Offense Count After (Days)
                    </label>
                    <input type="number" id="reset_offense_after_days" name="reset_offense_after_days" 
                           value="{{ old('reset_offense_after_days', $settings->reset_offense_after_days) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="30" required>
                    <p class="text-gray-400 text-xs mt-1">Reset user's offense count after this many days</p>
                </div>
            </div>

            <!-- Lock Durations -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="col-span-3">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-purple-700 pb-2">Lock Durations (Minutes)</h3>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="initial_lock_duration">
                        First Offense Duration
                    </label>
                    <input type="number" id="initial_lock_duration" name="initial_lock_duration" 
                           value="{{ old('initial_lock_duration', $settings->initial_lock_duration) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="1440" required>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="second_offense_duration">
                        Second Offense Duration
                    </label>
                    <input type="number" id="second_offense_duration" name="second_offense_duration" 
                           value="{{ old('second_offense_duration', $settings->second_offense_duration) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="1440" required>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="third_offense_duration">
                        Third Offense Duration
                    </label>
                    <input type="number" id="third_offense_duration" name="third_offense_duration" 
                           value="{{ old('third_offense_duration', $settings->third_offense_duration) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="1440" required>
                </div>
            </div>

            <!-- Advanced Settings -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="col-span-2">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-purple-700 pb-2">Advanced Settings</h3>
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="max_auto_lock_duration">
                        Maximum Auto-Lock Duration (Minutes)
                    </label>
                    <input type="number" id="max_auto_lock_duration" name="max_auto_lock_duration" 
                           value="{{ old('max_auto_lock_duration', $settings->max_auto_lock_duration) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           min="1" max="10080" required>
                    <p class="text-gray-400 text-xs mt-1">Maximum duration before requiring admin unlock (max: 7 days)</p>
                </div>

                <div class="flex items-center space-x-6 mt-6">
                    <div class="flex items-center">
                        <input type="checkbox" id="enable_progressive_locking" name="enable_progressive_locking" value="1"
                               {{ $settings->enable_progressive_locking ? 'checked' : '' }}
                               class="w-4 h-4 text-purple-600 bg-card-dark border-purple-600 rounded focus:ring-purple-500">
                        <label for="enable_progressive_locking" class="ml-2 text-gray-300 text-sm">
                            Enable Progressive Locking
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="enable_auto_unlock" name="enable_auto_unlock" value="1"
                               {{ $settings->enable_auto_unlock ? 'checked' : '' }}
                               class="w-4 h-4 text-purple-600 bg-card-dark border-purple-600 rounded focus:ring-purple-500">
                        <label for="enable_auto_unlock" class="ml-2 text-gray-300 text-sm">
                            Enable Automatic Unlock
                        </label>
                    </div>
                </div>
            </div>

            <!-- Custom Messages -->
            <div class="grid grid-cols-1 gap-6 mb-6">
                <div class="col-span-1">
                    <h3 class="text-xl font-bold text-white mb-4 border-b border-purple-700 pb-2">Custom Messages</h3>
                </div>

                @foreach([
                    'failed_login_message' => 'Failed Login Message',
                    'warning_attempts_message' => 'Warning Attempts Message',
                    'account_locked_message' => 'Account Locked Message', 
                    'auto_lock_message' => 'Auto Lock Message',
                    'admin_lock_message' => 'Admin Lock Message',
                    'unverified_account_message' => 'Unverified Account Message',
                    'google_login_message' => 'Google Login Message',
                    'account_deleted_message' => 'Account Deleted Message'
                ] as $field => $label)
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2" for="{{ $field }}">
                        {{ $label }}
                    </label>
                    <input type="text" id="{{ $field }}" name="{{ $field }}" 
                           value="{{ old($field, $settings->$field) }}"
                           class="w-full bg-card-dark border border-purple-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           required>
                </div>
                @endforeach
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.fraud-detection.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition duration-200">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection