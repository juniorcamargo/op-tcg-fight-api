<?php

namespace OnePieceTCG\GameEngine\Domain\Services;

use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;

/**
 * Executa a Don Phase para o jogador ativo:
 * - Move 2 Dons do Don Deck para a Don Area (ou 1 se for o primeiro turno do primeiro jogador)
 */
final class DonPhaseService
{
    public function execute(Player $player, bool $isFirstPlayerFirstTurn = false): void
    {
        $donsToAdd = $isFirstPlayerFirstTurn ? 1 : 2;

        for ($i = 0; $i < $donsToAdd; $i++) {
            $player->drawDon();
        }
    }
}
