<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

class InvalidDeckSizeException extends RuntimeException
{
    public function __construct(int $expected, int $actual)
    {
        parent::__construct("Deck must have exactly {$expected} cards, but {$actual} were provided.");
    }
}
