<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\CharacterAreaFullException;

class CharacterArea
{
    private const MAX_CHARACTERS = 5;

    /** @var CharacterToken[] */
    private array $characters = [];

    public function add(CharacterToken $character): void
    {
        if ($this->isFull()) {
            throw new CharacterAreaFullException();
        }

        $this->characters[] = $character;
    }

    public function remove(CharacterToken $character): void
    {
        $this->characters = array_values(
            array_filter($this->characters, fn (CharacterToken $c) => $c->getId() !== $character->getId())
        );
    }

    public function isFull(): bool
    {
        return count($this->characters) >= self::MAX_CHARACTERS;
    }

    public function count(): int
    {
        return count($this->characters);
    }

    /** @return CharacterToken[] */
    public function all(): array
    {
        return $this->characters;
    }

    public function isEmpty(): bool
    {
        return $this->characters === [];
    }
}
