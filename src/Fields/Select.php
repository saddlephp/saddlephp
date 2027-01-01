<?php

declare(strict_types=1);

namespace SaddlePHP\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Select extends Field
{
    protected string $component = 'select-field';

    /** @var array<int, array{value: string|int, label: string}> */
    protected array $options = [];

    /** @param array<int|string, string>|class-string<\BackedEnum> $options */
    public function options(array|string $options): static
    {
        if (is_string($options)) {
            if (! is_subclass_of($options, \BackedEnum::class)) {
                throw new \InvalidArgumentException(
                    'Select options expect an array or a backed enum class-string.',
                );
            }

            $this->options = collect($options::cases())
                ->map(fn (\BackedEnum $case) => ['value' => $case->value, 'label' => $case->name])
                ->values()->all();

            return $this;
        }

        if (! array_is_list($options)) {
            return $this->optionMap($options);
        }

        $this->options = collect($options)->map(fn ($option) => ['value' => $option, 'label' => (string) $option])->values()->all();

        return $this;
    }

    /** @param array<array-key, string> $options */
    public function optionMap(array $options): static
    {
        $this->options = collect($options)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all();

        return $this;
    }

    public function resolve(Model $record): mixed
    {
        $value = parent::resolve($record);

        return $value instanceof \BackedEnum ? $value->value : $value;
    }

    protected function typeRules(): array
    {
        return [Rule::in(array_column($this->options, 'value'))];
    }

    protected function meta(): array
    {
        return ['options' => $this->options];
    }

    protected function displayValue(?Model $record): mixed
    {
        if ($record === null) {
            return null;
        }

        $value = $this->resolve($record);

        if ($value === null) {
            return null;
        }

        // A boolean cast turns a stored 0 or 1 into false or true.
        if (is_bool($value)) {
            $value = (int) $value;
        }

        // Leading zeroes can be significant in codes such as "01" and "1".
        $option = collect($this->options)->first(
            fn (array $option) => (string) $option['value'] === (string) $value,
        );

        return $option['label'] ?? (string) $value;
    }
}
