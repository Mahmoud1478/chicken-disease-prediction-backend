<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Lib\API\DOC\APIDocConfig;

Route::prefix(APIDocConfig::getPrefix())
    ->as('api-docs.')
    ->middleware([
        'web',
        ...APIDocConfig::getMiddlewares(),
    ])
    ->group(function (): void {
        Route::livewire('/', 'api-docs::home')->name('home');
        Route::livewire('/{version}', 'api-docs::version')->name('version');
        Route::livewire('/{version}/{group}', 'api-docs::group')->name('group');
    });
