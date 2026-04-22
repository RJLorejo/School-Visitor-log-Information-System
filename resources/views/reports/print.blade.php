<!DOCTYPE html>
<html>
<head>
    <title>Visit Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .report-info {
            margin-bottom: 15px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()">Print</button>
    </div>

    <h2>VISIT LOG REPORT</h2>

    <div class="report-info">
        <div><strong>Date Generated:</strong> {{ now()->format('F d, Y h:i A') }}</div>
        <div><strong>Total Records:</strong> {{ count($visits) }}</div>
        <div><strong>Filter Applied:</strong> {{ ucfirst(str_replace('_',' ',$filter)) }}</div>

        @if($filter == 'range' && $startDate && $endDate)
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
                <th>Duration</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visits as $index => $visit)
                <tr>
                    <td>{{ $visit->visitor->full_name }}</td>
                    <td>{{ $visit->purpose }}</td>
                    <td>{{ $visit->time_in }}</td>
                    <td>{{ $visit->time_out ?? '-' }}</td>
                    <td>{{ $visit->duration ? $visit->duration . ' mins' : '-' }}</td>
                    <td class="text-center">{{ ucfirst($visit->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>