@extends('layouts.admin')

@section('page-title', 'Agent Requests')
@auth
@if(auth()->user()->role === 'admin')
@section('page-content')
<div class="p-6 md:p-10">
    <!-- Page Header -->
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-100">View Agent Requests</h1>
        
        <a href="{{ route('admin.agents') }}" 
           class="bg-accent-purple hover:bg-purple-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition duration-200">
            <i class="fas fa-arrow-left me-2"></i> Back to Agents List
        </a>
    </div>

    <!-- Agent Requests Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        @foreach ($agentRequests as $request)
        <div class="stat-card p-6 rounded-2xl hover:transform hover:-translate-y-1 transition-all duration-300 hover:shadow-xl">
            <!-- Agent Request Info -->
            <div class="flex flex-col h-full">
                <!-- Store Name -->
                <div class="mb-3">
                    <h3 class="text-xl font-semibold text-gray-100">
                        {{ $request->store_name }}
                    </h3>
                </div>

                <!-- Request Info -->
                <div class="space-y-2 mb-4 flex-grow">
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-user w-4 mr-2"></i>
                        <span>{{ $request->user->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-envelope w-4 mr-2"></i>
                        <span>{{ $request->user->email ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-clock w-4 mr-2"></i>
                        <span>{{ \Carbon\Carbon::parse($request->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($request->end_time)->format('H:i') }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                        <span>{{ $request->location->location_name ?? 'Location not set' }}</span>
                    </div>
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-percent w-4 mr-2"></i>
                        <span>Commission: {{ $request->commission_rate ?? '0' }}%</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-hourglass-half w-4 mr-2 text-yellow-400"></i>
                        <span class="text-yellow-400">
                            Status: {{ $request->status ?? 'Pending' }}
                        </span>
                    </div>
                </div>
                
                <!-- Admin Actions for Requests -->
                <div class="flex justify-between items-center pt-4 mt-auto border-t border-purple-800">
                    <!-- Approve Button -->
                    <form action="{{ route('admin.agent.requests.approve', ['id' => $request->id]) }}" method="POST" class="inline">
                        @csrf
                        @method('post')
                        <button type="submit" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200"
                                onclick="return confirm('Are you sure you want to approve this agent request?');">
                            <i class="fas fa-check me-1"></i> Approve
                        </button>
                    </form>

                    <!-- Reject Button -->
                    <form action="{{ route('admin.agent.requests.reject', ['id' => $request->id]) }}" method="POST" class="inline">
                        @csrf
                        @method('post')
                        <button type="submit" 
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200"
                                onclick="return confirm('Are you sure you want to reject this agent request?');">
                            <i class="fas fa-times me-1"></i> Reject
                        </button>
                    </form>

                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($agentRequests->count() === 0)
    <div class="stat-card p-8 rounded-2xl text-center">
        <div class="py-8">
            <i class="fas fa-inbox fa-4x text-purple-400 mb-4 opacity-50"></i>
            <h3 class="text-2xl font-semibold text-gray-300 mb-2">No Pending Requests</h3>
            <p class="text-gray-400 mb-6">There are no pending agent requests at the moment.</p>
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
@endif
@endauth
@endsection