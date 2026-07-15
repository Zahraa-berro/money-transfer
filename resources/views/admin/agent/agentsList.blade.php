@extends('layouts.admin')

@section('page-title', 'Agents List')

@section('page-content')
<div class="p-6 md:p-10">
    <!-- Page Header -->
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-100">View Agents</h1>
        
            <a href="{{ route('admin.agents.requests') }}" 
               class="bg-accent-purple hover:bg-purple-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition duration-200">
                <i class="fas fa-home me-2"></i> view Agents Requests
            </a>
    </div>

    <!-- Search Card -->
    <div class="stat-card p-6 rounded-2xl mb-6">
        <form action="{{ route('admin.agents.search') }}" method="GET" class="mb-0">
            <div class="relative">
                <input type="text" 
                       name="query" 
                       class="w-full bg-card-dark text-gray-300 placeholder-gray-500 rounded-xl py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 border border-purple-800"
                       placeholder="Search agents by location..."
                       value="{{ request('query') }}"
                       aria-label="Search agents">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
            </div>
            <div class="flex justify-between items-center mt-3">
                <small class="text-gray-400">
                    <i class="fas fa-info-circle me-1"></i>
                    Search an agent by location
                </small>
                <button class="bg-accent-purple hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition duration-200" type="submit">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>

    

    <!-- Agents Grid -->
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
                        <i class="fas fa-clock w-4 mr-2"></i>
                        <span>{{ \Carbon\Carbon::parse($agent->opening_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($agent->closing_time)->format('H:i') }}</span>

                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                        <span>{{ $agent->location->location_name ?? 'Location not set' }}</span>
                    </div>
                </div>
                <!-- Admin Actions -->
                @auth
                @if(auth()->user()->role === 'admin')
                <div class="flex justify-between items-center pt-4 mt-auto border-t border-purple-800">
                    <!-- Edit Button -->
                    <a href="{{ route('admin.editAgent.display', $agent->id) }}"
                    class="bg-yellow-500/20 hover:bg-yellow-500/30 text-yellow-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.deleteAgent', $agent->id) }}" method="POST" class="inline">
                        @csrf
                          @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200"
                                onclick="return confirm('Are you sure you want to delete this agent? This action cannot be undone.');"
                                {{ $agent->id === auth()->id() ? 'disabled' : '' }}>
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

    <!-- Empty State -->
    @if($agents->count() === 0)
    <div class="stat-card p-8 rounded-2xl text-center">
        <div class="py-8">
            <i class="fas fa-user-friends fa-4x text-purple-400 mb-4 opacity-50"></i>
            <h3 class="text-2xl font-semibold text-gray-300 mb-2">No Agents Available</h3>
            <p class="text-gray-400 mb-6">There are no agents in the database yet.</p>
           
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
</style>
@endsection