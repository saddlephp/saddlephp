<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;
use SaddlePHP\Saddle;
use SaddlePHP\Tables\Table;
use Workbench\App\Models\Horse;
use Workbench\App\Saddle\HorseResource;

class CompactHorseResource extends HorseResource
{
    public static function table(Table $table): Table
    {
        return parent::table($table)->perPage(2);
    }
}

it('overrides page size for one table without changing the panel default', function () {
    config(['saddle.per_page' => 10]);
    app(Saddle::class)->register([CompactHorseResource::class]);
    $this->actingAsUser();
    Horse::factory()->count(3)->create();

    $this->get('/admin/resources/compact-horses')
        ->assertInertia(fn (Assert $page) => $page->count('rows.data', 2)->where('rows.last_page', 2));
    $this->get('/admin/resources/horses')
        ->assertInertia(fn (Assert $page) => $page->count('rows.data', 3)->where('rows.last_page', 1));
});

it('rejects an invalid page size', function () {
    Table::make()->perPage(0);
})->throws(InvalidArgumentException::class);
