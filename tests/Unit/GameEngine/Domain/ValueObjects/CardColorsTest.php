<?php

use OnePieceTCG\GameEngine\Domain\ValueObjects\CardColor;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardColors;

test('can be created with one color', function () {
    $colors = new CardColors([CardColor::RED]);

    expect($colors->all())->toHaveCount(1);
    expect($colors->isMulticolor())->toBeFalse();
});

test('can be created with two different colors', function () {
    $colors = new CardColors([CardColor::RED, CardColor::BLUE]);

    expect($colors->all())->toHaveCount(2);
    expect($colors->isMulticolor())->toBeTrue();
});

test('throws when created with zero colors', function () {
    expect(fn () => new CardColors([]))->toThrow(InvalidArgumentException::class);
});

test('throws when created with three colors', function () {
    expect(fn () => new CardColors([CardColor::RED, CardColor::BLUE, CardColor::GREEN]))->toThrow(InvalidArgumentException::class);
});

test('throws when created with duplicate colors', function () {
    expect(fn () => new CardColors([CardColor::RED, CardColor::RED]))->toThrow(InvalidArgumentException::class);
});

test('throws when array contains non-CardColor values', function () {
    expect(fn () => new CardColors(['red']))->toThrow(InvalidArgumentException::class);
});

test('contains returns true for included color', function () {
    $colors = new CardColors([CardColor::RED, CardColor::BLUE]);

    expect($colors->contains(CardColor::RED))->toBeTrue();
    expect($colors->contains(CardColor::BLUE))->toBeTrue();
});

test('contains returns false for excluded color', function () {
    $colors = new CardColors([CardColor::RED]);

    expect($colors->contains(CardColor::BLUE))->toBeFalse();
});

test('equals returns true for same color sets', function () {
    $a = new CardColors([CardColor::RED, CardColor::BLUE]);
    $b = new CardColors([CardColor::BLUE, CardColor::RED]);

    expect($a->equals($b))->toBeTrue();
});

test('equals returns false for different color sets', function () {
    $a = new CardColors([CardColor::RED]);
    $b = new CardColors([CardColor::BLUE]);

    expect($a->equals($b))->toBeFalse();
});

test('equals returns false when different counts', function () {
    $a = new CardColors([CardColor::RED]);
    $b = new CardColors([CardColor::RED, CardColor::BLUE]);

    expect($a->equals($b))->toBeFalse();
});
