# Controllers Implementation Guide

Panduan untuk mengimplementasikan controller yang tersisa untuk Kalimah CMS.

## Status Implementasi Controllers

### ✅ Completed (5 Controllers)
1. **AuthController** - Login, Register, Logout, Refresh, Get User
2. **PostController** - Full CRUD dengan filter, search, pagination
3. **PageController** - Full CRUD dengan template & SEO
4. **CategoryController** - Full CRUD dengan hierarchical support
5. **TagController** - Simple CRUD
6. **MediaController** - File upload & management

### 📝 Need Implementation (6 Controllers)
7. MenuController
8. MenuItemController
9. UserController
10. RoleController
11. SettingController
12. DashboardController

## Template Pattern

Semua controllers mengikuti pattern yang sama:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ModelName;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    public function index(Request $request)
    {
        // Query with relationships
        $query = ModelName::with('relations');

        // Filters
        if ($request->has('filter')) {
            $query->where('field', $request->filter);
        }

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $items = $query->paginate($perPage);

        return response()->json($items);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'field' => 'required|string|max:255',
            // ... validation rules
        ]);

        $item = ModelName::create($validated);

        ActivityLog::log('create', $item, 'Created: ' . $item->name);

        return response()->json([
            'message' => 'Created successfully',
            'item' => $item,
        ], 201);
    }

    public function show(string $id)
    {
        $item = ModelName::with('relations')->findOrFail($id);

        return response()->json(['item' => $item]);
    }

    public function update(Request $request, string $id)
    {
        $item = ModelName::findOrFail($id);

        $validated = $request->validate([
            'field' => 'sometimes|required|string|max:255',
        ]);

        $item->update($validated);

        ActivityLog::log('update', $item, 'Updated: ' . $item->name);

        return response()->json([
            'message' => 'Updated successfully',
            'item' => $item,
        ]);
    }

    public function destroy(string $id)
    {
        $item = ModelName::findOrFail($id);
        $name = $item->name;

        $item->delete();

        ActivityLog::log('delete', null, 'Deleted: ' . $name);

        return response()->json([
            'message' => 'Deleted successfully',
        ]);
    }
}
```

## Implementation Details

### 7. MenuController

```php
// Model: Menu
// Relationships: items (hasMany MenuItem)
// Fields: name, location, description

// index() - List all menus with items
// store() - Create menu (validate unique location)
// show() - Get menu with all items (nested)
// update() - Update menu
// destroy() - Delete menu (cascade delete items)
```

### 8. MenuItemController

```php
// Model: MenuItem
// Relationships: menu, parent, children
// Fields: menu_id, parent_id, title, url, type, type_id, target, icon, css_class, order

// index() - List items (filter by menu_id, parent_id)
// store() - Create menu item (validate parent exists, prevent circular)
// show() - Get item with children
// update() - Update item (validate no circular reference)
// destroy() - Delete item (cascade delete children)
// reorder() - Update order of multiple items
```

### 9. UserController

```php
// Model: User
// Relationships: roles, posts, pages, media
// Fields: name, email, password

// index() - List users with roles
// store() - Create user with password hashing & role assignment
// show() - Get user with roles, stats (posts count, etc)
// update() - Update user (exclude password, use separate endpoint)
// destroy() - Delete user (check if has content)
// updatePassword() - Change user password
// assignRole() - Assign/revoke roles
```

### 10. RoleController

```php
// Model: Role
// Relationships: users, permissions
// Fields: name, display_name, description

// index() - List roles with permissions & user count
// store() - Create role
// show() - Get role with permissions and users
// update() - Update role
// destroy() - Delete role (check if has users)
// syncPermissions() - Sync permissions for role
```

### 11. SettingController

```php
// Model: Setting
// Fields: key, value, group, type
// Uses: Setting::get(), Setting::set()

// index() - Get all settings (grouped)
// getByGroup($group) - Get settings by group
// update() - Update single setting
// bulkUpdate() - Update multiple settings at once
```

### 12. DashboardController

```php
// No model, aggregate data from multiple models

// index() - Return dashboard statistics:
//   - Total posts (all, published, draft)
//   - Total pages (all, published, draft)
//   - Total users (by role)
//   - Total media (size, count)
//   - Recent activities
//   - Popular posts (by views)
//   - Storage usage
```

## Validation Rules Reference

### Common Validations

```php
// String fields
'name' => 'required|string|max:255',
'slug' => 'nullable|string|unique:table,slug',
'description' => 'nullable|string',

// Foreign keys
'user_id' => 'required|exists:users,id',
'parent_id' => 'nullable|exists:table,id',

// Enums
'status' => 'required|in:draft,published,scheduled',
'type' => 'required|in:custom,page,post,category',

// Dates
'published_at' => 'nullable|date',

// Numbers
'order' => 'nullable|integer',
'size' => 'required|integer|min:0',

// Arrays
'tags' => 'nullable|array',
'tags.*' => 'exists:tags,id',

// Files
'file' => 'required|file|max:10240', // 10MB
'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',

// Booleans
'is_featured' => 'boolean',
'allow_comments' => 'boolean',

// Email & Password
'email' => 'required|email|unique:users,email',
'password' => 'required|string|min:8|confirmed',
```

## Activity Logging

Setiap action harus di-log:

```php
// Create
ActivityLog::log('create', $model, 'Created: ' . $model->name);

// Update
ActivityLog::log('update', $model, 'Updated: ' . $model->name);

// Delete
ActivityLog::log('delete', null, 'Deleted: ' . $name);

// Custom actions
ActivityLog::log('assign_role', $user, 'Assigned role: ' . $role->name);
ActivityLog::log('upload', $media, 'Uploaded file: ' . $media->name);
```

## Response Format

### Success Response

```json
{
  "message": "Operation successful",
  "data": { ... },
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 100
  }
}
```

### Error Response

```json
{
  "message": "Validation error",
  "errors": {
    "field": ["Error message"]
  }
}
```

## Testing Controllers

```bash
# List
curl -X GET http://localhost:8000/api/resource \
  -H "Authorization: Bearer TOKEN"

# Create
curl -X POST http://localhost:8000/api/resource \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"field": "value"}'

# Show
curl -X GET http://localhost:8000/api/resource/1 \
  -H "Authorization: Bearer TOKEN"

# Update
curl -X PUT http://localhost:8000/api/resource/1 \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"field": "new value"}'

# Delete
curl -X DELETE http://localhost:8000/api/resource/1 \
  -H "Authorization: Bearer TOKEN"
```

## Next Steps

1. Implement remaining 6 controllers following the template
2. Add proper validation for each
3. Test each endpoint with Postman/Insomnia
4. Add Form Request classes for complex validation
5. Add API Resource classes for response formatting
6. Add Policies for authorization

## Files to Implement

```
backend/app/Http/Controllers/Api/
├── MenuController.php          📝 To do
├── MenuItemController.php      📝 To do
├── UserController.php          📝 To do
├── RoleController.php          📝 To do
├── SettingController.php       📝 To do
└── DashboardController.php     📝 To do
```

Setelah selesai, semua 12 controllers akan complete!
