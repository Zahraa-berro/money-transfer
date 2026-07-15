@extends('layouts.agent')

@section('title', 'Agent Dashboard')
@section('header', 'Dashboard')

@section('content')
    <!-- Financial Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Today's Earnings -->
        <div class="stat-card p-6 rounded-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300 mb-1">Today's Earnings</p>
                    <p class="text-2xl font-bold text-green-400">${{ number_format($todayCommission ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">From {{ $completedToday ?? 0 }} transfers</p>
                </div>
                <div class="text-green-400">
                    <i class="fas fa-money-bill-wave text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Commission -->
        <div class="stat-card p-6 rounded-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300 mb-1">Total Commission</p>
                    <p class="text-2xl font-bold text-purple-400">${{ number_format($totalCommissionEarned ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">All time earnings</p>
                </div>
                <div class="text-purple-400">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Monthly Volume -->
        <div class="stat-card p-6 rounded-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300 mb-1">Monthly Volume</p>
                    <p class="text-2xl font-bold text-blue-400">${{ number_format($monthlyAmount ?? 0, 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">This month's transfers</p>
                </div>
                <div class="text-blue-400">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Commission Rate -->
        <div class="stat-card p-6 rounded-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-300 mb-1">Commission Rate</p>
                    <p class="text-2xl font-bold text-yellow-400">{{ $agent->commission_rate ?? 0 }}%</p>
                    <p class="text-xs text-gray-400 mt-1">Your rate</p>
                </div>
                <div class="text-yellow-400">
                    <i class="fas fa-percentage text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transfer Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Total Transfers -->
        <div class="stat-card p-6 rounded-2xl">
            <p class="text-sm text-gray-300 mb-1">Total Transfers</p>
            <p class="text-2xl font-bold text-white">{{ $totalTransfers ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">All assigned transfers</p>
        </div>
        
        <!-- Completed Today -->
        <div class="stat-card p-6 rounded-2xl">
            <p class="text-sm text-gray-300 mb-1">Completed Today</p>
            <p class="text-2xl font-bold text-green-400">{{ $completedToday ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">${{ number_format($todayAmount ?? 0, 2) }} processed</p>
        </div>
        
        <!-- Pending Transfers -->
        <div class="stat-card p-6 rounded-2xl">
            <p class="text-sm text-gray-300 mb-1">Pending Transfers</p>
            <p class="text-2xl font-bold text-yellow-400">{{ $pendingTransfers ?? 0 }}</p>
            <p class="text-xs text-gray-400 mt-1">${{ number_format($pendingAmount ?? 0, 2) }} awaiting</p>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Total Processed -->
        <div class="stat-card p-6 rounded-2xl">
            <h3 class="text-lg font-semibold text-white mb-4">💰 Total Money Processed</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Total Amount:</span>
                    <span class="text-xl font-bold text-green-400">${{ number_format($totalCompletedAmount ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Total Fees:</span>
                    <span class="text-lg font-semibold text-blue-400">${{ number_format($totalFeesProcessed ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between items-center border-t border-purple-700 pt-2">
                    <span class="text-gray-300">Your Earnings:</span>
                    <span class="text-lg font-bold text-purple-400">${{ number_format($totalCommissionEarned ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="stat-card p-6 rounded-2xl">
            <h3 class="text-lg font-semibold text-white mb-4">📊 Performance Metrics</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Completion Rate:</span>
                    <span class="text-lg font-semibold text-green-400">
                        @if($totalTransfers > 0)
                            {{ number_format(($completedToday / $totalTransfers) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Avg. Transfer:</span>
                    <span class="text-lg font-semibold text-yellow-400">
                        @if($completedToday > 0)
                            ${{ number_format($todayAmount / $completedToday, 2) }}
                        @else
                            $0.00
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Efficiency:</span>
                    <span class="text-lg font-semibold text-blue-400">
                        @if($totalTransfers > 0)
                            {{ number_format(($completedToday / $totalTransfers) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transfers -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Recent Completed Transfers</h2>
            <span class="text-purple-400 text-sm">Last 5 transactions</span>
        </div>

        @if(!empty($recentTransfers ?? []) && count($recentTransfers) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-purple-700">
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Tracking Code</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Sender Amount</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Recipient Amount</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Recipient</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Fee</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Commission</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransfers as $transfer)
                            <tr class="border-b border-purple-800 hover:bg-purple-900/20">
                                <td class="py-3 px-4">
                                    <div class="font-mono text-purple-300">{{ $transfer->tracking_code }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-gray-100">
                                        ${{ number_format($transfer->amount, 2) }} {{ $transfer->currency_from }}
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-green-400">
                                        {{ number_format($transfer->amount * $transfer->exchange_rate, 2) }} {{ $transfer->currency_to }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        Rate: {{ $transfer->exchange_rate }}
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-gray-200">{{ $transfer->beneficiary->full_name }}</td>
                                <td class="py-3 px-4 text-blue-400">
                                    ${{ number_format($transfer->fee, 2) }}
                                </td>
                                <td class="py-3 px-4 text-green-400 font-semibold">
                                    ${{ number_format($transfer->fee * ($agent->commission_rate / 100), 2) }}
                                </td>
                                <td class="py-3 px-4 text-gray-400 text-sm">
                                    {{ $transfer->completed_at->format('M j, Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-exchange-alt text-4xl text-gray-500 mb-3"></i>
                <p class="text-gray-400">No recent completed transfers</p>
                <p class="text-gray-500 text-sm mt-1">Completed transfers will appear here</p>
            </div>
        @endif
    </div>
@endsection