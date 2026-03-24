<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'admin']);

        User::create([
            'name' => 'Portal Admin',
            'email' => 'admin@portal.com',
            'password' => Hash::make('portaladmin#26'),
            'role_id' => $adminRole->id,
        ]);

        $modules = [
            [
                'name' => 'Companies',
                'slug' => 'companies',
                'route' => 'companies',
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'route' => 'staff',
            ],
            [
                'name' => 'Attendance',
                'slug' => 'attendance',
                'route' => 'attendance',
            ],
            [
                'name' => 'Vehicles',
                'slug' => 'vehicles',
                'route' => 'vehicles',
            ],
        ];

        foreach ($modules as $module) {
            Module::firstOrCreate(['slug' => $module['slug']], $module);
        }
    }
}
