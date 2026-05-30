<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

class LeaderToken extends GameToken
{
    public function getPower(): int
    {
        return $this->snapshot->power;
    }

    public function getLife(): int
    {
        return $this->snapshot->life;
    }

    public function canBeTargeted(): bool
    {
        return true;
    }
}
