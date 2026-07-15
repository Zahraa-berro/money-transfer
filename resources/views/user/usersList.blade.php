@extends('layouts.admin')

@section('page-title', 'Users List')

@section('page-content')
<div class="p-6 md:p-10">
    <!-- Page Header -->
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-100">View Users</h1>

    </div>

    
    <!-- Users Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        @foreach ($users as $user)
        <div class="stat-card p-6 rounded-2xl hover:transform hover:-translate-y-1 transition-all duration-300 hover:shadow-xl">
            <!-- User Info -->
            <div class="flex flex-col h-full">
                <!-- User Name and Role -->
                <div class="flex justify-between items-start mb-3">
                    <a href="{{ route('admin.users.view', $user->id) }}" class="text-decoration-none">
                        <h3 class="text-xl font-semibold text-gray-100 hover:text-purple-300 transition duration-200">
                            {{ $user->name }}
                        </h3>
                    </a>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                        {{ $user->role === 'admin' ? 'bg-red-500/20 text-red-400' : 
                           ($user->role === 'agent' ? 'bg-purple-500/20 text-purple-400' : 
                           'bg-blue-500/20 text-blue-400') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <!-- User Info -->
                <div class="space-y-2 mb-4 flex-grow">
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-envelope w-4 mr-2"></i>
                        <span class="truncate">{{ $user->email }}</span>
                    </div>
                    @if($user->phone)
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-phone w-4 mr-2"></i>
                        <span>{{ $user->phone }}</span>
                    </div>
                    @endif
                    @if($user->country)
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                        <span>{{ $user->country }}</span>
                    </div>
                    @endif
                    <div class="flex items-center text-gray-400 text-sm">
                        <i class="fas fa-calendar-alt w-4 mr-2"></i>
                        <span>Joined {{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <!-- Admin Actions -->
                @auth
                @if(auth()->user()->role === 'admin')
                <div class="flex justify-between items-center pt-4 mt-auto border-t border-purple-800">
                    

                    <!-- Delete Button -->
                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-3 py-2 rounded-lg text-sm font-semibold transition duration-200"
                                onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');"
                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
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

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="stat-card p-4 rounded-2xl mb-8">
        <div class="flex justify-center">
            {{ $users->links() }}
        </div>
    </div>
    @endif

    <!-- Empty State -->
    @if($users->count() === 0)
    <div class="stat-card p-8 rounded-2xl text-center">
        <div class="py-8">
            <i class="fas fa-users fa-4x text-purple-400 mb-4 opacity-50"></i>
            <h3 class="text-2xl font-semibold text-gray-300 mb-2">No Users Found</h3>
            <p class="text-gray-400 mb-6">
                @if(request()->has('query'))
                No users match your search criteria.
                @else
                There are no users in the database yet.
                @endif
            </p>
            @if(request()->has('query'))
            <a href="{{ route('admin.users.list') }}" 
               class="bg-accent-purple hover:bg-purple-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition duration-200">
                <i class="fas fa-arrow-left me-2"></i> Back to All Users
            </a>
            @endif
        </div>
    </div>
    @endif
</div>

<style>
.stat-card {
    background-color: #2e0d65;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}

.bg-accent-purple {
    background-color: #7c3aed;
}

.bg-card-dark {
    background-color: #2e0d65;
}
</style>
@endsection