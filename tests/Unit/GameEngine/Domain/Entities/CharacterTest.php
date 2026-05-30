<?php

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

function makeCharacter(
    string $cardCode = 'OP01-001',
    string $name = 'Monkey D. Luffy',
    array $colors = ['Red'],
    array $types = ['Straw Hat Pirates'],
    int $cost = 3,
    int $power = 3000,
    ?int $counter = 1000,
    string $attribute = 'Strike',
): CharacterToken {
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: $name,
        types: $types,
        colors: $colors,
        attribute: $attribute,
        power: $power,
        life: null,
        cost: $cost,
        counter: $counter,
        allowedPhases: [],
    ));
}

test('character starts in Active status', function () {
    $character = makeCharacter();

    expect($character->getStatus())->toBe(CardStatus::ACTIVE);
});

test('character can attack when Active', function () {
    $character = makeCharacter();

    expect($character->canAttack())->toBeTrue();
});

test('character cannot attack when Rested', function () {
    $character = makeCharacter();
    $character->rest();

    expect($character->canAttack())->toBeFalse();
});

test('character cannot be targeted when Active', function () {
    $character = makeCharacter();

    expect($character->canBeTargeted())->toBeFalse();
});

test('character can be targeted when Rested', function () {
    $character = makeCharacter();
    $character->rest();

    expect($character->canBeTargeted())->toBeTrue();
});

test('rest changes status to Rested', function () {
    $character = makeCharacter();
    $character->rest();

    expect($character->getStatus())->toBe(CardStatus::RESTED);
});

test('activate changes status back to Active', function () {
    $character = makeCharacter();
    $character->rest();
    $character->activate();

    expect($character->getStatus())->toBe(CardStatus::ACTIVE);
    expect($character->canAttack())->toBeTrue();
});

test('getId returns a non-empty string', function () {
    $character = makeCharacter();

    expect($character->getId())->toBeString()->not->toBeEmpty();
});

test('each character has a unique id', function () {
    $a = makeCharacter();
    $b = makeCharacter();

    expect($a->getId())->not->toBe($b->getId());
});

test('getCardCode returns correct value via snapshot', function () {
    $character = makeCharacter(cardCode: 'OP02-005');

    expect($character->getSnapshot()->cardCode)->toBe('OP02-005');
});

test('getName returns correct value via snapshot', function () {
    $character = makeCharacter(name: 'Roronoa Zoro');

    expect($character->getSnapshot()->name)->toBe('Roronoa Zoro');
});

test('getCost returns correct value', function () {
    $character = makeCharacter(cost: 5);

    expect($character->getCost())->toBe(5);
});

test('getPower returns correct value', function () {
    $character = makeCharacter(power: 5000);

    expect($character->getPower())->toBe(5000);
});

test('getCounter returns counter value when set', function () {
    $character = makeCharacter(counter: 2000);

    expect($character->getCounter())->toBe(2000);
});

test('getCounter returns null when not set', function () {
    $character = makeCharacter(counter: null);

    expect($character->getCounter())->toBeNull();
});

test('getAttribute returns correct string value via snapshot', function () {
    $character = makeCharacter(attribute: 'Slash');

    expect($character->getSnapshot()->attribute)->toBe('Slash');
});

test('getColors returns the colors string array via snapshot', function () {
    $character = makeCharacter(colors: ['Red', 'Blue']);

    expect($character->getSnapshot()->colors)->toBe(['Red', 'Blue']);
});

test('getTypes returns the types array via snapshot', function () {
    $character = makeCharacter(types: ['Straw Hat Pirates', 'Supernovae']);

    expect($character->getSnapshot()->types)->toBe(['Straw Hat Pirates', 'Supernovae']);
});
