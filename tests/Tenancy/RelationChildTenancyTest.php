<?php

declare(strict_types=1);

use Workbench\App\Models\Horse;
use Workbench\App\Models\Ranch;
use Workbench\App\Models\Rider;
use Workbench\App\Models\User;

// RelationTenancyTest covers a tenant-scoped PARENT. Here the parent is shared:
// RiderResource declares no $tenant, so every tenant can open the same rider,
// while the horses under it are tenant-scoped (TenancyTestCase sets
// HorseResource::$tenant). Scoping to the parent alone is not isolation.

/** @return array{0: Ranch, 1: Ranch, 2: Rider} */
function sharedRiderAcrossRanches(User $member): array
{
    $mine = Ranch::factory()->create(['name' => 'Alpha Ranch']);
    $mine->users()->attach($member);

    return [$mine, Ranch::factory()->create(['name' => 'Beta Ranch']), Rider::factory()->create(['name' => 'Shared'])];
}

it('lists only the current tenant\'s children of a shared parent', function () {
    [$mine, $theirs, $rider] = sharedRiderAcrossRanches($this->actingAsUser());
    $rider->horses()->create(['name' => 'Cisco', 'ranch_id' => $mine->id]);
    $rider->horses()->create(['name' => 'Bandit', 'ranch_id' => $theirs->id]);

    $this->getJson("/admin/{$mine->getRouteKey()}/resources/riders/{$rider->id}/relations/horses")
        ->assertOk()
        ->assertJsonCount(1, 'rows.data')
        ->assertJsonPath('rows.data.0.title', 'Cisco');
});

it('404s every access to another tenant\'s child of a shared parent', function () {
    [$mine, $theirs, $rider] = sharedRiderAcrossRanches($this->actingAsUser());
    $foreign = $rider->horses()->create(['name' => 'Bandit', 'ranch_id' => $theirs->id]);

    $url = "/admin/{$mine->getRouteKey()}/resources/riders/{$rider->id}/relations/horses/{$foreign->id}";

    $this->getJson("{$url}/edit")->assertNotFound();
    $this->put($url, ['name' => 'Hijacked'])->assertNotFound();
    $this->delete($url)->assertNotFound();

    expect($foreign->fresh()->name)->toBe('Bandit')
        ->and($foreign->fresh()->trashed())->toBeFalse();
});

it('stamps the tenant on a record created through a relation manager', function () {
    [$mine, , $rider] = sharedRiderAcrossRanches($this->actingAsUser());

    $this->post("/admin/{$mine->getRouteKey()}/resources/riders/{$rider->id}/relations/horses", ['name' => 'Cisco'])
        ->assertRedirect();

    expect(Horse::query()->sole()->ranch_id)->toBe($mine->id);
});
