<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

test('the root route keeps one home redirect to the existing login route', function () {
    $this->get('/')->assertRedirect(route('login'));

    $loginRoutes = collect(Route::getRoutes())
        ->filter(fn ($route) => in_array('GET', $route->methods(), true) && $route->uri() === 'login');

    expect($loginRoutes)->toHaveCount(1)
        ->and(Route::getRoutes()->getByName('home')->uri())->toBe('/');
});

test('authenticated visitors to the root route follow the login guest redirect to the dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('login'));

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

test('login and browser metadata use the DispatchOne product brand', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee(config('app.name'))
        ->assertSee('application-name', false)
        ->assertDontSee('SaudaOne');
});

test('the sidebar shows only the configured business name as text', function () {
    config()->set('business.business_name', 'ABC Steel Traders');

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('ABC Steel Traders')
        ->assertSee('data-test="business-sidebar-name"', false)
        ->assertDontSee('SaudaOne');
});

test('a long configured business name stays inside the sidebar brand element', function () {
    $businessName = 'Very Long Steel Trading And Distribution Company Name';

    config()->set('business.business_name', $businessName);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee($businessName)
        ->assertSee('data-test="business-sidebar-name"', false)
        ->assertSee('truncate', false);
});