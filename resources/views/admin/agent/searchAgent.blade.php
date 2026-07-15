@extends('layouts.admin')

@section('page-title', 'Search Agents')

@section('page-content')
<div class="p-6 md:p-10">
    <!-- Page Header -->
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-100">Search Agents</h1>
        <a href="{{ route('admin.agents') }}" 
           class="bg-accent-purple hover:bg-purple-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition duration-200">
            <i class="fas fa-arrow-left me-2"></i> Back to All Agents
        </a>
    </div>

    <!-- Search Card -->
    <div class="stat-card p-6 rounded-2xl mb-6">
        <form action="{{ route('admin.agents.search') }}" method="GET" class="mb-0">
            <div class="relative">
                <input type="text" 
                       name="query" 
                       class="w-full bg-card-dark text-gray-300 placeholder-gray-500 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 border border-purple-800"
                       placeholder="Search agents by location coordinates..."
                       value="{{ $query ?? '' }}"
                       aria-label="Search agents">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
            </div>
            <div class="flex justify-between items-center mt-3">
                <small class="text-gray-400">
                    <i class="fas fa-info-circle me-1"></i>
                    Search by latitude or longitude coordinates (e.g., 40.712776 or -74.005974)
                </small>
                <button class="bg-accent-purple hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition duration-200" type="submit">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>

    <!-- Search Results Header -->
    @if(isset($query))
    <div class="stat-card p-4 rounded-2xl mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-100">
                    Search Results
                    @if($resultsCount > 0)
                    <span class="text-purple-400">({{ $resultsCount }} found)</span>
                    @endif
                </h2>
                <p class="text-gray-400 text-sm mt-1">
                    Searching for: "<span class="text-purple-300">{{ $query }}</span>"
                </p>
            </div>
            @if($resultsCount > 0)
            <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-sm font-semibold">
                {{ $resultsCount }} agent(s) found
            </span>
            @endif
        </div>
    </div>
    @endif

    <!-- Agents Grid -->
    @if(isset($agents) && $agents->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        @foreach ($agents as $agent)
        <div class="stat-card p-6 rounded-2xl hover:transform hover:-translate-y-1 transition-all duration-300 hover:shadow-xl">
            <!-- Agent Info -->
            <div class="flex flex-col h-full">
                <!-- Agent Name -->
                <a href="{{ route('admin.viewAgent', $agent->id) }}" class="text-decoration-none mb-3">
                    <h3 class="text-xl font-semibold text-gray-100 hover:text-purple-300 transition duration-200">
                        {{ $agent->store_name }}
                    </h3>
                </a>

                <!-- Agent Info -->
                <div class="space-y-2 mb-4 flex-grow">
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-user w-4 mr-2"></i>
                        <span>{{ $agent->user->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-clock w-4 mr-2"></i>
                        <span>{{ $agent->working_hours ?? 'Not specified' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                        <span>{{ $agent->location->location_name ?? 'Location not set' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-percent w-4 mr-2"></i>
                        <span>Commission: {{ $agent->commission_rate ?? '0' }}%</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-check-circle w-4 mr-2 {{ $agent->approved ? 'text-green-400' : 'text-yellow-400' }}"></i>
                        <span class="{{ $agent->approved ? 'text-green-400' : 'text-yellow-400' }}">
                            {{ $agent->approved ? 'Approved' : 'Pending Approval' }}
                        </span>
                    </div>
                </div>
                
                <!-- Admin Actions -->
                @auth
                @if(auth()->user()->role === 'admin')
                <div class="flex justify-between items-center pt-4 mt-auto border-t border-purple-800">
                    <!-- Edit Button -->
                    <a href="{{ route('admin.editAgent.update', $agent->id) }}" 
                       class="bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.deleteAgent', $agent->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200"
                                onclick="return confirm('Are you sure you want to delete this agent?');">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
                @endif
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <!-- No Results State -->
    @elseif(isset($query) && $resultsCount === 0)
    <div class="stat-card p-8 rounded-2xl text-center">
        <div class="py-8">
            <i class="fas fa-search fa-4x text-purple-400 mb-4 opacity-50"></i>
            <h3 class="text-2xl font-semibold text-gray-300 mb-2">No Agents Found</h3>
            <p class="text-gray-400 mb-4">No agents found matching your search criteria.</p>
            <p class="text-gray-500 text-sm">
                Try searching with different coordinates or <a href="{{ route('admin.agents') }}" class="text-purple-400 hover:text-purple-300">browse all agents</a>.
            </p>
        </div>
    </div>

    <!-- Initial State (No search performed) -->
    @elseif(!isset($query))
    <div class="stat-card p-8 rounded-2xl text-center">
        <div class="py-8">
            <i class="fas fa-search fa-4x text-purple-400 mb-4 opacity-50"></i>
            <h3 class="text-2xl font-semibold text-gray-300 mb-2">Search Agents by Location</h3>
            <p class="text-gray-400 mb-6">Enter latitude or longitude coordinates to find agents in specific locations.</p>
            <div class="text-left max-w-md mx-auto bg-card-dark p-4 rounded-lg">
                <p class="text-gray-400 text-sm mb-2"><strong>Search examples:</strong></p>
                <ul class="text-gray-500 text-sm space-y-1">
                    <li>• <code class="text-purple-300">40.712776</code> (latitude)</li>
                    <li>• <code class="text-purple-300">-74.005974</code> (longitude)</li>
                    <li>• <code class="text-purple-300">40.71</code> (partial latitude)</li>
                    <li>• <code class="text-purple-300">-74.00</code> (partial longitude)</li>
                </ul>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
.agent-card {
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.agent-card:hover {
    border-color: #7c3aed;
    transform: translateY(-4px);
}

/* Smooth transitions for all interactive elements */
.bg-accent-purple {
    background-color: #7c3aed;
}

.bg-card-dark {
    background-color: #2e0d65;
}

.stat-card {
    background-color: #2e0d65;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}

code {
    background-color: rgba(124, 58, 237, 0.2);
    padding: 2px 6px;
    border-radius: 4px;
    font-family: monospace;
}
</style>
@endsection