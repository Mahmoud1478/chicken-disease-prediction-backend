<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Config;

class Locales
{
    /**
     * @return array<string, array{name: string, native: string, direction: string, script: string, regional: string, flag: string}>
     */
    public static function all(): array
    {
        /** @var array<string, array{name: string, native: string, direction: string, script: string, regional: string, flag: string}> $locales */
        $locales = Config::array('locales', []);

        return $locales;
    }

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    /**
     * @return array{name: string, native: string, direction: string, script: string, regional: string, flag: string}|array{}
     */
    public static function meta(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return self::all()[$locale] ?? [];
    }

    public static function direction(?string $locale = null): string
    {
        return self::meta($locale)['direction'] ?? 'ltr';
    }

    public static function native(?string $locale = null): string
    {
        return self::meta($locale)['native'] ?? '';
    }

    public static function flag(?string $locale = null): ?string
    {
        return self::meta($locale)['flag'] ?? null;
    }
}
