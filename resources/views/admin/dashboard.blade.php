@extends('layouts.admin')

@section('page-title', 'Admin Dashboard')

@section('page-content')
<div class="flex justify-between items-end mb-8">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-100">Dashboard</h1>
    <span class="text-purple-400 text-sm font-medium">Money Transfer App</span>
</div>

<!-- Statistic Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    

    <!-- Card 3: Total Volume -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-start mb-4">
            <h2 class="text-lg font-medium text-gray-300">Volume Transferred</h2>
            <div class="p-2 bg-green-600/30 rounded-full text-green-400">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
        </div>
        <p class="text-4xl font-extrabold text-gray-50 mb-2">${{ number_format($stats['total_volume'], 2) }}</p>
        <div class="flex items-center text-sm">
            <i class="fas fa-arrow-up text-green-400 mr-2"></i>
            <span class="text-green-400 font-semibold">Completed transfers</span>
        </div>
    </div>

    <!-- Card 4: Total Agents -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-start mb-4">
            <h2 class="text-lg font-medium text-gray-300">Total Agents</h2>
            <a href="{{route('admin.agents')}}" class="p-2 bg-purple-600/30 rounded-full text-purple-400">
                <i class="fas fa-user-circle text-xl"></i>
            </a>
        </div>
        <p class="text-4xl font-extrabold text-gray-50 mb-2">{{ $agentCount }}</p>
        <div class="flex items-center text-sm">
            <i class="fas fa-users text-purple-400 mr-2"></i>
            <span class="text-purple-400 font-semibold">Registered agents</span>
        </div>
    </div>
    

    <!-- Card 7: Total Fees -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-start mb-4">
            <h2 class="text-lg font-medium text-gray-300">Total Fees</h2>
            <div class="p-2 bg-indigo-600/30 rounded-full text-indigo-400">
                <i class="fas fa-percentage text-xl"></i>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-50 mb-2">${{ number_format($stats['total_fees'], 2) }}</p>
        <div class="flex items-center text-sm">
            <span class="text-gray-400">Revenue generated</span>
        </div>
    </div>
</div>

<!-- Transfer Statistics -->
<div class="stat-card p-6 rounded-2xl">
    <h2 class="text-xl font-semibold mb-6 text-gray-100">Transfer Statistics</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Status Distribution -->
        <div class="bg-gray-700/30 rounded-lg p-4">
            <h3 class="font-medium text-gray-300 mb-4">Status Distribution</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Completed</span>
                    <span class="font-semibold text-green-400">{{ $stats['completed_transfers'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Pending</span>
                    <span class="font-semibold text-yellow-400">{{ $stats['pending_transfers'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Rejected</span>
                    <span class="font-semibold text-red-400">{{ $stats['rejected_transfers'] }}</span>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="bg-gray-700/30 rounded-lg p-4">
            <h3 class="font-medium text-gray-300 mb-4">Performance</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Success Rate</span>
                    <span class="font-semibold text-blue-400">
                        @if($stats['total_transfers'] > 0)
                            {{ number_format(($stats['completed_transfers'] / $stats['total_transfers']) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Total Volume</span>
                    <span class="font-semibold text-green-400">${{ number_format($stats['total_volume'], 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Total Fees</span>
                    <span class="font-semibold text-indigo-400">${{ number_format($stats['total_fees'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-gray-700/30 rounded-lg p-4">
            <h3 class="font-medium text-gray-300 mb-4">Quick Stats</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Total Transfers</span>
                    <span class="font-semibold text-gray-100">{{ $stats['total_transfers'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Avg. Amount</span>
                    <span class="font-semibold text-gray-100">
                        @if($stats['completed_transfers'] > 0)
                            ${{ number_format($stats['total_volume'] / $stats['completed_transfers'], 2) }}
                        @else
                            $0.00
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Agents</span>
                    <span class="font-semibold text-gray-100">{{ $agentCount }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.quick-action-card:hover .fa-exchange-alt,
.quick-action-card:hover .fa-clock,
.quick-action-card:hover .fa-download,
.quick-action-card:hover .fa-user-circle {
    transform: scale(1.1);
    transition: transform 0.2s ease-in-out;
}

.stat-card {
    background: linear-gradient(135deg, rgba(45, 55, 72, 0.6), rgba(74, 85, 104, 0.3));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>
@endsection