<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body { font-family: sans-serif; display: flex; }
        .sidebar { width: 200px; background: #333; color: #fff; min-height: 100vh; padding: 20px; }
        .content { flex: 1; padding: 20px; }
        .card { border: 1px solid #ddd; padding: 15px; display: inline-block; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>{{ auth()->user()->role->name }} Panel</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}" style="color:white">General Dashboard</a></li>

            <hr>

            @foreach(auth()->user()->role->modules as $module)
                <li>
                    <a href="/{{ $module->route }}" style="color:white">
                        {{ $module->name }}
                    </a>
                </li>
            @endforeach

            <hr>

            @if(auth()->user()->role->slug === 'admin')
                <li style="margin-top: 20px;"><strong>System</strong></li>
                <li><a href="/admin/permissions" style="color:orange">Permission Matrix</a></li>
                <li><a href="/admin/users" style="color:orange">User Management</a></li>
            @endif
        </ul>

        <form action="/logout" method="POST" style="margin-top: 20px;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="content">
        <h1>System Overview</h1>

        <div class="card">
            <h3>Total Registered</h3>
            <p style="font-size: 24px; margin: 5px 0;">{{ $totalUsers }}</p>
            <small>All accounts in DB</small>
        </div>

        <div class="card" style="border-left: 5px solid green;">
            <h3>Active Users</h3>
            <p style="font-size: 24px; margin: 5px 0; color: green;">{{ $activeUsers }}</p>
            <small>Currently enabled</small>
        </div>

        <div class="card">
            <h3>Available Roles</h3>
            <p style="font-size: 24px; margin: 5px 0;">{{ $rolesCount }}</p>
            <small><a href="/admin/users">Manage Roles</a></small>
        </div>

        <div class="card">
            <h3>Security Status</h3>
            <p style="color: green; font-weight: bold;">All Systems Nominal</p>
            <small>Last check: Just now</small>
        </div>
    </div>
</body>
</html>
