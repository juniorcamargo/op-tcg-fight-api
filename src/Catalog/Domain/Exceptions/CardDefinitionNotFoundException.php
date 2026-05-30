<?php

namespace OnePieceTCG\Catalog\Domain\Exceptions;

use RuntimeException;

final class CardDefinitionNotFoundException extends RuntimeException
{
    public function __construct(string $cardCode)
    {
        parent::__construct("Card definition not found for code: {$cardCode}");
    }
}
