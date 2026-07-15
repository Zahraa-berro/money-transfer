<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Feedback Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 20px;
        }

        h1 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #333;
            color: white;
            padding: 8px;
            border: 1px solid #444;
            font-size: 12px;
            text-align: center;
        }

        td {
            padding: 8px;
            border: 1px solid #888;
            font-size: 11px;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 40px;
            color: #777;
        }
    </style>
</head>

<body>

<h1>User Feedback Report</h1>

<table>
    <thead>
        <tr>
            <th style="width: 25%;">User</th>
            <th style="width: 45%;">Description</th>
            <th style="width: 10%;">Rate</th>
            <th style="width: 20%;">Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($feedback as $f)
            <tr>
                <td>{{ $f->user->name ?? 'N/A' }}</td>

                <td>{{ $f->description }}</td>

                <td class="text-center">{{ $f->rate ?? '-' }}/5</td>

                <!-- FIXED: Avoid calling format() on null -->
                <td>
                    {{ $f->created_at ? $f->created_at->format('Y-m-d H:i') : 'N/A' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    © {{ date('Y') }} Money Transfer App — Feedback Report
</div>

</body>
</html>
