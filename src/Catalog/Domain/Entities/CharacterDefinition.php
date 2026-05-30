<?php

namespace OnePieceTCG\Catalog\Domain\Entities;

use OnePieceTCG\Catalog\Domain\ValueObjects\CardAttribute;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;

class CharacterDefinition extends CardDefinition
{
    /** @param string[] $types */
    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        CardRarity $rarity,
        private readonly int $cost,
        private readonly int $power,
        private readonly ?int $counter,
        private readonly CardAttribute $attribute,
    ) {
        parent::__construct($cardCode, $name, $colors, $types, $rarity);
    }

    public function getCost(): int
    {
        return $this->cost;
    }

    public function getPower(): int
    {
        return $this->power;
    }

    public function getCounter(): ?int
    {
        return $this->counter;
    }

    public function getAttribute(): CardAttribute
    {
        return $this->attribute;
    }
}
