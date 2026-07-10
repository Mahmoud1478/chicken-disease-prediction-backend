# Livewire Form Generation Guide

Two pieces: a **Form object** (`App\Livewire\Forms\[Namespace]\[Module]Form` extending `Livewire\Form` — `Administration` or `Dashboard`) holding state, rules, and `toDto()`; and the **form SFC** (`⚡form.blade.php`) holding `mount()`, `save()`, and the markup. This guide shows the **administration** guard; for the company-scoped **dashboard** guard (guard `admin`, `companyId` threading, `HasPageMetadata`, `isSuccessful()`), see [patterns.md](patterns.md) §8.

## Source & Destination (from config.json)

| Config Key | Description |
|------------|-------------|
| `stubs.web.form` | Form object source stub |
| `output_paths.web.form` | `app/Livewire/Forms/Administration/[Module]Form.php` |
| `stubs.web.views.form` | Form SFC source stub |
| `output_paths.web.views` + `⚡form.blade.php` | Form SFC destination |

**Read paths from config.json - never hardcode. No tenant scope for administration.**

---

## Form Object (`[Module]Form.php`)

```php
<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Administration;

use App\DataObjects\Country\CountryData;
use Illuminate\Validation\Rule;
use Livewire\Form;

class CountryForm extends Form
{
    public ?int $id = null;

    public array $translation = [
        'en' => ['name' => ''],
        'ar' => ['name' => ''],
    ];

    public string $code = '';
    public bool $active = true;

    public function rules(): array
    {
        return [
            'translation.en.name' => ['required', 'string', 'max:255'],
            'translation.ar.name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'size:2', Rule::unique('countries', 'code')->ignore($this->id)],
            'active' => ['boolean'],
        ];
    }

    public function toDto(?\Illuminate\Http\UploadedFile $flag = null): CountryData
    {
        return CountryData::from([
            'translations' => $this->translation,
            'code' => $this->code,
            'active' => $this->active,
            'flag' => $flag,
        ]);
    }
}
```

- `public ?int $id = null;` is always present (used for `Rule::unique(...)->ignore($this->id)` and to distinguish create vs edit).
- Translatable fields live in a `translation` array keyed by locale; `toDto()` maps it to the `translations` key.
- `rules()` is `public`. Use `Rule::unique(...)->ignore($this->id)` (or `->where(...)` for scoped uniqueness like translations).
- `toDto()` returns `[Module]Data::from([...])`. File uploads come in as a method argument, NOT a form property.

## Property Type Mapping

| field_type | PHP Type | Default |
|---|---|---|
| `text` | `string` | `''` |
| `number` (int) | `int` | `0` |
| `number` (float) | `float` | `0` |
| `boolean` | `bool` | `true`/`false` |
| `date` | `string` | `''` |
| `enum` | `string` (the value) | a valid value, e.g. `'active'` |
| `password` | `string` + `string $..._confirmation` | `''` |
| `relationship` (single) | `array` (`['id'=>'','label'=>'']`, rule on `field.id`) | `[]` |
| `relationship` (many) | `array` (`[id => true]` map) | `['empty' => false]` |
| `file` | `?UploadedFile` | `null` |
| `json` | `array` | `[]` |
| `translatable` | via `translation` array | per locale |

## File Uploads

The `WithFileUploads` trait and the `?UploadedFile` property live on the **SFC component**, not the Form object. The Form object only receives the file as a `toDto()` argument.

---

## Form SFC (`⚡form.blade.php`)

```php
<?php

use App\Actions\Countries\CreateCountryAction;
use App\Actions\Countries\UpdateCountryAction;
use App\Livewire\Forms\Administration\CountryForm;
use App\Models\Country;
use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts::administration.auth-layout')]
#[Title('Countries')]
class extends Component {
  use InteractWithNotifications;
  use WithFileUploads;

  public ?Country $row = null;
  public CountryForm $form;
  public ?\Illuminate\Http\UploadedFile $flag = null;

  public function mount(): void
  {
    $this->form->id = $this->row?->id;
    if ($this->row) {
      $this->form->code = $this->row->code;
      $this->form->active = $this->row->active;
      $this->form->translation['en']['name'] = $this->row->translate('en')->name;
      $this->form->translation['ar']['name'] = $this->row->translate('ar')->name;
    }
  }

  public function save(CreateCountryAction $create, UpdateCountryAction $update): void
  {
    $this->authorize($this->row ? 'countries_update' : 'countries_create');

    $this->form->validate();
    $this->validate([
      'flag' => [\Illuminate\Validation\Rule::when($this->row, 'nullable', 'required'), 'image', 'max:1024'],
    ]);
    $dto = $this->form->toDto($this->flag);
    try {
      $result = $this->row ? $update->execute($this->row, $dto) : $create->execute($dto);
      if ($result->hasErrors()) {
        $this->alertError($result->errors[0]);
        return;
      }
      $this->redirectWithSuccess(route('administration.countries.index'), trans('messages.saved_successfully'));
    } catch (Throwable $throwable) {
      report($throwable);
      $this->alertError('messages.something_went_wrong');
    }
  }
};
```

Key points (all match the administration module):

1. **mount()** sets `$this->form->id` then copies each editable column / translation from `$this->row` when editing. Do NOT use `$this->form->fill($row->toArray())` — copy fields explicitly so translations and casts map correctly.
2. **Actions are injected** as `save()` parameters; the container resolves them. Call `->execute(...)`.
3. **Authorize first** with `$this->authorize('[permissionKey]_update'|'[permissionKey]_create')`.
4. **Validate** the form (`$this->form->validate()`); validate file uploads separately on the component.
5. **Check `$result->hasErrors()`**, surface `$result->errors[0]` via `alertError()`.
6. **Finish** with `redirectWithSuccess(route('administration.[modules].index'), trans('messages.saved_successfully'))`.
7. Notification helpers (`alertError`, `alertSuccess`, `redirectWithSuccess`) come from `InteractWithNotifications`.

See [views-guide.md](views-guide.md) for the field markup rendered below the component block.
