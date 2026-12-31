<?php

declare(strict_types=1);

namespace SaddlePHP\Tables\Filters;

use Illuminate\Database\Eloquent\Builder;

class SelectFilter extends Filter
{
    protected string $type = 'select';

    /** @var array<array-key, string> value => label */
    protected array $options = [];

    /** @param array<array-key, string>|class-string<\BackedEnum> $options */
    public function options(array|string $options): static
    {
        if (is_string($options)) {
            if (! is_subclass_of($options, \BackedEnum::class)) {
                throw new \InvalidArgumentException('SelectFilter options expect an array or a backed enum class-string.');
            }

            $options = array_column($options::cases(), 'name', 'value');
        }

        $this->options = $options;

        return $this;
    }

    public function accepts(string $value): bool
    {
        return array_key_exists($value, $this->options);
    }

    public function apply(Builder $query, string $value): void
    {
        if ($this->accepts($value)) {
            $query->where($this->name, $value);
        }
    }

    protected function meta(): array
    {
        return [
            'options' => collect($this->options)
                ->map(fn ($label, $value) => ['value' => (string) $value, 'label' => (string) $label])
                ->values()->all(),
        ];
    }
}
