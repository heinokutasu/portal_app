<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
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

        User::factory()->create([
            'name' => 'Portal Admin',
            'email' => 'admin@portal.com',
            'password' => Hash::make('123admin123'),
            'role_id' => $adminRole->id,
        ]);
    }
}
