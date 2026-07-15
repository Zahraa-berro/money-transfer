@extends('layouts.user')

@section('title', 'User Dashboard')
@section('page-title', 'Dashboard')


@section('page-content')

<div class="stats-grid">

    <!-- TOTAL TRANSFERS -->
    <div class="card">
        <a href="{{ route('user.history') }}" class="card-icon-link">
            <i class="fas fa-exchange-alt"></i>
        </a>
        <h3>Total Transfers</h3>
        <p class="value">{{ currency_symbol($currency) }}{{ number_format($totalTransfers, 2) }}</p>
    </div>

    <!-- PENDING -->
    <div class="card">
        <a href="{{ route('user.history', ['status' => 'pending']) }}" class="card-icon-link warning">
            <i class="fas fa-clock"></i>
        </a>
        <h3>Pending Transfers</h3>
        <p class="value">{{ $pendingCount }}</p>
    </div>

    <!-- BENEFICIARIES -->
    <div class="card">
        <a href="{{ route('user.beneficiaries') }}" class="card-icon-link success">
            <i class="fas fa-users"></i>
        </a>
        <h3>Beneficiaries</h3>
        <p class="value">{{ $beneficiaryCount }}</p>
    </div>

    <!-- WALLET -->
    <div class="card">
        <a href="#" onclick="openWalletModal()" class="card-icon-link blue">
            <i class="fas fa-wallet"></i>
        </a>
        <h3>Wallet Balance</h3>
        <p class="value">{{currency_symbol($currency)}}{{ number_format($walletBalance, 2) }}</p>
    </div>

</div> <!-- END OF stats-grid -->


<!-- WALLET MODAL (MUST BE OUTSIDE GRID) -->
<!-- WALLET MODAL -->
<div id="walletModal" class="wallet-modal">
  <div class="wallet-modal-content">

      <h3>Add Funds</h3>

      <input 
        id="wallet-amount"
        type="number" 
        min="1" 
        placeholder="Enter amount (USD)" 
        required
      />

      <!-- STRIPE CARD INPUT -->
      <div id="card-element" style="
          padding:12px;
          background:#f3f4f6;
          border:1px solid #d1d5db;
          border-radius:8px;
          margin-top:15px;">
      </div>

      <button id="wallet-pay-btn">Add Funds</button>

      <button onclick="closeWalletModal()" class="cancel-btn">Cancel</button>

      <div id="wallet-message" style="margin-top:10px; text-align:center; font-size:14px;"></div>

  </div>
</div>





<style>
/* GRID LAYOUT */
/* GRID */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-top: 25px;
}

/* CARD */
.card {
    background: #fff;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    border: 1px solid #e5e7eb;
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

/* TEXT */
.card h3 {
    margin-top: 40px;
    font-size: 17px;
    color: #374151;
    font-weight: 600;
}
.card .value {
    font-size: 22px;
    font-weight: 700;
    margin-top: 6px;
    color: #111827;
}

/* TOP-RIGHT ICON LINK */
.card-icon-link {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #dbeafe;
    color: #1d4ed8;
    display: flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    font-size: 18px;
    transition: background 0.2s ease, transform 0.2s ease;
}
.card-icon-link:hover {
    background: #c7d8f7;
    transform: scale(1.1);
}

.card-icon-link.success {
    background: #dcfce7;
    color: #15803d;
}
.card-icon-link.warning {
    background: #fef9c3;
    color: #b45309;
}
.card-icon-link.blue {
    background: #dbeafe;
    color: #1d4ed8;
}


/* WALLET SPECIAL BUTTON */
.wallet-btn {
    width: 100%;
    padding: 10px 0;
    background: #2563eb;
    color: #fff;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: background 0.2s ease;
}
.wallet-btn:hover {
    background: #1d4ed8;
}

/* WALLET MODAL */
.wallet-modal {
    display: none;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
    z-index: 99;
}

.wallet-modal-content {
    width: 380px;
    background: #fff;
    padding: 25px 28px;
    border-radius: 14px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.25);
    animation: dropIn 0.25s ease;
}

.wallet-modal-content h3 {
    margin: 0 0 15px;
    font-size: 18px;
    color: #1f2937;
}

.wallet-modal-content input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    margin-top: 10px;
    font-size: 14px;
}

.wallet-modal-content button {
    margin-top: 12px;
    width: 100%;
    padding: 11px;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
    font-weight: 600;
    border: none;
}

.wallet-modal-content button[type="submit"] {
    background: #2563eb;
    color: white;
}
.wallet-modal-content button[type="submit"]:hover {
    background: #1f3fbf;
}

.wallet-modal-content button:last-child {
    background: #9ca3af;
    color: white;
}
.wallet-modal-content button:last-child:hover {
    background: #6b7280;
}

