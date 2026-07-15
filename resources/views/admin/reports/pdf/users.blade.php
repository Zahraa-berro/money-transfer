<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Users Report</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 13px;
            color: #333;
            margin: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            background: #4a148c;
            color: white;
            padding: 10px 0;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #6a1b9a;
            color: white;
            font-weight: bold;
            padding: 8px;
            border: 1px solid #4a148c;
        }

        td {
            padding: 8px;
            border: 1px solid #bbb;
        }

        /* Zebra stripes */
        tbody tr:nth-child(even) {
            background: #f3e5f5;
        }

        tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        /* Make role badges look better */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            color: white;
        }

        .badge-admin { background: #d32f2f; }
        .badge-agent { background: #1976d2; }
        .badge-user  { background: #388e3c; }
    </style>
</head>
<body>

<h1>Users Report</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Date Registered</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>

                <td>
                    @if($u->role === 'admin')
                        <span class="badge badge-admin">Admin</span>
                    @elseif($u->role === 'agent')
                        <span class="badge badge-agent">Agent</span>
                    @else
                        <span class="badge badge-user">User</span>
                    @endif
                </td>

                <td>{{ $u->created_at->format('Y-m-d') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
