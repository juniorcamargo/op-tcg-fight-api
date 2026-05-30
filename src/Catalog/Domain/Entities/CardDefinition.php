<?php

namespace OnePieceTCG\Catalog\Domain\Entities;

use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;

abstract class CardDefinition
{
    /** @param string[] $types */
    public function __construct(
        protected readonly string $cardCode,
        protected readonly string $name,
        protected readonly CardColors $colors,
        protected readonly array $types,
        protected readonly CardRarity $rarity,
    ) {}

    public function getCardCode(): string
    {
        return $this->cardCode;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getColors(): CardColors
    {
        return $this->colors;
    }

    /** @return string[] */
    public function getTypes(): array
    {
        return $this->types;
    }

    public function getRarity(): CardRarity
    {
        return $this->rarity;
    }
}
