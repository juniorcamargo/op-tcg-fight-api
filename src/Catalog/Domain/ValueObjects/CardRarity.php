<?php

namespace OnePieceTCG\Catalog\Domain\ValueObjects;

enum CardRarity: string
{
    case COMMON = 'Common';
    case UNCOMMON = 'Uncommon';
    case RARE = 'Rare';
    case SUPER_RARE = 'Super Rare';
    case SECRET_RARE = 'Secret Rare';
    case LEADER = 'Leader';
    case PROMO = 'Promo';
}
