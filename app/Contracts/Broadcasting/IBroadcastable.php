<?php

declare(strict_types=1);

namespace App\Contracts\Broadcasting;

interface IBroadcastable
{
    /**
     * @return int|string
     */
    public function getKey();

    public function getType(): string;

    public function getAuthIdentifierForBroadcasting(): string;

    public function getImageUrl(): string;

    public function getName(): string;

    public function getOnline(): bool;
}
