<?php

namespace OnePieceTCG\Catalog\Domain\ValueObjects;

enum EventPhase: string
{
    case MAIN = 'Main';
    case COUNTER = 'Counter';
}
