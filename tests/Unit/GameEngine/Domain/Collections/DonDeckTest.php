<?php

use OnePieceTCG\GameEngine\Domain\Collections\DonDeck;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Exceptions\InvalidDeckSizeException;

function makeDonTokens(int $count): array
{
    return array_map(fn () => new DonToken(), range(1, $count));
}

test('throws InvalidDeckSizeException when fewer than 10 cards', function () {
    expect(fn () => new DonDeck(makeDonTokens(9)))->toThrow(InvalidDeckSizeException::class);
});

test('throws InvalidDeckSizeException when more than 10 cards', function () {
    expect(fn () => new DonDeck(makeDonTokens(11)))->toThrow(InvalidDeckSizeException::class);
});

test('accepts exactly 10 don tokens', function () {
    $deck = new DonDeck(makeDonTokens(10));

    expect($deck->count())->toBe(10);
    expect($deck->isEmpty())->toBeFalse();
});

test('draw removes and returns the top token', function () {
    $deck = new DonDeck(makeDonTokens(10));

    $don = $deck->draw();

    expect($don)->toBeInstanceOf(DonToken::class);
    expect($deck->count())->toBe(9);
});

test('draw returns null when deck is empty', function () {
    $deck = new DonDeck(makeDonTokens(10));

    foreach (range(1, 10) as $_) {
        $deck->draw();
    }

    expect($deck->draw())->toBeNull();
    expect($deck->isEmpty())->toBeTrue();
});
