<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;

class Hand
{
    /** @var GameToken[] */
    private array $cards = [];

    public function add(GameToken $card): void
    {
        $this->cards[] = $card;
    }

    public function remove(GameToken $card): void
    {
        $this->cards = array_values(
            array_filter($this->cards, fn (GameToken $c) => $c->getId() !== $card->getId())
        );
    }

    public function count(): int
    {
        return count($this->cards);
    }

    /** @return GameToken[] */
    public function all(): array
    {
        return $this->cards;
    }

    public function isEmpty(): bool
    {
        return $this->cards === [];
    }
}
