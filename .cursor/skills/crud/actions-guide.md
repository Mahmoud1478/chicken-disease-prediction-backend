# Actions Generation Guide

Actions are **shared business logic** reusable across web, console, and queued jobs. They are NOT namespaced by guard.

All actions are `final`, extend `App\Actions\Contracts\Action`, expose an `execute(...)` method, run their logic through `$this->run(...)` (which applies the configured execution strategy, defaulting to a DB transaction), and return an `App\Actions\ActionResult<T>`.

## Source & Destination (from config.json)

| Action | Source (config key) | Destination (config key) |
|--------|---------------------|--------------------------|
| Create | `stubs.shared.actions.create` | `output_paths.shared.actions.create` |
| Update | `stubs.shared.actions.update` | `output_paths.shared.actions.update` |
| Delete | `stubs.shared.actions.delete` | `output_paths.shared.actions.delete` |

**Read paths from config.json - never hardcode.**

---

## Naming Convention

| Operation | Class Name | File |
|-----------|------------|------|
| Create | `Create[Module]Action` | `app/Actions/[Modules]/Create[Module]Action.php` |
| Update | `Update[Module]Action` | `app/Actions/[Modules]/Update[Module]Action.php` |
| Delete | `Delete[Module]Action` | `app/Actions/[Modules]/Delete[Module]Action.php` |

Examples: `CreateCountryAction`, `UpdateCountryAction`, `DeleteCountryAction`.

---

## Required Imports

```php
use App\Actions\ActionResult;
use App\Actions\Contracts\Action;
use App\DataObjects\[Module]\[Module]Data;   // not needed for Delete
use App\Models\[Module];
use Throwable;
```

The closure passed to `$this->run(...)` is a normal closure that captures the needed variables via `use (...)` (e.g. `function () use ($data): ActionResult { ... }`).

---

## Create[Module]Action.php

```php
<?php

declare(strict_types=1);

namespace App\Actions\Countries;

use App\Actions\ActionResult;
use App\Actions\Contracts\Action;
use App\DataObjects\Country\CountryData;
use App\Models\Country;
use Illuminate\Http\UploadedFile;
use Throwable;

final class CreateCountryAction extends Action
{
    /**
     * @return ActionResult<Country>
     *
     * @throws Throwable
     */
    public function execute(CountryData $data): ActionResult
    {
        return $this->run(function () use ($data): ActionResult {
            $country = new Country;
            $country->fill($data->translations);   // IF is_translatable
            $country->code = $data->code;
            $country->currency_code = $data->currency_code;
            $country->active = $data->active;

            if ($data->flag instanceof UploadedFile) {   // IF has_file_uploads
                $country->flag = $data->flag->store('countries', 'public');
            }

            $country->save();

            // IF guide comments mention relationship syncing:
            // $country->[relationship]()->sync($data->[relationship]);

            return new ActionResult(data: $country);
        });
    }
}
```

## Update[Module]Action.php

Same shape, but receives the model first: `execute([Module] $row, [Module]Data $data)`. Assign columns from `$data` onto `$row`, replace any old uploaded file (`Storage::disk('public')->delete($row->[field])`) before storing the new one, then `$row->save()`.

## Delete[Module]Action.php

```php
public function execute([Module] $row): ActionResult
{
    return $this->run(function () use ($row): ActionResult {
        // dependency guard: block the delete when dependents exist (real DeleteCategoryAction)
        if ($row->units()->exists()) {
            return new ActionResult(errors: [trans('messages.cannot_delete_category_units')]);
        }
        // cleanup stored files (Storage::disk('public')->delete(...)) if any

        $row->delete();

        return new ActionResult;
    });
}
```

**Dependency guard:** if the model has `hasMany`/`belongsToMany` dependents whose deletion should be blocked, return `new ActionResult(errors: [trans('messages.cannot_delete_…')])` *before* deleting (the caller surfaces `$result->errors[0]`). `ActionResult(errors: [...])` is the failure form; `isSuccessful()`/`hasErrors()` reflect it. Inspect the model's relations and add a guard per dependent that must not be orphaned. (`CascadesTranslationDeletes` already handles translation rows, so don't guard those.)

---

## Calling Actions

Actions are injected as method parameters (Livewire resolves them from the container) and the result is checked with `hasErrors()`:

```php
public function save(CreateCountryAction $create, UpdateCountryAction $update): void
{
    $result = $this->row ? $update->execute($this->row, $dto) : $create->execute($dto);

    if ($result->hasErrors()) {
        $this->alertError($result->errors[0]);
        return;
    }

    $model = $result->data;
}
```

`hasErrors()` is the canonical check (not `if ($result->errors)`). The model is read via `$result->data`.

---

## Guide Comments Processing

When you find `/*guide for ...*/` comments in the model or stub:

1. Read the instruction
2. Implement the logic in the appropriate action
3. Remove the comment from generated files

Common patterns:
- `/*guide for sync [relationship]*/` -> `->attach()` in create, `->sync()` in update
- `/*guide for file upload [field]*/` -> store the file before save, delete the old one on update

---

## Unit Tests Generation

Generate unit tests for each action under `tests/Unit/[Modules]/`. **DO NOT run them.**

| Action | Destination (config key) |
|--------|--------------------------|
| Create | `output_paths.shared.tests.create` |
| Update | `output_paths.shared.tests.update` |
| Delete | `output_paths.shared.tests.delete` |

### Example (Create)

```php
<?php

declare(strict_types=1);

use App\Actions\Countries\CreateCountryAction;
use App\Actions\ActionResult;
use App\DataObjects\Country\CountryData;
use App\Models\Country;

it('creates a country', function (): void {
    $data = CountryData::from([
        // required fields
    ]);

    $result = app(CreateCountryAction::class)->execute($data);

    expect($result)->toBeInstanceOf(ActionResult::class)
        ->and($result->hasErrors())->toBeFalse()
        ->and($result->data)->toBeInstanceOf(Country::class);

    $this->assertDatabaseHas('countries', [
        'id' => $result->data->id,
    ]);
});
```

Update/Delete tests follow the same shape (`->execute($row, $data)` / `->execute($row)`), using the model factory to build the row.

### Notes

- Use the model's factory to create test data
- Use `CountryData::from([...])` to build the payload
- Replace table name with the actual model table
- **DO NOT run tests after generation** - the user runs them when ready
