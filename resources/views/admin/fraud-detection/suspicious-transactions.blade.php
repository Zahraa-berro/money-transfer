@extends('layouts.admin')

@section('page-title', 'Suspicious Transactions - Admin Approval Required')

@section('page-content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-white">Suspicious Transactions</h1>
        <div class="text-sm text-gray-400">
            Pending Review: {{ $stats['pending_review'] }} | 
            High Risk: {{ $stats['high_risk'] }} |
            Total Reviewed: {{ $stats['total_reviewed'] }}
        </div>
        <a href="{{ route('admin.fraud-detection.index') }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="stat-card rounded-xl p-6">
        @if($transactions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-purple-700">
                            <th class="text-left py-3 px-4 text-gray-300">Transaction</th>
                            <th class="text-left py-3 px-4 text-gray-300">Sender</th>
                            <th class="text-left py-3 px-4 text-gray-300">Amount</th>
                            <th class="text-left py-3 px-4 text-gray-300">Risk Level</th>
                            <th class="text-left py-3 px-4 text-gray-300">Reasons</th>
                            <th class="text-left py-3 px-4 text-gray-300">Date</th>
                            <th class="text-left py-3 px-4 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                        <tr class="border-b border-purple-900 hover:bg-purple-900">
                            <td class="py-3 px-4 text-white">
                                #{{ $transaction->id }}
                            </td>
                            <td class="py-3 px-4 text-white">
                                {{ $transaction->sender->name ?? 'N/A' }}<br>
                                <small class="text-gray-400">{{ $transaction->sender->email ?? 'N/A' }}</small>
                            </td>
                            <td class="py-3 px-4 text-white font-semibold">
                                {{ number_format($transaction->amount, 2) }} {{ $transaction->currency_from }}
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    // Calculate risk level based on score
                                    $riskScore = $transaction->risk_score ?? 0;
                                    if ($riskScore >= 80) {
                                        $riskLevel = 'high';
                                        $badgeClass = 'bg-red-600';
                                    } elseif ($riskScore >= 50) {
                                        $riskLevel = 'medium';
                                        $badgeClass = 'bg-orange-500';
                                    } elseif ($riskScore >= 20) {
                                        $riskLevel = 'low';
                                        $badgeClass = 'bg-yellow-500';
                                    } else {
                                        $riskLevel = 'normal';
                                        $badgeClass = 'bg-green-600';
                                    }
                                @endphp
                                <span class="{{ $badgeClass }} text-white px-2 py-1 rounded text-xs capitalize">
                                    {{ $riskLevel }} ({{ $riskScore }})
                                </span>
                            </td>
                            <td class="py-3 px-4 text-gray-300 text-sm">
                                @if($transaction->fraud_detection_reasons && is_array($transaction->fraud_detection_reasons) && count($transaction->fraud_detection_reasons) > 0)
                                    <ul class="list-disc list-inside text-xs">
                                        @foreach($transaction->fraud_detection_reasons as $reason)
                                            <li>{{ $reason }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-gray-500">
                                        @if($transaction->fraud_detection_reasons === null)
                                            No risk factors detected
                                        @elseif(empty($transaction->fraud_detection_reasons))
                                            No specific reasons
                                        @else
                                            No risk assessment data
                                        @endif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-gray-300 text-sm">
                                {{ $transaction->created_at->format('M j, Y g:i A') }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex space-x-2">
                                    <form method="POST" action="{{ route('admin.fraud-detection.review-transaction', $transaction->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action_type" value="approve">
                                        <button type="submit" 
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition duration-200"
                                                onclick="return confirm('Approve this transaction?')">
                                            Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.fraud-detection.review-transaction', $transaction->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action_type" value="reject">
                                        <button type="submit" 
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200"
                                                onclick="return confirm('Reject and flag as fraud?')">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $transactions->links() }}
            </div>
        @else
            <div class="text-center py-8 text-gray-400">
                No suspicious transactions requiring review!
                <p class="text-sm mt-2">All transactions have been automatically classified as safe or already reviewed.</p>
            </div>
        @endif
    </div>
</div>
@endsection