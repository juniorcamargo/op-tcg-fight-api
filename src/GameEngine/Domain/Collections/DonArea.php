<?php

namespace OnePieceTCG\GameEngine\Domain\Collections;

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;

class DonArea
{
    private const MAX_DONS = 10;

    /** @var DonToken[] */
    private array $dons = [];

    public function add(DonToken $don): void
    {
        if (count($this->dons) >= self::MAX_DONS) {
            return;
        }

        $this->dons[] = $don;
    }

    public function remove(DonToken $don): void
    {
        $this->dons = array_values(
            array_filter($this->dons, fn (DonToken $d) => $d->getId() !== $don->getId())
        );
    }

    /** @return DonToken[] */
    public function active(): array
    {
        return array_values(array_filter($this->dons, fn (DonToken $d) => $d->getStatus()->isActive()));
    }

    /** @return DonToken[] */
    public function all(): array
    {
        return $this->dons;
    }

    public function activateAll(): void
    {
        foreach ($this->dons as $don) {
            $don->activate();
        }
    }

    public function count(): int
    {
        return count($this->dons);
    }

    public function isFull(): bool
    {
        return count($this->dons) >= self::MAX_DONS;
    }
}
