<?php

namespace OnePieceTCG\GameEngine\Domain\ValueObjects;

enum TurnPhase
{
    case REFRESH;
    case DRAW;
    case DON;
    case MAIN;
    case END;

    public function next(): self
    {
        return match ($this) {
            self::REFRESH => self::DRAW,
            self::DRAW    => self::DON,
            self::DON     => self::MAIN,
            self::MAIN    => self::END,
            self::END     => self::REFRESH,
        };
    }

    public function isMainPhase(): bool
    {
        return $this === self::MAIN;
    }
}
