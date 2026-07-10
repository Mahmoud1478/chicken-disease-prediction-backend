<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::localize(static function (): void {
    Route::view('/', 'welcome')->name('/');
    require __DIR__.'/admin.php';
});

require __DIR__.'/swagger.php';
