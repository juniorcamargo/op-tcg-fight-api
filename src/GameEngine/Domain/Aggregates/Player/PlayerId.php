<?php

namespace OnePieceTCG\GameEngine\Domain\Aggregates\Player;

use Illuminate\Support\Str;

final readonly class PlayerId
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

    public function equals(PlayerId $other): bool
    {
        return $this->value === $other->value;
    }
}
