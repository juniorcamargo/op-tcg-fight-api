<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

class CharacterAreaFullException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Character area is full. Remove a character before adding a new one.');
    }
}
