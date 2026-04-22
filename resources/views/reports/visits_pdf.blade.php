<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
        }

        h3 {
            text-align: center;
        }
    </style>
</head>

<body>

    <h3>VISIT LOG REPORT</h3>

    <div style="margin-bottom: 15px;">
        <p><strong>Date Generated:</strong> {{ now()->format('F d, Y h:i A') }}</p>
        <p><strong>Total Records:</strong> {{ count($visits) }}</p>
        <p><strong>Filter Applied:</strong> {{ ucfirst($filter) }}</p>
        @if ($filter == 'range' && $startDate && $endDate)
            <div>
                <strong>Date Range:</strong>
                {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }}
                —
                {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}
            </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Visitor</th>
                <th>Purpose</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($visits as $visit)
                <tr>
                    <td>{{ $visit->visitor->full_name }}</td>
                    <td>{{ $visit->purpose }}</td>
                    <td>{{ $visit->time_in }}</td>
                    <td>{{ $visit->time_out ?? '-' }}</td>
                    <td>{{ $visit->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
