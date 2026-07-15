<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Agent Requests Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 20px;
        }

        /* Title */
        h1 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 20px;
            color: #2a2a2a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Summary Box */
        .summary-box {
            padding: 10px;
            border: 1px solid #aaa;
            background: #f8f8f8;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .summary-row {
            margin-bottom: 4px;
        }

        .summary-label {
            font-weight: bold;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #333;
            color: #fff;
            padding: 8px;
            border: 1px solid #444;
            font-size: 12px;
            text-align: center;
            text-transform: uppercase;
        }

        td {
            padding: 8px;
            border: 1px solid #888;
            font-size: 11px;
        }

        tr:nth-child(even) {
            background: #f4f4f4;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>

<body>

<h1>Agent Requests Report</h1>

<!-- Summary Information -->
<div class="summary-box">

    <div class="summary-row">
        <span class="summary-label">Date Range:</span>
        {{ $from ?? '—' }} to {{ $to ?? '—' }}
    </div>

    <div class="summary-row">
        <span class="summary-label">Total Requests:</span>
        {{ count($agentRequests) }}
    </div>

</div>

<!-- Table -->
<table>
    <thead>
        <tr>
            <th style="width: 8%;">ID</th>
            <th style="width: 25%;">User</th>
            <th style="width: 30%;">Store Name</th>
            <th style="width: 15%;">Status</th>
            <th style="width: 22%;">Created At</th>
        </tr>
    </thead>

    <tbody>
        @foreach($agentRequests as $req)
            <tr>
                <td class="text-center">{{ $req->id }}</td>

                <td>
                    {{ $req->user->name ?? 'N/A' }}<br>
                    <small style="color:#666;">{{ $req->user->email ?? '' }}</small>
                </td>

                <td>{{ $req->store_name ?? '-' }}</td>

                <td class="text-center">{{ ucfirst($req->status) }}</td>

                <td class="text-center">{{ $req->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Footer -->
<div class="footer">
    © {{ date('Y') }} Money Transfer App — Agent Requests Report
</div>

</body>
</html>
