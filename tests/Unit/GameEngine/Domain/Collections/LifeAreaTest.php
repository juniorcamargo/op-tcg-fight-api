<?php

use OnePieceTCG\GameEngine\Domain\Collections\LifeArea;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeLifeCard(string $cardCode = 'OP01-001'): GameToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: 'Life Card',
        types: [],
        colors: ['Red'],
        attribute: 'Strike',
        power: 1000,
        life: null,
        cost: 1,
        counter: null,
        allowedPhases: [],
    ));
}

test('initializes with provided cards', function () {
    $cards = [makeLifeCard('OP01-001'), makeLifeCard('OP01-002'), makeLifeCard('OP01-003')];
    $life = new LifeArea($cards);

    expect($life->count())->toBe(3);
    expect($life->isEmpty())->toBeFalse();
});

test('takeTop removes and returns the first card', function () {
    $first = makeLifeCard('OP01-001');
    $second = makeLifeCard('OP01-002');
    $life = new LifeArea([$first, $second]);

    $taken = $life->takeTop();

    expect($taken)->toBe($first);
    expect($life->count())->toBe(1);
});

test('takeTop returns null when empty', function () {
    $life = new LifeArea([]);

    expect($life->takeTop())->toBeNull();
});

test('isEmpty returns true when all cards are taken', function () {
    $life = new LifeArea([makeLifeCard()]);
    $life->takeTop();

    expect($life->isEmpty())->toBeTrue();
    expect($life->count())->toBe(0);
});

test('all returns the remaining cards', function () {
    $cards = [makeLifeCard('OP01-001'), makeLifeCard('OP01-002')];
    $life = new LifeArea($cards);

    expect($life->all())->toHaveCount(2);
});
