<?php

namespace OnePieceTCG\GameEngine\Application\DTOs;

final readonly class DeckInput
{
    /** @param string[] $cardCodes */
    public function __construct(
        public string $leaderCode,
        public array $cardCodes,
    ) {}
}
