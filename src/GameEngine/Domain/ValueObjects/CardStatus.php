<?php

namespace OnePieceTCG\GameEngine\Domain\ValueObjects;

enum CardStatus: string
{
    case ACTIVE = 'Active';
    case RESTED = 'Rested';

    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }

    public function isRested(): bool
    {
        return $this === self::RESTED;
    }
}
