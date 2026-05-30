<?php

use OnePieceTCG\GameEngine\Domain\Entities\Tokens\CharacterToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\LeaderToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardStatus;

function makeDonToken(): DonToken
{
    return new DonToken();
}

function makeCharacterForDon(): CharacterToken
{
    return new CharacterToken(new CardSnapshot(
        cardCode: 'OP01-001',
        name: 'Luffy',
        types: [],
        colors: ['Red'],
        attribute: 'Strike',
        power: 3000,
        life: null,
        cost: 3,
        counter: null,
        allowedPhases: [],
    ));
}

function makeLeaderForDon(): LeaderToken
{
    return new LeaderToken(new CardSnapshot(
        cardCode: 'OP01-L001',
        name: 'Luffy',
        types: [],
        colors: ['Red'],
        attribute: 'Strike',
        power: 5000,
        life: 5,
        cost: null,
        counter: null,
        allowedPhases: [],
    ));
}

test('don token starts unattached', function () {
    $don = makeDonToken();

    expect($don->isAttached())->toBeFalse();
    expect($don->getAttachedTo())->toBeNull();
});

test('getPowerBonus returns 0 when not attached', function () {
    $don = makeDonToken();

    expect($don->getPowerBonus())->toBe(0);
});

test('getPowerBonus returns 1000 when attached to a character', function () {
    $don = makeDonToken();
    $character = makeCharacterForDon();
    $don->attachTo($character);

    expect($don->getPowerBonus())->toBe(1000);
});

test('getPowerBonus returns 1000 when attached to a leader', function () {
    $don = makeDonToken();
    $leader = makeLeaderForDon();
    $don->attachTo($leader);

    expect($don->getPowerBonus())->toBe(1000);
});

test('isAttached returns true after attaching to a character', function () {
    $don = makeDonToken();
    $character = makeCharacterForDon();
    $don->attachTo($character);

    expect($don->isAttached())->toBeTrue();
    expect($don->getAttachedTo())->toBe($character);
});

test('detach clears the attachment', function () {
    $don = makeDonToken();
    $character = makeCharacterForDon();
    $don->attachTo($character);
    $don->detach();

    expect($don->isAttached())->toBeFalse();
    expect($don->getAttachedTo())->toBeNull();
    expect($don->getPowerBonus())->toBe(0);
});

test('active don preserves Active status when attached', function () {
    $don = makeDonToken();

    expect($don->getStatus())->toBe(CardStatus::ACTIVE);

    $don->attachTo(makeLeaderForDon());

    expect($don->getStatus())->toBe(CardStatus::ACTIVE);
});

test('rested don preserves Rested status when attached', function () {
    $don = makeDonToken();
    $don->rest();

    expect($don->getStatus())->toBe(CardStatus::RESTED);

    $don->attachTo(makeLeaderForDon());

    expect($don->getStatus())->toBe(CardStatus::RESTED);
});

test('don token starts in Active status', function () {
    $don = makeDonToken();

    expect($don->getStatus())->toBe(CardStatus::ACTIVE);
});
