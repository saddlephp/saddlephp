<?php

declare(strict_types=1);

use SaddlePHP\Tables\Filters\NullFilter;
use Workbench\App\Models\Horse;

it('distinguishes a missing value from zero and ignores unknown choices', function () {
    Horse::factory()->create(['age' => null]);
    Horse::factory()->create(['age' => 0]);

    $filter = NullFilter::make('age')->label('Age unknown');
    expect($filter->toArray())->toBe(['name' => 'age', 'label' => 'Age unknown', 'type' => 'boolean']);

    $filter->apply($missing = Horse::query(), '1');
    $filter->apply($known = Horse::query(), '0');
    $filter->apply($all = Horse::query(), 'maybe');

    expect($missing->pluck('age')->all())->toBe([null])
        ->and($known->pluck('age')->all())->toBe([0])
        ->and($all->count())->toBe(2);
});
