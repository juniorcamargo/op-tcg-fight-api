<?php

namespace OnePieceTCG\Domain\Entities\Cards;

use Illuminate\Support\Str;
use OnePieceTCG\Domain\ValueObjects\CardStatus;

abstract class GameEntity
{
    protected string $id;
    protected CardStatus $status;
    protected array $temporaryEffects = [];

    public function __construct()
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

    public function rest(): void
    {
        $this->status = CardStatus::RESTED;
    }

    public function activate(): void
    {
        $this->status = CardStatus::ACTIVE;
    }
}
