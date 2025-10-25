<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Menu::withCount('allItems');

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Option to get all without pagination
        if ($request->boolean('all')) {
            $menus = $query->get();
            return response()->json(['data' => $menus]);
        }

        // Paginate
        $perPage = $request->get('per_page', 15);
        $menus = $query->paginate($perPage);

        return response()->json($menus);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255|unique:menus,location',
            'description' => 'nullable|string',
        ]);

        $menu = Menu::create($validated);

        // Log activity
        ActivityLog::log('create', $menu, 'Created menu: ' . $menu->name);

        return response()->json([
            'message' => 'Menu created successfully',
            'menu' => $menu,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::with(['items.children'])->findOrFail($id);

        return response()->json([
            'menu' => $menu,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'location' => 'sometimes|required|string|max:255|unique:menus,location,' . $id,
            'description' => 'nullable|string',
        ]);

        $menu->update($validated);

        // Log activity
        ActivityLog::log('update', $menu, 'Updated menu: ' . $menu->name);

        return response()->json([
            'message' => 'Menu updated successfully',
            'menu' => $menu,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $name = $menu->name;

        // Delete will cascade to menu_items due to foreign key
        $menu->delete();

        // Log activity
        ActivityLog::log('delete', null, 'Deleted menu: ' . $name);

        return response()->json([
            'message' => 'Menu deleted successfully',
        ]);
    }

    /**
     * Reorder menu items.
     */
    public function reorderItems(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.order' => 'required|integer|min:0',
        ]);

        foreach ($validated['items'] as $itemData) {
            \DB::table('menu_items')
                ->where('id', $itemData['id'])
                ->where('menu_id', $id) // Security: ensure item belongs to this menu
                ->update(['order' => $itemData['order']]);
        }

        // Log activity
        ActivityLog::log('update', $menu, 'Reordered items for menu: ' . $menu->name);

        return response()->json([
            'message' => 'Menu items reordered successfully',
        ]);
    }
}
