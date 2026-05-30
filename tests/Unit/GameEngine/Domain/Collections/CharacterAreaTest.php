<?php

use OnePieceTCG\GameEngine\Domain\Collections\CharacterArea;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\CharacterAreaFullException;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeCharacterForArea(string $cardCode = 'OP01-001'): CharacterToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: 'Character',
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

test('starts empty', function () {
    $area = new CharacterArea();

    expect($area->isEmpty())->toBeTrue();
    expect($area->count())->toBe(0);
});

test('can add up to 5 characters', function () {
    $area = new CharacterArea();

    foreach (range(1, 5) as $i) {
        $area->add(makeCharacterForArea("OP01-00{$i}"));
    }

    expect($area->count())->toBe(5);
    expect($area->isFull())->toBeTrue();
});

test('throws CharacterAreaFullException when adding 6th character', function () {
    $area = new CharacterArea();

    foreach (range(1, 5) as $i) {
        $area->add(makeCharacterForArea("OP01-00{$i}"));
    }

    expect(fn () => $area->add(makeCharacterForArea('OP01-006')))->toThrow(CharacterAreaFullException::class);
});

test('remove decreases the count', function () {
    $area = new CharacterArea();
    $character = makeCharacterForArea();
    $area->add($character);
    $area->remove($character);

    expect($area->count())->toBe(0);
    expect($area->isEmpty())->toBeTrue();
});

test('can add a new character after removing one from full area', function () {
    $area = new CharacterArea();
    $toRemove = makeCharacterForArea('OP01-001');
    $area->add($toRemove);

    foreach (range(2, 5) as $i) {
        $area->add(makeCharacterForArea("OP01-00{$i}"));
    }

    $area->remove($toRemove);
    $area->add(makeCharacterForArea('OP01-006'));

    expect($area->count())->toBe(5);
});

test('all returns all characters', function () {
    $area = new CharacterArea();
    $c1 = makeCharacterForArea('OP01-001');
    $c2 = makeCharacterForArea('OP01-002');
    $area->add($c1);
    $area->add($c2);

    expect($area->all())->toHaveCount(2);
});

test('isFull returns false when below max', function () {
    $area = new CharacterArea();
    $area->add(makeCharacterForArea());

    expect($area->isFull())->toBeFalse();
});
