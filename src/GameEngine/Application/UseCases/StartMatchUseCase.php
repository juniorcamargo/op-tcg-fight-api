<?php

namespace OnePieceTCG\GameEngine\Application\UseCases;

use OnePieceTCG\GameEngine\Application\DTOs\DeckInput;
use OnePieceTCG\GameEngine\Application\DTOs\MatchStateOutput;
use OnePieceTCG\GameEngine\Application\DTOs\StartMatchInput;
use OnePieceTCG\GameEngine\Application\Ports\MatchRepository;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\GameMatch;
use OnePieceTCG\GameEngine\Domain\Aggregates\Match\MatchId;
use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;
use OnePieceTCG\GameEngine\Domain\Aggregates\Player\PlayerId;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\EventToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\LeaderToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\StageToken;
use OnePieceTCG\GameEngine\Domain\Ports\CardDefinitionProvider;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

final class StartMatchUseCase
{
    public function __construct(
        private readonly CardDefinitionProvider $cardProvider,
        private readonly MatchRepository $matchRepository,
    ) {}

    public function execute(StartMatchInput $input): MatchStateOutput
    {
        $playerOne = $this->buildPlayer($input->playerOneId, $input->playerOneDeck);
        $playerTwo = $this->buildPlayer($input->playerTwoId, $input->playerTwoDeck);

        $match = GameMatch::start(MatchId::generate(), $playerOne, $playerTwo);

        $this->matchRepository->save($match);

        return MatchStateOutput::fromMatch($match);
    }

    private function buildPlayer(string $playerId, DeckInput $deck): Player
    {
        $leaderSnapshot = $this->cardProvider->resolveCard($deck->leaderCode);
        $leader = new LeaderToken($leaderSnapshot);

        $mainDeck = array_map(
            fn (string $code) => $this->buildGameToken($this->cardProvider->resolveCard($code)),
            $deck->cardCodes,
        );

        $donDeck = array_map(fn () => new DonToken(), range(1, 10));

        return Player::create(
            PlayerId::fromString($playerId),
            $leader,
            $mainDeck,
            $donDeck,
        );
    }

    private function buildGameToken(CardSnapshot $snapshot): GameToken
    {
        return match (true) {
            $snapshot->power !== null && $snapshot->life !== null   => new LeaderToken($snapshot),
            $snapshot->power !== null && $snapshot->cost !== null   => new CharacterToken($snapshot),
            $snapshot->allowedPhases !== []                         => new EventToken($snapshot),
            default                                                 => new StageToken($snapshot),
        };
    }
}
