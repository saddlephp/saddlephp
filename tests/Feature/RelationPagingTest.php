<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Relations\HasMany;
use Inertia\Testing\AssertableInertia as Assert;
use SaddlePHP\Saddle;
use Workbench\App\Models\Horse;
use Workbench\App\Models\Ranch;
use Workbench\App\Saddle\RanchResource;

beforeEach(function () {
    $this->app->make(Saddle::class)->register([RanchResource::class]);
    config(['saddle.per_page' => 2]);
    $this->actingAsUser();
    $this->ranch = Ranch::factory()->create();

    foreach (['Amos', 'Bandit', 'Cisco', 'Dakota', 'Echo'] as $name) {
        $this->ranch->horses()->create(['name' => $name]);
    }
});

it('serves every page of related records exactly once', function () {
    $titles = collect([1, 2, 3])->flatMap(fn (int $page) => $this
        ->getJson("/admin/resources/ranches/{$this->ranch->id}/relations/horses?page={$page}")
        ->assertOk()
        ->assertJsonPath('rows.current_page', $page)
        ->assertJsonPath('rows.last_page', 3)
        ->json('rows.data.*.title'));

    expect($titles->all())->toBe(['Amos', 'Bandit', 'Cisco', 'Dakota', 'Echo']);
});

it('orders related records by key so pages cannot overlap', function () {
    // Without an ORDER BY, Postgres is free to return rows in a different order
    // for each page, repeating some records and dropping others.
    Horse::query()->where('name', 'Amos')->sole()->touch();

    $this->getJson("/admin/resources/ranches/{$this->ranch->id}/relations/horses")
        ->assertJsonPath('rows.data.0.title', 'Amos');
});

it('keeps the order a relationship declares for itself', function () {
    $ordered = new class extends Ranch
    {
        protected $table = 'ranches';

        public function horses(): HasMany
        {
            return $this->hasMany(Horse::class, 'ranch_id')->orderByDesc('name');
        }
    };

    $original = RanchResource::$model;
    RanchResource::$model = $ordered::class;

    try {
        $this->getJson("/admin/resources/ranches/{$this->ranch->id}/relations/horses")
            ->assertJsonPath('rows.data.0.title', 'Echo');
    } finally {
        RanchResource::$model = $original;
    }
});

it('always starts relations on page one of the view page', function () {
    // ?page belongs to no single relation here, so it must not page all of them.
    $this->get("/admin/resources/ranches/{$this->ranch->id}?page=2")
        ->assertInertia(fn (Assert $page) => $page
            ->where('relations.0.rows.current_page', 1)
            ->where('relations.0.singularLabel', 'Horse'));
});
