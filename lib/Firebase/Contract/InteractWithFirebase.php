<?php

declare(strict_types=1);

namespace Lib\Firebase\Contract;

use Lib\Firebase\DTO\Target;

interface InteractWithFirebase
{
    public function routeNotificationForFirebase(): Target;
}
