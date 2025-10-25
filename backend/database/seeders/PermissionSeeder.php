<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all permissions
        $permissions = [
            // Posts permissions
            ['name' => 'view_posts', 'display_name' => 'View Posts', 'description' => 'Can view posts'],
            ['name' => 'create_posts', 'display_name' => 'Create Posts', 'description' => 'Can create new posts'],
            ['name' => 'edit_posts', 'display_name' => 'Edit Posts', 'description' => 'Can edit posts'],
            ['name' => 'delete_posts', 'display_name' => 'Delete Posts', 'description' => 'Can delete posts'],
            ['name' => 'publish_posts', 'display_name' => 'Publish Posts', 'description' => 'Can publish posts'],

            // Pages permissions
            ['name' => 'view_pages', 'display_name' => 'View Pages', 'description' => 'Can view pages'],
            ['name' => 'create_pages', 'display_name' => 'Create Pages', 'description' => 'Can create new pages'],
            ['name' => 'edit_pages', 'display_name' => 'Edit Pages', 'description' => 'Can edit pages'],
            ['name' => 'delete_pages', 'display_name' => 'Delete Pages', 'description' => 'Can delete pages'],
            ['name' => 'publish_pages', 'display_name' => 'Publish Pages', 'description' => 'Can publish pages'],

            // Categories permissions
            ['name' => 'view_categories', 'display_name' => 'View Categories', 'description' => 'Can view categories'],
            ['name' => 'manage_categories', 'display_name' => 'Manage Categories', 'description' => 'Can create, edit, and delete categories'],

            // Tags permissions
            ['name' => 'view_tags', 'display_name' => 'View Tags', 'description' => 'Can view tags'],
            ['name' => 'manage_tags', 'display_name' => 'Manage Tags', 'description' => 'Can create, edit, and delete tags'],

            // Media permissions
            ['name' => 'view_media', 'display_name' => 'View Media', 'description' => 'Can view media library'],
            ['name' => 'upload_media', 'display_name' => 'Upload Media', 'description' => 'Can upload media files'],
            ['name' => 'delete_media', 'display_name' => 'Delete Media', 'description' => 'Can delete media files'],

            // Users permissions
            ['name' => 'view_users', 'display_name' => 'View Users', 'description' => 'Can view users'],
            ['name' => 'create_users', 'display_name' => 'Create Users', 'description' => 'Can create new users'],
            ['name' => 'edit_users', 'display_name' => 'Edit Users', 'description' => 'Can edit users'],
            ['name' => 'delete_users', 'display_name' => 'Delete Users', 'description' => 'Can delete users'],

            // Roles & Permissions
            ['name' => 'view_roles', 'display_name' => 'View Roles', 'description' => 'Can view roles'],
            ['name' => 'manage_roles', 'display_name' => 'Manage Roles', 'description' => 'Can create, edit, and delete roles'],
            ['name' => 'manage_permissions', 'display_name' => 'Manage Permissions', 'description' => 'Can assign permissions to roles'],

            // Menus permissions
            ['name' => 'view_menus', 'display_name' => 'View Menus', 'description' => 'Can view menus'],
            ['name' => 'manage_menus', 'display_name' => 'Manage Menus', 'description' => 'Can create, edit, and delete menus'],

            // Settings permissions
            ['name' => 'view_settings', 'display_name' => 'View Settings', 'description' => 'Can view settings'],
            ['name' => 'manage_settings', 'display_name' => 'Manage Settings', 'description' => 'Can update system settings'],

            // Activity logs
            ['name' => 'view_activity_logs', 'display_name' => 'View Activity Logs', 'description' => 'Can view activity logs'],
        ];

        // Create all permissions
        foreach ($permissions as $permissionData) {
            Permission::create($permissionData);
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    /**
     * Assign permissions to roles based on their access level.
     */
    private function assignPermissionsToRoles(): void
    {
        // Super Admin - All permissions
        $superAdmin = Role::where('name', 'super_admin')->first();
        if ($superAdmin) {
            $superAdmin->permissions()->attach(Permission::all());
        }

        // Admin - Most permissions except role/permission management
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $adminPermissions = Permission::whereNotIn('name', ['manage_roles', 'manage_permissions'])->pluck('id');
            $admin->permissions()->attach($adminPermissions);
        }

        // Editor - Content management permissions
        $editor = Role::where('name', 'editor')->first();
        if ($editor) {
            $editorPermissions = Permission::whereIn('name', [
                'view_posts', 'create_posts', 'edit_posts', 'delete_posts', 'publish_posts',
                'view_pages', 'create_pages', 'edit_pages', 'delete_pages', 'publish_pages',
                'view_categories', 'manage_categories',
                'view_tags', 'manage_tags',
                'view_media', 'upload_media', 'delete_media',
            ])->pluck('id');
            $editor->permissions()->attach($editorPermissions);
        }

        // Author - Own content management
        $author = Role::where('name', 'author')->first();
        if ($author) {
            $authorPermissions = Permission::whereIn('name', [
                'view_posts', 'create_posts', 'edit_posts', 'publish_posts',
                'view_pages', 'create_pages', 'edit_pages',
                'view_categories', 'view_tags',
                'view_media', 'upload_media',
            ])->pluck('id');
            $author->permissions()->attach($authorPermissions);
        }

        // Contributor - Basic content creation
        $contributor = Role::where('name', 'contributor')->first();
        if ($contributor) {
            $contributorPermissions = Permission::whereIn('name', [
                'view_posts', 'create_posts', 'edit_posts',
                'view_pages', 'create_pages', 'edit_pages',
                'view_categories', 'view_tags',
                'view_media', 'upload_media',
            ])->pluck('id');
            $contributor->permissions()->attach($contributorPermissions);
        }
    }
}
