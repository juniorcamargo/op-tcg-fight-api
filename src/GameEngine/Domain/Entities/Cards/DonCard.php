<?php

namespace OnePieceTCG\Domain\Entities\Cards;

use OnePieceTCG\Domain\Entities\Cards\Character;
use OnePieceTCG\Domain\Entities\Cards\GameEntity;
use OnePieceTCG\Domain\Entities\Cards\Leader;

class DonCard extends GameEntity
{
    protected Leader|Character|null $attachedTo = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function attachTo(Leader|Character $target): void
    {
        $this->attachedTo = $target;
    }

    public function detach(): void
    {
        $this->attachedTo = null;
    }

    public function getAttachedTo(): Leader|Character|null
    {
        return $this->attachedTo;
    }

    public function isAttached(): bool
    {
        return $this->attachedTo !== null;
    }
}
