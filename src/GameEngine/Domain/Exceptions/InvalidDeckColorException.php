<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

class InvalidDeckColorException extends RuntimeException
{
    public function __construct(string $cardCode)
    {
        parent::__construct("Card '{$cardCode}' has no color in common with the leader's allowed colors.");
    }
}
