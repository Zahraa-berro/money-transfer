{{-- resources/views/admin/fraud-detection/locked-accounts.blade.php --}}
@extends('layouts.admin')

@section('page-title', 'Locked Accounts')

@section('page-content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-white">Locked Accounts</h1>
        <div class="flex space-x-3">
            @if($lockedUsers->count() > 0)
            <form action="{{ route('admin.fraud-detection.force-unlock-all') }}" method="POST">
                @csrf
                <button type="submit" 
                        onclick="return confirm('Unlock ALL locked accounts? This will reset all offense counts.')"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                    <i class="fas fa-unlock mr-2"></i>
                    Unlock All Accounts
                </button>
            </form>
            @endif
            <a href="{{ route('admin.fraud-detection.index') }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <div class="stat-card rounded-xl p-6">
        @if($lockedUsers->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-white">
                    <thead>
                        <tr class="border-b border-purple-700">
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">User</th>
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">Offense Level</th>
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">Failed Attempts</th>
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">Lock Duration Remaining</th>
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">Last Lock Date</th>
                            <th class="text-left py-3 px-4 text-gray-300 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lockedUsers as $user)
                        <tr class="border-b border-purple-800 hover:bg-purple-900 transition duration-200">
                            <td class="py-3 px-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ $user->email }}</div>
                                        <div class="text-gray-400 text-xs">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $offenseLevel = $user->lock_offense_count;
                                    $badgeColor = $offenseLevel >= 3 ? 'bg-red-500' : ($offenseLevel >= 1 ? 'bg-yellow-500' : 'bg-orange-500');
                                @endphp
                                <span class="{{ $badgeColor }} text-white px-2 py-1 rounded-full text-xs font-medium">
                                    @if($offenseLevel === 0) First Offense
                                    @elseif($offenseLevel === 1) Second Offense
                                    @elseif($offenseLevel === 2) Third Offense
                                    @else Multiple Offenses ({{ $offenseLevel + 1 }})
                                    @endif
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-bold">{{ $user->failed_login_attempts }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($user->requires_admin_unlock)
                                    <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs">Admin Unlock Required</span>
                                @else
                                    <span class="text-gray-300">{{ $user->getLockDurationRemaining() }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-gray-300">
                                {{ $user->last_lock_date ? $user->last_lock_date->format('M j, g:i A') : 'N/A' }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <form action="{{ route('admin.fraud-detection.unlock-account', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                onclick="return confirm('Unlock this account?')"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition duration-200 flex items-center">
                                            <i class="fas fa-unlock mr-1"></i>
                                            Unlock
                                        </button>
                                    </form>
                                    
                                    @if($user->lock_offense_count > 0)
                                    <form action="{{ route('admin.fraud-detection.reset-offense-count', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                onclick="return confirm('Reset offense count? User will start with first offense duration.')"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm transition duration-200 flex items-center">
                                            <i class="fas fa-redo mr-1"></i>
                                            Reset Count
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($lockedUsers->hasPages())
            <div class="mt-6 flex justify-between items-center">
                <div class="text-gray-400 text-sm">
                    Showing {{ $lockedUsers->firstItem() }} to {{ $lockedUsers->lastItem() }} of {{ $lockedUsers->total() }} results
                </div>
                <div class="flex space-x-2">
                    @if($lockedUsers->onFirstPage())
                        <span class="bg-gray-700 text-gray-500 px-3 py-2 rounded cursor-not-allowed">Previous</span>
                    @else
                        <a href="{{ $lockedUsers->previousPageUrl() }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded transition duration-200">Previous</a>
                    @endif

                    @if($lockedUsers->hasMorePages())
                        <a href="{{ $lockedUsers->nextPageUrl() }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded transition duration-200">Next</a>
                    @else
                        <span class="bg-gray-700 text-gray-500 px-3 py-2 rounded cursor-not-allowed">Next</span>
                    @endif
                </div>
            </div>
            @endif
        @else
            <div class="text-center py-8">
                <i class="fas fa-unlock text-4xl text-green-500 mb-3 opacity-50"></i>
                <p class="text-lg text-gray-300">No locked accounts found</p>
                <p class="text-sm text-gray-400 mt-1">All user accounts are currently active and accessible</p>
            </div>
        @endif
    </div>
</div>
@endsection