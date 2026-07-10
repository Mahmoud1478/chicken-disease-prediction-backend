<?php

declare(strict_types=1);

namespace Lib\Utilities;

class Badge
{
    /**
     * @param  array<string, string>  $attributes
     */
    public static function render(string $text, string $color = 'primary', ?string $icon = null, array $attributes = []): string
    {
        $attributes = array_filter([
            'class' => 'badge badge-'.$color,
            ...$attributes,
        ]);
        $attributes = array_map(fn ($value, string $key): string => sprintf("%s='%s'", $key, $value), array_values($attributes), array_keys($attributes));

        return '<span '.implode(' ', $attributes).'>'.$icon.$text.'</span>';
    }
}
