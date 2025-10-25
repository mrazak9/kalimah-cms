# Database Seeders Documentation

## Overview
All database seeders have been implemented with comprehensive testing data for the Kalimah CMS backend.

## Running Seeders

### Run All Seeders
```bash
php artisan db:seed
```

### Run Specific Seeder
```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=SettingSeeder
```

### Fresh Migration with Seeders
```bash
php artisan migrate:fresh --seed
```

## Implemented Seeders

### 1. RoleSeeder
Creates 5 default roles:

| Role | Name | Description |
|------|------|-------------|
| Super Administrator | super_admin | Full access to all system features |
| Administrator | admin | Access to most features, manage content and users |
| Editor | editor | Create, edit, and publish content |
| Author | author | Create and edit own content |
| Contributor | contributor | Create content (requires approval) |

**File**: `database/seeders/RoleSeeder.php`

---

### 2. PermissionSeeder
Creates 32 permissions across all modules and automatically assigns them to roles:

#### Posts Permissions (5)
- view_posts
- create_posts
- edit_posts
- delete_posts
- publish_posts

#### Pages Permissions (5)
- view_pages
- create_pages
- edit_pages
- delete_pages
- publish_pages

#### Categories Permissions (2)
- view_categories
- manage_categories

#### Tags Permissions (2)
- view_tags
- manage_tags

#### Media Permissions (3)
- view_media
- upload_media
- delete_media

#### Users Permissions (4)
- view_users
- create_users
- edit_users
- delete_users

#### Roles & Permissions (3)
- view_roles
- manage_roles
- manage_permissions

#### Menus Permissions (2)
- view_menus
- manage_menus

#### Settings Permissions (2)
- view_settings
- manage_settings

#### Activity Logs (1)
- view_activity_logs

#### Role-Permission Assignments:
- **Super Admin**: All 32 permissions
- **Admin**: All except manage_roles and manage_permissions (30 permissions)
- **Editor**: Content management permissions (13 permissions)
- **Author**: Own content creation (10 permissions)
- **Contributor**: Basic content creation without publish (9 permissions)

**File**: `database/seeders/PermissionSeeder.php`

---

### 3. UserSeeder
Creates 5 test users, one for each role:

| Name | Email | Password | Role |
|------|-------|----------|------|
| Super Admin | superadmin@kalimah.com | password | super_admin |
| Admin User | admin@kalimah.com | password | admin |
| Editor User | editor@kalimah.com | password | editor |
| Author User | author@kalimah.com | password | author |
| Contributor User | contributor@kalimah.com | password | contributor |

All users have verified emails by default (`email_verified_at` is set).

**File**: `database/seeders/UserSeeder.php`

---

### 4. SettingSeeder
Creates 47 default settings across 6 groups:

#### General Settings (9)
- site_name: "Kalimah CMS"
- site_description
- site_logo
- site_favicon
- site_email: "admin@kalimah.com"
- timezone: "UTC"
- language: "en"
- date_format: "Y-m-d"
- time_format: "H:i:s"

#### SEO Settings (5)
- meta_title
- meta_description
- meta_keywords
- og_image
- google_analytics_id

#### Media Settings (6)
- max_upload_size: 10240 KB (10 MB)
- allowed_image_types: jpg, jpeg, png, gif, webp, svg
- allowed_document_types: pdf, doc, docx, xls, xlsx, ppt, pptx
- image_quality: 85
- thumbnail_width: 300
- thumbnail_height: 300

#### Email Settings (6)
- mail_driver: smtp
- mail_host: smtp.mailtrap.io
- mail_port: 2525
- mail_encryption: tls
- mail_from_address: noreply@kalimah.com
- mail_from_name: Kalimah CMS

#### Content Settings (5)
- posts_per_page: 15
- enable_comments: true
- auto_publish: false
- default_post_status: draft
- enable_revisions: true

#### Social Media Settings (5)
- facebook_url
- twitter_url
- instagram_url
- linkedin_url
- youtube_url

#### Security Settings (4)
- enable_registration: false
- require_email_verification: true
- session_lifetime: 120 minutes
- enable_2fa: false

**File**: `database/seeders/SettingSeeder.php`

---

## DatabaseSeeder
The main seeder orchestrates all seeders in the correct order:

1. RoleSeeder (must run first)
2. PermissionSeeder (needs roles)
3. UserSeeder (needs roles)
4. SettingSeeder (independent)

**File**: `database/seeders/DatabaseSeeder.php`

---

## Testing the Seeders

### 1. Check Database Before Seeding
```bash
php artisan tinker
```
```php
\App\Models\Role::count();      // Should be 0
\App\Models\User::count();      // Should be 0
\App\Models\Setting::count();   // Should be 0
```

### 2. Run Seeders
```bash
php artisan db:seed
```

### 3. Verify Results
```bash
php artisan tinker
```
```php
// Check roles
\App\Models\Role::count();      // Should be 5
\App\Models\Role::pluck('name');

// Check permissions
\App\Models\Permission::count(); // Should be 32

// Check users
\App\Models\User::count();      // Should be 5
\App\Models\User::with('roles')->get();

// Check settings
\App\Models\Setting::count();   // Should be 47
\App\Models\Setting::where('group', 'general')->get();

// Check role-permission assignments
$superAdmin = \App\Models\Role::where('name', 'super_admin')->first();
$superAdmin->permissions()->count(); // Should be 32

$admin = \App\Models\Role::where('name', 'admin')->first();
$admin->permissions()->count(); // Should be 30
```

### 4. Test Login with Seeded Users
Test authentication endpoint with any of the seeded users:
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@kalimah.com",
    "password": "password"
  }'
```

---

## Notes

### Default Credentials
All test users use the same password: `password`

**IMPORTANT**: Change these passwords in production!

### Settings Access
Access settings through the Setting model's static methods:
```php
use App\Models\Setting;

// Get a setting
$siteName = Setting::get('site_name', 'Default Name');

// Set a setting
Setting::set('site_name', 'My New Site', 'general', 'text');
```

### Permission Checking
Check user permissions:
```php
$user = auth()->user();

// Check role
if ($user->hasRole('admin')) {
    // User is admin
}

// Check permission
if ($user->hasPermission('create_posts')) {
    // User can create posts
}
```

### Modifying Seeders
To add more test data:
1. Edit the respective seeder file
2. Run `php artisan db:seed --class=YourSeeder`

Or to reset and reseed everything:
```bash
php artisan migrate:fresh --seed
```

---

## Production Considerations

1. **Change Default Passwords**: Update all user passwords before deploying
2. **Remove Test Users**: Keep only the super admin account
3. **Update Email Settings**: Configure proper SMTP credentials
4. **Review Permissions**: Adjust role-permission assignments as needed
5. **Customize Settings**: Update site name, logo, and other branding
6. **Security Settings**: Enable/disable features based on requirements

---

## Seeder Execution Order

The seeders must run in this specific order due to dependencies:
```
RoleSeeder → PermissionSeeder → UserSeeder
                    ↓
              SettingSeeder (independent)
```

This order is enforced in `DatabaseSeeder.php`.

---

## Summary

All 4 seeders are now complete with:
- ✅ 5 Roles
- ✅ 32 Permissions with automatic role assignments
- ✅ 5 Test users (one per role)
- ✅ 47 Default settings across 6 groups
- ✅ DatabaseSeeder orchestrating everything

The backend is now fully seeded and ready for testing!