/* ANIMATION */
@keyframes dropIn {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

</style>

<script>
  function openWalletModal() {
      document.getElementById('walletModal').style.display = 'flex';
  }
  function closeWalletModal() {
      document.getElementById('walletModal').style.display = 'none';
  }
</script>


<!-- RECENT TRANSFERS -->
<div class="recent-transfers">
  <h2>Recent Transfers</h2>

  <table>
    <thead>
      <tr>
        <th class="icon-col">
          <i class="fas fa-money-check-alt" style="color:#05050565;"></i>
        </th>
        <th class="icon-col"></th>
        <th>Date</th>
        <th>Receiver</th>
        <th>Amount</th>
        <th>Status</th>
      </tr>
    </thead>

    <tbody>
      @forelse($transfers as $transfer)
        @php
          $isOutgoing = $transfer->sender_id == auth()->id();
          $isIncoming = $transfer->beneficiary->account_id == auth()->id();
        @endphp

        <tr>

          {{-- Payout Method --}}
          <td class="icon-col">
            @if($transfer->payout_method == "wallet")
                <i class="fas fa-wallet" style="color:#2563eb;"></i>
            @elseif($transfer->payout_method == "agent")
                <i class="fas fa-hand-holding-usd" style="color:#10b981;"></i>
            @elseif($transfer->payout_method == "bank")
                <i class="fas fa-university" style="color:#f59e0b;"></i>
            @else
                <i class="fas fa-question-circle" style="color:#9ca3af;"></i>
            @endif
          </td>

          {{-- Direction --}}
          <td>
            @if($isOutgoing)
              <i class="fas fa-arrow-up" style="color:#ef4444;"></i>
            @elseif($isIncoming)
              <i class="fas fa-arrow-down" style="color:#10b981;"></i>
            @endif
          </td>

          <td class="icon-col" >{{ $transfer->created_at->format('Y-m-d') }}</td>

          <td class="icon-col">
            {{ $transfer->beneficiary->full_name ?? $transfer->beneficiary->account->name }}
          </td>

          {{-- Amount --}}
          <td class="icon-col">
            @if($isOutgoing)
              <span style="color:#ef4444; font-weight:600;">
                - {{ currency_symbol($currency) }}{{ number_format($transfer->amount + $transfer->fee , 2) }}
              </span>
            @elseif($isIncoming)
              <span style="color:#10b981; font-weight:600;">
                + {{ currency_symbol($currency) }}{{ number_format($transfer->converted_amount, 2) }}
              </span>
            @endif
          </td>

          {{-- Status --}}
          <td class="icon-col">
            @if($transfer->status == 'completed')
              <span class="status success">Completed</span>
            @elseif($transfer->status == 'pending')
              <span class="status pending">Pending</span>
            @else
              <span class="status">Rejected</span>
            @endif
          </td>

        </tr>

      @empty
        <tr>
          <td colspan="6" style="text-align:center;">No recent transfers found</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>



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
    padding: 12px 16px;
    vertical-align: middle;
  }

  thead {
    background-color: #f3f4f6;
  }

  tr:nth-child(even) {
    background-color: #f9fafb;
  }

  /* FIX: Icon Columns */
  /* FIXED ICON COLUMNS */
.icon-col {
    width: 50px !important;
    min-width: 50px !important;
    max-width: 50px !important;
    text-align: center !important;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
}
th, td {
    padding: 12px 16px;
    vertical-align: middle;
}
thead {
    background-color: #f3f4f6;
}
tr:nth-child(even) {
    background-color: #f9fafb;
}

/* Status badges */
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

</style>

@endsection

@section('scripts')
<script src="https://js.stripe.com/v3/"></script>

<script>
const stripe = Stripe("{{ config('services.stripe.key') }}");
const elements = stripe.elements();
const cardElement = elements.create("card");
cardElement.mount("#card-element");

document.getElementById("wallet-pay-btn").addEventListener("click", async () => {
    const amount = document.getElementById("wallet-amount").value;
    const message = document.getElementById("wallet-message");

    if (!amount || amount <= 0) {
        message.textContent = "Enter a valid amount.";
        message.style.color = "red";
        return;
    }

    message.textContent = "Processing…";

    // STEP 1: Create wallet PaymentIntent
    const res = await fetch("/stripe/wallet/create-intent", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ amount })
    });

    const data = await res.json();
    const clientSecret = data.clientSecret;

    // STEP 2: Confirm credit card payment
    const result = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
            card: cardElement,
            billing_details: { name: "{{ auth()->user()->name }}" }
        }
    });

    if (result.error) {
        message.textContent = result.error.message;
        message.style.color = "red";
        return;
    }

    if (result.paymentIntent.status === "succeeded") {
        message.textContent = "Payment successful, updating wallet…";

        // STEP 3: Update wallet balance
        const res2 = await fetch("/stripe/wallet/confirm", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ amount })
        });

        const data2 = await res2.json();

        if (data2.success) {
            message.textContent = "Wallet updated!";
            setTimeout(() => window.location.reload(), 1000);
        }
    }
});

</script>
@endsection