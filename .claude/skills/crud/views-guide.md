# Views Generation Guide

Both views are Livewire v4 single-file components (SFC): a `<?php new ... class extends ... { } ?>` block at the top of the `.blade.php`, followed by markup. They use the Metronic 8 / Bootstrap 5 layout `layouts::administration.auth-layout`. This guide shows the **administration** guard; for the **dashboard** guard swap layout → `layouts.dashboard.auth-layout`, component refs → `dashboard::`, index base → plain `Component`+`WithPagination`, and apply the [patterns.md](patterns.md) §8 substitution map.

## Source & Destination (from config.json)

| View | Source (config key) | Destination |
|------|---------------------|-------------|
| Index | `stubs.web.views.table` | `output_paths.web.views` + `⚡index.blade.php` |
| Form | `stubs.web.views.form` | `output_paths.web.views` + `⚡form.blade.php` |
| Route | `stubs.web.route` | inside the `auth:employee` group of `routes/administration.php` |
| Sidebar | `stubs.web.sidebar` | file matching `guards.administration.sidebar_pattern` |

**Read paths from config.json - never hardcode. No tenant scope for administration.**

---

## Index View (`⚡index.blade.php`)

### Component block

```php
<?php

use App\Models\Country;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Actions\Countries\DeleteCountryAction;

new #[Layout('layouts::administration.auth-layout')]
#[Title('Countries')]
class extends \App\Livewire\BaseTableComponent {

    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        return Country::query()
            ->withTranslation()                       // IF is_translatable
            ->when($this->search, function ($q): void {
                $q->where(function (Builder $q): void {
                    $v = "%{$this->search}%";
                    $q->whereTranslationLike('name', $v)  // translatable column
                      ->orWhere('code', 'like', $v);      // plain column
                });
            })
            ->latest('countries.id')
            ->paginate($this->perPage);
    }

    public function destroy(Country $row, DeleteCountryAction $action): void
    {
        $this->authorize('countries_delete');

        try {
            $result = $action->execute($row);
            if ($result->hasErrors()) {
                $this->alertError($result->errors[0]);
                return;
            }
            $this->alertSuccess(trans('messages.deleted_successfully'));
        } catch (Throwable $e) {
            report($e);
            $this->alertError('messages.something_went_wrong');
        }
    }
};
```

- **Extends `App\Livewire\BaseTableComponent`** (the standard table base, shared by both guards) — it already provides `search` (URL-bound), `perPage` (25), `filters`, pagination reset, and `InteractWithNotifications`. Do NOT re-declare those.
- `rows()` is a `#[Computed]` returning a `LengthAwarePaginator`; search uses `whereTranslationLike` for translatable columns and `orWhere('col', 'like', $v)` for plain ones.
- `destroy()` authorizes, calls `$action->execute($row)`, checks `hasErrors()`, then `alertSuccess()`. There is **no** select-all / `deleteSelected` / island machinery — keep it simple.
- Boolean columns get an extra `#[Renderless]` toggle method that authorizes (+ tenant `abort_if` on dashboard), calls a `Toggle...Action` inside `try/catch`, then `alertSuccess()` — no `unset($this->rows)` (the client already flipped the switch optimistically). Full recipe: patterns.md §4 "Boolean toggle recipe".

### Layout slots (inside the root element, after `?>`)

```blade
<x-slot:pageTitle>@lang('dashboard.countries')</x-slot:pageTitle>
<x-slot:breadcrumbs>
    <x-breadcrumb-item route="administration.home">@lang('dashboard.home')</x-breadcrumb-item>
    <x-breadcrumb-separator />
    <x-breadcrumb-item>@lang('dashboard.countries')</x-breadcrumb-item>
</x-slot:breadcrumbs>
<x-slot:topButtons>
    @can('countries_create')
        <a wire:navigate href="{{ route('administration.countries.create') }}" class="btn btn-primary">@lang('dashboard.new')</a>
    @endcan
</x-slot:topButtons>
```

Note the slot is `breadcrumbs` (plural) built from `<x-breadcrumb-item>` + `<x-breadcrumb-separator />` components — NOT an `:items` array.

### Search + table + footer

