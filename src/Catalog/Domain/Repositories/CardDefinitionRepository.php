<?php

namespace OnePieceTCG\Catalog\Domain\Repositories;

use OnePieceTCG\Catalog\Domain\Entities\CardDefinition;

interface CardDefinitionRepository
{
    public function findByCode(string $cardCode): CardDefinition;

    /** @return CardDefinition[] */
    public function findAll(): array;
}
