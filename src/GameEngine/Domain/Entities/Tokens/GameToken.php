<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

use Illuminate\Support\Str;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

abstract class GameToken
{
    protected string $id;

    protected CardStatus $status;

    protected array $temporaryEffects = [];

    public function __construct(protected readonly CardSnapshot $snapshot)
    {
        $this->id = Str::uuid()->toString();
        $this->status = CardStatus::ACTIVE;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getStatus(): CardStatus
    {
        return $this->status;
    }

    public function getSnapshot(): CardSnapshot
    {
        return $this->snapshot;
    }

    public function canAttack(): bool
    {
        return $this->status->isActive();
    }

    public function rest(): void
    {
        $this->status = CardStatus::RESTED;
    }

    public function activate(): void
    {
        $this->status = CardStatus::ACTIVE;
    }

    abstract public function canBeTargeted(): bool;
}
