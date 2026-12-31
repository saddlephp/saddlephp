<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;
use SaddlePHP\Saddle;
use SaddlePHP\Tables\Columns\TextColumn;
use SaddlePHP\Tables\Table;
use Workbench\App\Models\Horse;
use Workbench\App\Saddle\HorseResource;

class ExportHorseResource extends HorseResource
{
    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('age')
                ->formatUsing(fn ($age) => $age.' years')
                ->exportUsing(fn ($age, $horse) => $horse->name.':'.$age),
        ]);
    }
}

it('allows a separate CSV representation with normal CSV escaping', function () {
    app(Saddle::class)->register([ExportHorseResource::class]);
    $this->actingAsUser();
    Horse::factory()->create(['name' => '+Scout', 'age' => 8]);

    $this->get('/admin/resources/export-horses')
        ->assertInertia(fn (Assert $page) => $page->where('rows.data.0.cells.age', '8 years'));

    $csv = $this->get('/admin/resources/export-horses/export')->streamedContent();

    expect($csv)->toContain("'+Scout:8")->not->toContain('years');
});
