<?php

declare(strict_types=1);

namespace SaddlePHP\Tests\Fixtures;

use SaddlePHP\Fields\BelongsTo;
use SaddlePHP\Fields\Text;
use SaddlePHP\Forms\Form;
use SaddlePHP\Resource;
use SaddlePHP\Tables\Columns\TextColumn;
use SaddlePHP\Tables\Table;
use Workbench\App\Models\Horse;

/** A horse whose rider picker offers only riders named "Open ...". */
class ScopedRiderHorseResource extends Resource
{
    public static string $model = Horse::class;

    public static ?string $title = 'name';

    public static ?string $tenant = null;

    public static function uriKey(): string
    {
        return 'scoped-horses';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Text::make('name')->required(),
            BelongsTo::make('rider')->limit(1)->modifyOptionsQuery(
                fn ($query) => $query->where('name', 'like', 'Open%'),
            ),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')]);
    }
}
