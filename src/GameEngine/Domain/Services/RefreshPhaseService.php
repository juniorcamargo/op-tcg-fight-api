<?php

namespace OnePieceTCG\GameEngine\Domain\Services;

use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;

/**
 * Executa a Refresh Phase para o jogador ativo:
 * - Ativa todos os Dons (área + anexados)
 * - Desanexa todos os Dons de volta para a Don Area
 * - Ativa o Líder
 */
final class RefreshPhaseService
{
    public function execute(Player $player): void
    {
        $player->detachAllDons();
        $player->activateAllDons();
        $player->getLeader()->activate();

        foreach ($player->getCharacterArea() as $character) {
            $character->activate();
        }
    }
}
