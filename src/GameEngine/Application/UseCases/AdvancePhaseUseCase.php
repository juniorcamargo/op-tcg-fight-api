<?php

namespace OnePieceTCG\GameEngine\Application\UseCases;

use OnePieceTCG\GameEngine\Application\DTOs\MatchStateOutput;
use OnePieceTCG\GameEngine\Application\Ports\MatchRepository;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchId;
use OnePieceTCG\GameEngine\Domain\Aggregates\Player\PlayerId;

final class AdvancePhaseUseCase
{
    public function __construct(private readonly MatchRepository $matchRepository) {}

    public function execute(string $matchId, string $playerId): MatchStateOutput
    {
        $match = $this->matchRepository->findById(MatchId::fromString($matchId));

        $match->advancePhase(PlayerId::fromString($playerId));

        $this->matchRepository->save($match);

        return MatchStateOutput::fromMatch($match);
    }
}
