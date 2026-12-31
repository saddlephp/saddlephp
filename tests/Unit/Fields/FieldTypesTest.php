<?php

declare(strict_types=1);

use Illuminate\Validation\Rules\In;
use SaddlePHP\Fields\Select;
use SaddlePHP\Fields\Textarea;
use SaddlePHP\Fields\Toggle;
use SaddlePHP\Tests\Fixtures\Breed;
use Workbench\App\Models\Horse;

it('textarea exposes rows meta and string rule bounded by default', function () {
    $payload = Textarea::make('notes')->rows(6)->toArray();

    expect($payload['component'])->toBe('textarea-field')
        ->and($payload['rows'])->toBe(6)
        ->and(Textarea::make('notes')->getRules())->toBe(['nullable', 'string', 'max:65535']);
});

it('select normalizes assoc-array options', function () {
    $payload = Select::make('breed')->options(['quarter' => 'Quarter Horse', 'mustang' => 'Mustang'])->toArray();

    expect($payload['component'])->toBe('select-field')
        ->and($payload['options'])->toBe([
            ['value' => 'quarter', 'label' => 'Quarter Horse'],
            ['value' => 'mustang', 'label' => 'Mustang'],
        ]);
});

it('select accepts a backed enum class and gains an in rule', function () {
    $field = Select::make('breed')->options(Breed::class);

    expect($field->toArray()['options'])->toBe([
        ['value' => 'quarter', 'label' => 'Quarter'],
        ['value' => 'mustang', 'label' => 'Mustang'],
    ]);

    $rules = $field->getRules();
    expect($rules[0])->toBe('nullable')
        ->and($rules[1])->toBeInstanceOf(In::class);
});

it('toggle is always boolean, fills a cast bool and defaults false', function () {
    $field = Toggle::make('is_saddled');

    expect($field->getRules())->toBe(['nullable', 'boolean'])
        ->and($field->toArray()['value'])->toBeFalse();

    $horse = Horse::factory()->create(['is_saddled' => false]);
    $field->fill($horse, '1');
    expect($horse->is_saddled)->toBeTrue();

    $field->fill($horse, null);
    expect($horse->is_saddled)->toBeFalse();
});

it('select accepts list arrays using values as labels', function () {
    $payload = Select::make('breed')->options(['quarter', 'mustang'])->toArray();

    expect($payload['options'])->toBe([
        ['value' => 'quarter', 'label' => 'quarter'],
        ['value' => 'mustang', 'label' => 'mustang'],
    ]);
});

it('select rejects non-enum class strings', function () {
    Select::make('breed')->options('NotAnEnumClass');
})->throws(InvalidArgumentException::class);

it('select without options fails closed via an empty in rule', function () {
    $rules = Select::make('breed')->getRules();

    expect($rules[0])->toBe('nullable')
        ->and($rules[1])->toBeInstanceOf(In::class);
});

it('toggle ignores required to keep serialization and rules consistent', function () {
    $field = Toggle::make('is_saddled')->required();

    expect($field->toArray()['required'])->toBeFalse()
        ->and($field->getRules())->toBe(['nullable', 'boolean']);
});

it('resolves an enum cast to its backing value and displays the matching label', function () {
    $horse = new Horse;
    $horse->mergeCasts(['breed' => Breed::class]);
    $horse->breed = Breed::Quarter;
    $field = Select::make('breed')->options(Breed::class);

    expect($field->toArray($horse)['value'])->toBe('quarter')
        ->and($field->toDisplay($horse)['display'])->toBe('Quarter');
});

it('distinguishes numeric-looking codes on the detail page', function () {
    $field = Select::make('breed')->options(['01' => 'First', 1 => 'Second']);

    expect($field->toDisplay(new Horse(['breed' => '1']))['display'])->toBe('Second')
        ->and($field->toDisplay(new Horse(['breed' => '01']))['display'])->toBe('First');
});

it('supports explicit zero-based option keys without changing list semantics', function () {
    $options = [0 => 'Pending', 1 => 'Done'];
    $field = Select::make('status')->optionMap($options);

    expect($field->toArray()['options'])->toBe([
        ['value' => 0, 'label' => 'Pending'],
        ['value' => 1, 'label' => 'Done'],
    ])->and(Select::make('status')->options($options)->toArray()['options'][0]['value'])->toBe('Pending')
        ->and(validator(['status' => '0'], ['status' => $field->getRules()])->passes())->toBeTrue()
        ->and(validator(['status' => 'Pending'], ['status' => $field->getRules()])->fails())->toBeTrue();
});
