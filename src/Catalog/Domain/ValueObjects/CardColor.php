<?php

namespace OnePieceTCG\Catalog\Domain\ValueObjects;

enum CardColor: string
{
    case RED = 'Red';
    case BLUE = 'Blue';
    case YELLOW = 'Yellow';
    case PURPLE = 'Purple';
    case BLACK = 'Black';
    case GREEN = 'Green';
}
