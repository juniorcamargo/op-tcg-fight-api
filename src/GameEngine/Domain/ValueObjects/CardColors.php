<?php

namespace OnePiece\GameEngine\Domain\ValueObjects;

use InvalidArgumentException;
use OnePiece\GameEngine\Domain\ValueObjects\CardColor;

final class CardColors
{
    /**
     * @var CardColor[]
     */
    private array $elements;

    /**
     * @param CardColor[] $colors
     */
    public function __construct(array $colors)
    {
        $this->validate($colors);
        $this->elements = array_values($colors);
    }

    public function contains(CardColor $color): bool
    {
        return in_array($color, $this->elements, true);
    }

    public function all(): array
    {
        return $this->elements;
    }

    public function isMulticolor(): bool
    {
        return count($this->elements) > 1;
    }

    public function equals(CardColors $other): bool
    {
        if (count($this->elements) !== count($other->all())) {
            return false;
        }

        foreach ($this->elements as $color) {
            if (!$other->contains($color)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Valida as regras de negócio estritas das cores do One Piece TCG.
     */
    private function validate(array $colors): void
    {
        $count = count($colors);

        if ($count < 1 || $count > 2) {
            throw new InvalidArgumentException("Uma carta no One Piece TCG deve ter exatamente 1 ou 2 cores.");
        }

        foreach ($colors as $color) {
            if (!$color instanceof CardColor) {
                throw new InvalidArgumentException("A coleção de cores deve conter apenas instâncias válidas de CardColor.");
            }
        }

        if ($count === 2 && $colors[0] == $colors[1]) {
            throw new InvalidArgumentException("Uma carta não pode ter cores duplicadas.");
        }
    }
}
