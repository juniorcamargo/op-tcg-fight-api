<?php

namespace App\Adapters;

use OnePieceTCG\GameEngine\Application\Ports\MatchRepository;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\GameMatch;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchId;
use RuntimeException;

final class InMemoryMatchRepository implements MatchRepository
{
    /** @var array<string, Match> */
    private array $matches = [];

    public function save(GameMatch $match): void
    {
        $this->matches[$match->getId()->value] = $match;
    }

    public function findById(MatchId $id): GameMatch
    {
        if (! isset($this->matches[$id->value])) {
            throw new RuntimeException("Match '{$id->value}' not found.");
        }

        return $this->matches[$id->value];
    }
}
