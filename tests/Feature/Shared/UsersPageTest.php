<?php

use App\Models\User;
use Livewire\Livewire;

test('user management requires the users.view permission', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('users.index'))->assertForbidden();

    $user = User::factory()->create();
    $user->givePermissionTo('users.view');

    $this->actingAs($user);

    $this->get(route('users.index'))->assertOk();

    $this->actingAs(User::factory()->superAdmin()->create());

    $this->get(route('users.index'))->assertOk();
});

test('non-super-admin users cannot see super admin accounts in the listing', function () {
    $superAdmin = User::factory()->superAdmin()->create(['name' => 'Hidden Super Admin']);
    $admin = User::factory()->create(['name' => 'Visible Admin']);
    $viewer = User::factory()->create(['name' => 'Normal Viewer']);
    $viewer->givePermissionTo('users.view');

    $component = Livewire::actingAs($viewer)->test('pages::users.index')
        ->assertDontSee('Hidden Super Admin')
        ->assertSee('Visible Admin')
        ->assertSee('Normal Viewer');

    $visibleIds = $component->instance()->users->pluck('id');

    expect($visibleIds)->toContain($admin->id)
        ->toContain($viewer->id)
        ->not->toContain($superAdmin->id)
        ->and($component->instance()->users->total())->toBe(2);

    $component->set('viewingId', $superAdmin->id);

    expect($component->instance()->viewingUser)->toBeNull();
});

test('super admins can see super admin accounts in the listing', function () {
    $superAdmin = User::factory()->superAdmin()->create(['name' => 'Visible Super Admin']);
    $admin = User::factory()->create(['name' => 'Visible Admin']);

    $component = Livewire::actingAs($superAdmin)->test('pages::users.index')
        ->assertSee('Visible Super Admin')
        ->assertSee('Visible Admin');

    $visibleIds = $component->instance()->users->pluck('id');

    expect($visibleIds)->toContain($superAdmin->id)
        ->toContain($admin->id);
});