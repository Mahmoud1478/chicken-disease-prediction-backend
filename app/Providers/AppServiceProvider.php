<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Setting;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use NielsNumbers\LaravelLocalizer\Facades\Localizer;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once __DIR__.'/../Helpers/globals.php';
        require_once __DIR__.'/../Helpers/array.php';
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Request $request): void
    {
        Livewire::setUpdateRoute(static fn ($handle) => Route::post('custom/livewire/update', $handle));

        if ($this->app->runningInConsole()) {
            ini_set('memory_limit', '-1');
            set_time_limit(0);
        }

        $this->app->singleton('settings', fn () => cache()->rememberForever('settings', fn (): Collection => Setting::collectWithKeys()));
        Authenticate::redirectUsing(static function (Request $request): string {
            $routeName = Localizer::baseName($request->route()?->getName());

            if ($routeName !== null && str_starts_with($routeName, 'admin.')) {
                return route('without_locale.admin.login');
            }

            return route('/');
        });
        RedirectIfAuthenticated::redirectUsing(static function (Request $request): string {
            $routeName = Localizer::baseName($request->route()?->getName());
            if ($routeName !== null && str_starts_with($routeName, 'admin.')) {
                return route('without_locale.admin.dashboard');
            }

            return url('/');
        });
        //        AppQueueConfig::setPermissionManageQueuesCallback(static function ($user) {
        //            if ($user instanceof Admin) {
        //                return $user->email === 'admin@admin.com';
        //            }
        //
        //            return false;
        //        });
        //        AppQueueConfig::setMiddlewares([
        //            'auth:admin',
        //        ]);

        Date::use(CarbonImmutable::class);

        Blade::directive('date', static fn (string $expression): string => sprintf('<?php echo e(display_date(%s)); ?>', $expression));
        Blade::directive('datetime', static fn (string $expression): string => sprintf('<?php echo e(display_datetime(%s)); ?>', $expression));

    }
}
