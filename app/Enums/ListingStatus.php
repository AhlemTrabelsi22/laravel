<?php
namespace App\Enums;

enum ListingStatus: string
{
    case ACTIVE = 'active';
    case RESERVED = 'reserved';
    case COMPLETED = 'completed';
    case HIDDEN = 'hidden';
    case CANCELED = 'canceled';
    case NEEDS_REPAIR = 'needs_repair';
    case IN_PROGRESS = 'in_progress';
    case FINISHED = 'finished';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Active',
            self::RESERVED => 'Reserved',
            self::COMPLETED => 'Completed',
            self::HIDDEN => 'Hidden',
            self::CANCELED => 'Canceled',
            self::NEEDS_REPAIR => 'Needs Repair',
            self::IN_PROGRESS => 'In Progress',
            self::FINISHED => 'Finished',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::ACTIVE => 'green',
            self::RESERVED => 'yellow',
            self::COMPLETED => 'blue',
            self::HIDDEN => 'gray',
            self::CANCELED => 'red',
            self::NEEDS_REPAIR => 'orange',
            self::IN_PROGRESS => 'purple',
            self::FINISHED => 'teal',
        };
    }
}
