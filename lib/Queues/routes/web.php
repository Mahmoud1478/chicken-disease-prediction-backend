<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Lib\Queues\AppQueueConfig;
use Lib\Queues\Http\Livewire\Dashboard;
use Lib\Queues\Http\Livewire\FailedJobs;
use Lib\Queues\Http\Livewire\FailedJobShow;
use Lib\Queues\Http\Livewire\PendingJobs;
use Lib\Queues\Http\Livewire\PendingJobShow;
use Lib\Queues\Http\Livewire\RunningJobs;
use Lib\Queues\Http\Middleware\CheckPermissionMiddleware;

Route::localize(static function (): void {
    Route::prefix(AppQueueConfig::getPrefix())
        ->as('app-queues.')
        ->middleware([
            'web',
            ...AppQueueConfig::getMiddlewares(),
            CheckPermissionMiddleware::class,
        ])
        ->group(function (): void {
            Route::get('/', Dashboard::class)->name('index');
            Route::prefix('/pending')->as('pending.')->group(function (): void {
                Route::get('/', PendingJobs::class)->name('index');

            });

            Route::prefix('/running')->as('running.')->group(function (): void {
                Route::get('/', RunningJobs::class)->name('index');
            });
            Route::prefix('/failed')->as('failed.')->group(function (): void {
                Route::get('/', FailedJobs::class)->name('index');
                Route::get('/{id}', FailedJobShow::class)->name('show');
            });
            Route::get('/{id}', PendingJobShow::class)->name('show');
        });
});
