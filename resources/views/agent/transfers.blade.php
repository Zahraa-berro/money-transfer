@extends('layouts.agent')

@section('title', 'Agent Transfers')
@section('header', 'Agent Transfers')

@section('content')
    <!-- Search Section -->
    <div class="stat-card p-6 rounded-2xl mb-6">
        <h2 class="text-xl font-semibold mb-4">Search Transfers</h2>
        <form action="{{ route('agent.search-transfers') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text"
                       name="tracking_code"
                       placeholder="Enter full tracking code..."
                       value="{{ $searchQuery ?? '' }}"
                       class="w-full bg-card-dark border border-purple-700 rounded-xl py-3 px-4 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500"
                       required>
            </div>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition duration-200">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            <a href="{{ route('agent.transfers') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold transition duration-200">
                <i class="fas fa-refresh mr-2"></i>Clear
            </a>
        </form>
        <p class="text-gray-400 text-sm mt-2">Enter the exact tracking code to search for transfers</p>
    </div>

    <!-- Transfers List -->
    <div class="stat-card p-6 rounded-2xl">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">
                @if(isset($searchQuery) && $searchQuery !== '')
                    Search Results for "{{ $searchQuery }}"
                @else
                    Recent Agent Transfers (Last 5)
                @endif
            </h2>
            <span class="text-purple-400">{{ count($agentTransfers) }} transfers found</span>
        </div>

        @if(isset($searchQuery) && $searchQuery === '')
            <!-- Show when page first loads -->
            <div class="text-center py-12">
                <i class="fas fa-search text-4xl text-gray-500 mb-4"></i>
                <p class="text-gray-400 text-lg">Enter a tracking code to search for transfers</p>
                <p class="text-gray-500 text-sm mt-2">Recent transfers will appear here automatically</p>
            </div>
        @elseif(count($agentTransfers) > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-purple-700">
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Tracking Code</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Sender Amount</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Recipient Amount</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Sender</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Recipient</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Current Agent</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Status</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Date</th>
                            <th class="text-left py-3 px-4 text-gray-400 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agentTransfers as $transfer)
                            <tr class="border-b border-purple-800 hover:bg-purple-900/20">
                                <td class="py-3 px-4">
                                    <div class="font-mono text-purple-300">{{ $transfer->tracking_code }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-gray-100">
                                        {{ number_format($transfer->amount, 2) }} {{ $transfer->currency_from }}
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
                                <td class="py-3 px-4 text-gray-200">{{ $transfer->sender->name }}</td>
                                <td class="py-3 px-4 text-gray-200">{{ $transfer->beneficiary->full_name }}</td>
                                <td class="py-3 px-4 text-gray-300">
                                    @if($transfer->agent)
                                        {{ $transfer->agent->store_name }}
                                    @else
                                        <span class="text-yellow-400">Unassigned</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($transfer->status == 'pending')
                                        <span class="status-pending font-semibold">
                                            <i class="fas fa-clock mr-1"></i> Pending
                                        </span>
                                    @elseif($transfer->status == 'completed')
                                        <span class="status-completed font-semibold">
                                            <i class="fas fa-check-circle mr-1"></i> Completed
                                        </span>
                                    @else
                                        <span class="status-cancelled font-semibold">
                                            <i class="fas fa-times-circle mr-1"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-gray-400 text-sm">
                                    {{ $transfer->created_at->format('M j, Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    @if($transfer->status == 'pending')
                                        <form method="POST" action="{{ route('agent.transfer.complete', $transfer->id) }}">
                                            @csrf
                                            <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm font-semibold transition duration-200">
                                                Complete
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('agent.transfer.print', $transfer->id) }}"
                                            class="bg-blue-600 text-white px-3 py-1 rounded">
                                            Print
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif(isset($searchQuery) && $searchQuery !== '')
            <!-- Show when search returns no results -->
            <div class="text-center py-12">
                <i class="fas fa-search text-4xl text-gray-500 mb-4"></i>
                <p class="text-gray-400 text-lg">No transfers found for "{{ $searchQuery }}"</p>
                <p class="text-gray-500 text-sm mt-2">Please check the tracking code and try again</p>
            </div>
        @endif
    </div>
@endsection