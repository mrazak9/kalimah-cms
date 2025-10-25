<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
});

// Public API endpoints (no authentication required)
Route::get('public/settings', [SettingController::class, 'index']);
Route::get('public/menus', [MenuController::class, 'index']);
Route::get('public/menus/{id}/items', [MenuItemController::class, 'index']);
Route::get('public/posts', [PostController::class, 'index']);
Route::get('public/posts/{slug}', [PostController::class, 'showBySlug']);
Route::get('public/pages', [PageController::class, 'index']);
Route::get('public/pages/{slug}', [PageController::class, 'showBySlug']);
Route::get('public/categories', [CategoryController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::put('/password', [ProfileController::class, 'updatePassword']);
        Route::post('/avatar', [ProfileController::class, 'uploadAvatar']);
        Route::delete('/avatar', [ProfileController::class, 'deleteAvatar']);
    });

    // Pages
    Route::apiResource('pages', PageController::class);

    // Posts
    Route::apiResource('posts', PostController::class);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Tags
    Route::apiResource('tags', TagController::class);

    // Media
    Route::apiResource('media', MediaController::class);
    Route::post('media/upload', [MediaController::class, 'upload']);

    // Menus
    Route::apiResource('menus', MenuController::class);
    Route::get('menus/{id}/items', [MenuItemController::class, 'index']);
    Route::post('menus/{id}/items/reorder', [MenuController::class, 'reorderItems']);

    // Menu Items
    Route::apiResource('menu-items', MenuItemController::class);

    // Users
    Route::apiResource('users', UserController::class);
    Route::post('users/{id}/roles', [UserController::class, 'assignRoles']);

    // Roles
    Route::apiResource('roles', RoleController::class);
    Route::post('roles/{id}/permissions', [RoleController::class, 'assignPermissions']);

    // Settings
    Route::get('settings', [SettingController::class, 'index']);
    Route::post('settings/bulk', [SettingController::class, 'bulkUpdate']);
    Route::post('settings', [SettingController::class, 'update']);
    Route::get('settings/{group}', [SettingController::class, 'getByGroup']);
});
