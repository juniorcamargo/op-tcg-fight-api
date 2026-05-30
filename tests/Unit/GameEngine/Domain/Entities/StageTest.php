<?php

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\StageToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

function makeStage(int $cost = 2): StageToken
{
    return new StageToken(new CardSnapshot(
        cardCode: 'OP01-070',
        name: 'Thousand Sunny',
        types: [],
        colors: ['Red'],
        attribute: null,
        power: null,
        life: null,
        cost: $cost,
        counter: null,
        allowedPhases: [],
    ));
}

test('getCost returns correct value', function () {
    $stage = makeStage(cost: 3);

    expect($stage->getCost())->toBe(3);
});

test('getCardCode returns correct value via snapshot', function () {
    $stage = makeStage();

    expect($stage->getSnapshot()->cardCode)->toBe('OP01-070');
});

test('getName returns correct value via snapshot', function () {
    $stage = makeStage();

    expect($stage->getSnapshot()->name)->toBe('Thousand Sunny');
});

test('stage starts in Active status', function () {
    $stage = makeStage();

    expect($stage->getStatus())->toBe(CardStatus::ACTIVE);
});

test('stage cannot be targeted', function () {
    $stage = makeStage();

    expect($stage->canBeTargeted())->toBeFalse();
});
