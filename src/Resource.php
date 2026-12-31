<?php

declare(strict_types=1);

namespace SaddlePHP;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo as BelongsToRelation;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use LogicException;
use SaddlePHP\Actions\Action;
use SaddlePHP\Forms\Form;
use SaddlePHP\Tables\Table;

abstract class Resource
{
    /** @var class-string<Model> */
    public static string $model;

    /** Attribute used as the record title; defaults to the model key. */
    public static ?string $title = null;

    public static ?string $icon = null;

    public static ?string $group = null;

    /** @var array<int, string> Relations eager-loaded by the base query. */
    public static array $with = [];

    /**
     * The record's BelongsTo relationship to the tenant. When set AND tenancy
     * is active, every query for this resource is scoped to the bound tenant.
     * null = the resource is shared/global (unscoped) by design.
     */
    public static ?string $tenant = null;

    /** Whether this resource is included in global search (when it has searchable columns). */
    public static bool $globalSearch = true;

    /**
     * Memo of "does model X use SoftDeletes", keyed by model class. Shared
     * across resources on purpose: it is a model-level fact, not per-resource
     * state, and keying by class keeps it correct regardless of sharing.
     *
     * @var array<class-string, bool>
     */
    private static array $softDeletesMemo = [];

    abstract public static function form(Form $form): Form;

    abstract public static function table(Table $table): Table;

    public static function label(): string
    {
        return Str::headline(Str::plural(static::baseName()));
    }

    public static function singularLabel(): string
    {
        return Str::headline(static::baseName());
    }

    public static function uriKey(): string
    {
        return Str::kebab(Str::plural(static::baseName()));
    }

    public static function newModel(): Model
    {
        return new static::$model;
    }

    public static function query(Request $request): Builder
    {
        $query = static::$model::query()->with(static::$with);

        static::scopeToTenant($query);

        return $query;
    }

    /**
     * Confine a query on this resource's model to the bound tenant. A no-op when
     * tenancy is inactive or the resource is shared/global by design.
     */
    public static function scopeToTenant(Builder $query): void
    {
        $tenant = app(Saddle::class)->tenant();

        if (static::$tenant !== null && $tenant !== null) {
            static::assertTenantRelation();
            $query->whereBelongsTo($tenant, static::$tenant);
        }
    }

    /**
     * Fail loud and clear when $tenant names a relation the model does not have.
     * Without this guard a misconfigured (or, historically, a leaked) $tenant
     * surfaces as a cryptic RelationNotFoundException deep inside whereBelongsTo.
     * Mirrors the BelongsTo field's bound() validation.
     */
    protected static function assertTenantRelation(): void
    {
        $model = static::newModel();

        if (! method_exists($model, static::$tenant) || ! $model->{static::$tenant}() instanceof BelongsToRelation) {
            throw new LogicException(sprintf(
                'Resource [%s]: $tenant names [%s] but %s has no such BelongsTo relation.',
                static::class, static::$tenant, static::$model,
            ));
        }
    }

    public static function recordTitle(Model $record): string
    {
        $title = data_get($record, static::$title ?? $record->getKeyName());

        if ($title instanceof \UnitEnum) {
            $title = $title instanceof \BackedEnum ? $title->value : $title->name;
        }

        return trim((string) $title) === '' ? (string) $record->getKey() : (string) $title;
    }

    /** @return array<int, Action> */
    public static function actions(): array
    {
        return [];
    }

    /** @return array<int, Action> */
    public static function bulkActions(): array
    {
        return [];
    }

    /** @return array<int, class-string<RelationManager>> */
    public static function relations(): array
    {
        return [];
    }

    /** Whether the resource's model uses Laravel's SoftDeletes trait. */
    public static function usesSoftDeletes(): bool
    {
        return self::$softDeletesMemo[static::$model]
            ??= in_array(SoftDeletes::class, class_uses_recursive(static::$model), true);
    }

    public static function makeForm(): Form
    {
        return static::form(Form::make()->model(static::newModel()));
    }

    public static function makeTable(): Table
    {
        return static::table(Table::make());
    }

    public static function allows(string $ability, Model|string|null $target = null): bool
    {
        if (Gate::getPolicyFor(static::$model) === null) {
            // Fail-closed by default: no policy means deny, so a forgotten policy
            // cannot silently expose data. Set 'authorization.require_policy' to
            // false to opt into the fail-open convention (no policy = full CRUD).
            return ! config('saddle.authorization.require_policy', true);
        }

        return (bool) Auth::user()?->can($ability, $target ?? static::$model);
    }

    protected static function baseName(): string
    {
        return Str::beforeLast(class_basename(static::class), 'Resource');
    }
}
