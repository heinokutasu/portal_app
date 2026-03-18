<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role; // Import Role model to show stats
use App\Models\User; // Import User model to show stats
use App\Models\Module; // Import Module model to show stats
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // For generating slugs

class AdminController extends Controller
{
    public function stats()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $rolesCount = Role::count();

        // You MUST pass the array here:
        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'rolesCount' => $rolesCount
        ]);
    }

    public function managePermissions()
    {
        $roles = Role::with('modules')->get();
        $modules = Module::all();
        return view('admin.permissions', compact('roles', 'modules'));
    }

    public function storeModule(Request $request)
    {
        $request->validate(['name' => 'required', 'route' => 'required']);

        Module::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'route' => $request->route
        ]);

        return back()->with('success', 'Module added!');
    }

    public function editModule($id)
    {
        $module = Module::findOrFail($id);
        return view('admin.modules.edit', compact('module'));
    }

    public function updateModule(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'route' => 'required'
        ]);

        $module = Module::findOrFail($id);
        $module->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'route' => $request->route
        ]);

        // Redirect back to the permissions matrix or a module list
        return redirect('/admin/permissions')->with('success', 'Module updated successfully!');
    }

    public function deleteModule($id)
    {
        Module::findOrFail($id)->delete();
        return back()->with('success', 'Module deleted!');
    }

    public function syncPermissions(Request $request)
    {
        $roles = Role::all();

        foreach ($roles as $role) {
            // 1. Get the array from the request (or empty array if nothing checked)
            $moduleIds = $request->input("permissions.{$role->id}", []);

            // 2. FILTER out any null or empty string values
            // array_filter removes things like "", null, or false
            $cleanModuleIds = array_filter($moduleIds);

            // 3. Sync using the cleaned list
            $role->modules()->sync($cleanModuleIds);
        }

        return back()->with('success', 'Permissions updated and cleaned!');
    }

    public function manageUsers()
    {
        $users = User::with('role')->get();
        $roles = Role::all(); // Get roles for the dropdown

        return view('admin.users', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return back()->with('success', 'User created successfully!');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role_id' => 'required|exists:roles,id',
            // We add validation here but make it 'nullable' 
            // so it only triggers if the user actually typed something
            'password' => 'nullable|min:8',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;

        // Only update password if the field is not empty
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'User updated successfully!');
    }

    // Add this method to store a new role
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name|max:255'
        ]);

        Role::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) // Turns "Super Admin" into "super-admin"
        ]);

        return back()->with('success', 'New role created!');
    }

    // Add this to toggle user status
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);

        // Prevent admin from deactivating themselves!
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate yourself.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'User status updated.');
    }
}
