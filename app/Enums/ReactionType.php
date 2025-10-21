<?php

namespace App\Enums;

enum ReactionType: string
{
    case LIKE = 'like';

    public function label(): string
    {
        return '👍 Like';
    }

    public function emoji(): string
    {
        return '👍';
    }
}
