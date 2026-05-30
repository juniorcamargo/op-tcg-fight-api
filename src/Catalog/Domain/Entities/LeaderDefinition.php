<?php

namespace OnePieceTCG\Catalog\Domain\Entities;

use OnePieceTCG\Catalog\Domain\ValueObjects\CardAttribute;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;

class LeaderDefinition extends CardDefinition
{
    /** @param string[] $types */
    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        CardRarity $rarity,
        private readonly int $power,
        private readonly int $life,
        private readonly CardAttribute $attribute,
    ) {
        parent::__construct($cardCode, $name, $colors, $types, $rarity);
    }

    public function getPower(): int
    {
        return $this->power;
    }

    public function getLife(): int
    {
        return $this->life;
    }

    public function getAttribute(): CardAttribute
    {
        return $this->attribute;
    }
}
