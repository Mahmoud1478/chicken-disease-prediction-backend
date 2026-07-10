<?php

declare(strict_types=1);

use Lib\API\DOC\Providers\APIDOCServiceProvider;
use Lib\Queues\Providers\AppQueueServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    AppQueueServiceProvider::class,
    APIDOCServiceProvider::class,
];
