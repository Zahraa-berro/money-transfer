<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Platform Usage Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 15px;
            color: #333;
        }

        .summary-box {
            background: #f4f4f4;
            padding: 10px;
            border: 1px solid #aaa;
            margin-bottom: 15px;
        }

        .summary-box p {
            margin: 4px 0;
            font-size: 13px;
        }

        h3 {
            margin-top: 15px;
            margin-bottom: 8px;
            color: #444;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th {
            background: #444;
            color: #fff;
            padding: 6px;
            border: 1px solid #555;
            font-size: 12px;
        }

        td {
            padding: 6px;
            border: 1px solid #888;
            font-size: 11px;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

<h1>Platform Usage Report</h1>

<div class="summary-box">
    <p><strong>Total Users:</strong> {{ $totalUsers }}</p>
    <p><strong>Active Users:</strong> {{ $activeUsers }}</p>
    <p><strong>Total Transfers:</strong> {{ $totalTransfers }}</p>
    <p><strong>Total Agents:</strong> {{ $totalAgents }}</p>
</div>

<h3>Recent Signups (Last 7 Days)</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Signups</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($recentSignups as $day)
            <tr>
                <td>{{ $day->date }}</td>
                <td>{{ $day->total }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
