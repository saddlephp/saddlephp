<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;
use SaddlePHP\Saddle;
use SaddlePHP\Tables\Columns\TextColumn;
use SaddlePHP\Tables\Filters\SelectFilter;
use SaddlePHP\Tables\Table;
use Workbench\App\Models\Horse;
use Workbench\App\Saddle\HorseResource;

class FilteredHorseResource extends HorseResource
{
    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')])->filters([
            SelectFilter::make('breed')->options(['quarter' => 'Quarter'])
                ->canSee(fn ($request) => $request->user()->is_admin),
        ]);
    }
}

beforeEach(function () {
    app(Saddle::class)->register([FilteredHorseResource::class]);
    Horse::factory()->create(['name' => 'Cisco', 'breed' => 'quarter']);
    Horse::factory()->create(['name' => 'Scout', 'breed' => 'mustang']);
});

it('ignores hidden filters in the index state, rows and CSV download', function () {
    $this->actingAsUser(['is_admin' => false]);

    $this->get('/admin/resources/filtered-horses?filter[breed]=quarter')
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters', fn ($filters) => ! collect($filters)->contains('name', 'breed'))
            ->where('query.filter', [])
            ->count('rows.data', 2));
    $csv = $this->get('/admin/resources/filtered-horses/export?filter[breed]=quarter')->streamedContent();
    expect($csv)->toContain('Cisco', 'Scout');
});

it('applies a visible filter alongside the automatic soft-delete filter', function () {
    $this->actingAsUser();

    $this->get('/admin/resources/filtered-horses?filter[breed]=quarter')
        ->assertInertia(fn (Assert $page) => $page
            ->count('filters', 2)
            ->where('query.filter.breed', 'quarter')
            ->count('rows.data', 1));
});
