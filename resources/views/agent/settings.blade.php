@extends('layouts.agent')

@section('title', 'Settings')
@section('header', 'Settings')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="stat-card p-6 rounded-2xl">
        <h2 class="text-xl font-semibold mb-6">Account Settings</h2>

        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Profile Settings -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">👤 Profile Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Full Name</label>
                    <input type="text" 
                           value="{{ auth()->user()->name }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Email Address</label>
                    <input type="email" 
                           value="{{ auth()->user()->email }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
            </div>
        </div>

        <!-- Business Information -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">🏪 Business Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Store Name</label>
                    <input type="text" 
                           value="{{ $agent->store_name ?? 'Not set' }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Commission Rate</label>
                    <input type="text" 
                           value="{{ $agent->commission_rate ?? 0 }}%"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
            </div>
        </div>

        <!-- Working Hours Summary -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">🕒 Working Hours</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Opening Time</label>
                    <input type="text" 
                           value="{{ $agent->opening_time ? \Carbon\Carbon::parse($agent->opening_time)->format('g:i A') : 'Not set' }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Closing Time</label>
                    <input type="text" 
                           value="{{ $agent->closing_time ? \Carbon\Carbon::parse($agent->closing_time)->format('g:i A') : 'Not set' }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('agent.working-hours') }}" 
                   class="text-purple-400 hover:text-purple-300 text-sm font-medium">
                    ✏️ Edit Working Hours
                </a>
            </div>
        </div>

        <!-- Location Summary -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">📍 Store Location</h3>
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">Current Location</label>
                    <input type="text" 
                           value="{{ $agent->location ? 'Lat: ' . number_format($agent->location->location_lat, 6) . ', Lng: ' . number_format($agent->location->location_lng, 6) : 'Not set' }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           readonly>
                </div>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('agent.location') }}" 
                   class="text-purple-400 hover:text-purple-300 text-sm font-medium">
                    🗺️ Update Location
                </a>
            </div>
        </div>

        <!-- Account Actions -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">⚙️ Account Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('agent.working-hours') }}" 
                   class="bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl text-center font-semibold transition duration-200">
                    🕒 Manage Working Hours
                </a>
                <a href="{{ route('agent.location') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-xl text-center font-semibold transition duration-200">
                    🗺️ Update Location
                </a>
            </div>
        </div>

        <!-- Security Section -->
        <div class="mb-8 p-4 bg-yellow-900/20 rounded-xl">
            <h3 class="text-lg font-semibold text-yellow-300 mb-4">🔒 Security</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Last Login</span>
                    <span class="text-gray-400 text-sm">
                        {{ auth()->user()->last_login_at ? \Carbon\Carbon::parse(auth()->user()->last_login_at)->format('M j, Y H:i') : 'Never' }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Account Created</span>
                    <span class="text-gray-400 text-sm">
                        {{ auth()->user()->created_at->format('M j, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="p-4 bg-purple-900/20 rounded-xl">
            <h3 class="text-lg font-semibold text-purple-300 mb-4">📊 Quick Stats</h3>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="text-gray-400 text-sm">Total Transfers</p>
                    <p class="text-xl font-bold text-white">{{ $totalTransfers ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Total Commission</p>
                    <p class="text-xl font-bold text-green-400">${{ number_format($totalCommission ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection