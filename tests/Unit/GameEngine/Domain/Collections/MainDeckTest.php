<?php

use OnePieceTCG\GameEngine\Domain\Collections\MainDeck;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\GameToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckColorException;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckSizeException;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeDeckToken(string $cardCode, array $colors): GameToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: $cardCode,
        name: 'Deck Card',
        types: [],
        colors: $colors,
        attribute: 'Strike',
        power: 1000,
        life: null,
        cost: 1,
        counter: null,
        allowedPhases: [],
    ));
}

function makeRedTokens(int $count): array
{
    return array_map(
        fn (int $i) => makeDeckToken("OP01-{$i}", ['Red']),
        range(1, $count)
    );
}

test('throws InvalidDeckSizeException when fewer than 50 cards', function () {
    expect(fn () => new MainDeck(makeRedTokens(49), ['Red']))->toThrow(InvalidDeckSizeException::class);
});

test('throws InvalidDeckSizeException when more than 50 cards', function () {
    expect(fn () => new MainDeck(makeRedTokens(51), ['Red']))->toThrow(InvalidDeckSizeException::class);
});

test('throws InvalidDeckColorException when card color does not match leader', function () {
    $cards = array_merge(
        makeRedTokens(49),
        [makeDeckToken('OP01-blue', ['Blue'])]
    );

    expect(fn () => new MainDeck($cards, ['Red']))->toThrow(InvalidDeckColorException::class);
});

test('accepts deck with 50 cards matching single-color leader', function () {
    $deck = new MainDeck(makeRedTokens(50), ['Red']);

    expect($deck->count())->toBe(50);
});

test('accepts multicolor card when leader has matching color', function () {
    $cards = array_merge(
        makeRedTokens(49),
        [makeDeckToken('OP01-multi', ['Red', 'Green'])]
    );

    $deck = new MainDeck($cards, ['Red', 'Blue']);

    expect($deck->count())->toBe(50);
});

test('accepts blue cards in deck when leader has red and blue', function () {
    $cards = array_merge(
        makeRedTokens(25),
        array_map(
            fn (int $i) => makeDeckToken("OP01-blue-{$i}", ['Blue']),
            range(1, 25)
        )
    );

    $deck = new MainDeck($cards, ['Red', 'Blue']);

    expect($deck->count())->toBe(50);
});

test('draw removes and returns the top token', function () {
    $deck = new MainDeck(makeRedTokens(50), ['Red']);

    $card = $deck->draw();

    expect($card)->toBeInstanceOf(CharacterToken::class);
    expect($deck->count())->toBe(49);
});

test('draw returns null when deck is empty', function () {
    $deck = new MainDeck(makeRedTokens(50), ['Red']);

    foreach (range(1, 50) as $_) {
        $deck->draw();
    }

    expect($deck->draw())->toBeNull();
    expect($deck->isEmpty())->toBeTrue();
});
