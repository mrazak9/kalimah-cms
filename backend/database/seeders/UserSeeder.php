<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin user
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@kalimah.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdmin->roles()->attach($superAdminRole->id);
        }

        // Create Admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@kalimah.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->attach($adminRole->id);
        }

        // Create Editor user
        $editor = User::create([
            'name' => 'Editor User',
            'email' => 'editor@kalimah.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $editorRole = Role::where('name', 'editor')->first();
        if ($editorRole) {
            $editor->roles()->attach($editorRole->id);
        }

        // Create Author user
        $author = User::create([
            'name' => 'Author User',
            'email' => 'author@kalimah.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $authorRole = Role::where('name', 'author')->first();
        if ($authorRole) {
            $author->roles()->attach($authorRole->id);
        }

        // Create Contributor user
        $contributor = User::create([
            'name' => 'Contributor User',
            'email' => 'contributor@kalimah.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $contributorRole = Role::where('name', 'contributor')->first();
        if ($contributorRole) {
            $contributor->roles()->attach($contributorRole->id);
        }
    }
}
