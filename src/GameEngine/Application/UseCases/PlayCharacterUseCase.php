<?php

namespace OnePieceTCG\GameEngine\Application\UseCases;

use OnePieceTCG\GameEngine\Application\DTOs\MatchStateOutput;
use OnePieceTCG\GameEngine\Application\Ports\MatchRepository;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchId;
use OnePieceTCG\GameEngine\Domain\Aggregates\Player\PlayerId;

final class PlayCharacterUseCase
{
    public function __construct(private readonly MatchRepository $matchRepository) {}

    public function execute(string $matchId, string $playerId, string $tokenId, int $donCost): MatchStateOutput
    {
        $match = $this->matchRepository->findById(MatchId::fromString($matchId));

        $match->playCharacter(PlayerId::fromString($playerId), $tokenId, $donCost);

        $this->matchRepository->save($match);

        return MatchStateOutput::fromMatch($match);
    }
}
