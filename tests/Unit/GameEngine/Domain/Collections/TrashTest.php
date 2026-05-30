<?php

use OnePieceTCG\GameEngine\Domain\Collections\Trash;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeTrashCard(string $cardCode = 'OP01-001'): GameToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: 'Trash Card',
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
    $trash = new Trash();

    expect($trash->isEmpty())->toBeTrue();
    expect($trash->count())->toBe(0);
});

test('add increases count', function () {
    $trash = new Trash();
    $trash->add(makeTrashCard());

    expect($trash->count())->toBe(1);
    expect($trash->isEmpty())->toBeFalse();
});

test('accepts multiple cards without limit', function () {
    $trash = new Trash();

    foreach (range(1, 20) as $i) {
        $trash->add(makeTrashCard("OP01-{$i}"));
    }

    expect($trash->count())->toBe(20);
});

test('all returns all discarded cards', function () {
    $trash = new Trash();
    $c1 = makeTrashCard('OP01-001');
    $c2 = makeTrashCard('OP01-002');
    $trash->add($c1);
    $trash->add($c2);

    expect($trash->all())->toHaveCount(2);
    expect($trash->all())->toContain($c1, $c2);
});
