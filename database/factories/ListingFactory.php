<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use App\Models\Category;
use App\Enums\ListingType;
use App\Enums\ListingCondition;
use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement([
            ListingType::SELL,
            ListingType::SELL, // Weight towards sell
            ListingType::FREE,
            ListingType::REPAIR,
        ]);

        // For SELL type: has a price in TND
        // For FREE type: no price
        // For REPAIR type: no price
        if ($type === ListingType::SELL) {
            $price = $this->faker->randomFloat(3, 0.5, 500); // Random price between 0.5 and 500 TND
        } else {
            $price = null; // FREE and REPAIR types have no price
        }

        // Condition only matters for SELL type
        $condition = $type === ListingType::SELL 
            ? $this->faker->randomElement([
                ListingCondition::LIKE_NEW,
                ListingCondition::GOOD,
                ListingCondition::GOOD, // Weight towards good
                ListingCondition::POOR,
            ])
            : ($type === ListingType::REPAIR ? ListingCondition::POOR : null);

        $title = $this->faker->sentence(4);
        
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(6)),
            'description' => $this->faker->paragraphs(3, true),
            'type' => $type,
            'condition' => $condition,
            'price' => $price,
            'status' => $this->faker->randomElement([
                ListingStatus::ACTIVE,
                ListingStatus::ACTIVE, // Weight towards active
                ListingStatus::ACTIVE,
                ListingStatus::RESERVED,
                ListingStatus::COMPLETED,
            ]),
            'city' => $this->faker->city(),
            'cover_image' => null, // Can be set separately if needed
        ];
    }

    public function sell(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ListingType::SELL,
            'price' => $this->faker->randomFloat(3, 1, 500), // Price in TND between 1 and 500
            'condition' => $this->faker->randomElement([
                ListingCondition::LIKE_NEW,
                ListingCondition::GOOD,
                ListingCondition::POOR,
            ]),
        ]);
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ListingType::FREE,
            'price' => null,
            'condition' => null,
        ]);
    }

    public function repair(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ListingType::REPAIR,
            'price' => null,
            'condition' => ListingCondition::POOR, // Repair items are automatically Poor condition
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::ACTIVE,
        ]);
    }

    public function reserved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::RESERVED,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::COMPLETED,
        ]);
    }
}
