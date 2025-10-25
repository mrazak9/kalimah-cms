<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id = null)
    {
        $query = MenuItem::with(['menu', 'parent', 'children']);

        // Filter by menu (from route parameter or query string)
        if ($id) {
            $query->where('menu_id', $id);
        } elseif ($request->has('menu_id')) {
            $query->where('menu_id', $request->menu_id);
        }

        // Filter by parent (root items or children)
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === null) {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Option to get all without pagination
        if ($request->boolean('all')) {
            $items = $query->get();
            return response()->json(['data' => $items]);
        }

        // Paginate
        $perPage = $request->get('per_page', 50);
        $items = $query->paginate($perPage);

        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'parent_id' => 'nullable|exists:menu_items,id',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string',
            'type' => 'nullable|string|in:custom,page,post,category',
            'type_id' => 'nullable|integer',
            'target' => 'nullable|string|in:_self,_blank,_parent,_top',
            'icon' => 'nullable|string',
            'css_class' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        // Set default order if not provided
        if (!isset($validated['order'])) {
            $maxOrder = MenuItem::where('menu_id', $validated['menu_id'])
                ->where('parent_id', $validated['parent_id'] ?? null)
                ->max('order');
            $validated['order'] = $maxOrder ? $maxOrder + 1 : 0;
        }

        // Set default target
        if (!isset($validated['target'])) {
            $validated['target'] = '_self';
        }

        // Validate parent_id is not creating circular reference
        if (isset($validated['parent_id'])) {
            $parent = MenuItem::find($validated['parent_id']);
            if ($parent && $parent->menu_id !== $validated['menu_id']) {
                return response()->json([
                    'message' => 'Parent item must belong to the same menu',
                ], 422);
            }
        }

        $item = MenuItem::create($validated);

        // Log activity
        ActivityLog::log('create', $item, 'Created menu item: ' . $item->title);

        return response()->json([
            'message' => 'Menu item created successfully',
            'item' => $item->load(['menu', 'parent', 'children']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = MenuItem::with(['menu', 'parent', 'children'])->findOrFail($id);

        return response()->json([
            'item' => $item,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'parent_id' => 'nullable|exists:menu_items,id',
            'title' => 'sometimes|required|string|max:255',
            'url' => 'nullable|string',
            'type' => 'nullable|string|in:custom,page,post,category',
            'type_id' => 'nullable|integer',
            'target' => 'nullable|string|in:_self,_blank,_parent,_top',
            'icon' => 'nullable|string',
            'css_class' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        // Prevent item from being its own parent
        if (isset($validated['parent_id']) && $validated['parent_id'] == $id) {
            return response()->json([
                'message' => 'An item cannot be its own parent',
            ], 422);
        }

        // Prevent circular reference
        if (isset($validated['parent_id'])) {
            $parent = MenuItem::find($validated['parent_id']);
            if ($parent) {
                if ($parent->parent_id == $id) {
                    return response()->json([
                        'message' => 'This would create a circular reference',
                    ], 422);
                }
                if ($parent->menu_id !== $item->menu_id) {
                    return response()->json([
                        'message' => 'Parent item must belong to the same menu',
                    ], 422);
                }
            }
        }

        $item->update($validated);

        // Log activity
        ActivityLog::log('update', $item, 'Updated menu item: ' . $item->title);

        return response()->json([
            'message' => 'Menu item updated successfully',
            'item' => $item->load(['menu', 'parent', 'children']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = MenuItem::findOrFail($id);
        $title = $item->title;

        // Delete will cascade to children due to foreign key
        $item->delete();

        // Log activity
        ActivityLog::log('delete', null, 'Deleted menu item: ' . $title);

        return response()->json([
            'message' => 'Menu item deleted successfully',
        ]);
    }
}
