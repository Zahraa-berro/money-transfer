@extends('layouts.user')

@section('title', 'User Dashboard')
@section('page-title', 'Dashboard')

@section('page-content')
<div class="stats-grid">
  <div class="card">
    <h3>Total Transfers</h3>
    <p>{{ $totalTransfers }}</p>
  </div>
  <div class="card">
    <h3>Pending Transfers</h3>
    <p>{{ $pendingTransfers }}</p>
  </div>
  <div class="card">
    <h3>Beneficiaries</h3>
    <p>{{ $beneficiariesCount }}</p>
  </div>
  <div class="card">
    <h3>Wallet Balance</h3>
    <p>${{ number_format($walletBalance, 2) }}</p>
  </div>
</div>

@php
  $isOutgoing = $transfer->sender_id == auth()->id();
  $isIncoming = !$isOutgoing && optional($transfer->beneficiary)->account_id == auth()->id();
@endphp

<tr class="{{ $isOutgoing ? 'transfer-out' : 'transfer-in' }}">
    <td>{{ $transfer->created_at->format('Y-m-d') }}</td>

    <td>
        @if($isOutgoing)
            <span class="arrow-out">⬅</span>
            {{ $transfer->beneficiary->full_name ?? 'Unknown' }}
        @else
            <span class="arrow-in">➡</span>
            {{ $transfer->sender->name ?? 'Unknown' }}
        @endif
    </td>

    <td>
        @if($isOutgoing)
            <span class="amount-out">- ${{ number_format($transfer->amount + $transfer->fee, 2) }}</span>
        @else
            <span class="amount-in">+ ${{ number_format($transfer->amount+ $transfer->fee, 2) }}</span>
        @endif
    </td>

    <td>
        <span class="status {{ $transfer->status == 'completed' ? 'success' : 'pending' }}">
            {{ ucfirst($transfer->status) }}
        </span>
    </td>
</tr>


<style>
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
  }

  .card {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    text-align: center;
  }

  .card h3 {
    font-size: 16px;
    color: #6b7280;
    margin-bottom: 8px;
  }

  .card p {
    font-size: 22px;
    font-weight: 600;
    color: #111827;
  }

  .recent-transfers h2 {
    font-size: 18px;
    margin-bottom: 15px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
  }

  th, td {
    text-align: left;
    padding: 12px 16px;
  }

  thead {
    background-color: #f3f4f6;
  }

  tr:nth-child(even) {
    background-color: #f9fafb;
  }

  .status {
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
  }

  .status.success {
    background-color: #dcfce7;
    color: #15803d;
  }

  .status.pending {
    background-color: #fef9c3;
    color: #854d0e;
  }

  /* Row backgrounds */
.transfer-out {
  background-color: #fff5f5; /* light red */
}

.transfer-in {
  background-color: #f0fff4; /* light green */
}

/* Icons */
.arrow-out {
  color: #dc2626; /* red */
  font-weight: bold;
  margin-right: 4px;
}

.arrow-in {
  color: #16a34a; /* green */
  font-weight: bold;
  margin-right: 4px;
}

/* Amount coloring */
.amount-out {
  color: #dc2626; /* red */
  font-weight: bold;
}

.amount-in {
  color: #16a34a; /* green */
  font-weight: bold;
}
</style>
@endsection
