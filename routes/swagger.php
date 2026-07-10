<?php

declare(strict_types=1);

use App\Http\Controllers\Documentation\SwaggerController;
use Illuminate\Support\Facades\Route;

Route::get('/documentation/api', SwaggerController::class);
