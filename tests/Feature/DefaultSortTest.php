<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;
use SaddlePHP\Saddle;
use SaddlePHP\Tables\Columns\TextColumn;
use SaddlePHP\Tables\Table;
use Workbench\App\Models\Horse;
use Workbench\App\Saddle\HorseResource;

class OrderedHorseResource extends HorseResource
{
    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->canSee(fn ($request) => $request->user()->is_admin),
            TextColumn::make('age')->sortable(),
        ])->defaultSort('name');
    }
}

beforeEach(function () {
    app(Saddle::class)->register([OrderedHorseResource::class]);
    Horse::factory()->create(['name' => 'Cisco', 'age' => 12]);
    Horse::factory()->create(['name' => 'Scout', 'age' => 7]);
});

it('uses the configured sort for the index and CSV until the reader chooses another', function () {
    $this->actingAsUser();
    $path = '/admin/resources/ordered-horses';
    $this->get($path)->assertInertia(fn (Assert $page) => $page
        ->where('query.sort', 'name')
        ->where('query.direction', 'asc')
        ->where('rows.data.0.cells.name', 'Cisco'));
    $this->get($path.'?sort=age')->assertInertia(fn (Assert $page) => $page
        ->where('rows.data.0.cells.name', 'Scout'));

    $csv = $this->get($path.'/export')->streamedContent();
    expect(strpos($csv, 'Cisco'))->toBeLessThan(strpos($csv, 'Scout'));
});

it('falls back to the primary key if the default column is hidden', function () {
    $this->actingAsUser(['is_admin' => false]);
    $this->get('/admin/resources/ordered-horses')->assertInertia(fn (Assert $page) => $page
        ->where('query.sort', 'id')
        ->where('query.direction', 'desc'));
});

it('rejects unknown default directions', function () {
    Table::make()->defaultSort('name', 'sideways');
})->throws(InvalidArgumentException::class);
