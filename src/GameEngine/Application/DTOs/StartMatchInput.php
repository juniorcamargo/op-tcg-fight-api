<?php

namespace OnePieceTCG\GameEngine\Application\DTOs;

final readonly class StartMatchInput
{
    public function __construct(
        public string $playerOneId,
        public DeckInput $playerOneDeck,
        public string $playerTwoId,
        public DeckInput $playerTwoDeck,
    ) {}
}
