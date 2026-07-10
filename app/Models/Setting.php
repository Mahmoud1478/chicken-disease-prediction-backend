<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property int $id
 * @property string $name
 * @property string $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'content',
    'name',
])]
class Setting extends Model
{
    /** @use HasFactory<Factory<Setting>> */
    use HasFactory;

    public static function getContent(string $name, mixed $default = null): mixed
    {
        return static::query()->where('name', $name)->value('content') ?? $default;
    }

    /**
     * @return array<string, string>
     */
    public static function getAsArray(): array
    {
        return static::collectWithKeys()->all();
    }

    /**
     * @return Collection<string, string>
     */
    public static function collectWithKeys(): Collection
    {
        return static::query()->get(['name', 'content'])
            ->mapWithKeys(static fn (self $setting): array => [$setting->name => $setting->content]);
    }

    /**
     * Get the setting value by key.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::query()->where('name', $key)->value('content') ?? $default;
    }

    /**
     * Set the setting value by key.
     */
    public static function setValue(string $key, mixed $value): mixed
    {
        return static::query()->updateOrCreate(['name' => $key], ['content' => $value]);
    }

    /**
     * Get the configured field definitions for a settings tab.
     *
     * @return array<string, array{type: string, name: string|null, rules: string|null, props: array<string, mixed>, default: string|null}>
     */
    public static function fieldsForTab(string $tab): array
    {
        $fields = config('settings.'.$tab, []);

        if (! is_array($fields)) {
            return [];
        }

        $definitions = [];

        foreach ($fields as $key => $field) {
            if (! is_string($key)) {
                continue;
            }

            if (! is_array($field)) {
                continue;
            }

            if (! isset($field['type'])) {
                continue;
            }

            if (! is_string($field['type'])) {
                continue;
            }

            $definitions[$key] = [
                'type' => $field['type'],
                'name' => isset($field['name']) && is_string($field['name']) ? $field['name'] : null,
                'rules' => isset($field['rules']) && is_string($field['rules']) ? $field['rules'] : null,
                'props' => isset($field['props']) && is_array($field['props']) ? $field['props'] : [],
                'default' => isset($field['default']) && is_string($field['default']) ? $field['default'] : null,
            ];
        }

        return $definitions;
    }
}
