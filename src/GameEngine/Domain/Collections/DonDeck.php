<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckSizeException;

class DonDeck
{
    private const REQUIRED_SIZE = 10;

    /** @var DonToken[] */
    private array $cards;

    /** @param DonToken[] $cards */
    public function __construct(array $cards)
    {
        if (count($cards) !== self::REQUIRED_SIZE) {
            throw new InvalidDeckSizeException(self::REQUIRED_SIZE, count($cards));
        }

        $this->cards = array_values($cards);
    }

    public function draw(): ?DonToken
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
}