- Search: `<input wire:model.live.debounce.400="search" ...>`.
- One `<th>`/`<td>` per displayed column. **EXCLUDE** password, remember_token, large text/json. The actions `<th>`/`<td>` is wrapped in `@canany(['[permissionKey]_update', '[permissionKey]_delete'])`.
- Empty state row when `$this->rows->isEmpty()`.
- Footer: a `perPage` `<select wire:model.live="perPage">` (25/50/100) and `{{ $this->rows->withQueryString()->links() }}`.

### Body columns by field type

| field_type | Output |
|---|---|
| `text` / `translatable` | `<td>{{ $row->field }}</td>` |
| `number` (int) | `<td>{{ $row->field }}</td>` |
| `number` (decimal) | `<td>{{ number_format($row->field, 2) }}</td>` |
| `boolean` | toggle switch `wire:click="toggleField('{{ $row->id }}')"` `@checked($row->field)` (wrapped in `@can('[permissionKey]_update')`, else a status badge). The component method is `#[Renderless]` for an optimistic flip + `try/catch` + `authorize` + tenant `abort_if` — see patterns.md §4 "Boolean toggle recipe". |
| `date` | `<td>{{ $row->field?->format('Y-m-d') }}</td>` |
| `enum` | `<td>{{ $row->field->label() }}</td>` |
| `relationship` | `<td>{{ $row->relation->displayColumn }}</td>` |

### Per-row actions (`x-table-actions`)

```blade
@canany(['[permissionKey]_update', '[permissionKey]_delete'])
    <td class="text-end pe-4">
        <x-table-actions>
            @can('[permissionKey]_update')
                <div class="menu-item px-3">
                    <a href="{{route('administration.[modules].edit', $row->id)}}" class="menu-link px-3">
                        <i class="ki-duotone ki-pencil fs-6 me-2"><span class="path1"></span><span class="path2"></span></i>
                        @lang('dashboard.edit')
                    </a>
                </div>
            @endcan
            @can('[permissionKey]_delete')
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3"
                       wire:confirm-click="@lang('dashboard.are_you_sure') | destroy('{{$row->id}}')">
                        <i class="ki-duotone ki-trash fs-6 me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                        @lang('dashboard.delete')
                    </a>
                </div>
            @endcan
        </x-table-actions>
    </td>
@endcanany
```

Delete is confirmed inline with `wire:confirm-click="<message> | destroy('<id>')"`.

---

## Form View (`⚡form.blade.php`)

The component block is documented in [form-guide.md](form-guide.md). The markup:

### Layout slots

```blade
<x-slot:pageTitle>{{ $this->row ? trans('dashboard.edit') : trans('dashboard.new') }}</x-slot:pageTitle>
<x-slot:breadcrumbs>
    <x-breadcrumb-item route="administration.home">@lang('dashboard.home')</x-breadcrumb-item>
    <x-breadcrumb-separator />
    <x-breadcrumb-item route="administration.[modules].index">@lang('dashboard.[permissionKey]')</x-breadcrumb-item>
    <x-breadcrumb-separator />
    <x-breadcrumb-item>{{ $this->row ? trans('dashboard.edit') : trans('dashboard.new') }}</x-breadcrumb-item>
</x-slot:breadcrumbs>
```

### Card + footer

Wrap fields in a `<div class="card mb-5 mb-xl-10">` with a `general_information` card header and `<form class="form" enctype="multipart/form-data">`. The footer has a cancel link + submit button:

```blade
<div class="card-footer d-flex justify-content-end py-6 px-9">
    <a wire:navigate href="{{route('administration.[modules].index')}}"
       class="btn btn-light btn-active-light-primary me-2">@lang('dashboard.cancel')</a>
    <x-livewire-submit-btn wire:click="save"/>
</div>
```

`<x-livewire-submit-btn wire:click="save"/>` triggers the component `save()` (no `wire:submit` on the `<form>`).

### Field templates by type (rows use `form-control-lg form-control-solid`)

