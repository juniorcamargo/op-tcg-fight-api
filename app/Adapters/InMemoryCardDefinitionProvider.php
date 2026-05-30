<?php

namespace App\Adapters;

use OnePieceTCG\Catalog\Domain\Entities\CharacterDefinition;
use OnePieceTCG\Catalog\Domain\Entities\LeaderDefinition;
use OnePieceTCG\Catalog\Domain\Exceptions\CardDefinitionNotFoundException;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardAttribute;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColor;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardRarity;
use OnePieceTCG\GameEngine\Domain\Ports\CardDefinitionProvider;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

/**
 * Implementação InMemory do CardDefinitionProvider para uso em testes e desenvolvimento sem banco.
 * Contém um catálogo mínimo de cartas hardcoded suficiente para instanciar partidas.
 */
final class InMemoryCardDefinitionProvider implements CardDefinitionProvider
{
    /** @var array<string, CardSnapshot> */
    private array $catalog;

    public function __construct()
    {
        $this->catalog = $this->buildCatalog();
    }

    public function resolveCard(string $cardCode): CardSnapshot
    {
        if (! isset($this->catalog[$cardCode])) {
            throw new CardDefinitionNotFoundException($cardCode);
        }

        return $this->catalog[$cardCode];
    }

    /** @return array<string, CardSnapshot> */
    private function buildCatalog(): array
    {
        $red = new CardColors([CardColor::RED]);
        $blue = new CardColors([CardColor::BLUE]);

        $leaderLuffy = new LeaderDefinition(
            cardCode: 'OP01-001',
            name: 'Monkey D. Luffy',
            colors: $red,
            types: ['Straw Hat Pirates'],
            rarity: CardRarity::LEADER,
            power: 5000,
            life: 5,
            attribute: CardAttribute::STRIKE,
        );

        $leaderZoro = new LeaderDefinition(
            cardCode: 'OP01-002',
            name: 'Roronoa Zoro',
            colors: $blue,
            types: ['Straw Hat Pirates'],
            rarity: CardRarity::LEADER,
            power: 5000,
            life: 4,
            attribute: CardAttribute::SLASH,
        );

        $characterLuffy = new CharacterDefinition(
            cardCode: 'OP01-003',
            name: 'Monkey D. Luffy',
            colors: $red,
            types: ['Straw Hat Pirates', 'Supernovae'],
            rarity: CardRarity::SUPER_RARE,
            cost: 5,
            power: 6000,
            counter: null,
            attribute: CardAttribute::STRIKE,
        );

        $characterZoro = new CharacterDefinition(
            cardCode: 'OP01-004',
            name: 'Roronoa Zoro',
            colors: $red,
            types: ['Straw Hat Pirates', 'Supernovae'],
            rarity: CardRarity::RARE,
            cost: 3,
            power: 5000,
            counter: 1000,
            attribute: CardAttribute::SLASH,
        );

        $snapshots = [];

        foreach ([$leaderLuffy, $leaderZoro] as $def) {
            $snapshots[$def->getCardCode()] = CardSnapshot::fromLeaderDefinition($def);
        }

        foreach ([$characterLuffy, $characterZoro] as $def) {
            $snapshots[$def->getCardCode()] = CardSnapshot::fromCharacterDefinition($def);
        }

        return $snapshots;
    }
}
