<?php

namespace OnePieceTCG\GameEngine\Domain\Services;

use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;

enum WinReason
{
    case LifeDepleted;
    case DeckOut;
}

final readonly class WinResult
{
    public function __construct(
        public string $winnerId,
        public string $loserId,
        public WinReason $reason,
    ) {}
}

final class WinConditionChecker
{
    public function check(Player $playerOne, Player $playerTwo): ?WinResult
    {
        if ($playerOne->hasEmptyLife()) {
            return new WinResult(
                winnerId: $playerTwo->getId()->value,
                loserId: $playerOne->getId()->value,
                reason: WinReason::LifeDepleted,
            );
        }

        if ($playerTwo->hasEmptyLife()) {
            return new WinResult(
                winnerId: $playerOne->getId()->value,
                loserId: $playerTwo->getId()->value,
                reason: WinReason::LifeDepleted,
            );
        }

        if ($playerOne->hasEmptyDeck()) {
            return new WinResult(
                winnerId: $playerTwo->getId()->value,
                loserId: $playerOne->getId()->value,
                reason: WinReason::DeckOut,
            );
        }

        if ($playerTwo->hasEmptyDeck()) {
            return new WinResult(
                winnerId: $playerOne->getId()->value,
                loserId: $playerTwo->getId()->value,
                reason: WinReason::DeckOut,
            );
        }

        return null;
    }
}
