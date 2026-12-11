<?php

test('the root route opens the existing login page', function () {
    $this->get(route('home'))
        ->assertRedirect(route('login'));
});
