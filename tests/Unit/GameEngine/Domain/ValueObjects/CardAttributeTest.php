<?php

use OnePieceTCG\GameEngine\Domain\ValueObjects\CardAttribute;

test('all attribute cases have correct string values', function (CardAttribute $attribute, string $expected) {
    expect($attribute->value)->toBe($expected);
})->with([
    [CardAttribute::SLASH, 'Slash'],
    [CardAttribute::STRIKE, 'Strike'],
    [CardAttribute::RANGED, 'Ranged'],
    [CardAttribute::SPECIAL, 'Special'],
    [CardAttribute::WISDOM, 'Wisdom'],
]);

test('can be created from string value', function () {
    expect(CardAttribute::from('Slash'))->toBe(CardAttribute::SLASH);
    expect(CardAttribute::from('Strike'))->toBe(CardAttribute::STRIKE);
});

test('tryFrom returns null for unknown value', function () {
    expect(CardAttribute::tryFrom('Unknown'))->toBeNull();
});
