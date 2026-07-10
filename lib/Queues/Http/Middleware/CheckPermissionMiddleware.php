<?php

declare(strict_types=1);

namespace Lib\Queues\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Lib\Queues\AppQueueConfig;
use Symfony\Component\HttpFoundation\Response;

class CheckPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(
            Gate::denies(AppQueueConfig::getPermissionManageQueues()),
            404
        );

        return $next($request);
    }
}
