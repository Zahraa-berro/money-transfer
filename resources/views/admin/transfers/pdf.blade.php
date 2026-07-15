<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transfers Report</title>

    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
        }

        body {
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .title {
            background: #55228F;
            color: #fff;
            padding: 12px;
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .summary-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
            background: #f9f9f9;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            padding: 7px;
            border: 1px solid #999;
            vertical-align: top;
            word-wrap: break-word;
        }

        th {
            background: #ececec;
            font-weight: bold;
            text-align: center;
        }

        td small {
            font-size: 11px;
            color: #666;
        }

        .status-completed { color: #008000; font-weight: bold; }
        .status-pending   { color: #d29b00; font-weight: bold; }
        .status-rejected  { color: #cc0000; font-weight: bold; }

        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="title">TRANSFERS REPORT</div>

<div class="summary-box">
    <strong>Total Transfers:</strong> {{ count($transfers) }} <br>
    <strong>Generated On:</strong> {{ now()->format('Y-m-d H:i') }}
</div>

<table>
    <thead>
        <tr>
            <th style="width: 14%;">Tracking Code</th>
            <th style="width: 18%;">Sender</th>
            <th style="width: 18%;">Beneficiary</th>
            <th style="width: 12%;">Amount</th>
            <th style="width: 14%;">Currency</th>
            <th style="width: 12%;">Commission</th>
            <th style="width: 12%;">Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($transfers as $t)
        <tr>
            <!-- Tracking -->
            <td>{{ $t->tracking_code }}</td>

            <!-- Sender -->
            <td>
                {{ $t->sender->name ?? 'N/A' }} <br>
                <small>{{ $t->sender->email ?? '' }}</small>
            </td>

            <!-- Beneficiary (Wallet or Standard) -->
            <td>
                {{ $t->display_beneficiary }}<br>

                @if($t->payout_method !== 'wallet')
                    <small>{{ $t->beneficiary->country ?? '' }}</small>
                @endif
            </td>

            <!-- Amount -->
            <td>
                <strong>{{ number_format($t->amount, 2) }} {{ $t->currency_from }}</strong><br>
                <small>→ {{ $t->currency_to }}</small>
            </td>

            <!-- Currency -->
            <td>
                From: {{ $t->currency_from }} <br>
                To: {{ $t->currency_to }}
            </td>

            <!-- Commission -->
            <td>
                {{ $t->commission_display ?? 'N/A' }}
            </td>

            <!-- Status -->
            <td>
                <span class="status-{{ strtolower($t->status) }}">
                    {{ ucfirst($t->status) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    © 2025 Money Transfer App — Admin Export
</div>

</body>
</html>
