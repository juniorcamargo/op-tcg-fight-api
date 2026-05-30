<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;

class LifeArea
{
    /** @var GameToken[] */
    private array $cards;

    /** @param GameToken[] $cards */
    public function __construct(array $cards)
    {
        $this->cards = array_values($cards);
    }

    public function takeTop(): ?GameToken
    {
        return array_shift($this->cards);
    }

    public function count(): int
    {
        return count($this->cards);
    }

    public function isEmpty(): bool
    {
        return $this->cards === [];
    }

    /** @return GameToken[] */
    public function all(): array
    {
        return $this->cards;
    }
}
