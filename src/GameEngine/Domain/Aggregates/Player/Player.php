<?php

namespace OnePieceTCG\GameEngine\Domain\Aggregates\Player;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\EventToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\LeaderToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\StageToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\CharacterAreaFullException;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckColorException;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckSizeException;

class Player
{
    private const MAIN_DECK_SIZE = 50;
    private const DON_DECK_SIZE = 10;
    private const MAX_CHARACTERS = 5;
    private const MAX_DON_AREA = 10;

    /** @var GameToken[] */
    private array $mainDeck;

    /** @var DonToken[] */
    private array $donDeck;

    /** @var GameToken[] */
    private array $hand = [];

    /** @var GameToken[] */
    private array $lifeArea;

    /** @var CharacterToken[] */
    private array $characterArea = [];

    private ?StageToken $stageArea = null;

    /** @var DonToken[] */
    private array $donArea = [];

    /** @var GameToken[] */
    private array $trash = [];

    /**
     * @param GameToken[]  $mainDeck
     * @param DonToken[]   $donDeck
     * @param GameToken[]  $initialHand
     */
    private function __construct(
        private readonly PlayerId $id,
        private readonly LeaderToken $leader,
        array $mainDeck,
        array $donDeck,
        array $initialHand,
    ) {
        $this->mainDeck = $mainDeck;
        $this->donDeck = $donDeck;
        $this->hand = $initialHand;
        $this->lifeArea = $this->buildLifeArea($leader);
    }

    /**
     * @param GameToken[]  $mainDeck   50 cartas, cores compatíveis com o líder
     * @param DonToken[]   $donDeck    exatamente 10 Dons
     * @param GameToken[]  $initialHand cartas já na mão (ex.: 5 iniciais)
     */
    public static function create(
        PlayerId $id,
        LeaderToken $leader,
        array $mainDeck,
        array $donDeck,
        array $initialHand = [],
    ): self {
        if (count($mainDeck) !== self::MAIN_DECK_SIZE) {
            throw new InvalidDeckSizeException(self::MAIN_DECK_SIZE, count($mainDeck));
        }

        if (count($donDeck) !== self::DON_DECK_SIZE) {
            throw new InvalidDeckSizeException(self::DON_DECK_SIZE, count($donDeck));
        }

        self::validateDeckColors($mainDeck, $leader);

        return new self($id, $leader, $mainDeck, $donDeck, $initialHand);
    }

    public function getId(): PlayerId
    {
        return $this->id;
    }

    public function getLeader(): LeaderToken
    {
        return $this->leader;
    }

    public function drawCard(): ?GameToken
    {
        if ($this->mainDeck === []) {
            return null;
        }

        $card = array_shift($this->mainDeck);
        $this->hand[] = $card;

        return $card;
    }

    public function drawDon(): ?DonToken
    {
        if ($this->donDeck === []) {
            return null;
        }

        if (count($this->donArea) >= self::MAX_DON_AREA) {
            return null;
        }

        $don = array_shift($this->donDeck);
        $this->donArea[] = $don;

        return $don;
    }

    public function playCharacter(string $tokenId, int $donCost): void
    {
        if (count($this->characterArea) >= self::MAX_CHARACTERS) {
            throw new CharacterAreaFullException();
        }

        $token = $this->removeFromHandById($tokenId);
        $this->restDonsForCost($donCost);
        $this->characterArea[] = $token;
    }

    public function playEvent(string $tokenId, int $donCost): EventToken
    {
        /** @var EventToken $token */
        $token = $this->removeFromHandById($tokenId);
        $this->restDonsForCost($donCost);
        $this->trash[] = $token;

        return $token;
    }

    public function playStage(string $tokenId, int $donCost): void
    {
        /** @var StageToken $token */
        $token = $this->removeFromHandById($tokenId);
        $this->restDonsForCost($donCost);

        if ($this->stageArea !== null) {
            $this->trash[] = $this->stageArea;
        }

        $this->stageArea = $token;
    }

