<?php

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\EventToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeEvent(
    int $cost = 2,
    array $allowedPhases = ['Main'],
): EventToken {
    return new EventToken(new CardSnapshot(
        cardCode: 'OP01-050',
        name: 'Gum-Gum Pistol',
        types: [],
        colors: ['Red'],
        attribute: null,
        power: null,
        life: null,
        cost: $cost,
        counter: null,
        allowedPhases: $allowedPhases,
    ));
}

test('getCost returns correct value', function () {
    $event = makeEvent(cost: 3);

    expect($event->getCost())->toBe(3);
});

test('getAllowedPhases returns the configured phases as strings', function () {
    $event = makeEvent(allowedPhases: ['Main', 'Counter']);

    expect($event->getAllowedPhases())->toContain('Main', 'Counter');
});

test('isPlayableIn returns true for included phase', function () {
    $event = makeEvent(allowedPhases: ['Main']);

    expect($event->isPlayableIn('Main'))->toBeTrue();
});

test('isPlayableIn returns false for excluded phase', function () {
    $event = makeEvent(allowedPhases: ['Main']);

    expect($event->isPlayableIn('Counter'))->toBeFalse();
});

test('counter event is playable in counter phase only', function () {
    $event = makeEvent(allowedPhases: ['Counter']);

    expect($event->isPlayableIn('Counter'))->toBeTrue();
    expect($event->isPlayableIn('Main'))->toBeFalse();
});

test('event playable in both phases', function () {
    $event = makeEvent(allowedPhases: ['Main', 'Counter']);

    expect($event->isPlayableIn('Main'))->toBeTrue();
    expect($event->isPlayableIn('Counter'))->toBeTrue();
});

test('event cannot be targeted', function () {
    $event = makeEvent();

    expect($event->canBeTargeted())->toBeFalse();
});
