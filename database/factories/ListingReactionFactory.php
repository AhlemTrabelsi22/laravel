<?php

namespace Database\Factories;

use App\Models\ListingReaction;
use App\Models\Listing;
use App\Models\User;
use App\Enums\ReactionType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingReactionFactory extends Factory
{
    protected $model = ListingReaction::class;

    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'user_id' => User::factory(),
            'type' => ReactionType::LIKE, // Only LIKE is available
        ];
    }
}
