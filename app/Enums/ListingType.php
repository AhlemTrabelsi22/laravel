<?php

namespace App\Enums;

enum ListingType: string
{
    case SELL = 'sell';
    case FREE = 'free';
    case REPAIR = 'repair';

    public function label(): string
    {
        return match($this) {
            self::SELL => 'For Sale',
            self::FREE => 'Free',
            self::REPAIR => 'Needs Repair',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::SELL => 'green',
            self::FREE => 'cyan',
            self::REPAIR => 'orange',
        };
    }
}
