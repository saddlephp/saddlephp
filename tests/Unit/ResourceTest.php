<?php

declare(strict_types=1);

use SaddlePHP\Tests\Fixtures\Breed;
use Workbench\App\Models\Horse;
use Workbench\App\Saddle\HorseResource;

it('derives labels and uri key from the class name', function () {
    expect(HorseResource::label())->toBe('Horses')
        ->and(HorseResource::singularLabel())->toBe('Horse')
        ->and(HorseResource::uriKey())->toBe('horses');
});

it('creates new model instances and base queries', function () {
    expect(HorseResource::newModel())->toBeInstanceOf(Horse::class)
        ->and(HorseResource::query(request())->getModel())->toBeInstanceOf(Horse::class);
});

it('titles records via the configured title attribute', function () {
    $horse = Horse::factory()->create(['name' => 'Cisco']);

    expect(HorseResource::recordTitle($horse))->toBe('Cisco');
});

it('allows all abilities when the model has no policy', function () {
    expect(HorseResource::allows('viewAny'))->toBeTrue()
        ->and(HorseResource::allows('create'))->toBeTrue();
});

it('eager loads the declared relations on the base query', function () {
    expect(HorseResource::query(request())->getEagerLoads())->toHaveKey('rider');
});

it('falls back to the record key for missing titles while preserving zero', function () {
    $horse = Horse::factory()->create();
    $horse->name = '  ';
    expect(HorseResource::recordTitle($horse))->toBe((string) $horse->id);
    $horse->name = '0';
    expect(HorseResource::recordTitle($horse))->toBe('0');
});

it('resolves an enum as a resource title', function () {
    $horse = new Horse;
    $horse->mergeCasts(['name' => Breed::class]);
    $horse->name = Breed::Quarter;

    expect(HorseResource::recordTitle($horse))->toBe('quarter');
});
