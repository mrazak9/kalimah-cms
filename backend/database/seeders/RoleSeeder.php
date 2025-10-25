<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Has full access to all system features and settings. Can manage all users, roles, and permissions.',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Has access to most system features. Can manage content, users, and basic settings.',
            ],
            [
                'name' => 'editor',
                'display_name' => 'Editor',
                'description' => 'Can create, edit, and publish content. Has access to posts, pages, media, and categories.',
            ],
            [
                'name' => 'author',
                'display_name' => 'Author',
                'description' => 'Can create and edit their own content. Can upload media and manage their own posts.',
            ],
            [
                'name' => 'contributor',
                'display_name' => 'Contributor',
                'description' => 'Can create content but cannot publish. Their content requires review and approval.',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::create($roleData);
        }
    }
}
