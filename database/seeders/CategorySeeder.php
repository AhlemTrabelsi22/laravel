<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->newLine();
        $this->command->info('📁 Categories Seeding');
        $this->command->line('   ───────────────────────────────────────');

        // Create top-level categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics-' . \Str::lower(\Str::random(5)),
            'is_active' => true,
        ]);

        $furniture = Category::create([
            'name' => 'Furniture',
            'slug' => 'furniture-' . \Str::lower(\Str::random(5)),
            'is_active' => true,
        ]);

        $appliances = Category::create([
            'name' => 'Appliances',
            'slug' => 'appliances-' . \Str::lower(\Str::random(5)),
            'is_active' => true,
        ]);

        $sports = Category::create([
            'name' => 'Sports & Outdoors',
            'slug' => 'sports-outdoors-' . \Str::lower(\Str::random(5)),
            'is_active' => true,
        ]);

        $books = Category::create([
            'name' => 'Books & Media',
            'slug' => 'books-media-' . \Str::lower(\Str::random(5)),
            'is_active' => true,
        ]);

        // Create subcategories for Electronics
        Category::create([
            'name' => 'Computers',
            'slug' => 'computers-' . \Str::lower(\Str::random(5)),
            'parent_id' => $electronics->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Mobile Phones',
            'slug' => 'mobile-phones-' . \Str::lower(\Str::random(5)),
            'parent_id' => $electronics->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Audio & Video',
            'slug' => 'audio-video-' . \Str::lower(\Str::random(5)),
            'parent_id' => $electronics->id,
            'is_active' => true,
        ]);

        // Create subcategories for Furniture
        Category::create([
            'name' => 'Living Room',
            'slug' => 'living-room-' . \Str::lower(\Str::random(5)),
            'parent_id' => $furniture->id,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Bedroom',
            'slug' => 'bedroom-' . \Str::lower(\Str::random(5)),
            'parent_id' => $furniture->id,
            'is_active' => true,
        ]);

        // Create an inactive category for testing
        Category::create([
            'name' => 'Archived Items',
            'slug' => 'archived-items-' . \Str::lower(\Str::random(5)),
            'is_active' => false,
        ]);

        $totalCategories = Category::count();
        $activeCategories = Category::where('is_active', true)->count();
        $subcategories = Category::whereNotNull('parent_id')->count();

        $this->command->info("   ✓ Total: {$totalCategories} ({$activeCategories} active)");
        $this->command->info("   ✓ Top-level: 5, Subcategories: {$subcategories}");
    }
}
