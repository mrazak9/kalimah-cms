<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing menus
        DB::table('menu_items')->delete();
        DB::table('menus')->delete();

        // Create Primary Navigation Menu
        $primaryMenu = Menu::create([
            'name' => 'Primary Navigation',
            'location' => 'primary',
            'description' => 'Main navigation menu displayed in header',
        ]);

        // Add menu items
        MenuItem::create([
            'menu_id' => $primaryMenu->id,
            'title' => 'Home',
            'url' => '/',
            'type' => 'custom',
            'target' => '_self',
            'order' => 0,
        ]);

        MenuItem::create([
            'menu_id' => $primaryMenu->id,
            'title' => 'Blog',
            'url' => '/',
            'type' => 'custom',
            'target' => '_self',
            'order' => 1,
        ]);

        MenuItem::create([
            'menu_id' => $primaryMenu->id,
            'title' => 'About',
            'url' => '/pages/about',
            'type' => 'page',
            'target' => '_self',
            'order' => 2,
        ]);

        MenuItem::create([
            'menu_id' => $primaryMenu->id,
            'title' => 'Contact',
            'url' => '/pages/contact',
            'type' => 'page',
            'target' => '_self',
            'order' => 3,
        ]);

        // Create Footer Navigation Menu
        $footerMenu = Menu::create([
            'name' => 'Footer Navigation',
            'location' => 'footer',
            'description' => 'Secondary navigation displayed in footer',
        ]);

        MenuItem::create([
            'menu_id' => $footerMenu->id,
            'title' => 'Privacy Policy',
            'url' => '/pages/privacy-policy',
            'type' => 'page',
            'target' => '_self',
            'order' => 0,
        ]);

        MenuItem::create([
            'menu_id' => $footerMenu->id,
            'title' => 'Terms of Service',
            'url' => '/pages/terms-of-service',
            'type' => 'page',
            'target' => '_self',
            'order' => 1,
        ]);

        $this->command->info('Menus seeded successfully!');
    }
}
