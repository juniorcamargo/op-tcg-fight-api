<?php

use OnePieceTCG\GameEngine\Domain\Collections\DonArea;
use OnePieceTCG\GameEngine\Domain\Entities\Tokens\DonToken;

function makeDon(): DonToken
{
    return new DonToken();
}

test('starts empty', function () {
    $area = new DonArea();

    expect($area->count())->toBe(0);
    expect($area->isFull())->toBeFalse();
});

test('add increases count', function () {
    $area = new DonArea();
    $area->add(makeDon());

    expect($area->count())->toBe(1);
});

test('does not exceed max of 10 dons', function () {
    $area = new DonArea();

    foreach (range(1, 12) as $_) {
        $area->add(makeDon());
    }

    expect($area->count())->toBe(10);
    expect($area->isFull())->toBeTrue();
});

test('active returns only active dons', function () {
    $area = new DonArea();
    $active = makeDon();
    $rested = makeDon();
    $rested->rest();

    $area->add($active);
    $area->add($rested);

    expect($area->active())->toHaveCount(1);
    expect($area->active())->toContain($active);
});

test('activateAll sets all dons to Active', function () {
    $area = new DonArea();
    $don1 = makeDon();
    $don2 = makeDon();
    $don1->rest();
    $don2->rest();

    $area->add($don1);
    $area->add($don2);

    expect($area->active())->toHaveCount(0);

    $area->activateAll();

    expect($area->active())->toHaveCount(2);
});

test('remove decreases count', function () {
    $area = new DonArea();
    $don = makeDon();
    $area->add($don);
    $area->remove($don);

    expect($area->count())->toBe(0);
});

test('all returns all dons', function () {
    $area = new DonArea();
    $area->add(makeDon());
    $area->add(makeDon());

    expect($area->all())->toHaveCount(2);
});
