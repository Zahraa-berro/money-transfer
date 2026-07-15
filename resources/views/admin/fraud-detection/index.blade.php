{{-- resources/views/admin/fraud-detection/index.blade.php --}}
@extends('layouts.admin')

@section('page-title', 'Fraud Detection Dashboard')

@section('page-content')
<div class="container mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8">
        <div class="mb-4 lg:mb-0">
            <h1 class="text-3xl font-bold text-white mb-2">Fraud Detection Dashboard</h1>
            <p class="text-gray-300">Monitor and manage security threats in real-time</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.fraud-detection.suspicious-transactions') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Suspicious Transactions
            </a>
            <a href="{{ route('admin.fraud-detection.locked-accounts') }}" 
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-lock mr-2"></i>
                Locked Accounts
            </a>
            <a href="{{ route('admin.security-settings.edit') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-cog mr-2"></i>
                Security Settings
            </a>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Blocked Attempts -->
        <div class="stat-card rounded-xl p-6 border-l-4 border-red-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm font-medium">Total Blocked Attempts</p>
                    <p class="text-2xl font-bold text-white mt-2">{{ $stats['total_blocked'] ?? 0 }}</p>
                </div>
                <div class="bg-red-500 p-3 rounded-full">
                    <i class="fas fa-ban text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Recent Attempts -->
        <div class="stat-card rounded-xl p-6 border-l-4 border-yellow-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm font-medium">Recent Attempts (24h)</p>
                    <p class="text-2xl font-bold text-white mt-2">{{ $stats['recent_attempts'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-500 p-3 rounded-full">
                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Resolved Today -->
        <div class="stat-card rounded-xl p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm font-medium">Resolved Today</p>
                    <p class="text-2xl font-bold text-white mt-2">{{ $stats['resolved_today'] ?? 0 }}</p>
                </div>
                <div class="bg-green-500 p-3 rounded-full">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="stat-card rounded-xl p-6">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm font-medium">Locked Accounts</p>
                    <p class="text-2xl font-bold text-white mt-2">{{ $stats['locked_accounts'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-500 p-3 rounded-full">
                    <i class="fas fa-user-lock text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="stat-card rounded-xl p-6">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-300 text-sm font-medium">Pending Review</p>
                    <p class="text-2xl font-bold text-white mt-2">{{ $stats['pending_review'] ?? 0 }}</p>
                </div>
                <div class="bg-orange-500 p-3 rounded-full">
                    <i class="fas fa-search text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Fraud Attempts Table -->
    <div class="stat-card rounded-xl p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-white">Recent Security Events</h2>
            <span class="bg-purple-600 text-purple-100 text-sm px-3 py-1 rounded-full">
                {{ $fraudAttempts->total() }} total events
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-white">
                <thead>
                    <tr class="border-b border-purple-700">
                        <th class="text-left py-3 px-4 text-gray-300 font-medium">User</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-medium">Type</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-medium">Details</th>
                        <th class="text-left py-3 px-4 text-gray-300 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fraudAttempts as $attempt)
                    <tr class="border-b border-purple-800 hover:bg-purple-900 transition duration-200">
                        <td class="py-3 px-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="font-medium">{{ $attempt->user?->email ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            @php
                                $badgeColors = [
                                    'failed_login_attempts' => 'bg-red-500',
                                    'suspicious_transaction' => 'bg-yellow-500',
                                    'duplicate_transaction' => 'bg-purple-500',
                                    'large_transaction' => 'bg-blue-500',
                                    'account_locked' => 'bg-red-600',
                                    'attempted_login_while_locked' => 'bg-orange-500',
                                    'account_unlocked' => 'bg-green-500',
                                ];
                                $badgeColor = $badgeColors[$attempt->attempt_type] ?? 'bg-gray-500';
                            @endphp
                            <span class="{{ $badgeColor }} text-white px-2 py-1 rounded-full text-xs font-medium">
                                {{ ucfirst(str_replace('_', ' ', $attempt->attempt_type)) }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-gray-300 max-w-xs">
                            {{ Str::limit($attempt->details, 80) }}
                        </td>
                        <td class="py-3 px-4 text-gray-300">
                            {{ $attempt->created_at->format('M j, g:i A') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 px-4 text-center text-gray-400">
                            <i class="fas fa-shield-alt text-4xl mb-3 opacity-50"></i>
                            <p class="text-lg">No security events detected</p>
                            <p class="text-sm mt-1">All systems are secure and running normally</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($fraudAttempts->hasPages())
        <div class="mt-6 flex justify-between items-center">
            <div class="text-gray-400 text-sm">
                Showing {{ $fraudAttempts->firstItem() }} to {{ $fraudAttempts->lastItem() }} of {{ $fraudAttempts->total() }} results
            </div>
            <div class="flex space-x-2">
                @if($fraudAttempts->onFirstPage())
                    <span class="bg-gray-700 text-gray-500 px-3 py-2 rounded cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $fraudAttempts->previousPageUrl() }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded transition duration-200">Previous</a>
                @endif

                @if($fraudAttempts->hasMorePages())
                    <a href="{{ $fraudAttempts->nextPageUrl() }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded transition duration-200">Next</a>
                @else
                    <span class="bg-gray-700 text-gray-500 px-3 py-2 rounded cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection