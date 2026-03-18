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
        <div class="form-section">
            <h3>Add New Module</h3>
            <form action="/admin/modules" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Module Name (e.g., Reports)">
                <input type="text" name="route" placeholder="Route (e.g., /admin/reports)">
                <button type="submit">Create Module</button>
            </form>
        </div>

        <div class="form-section">
            <h3>Existing Modules</h3>
            <table border="1" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #eee;">
                        <th>Name</th>
                        <th>Route</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($modules as $module)
                    <tr>
                        <td style="padding: 8px;">{{ $module->name }}</td>
                        <td style="padding: 8px;"><code>{{ $module->route }}</code></td>
                        <td style="padding: 8px;">
                            <a href="/admin/modules/{{ $module->id }}/edit" style="color: blue;">Edit</a>
                            |
                            <form action="/admin/modules/{{ $module->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Delete this module?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        <h3>Permission Matrix</h3>
        <form action="/admin/permissions/sync" method="POST">
            @csrf
            <table>
                <thead>
                    <tr>
                        <th>Role \ Module</th>
                        @foreach($modules as $module)
                            <th>{{ $module->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td><strong>{{ $role->name }}</strong></td>

                        <input type="hidden" name="permissions[{{ $role->id }}][]" value="">

                        @foreach($modules as $module)
                        <td style="text-align: center;">
                            <input type="checkbox"
                                name="permissions[{{ $role->id }}][]"
                                value="{{ $module->id }}"
                                {{ $role->modules->contains($module->id) ? 'checked' : '' }}>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <button type="submit" style="background: #4CAF50; color: white; padding: 10px 20px;">Save All Permissions</button>
        </form>
    </div>
</body>
</html>
