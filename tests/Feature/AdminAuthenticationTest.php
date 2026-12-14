<?php

use App\Models\Admin;
use App\Models\User;

test('guests are redirected to the admin login', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.login'))->assertOk()->assertSee('Вход в админку');
});

test('an administrator can sign in and sign out through the admin guard', function () {
    $password = 'local-integration-test-password';
    $admin = Admin::factory()->create(['password' => $password]);

    $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => $password])
        ->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin, 'admin');
    $this->assertGuest('web');
    $this->get(route('admin.dashboard'))->assertOk()->assertSee('Недавно добавленные');
    $this->get(route('admin.login'))->assertRedirect(route('admin.dashboard'));

    $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
    $this->assertGuest('admin');
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('viewer credentials and incorrect admin passwords cannot open the panel', function () {
    $password = 'local-integration-test-password';
    $user = User::factory()->create(['password' => $password]);
    $admin = Admin::factory()->create(['password' => $password]);

    $this->actingAs($user, 'web')->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

    foreach ([
        ['email' => $user->email, 'password' => $password],
        ['email' => $admin->email, 'password' => 'incorrect-password'],
    ] as $credentials) {
        $this->from(route('admin.login'))->post(route('admin.login.store'), $credentials)
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }
});
