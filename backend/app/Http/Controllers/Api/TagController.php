<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Tag::query();

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Include post count
        if ($request->boolean('with_post_count')) {
            $query->withCount('posts');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Option to get all without pagination
        if ($request->boolean('all')) {
            $tags = $query->get();
            return response()->json(['data' => $tags]);
        }

        // Paginate
        $perPage = $request->get('per_page', 15);
        $tags = $query->paginate($perPage);

        return response()->json($tags);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
            'slug' => 'nullable|string|unique:tags,slug',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Create tag
        $tag = Tag::create($validated);

        // Log activity
        ActivityLog::log('create', $tag, 'Created tag: ' . $tag->name);

        return response()->json([
            'message' => 'Tag created successfully',
            'tag' => $tag,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tag = Tag::withCount('posts')->findOrFail($id);

        return response()->json([
            'tag' => $tag,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tag = Tag::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:tags,name,' . $id,
            'slug' => 'nullable|string|unique:tags,slug,' . $id,
        ]);

        // Update tag
        $tag->update($validated);

        // Log activity
        ActivityLog::log('update', $tag, 'Updated tag: ' . $tag->name);

        return response()->json([
            'message' => 'Tag updated successfully',
            'tag' => $tag,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tag = Tag::findOrFail($id);
        $name = $tag->name;

        // Tag can be deleted even if it has posts (it will just detach from posts)
        $tag->delete();

        // Log activity
        ActivityLog::log('delete', null, 'Deleted tag: ' . $name);

        return response()->json([
            'message' => 'Tag deleted successfully',
        ]);
    }
}
