<?php

use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

test('ACTIVE case is active and not rested', function () {
    expect(CardStatus::ACTIVE->isActive())->toBeTrue();
    expect(CardStatus::ACTIVE->isRested())->toBeFalse();
});

test('RESTED case is rested and not active', function () {
    expect(CardStatus::RESTED->isRested())->toBeTrue();
    expect(CardStatus::RESTED->isActive())->toBeFalse();
});

test('ACTIVE has correct string value', function () {
    expect(CardStatus::ACTIVE->value)->toBe('Active');
});

test('RESTED has correct string value', function () {
    expect(CardStatus::RESTED->value)->toBe('Rested');
});
