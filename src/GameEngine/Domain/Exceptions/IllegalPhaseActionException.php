<?php

namespace OnePieceTCG\GameEngine\Domain\Exceptions;

use RuntimeException;

final class IllegalPhaseActionException extends RuntimeException
{
    public function __construct(string $action, string $currentPhase)
    {
        parent::__construct("Action '{$action}' is not allowed during phase '{$currentPhase}'.");
    }
}
