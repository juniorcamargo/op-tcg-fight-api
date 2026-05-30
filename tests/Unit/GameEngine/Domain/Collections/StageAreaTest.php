<?php

use OnePieceTCG\GameEngine\Domain\Collections\StageArea;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\StageToken;
use OnePieceTCG\GameEngine\Domain\ValueObjects\CardSnapshot;

function makeStageForArea(string $cardCode = 'OP01-070', string $name = 'Stage'): StageToken
{
    return new StageToken(new CardSnapshot(
        cardCode: $cardCode,
        name: $name,
        types: [],
        colors: ['Red'],
        attribute: null,
        power: null,
        life: null,
        cost: 2,
        counter: null,
        allowedPhases: [],
    ));
}

test('starts with no stage', function () {
    $area = new StageArea();

    expect($area->hasStage())->toBeFalse();
    expect($area->get())->toBeNull();
});

test('add sets the stage', function () {
    $area = new StageArea();
    $stage = makeStageForArea();
    $area->add($stage);

    expect($area->hasStage())->toBeTrue();
    expect($area->get())->toBe($stage);
});

test('replace returns the previous stage and sets the new one', function () {
    $area = new StageArea();
    $old = makeStageForArea('OP01-070', 'Thousand Sunny');
    $new = makeStageForArea('OP01-071', 'Merry');

    $area->add($old);
    $returned = $area->replace($new);

    expect($returned)->toBe($old);
    expect($area->get())->toBe($new);
});

test('remove clears the stage', function () {
    $area = new StageArea();
    $area->add(makeStageForArea());
    $area->remove();

    expect($area->hasStage())->toBeFalse();
    expect($area->get())->toBeNull();
});

test('add overwrites an existing stage', function () {
    $area = new StageArea();
    $first = makeStageForArea('OP01-070');
    $second = makeStageForArea('OP01-071');

    $area->add($first);
    $area->add($second);

    expect($area->get())->toBe($second);
});
