<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #111;
            margin: 30px 35px;
            line-height: 1.45;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }
        .header .meta {
            margin-top: 5px;
            font-size: 13px;
            color: #6b7280;
        }
        .tracking {
            font-weight: bold;
            color: #111827;
            font-size: 14px;
        }

        /* SECTION */
        .section {
            margin-bottom: 30px;
        }
        .section h3 {
            font-size: 16px;
            color: #1d4ed8;
            margin-bottom: 8px;
            border-left: 4px solid #1d4ed8;
            padding-left: 8px;
        }

        /* TABLES */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        td {
            padding: 6px 4px;
            vertical-align: top;
        }
        td:first-child {
            width: 30%;
            font-weight: bold;
            color: #374151;
        }
        td:last-child {
            color: #111;
        }

        /* BOX SECTION (like cards) */
        .box {
            border: 1px solid #d1d5db;
            padding: 12px 14px;
            border-radius: 8px;
            background: #f9fafb;
            margin-top: 10px;
        }

        /* FEES */
        .fee-line {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 13px;
        }
        .fee-total {
            padding-top: 6px;
            margin-top: 6px;
            border-top: 1px solid #d1d5db;
            font-weight: bold;
            font-size: 14px;
        }
        .breakdown {
            margin-top: 4px;
            font-size: 12px;
            color: #6b7280;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h2>Money Transfer Receipt</h2>

        <p class="meta">
            <strong>Tracking Code:</strong>
            <span class="tracking">{{ $transfer->tracking_code }}</span>
        </p>

        <p class="meta">
            Date: {{ $transfer->created_at->format('Y-m-d H:i') }}
        </p>
    </div>

    <!-- SENDER -->
    <div class="section">
        <h3>Sender Details</h3>

        <table>
            <tr>
                <td>Name</td>
                <td>{{ $sender->name }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{ $sender->email }}</td>
            </tr>
            <tr>
                <td>Currency</td>
                <td>{{ $transfer->currency_from }}</td>
            </tr>
        </table>
    </div>

    <!-- BENEFICIARY -->
    <div class="section">
        <h3>Beneficiary Details</h3>

        <table>
            <tr>
                <td>Name</td>
                <td>{{ $beneficiary->full_name ?? $beneficiary->account->name }}</td>
            </tr>
            <tr>
                <td>Country</td>
                <td>{{ $beneficiary->country ?? '—' }}</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>{{ $beneficiary->phone ?? '—' }}</td>
            </tr>
            <tr>
                <td>Currency</td>
                <td>{{ $transfer->currency_to }}</td>
            </tr>
        </table>
    </div>

    <!-- TRANSFER INFO -->
    <div class="section">
        <h3>Transfer Details</h3>

        @php
            $converted = round($transfer->amount * $transfer->exchange_rate, 2);
        @endphp

        <div class="box">
            <table>
                <tr>
                    <td>Amount Sent</td>
                    <td>{{ currency_symbol($transfer->currency_from) }}{{ number_format($transfer->amount, 2) }}</td>
                </tr>

                <tr>
                    <td>Exchange Rate</td>
                    <td>1 {{ $transfer->currency_from }} = {{ number_format($transfer->exchange_rate, 4) }} {{ $transfer->currency_to }}</td>
                </tr>

                <tr>
                    <td>Amount Received</td>
                    <td>{{ currency_symbol($transfer->currency_to) }}{{ number_format($converted, 2) }}</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>{{ ucfirst($transfer->status) }}</td>
                </tr>

                <tr>
                    <td>Payout Method</td>
                    <td>{{ ucfirst($transfer->payout_method) }}</td>
                </tr>

                @if($agent)
                <tr>
                    <td>Agent</td>
                    <td>{{ $agent->store_name }}</td>
                </tr>
                @endif

                <tr>
                    <td>Notes</td>
                    <td>{{ $transfer->notes ?? '—' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FEES -->
    <div class="section">
        <h3>Fee Breakdown</h3>

        @if($transfer->fee > 0)

        <div class="box">
            <div class="fee-line">
                <span>Fixed Fee</span>
                <span>{{ currency_symbol($transfer->currency_from) }}{{ number_format($fixedFeeInSender, 2) }}</span>
            </div>

            <div class="fee-line">
                <span>Percentage Fee</span>
                <span>{{ currency_symbol($transfer->currency_from) }}{{ number_format($percentageFeeAmount, 2) }}</span>
            </div>

            <div class="fee-total">
                Total Fee: {{ currency_symbol($transfer->currency_from) }}{{ number_format($transfer->fee, 2) }}
            </div>

            <div class="fee-total">
                Total Debited: {{ currency_symbol($transfer->currency_from) }}{{ number_format($transfer->total_amount, 2) }}
            </div>

            <div class="breakdown">
                {{ $breakdown }}
            </div>
        </div>

        @else
            <p>No fees applied.</p>
        @endif
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Please keep this receipt for your records.</p>
        <p>&copy; {{ date('Y') }} Money Transfer App</p>
    </div>

</body>
</html>
