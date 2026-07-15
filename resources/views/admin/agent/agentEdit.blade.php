@extends('layouts.admin')

@section('page-title', 'Edit Agent')
@auth
@if(auth()->user()->role === 'admin')
@section('page-content')
<div class="p-6 md:p-10">
    <!-- Page Header -->
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-100">Edit Agent</h1>
        
        <a href="{{ route('admin.agents') }}" 
           class="bg-accent-purple hover:bg-purple-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition duration-200">
            <i class="fas fa-arrow-left me-2"></i> Back to Agents List
        </a>
    </div>

    <!-- Edit Form -->
    <div class="stat-card p-6 rounded-2xl max-w-2xl mx-auto">
        <form action="{{ route('admin.editAgent.update', $agent->id) }}" method="POST">
        @csrf
            
            <div class="space-y-6">
                <!-- Store Name -->
                <div>
                    <label for="store_name" class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-store me-2 text-purple-400"></i>
                        Store Name
                    </label>
                    <input type="text" 
                           name="store_name" 
                           id="store_name"
                           value="{{ old('store_name', $agent->store_name) }}"
                           class="w-full bg-card-dark border border-purple-800 rounded-xl px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                           placeholder="Enter store name"
                           required>
                    @error('store_name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Working Hours -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-clock me-2 text-purple-400"></i>
                        Working Hours
                    </label>
                    <div class="flex space-x-4">
                        <input type="time" 
                            name="opening_time" 
                            value="{{ old('opening_time', \Carbon\Carbon::parse($agent->opening_time)->format('H:i')) }}"
                            class="w-1/2 bg-card-dark border border-purple-800 rounded-xl px-4 py-3 text-gray-100 focus:ring-2 focus:ring-purple-500"
                            required>
                        <input type="time" 
                            name="closing_time" 
                            value="{{ old('closing_time', \Carbon\Carbon::parse($agent->closing_time)->format('H:i')) }}"
                            class="w-1/2 bg-card-dark border border-purple-800 rounded-xl px-4 py-3 text-gray-100 focus:ring-2 focus:ring-purple-500"
                            required>
                    </div>
                    @error('start_time') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    @error('end_time') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>


                

                <!-- Commission Rate -->
                <div>
                    <label for="commission_rate" class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-percent me-2 text-purple-400"></i>
                        Commission Rate (%)
                    </label>
                    <input type="number" 
                           name="commission_rate" 
                           id="commission_rate"
                           step="0.01"
                           min="0"
                           max="100"
                           value="{{ old('commission_rate', $agent->commission_rate) }}"
                           class="w-full bg-card-dark border border-purple-800 rounded-xl px-4 py-3 text-gray-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                           placeholder="Enter commission rate"
                           required>
                    @error('commission_rate')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Agent Info -->
                <div class="bg-card-dark p-4 rounded-xl border border-purple-800">
                    <h3 class="text-lg font-semibold text-gray-300 mb-3">Current Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400">Store Name:</span>
                            <p class="text-gray-100">{{ $agent->store_name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-400">Working Hours:</span>
                            <p class="text-gray-100">{{ \Carbon\Carbon::parse($agent->opening_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($agent->closing_time)->format('H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-400">Commission Rate:</span>
                            <p class="text-gray-100">{{ $agent->commission_rate }}%</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-between items-center pt-6 border-t border-purple-800">
                    <a href="{{ route('admin.viewAgent', $agent->id) }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold transition duration-200 flex items-center">
                        <i class="fas fa-eye me-2"></i> View Agent
                    </a>
                    
                    <div class="flex space-x-4">
                        <!-- Cancel Button -->
                        <a href="{{ route('admin.agents') }}" 
                           class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-6 py-3 rounded-xl font-semibold transition duration-200 flex items-center">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        
                        <!-- Submit Button -->
                        <button type="submit" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-400 px-6 py-3 rounded-xl font-semibold transition duration-200 flex items-center">
                            <i class="fas fa-save me-2"></i> Update Agent
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="fixed top-4 right-4 bg-green-500/20 border border-green-500 text-green-400 px-6 py-4 rounded-xl shadow-lg">
        <div class="flex items-center">
            <i class="fas fa-check-circle me-3"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif
    
</div>
<script>
// Auto-hide success message after 5 seconds
@if(session('success'))
setTimeout(() => {
    const successMessage = document.querySelector('.fixed.top-4');
    if (successMessage) {
        successMessage.style.transition = 'opacity 0.5s ease';
        successMessage.style.opacity = '0';
        setTimeout(() => successMessage.remove(), 500);
    }
}, 5000);
@endif
</script>
@endif
<style>
.bg-accent-purple {
    background-color: #7c3aed;
}
.bg-card-dark {
    background-color: #1f093d;
}
.stat-card {
    background-color: #2e0d65;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    border: 1px solid #4c1d95;
}
input:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.5);
}
</style>
@endauth
@endsection