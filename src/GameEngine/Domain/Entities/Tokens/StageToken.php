<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

class StageToken extends GameToken
{
    public function getCost(): int
    {
        return $this->snapshot->cost;
    }

    public function canBeTargeted(): bool
    {
        return false;
    }
}
