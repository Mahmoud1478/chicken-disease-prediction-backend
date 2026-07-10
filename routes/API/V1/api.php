<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(static function (): void {

    Route::middleware('auth:sanctum')->group(static function (): void {});

});
