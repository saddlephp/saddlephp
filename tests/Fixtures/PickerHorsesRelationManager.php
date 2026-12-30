<?php

declare(strict_types=1);

namespace SaddlePHP\Tests\Fixtures;

use SaddlePHP\Fields\BelongsTo;
use SaddlePHP\Fields\Text;
use SaddlePHP\Forms\Form;
use SaddlePHP\RelationManager;
use SaddlePHP\Tables\Columns\TextColumn;
use SaddlePHP\Tables\Table;

/** A relation manager whose own form carries an async picker. */
class PickerHorsesRelationManager extends RelationManager
{
    protected static string $relationship = 'horses';

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('name')]);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Text::make('name')->required(),
            BelongsTo::make('rider')->searchable(),
        ]);
    }
}
