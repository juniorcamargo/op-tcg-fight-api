<?php

namespace OnePieceTCG\GameEngine\Domain\Aggregates\Match;

use Illuminate\Support\Str;

final readonly class MatchId
{
    public function __construct(public string $value) {}

    public static function generate(): self
    {
        return new self(Str::uuid()->toString());
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }
}
