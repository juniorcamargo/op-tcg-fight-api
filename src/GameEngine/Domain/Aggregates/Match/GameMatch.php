<?php

namespace OnePieceTCG\GameEngine\Domain\Aggregates\Match;

use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;
use OnePieceTCG\GameEngine\Domain\Aggregates\Player\PlayerId;
use OnePieceTCG\GameEngine\Domain\Exceptions\IllegalPhaseActionException;
use OnePieceTCG\GameEngine\Domain\Exceptions\NotYourTurnException;
use OnePieceTCG\GameEngine\Domain\Services\CombatResolver;
use OnePieceTCG\GameEngine\Domain\Services\CombatResult;
use OnePieceTCG\GameEngine\Domain\Services\DonPhaseService;
use OnePieceTCG\GameEngine\Domain\Services\RefreshPhaseService;
use OnePieceTCG\GameEngine\Domain\Services\WinConditionChecker;
use OnePieceTCG\GameEngine\Domain\Services\WinResult;
use OnePieceTCG\GameEngine\Domain\ValueObjects\TurnPhase;

class GameMatch
{
    private MatchStatus $status;

    private TurnPhase $currentPhase;

    private int $turnNumber = 1;

    private ?WinResult $result = null;

    private function __construct(
        private readonly MatchId $id,
        private readonly Player $playerOne,
        private readonly Player $playerTwo,
        private PlayerId $activePlayerId,
    ) {
        $this->status = MatchStatus::InProgress;
        $this->currentPhase = TurnPhase::REFRESH;
    }

    public static function start(MatchId $id, Player $playerOne, Player $playerTwo): self
    {
        $match = new self($id, $playerOne, $playerTwo, $playerOne->getId());

        // Distribui 5 cartas iniciais para cada jogador
        for ($i = 0; $i < 5; $i++) {
            $playerOne->drawCard();
            $playerTwo->drawCard();
        }

        return $match;
    }

    public function advancePhase(PlayerId $requestingPlayer): void
    {
        $this->assertIsActivePlayer($requestingPlayer);
        $this->assertInProgress();

        $activePlayer = $this->getActivePlayer();

        $this->currentPhase = $this->currentPhase->next();

        match ($this->currentPhase) {
            TurnPhase::REFRESH => $this->executeRefresh($activePlayer),
            TurnPhase::DRAW    => $activePlayer->drawCard(),
            TurnPhase::DON     => $this->executeDon($activePlayer),
            TurnPhase::END     => $this->executeEnd(),
            default            => null,
        };
    }

    public function playCharacter(PlayerId $requestingPlayer, string $tokenId, int $donCost): void
    {
        $this->assertIsActivePlayer($requestingPlayer);
        $this->assertPhase(TurnPhase::MAIN, 'playCharacter');

        $this->getActivePlayer()->playCharacter($tokenId, $donCost);

        $this->checkWinConditions();
    }

    public function playEvent(PlayerId $requestingPlayer, string $tokenId, int $donCost): void
    {
        $this->assertIsActivePlayer($requestingPlayer);
        $this->assertPhase(TurnPhase::MAIN, 'playEvent');

        $this->getActivePlayer()->playEvent($tokenId, $donCost);

        $this->checkWinConditions();
    }

    public function attachDon(PlayerId $requestingPlayer, string $donId, string $targetId): void
    {
        $this->assertIsActivePlayer($requestingPlayer);
        $this->assertPhase(TurnPhase::MAIN, 'attachDon');

        $this->getActivePlayer()->attachDon($donId, $targetId);
    }

    public function declareAttack(
        PlayerId $requestingPlayer,
        string $attackerTokenId,
        string $defenderTokenId,
    ): CombatResult {
        $this->assertIsActivePlayer($requestingPlayer);
        $this->assertPhase(TurnPhase::MAIN, 'declareAttack');

        $resolver = new CombatResolver();
        $result = $resolver->resolve(
            $this->getActivePlayer(),
            $this->getDefendingPlayer(),
            $attackerTokenId,
            $defenderTokenId,
        );

        $this->checkWinConditions();

        return $result;
    }

    public function getId(): MatchId
    {
        return $this->id;
    }

    public function getStatus(): MatchStatus
    {
        return $this->status;
    }

    public function getCurrentPhase(): TurnPhase
    {
        return $this->currentPhase;
    }

    public function getActivePlayerId(): PlayerId
    {
        return $this->activePlayerId;
    }

    public function getTurnNumber(): int
    {
        return $this->turnNumber;
    }

    public function getPlayerOne(): Player
    {
        return $this->playerOne;
    }

    public function getPlayerTwo(): Player
    {
        return $this->playerTwo;
    }

    public function getResult(): ?WinResult
    {
        return $this->result;
    }

    private function getActivePlayer(): Player
    {
        return $this->activePlayerId->equals($this->playerOne->getId())
            ? $this->playerOne
            : $this->playerTwo;
    }

    private function getDefendingPlayer(): Player
    {
        return $this->activePlayerId->equals($this->playerOne->getId())
            ? $this->playerTwo
            : $this->playerOne;
    }

    private function executeRefresh(Player $player): void
    {
        (new RefreshPhaseService())->execute($player);
    }

    private function executeDon(Player $player): void
    {
        $isFirstPlayerFirstTurn = $this->activePlayerId->equals($this->playerOne->getId())
            && $this->turnNumber === 1;

        (new DonPhaseService())->execute($player, $isFirstPlayerFirstTurn);
    }

    private function executeEnd(): void
    {
        $this->switchActivePlayer();
        $this->turnNumber++;
        $this->currentPhase = TurnPhase::REFRESH;

        $this->executeRefresh($this->getActivePlayer());
    }

    private function switchActivePlayer(): void
    {
        $this->activePlayerId = $this->activePlayerId->equals($this->playerOne->getId())
            ? $this->playerTwo->getId()
            : $this->playerOne->getId();
    }

    private function checkWinConditions(): void
    {
        $checker = new WinConditionChecker();
        $result = $checker->check($this->playerOne, $this->playerTwo);

        if ($result !== null) {
            $this->result = $result;
            $this->status = MatchStatus::Finished;
        }
    }

    private function assertIsActivePlayer(PlayerId $playerId): void
    {
        if (! $this->activePlayerId->equals($playerId)) {
            throw new NotYourTurnException();
        }
    }

    private function assertPhase(TurnPhase $expected, string $action): void
    {
        if ($this->currentPhase !== $expected) {
            throw new IllegalPhaseActionException($action, $this->currentPhase->name);
        }
    }

    private function assertInProgress(): void
    {
        if ($this->status !== MatchStatus::InProgress) {
            throw new \LogicException('Cannot advance phase: match is not in progress.');
        }
    }
}
