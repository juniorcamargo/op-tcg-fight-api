<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

class CharacterToken extends GameToken
{
    public function getPower(): int
    {
        return $this->snapshot->power;
    }

    public function getCost(): int
    {
        return $this->snapshot->cost;
    }

    public function getCounter(): ?int
    {
        return $this->snapshot->counter;
    }

    public function canBeTargeted(): bool
    {
        return $this->status->isRested();
    }
}
