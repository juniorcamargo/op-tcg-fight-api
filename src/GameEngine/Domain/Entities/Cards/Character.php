<?php

namespace OnePieceTCG\Domain\Entities\Cards;

use OnePiece\GameEngine\Domain\ValueObjects\CardColors;

class Character extends GameCard
{
    protected int $cost;
    protected int $power;
    protected ?int $counter;
    protected string $attribute;

    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        int $cost,
        int $power,
        ?int $counter,
        string $attribute
    ) {
        parent::__construct($cardCode, $name, $colors, $types);
        $this->cost = $cost;
        $this->power = $power;
        $this->counter = $counter;
        $this->attribute = $attribute;
    }
}
