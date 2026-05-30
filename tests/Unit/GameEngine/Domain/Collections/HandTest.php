<?php

use OnePieceTCG\GameEngine\Domain\Collections\Hand;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeCardForHand(string $cardCode = 'OP01-001'): GameToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: 'Card',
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
    $hand = new Hand();

    expect($hand->isEmpty())->toBeTrue();
    expect($hand->count())->toBe(0);
});

test('add increases count', function () {
    $hand = new Hand();
    $hand->add(makeCardForHand());

    expect($hand->count())->toBe(1);
    expect($hand->isEmpty())->toBeFalse();
});

test('accepts unlimited cards', function () {
    $hand = new Hand();

    foreach (range(1, 10) as $i) {
        $hand->add(makeCardForHand("OP01-0{$i}"));
    }

    expect($hand->count())->toBe(10);
});

test('remove decreases count', function () {
    $hand = new Hand();
    $card = makeCardForHand();
    $hand->add($card);
    $hand->remove($card);

    expect($hand->count())->toBe(0);
    expect($hand->isEmpty())->toBeTrue();
});

test('remove only removes the specified card', function () {
    $hand = new Hand();
    $card1 = makeCardForHand('OP01-001');
    $card2 = makeCardForHand('OP01-002');
    $hand->add($card1);
    $hand->add($card2);
    $hand->remove($card1);

    expect($hand->count())->toBe(1);
    expect($hand->all())->toContain($card2);
});

test('all returns all cards', function () {
    $hand = new Hand();
    $c1 = makeCardForHand('OP01-001');
    $c2 = makeCardForHand('OP01-002');
    $hand->add($c1);
    $hand->add($c2);

    expect($hand->all())->toHaveCount(2);
});
