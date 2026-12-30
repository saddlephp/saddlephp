<?php

declare(strict_types=1);

use SaddlePHP\Saddle;
use SaddlePHP\Tests\Fixtures\ScopedRiderHorseResource;
use Workbench\App\Models\Horse;
use Workbench\App\Models\Rider;

// modifyOptionsQuery() is documented as the visibility hook for a picker. It
// used to scope only what the picker displayed: the submitted key was checked
// for existence alone, so a crafted request could attach any row in the table.

beforeEach(function () {
    $this->app->make(Saddle::class)->register([ScopedRiderHorseResource::class]);
    $this->actingAsUser();
});

it('rejects a key the picker would never offer', function () {
    $hidden = Rider::factory()->create(['name' => 'Hidden Hank']);

    $this->post('/admin/resources/scoped-horses', ['name' => 'Cisco', 'rider_id' => $hidden->id])
        ->assertSessionHasErrors(['rider_id']);

    expect(Horse::query()->count())->toBe(0);
});

it('accepts any in-scope key, including one past the display limit', function () {
    Rider::factory()->create(['name' => 'Open Amos']);
    $second = Rider::factory()->create(['name' => 'Open Billie']);

    $this->post('/admin/resources/scoped-horses', ['name' => 'Cisco', 'rider_id' => $second->id])
        ->assertSessionHasNoErrors();

    expect(Horse::query()->sole()->rider_id)->toBe($second->id);
});

it('lets an edit keep a saved key that has since left the scope', function () {
    $hidden = Rider::factory()->create(['name' => 'Hidden Hank']);
    $horse = Horse::factory()->create(['name' => 'Cisco', 'rider_id' => $hidden->id]);

    $this->put("/admin/resources/scoped-horses/{$horse->id}", ['name' => 'Dakota', 'rider_id' => $hidden->id])
        ->assertSessionHasNoErrors();

    expect($horse->refresh()->name)->toBe('Dakota');
});

it('rejects moving an edit to a different out-of-scope key', function () {
    $open = Rider::factory()->create(['name' => 'Open Amos']);
    $hidden = Rider::factory()->create(['name' => 'Hidden Hank']);
    $horse = Horse::factory()->create(['rider_id' => $open->id]);

    $this->put("/admin/resources/scoped-horses/{$horse->id}", ['name' => 'Cisco', 'rider_id' => $hidden->id])
        ->assertSessionHasErrors(['rider_id']);

    expect($horse->refresh()->rider_id)->toBe($open->id);
});

it('still allows clearing an optional relation', function () {
    $horse = Horse::factory()->create(['rider_id' => Rider::factory()->create(['name' => 'Open Amos'])->id]);

    $this->put("/admin/resources/scoped-horses/{$horse->id}", ['name' => 'Cisco', 'rider_id' => null])
        ->assertSessionHasNoErrors();

    expect($horse->refresh()->rider_id)->toBeNull();
});
