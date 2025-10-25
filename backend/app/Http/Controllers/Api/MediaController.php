<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Media::with('uploader');

        // Filter by folder
        if ($request->has('folder')) {
            if ($request->folder === 'null' || $request->folder === null) {
                $query->whereNull('folder');
            } else {
                $query->where('folder', $request->folder);
            }
        }

        // Filter by mime type
        if ($request->has('type')) {
            $type = $request->type;
            $query->where(function ($q) use ($type) {
                switch ($type) {
                    case 'image':
                        $q->where('mime_type', 'like', 'image/%');
                        break;
                    case 'video':
                        $q->where('mime_type', 'like', 'video/%');
                        break;
                    case 'document':
                        $q->whereIn('mime_type', [
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ]);
                        break;
                }
            });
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
        $perPage = $request->get('per_page', 20);
        $mediaItems = $query->paginate($perPage);

        return response()->json($mediaItems);
    }

    /**
     * Upload new media file(s)
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'folder' => 'nullable|string',
            'name' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $folder = $request->input('folder', 'uploads');

        // Generate unique filename
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        // Store file
        $path = $file->storeAs($folder, $fileName, 'public');

        // Create media record
        $media = Media::create([
            'name' => $request->input('name', $file->getClientOriginalName()),
            'file_name' => $fileName,
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'disk' => 'public',
            'size' => $file->getSize(),
            'folder' => $folder,
            'metadata' => [
                'original_name' => $file->getClientOriginalName(),
                'extension' => $file->getClientOriginalExtension(),
            ],
            'uploaded_by' => auth()->id(),
        ]);

        // Log activity
        ActivityLog::log('upload', $media, 'Uploaded file: ' . $media->name);

        return response()->json([
            'message' => 'File uploaded successfully',
            'media' => $media->load('uploader'),
        ], 201);
    }

    /**
     * Store a newly created resource in storage (metadata only).
     */
    public function store(Request $request)
    {
        // This method can be used to create media record without actual file upload
        // Useful if file is uploaded via other means (e.g., CDN, external service)
        $validated = $request->validate([
            'name' => 'required|string',
            'file_name' => 'required|string',
            'file_path' => 'required|string',
            'mime_type' => 'required|string',
            'disk' => 'required|string',
            'size' => 'required|integer',
            'folder' => 'nullable|string',
            'metadata' => 'nullable|array',
        ]);

        $validated['uploaded_by'] = auth()->id();

        $media = Media::create($validated);

        // Log activity
        ActivityLog::log('create', $media, 'Created media record: ' . $media->name);

        return response()->json([
            'message' => 'Media created successfully',
            'media' => $media->load('uploader'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $media = Media::with('uploader')->findOrFail($id);

        return response()->json([
            'media' => $media,
        ]);
    }

    /**
     * Update the specified resource in storage (metadata only).
     */
    public function update(Request $request, string $id)
    {
        $media = Media::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'folder' => 'nullable|string',
            'metadata' => 'nullable|array',
        ]);

        // Update media metadata
        $media->update($validated);

        // Log activity
        ActivityLog::log('update', $media, 'Updated media: ' . $media->name);

        return response()->json([
            'message' => 'Media updated successfully',
            'media' => $media->load('uploader'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);
        $name = $media->name;

        // Delete physical file
        if (Storage::disk($media->disk)->exists($media->file_path)) {
            Storage::disk($media->disk)->delete($media->file_path);
        }

        // Delete media record
        $media->delete();

        // Log activity
        ActivityLog::log('delete', null, 'Deleted media: ' . $name);

        return response()->json([
            'message' => 'Media deleted successfully',
        ]);
    }
}
