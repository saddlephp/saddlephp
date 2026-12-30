<?php

declare(strict_types=1);

namespace SaddlePHP\Tests\Fixtures;

use Workbench\App\Saddle\RanchResource;

class PickerRanchResource extends RanchResource
{
    public static ?string $tenant = null;

    public static function uriKey(): string
    {
        return 'picker-ranches';
    }

    public static function relations(): array
    {
        return [PickerHorsesRelationManager::class];
    }
}
