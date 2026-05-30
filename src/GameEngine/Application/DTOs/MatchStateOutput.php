<?php

namespace OnePieceTCG\GameEngine\Application\DTOs;

use OnePieceTCG\GameEngine\Domain\Aggregates\Match\GameMatch;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchStatus;
use OnePieceTCG\GameEngine\Domain\ValueObjects\TurnPhase;

final readonly class MatchStateOutput
{
    public function __construct(
        public string $matchId,
        public MatchStatus $status,
        public TurnPhase $currentPhase,
        public string $activePlayerId,
        public int $turnNumber,
        public ?string $winnerId,
    ) {}

    public static function fromMatch(GameMatch $match): self
    {
        return new self(
            matchId: $match->getId()->value,
            status: $match->getStatus(),
            currentPhase: $match->getCurrentPhase(),
            activePlayerId: $match->getActivePlayerId()->value,
            turnNumber: $match->getTurnNumber(),
            winnerId: $match->getResult()?->winnerId,
        );
    }
}
