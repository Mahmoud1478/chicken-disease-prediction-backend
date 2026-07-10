<?php

declare(strict_types=1);

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('updates profile details for the authenticated admin', function (): void {
    $admin = Admin::factory()->create(['name' => 'Original Name']);

    Livewire::actingAs($admin, 'admin')
        ->test('admin::profile')
        ->assertSet('name', 'Original Name')
        ->set('name', 'Updated Name')
        ->set('phone', '1234567890')
        ->call('updateProfile')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('admins', [
        'id' => $admin->id,
        'name' => 'Updated Name',
        'phone' => '1234567890',
    ]);
});

it('rejects a duplicate email when updating profile', function (): void {
    $admin = Admin::factory()->create();
    $other = Admin::factory()->create();

    Livewire::actingAs($admin, 'admin')
        ->test('admin::profile')
        ->set('email', $other->email)
        ->call('updateProfile')
        ->assertHasErrors('email');
});

it('changes the password when the current password is correct', function (): void {
    $admin = Admin::factory()->create(['password' => 'password']);

    Livewire::actingAs($admin, 'admin')
        ->test('admin::profile')
        ->set('current_password', 'password')
        ->set('password', 'new-secret-1')
        ->set('password_confirmation', 'new-secret-1')
        ->call('updatePassword')
        ->assertHasNoErrors();

    expect(Hash::check('new-secret-1', $admin->fresh()->password))->toBeTrue();
});

it('rejects an incorrect current password', function (): void {
    $admin = Admin::factory()->create(['password' => 'password']);

    Livewire::actingAs($admin, 'admin')
        ->test('admin::profile')
        ->set('current_password', 'wrong-password')
        ->set('password', 'new-secret-1')
        ->set('password_confirmation', 'new-secret-1')
        ->call('updatePassword')
        ->assertHasErrors('current_password');

    expect(Hash::check('password', $admin->fresh()->password))->toBeTrue();
});
