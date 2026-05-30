<?php

namespace OnePieceTCG\GameEngine\Domain\Entities\Tokens;

use Illuminate\Support\Str;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

class DonToken
{
    private string $id;

    private CardStatus $status;

    private CharacterToken|LeaderToken|null $attachedTo = null;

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

    public function attachTo(CharacterToken|LeaderToken $target): void
    {
        $this->attachedTo = $target;
    }

    public function detach(): void
    {
        $this->attachedTo = null;
    }

    public function getAttachedTo(): CharacterToken|LeaderToken|null
    {
        return $this->attachedTo;
    }

    public function isAttached(): bool
    {
        return $this->attachedTo !== null;
    }

    public function getPowerBonus(): int
    {
        return $this->isAttached() ? 1000 : 0;
    }
}
