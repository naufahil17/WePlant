<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Scan - WePlan(t)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #22c55e;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #22c55e;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9fafb;
            border-left: 4px solid #22c55e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #22c55e;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #22c55e;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        .confidence-high {
            color: #22c55e;
            font-weight: bold;
        }
        .confidence-medium {
            color: #eab308;
            font-weight: bold;
        }
        .confidence-low {
            color: #ef4444;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA SCAN WEPLAN(T)</h1>
        <p>Laporan Data Scan Petani</p>
    </div>

    <div class="info">
        <p><strong>Petani:</strong> {{ $farmerName }}</p>
        <p><strong>Total Data Scan:</strong> {{ $totalScans }}</p>
        <p><strong>Dibuat pada:</strong> {{ $generatedAt }}</p>
    </div>

    @if($scans->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Scan</th>
                <th>Waktu Scan</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Confidence (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scans as $index => $scan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $scan->scan_id }}</td>
                <td>{{ $scan->scan_time->format('d/m/Y H:i:s') }}</td>
                <td>{{ $scan->latitude ? number_format($scan->latitude, 8) : '-' }}</td>
                <td>{{ $scan->longitude ? number_format($scan->longitude, 8) : '-' }}</td>
                <td class="{{ $scan->confidence >= 80 ? 'confidence-high' : ($scan->confidence >= 60 ? 'confidence-medium' : 'confidence-low') }}">
                    {{ number_format($scan->confidence, 2) }}%
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="text-align: center; padding: 20px; color: #666;">Belum ada data scan</p>
    @endif

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem WePlan(t)</p>
        <p>&copy; {{ date('Y') }} WePlan(t). All rights reserved.</p>
    </div>
</body>
</html>

