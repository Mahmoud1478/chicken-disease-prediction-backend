<?php

declare(strict_types=1);

use App\Enums\AdminStatusEnum;
use App\Models\Admin;
use Livewire\Livewire;

it('logs the admin in and redirects to the dashboard', function (): void {
    $admin = Admin::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
        'status' => AdminStatusEnum::ACTIVE,
    ]);

    Livewire::test('admin::auth.login')
        ->set('email', 'admin@example.com')
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin, 'admin');
});

it('rejects an invalid password and does not authenticate', function (): void {
    Admin::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    Livewire::test('admin::auth.login')
        ->set('email', 'admin@example.com')
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertNoRedirect();

    $this->assertGuest('admin');
});

it('requires email and password', function (): void {
    Livewire::test('admin::auth.login')
        ->set('email', '')
        ->set('password', '')
        ->call('login')
        ->assertHasErrors(['email', 'password']);

    $this->assertGuest('admin');
});

it('redirects a guest away from a protected admin page to the login form', function (): void {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('without_locale.admin.login'));
});
