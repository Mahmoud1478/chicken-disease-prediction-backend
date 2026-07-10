<?php

declare(strict_types=1);

namespace App\Traits\Broadcasting;

trait HasBroadcastChannel
{
    abstract public function getType(): string;

    abstract public function getKey();

    public function receivesBroadcastNotificationsOn(): string
    {
        return $this->getAuthIdentifierForBroadcasting();
    }

    public function getAuthIdentifierForBroadcasting(): string
    {
        $key = $this->getKey();
        $key = is_int($key) || is_string($key) ? $key : '';

        return $this->getType().'-'.$key;
    }
}
