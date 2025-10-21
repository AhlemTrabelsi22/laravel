<?php

namespace App\Enums;

enum ListingCondition: string
{
    case LIKE_NEW = 'like_new';
    case GOOD = 'good';
    case POOR = 'poor';

    public function label(): string
    {
        return match($this) {
            self::LIKE_NEW => 'Like New',
            self::GOOD => 'Good',
            self::POOR => 'Poor',
        };
    }
}
