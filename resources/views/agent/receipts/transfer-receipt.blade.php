<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transfer Receipt</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 30px;
            font-size: 13px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .section-title {
            background: #eeeeee;
            padding: 8px;
            font-size: 15px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table td {
            padding: 6px 4px;
        }

        .label {
            width: 35%;
            font-weight: bold;
            color: #444;
        }

        .value {
            width: 65%;
        }

        .divider {
            margin: 25px 0;
            border-bottom: 1px solid #ccc;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 25px;
            color: #555;
        }
    </style>

</head>
<body>

    <div class="header">
        <h1>Money Transfer Receipt</h1>
        <p>{{ now()->format('M d, Y H:i') }}</p>
    </div>

    <!-- Transfer Details -->
    <div class="section-title">Transfer Information</div>
    <table>
        <tr>
            <td class="label">Tracking Code</td>
            <td class="value">{{ $transfer->tracking_code }}</td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td class="value">{{ ucfirst($transfer->status) }}</td>
        </tr>

        <tr>
            <td class="label">Completed At</td>
            <td class="value">{{ $transfer->completed_at->format('M d, Y H:i') }}</td>
        </tr>

        <tr>
            <td class="label">Payout Method</td>
            <td class="value">Cash Pickup (Agent)</td>
        </tr>
    </table>

    <!-- Amount -->
    <div class="section-title">Amount</div>
    <table>
        <tr>
            <td class="label">Amount Sent</td>
            <td class="value">${{ number_format($transfer->amount, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Fee</td>
            <td class="value">${{ number_format($transfer->fee, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Total Amount</td>
            <td class="value"><strong>
            {{ currency_symbol($transfer->currency_to) }}
            {{ number_format($transfer->amount * $transfer->exchange_rate, 2) }}
        </strong></td>
        </tr>

        <tr>
            <td class="label">Currency</td>
            <td class="value">{{ $transfer->currency_from }} → {{ $transfer->currency_to }}</td>
        </tr>

        <tr>
            <td class="label">Exchange Rate</td>
            <td class="value">{{ $transfer->exchange_rate }}</td>
        </tr>
    </table>

    <!-- Sender -->
    <div class="section-title">Sender Information</div>
    <table>
        <tr>
            <td class="label">Name</td>
            <td class="value">{{ $sender->name }}</td>
        </tr>

        <tr>
            <td class="label">Email</td>
            <td class="value">{{ $sender->email }}</td>
        </tr>

        <tr>
            <td class="label">Phone</td>
            <td class="value">{{ $sender->phone }}</td>
        </tr>
    </table>

    <!-- Beneficiary -->
    <div class="section-title">Recipient Information</div>
    <table>
        <tr>
            <td class="label">Name</td>
            <td class="value">{{ $beneficiary->full_name ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">Country</td>
            <td class="value">{{ $beneficiary->country ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">Phone</td>
            <td class="value">{{ $beneficiary->phone ?? '-' }}</td>
        </tr>
    </table>

    <!-- Agent -->
    <div class="section-title">Agent Information</div>
    <table>
        <tr>
            <td class="label">Agent Name</td>
            <td class="value">{{ $agent->store_name }}</td>
        </tr>

        <tr>
            <td class="label">Location</td>
            <td class="value">{{ $agent->location ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">Agent Code</td>
            <td class="value">{{ $agent->id }}</td>
        </tr>
    </table>

    <div class="footer">
        Thank you for using our money transfer service.
    </div>

</body>
</html>
