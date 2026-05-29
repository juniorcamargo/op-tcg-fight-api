<?php

namespace OnePieceTCG\Domain\Entities\Cards;

use OnePiece\GameEngine\Domain\ValueObjects\CardColors;

class Leader extends GameCard
{
    protected int $power;
    protected int $life;
    protected string $attribute;

    public function __construct(
        string $cardCode,
        string $name,
        CardColors $colors,
        array $types,
        int $power,
        int $life,
        string $attribute
    ) {
        parent::__construct($cardCode, $name, $colors, $types);
        $this->power = $power;
        $this->life = $life;
        $this->attribute = $attribute;
    }
}
