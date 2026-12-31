<?php

declare(strict_types=1);

namespace SaddlePHP\Tables\Filters;

use Illuminate\Database\Eloquent\Builder;

/** Filter by the presence of a value, using the existing yes/no control. */
class NullFilter extends Filter
{
    protected string $type = 'boolean';

    public function accepts(string $value): bool
    {
        return $value === '1' || $value === '0';
    }

    public function apply(Builder $query, string $value): void
    {
        if ($this->accepts($value)) {
            $query->whereNull($this->name, 'and', $value === '0');
        }
    }
}
