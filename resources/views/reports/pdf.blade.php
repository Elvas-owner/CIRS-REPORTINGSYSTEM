<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
        }
        th {
            background: #efefef;
        }
    </style>
</head>
<body>

<h2>Community Infrastructure Reporting System<br>All Reports</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Location</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($reports as $report)
        <tr>
            <td>#{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td>{{ $report->title }}</td>
            <td>{{ $report->location }}</td>
            <td>{{ ucfirst($report->status) }}</td>
            <td>{{ $report->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
