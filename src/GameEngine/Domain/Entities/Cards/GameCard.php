<?php

namespace OnePieceTCG\Domain\Entities\Cards;

use OnePiece\GameEngine\Domain\ValueObjects\CardColors;
use OnePieceTCG\Domain\Entities\Cards\GameEntity;

class GameCard extends GameEntity
{
    protected string $cardcode;
    protected string $name;
    protected CardColors $colors;
    protected array $types = [];

    public function __construct(string $cardcode, string $name, CardColors $colors, array $types)
    {
        parent::__construct();
        $this->cardcode = $cardcode;
        $this->name = $name;
        $this->colors = $colors;
        $this->types = $types;
    }
}
