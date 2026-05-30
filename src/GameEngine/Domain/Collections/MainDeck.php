<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckColorException;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckSizeException;

class MainDeck
{
    private const REQUIRED_SIZE = 50;

    /** @var GameToken[] */
    private array $cards;

    /**
     * @param GameToken[] $cards
     * @param string[]    $leaderColors  Color values from the leader's CardSnapshot (ex: ['Red'])
     */
    public function __construct(array $cards, array $leaderColors)
    {
        if (count($cards) !== self::REQUIRED_SIZE) {
            throw new InvalidDeckSizeException(self::REQUIRED_SIZE, count($cards));
        }

        $this->validateColors($cards, $leaderColors);

        $this->cards = array_values($cards);
    }

    public function draw(): ?GameToken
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

    /**
     * @param GameToken[] $cards
     * @param string[]    $leaderColors
     */
    private function validateColors(array $cards, array $leaderColors): void
    {
        foreach ($cards as $token) {
            $hasCommonColor = false;

            foreach ($token->getSnapshot()->colors as $color) {
                if (in_array($color, $leaderColors, true)) {
                    $hasCommonColor = true;
                    break;
                }
            }

            if (! $hasCommonColor) {
                throw new InvalidDeckColorException($token->getSnapshot()->cardCode);
            }
        }
    }
}
