<?php

declare(strict_types=1);

namespace Lib\Firebase;

use Exception;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;
use JsonException;
use RuntimeException;

final class FirebaseService
{
    /**
     * @var array<array-key, mixed>
     */
    private array $auth = [];

    private string $access_token = '';

    /**
     * @var array<string, mixed>
     */
    private array $message = [
        'notification' => ['title' => '', 'body' => ''],
        'token' => '',
        'topic' => '',
    ];

    /**
     * @throws JsonException
     */
    public function __construct()
    {
        $authFilePath = config('firebase.auth_file_path');

        throw_unless(is_string($authFilePath), InvalidArgumentException::class, 'firebase.auth_file_path must be a string.');

        $this->setAuth($authFilePath);
    }

    /**
     * @throws JsonException
     */
    public function setAuth(string $auth): static
    {
        $contents = file_get_contents($auth);

        if ($contents === false) {
            throw new RuntimeException(sprintf('Unable to read Firebase auth file: %s', $auth));
        }

        $decoded = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

        throw_unless(is_array($decoded), RuntimeException::class, 'Firebase auth file does not contain a valid JSON object.');

        $this->auth = $decoded;

        return $this;
    }

    /**
     * @param  string|array<string, mixed>  $body
     */
    public function message(string $title, string|array $body): static
    {
        $this->message['notification'] = [
            'title' => $title, 'body' => $body,
        ];

        return $this;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function data(array $data): static
    {
        if ($data === []) {
            return $this;
        }

        $this->message['data'] = (object) $data;

        return $this;
    }

    public function target(string $type, string $value): static
    {
        throw_unless(in_array($type, ['topic', 'token'], true), InvalidArgumentException::class, sprintf("Invalid Argument type  '%s' not supported ", $type));

        throw_if(in_array(mb_trim($value), ['', '0'], true), InvalidArgumentException::class, 'Empty value provided for target message not supported');

        if ($type === 'topic') {
            $this->toTopic($value);
        } else {
            $this->to($value);
        }

        return $this;
    }

    public function toTopic(string $topic): static
    {
        $this->message['topic'] = $topic;
        unset($this->message['token']);

        return $this;
    }

    public function to(string $token): static
    {
        $this->message['token'] = $token;
        unset($this->message['topic']);

        return $this;
    }

    /**
     * @return array<array-key, mixed>
     *
     * @throws Exception
     */
    public function notify(): array
    {
        unset($this->message['notification']);
        $payloadData = $this->message['data'] ?? null;
        $title = is_object($payloadData) && isset($payloadData->title) ? $payloadData->title : '';
        $body = is_object($payloadData) && isset($payloadData->body) ? $payloadData->body : '';
        //    var body = json.encode({
        //      "message": {
        //    "token": token,
        //        "data": {"title": title, "body": bodyText, "type": type},
        //        "android": {
        //      "priority": "high" // Ensure high priority for Android
        //        },
        //        "apns": {
        //      "headers": {
        //        "apns-priority": "10", // Immediate delivery
        //          },
        //          "payload": {
        //        "aps": {
        //          //change it when version 48
        //          /"alert": {
        //            // This ensures the notification is displayed on iOS
        //            /"title": title,
        //                "body": bodyText/
        //              },/
        //              "sound": "default", // Sound settings for iOS
        //              "content-available": 1 // Triggers background handling on iOS
        //            }
        //          }
        //        }
        //      }
        //    });
        $this->message['apns'] = [
            'headers' => [
                'apns-priority' => '10',
            ],
            'payload' => [
                'aps' => [
                    'alert' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'sound' => 'default',
                    'content-available' => 1,
                ],
            ],
            //      'fcm_options' => [
            //        'analytics_label' => 'analytics',
            //      ],
        ];
        $this->message['android'] = [
            'priority' => 'high',
            //      'notification' => [
            //        'color' => '#0A0A0A',
            //        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            //        'channelId' => 'high_importance_channel'
            //      ],
            //      'fcm_options' => [
            //        'analytics_label' => 'analytics',
            //      ],
        ];

        return $this->send();
    }

    /**
     * @return array<array-key, mixed>
     *
     * @throws Exception
     */
    public function send(): array
    {
        $this->authenticate();

        return $this->post(
            sprintf('https://fcm.googleapis.com/v1/projects/%s/messages:send', $this->authValue('project_id')),
            [
                'Authorization: '.$this->access_token,
                'Content-Type: application/json',
            ],
            json_encode(['message' => $this->message], JSON_THROW_ON_ERROR),
        );
    }

    /**
     * @param  list<string>  $headers
     * @return array<array-key, mixed>
     *
     * @throws Exception
     */
    public function post(string $url, array $headers = [], string $body = ''): array
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        throw_if($error, RuntimeException::class, $error);

        throw_unless(is_string($response), RuntimeException::class, 'Firebase request did not return a valid response.');

        $decoded = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException(json_last_error_msg());
        }

