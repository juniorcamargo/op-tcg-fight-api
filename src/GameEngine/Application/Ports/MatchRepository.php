<?php

namespace OnePieceTCG\GameEngine\Application\Ports;

use OnePieceTCG\GameEngine\Domain\Aggregates\Match\GameMatch;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchId;

interface MatchRepository
{
    public function save(GameMatch $match): void;

    public function findById(MatchId $id): GameMatch;
}
