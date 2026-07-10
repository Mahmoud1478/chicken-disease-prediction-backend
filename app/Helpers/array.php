<?php

declare(strict_types=1);

if (! function_exists('array_pop_key')) {
    /**
     * Remove a key from an array and return its value
     *
     * @param  array<array-key, mixed>  $arr
     */
    function array_pop_key(array &$arr, string $key): mixed
    {
        $value = $arr[$key] ?? null;
        unset($arr[$key]);

        return $value;
    }
}
