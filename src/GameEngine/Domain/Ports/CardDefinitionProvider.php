<?php

namespace OnePieceTCG\GameEngine\Domain\Ports;

use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

interface CardDefinitionProvider
{
    public function resolveCard(string $cardCode): CardSnapshot;
}
