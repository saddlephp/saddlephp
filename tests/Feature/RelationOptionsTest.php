<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use SaddlePHP\Saddle;
use SaddlePHP\Tests\Fixtures\DenyViewAnyPolicy;
use SaddlePHP\Tests\Fixtures\PickerRanchResource;
use Workbench\App\Models\Horse;
use Workbench\App\Models\Ranch;
use Workbench\App\Models\Rider;

// An async picker inside a relation manager's form had no endpoint to call: the
// resource's own options route only knows the fields of the resource's form.

beforeEach(function () {
    $this->app->make(Saddle::class)->register([PickerRanchResource::class]);
    $this->actingAsUser();
    $ranch = Ranch::factory()->create();
    $this->url = "/admin/resources/picker-ranches/{$ranch->id}/relations/horses/options";
    Rider::factory()->create(['name' => 'Amos']);
    $this->billie = Rider::factory()->create(['name' => 'Billie']);
});

it('searches the options of a relation form picker', function () {
    $this->getJson("{$this->url}/rider_id?search=bil")
        ->assertOk()
        ->assertExactJson(['options' => [['value' => $this->billie->id, 'label' => 'Billie']]]);
});

it('404s a field that is not a relation picker', function () {
    $this->getJson("{$this->url}/name")->assertNotFound();
    $this->getJson("{$this->url}/nope")->assertNotFound();
});

it('refuses options when the picked resource denies viewAny', function () {
    Gate::policy(Rider::class, DenyViewAnyPolicy::class);

    $this->getJson("{$this->url}/rider_id")->assertForbidden();
});

it('refuses options to a user who may neither create nor update the related record', function () {
    Gate::policy(Horse::class, DenyViewAnyPolicy::class);

    $this->getJson("{$this->url}/rider_id")->assertForbidden();
});
