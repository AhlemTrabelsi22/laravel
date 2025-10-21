<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingComment;
use App\Models\ListingReaction;
use App\Enums\ListingType;
use App\Enums\ListingStatus;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->newLine();
        $this->command->info('🏷️  Listings Seeding');
        $this->command->line('   ───────────────────────────────────────');

        // Get all active categories
        $categories = Category::active()->get();
        
        if ($categories->isEmpty()) {
            $this->command->warn('   ⚠ No active categories found. Run CategorySeeder first.');
            return;
        }

        // Get or create regular users
        $users = User::where('role', 'user')->get();
        
        if ($users->isEmpty()) {
            $users = User::factory(5)->create(['role' => 'user']);
        }

        // Create 30 listings with varied types and statuses
        $listings = collect();

        // Create 15 SELL listings
        for ($i = 0; $i < 15; $i++) {
            $listings->push(Listing::factory()
                ->sell()
                ->active()
                ->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                ]));
        }

        // Create 8 FREE listings
        for ($i = 0; $i < 8; $i++) {
            $listings->push(Listing::factory()
                ->free()
                ->active()
                ->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                ]));
        }

        // Create 5 REPAIR listings
        for ($i = 0; $i < 5; $i++) {
            $listings->push(Listing::factory()
                ->repair()
                ->active()
                ->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                ]));
        }

        // Create 2 reserved listings
        Listing::factory()
            ->reserved()
            ->count(2)
            ->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

        $totalComments = 0;
        // Create 60 comments distributed across listings
        foreach ($listings->random(20) as $listing) {
            $commentCount = rand(1, 5);
            
            for ($i = 0; $i < $commentCount; $i++) {
                ListingComment::factory()->create([
                    'listing_id' => $listing->id,
                    'user_id' => $users->random()->id,
                ]);
                $totalComments++;
            }
        }

        $totalReactions = 0;
        // Create reactions (ensuring unique user-listing combinations)
        foreach ($listings as $listing) {
            $reactorCount = rand(0, min($users->count(), 5));
            $reactors = $users->random($reactorCount);
            
            foreach ($reactors as $reactor) {
                try {
                    ListingReaction::factory()->create([
                        'listing_id' => $listing->id,
                        'user_id' => $reactor->id,
                    ]);
                    $totalReactions++;
                } catch (\Exception $e) {
                    // Skip if duplicate (unique constraint)
                    continue;
                }
            }
        }

        $this->command->info("   ✓ Listings: {$listings->count()} (15 sell, 8 free, 5 repair, 2 reserved)");
        $this->command->info("   ✓ Comments: {$totalComments}");
        $this->command->info("   ✓ Reactions: {$totalReactions}");
    }
}
