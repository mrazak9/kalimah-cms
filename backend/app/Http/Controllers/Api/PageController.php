<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Page::with('author');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by template
        if ($request->has('template')) {
            $query->where('template', $request->template);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('content', 'like', "%{$request->search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->get('per_page', 15);
        $pages = $query->paginate($perPage);

        return response()->json([
            'pages' => $pages,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:pages,slug',
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'template' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'order' => 'nullable|integer',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Set author
        $validated['author_id'] = auth()->id();

        // Set default order if not provided
        if (!isset($validated['order'])) {
            $validated['order'] = Page::max('order') + 1;
        }

        // Create page
        $page = Page::create($validated);

        // Log activity
        ActivityLog::log('create', $page, 'Created page: ' . $page->title);

        return response()->json([
            'message' => 'Page created successfully',
            'page' => $page->load('author'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $page = Page::with('author')->findOrFail($id);

        return response()->json([
            'page' => $page,
        ]);
    }

    /**
     * Display the specified resource by slug.
     */
    public function showBySlug(string $slug)
    {
        $page = Page::with('author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Increment views count
        $page->increment('views_count');

        return response()->json([
            'page' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $page = Page::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'nullable|string|unique:pages,slug,' . $id,
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'template' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'sometimes|required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'order' => 'nullable|integer',
        ]);

        // Update page
        $page->update($validated);

        // Log activity
        ActivityLog::log('update', $page, 'Updated page: ' . $page->title);

        return response()->json([
            'message' => 'Page updated successfully',
            'page' => $page->load('author'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $page = Page::findOrFail($id);
        $title = $page->title;

        $page->delete();

        // Log activity
        ActivityLog::log('delete', null, 'Deleted page: ' . $title);

        return response()->json([
            'message' => 'Page deleted successfully',
        ]);
    }
}
