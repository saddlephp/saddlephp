<?php

declare(strict_types=1);

use SaddlePHP\Fields\Text;
use SaddlePHP\Fields\Toggle;
use SaddlePHP\Forms\Form;
use Workbench\App\Models\Horse;

function horseForm(): Form
{
    return Form::make()->schema([
        Text::make('name')->required(),
        Toggle::make('is_saddled'),
    ]);
}

it('aggregates rules keyed by field name', function () {
    expect(horseForm()->rules())->toBe([
        'name' => ['required', 'string', 'max:65535'],
        'is_saddled' => ['nullable', 'boolean'],
    ]);
});

it('fills a record from validated data, skipping absent keys', function () {
    $horse = Horse::factory()->create(['name' => 'Cisco', 'is_saddled' => true]);

    horseForm()->fill($horse, ['name' => 'Dakota']);

    expect($horse->name)->toBe('Dakota')
        ->and($horse->is_saddled)->toBeTrue();
});

it('serializes fields for the frontend, resolving record values on edit', function () {
    $horse = Horse::factory()->create(['name' => 'Cisco']);

    $payload = horseForm()->toInertia($horse);

    expect($payload)->toHaveCount(2)
        ->and($payload[0]['name'])->toBe('name')
        ->and($payload[0]['value'])->toBe('Cisco');
});

it('evaluates deferred defaults only for visible create inputs', function () {
    $calls = 0;
    $form = Form::make()->schema([
        Text::make('name')->default(function () use (&$calls) {
            return 'New '.(++$calls);
        }),
        Text::make('notes')->default(fn () => throw new LogicException)->canSee(fn () => false),
    ]);

    expect($form->toArray(new Horse(['name' => 'Cisco']))[0]['value'])->toBe('Cisco')
        ->and($calls)->toBe(0)
        ->and($form->toArray()[0]['value'])->toBe('New 1')
        ->and($form->toArray()[0]['value'])->toBe('New 2');
});
