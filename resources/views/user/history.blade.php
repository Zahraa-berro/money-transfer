@extends('layouts.user')

@section('title', 'Transaction History')
@section('page-title', 'Transaction History')

@section('page-content')

<div class="history-container">

    <!-- FILTERS -->
    <form method="GET" action="{{ route('user.history') }}" class="filters">

        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" name="search" placeholder="Search by user or country..."
                   value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">All</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <!-- NEW: Incoming / Outgoing Filter -->
        <div class="filter-group">
            <label>Type</label>
            <select name="direction">
                <option value="">All</option>
                <option value="incoming" {{ request('direction')=='incoming' ? 'selected' : '' }}>Incoming</option>
                <option value="outgoing" {{ request('direction')=='outgoing' ? 'selected' : '' }}>Outgoing</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Date From</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}">
        </div>

        <div class="filter-group">
            <label>Date To</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}">
        </div>

        <button type="submit" class="page-btn">Filter</button>
    </form>


    <!-- TABLE -->
    <div class="history-table">
        <table>
            <thead>
                <tr>
                    <th class="icon-col"></th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Country</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>

            @forelse($transfers as $t)
                @php
                    $isOutgoing = $t->sender_id == auth()->id();
                    $isIncoming = $t->beneficiary->account_id == auth()->id();
                @endphp

                <tr>
                    <td class="icon-col">
                        @if($isOutgoing)
                            <i class="fas fa-arrow-up" style="color:#ef4444;" title="Sent"></i>
                        @elseif($isIncoming)
                            <i class="fas fa-arrow-down" style="color:#10b981;" title="Received"></i>
                        @endif
                    </td>

                    <td>{{ optional($t->initiated_at)->format('Y-m-d') }}</td>

                    <td>
                        @if($isOutgoing)
                            {{ $t->beneficiary->full_name ?? $t->beneficiary->account->name }}
                        @else
                            {{ $t->sender->name }}
                        @endif
                    </td>

                    <td>
                        @if($isOutgoing)
                            {{ $t->beneficiary->country ?? $t->beneficiary->account->country }}
                        @else
                            {{ $t->sender->country ?? '—' }}
                        @endif
                    </td>

                    {{-- UPDATED AMOUNT --}}
                    <td>
                        @if($isOutgoing)
                            <span style="color:#ef4444; font-weight:600;">
                                - {{ currency_symbol($t->currency_from ?? 'USD') }}
                                {{ number_format($t->amount + $t->fee, 2) }}
                            </span>
                        @elseif($isIncoming)
                            <span style="color:#10b981; font-weight:600;">
                                + {{ currency_symbol($t->currency_to ?? 'USD') }}
                                {{ number_format($t->converted_amount, 2) }}
                            </span>
                        @endif
                    </td>

                    <td>
                        @switch($t->payout_method)
                            @case('bank') Bank Transfer @break
                            @case('cash') Cash Pickup @break
                            @case('wallet') E-Wallet @break
                            @case('agent') Agent Payout @break
                            @default -
                        @endswitch
                    </td>

                    <td>
                        <span class="status {{ strtolower($t->status) }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('user.transfer.details', $t->id) }}" class="details-btn">
                            Details
                        </a>
                    </td>


                </tr>

            @empty
                <tr>
                    <td colspan="7" class="text-center">No transactions found</td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $transfers->links() }}
    </div>

</div>


<!-- FIXED CSS -->
<style>

.history-container {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-top: 30px;
    min-height: calc(100vh - 100px);        /* ← FIX HERE */
}

.filters {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.filter-group { display:flex; flex-direction:column; }

input, select {
    padding: 8px 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
}

.page-btn {
    border: none;
    padding: 8px 16px;
    cursor: pointer;
    height: 42px;
    align-self: flex-end;

    background:#2563eb;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}
.page-btn:hover {
    background:#1d4ed8;
}

/* TABLE */
.history-table table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.history-table th,
.history-table td {
    padding: 14px 10px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
    white-space: nowrap;
}
.details-btn {
    background:#2563eb;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}
.details-btn:hover {
    background:#1d4ed8;
}

.icon-col {
    width: 40px;
    text-align: center;
}
.pagination svg {
    width: 20px !important;
    height: 20px !important;
    display: inline;
}

.status.completed { background:#dcfce7;color:#15803d;padding:4px 8px;border-radius:5px; }
.status.pending { background:#fef9c3;color:#854d0e;padding:4px 8px;border-radius:5px; }
.status.rejected { background:#fee2e2;color:#b91c1c;padding:4px 8px;border-radius:5px; }

.pagination { margin-top: 20px; }

</style>

@endsection
