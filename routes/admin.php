<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'administration', 'as' => 'admin.'], static function (): void {
    Route::group(['middleware' => 'guest:admin'], static function (): void {
        Route::livewire('login', 'admin::auth.login')->name('login');
    });
    Route::group(['middleware' => 'auth:admin'], static function (): void {
        Route::livewire('dashboard', 'admin::dashboard')->name('dashboard');
        Route::livewire('profile', 'admin::profile')->name('profile');
        Route::group(['prefix' => 'roles', 'as' => 'roles.'], static function (): void {
            Route::livewire('/', 'admin::roles.table')->name('index')->can('list roles');
            Route::livewire('/create', 'admin::roles.form')->name('create')->can('create roles');
            Route::livewire('/{row}/edit', 'admin::roles.form')->name('edit')->can('update roles');
        });

        Route::group(['prefix' => 'admins', 'as' => 'admins.'], static function (): void {
            Route::livewire('/', 'admin::admins.table')->name('index')->can('list admins');
            Route::livewire('/create', 'admin::admins.form')->name('create')->can('create admins');
            Route::livewire('/{row}/edit', 'admin::admins.form')->name('edit')->can('update admins');
        });

        Route::group(['prefix' => 'users', 'as' => 'users.'], static function (): void {
            Route::livewire('/', 'admin::users.table')->name('index')->can('list users');
            Route::livewire('/create', 'admin::users.form')->name('create')->can('create users');
            Route::livewire('/{row}/edit', 'admin::users.form')->name('edit')->can('update users');
        });

        Route::group(['prefix' => 'reports', 'as' => 'reports.'], function (): void {});

        Route::livewire('/settings/{tab}', 'admin::settings')->name('settings.index');

    });
});
