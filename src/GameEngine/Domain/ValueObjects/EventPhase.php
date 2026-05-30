<?php

namespace OnePieceTCG\GameEngine\Domain\ValueObjects;

enum EventPhase: string
{
    case MAIN = 'Main';
    case COUNTER = 'Counter';
}
