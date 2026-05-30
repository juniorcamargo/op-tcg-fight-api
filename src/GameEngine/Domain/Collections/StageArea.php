<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\StageToken;

class StageArea
{
    private ?StageToken $stage = null;

    public function add(StageToken $stage): void
    {
        $this->stage = $stage;
    }

    public function replace(StageToken $newStage): StageToken
    {
        if ($this->stage === null) {
            throw new \LogicException('Cannot replace a stage when none is active.');
        }

        $previous = $this->stage;
        $this->stage = $newStage;

        return $previous;
    }

    public function remove(): void
    {
        $this->stage = null;
    }

    public function get(): ?StageToken
    {
        return $this->stage;
    }

    public function hasStage(): bool
    {
        return $this->stage !== null;
    }
}
