<?php

use App\Models\User;

test('the topbar offers a light dark theme toggle', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $this->get('/admin')
        ->assertOk()
        ->assertSeeHtml('theme-changed', false)
        ->assertSee('Cambiar tema');
});

test('the panel defaults to the light theme like the reference', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $this->get('/admin')
        ->assertOk()
        ->assertSeeHtml('--default-theme-mode: light', false);
});