**translatable** (loop locales):
```blade
@foreach(LaravelLocalization::getSupportedLanguagesKeys() as $lang)
    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">@lang('dashboard.name_'.$lang)</label>
        <div class="col-lg-8 fv-row">
            <input type="text" wire:model="form.translation.{{$lang}}.name"
                   class="form-control form-control-lg form-control-solid" placeholder="@lang('dashboard.name_'.$lang)"/>
            @error('form.translation.'.$lang.'.name')
                <div class="fv-plugins-message-container"><div class="fv-help-block"><span role="alert" class="text-danger">{{ $message }}</span></div></div>
            @enderror
        </div>
    </div>
@endforeach
```

**text / number / date** — same row, swap `type` and `wire:model="form.[field]"`.

**boolean**:
```blade
<div class="row mb-6">
    <label class="col-lg-4 col-form-label fw-semibold fs-6">@lang('dashboard.[field]')</label>
    <div class="col-lg-8 fv-row d-flex align-items-center">
        <div class="form-check form-switch form-check-custom form-check-solid">
            <input class="form-check-input" type="checkbox" wire:model="form.[field]" id="[module]_[field]"/>
            <label class="form-check-label fw-semibold text-muted" for="[module]_[field]">
                {{ $this->form->[field] ? trans('dashboard.active') : trans('dashboard.inactive') }}
            </label>
        </div>
    </div>
</div>
```

**enum / relationship** — `<select class="form-select form-select-solid" wire:model="form.[field]">` with an empty default option then `@foreach` over a `#[Computed]` options method (`Enum::cases()`, or `RelatedModel::pluck('name', 'id')` / translation pluck for translatable relations).

**file upload** — Metronic `image-input` block bound to `wire:model="[field]"` (the component property, not `form.`), with `temporaryUrl()` / existing-url preview, validated on the component.

Every input is followed by the `@error('form.[field]')` block.

---

## Important Notes

1. **Slot is `breadcrumbs`** (plural), built from `<x-breadcrumb-item>` + `<x-breadcrumb-separator />`.
2. **Required label class** only on required fields.
3. **Permission keys** use `[permissionKey]` (camelCase plural) for `@can` / `@canany` and route middleware.
4. **No bulk select-all / mass-delete** — administration tables don't do row checkboxes + delete-selected. But two **optional** enhancements appear on some tables (see §Optional table enhancements): a **filter dropdown** (boolean/enum columns) and **`@island` lazy loading** (larger lists). The simple modules (countries, roles, employees) use neither; packages/modules use both.

## Optional table enhancements

Apply these only when the model warrants them — the baseline `⚡table.blade.stub` omits both.

### Filter dropdown (boolean / enum / relationship columns)

`packages` adds a `card-toolbar` dropdown (Alpine `openFilter`) with a `<select wire:model="filters.active">` (All / Active / Inactive), an active-filter count badge, and Reset/Apply buttons (`wire:click="resetFilters"` / `wire:click="$refresh"`). `filters` and `resetFilters()` already live on `BaseTableComponent`; the `rows()` query reads `$this->filters['active']`:

```php
->when(isset($this->filters['active']) && $this->filters['active'] !== '', function ($query): void {
    $query->where('packages.active', (bool) (int) $this->filters['active']);
})
```

Enum/relationship filters are the same with an options loop instead of yes/no.

### `@island` lazy loading (stub default)

`⚡table.blade.stub` now ships the island form by default: `<tbody>` rows are wrapped in `@island(name: '[snake_modules]-rows', lazy: true)` with an `@placeholder` skeleton (`kt-skeleton` rows), matching the common modules (`payment-cycles`, `packages`). Adjust the placeholder so it has one skeleton `<td>` per real column. Only strip the island back to a plain `@foreach` for a deliberately lean table (the `countries` style).

**Translatable search/sort:** these modules use the `leftJoin` style — `->select('[snake_modules].*', '[snake_modules]_translations.name')` + `leftJoin('[snake_modules]_translations', ...)` keyed on `app()->getLocale()`, searching `..._translations.name` — instead of `withTranslation()` + `whereTranslationLike` (countries style). Use leftJoin when you need to sort/search the translated column in SQL.
5. **Notifications**: `alertSuccess` / `alertError` / `redirectWithSuccess` from `InteractWithNotifications`.
