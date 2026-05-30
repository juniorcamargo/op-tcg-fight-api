<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

class EventToken extends GameToken
{
    public function getCost(): int
    {
        return $this->snapshot->cost;
    }

    /** @return string[] */
    public function getAllowedPhases(): array
    {
        return $this->snapshot->allowedPhases;
    }

    public function isPlayableIn(string $phase): bool
    {
        return in_array($phase, $this->snapshot->allowedPhases, true);
    }

    public function canBeTargeted(): bool
    {
        return false;
    }
}
