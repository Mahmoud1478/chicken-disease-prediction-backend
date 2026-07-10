# DataObject Generation Guide

DataObjects are Spatie `laravel-data` objects. They replace plain DTOs and are the single typed payload passed from forms into actions.

## Source & Destination (from config.json)

| Config Key | Description |
|------------|-------------|
| `stubs.shared.dto` | Source stub file (`[Module]Data.stub`) |
| `output_paths.shared.dto` | Destination path (`app/DataObjects/[Module]/[Module]Data.php`) |

**Read paths from config.json - never hardcode.**

---

## File Structure

```php
<?php

declare(strict_types=1);

namespace App\DataObjects\[Module];

use Spatie\LaravelData\Data;

final class [Module]Data extends Data
{
    public function __construct(
        // Required fields first (no defaults)
        // Optional fields last (with defaults)
    ) {}
}
```

- The namespace segment is the **singular PascalCase** model name (e.g. `Country`), NOT the plural.
- Class is `final` and ends with `Data`.
- Use constructor property promotion for every field.

## Property Type Mapping

| field_type | PHP Type | Required | Default |
|---|---|---|---|
| `text` | `string` | Yes | - |
| `number` (int) | `int` | Yes | - |
| `number` (decimal/float) | `float` | Yes | - |
| `boolean` | `bool` | No | `true` |
| `date` | `string` | Yes | - |
| `enum` | `string` (the enum **value**, even when the model casts to a `BackedEnum`) | Yes | - |
| `relationship` (single `*_id`) | `int` | Yes | - |
| `relationship` (many) | `array` (`int[]`) | Yes | - |
| `password` | `?string` | No | `null` |
| `json` / `array` | `array` | No | `[]` |
| `translatable` | via `$translations` | - | - |
| `file upload` | `?UploadedFile` | No | `null` |

## Translatable Models

If `is_translatable` is `true`, add the translations array first, with a PHPDoc array shape listing every `translated_attributes` value:

```php
/**
 * @param  array<string, array{name: string}>  $translations
 */
public function __construct(
    public array $translations,
    // ... other properties
) {}
```

The form keeps a `translation` property and maps it to `translations` in `toDto()`.

## File Uploads

If `has_file_uploads`, add an `?UploadedFile` property (default `null`) as the last argument and `use Illuminate\Http\UploadedFile;`. The action stores it (`$data->[field]->store('[modules]', 'public')`).

## Example Output (Country)

```php
<?php

declare(strict_types=1);

namespace App\DataObjects\Country;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

final class CountryData extends Data
{
    /**
     * @param  array<string, array{name: string}>  $translations
     */
    public function __construct(
        public array $translations,
        public string $code,
        public string $currency_code,
        public bool $active = true,
        public bool $is_default = false,
        public ?UploadedFile $flag = null,
    ) {}
}
```

## Order Rules

1. `$translations` array (if translatable) comes first
2. Required properties without defaults next
3. Optional properties with defaults last
4. File-upload (`?UploadedFile`) properties last
5. No tenant column — administration has no tenant scope
