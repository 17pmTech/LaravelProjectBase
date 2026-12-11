<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using their mobile number and password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'mobile' => $user->mobile,
        'credential_type' => 'password',
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can authenticate using their username and pin', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'mobile' => $user->username,
        'credential_type' => 'pin',
        'password' => '123456',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can not authenticate with an invalid pin', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'mobile' => $user->mobile,
        'credential_type' => 'pin',
        'password' => '000000',
    ]);

    $response->assertSessionHasErrorsIn('mobile');

    $this->assertGuest();
});

test('inactive users can not authenticate', function () {
    $user = User::factory()->create(['is_active' => false]);

    $response = $this->post(route('login.store'), [
        'mobile' => $user->mobile,
        'credential_type' => 'password',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrorsIn('mobile');

    $this->assertGuest();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'mobile' => $user->mobile,
        'credential_type' => 'password',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('mobile');

    $this->assertGuest();
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'mobile' => $user->mobile,
        'credential_type' => 'password',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});
