@extends('layouts.user')

@section('title', 'Transfer Details')
@section('page-title', 'Transfer Details')

@section('page-content')

<div class="transfer-wrapper">

    <!-- Header -->
    <div class="header-banner">
        <a href="{{ route('user.history') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to History
        </a>

        <div class="header-text">
            <h2>Transfer {{ $transfer->tracking_code }}</h2>
            <p>View all transaction information, sender, recipient, and payment details.</p>
        </div>

        <a href="{{ route('user.transfer.receipt', $transfer->id) }}" class="print-btn">
            <i class="fas fa-download"></i> Download Receipt
        </a>
    </div>


    <!-- Transaction Summary -->
    <div class="summary-card">

        <div class="summary-box left-box">
            <h3>Total Deducted</h3>
            <div class="amount">
                {{ currency_symbol($transfer->currency_from) }}
                {{ number_format($transfer->total_amount, 2) }}
            </div>
            <p class="subtext">Including fees</p>
        </div>

        <div class="summary-divider"></div>

        <div class="summary-box">
            <h3>Status</h3>
            <span class="badge {{ strtolower($transfer->status) }}">
                {{ ucfirst($transfer->status) }}
            </span>
        </div>

        <div class="summary-box">
            <h3>Payout Method</h3>
            <span class="badge method">
                {{ ucfirst($transfer->payout_method) }}
            </span>
        </div>

    </div>

    <!-- GRID LAYOUT -->
    <div class="details-grid">

        <!-- GENERAL CARD -->
        <div class="details-card">
            <h3><i class="fas fa-info-circle"></i> General Information</h3>

            <div class="info-grid">
                <div><label>Tracking Code</label><span>{{ $transfer->tracking_code }}</span></div>
                <div><label>Initiated At</label><span>{{ optional($transfer->initiated_at)->format('Y-m-d H:i') }}</span></div>
                <div><label>Completed At</label><span>{{ optional($transfer->completed_at)->format('Y-m-d H:i') ?? '—' }}</span></div>
                <div><label>Created</label><span>{{ $transfer->created_at->format('Y-m-d H:i') }}</span></div>
                <div><label>Updated</label><span>{{ $transfer->updated_at->format('Y-m-d H:i') }}</span></div>
            </div>
        </div>

        <!-- SENDER -->
        <div class="details-card">
            <h3><i class="fas fa-user"></i> Sender</h3>

            <div class="info-grid">
                <div><label>Name</label><span>{{ $transfer->sender->name }}</span></div>
                <div><label>Country</label><span>{{ $transfer->sender->country ?? '—' }}</span></div>
                <div><label>User ID</label><span>{{ $transfer->sender_id }}</span></div>
            </div>
        </div>

        <!-- BENEFICIARY -->
        <div class="details-card">
            <h3><i class="fas fa-user-friends"></i> Beneficiary</h3>

            <div class="info-grid">
                <div><label>Name</label>
                    <span>{{ $transfer->beneficiary->full_name ?? $transfer->beneficiary->account->name }}</span>
                </div>
                <div><label>Country</label>
                    <span>{{ $transfer->beneficiary->country ?? $transfer->beneficiary->account->country }}</span>
                </div>
                <div><label>Beneficiary ID</label><span>{{ $transfer->beneficiary_id }}</span></div>
            </div>
        </div>

        <!-- AGENT -->
        @if($transfer->agent_id)
        <div class="details-card">
            <h3><i class="fas fa-store"></i> Agent</h3>

            <div class="info-grid">
                <div><label>Agent Name</label><span>{{ $transfer->agent->store_name }}</span></div>
                <div><label>Agent ID</label><span>{{ $transfer->agent_id }}</span></div>
            </div>
        </div>
        @endif

        <!-- AMOUNT & CONVERSION -->
        <div class="details-card wide">
            <h3><i class="fas fa-wallet"></i> Amount & Conversion</h3>

            <div class="info-grid large">

                <div>
                    <label>Amount Sent</label>
                    <span>{{ currency_symbol($transfer->currency_from) }}
                          {{ number_format($transfer->amount, 2) }}</span>
                </div>

                <div>
                    <label>Fee</label>
                    <span>{{ currency_symbol($transfer->currency_from) }}
                          {{ number_format($transfer->fee, 2) }}</span>
                </div>

                <div>
                    <label>Total Deducted</label>
                    <span class="highlight">
                        {{ currency_symbol($transfer->currency_from) }}
                        {{ number_format($transfer->total_amount, 2) }}
                    </span>
                </div>

                <div>
                    <label>Currency From</label>
                    <span>{{ $transfer->currency_from }}</span>
                </div>

                <div>
                    <label>Currency To</label>
                    <span>{{ $transfer->currency_to }}</span>
                </div>

                <div>
                    <label>Exchange Rate</label>
                    <span>{{ number_format($transfer->exchange_rate, 4) }}</span>
                </div>

                @if($transfer->currency_from !== $transfer->currency_to)
                <div>
                    <label>Converted Amount</label>
                    <span class="highlight">
                        {{ currency_symbol($transfer->currency_to) }}
                        {{ rtrim(rtrim(number_format($transfer->amount * $transfer->exchange_rate, 8), '0'), '.') }}
                    </span>
                </div>
                @endif

            </div>
        </div>

    </div>

