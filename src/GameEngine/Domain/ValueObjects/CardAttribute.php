<?php

namespace OnePieceTCG\GameEngine\Domain\ValueObjects;

enum CardAttribute: string
{
    case SLASH = 'Slash';
    case STRIKE = 'Strike';
    case RANGED = 'Ranged';
    case SPECIAL = 'Special';
    case WISDOM = 'Wisdom';
}
