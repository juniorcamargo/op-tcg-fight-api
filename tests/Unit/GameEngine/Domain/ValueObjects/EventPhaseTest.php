<?php

use OnePieceTCG\GameEngine\Domain\ValueObjects\EventPhase;

test('MAIN phase has correct string value', function () {
    expect(EventPhase::MAIN->value)->toBe('Main');
});

test('COUNTER phase has correct string value', function () {
    expect(EventPhase::COUNTER->value)->toBe('Counter');
});

test('can be created from string value', function () {
    expect(EventPhase::from('Main'))->toBe(EventPhase::MAIN);
    expect(EventPhase::from('Counter'))->toBe(EventPhase::COUNTER);
});
