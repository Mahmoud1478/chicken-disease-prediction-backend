<?php

declare(strict_types=1);

use App\Models\Admin;

it('renders the dashboard for an authenticated admin', function (): void {
    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk();
});

it('redirects a guest to the login page', function (): void {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('without_locale.admin.login'));
});
