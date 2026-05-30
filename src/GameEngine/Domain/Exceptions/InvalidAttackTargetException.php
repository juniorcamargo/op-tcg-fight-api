<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

final class InvalidAttackTargetException extends RuntimeException
{
    public function __construct(string $reason)
    {
        parent::__construct("Invalid attack target: {$reason}");
    }
}
