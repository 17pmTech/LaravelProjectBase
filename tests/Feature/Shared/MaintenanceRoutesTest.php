<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

test('maintenance routes require authentication', function () {
    $this->get('/migrate')->assertRedirect('/login');
    $this->get('/optimize')->assertRedirect('/login');
});

test('maintenance routes require super admin privileges', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/migrate')->assertForbidden();
    $this->get('/optimize')->assertForbidden();
});

test('a super admin can run the migrate maintenance route', function () {
    Artisan::spy();

    $this->actingAs(User::factory()->superAdmin()->create());

    $this->get('/migrate')
        ->assertOk()
        ->assertSee('Migrations ran and database optimized successfully!');

    foreach (['migrate', 'optimize', 'cache:clear', 'config:clear', 'view:clear'] as $command) {
        Artisan::shouldHaveReceived('call')->with($command)->once();
    }
});

test('a super admin can run the optimize maintenance route', function () {
    Artisan::spy();

    $this->actingAs(User::factory()->superAdmin()->create());

    $this->get('/optimize')
        ->assertOk()
        ->assertSee('Optimize clear successfully!');

    foreach (['optimize', 'optimize:clear', 'config:cache', 'route:cache', 'view:cache'] as $command) {
        Artisan::shouldHaveReceived('call')->with($command)->once();
    }
});
