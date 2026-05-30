<?php

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\LeaderToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

function makeLeader(
    string $cardCode = 'OP01-001',
    string $name = 'Monkey D. Luffy',
    array $colors = ['Red'],
    array $types = ['Straw Hat Pirates'],
    int $power = 5000,
    int $life = 5,
    string $attribute = 'Strike',
): LeaderToken {
    return new LeaderToken(new CardSnapshot(
        cardCode: $cardCode,
        name: $name,
        types: $types,
        colors: $colors,
        attribute: $attribute,
        power: $power,
        life: $life,
        cost: null,
        counter: null,
        allowedPhases: [],
    ));
}

test('leader can always be targeted regardless of status', function () {
    $leader = makeLeader();

    expect($leader->canBeTargeted())->toBeTrue();

    $leader->rest();

    expect($leader->canBeTargeted())->toBeTrue();
});

test('leader can attack when Active', function () {
    $leader = makeLeader();

    expect($leader->canAttack())->toBeTrue();
});

test('leader cannot attack when Rested', function () {
    $leader = makeLeader();
    $leader->rest();

    expect($leader->canAttack())->toBeFalse();
});

test('leader starts in Active status', function () {
    $leader = makeLeader();

    expect($leader->getStatus())->toBe(CardStatus::ACTIVE);
});

test('getPower returns correct value', function () {
    $leader = makeLeader(power: 6000);

    expect($leader->getPower())->toBe(6000);
});

test('getLife returns correct value', function () {
    $leader = makeLeader(life: 4);

    expect($leader->getLife())->toBe(4);
});

test('getAttribute returns correct string value via snapshot', function () {
    $leader = makeLeader(attribute: 'Wisdom');

    expect($leader->getSnapshot()->attribute)->toBe('Wisdom');
});

test('getCardCode returns correct value via snapshot', function () {
    $leader = makeLeader(cardCode: 'OP01-L001');

    expect($leader->getSnapshot()->cardCode)->toBe('OP01-L001');
});

test('each leader token has a unique id', function () {
    $a = makeLeader();
    $b = makeLeader();

    expect($a->getId())->not->toBe($b->getId());
});

test('activate restores Active status after rest', function () {
    $leader = makeLeader();
    $leader->rest();
    $leader->activate();

    expect($leader->getStatus())->toBe(CardStatus::ACTIVE);
    expect($leader->canAttack())->toBeTrue();
});
