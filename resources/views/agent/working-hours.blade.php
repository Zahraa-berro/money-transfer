@extends('layouts.agent')

@section('title', 'Working Hours')
@section('header', 'Working Hours')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="stat-card p-6 rounded-2xl">
        <h2 class="text-xl font-semibold mb-6">Manage Working Hours</h2>
        
        @if(session('success'))
            <div class="bg-green-600 text-white p-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-600 text-white p-3 rounded-lg mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Current Schedule Display -->
        <div class="mb-8 p-4 bg-purple-900/30 rounded-xl">
            <h3 class="text-lg font-semibold text-purple-300 mb-3">Current Schedule</h3>
            <div class="text-center">
                <p class="text-gray-400 text-sm">All Week (Monday - Sunday)</p>
                <p class="text-2xl font-bold text-white mt-2">
                    {{ $agent->opening_time ? \Carbon\Carbon::parse($agent->opening_time)->format('g:i A') : 'Not set' }} - 
                    {{ $agent->closing_time ? \Carbon\Carbon::parse($agent->closing_time)->format('g:i A') : 'Not set' }}
                </p>
                <p class="text-sm text-gray-400 mt-2">
                    @if($agent->opening_time && $agent->closing_time)
                        @php
                            $opening = \Carbon\Carbon::parse($agent->opening_time);
                            $closing = \Carbon\Carbon::parse($agent->closing_time);
                            $hours = $opening->diffInHours($closing);
                        @endphp
                        Total working hours: <span class="text-purple-300 font-semibold">{{ $hours }} hours daily</span>
                    @else
                        <span class="text-red-400">Hours not set</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Update Form -->
        <form action="{{ route('agent.working-hours.update') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Opening Time -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">
                        Opening Time <span class="text-red-400">*</span>
                    </label>
                    <input type="time" 
                           name="opening_time" 
                           value="{{ old('opening_time', $agent->opening_time ? \Carbon\Carbon::parse($agent->opening_time)->format('H:i') : '08:00') }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           required>
                    <p class="text-gray-400 text-xs mt-1">Store opening time</p>
                </div>

                <!-- Closing Time -->
                <div>
                    <label class="block text-gray-300 text-sm font-medium mb-2">
                        Closing Time <span class="text-red-400">*</span>
                    </label>
                    <input type="time" 
                           name="closing_time" 
                           value="{{ old('closing_time', $agent->closing_time ? \Carbon\Carbon::parse($agent->closing_time)->format('H:i') : '20:00') }}"
                           class="w-full bg-gray-800 border border-purple-700 rounded-xl py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                           required>
                    <p class="text-gray-400 text-xs mt-1">Store closing time</p>
                </div>
            </div>

            <!-- Quick Presets -->
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-3">Quick Presets</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <button type="button" class="quick-preset bg-gray-700 hover:bg-blue-600 text-white py-2 px-4 rounded-lg text-sm transition duration-200" data-open="08:00" data-close="20:00">
                        🏪 Standard (8AM - 8PM)
                    </button>
                    <button type="button" class="quick-preset bg-gray-700 hover:bg-blue-600 text-white py-2 px-4 rounded-lg text-sm transition duration-200" data-open="09:00" data-close="17:00">
                        💼 Business (9AM - 5PM)
                    </button>
                    <button type="button" class="quick-preset bg-gray-700 hover:bg-blue-600 text-white py-2 px-4 rounded-lg text-sm transition duration-200" data-open="07:00" data-close="22:00">
                        🌙 Extended (7AM - 10PM)
                    </button>
                    <button type="button" class="quick-preset bg-gray-700 hover:bg-blue-600 text-white py-2 px-4 rounded-lg text-sm transition duration-200" data-open="06:00" data-close="18:00">
                        🌅 Early (6AM - 6PM)
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-semibold transition duration-200">
                Update Working Hours
            </button>
        </form>

        <!-- Status Indicator -->
        <div class="mt-6 p-4 rounded-xl 
            @if($agent->opening_time && $agent->closing_time)
                {{ \Carbon\Carbon::now()->between(
                    \Carbon\Carbon::parse($agent->opening_time), 
                    \Carbon\Carbon::parse($agent->closing_time)
                ) ? 'bg-green-900/20' : 'bg-red-900/20' }}
            @else
                bg-gray-900/20
            @endif">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-semibold 
                        @if($agent->opening_time && $agent->closing_time)
                            {{ \Carbon\Carbon::now()->between(
                                \Carbon\Carbon::parse($agent->opening_time), 
                                \Carbon\Carbon::parse($agent->closing_time)
                            ) ? 'text-green-300' : 'text-red-300' }}
                        @else
                            text-gray-300
                        @endif
                        mb-1">
                        @if(!$agent->opening_time || !$agent->closing_time)
                            ⚪ Hours Not Set
                        @elseif(\Carbon\Carbon::now()->between(
                            \Carbon\Carbon::parse($agent->opening_time), 
                            \Carbon\Carbon::parse($agent->closing_time)
                        ))
                            🟢 Currently Open
                        @else
                            🔴 Currently Closed
                        @endif
                    </h4>
                    <p class="text-sm text-gray-400">
                        Based on your schedule and local time
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-300">
                        {{ now()->format('l, g:i A') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quick preset buttons
        document.querySelectorAll('.quick-preset').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelector('input[name="opening_time"]').value = this.dataset.open;
                document.querySelector('input[name="closing_time"]').value = this.dataset.close;
            });
        });
    });
</script>
@endsection