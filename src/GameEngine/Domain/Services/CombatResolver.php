<?php

namespace OnePieceTCG\GameEngine\Domain\Services;

use OnePieceTCG\GameEngine\Domain\Aggregates\Player\Player;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\LeaderToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidAttackTargetException;

final readonly class CombatResult
{
    public function __construct(
        public bool $defenderTookDamage,
    ) {}
}

/**
 * Resolve um ataque entre um atacante e um alvo.
 *
 * Regras:
 * - Atacante deve estar Active e não pode ser nulo
 * - Líder sempre pode ser alvo; Character só pode ser alvo quando Rested
 * - Se poder do atacante >= poder do defensor, defensor sofre dano de vida
 * - O atacante repousa após atacar
 */
final class CombatResolver
{
    public function resolve(
        Player $attackingPlayer,
        Player $defendingPlayer,
        string $attackerTokenId,
        string $defenderTokenId,
    ): CombatResult {
        $attacker = $this->findAttacker($attackingPlayer, $attackerTokenId);
        $defender = $this->findDefender($defendingPlayer, $defenderTokenId);

        if (! $attacker->canAttack()) {
            throw new InvalidAttackTargetException('Attacker is not in Active status.');
        }

        if (! $defender->canBeTargeted()) {
            throw new InvalidAttackTargetException('Defender cannot be targeted in its current status.');
        }

        $attackerPower = $this->calculatePower($attacker, $attackingPlayer);
        $defenderPower = $this->calculatePower($defender, $defendingPlayer);

        $attacker->rest();

        $defenderTookDamage = $attackerPower >= $defenderPower;

        if ($defenderTookDamage) {
            $defendingPlayer->receiveLifeDamage();
        }

        return new CombatResult(defenderTookDamage: $defenderTookDamage);
    }

    private function calculatePower(GameToken $token, Player $player): int
    {
        $basePower = match (true) {
            $token instanceof LeaderToken    => $token->getPower(),
            $token instanceof CharacterToken => $token->getPower(),
            default                          => 0,
        };

        $donBonus = 0;
        foreach ($player->getDonArea() as $don) {
            if ($don->isAttached() && $don->getAttachedTo()?->getId() === $token->getId()) {
                $donBonus += $don->getPowerBonus();
            }
        }

        return $basePower + $donBonus;
    }

    private function findAttacker(Player $player, string $tokenId): GameToken
    {
        if ($player->getLeader()->getId() === $tokenId) {
            return $player->getLeader();
        }

        foreach ($player->getCharacterArea() as $character) {
            if ($character->getId() === $tokenId) {
                return $character;
            }
        }

        throw new InvalidAttackTargetException("Attacker token '{$tokenId}' not found.");
    }

    private function findDefender(Player $player, string $tokenId): GameToken
    {
        if ($player->getLeader()->getId() === $tokenId) {
            return $player->getLeader();
        }

        foreach ($player->getCharacterArea() as $character) {
            if ($character->getId() === $tokenId) {
                return $character;
            }
        }

        throw new InvalidAttackTargetException("Defender token '{$tokenId}' not found.");
    }
}
