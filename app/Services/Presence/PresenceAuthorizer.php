<?php

declare(strict_types=1);

namespace App\Services\Presence;

use JsonException;

/**
 * Builds a Pusher-protocol presence authentication payload locally, signing it
 * with the application's broadcasting secret. This lets a server-side listener
 * join a presence channel without authenticating as a real user.
 */
final readonly class PresenceAuthorizer
{
    public function __construct(
        private string $key,
        private string $secret,
    ) {}

    /**
     * @param  array<string, mixed>  $memberInfo
     * @return array{auth: string, channel_data: string}
     *
     * @throws JsonException
     */
    public function authorize(string $channel, string $socketId, string $memberId, array $memberInfo): array
    {
        $channelData = json_encode([
            'user_id' => $memberId,
            'user_info' => $memberInfo,
        ], JSON_THROW_ON_ERROR);

        $signature = hash_hmac(
            'sha256',
            sprintf('%s:%s:%s', $socketId, $channel, $channelData),
            $this->secret,
        );

        return [
            'auth' => $this->key.':'.$signature,
            'channel_data' => $channelData,
        ];
    }
}
