@extends('layouts.admin')

@section('page-title', 'Transfer Details')

@section('page-content')
<div class="flex justify-between items-end mb-8">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-100">Transfer Details</h1>
    <a href="{{ route('admin.transfers.index') }}" class="text-purple-400 hover:text-purple-300 text-sm font-medium transition duration-200">
        ← Back to Transactions
    </a>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-600/20 border border-green-500/30 rounded-xl text-green-400">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Transfer Information -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-100">Transfer Information</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                {{ $transfer->status == 'completed' ? 'bg-green-500/20 text-green-400' : 
                   ($transfer->status == 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 
                   'bg-red-500/20 text-red-400') }}">
                <i class="fas fa-circle text-xs mr-2"></i>
                {{ ucfirst($transfer->status) }}
            </span>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Tracking Code</span>
                <span class="font-semibold text-gray-100">{{ $transfer->tracking_code }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Payout Method</span>
                <span class="font-medium text-purple-400">{{ ucfirst($transfer->payout_method) }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Amount</span>
                <span class="font-bold text-gray-100">{{ number_format($transfer->amount, 2) }} {{ $transfer->currency_from }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Exchange Rate</span>
                <span class="font-medium text-gray-300">1 {{ $transfer->currency_from }} = {{ $transfer->exchange_rate }} {{ $transfer->currency_to }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Fee</span>
                <span class="font-medium text-red-400">{{ number_format($transfer->fee, 2) }} {{ $transfer->currency_from }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Total Amount</span>
                <span class="font-bold text-green-400">{{ number_format($transfer->total_amount, 2) }} {{ $transfer->currency_from }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-600/30">
                <span class="text-gray-400">Initiated At</span>
                <span class="font-medium text-gray-300">{{ $transfer->initiated_at?->format('M j, Y H:i') ?? 'N/A' }}</span>
            </div>
            
            <div class="flex justify-between items-center py-2">
                <span class="text-gray-400">Completed At</span>
                <span class="font-medium text-gray-300">{{ $transfer->completed_at?->format('M j, Y H:i') ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Sender & Beneficiary Information -->
    <div class="space-y-6">
        <!-- Sender Information -->
        <div class="stat-card p-6 rounded-2xl">
            <h2 class="text-xl font-semibold mb-6 text-gray-100">Sender Information</h2>
            
            @if($transfer->sender)
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-100">{{ $transfer->sender->name }}</p>
                        <p class="text-sm text-gray-400">{{ $transfer->sender->email }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-400">Phone:</span>
                        <p class="text-gray-300">{{ $transfer->sender->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-400">User ID:</span>
                        <p class="text-gray-300">#{{ $transfer->sender->id }}</p>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-user-slash text-gray-500 text-3xl mb-2"></i>
                <p class="text-gray-400">Sender information not available</p>
            </div>
            @endif
        </div>

        <!-- Beneficiary Information -->
        <div class="stat-card p-6 rounded-2xl">
            <h2 class="text-xl font-semibold mb-6 text-gray-100">Beneficiary Information</h2>
            
            @if($transfer->beneficiary)
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-600/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-check text-green-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-100">{{ $transfer->beneficiary->first_name }} {{ $transfer->beneficiary->last_name }}</p>
                        <p class="text-sm text-gray-400">{{ $transfer->beneficiary->email ?? 'No email' }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-400">Phone:</span>
                        <p class="text-gray-300">{{ $transfer->beneficiary->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-400">Country:</span>
                        <p class="text-gray-300">{{ $transfer->beneficiary->country ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-user-times text-gray-500 text-3xl mb-2"></i>
                <p class="text-gray-400">Beneficiary information not available</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Agent Information (if available) -->
@if($transfer->agent)
<div class="stat-card p-6 rounded-2xl mb-6">
    <h2 class="text-xl font-semibold mb-6 text-gray-100">Agent Information</h2>
    
    <div class="flex items-center space-x-4">
        <div class="w-12 h-12 bg-purple-600/20 rounded-full flex items-center justify-center">
            <i class="fas fa-store text-purple-400"></i>
        </div>
        <div class="flex-1">
            <p class="font-semibold text-gray-100">{{ $transfer->agent->store_name }}</p>
            <p class="text-sm text-gray-400">Agent ID: #{{ $transfer->agent->id }}</p>
        </div>
        <div class="text-right">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-600/20 text-purple-400">
                <i class="fas fa-percentage mr-1"></i>
                {{ $transfer->agent->commission_rate }}% Commission
            </span>
        </div>
    </div>
</div>
@endif


<!-- Quick Stats -->
<div class="stat-card p-6 rounded-2xl mt-6">
    <h2 class="text-xl font-semibold mb-6 text-gray-100">Transfer Summary</h2>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
            <div class="text-2xl font-bold text-gray-100">{{ number_format($transfer->amount, 2) }}</div>
            <div class="text-sm text-gray-400">Amount</div>
        </div>
        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
            <div class="text-2xl font-bold text-red-400">{{ number_format($transfer->fee, 2) }}</div>
            <div class="text-sm text-gray-400">Fee</div>
        </div>
        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
            <div class="text-2xl font-bold text-green-400">{{ number_format($transfer->total_amount, 2) }}</div>
            <div class="text-sm text-gray-400">Total</div>
        </div>
        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
            <div class="text-2xl font-bold text-purple-400">{{ $transfer->exchange_rate }}</div>
            <div class="text-sm text-gray-400">Exchange Rate</div>
        </div>
    </div>
</div>

<style>
.stat-card {
    background: linear-gradient(135deg, rgba(45, 55, 72, 0.6), rgba(74, 85, 104, 0.3));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>
@endsection