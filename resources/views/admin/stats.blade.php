<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>System Statistics</h1>
    <p>Total Registered Users: <strong>{{ $totalUsers }}</strong></p>

    <hr>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>
</body>
</html>
