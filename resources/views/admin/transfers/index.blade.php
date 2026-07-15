@extends('layouts.admin')

@section('page-title', 'All Transfers')

@section('page-content')
<div class="flex justify-between items-end mb-8">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-100">All Transfers</h1>

    <!-- PDF Export Button -->
    <a href="{{ route('admin.transfers.pdf', request()->query()) }}"
       class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center">
        <i class="fas fa-file-pdf mr-2"></i> Export PDF
    </a>
</div>

<!-- Filters -->
<div class="stat-card p-6 rounded-2xl mb-6">
    <form method="GET" class="space-y-4 md:space-y-0 md:grid md:grid-cols-6 md:gap-4">

        <!-- Search -->
        <div class="md:col-span-2">
             Search
            <input type="text" name="search"
                class="w-full bg-gray-700/50 border border-gray-600/30 rounded-lg px-4 py-3 text-gray-100 placeholder-gray-400"
                placeholder="Search transfers..."
                value="{{ request('search') }}">
        </div>

        <!-- Status Filter -->
        <div>
            Status
            <select name="status"
                class="w-full bg-gray-700/50 border border-gray-600/30 rounded-lg px-4 py-3 text-gray-100">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
            </select>
        </div>

        <!-- Method Filter -->
        <div>
            Method
            <select name="payout_method"
                class="w-full bg-gray-700/50 border border-gray-600/30 rounded-lg px-4 py-3 text-gray-100">
                <option value="">All Methods</option>
                <option value="wallet" {{ request('payout_method')=='wallet'?'selected':'' }}>Wallet</option>
                <option value="agent" {{ request('payout_method')=='agent'?'selected':'' }}>Agent</option>
            </select>
        </div>

        <!-- Date From -->
        <div>
            Date From
            <input type="date" name="date_from"
                class="w-full bg-gray-700/50 border border-gray-600/30 rounded-lg px-4 py-3 text-gray-100"
                value="{{ request('date_from') }}"> 
        </div>

        <!-- Date To -->
        <div>
            Date To
            <input type="date" name="date_to"
                class="w-full bg-gray-700/50 border border-gray-600/30 rounded-lg px-4 py-3 text-gray-100"
                value="{{ request('date_to') }}">
        </div>

        <!-- Filter Button -->
        <div>
            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-4 rounded-lg">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
        </div>

    </form>
</div>

<!-- Transfers Table -->
<div class="stat-card p-6 rounded-2xl">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-600/30">
                    <th class="py-4 px-4 text-gray-400">Tracking</th>
                    <th class="py-4 px-4 text-gray-400">Sender</th>
                    <th class="py-4 px-4 text-gray-400">Beneficiary</th>
                    <th class="py-4 px-4 text-gray-400">Amount</th>
                    <th class="py-4 px-4 text-gray-400">Currency</th>
                    <th class="py-4 px-4 text-gray-400">Commission</th>
                    <th class="py-4 px-4 text-gray-400">Method</th>
                    <th class="py-4 px-4 text-gray-400">Status</th>
                    <th class="py-4 px-4 text-gray-400">Date</th>
                    <th class="py-4 px-4 text-gray-400">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transfers as $transfer)
                <tr class="border-b border-gray-600/10 hover:bg-gray-700/20">

                    <td class="py-4 px-4 text-purple-400 font-mono">
                        {{ $transfer->tracking_code }}
                    </td>

                    <td class="py-4 px-4">
                        {{ $transfer->sender->name }}<br>
                        <span class="text-gray-400 text-sm">{{ $transfer->sender->email }}</span>
                    </td>

                    <!-- ✅ FIXED BENEFICIARY BLOCK -->
                    <td class="py-4 px-4">
                        {{ $transfer->display_beneficiary }}<br>

                        @if($transfer->payout_method !== 'wallet')
                            <span class="text-gray-400 text-sm">{{ $transfer->beneficiary->country ?? 'N/A' }}</span>
                        @endif
                    </td>

                    <td class="py-4 px-4 text-white font-bold">
                        {{ number_format($transfer->amount, 2) }}
                    </td>

                    <td class="py-4 px-4 text-gray-300">
                        From: <b>{{ $transfer->currency_from }}</b><br>
                        To: <b>{{ $transfer->currency_to }}</b>
                    </td>

                    <td class="py-4 px-4 text-gray-300">
                        {{ $transfer->commission_display ?? 'N/A' }}
                    </td>

                    <td class="py-4 px-4 text-gray-100">
                        {{ ucfirst($transfer->payout_method) }}
                    </td>

                    <td class="py-4 px-4 text-gray-100">
                        {{ ucfirst($transfer->status) }}
                    </td>

                    <td class="py-4 px-4 text-gray-300">
                        {{ $transfer->created_at->format('M j, Y H:i') }}
                    </td>

                    <td class="py-4 px-4">
                        <a href="{{ route('admin.transfers.show', $transfer->id) }}"
                           class="px-3 py-2 bg-blue-600/20 border border-blue-500/30 rounded-lg text-blue-300 hover:text-blue-200">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-10 text-gray-400">No transfers found</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $transfers->links() }}
    </div>

</div>

@endsection
