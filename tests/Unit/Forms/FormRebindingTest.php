<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use SaddlePHP\Fields\Text;
use SaddlePHP\Forms\Form;
use Workbench\App\Models\Horse;
use Workbench\App\Models\Rider;

it('binds new fields and model prototypes after a prepared form changes', function () {
    $field = new class('name') extends Text
    {
        public array $boundTo = [];

        public function bound(Model $prototype): void
        {
            $this->boundTo[] = $prototype;
        }
    };

    $form = Form::make()->model($horse = new Horse);
    $form->fields();
    $form->schema([$field])->fields();
    $form->fields();
    $form->model($rider = new Rider)->toArray();

    expect($field->boundTo)->toBe([$horse, $rider]);
});
