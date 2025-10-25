<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Page;
use App\Models\User;
use App\Models\Media;
use App\Models\Category;
use App\Models\Tag;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics and overview.
     */
    public function index(Request $request)
    {
        // Posts statistics
        $postsTotal = Post::count();
        $postsPublished = Post::where('status', 'published')->count();
        $postsDraft = Post::where('status', 'draft')->count();
        $postsScheduled = Post::where('status', 'scheduled')->count();

        // Pages statistics
        $pagesTotal = Page::count();
        $pagesPublished = Page::where('status', 'published')->count();
        $pagesDraft = Page::where('status', 'draft')->count();

        // Users statistics
        $usersTotal = User::count();
        $usersByRole = DB::table('role_user')
            ->join('roles', 'role_user.role_id', '=', 'roles.id')
            ->select('roles.name', 'roles.display_name', DB::raw('count(*) as count'))
            ->groupBy('roles.id', 'roles.name', 'roles.display_name')
            ->get();

        // Media statistics
        $mediaTotal = Media::count();
        $mediaTotalSize = Media::sum('size'); // in bytes
        $mediaByType = [
            'images' => Media::where('mime_type', 'like', 'image/%')->count(),
            'videos' => Media::where('mime_type', 'like', 'video/%')->count(),
            'documents' => Media::whereIn('mime_type', [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->count(),
        ];

        // Categories & Tags
        $categoriesTotal = Category::count();
        $tagsTotal = Tag::count();

        // Recent activities
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        // Popular posts (by views)
        $popularPosts = Post::where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get(['id', 'title', 'slug', 'views_count', 'published_at']);

        // Popular pages (by views)
        $popularPages = Page::where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get(['id', 'title', 'slug', 'views_count', 'published_at']);

        // Recent posts
        $recentPosts = Post::with('author')
            ->latest()
            ->take(5)
            ->get(['id', 'title', 'status', 'author_id', 'created_at']);

        // Content created in last 30 days
        $last30Days = now()->subDays(30);
        $recentContent = [
            'posts' => Post::where('created_at', '>=', $last30Days)->count(),
            'pages' => Page::where('created_at', '>=', $last30Days)->count(),
            'media' => Media::where('created_at', '>=', $last30Days)->count(),
        ];

        // Chart data: Content creation over last 7 days
        $contentCreationChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $contentCreationChart[] = [
                'date' => $date,
                'label' => now()->subDays($i)->format('M d'),
                'posts' => Post::whereDate('created_at', $date)->count(),
                'pages' => Page::whereDate('created_at', $date)->count(),
            ];
        }

        // Chart data: Views trend over last 7 days (simulated for now)
        $viewsTrendChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $viewsTrendChart[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('M d'),
                'views' => rand(50, 200), // In production, track actual views per day
            ];
        }

        // Post status distribution for pie chart
        $postStatusChart = [
            ['status' => 'Published', 'count' => $postsPublished],
            ['status' => 'Draft', 'count' => $postsDraft],
            ['status' => 'Scheduled', 'count' => $postsScheduled],
        ];

        return response()->json([
            'stats' => [
                'posts' => [
                    'total' => $postsTotal,
                    'published' => $postsPublished,
                    'draft' => $postsDraft,
                    'scheduled' => $postsScheduled,
                ],
                'pages' => [
                    'total' => $pagesTotal,
                    'published' => $pagesPublished,
                    'draft' => $pagesDraft,
                ],
                'users' => [
                    'total' => $usersTotal,
                    'by_role' => $usersByRole,
                ],
                'media' => [
                    'total' => $mediaTotal,
                    'total_size' => $mediaTotalSize,
                    'total_size_mb' => round($mediaTotalSize / 1024 / 1024, 2),
                    'by_type' => $mediaByType,
                ],
                'categories' => $categoriesTotal,
                'tags' => $tagsTotal,
            ],
            'recent_activities' => $recentActivities,
            'popular_posts' => $popularPosts,
            'popular_pages' => $popularPages,
            'recent_posts' => $recentPosts,
            'recent_content_30_days' => $recentContent,
            'charts' => [
                'content_creation' => $contentCreationChart,
                'views_trend' => $viewsTrendChart,
                'post_status' => $postStatusChart,
            ],
        ]);
    }
}
