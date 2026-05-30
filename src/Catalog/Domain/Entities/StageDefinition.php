<?php

namespace OnePieceTCG\Catalog\Domain\Entities;

use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;

class StageDefinition extends CardDefinition
{
    /** @param string[] $types */
    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        CardRarity $rarity,
        private readonly int $cost,
    ) {
        parent::__construct($cardCode, $name, $colors, $types, $rarity);
    }

    public function getCost(): int
    {
        return $this->cost;
    }
}