    public function attachDon(string $donId, string $targetId): void
    {
        $don = $this->findDonInAreaById($donId);

        $target = $this->findAttachableTokenById($targetId);

        $don->attachTo($target);
    }

    public function receiveLifeDamage(): ?GameToken
    {
        if ($this->lifeArea === []) {
            return null;
        }

        $lifeCard = array_shift($this->lifeArea);
        $this->hand[] = $lifeCard;

        return $lifeCard;
    }

    public function restDonsForCost(int $cost): void
    {
        $active = array_values(array_filter($this->donArea, fn (DonToken $d) => $d->getStatus()->isActive()));

        for ($i = 0; $i < $cost && isset($active[$i]); $i++) {
            $active[$i]->rest();
        }
    }

    public function activateAllDons(): void
    {
        foreach ($this->donArea as $don) {
            $don->activate();
        }
    }

    public function detachAllDons(): void
    {
        foreach ($this->donArea as $don) {
            if ($don->isAttached()) {
                $don->detach();
            }
        }
    }

    public function hasEmptyDeck(): bool
    {
        return $this->mainDeck === [];
    }

    public function hasEmptyLife(): bool
    {
        return $this->lifeArea === [];
    }

    public function getLifeCount(): int
    {
        return count($this->lifeArea);
    }

    public function getDonAreaCount(): int
    {
        return count($this->donArea);
    }

    /** @return GameToken[] */
    public function getHand(): array
    {
        return $this->hand;
    }

    /** @return CharacterToken[] */
    public function getCharacterArea(): array
    {
        return $this->characterArea;
    }

    public function getStageArea(): ?StageToken
    {
        return $this->stageArea;
    }

    /** @return DonToken[] */
    public function getDonArea(): array
    {
        return $this->donArea;
    }

    /** @return GameToken[] */
    public function getTrash(): array
    {
        return $this->trash;
    }

    /** @return GameToken[] */
    private function buildLifeArea(LeaderToken $leader): array
    {
        $life = [];
        for ($i = 0; $i < $leader->getLife(); $i++) {
            $life[] = $this->drawFromMainDeckWithoutAddingToHand();
        }

        return array_filter($life);
    }

    private function drawFromMainDeckWithoutAddingToHand(): ?GameToken
    {
        if ($this->mainDeck === []) {
            return null;
        }

        return array_shift($this->mainDeck);
    }

    private function removeFromHandById(string $tokenId): GameToken
    {
        foreach ($this->hand as $index => $token) {
            if ($token->getId() === $tokenId) {
                unset($this->hand[$index]);
                $this->hand = array_values($this->hand);

                return $token;
            }
        }

        throw new \InvalidArgumentException("Token '{$tokenId}' not found in hand.");
    }

    private function findDonInAreaById(string $donId): DonToken
    {
        foreach ($this->donArea as $don) {
            if ($don->getId() === $donId) {
                return $don;
            }
        }

        throw new \InvalidArgumentException("Don '{$donId}' not found in Don Area.");
    }

    private function findAttachableTokenById(string $targetId): CharacterToken|LeaderToken
    {
        if ($this->leader->getId() === $targetId) {
            return $this->leader;
        }

        foreach ($this->characterArea as $character) {
            if ($character->getId() === $targetId) {
                return $character;
            }
        }

        throw new \InvalidArgumentException("Target '{$targetId}' not found in Character Area or Leader.");
    }

    /** @param GameToken[] $deck */
    private static function validateDeckColors(array $deck, LeaderToken $leader): void
    {
        $leaderColors = $leader->getSnapshot()->colors;

        foreach ($deck as $token) {
            $hasCommonColor = false;

            foreach ($token->getSnapshot()->colors as $color) {
                if (in_array($color, $leaderColors, true)) {
                    $hasCommonColor = true;
                    break;
                }
            }

            if (! $hasCommonColor) {
                throw new InvalidDeckColorException($token->getSnapshot()->cardCode);
            }
        }
    }
}
