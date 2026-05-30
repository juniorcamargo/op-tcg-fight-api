<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

final class NotYourTurnException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('It is not your turn to act.');
    }
}
