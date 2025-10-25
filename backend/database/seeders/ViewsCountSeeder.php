<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Page;

class ViewsCountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add random view counts to published posts
        Post::where('status', 'published')->get()->each(function ($post) {
            $post->update(['views_count' => rand(10, 500)]);
        });

        // Add random view counts to published pages
        Page::where('status', 'published')->get()->each(function ($page) {
            $page->update(['views_count' => rand(5, 300)]);
        });

        $this->command->info('View counts seeded successfully!');
    }
}