        throw_unless(is_array($decoded), RuntimeException::class, 'Firebase response is not a valid JSON object.');

        if (array_key_exists('error', $decoded)) {
            $errorData = $decoded['error'];
            $message = is_array($errorData) && isset($errorData['message']) && is_string($errorData['message'])
                ? $errorData['message']
                : 'Unknown Firebase error.';

            throw new RuntimeException($message);
        }

        return $decoded;
    }

    private function authenticate(): static
    {
        $this->access_token = $this->setToken();

        return $this;
    }

    private function setToken(): string
    {
        $token = $this->getToken();
        if ($token !== null) {
            return $token;
        }

        $authToken = $this->requestNewToken();

        $tokenType = is_string($authToken['token_type'] ?? null) ? $authToken['token_type'] : '';
        $accessToken = is_string($authToken['access_token'] ?? null) ? $authToken['access_token'] : '';
        $token = sprintf('%s %s', $tokenType, $accessToken);

        $expiresIn = is_numeric($authToken['expires_in'] ?? null) ? (int) $authToken['expires_in'] : 0;

        // sub 3m to insure token always valid
        Cache::put($this->cacheKey(), $token, $expiresIn - 60 / 3);

        return $token;
    }

    private function getToken(): ?string
    {
        $token = Cache::get($this->cacheKey());

        return is_string($token) ? $token : null;
    }

    private function cacheKey(): string
    {
        $key = config('firebase.cache_key');

        throw_unless(is_string($key), RuntimeException::class, 'firebase.cache_key must be a string.');

        return $key;
    }

    private function authValue(string $key): string
    {
        $value = $this->auth[$key] ?? null;

        if (! is_string($value)) {
            throw new RuntimeException(sprintf('Firebase auth value "%s" is missing or invalid.', $key));
        }

        return $value;
    }

    /**
     * @return array<array-key, mixed>
     *
     * @throws JsonException
     * @throws Exception
     */
    private function requestNewToken(): array
    {
        $header = json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR);
        $now = time();
        $payload = json_encode([
            'iss' => $this->authValue('client_email'),
            'aud' => 'https://oauth2.googleapis.com/token',
            'scope' => 'https://www.googleapis.com/auth/cloud-platform https://www.googleapis.com/auth/firebase.messaging',
            'exp' => $now + 3600,
            'iat' => $now,
        ], JSON_THROW_ON_ERROR);

        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
        $signatureInput = $base64Header.'.'.$base64Payload;
        openssl_sign($signatureInput, $signature, $this->authValue('private_key'), OPENSSL_ALGO_SHA256);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode((string) $signature));

        return $this->post(
            'https://oauth2.googleapis.com/token',
            [
                'Cache-Control: no-store',
                'Content-Type: application/x-www-form-urlencoded',
            ],
            http_build_query([
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $signatureInput.'.'.$base64Signature,
            ]),
        );
    }
}
