<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;

if (! function_exists('settings')) {
    /**
     * Get application settings collection
     *
     * @return Collection<string, string>
     */
    function settings(): Collection
    {
        return resolve('settings');
    }
}

if (! function_exists('display_date')) {
    /**
     * Format a UTC date for display in the configured settings timezone.
     */
    function display_date(DateTimeInterface|string|int|float|null $date, string $format = 'Y-m-d'): ?string
    {
        if ($date === null) {
            return null;
        }

        $tz = settings()->get('general.timezone', Config::string('app.timezone', 'UTC'));

        return Date::parse($date)->setTimezone($tz)->format($format);
    }
}

if (! function_exists('display_datetime')) {
    /**
     * Format a UTC datetime for display in the configured settings timezone.
     */
    function display_datetime(DateTimeInterface|string|int|float|null $date, string $format = 'Y-m-d H:i'): ?string
    {
        return display_date($date, $format);
    }
}
