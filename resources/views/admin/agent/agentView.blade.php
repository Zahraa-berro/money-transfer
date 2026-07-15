@extends('layouts.admin')

@section('page-title', 'Agent Details')

@auth
@if(auth()->user()->role === 'admin')
@section('page-content')
<div class="p-6 md:p-10 min-h-screen ">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-100 mb-2">Agent Details</h1>
            <p class="text-gray-400">Manage and view agent information</p>
        </div>
        
        <a href="{{ route('admin.agents') }}" 
           class="bg-accent-purple hover:bg-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition duration-200 flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Back to Agents List
        </a>
    </div>

    <!-- Main Content Grid -->
    <div class="space-y-6">
        
        <!-- Primary Information Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Store Information Card -->
            <div class="stat-card p-6 rounded-2xl lg:col-span-2">
                <div class="flex items-center mb-6 pb-4 border-b border-purple-800">
                    <div class="bg-purple-500/20 p-3 rounded-lg mr-4">
                        <i class="fas fa-store text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-100">Store Information</h2>
                        <p class="text-gray-400 text-sm">Basic store details and settings</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <!-- Store Name -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center">
                            <div class="bg-purple-500/20 p-2 rounded-lg mr-4">
                                <i class="fas fa-signature text-purple-400"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Store Name</h3>
                                <p class="text-lg text-gray-100 mt-1">{{ $agent->store_name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center">
                            <div class="bg-purple-500/20 p-2 rounded-lg mr-4">
                                <i class="fas fa-clock text-purple-400"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Working Hours</h3>
                                <p class="text-lg text-gray-100 mt-1">
                                    {{ \Carbon\Carbon::parse($agent->opening_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($agent->closing_time)->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Commission Rate -->
                    <div class="flex items-center justify-between p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center">
                            <div class="bg-purple-500/20 p-2 rounded-lg mr-4">
                                <i class="fas fa-percent text-purple-400"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Commission Rate</h3>
                                <p class="text-lg text-gray-100 mt-1">{{ $agent->commission_rate }}%</p>
                            </div>
                        </div>
                    </div>

                
                </div>
            </div>

            <!-- Location Information Card -->
            <div class="stat-card p-6 rounded-2xl">
                <div class="flex items-center mb-6 pb-4 border-b border-purple-800">
                    <div class="bg-purple-500/20 p-3 rounded-lg mr-4">
                        <i class="fas fa-map-marker-alt text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-100">Location</h2>
                        <p class="text-gray-400 text-sm">Geographic information</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    @if($agent->location)
                    <!-- Location Coordinates -->
                    <div class="p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center mb-3">
                            <div class="bg-purple-500/20 p-2 rounded-lg mr-3">
                                <i class="fas fa-map-pin text-purple-400"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Coordinates</h3>
                        </div>
                        <div class="bg-gray-900/50 p-3 rounded-lg font-mono text-sm">
                            <div class="text-gray-300">Lat: {{ number_format($agent->location->location_lat, 6) }}</div>
                            <div class="text-gray-300">Lng: {{ number_format($agent->location->location_lng, 6) }}</div>
                        </div>
                    </div>

                    <!-- Formatted Location Name -->
                    <div class="p-4 bg-gray-800/50 rounded-lg">
                        <div class="flex items-center mb-3">
                            <div class="bg-purple-500/20 p-2 rounded-lg mr-3">
                                <i class="fas fa-location-crosshairs text-purple-400"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide">Location Name</h3>
                        </div>
                        <p class="text-gray-100 text-lg bg-gray-900/50 p-3 rounded-lg">
                            {{ $agent->location->location_name ?? 'Coordinates only' }}
                        </p>
                    </div>
                    @else
                    <div class="text-center py-8 bg-gray-800/50 rounded-lg">
                        <div class="bg-purple-500/20 p-4 rounded-full inline-block mb-4">
                            <i class="fas fa-map-marker-alt fa-2x text-gray-500"></i>
                        </div>
                        <p class="text-gray-400 text-lg">No location information available</p>
                        <p class="text-gray-500 text-sm mt-2">Location data not provided</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Secondary Information Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Timestamps Card -->
            <div class="stat-card p-6 rounded-2xl">
                <div class="flex items-center mb-6 pb-4 border-b border-purple-800">
                    <div class="bg-purple-500/20 p-3 rounded-lg mr-4">
                        <i class="fas fa-history text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-100">Timestamps</h2>
                        <p class="text-gray-400 text-sm">Record history and metadata</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                        <span class="text-gray-400 flex items-center gap-2">
                            <i class="fas fa-calendar-plus text-purple-400"></i>
                            Created At:
                        </span>
                        <span class="text-gray-100 font-medium">{{ $agent->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                        <span class="text-gray-400 flex items-center gap-2">
                            <i class="fas fa-edit text-purple-400"></i>
                            Last Updated:
                        </span>
                        <span class="text-gray-100 font-medium">{{ $agent->updated_at->format('M j, Y g:i A') }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                        <span class="text-gray-400 flex items-center gap-2">
                            <i class="fas fa-id-card text-purple-400"></i>
                            Agent ID:
                        </span>
                        <span class="text-gray-100 font-mono font-bold">#{{ $agent->id }}</span>
                    </div>
                    @if($agent->user_id)
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-lg">
                        <span class="text-gray-400 flex items-center gap-2">
                            <i class="fas fa-user text-purple-400"></i>
                            User ID:
                        </span>
                        <span class="text-gray-100 font-mono font-bold">#{{ $agent->user_id }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions Card -->
            <div class="stat-card p-6 rounded-2xl">
                <div class="flex items-center mb-6 pb-4 border-b border-purple-800">
                    <div class="bg-purple-500/20 p-3 rounded-lg mr-4">
                        <i class="fas fa-cogs text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-100">Actions</h2>
                        <p class="text-gray-400 text-sm">Manage this agent</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <!-- Edit Button -->
                    <a href="{{ route('admin.editAgent.display', $agent->id) }}" 
                       class="w-full bg-yellow-500/20 hover:bg-yellow-500/30 border border-yellow-500/30 text-yellow-400 px-6 py-4 rounded-lg font-semibold transition duration-200 flex items-center justify-center gap-3 hover:scale-105 transform transition-transform">
                        <i class="fas fa-edit"></i>
                        Edit Agent Information
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.deleteAgent', $agent->id) }}" method="POST" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-500/20 hover:bg-red-500/30 border border-red-500/30 text-red-400 px-6 py-4 rounded-lg font-semibold transition duration-200 flex items-center justify-center gap-3 hover:scale-105 transform transition-transform disabled:opacity-50 disabled:cursor-not-allowed"
                                onclick="return confirm('Are you sure you want to delete this agent? This action cannot be undone.');"
                                {{ $agent->id === auth()->id() ? 'disabled' : '' }}>
                            <i class="fas fa-trash"></i>
                            Delete Agent
                        </button>
                    </form>

                    
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-accent-purple {
    background-color: #7c3aed;
}

.stat-card {
    background: linear-gradient(135deg, #2e0d65 0%, #1f093d 100%);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    border: 1px solid #4c1d95;
    backdrop-filter: blur(10px);
}

.stat-card:hover {
    border-color: #7c3aed;
    transform: translateY(-5px);
    transition: all 0.3s ease;
    box-shadow: 0 15px 35px rgba(124, 58, 237, 0.2);
}
</style>
@endsection
@endif
@endauth