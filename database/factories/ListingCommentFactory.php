<?php

namespace Database\Factories;

use App\Models\ListingComment;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingCommentFactory extends Factory
{
    protected $model = ListingComment::class;

    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'user_id' => User::factory(),
            'body' => $this->faker->paragraph(),
        ];
    }
}
