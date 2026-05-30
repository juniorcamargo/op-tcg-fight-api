<?php

namespace OnePieceTCG\GameEngine\Domain\ValueObjects;

use OnePieceTCG\Catalog\Domain\Entities\CharacterDefinition;
use OnePieceTCG\Catalog\Domain\Entities\EventDefinition;
use OnePieceTCG\Catalog\Domain\Entities\LeaderDefinition;
use OnePieceTCG\Catalog\Domain\Entities\StageDefinition;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardAttribute as CatalogCardAttribute;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColors as CatalogCardColors;
use OnePieceTCG\Catalog\Domain\ValueObjects\CardColor as CatalogCardColor;
use OnePieceTCG\Catalog\Domain\ValueObjects\EventPhase as CatalogEventPhase;

/**
 * Snapshot imutável dos atributos de catálogo de uma carta, capturado no início da partida.
 * Contém apenas o que o GameEngine precisa — não expõe tipos do Catalog para o restante do domínio.
 */
final readonly class CardSnapshot
{
    /**
     * @param string[]         $types
     * @param string[]         $colors    valores das cores (ex: ['Red', 'Blue'])
     * @param string[]         $allowedPhases  fases permitidas para Events
     */
    public function __construct(
        public string $cardCode,
        public string $name,
        public array $types,
        public array $colors,
        public ?string $attribute,
        public ?int $power,
        public ?int $life,
        public ?int $cost,
        public ?int $counter,
        public array $allowedPhases,
    ) {}

    public static function fromLeaderDefinition(LeaderDefinition $def): self
    {
        return new self(
            cardCode: $def->getCardCode(),
            name: $def->getName(),
            types: $def->getTypes(),
            colors: self::mapColors($def->getColors()),
            attribute: $def->getAttribute()->value,
            power: $def->getPower(),
            life: $def->getLife(),
            cost: null,
            counter: null,
            allowedPhases: [],
        );
    }

    public static function fromCharacterDefinition(CharacterDefinition $def): self
    {
        return new self(
            cardCode: $def->getCardCode(),
            name: $def->getName(),
            types: $def->getTypes(),
            colors: self::mapColors($def->getColors()),
            attribute: $def->getAttribute()->value,
            power: $def->getPower(),
            life: null,
            cost: $def->getCost(),
            counter: $def->getCounter(),
            allowedPhases: [],
        );
    }

    public static function fromEventDefinition(EventDefinition $def): self
    {
        return new self(
            cardCode: $def->getCardCode(),
            name: $def->getName(),
            types: $def->getTypes(),
            colors: self::mapColors($def->getColors()),
            attribute: null,
            power: null,
            life: null,
            cost: $def->getCost(),
            counter: null,
            allowedPhases: array_map(fn (CatalogEventPhase $p) => $p->value, $def->getAllowedPhases()),
        );
    }

    public static function fromStageDefinition(StageDefinition $def): self
    {
        return new self(
            cardCode: $def->getCardCode(),
            name: $def->getName(),
            types: $def->getTypes(),
            colors: self::mapColors($def->getColors()),
            attribute: null,
            power: null,
            life: null,
            cost: $def->getCost(),
            counter: null,
            allowedPhases: [],
        );
    }

    /** @return string[] */
    private static function mapColors(CatalogCardColors $colors): array
    {
        return array_map(fn (CatalogCardColor $c) => $c->value, $colors->all());
    }
}
