@extends('layouts.admin')

@section('page-title', 'User Details - ' . $user->name)

@section('page-content')
<div class="p-6 md:p-10">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.users.list') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition duration-200">
            <i class="fas fa-arrow-left me-2"></i> Back to Users
        </a>
    </div>

    <!-- User Details Card -->
    <div class="stat-card p-6 rounded-2xl max-w-2xl mx-auto">
        <div class="text-center mb-6">
            <div class="w-20 h-20 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-100">{{ $user->name }}</h1>
            <span class="px-3 py-1 rounded-full text-sm font-semibold mt-2 
                {{ $user->role === 'admin' ? 'bg-red-500/20 text-red-400' : 
                   ($user->role === 'agent' ? 'bg-purple-500/20 text-purple-400' : 
                   'bg-blue-500/20 text-blue-400') }}">
                {{ ucfirst($user->role) }}
            </span>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-purple-800">
                <span class="text-gray-400 font-semibold">Email:</span>
                <span class="text-gray-100">{{ $user->email }}</span>
            </div>
            
            @if($user->phone)
            <div class="flex justify-between items-center py-3 border-b border-purple-800">
                <span class="text-gray-400 font-semibold">Phone:</span>
                <span class="text-gray-100">{{ $user->phone }}</span>
            </div>
            @endif
            
            <div class="flex justify-between items-center py-3 border-b border-purple-800">
                <span class="text-gray-400 font-semibold">Member Since:</span>
                <span class="text-gray-100">{{ $user->created_at->format('F d, Y') }}</span>
            </div>
            
            <div class="flex justify-between items-center py-3 border-b border-purple-800">
                <span class="text-gray-400 font-semibold">Last Updated:</span>
                <span class="text-gray-100">{{ $user->updated_at->format('F d, Y') }}</span>
            </div>
        </div>

        <!-- Admin Actions -->
        @if(auth()->user()->role === 'admin')
        <div class="flex justify-center gap-4 mt-6 pt-6 border-t border-purple-800">
           
            
            @if($user->id !== auth()->id())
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
            @endif
        </div>
        @endif
    </div>
</div>

<style>
.stat-card {
    background-color: #2e0d65;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}
</style>
@endsection