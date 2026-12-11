<?php

use App\Models\User;

test('the desktop sidebar can collapse without hiding the mobile drawer controls', function () {
    $this->actingAs(User::factory()->superAdmin()->create());

    $response = $this->get(route('dashboard'))->assertOk();

    $response
        ->assertSee('collapsible="true"', false)
        ->assertDontSee('collapsible="mobile"', false)
        ->assertSee('<ui-sidebar-toggle class="w-10 h-8 shrink-0 flex items-center justify-center', false)
        ->assertSee('data-test="sidebar-desktop-collapse"', false)
        ->assertSee('data-flux-sidebar-collapse', false)
        ->assertSee('in-data-flux-sidebar-collapsed-desktop:hidden', false)
        ->assertSee('data-test="business-sidebar-name"', false)
        ->assertSee('data-flux-sidebar-toggle="data-flux-sidebar-toggle"', false)
        ->assertSee('x-on:click="$dispatch(\'flux-sidebar-toggle\')"', false);
});

test('the app renders the mobile drawer scaffolding and compact mobile header', function () {
    $this->actingAs(User::factory()->superAdmin()->create());

    $this->get(route('dashboard'))
        ->assertOk()
        // Backdrop is only rendered when the sidebar is collapsible on mobile...
        ->assertSee('data-flux-sidebar-backdrop', false)
        ->assertSee('data-flux-sidebar-on-mobile:data-flux-sidebar-collapsed-mobile:-translate-x-full', false)
        ->assertSee('max-lg:data-flux-sidebar-cloak:hidden', false)
        // Navigation inside the drawer closes it on small screens...
        ->assertSee("document.dispatchEvent(new CustomEvent('flux-sidebar-toggle'))", false)
        // The compact mobile header keeps the hamburger, branding and profile menu...
        ->assertSee('data-flux-header', false)
        ->assertSee('data-test="logout-button"', false)
        ->assertSee(config('business.business_name'));
});
