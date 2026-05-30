<?php

namespace OnePieceTCG\Catalog\Domain\Entities;

use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;
use OnePieceTCG\Catalog\Domain\ValueObjects\EventPhase;

class EventDefinition extends CardDefinition
{
    /** @param string[] $types
     *  @param EventPhase[] $allowedPhases */
    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        CardRarity $rarity,
        private readonly int $cost,
        private readonly array $allowedPhases,
    ) {
        parent::__construct($cardCode, $name, $colors, $types, $rarity);
    }

    public function getCost(): int
    {
        return $this->cost;
    }

    /** @return EventPhase[] */
    public function getAllowedPhases(): array
    {
        return $this->allowedPhases;
    }

    public function isPlayableIn(EventPhase $phase): bool
    {
        return in_array($phase, $this->allowedPhases, true);
    }
}