</div>


<style>

/* OUTER WRAPPER */
.transfer-wrapper {
    padding: 25px 0;
}

/* HEADER BANNER */
.header-banner h2 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}
.header-banner p {
    margin: 5px 0 0;
    font-size: 14px;
    opacity: .85;
}
/* BACK BUTTON */
.back-btn {
    background: rgba(255,255,255,0.15);
    padding: 9px 15px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    gap: 6px;
    width: 50%;
}
.back-btn:hover {
    background: rgba(255,255,255,0.25);
}

/* CENTER HEADER TEXT (so Back & Print stay at edges) */
.header-banner {
    display: grid;
    grid-template-columns: 140px 1fr 200px;
    align-items: center;
    padding: 25px 30px;
    border-radius: 14px;
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    margin-bottom: 35px;
}
.header-text h2 {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
}
.header-text p {
    margin: 5px 0 0;
    font-size: 14px;
    opacity: .85;
}


/* PRINT BUTTON */
.print-btn {
    background: rgba(255,255,255,0.15);
    padding: 10px 18px;
    border-radius: 8px;
    color: white;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.2);
    text-decoration: none;
    font-size: 15px;
    text-align: center;
}
.print-btn:hover {
    background: rgba(255,255,255,0.25);
}

/* SUMMARY CARD */
.summary-card {
    display: flex;
    background: #ffffff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    margin-bottom: 35px;
    align-items: center;
    gap: 30px;
}
.summary-box h3 {
    margin-bottom: 8px;
    font-size: 16px;
    font-weight: 600;
}
.amount {
    font-size: 26px;
    font-weight: 700;
}
.subtext {
    font-size: 12px;
    opacity: .7;
}
.summary-divider {
    width: 1px;
    background: #e5e7eb;
    height: 60px;
}
.badge {
    padding: 5px 10px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
}
.badge.completed { background:#dcfce7;color:#15803d; }
.badge.pending { background:#fef9c3;color:#854d0e; }
.badge.rejected { background:#fee2e2;color:#b91c1c; }
.badge.method { background:#dbeafe;color:#1d4ed8; }

/* GRID */
.details-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

/* CARD */
.details-card {
    background: #ffffff;
    padding: 22px 25px;
    border-radius: 14px;
    box-shadow: 0 1px 10px rgba(0,0,0,0.05);
}
.details-card.wide {
    grid-column: span 2;
}
.details-card h3 {
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 700;
    display:flex;
    align-items:center;
    gap:10px;
}

/* INFO GRID */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}
.info-grid.large { grid-template-columns: repeat(3, 1fr); }
.info-grid label {
    font-size: 13px;
    color: #6b7280;
}
.info-grid span {
    display: block;
    margin-top: 4px;
    font-size: 15px;
    font-weight: 600;
}
.highlight {
    color:#2563eb;
    font-weight:700;
}

/* RESPONSIVE */
@media(max-width:900px) {
    .details-grid { grid-template-columns: 1fr; }
    .details-card.wide { grid-column: span 1; }
    .info-grid.large { grid-template-columns: repeat(2,1fr); }
}

</style>

@endsection
