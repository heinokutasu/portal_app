<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <style>
        /* Modern Reset & Base Styles */
        * { box-sizing: border-box; }
        body { 
            font-family: 'Inter', -apple-system, sans-serif; 
            display: flex; 
            margin: 0; 
            background-color: #f3f4f6; 
            color: #1f2937;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar { 
            width: 260px; 
            background: #111827; 
            color: #fff; 
            padding: 24px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar h3 { font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #9ca3af; margin-bottom: 24px; }
        .sidebar ul { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .sidebar ul li { margin-bottom: 8px; }
        .sidebar ul li a { 
            color: #d1d5db; 
            text-decoration: none; 
            display: block; 
            padding: 10px 12px; 
            border-radius: 6px;
            transition: all 0.2s;
        }
        .sidebar ul li a:hover { background: #374151; color: #fff; }
        .sidebar hr { border: 0; border-top: 1px solid #374151; margin: 20px 0; }

        /* Main Content Area */
        .content { 
            flex: 1; 
            padding: 40px; 
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header & Logout */
        .page-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 32px; 
        }
        h1 { margin: 0; font-size: 1.875rem; font-weight: 700; color: #111827; }

        /* Forms & Cards */
        .flex-container { display: flex; gap: 24px; margin-bottom: 32px; align-items: flex-start; }
        .form-section { 
            background: white; 
            padding: 24px; 
            border-radius: 12px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
            border: 1px solid #e5e7eb; 
        }
        .form-section h3 { margin-top: 0; margin-bottom: 20px; font-size: 1.125rem; color: #374151; }
        
        input, select { 
            width: 100%; 
            padding: 10px 12px; 
            margin-bottom: 16px; 
            border: 1px solid #d1d5db; 
            border-radius: 6px; 
            font-size: 0.95rem;
        }
        input:focus, select:focus { outline: 2px solid #6366f1; border-color: transparent; }

        /* Buttons */
        button { 
            cursor: pointer; 
            font-weight: 600; 
            transition: opacity 0.2s; 
            padding: 10px 16px; 
            border-radius: 6px; 
            border: none;
        }
        #submit-btn { background: #4f46e5; color: white; width: 100%; }
        #cancel-btn { background: #f3f4f6; color: #4b5563; margin-top: 8px; width: 100%; }
        .btn-logout { background: #ef4444; color: white; }
        button:hover { opacity: 0.9; }

        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0; 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
        }
        th { background: #f9fafb; padding: 14px 20px; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: #6b7280; font-weight: 600; }
        td { padding: 16px 20px; border-top: 1px solid #e5e7eb; vertical-align: middle; }
        tr:hover td { background-color: #f9fafb; }

        /* Badges */
        .badge { padding: 4px 10px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .badge-role { background: #e0e7ff; color: #3730a3; }

        /* Alerts */
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>{{ auth()->user()->role->name }} Panel</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">General Dashboard</a></li>
            <hr>
            @foreach(auth()->user()->role->modules as $module)
                <li><a href="/{{ $module->route }}">{{ $module->name }}</a></li>
            @endforeach
            @if(auth()->user()->role->slug === 'admin')
                <hr>
                <li><strong>System</strong></li>
                <li><a href="/admin/permissions" style="color:#fbbf24">Permission Matrix</a></li>
                <li><a href="/admin/users" style="color:#fbbf24">User Management</a></li>
            @endif
        </ul>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" style="background:transparent; color:#9ca3af; padding:0; text-align:left;">Logout →</button>
        </form>
    </div>

    <div class="content">
        <div class="page-header">
            <h1>User Management</h1>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="flex-container">
            <div class="form-section" style="flex: 2;" id="user-form-container">
                <h3 id="form-title">Create New User</h3>
                <form action="/admin/users" method="POST" id="user-form">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">

                    <input type="text" name="name" id="edit-name" placeholder="Full Name" required>
                    <input type="email" name="email" id="edit-email" placeholder="Email Address" required>
                    <input type="password" name="password" id="edit-password" placeholder="Password (leave blank to keep current)" required>

                    <select name="role_id" id="edit-role" required>
                        <option value="">Select a Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" id="submit-btn">Create User</button>
                    <button type="button" id="cancel-btn" style="display:none;" onclick="resetForm()">Cancel</button>
                </form>
            </div>

            <div class="form-section" style="flex: 1;">
                <h3>Create New Role</h3>
                <form action="/admin/roles" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Role Name" required>
                    <button type="submit" style="background:#4b5563; color:white; width:100%;">Add Role</button>
                </form>
            </div>
        </div>

        <div class="form-section">
            <h3>All Users</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge-role">{{ $user->role->name ?? 'None' }}</span></td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $user->is_active ? 'Active' : 'Deactivated' }}
                            </span>
                        </td>
                        <td style="color: #6b7280; font-size: 0.85rem;">{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <form action="/admin/users/{{ $user->id }}/toggle" method="POST">
                                    @csrf
                                    <button type="submit" style="font-size: 0.75rem; background:#f3f4f6; border:1px solid #d1d5db;">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <button type="button" style="font-size: 0.75rem; background: #6366f1; color: white;"
                                        onclick="editUser({{ json_encode($user) }})">
                                    Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editUser(user) {
            const title = document.getElementById('form-title');
            const submitBtn = document.getElementById('submit-btn');
            const cancelBtn = document.getElementById('cancel-btn');
            const form = document.getElementById('user-form');
            const methodInput = document.getElementById('form-method');

            title.innerText = 'Edit User: ' + user.name;
            submitBtn.innerText = 'Update User';
            cancelBtn.style.display = 'inline-block';
            form.action = '/admin/users/' + user.id;
            methodInput.value = 'PUT';

            document.getElementById('edit-name').value = user.name;
            document.getElementById('edit-email').value = user.email;
            document.getElementById('edit-role').value = user.role_id;
            
            const passField = document.getElementById('edit-password');
            passField.value = "";
            passField.required = false;

            document.getElementById('user-form-container').scrollIntoView({ behavior: 'smooth' });
        }

        function resetForm() {
            location.reload();
        }
    </script>
</body>
</html>