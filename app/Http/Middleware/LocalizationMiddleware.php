<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $requested = $request->header('x-lang', 'en');
        $supported = Locales::keys();

        $locale = in_array($requested, $supported, true)
            ? $requested
            : Config::string('app.fallback_locale', 'en');

        App::setLocale($locale);

        return $next($request);
    }
}
