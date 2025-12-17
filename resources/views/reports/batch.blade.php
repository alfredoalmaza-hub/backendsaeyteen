<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $batch->name }} - Installed Aspirants Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Altar Server Recruitment Report</h1>
        <h2>{{ $batch->name }}</h2>
        <p>Installed Aspirants</p>
        <p>Generated: {{ $generated_at->format('F d, Y h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Aspirant ID</th>
                <th>Full Name</th>
                <th>Contact Number</th>
                <th>Birthdate</th>
                <th>Zone</th>
                <th>Chapel</th>
                <th>Added By</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aspirants as $index => $aspirant)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $aspirant->aspirant_id }}</td>
                <td>{{ $aspirant->full_name }}</td>
                <td>{{ $aspirant->contact_number }}</td>
                <td>{{ $aspirant->birthdate->format('m/d/Y') }}</td>
                <td>Zone {{ $aspirant->zone->zone_number }}</td>
                <td>{{ $aspirant->chapel->name }}</td>
                <td>{{ $aspirant->addedBy->username }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Installed Aspirants: {{ $aspirants->count() }}</p>
        <p>This is a system-generated report from the Altar Server Recruitment System</p>
    </div>
</body>
</html>
