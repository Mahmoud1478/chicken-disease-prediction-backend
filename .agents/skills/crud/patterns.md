# Administration CRUD Pattern Catalog

Derived from every administration module (`countries`, `roles`, `employees`, `payment-cycles`, `packages`, `modules`, `push-notifications`). Use this to scaffold **any** model the way administration already does it — not just the country example. Match the archetype of each field/relationship, then assemble the component from the recipes below.

---

## 0. Reading the model (this app's conventions)

Administration models declare metadata with **PHP attributes and a `casts()` method**, not the classic properties:

```php
#[Fillable(['code', 'currency_code', 'flag', 'active', 'is_default'])]   // fillable
#[Hidden(['password', 'remember_token'])]                                // hidden — never list in tables
class Country extends Model
{
    use Translatable;                                       // => is_translatable
    protected array $translatedAttributes = ['name'];       // translatable fields (NOT in casts)

    protected function casts(): array
    {
        return ['active' => 'boolean', 'is_default' => 'boolean'];
    }

    protected function flagUrl(): Attribute { /* Storage url */ }   // *Url accessor => `flag` is a file
}
```

- **Fillable** comes from `#[Fillable([...])]` (fallback: `$fillable`).
- **Casts** come from `casts(): array` (fallback: `$casts`). Map each via the cast→archetype→type table in `SKILL.md` Phase 0.6.
- **Translatable** fields are the `$translatedAttributes` members — never appear in `casts`.
- **File** fields are fillable path columns with no cast but a `{field}Url` `Attribute` accessor (`flagUrl`, `imageUrl`) + `Storage` usage.
- **Enum** casts (`'status' => AdminStatusEnum::class`) → typed `string` (the value) in DataObject/Form, validated `in:`.
- **Hidden** fields (password, tokens) are excluded from tables; `password` (cast `'hashed'`) uses the password archetype.

## 1. Field Archetypes

For every fillable field, pick the matching row. Each gives the DataObject property, the Form property + rule, the `mount()` hydration, the form-view input, and any action handling.

### text / string

- **Data:** `public string $name`
- **Form prop:** `public string $name = '';`
- **Rule:** `'name' => ['required', 'string', 'max:255']`
- **Unique variant:** `Rule::unique('[table]', 'name')->ignore($this->id)` (e.g. employee email/phone)
- **mount:** covered by `$this->form->fill($this->row?->toArray() ?? [])`
- **View:** `<input type="text" wire:model="form.name" class="form-control form-control-solid">`

### number (int / decimal)

- **Data:** `public int $value` / `public float $price`
- **Form prop:** `public int $value = 1;`
- **Rule:** `'value' => ['required', 'integer', 'min:1']` / `['required', 'numeric', 'min:0']`
- **View:** `<input type="number" wire:model="form.value" ...>`; render as `number_format($row->price, 2)` for decimals in the table.

### boolean

- **Data:** `public bool $active = true`
- **Form prop:** `public bool $active = true;`
- **Rule:** `'active' => ['boolean']`
- **View (form):** Bootstrap switch bound to `wire:model="form.active"` with an active/inactive label.
- **View (table):** switch with `wire:click="toggleActive('{{ $row->id }}')"` `@checked($row->active)` wrapped in `@can('[permissionKey]_update')`, else a status badge. Add a matching `toggle...()` method (see recipe 4).

### enum / fixed select

- **Data:** `public string $unit` (or the backing enum type)
- **Form prop:** `public string $unit = 'day';`
- **Rule:** `'unit' => ['required', 'string', 'in:day,week,month,year']`
- **View:** `<select wire:model="form.unit">` with options; in the table render `$row->unit->label()` for enum casts.

### translatable

- **Data:** array first, with PHPDoc shape:
  ```php
  /** @param  array<string, array{name: string}>  $translations */
  public array $translations,
  ```
- **Form prop:** `public array $translation = ['en' => ['name' => ''], 'ar' => ['name' => '']];`
- **Rule (per locale, unique on the translations table, scoped by the parent FK):**
  ```php
  'translation.en.name' => ['required', 'string', 'max:255', Rule::unique('[snake_module]_translations', 'name')
      ->where('locale', 'en')
      ->when($this->id, function ($q): void {
          $q->whereNot('[snake_module]_id', $this->id);
      })],
  // repeat for 'ar'
  ```
- **mount:** explicit copy per locale — `$this->form->translation['en']['name'] = $this->row->translate('en')->name;`
- **toDto:** `'translations' => $this->translation`
- **View:** `@foreach(LaravelLocalization::getSupportedLanguagesKeys() as $lang)` loop binding `wire:model="form.translation.{{$lang}}.name"`.
- **Action:** `$row->fill($data->translations);` then assign the rest.
- **rows() search — two real styles:**
  - **`withTranslation` style** (countries): `->withTranslation()->when($this->search, fn ($q) => $q->whereTranslationLike('name', $v))`. Simplest; no SQL sort by name.
  - **`leftJoin` style** (payment-cycles, packages — preferred when sorting/searching the translated column in SQL): `->select('[snake_modules].*', '[snake_modules]_translations.name')->leftJoin('[snake_modules]_translations', fn ($join) => $join->on(...)->where('locale', app()->getLocale())->when($this->search, ...))->latest()`.

### single relationship (belongsTo, select component)

Pattern from `employees` → role. Bound through an app-select Livewire component that stores `['id' => ..., 'label' => ...]`.

- **Data:** `public int $roleId`
- **Form prop:** `public array $role = [];`
- **Rule:** `'role.id' => ['required', 'exists:roles,id']`
- **mount:** seed a default then load current — `$this->form->role = ['id' => '', 'label' => trans('dashboard.choose')];` then if editing set `['id' => $r->id, 'label' => $r->name]`.
- **toDto:** `'roleId' => (int) $this->role['id']`
- **View:** existing select component, e.g. `<livewire:components.app-selects.administration-role-select wire:model="form.role"/>`, error on `form.role.id`. (If no select component exists, fall back to a `<select wire:model="form.relation_id">` fed by a `#[Computed]` returning `Related::pluck('name', 'id')`.)
- **Action:** `$row->save(); $row->syncRoles([$data->roleId]);` (or `$row->relation()->associate($data->relationId)` before save for a plain FK).

### many relationship (checkbox matrix)

Pattern from `roles` → permissions.

- **Data:** `/** @param int[] $permissions */ public array $permissions`
- **Form prop:** `public array $permissions = ['empty' => false];`
- **mount:** `$this->form->permissions = $this->row->permissions()->pluck('id')->mapWithKeys(fn ($id): array => [$id => true])->toArray();`
- **toDto:** `'permissions' => array_keys(array_filter($this->permissions))`
- **#[Computed] options:** `Permission::where('guard_name', $this->form->guard_name)->get()->groupBy('group');`
- **View:** grouped switches driven by an Alpine `togglePermission(id)` / `hasPermission(id)` block entangled to `form.permissions`.
- **Action:** `$row = Model::create($data->toArray()); $row->syncPermissions($data->permissions);`

### password

Pattern from `employees`.

- **Data:** `public ?string $password`
- **Form prop:** `public string $password = ''; public string $password_confirmation = '';`
- **Rule:** `'password' => [Rule::when((bool) $this->id, 'nullable', 'required'), 'string', 'min:8', 'confirmed:password_confirmation']`
- **toDto:** `'password' => $this->password ?: null`
- **View:** two `type="password"` inputs (`form.password`, `form.password_confirmation`).
- **Action:** `$row->fill($data->toArray());` — let the model `hashed` cast handle hashing; skip when `password` is null on update.

### file / image upload

Patterns: `employees` keeps the file on the **Form object**; `countries` keeps it on the **component**. Prefer the Form-object style.

- **Data:** `public ?UploadedFile $image = null` (last argument)
- **Form prop:** `public ?UploadedFile $file = null;`
- **Rule:** `'file' => ['nullable', 'image', 'max:1024']` (or `Rule::when($this->row, 'nullable', 'required')` when the file is mandatory on create)
- **Component:** `use WithFileUploads;`
- **toDto:** `'image' => $this->file`
- **View:** Metronic `image-input` block bound to `wire:model="form.file"` with `temporaryUrl()` / existing-`image_url` preview.
- **Action (create):** `if ($data->image instanceof UploadedFile) { $row->image = $data->image->store('[modules]', 'public'); }`
- **Action (update):** delete the old file first — `if ($row->image) { Storage::disk('public')->delete($row->image); }` then store.

### price matrix / nested editable grid (NOT auto-scaffolded)

`packages` and `modules` build a `pricesArray` keyed by country→cycle via a `loadCountryPrices()` method, validate nested rules (`pricesArray.*.cycles.*.value`), and flatten in `toDto()`. This is bespoke — **do not generate it from a flag**. If the model has such a relation, scaffold the simple fields and leave a TODO noting the matrix must be wired by hand following `PackageForm`.

---

## 2. `mount()` recipe

```php
public function mount(): void
{
    $this->form->id = $this->row?->id;
    $this->form->fill($this->row?->toArray() ?? []);   // non-translatable scalar fields
    // translatable: copy each locale explicitly instead of relying on fill()
    // single relationship: seed default + load current selection
    // many relationship: pluck ids -> [id => true] map
}
```

- Use `fill()` for plain scalar columns (Role, Employee).
- For translatable fields, set `$this->form->translation[$locale][$attr]` explicitly (Country, PaymentCycle) — `fill()` won't reach nested translations.
- Always set `$this->form->id` so unique rules can ignore the current row.

---

## 3. `save()` recipe (form component)

Identical across modules — only the action classes, permission key, and redirect route change:

```php
public function save(Create[Module]Action $create, Update[Module]Action $update): void
{
    $this->authorize($this->row ? '[permissionKey]_update' : '[permissionKey]_create');

    $this->form->validate();
    // file uploads validated separately on the component if the property lives there
    $dto = $this->form->toDto();
    try {
        $result = $this->row ? $update->execute($this->row, $dto) : $create->execute($dto);
        if ($result->hasErrors()) {
            $this->alertError($result->errors[0]);
            return;
        }
        $this->redirectWithSuccess(route('administration.[modules].index'), trans('messages.saved_successfully'));
    } catch (Throwable $throwable) {
        report($throwable);
        $this->alertError('messages.something_went_wrong');
    }
}
```

`#[Computed]` providers for relationship selects/options sit alongside `save()` (e.g. `roles()`, `permissions()`).

---

## 4. Index recipe (`⚡index.blade.php` component)

```php
class extends \App\Livewire\BaseTableComponent {

    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        return [Module]::query()
            // ->withTranslation()  (translatable)
            // ->with([...])        (relationships shown)
            ->when($this->search, function ($q) {
                $q->where(function (Builder $q) {
                    $v = "%{$this->search}%";
                    // ->whereTranslationLike('name', $v) / ->orWhere('col', 'like', $v)
                });
            })
            ->latest('[snake_modules].id')
            ->paginate($this->perPage);
    }

    // one per boolean column — see the toggle recipe below
    #[Renderless]
    public function toggleActive([Module] $row, \App\Actions\[Modules]\Toggle[Module]ActiveAction $action): void
    {
        $this->authorize('[permissionKey]_update');
        abort_if($row->company_id !== auth('admin')->user()?->company_id, 403);   // dashboard guard only

        try {
            $result = $action->execute($row);
            if ($result->hasErrors()) {
                $this->alertError($result->errors[0]);

                return;
            }
            $this->alertSuccess(trans('messages.saved_successfully'));
        } catch (\Throwable $throwable) {
            report($throwable);
            $this->alertError(trans('messages.something_went_wrong'));
        }
    }

    public function destroy([Module] $row, \App\Actions\[Modules]\Delete[Module]Action $action): void
    {
        $this->authorize('[permissionKey]_delete');
        abort_if($row->company_id !== auth('admin')->user()?->company_id, 403);   // dashboard guard only
        // execute -> hasErrors -> alertSuccess
    }
};
```

Search-vs-not, `withTranslation`, the toggle methods, and which columns render are the only per-module differences. Everything else (search box, empty state, `x-table-actions` dropdown, perPage footer, pagination) is fixed — see `⚡table.blade.stub`.

### Boolean toggle recipe (`#[Renderless]` + try/catch + authorize)

Every boolean column gets a `toggle[Field]()` method built from four parts (real `currencies` module):

1. **`#[Renderless]`** (import `Livewire\Attributes\Renderless`) — the `<input type="checkbox">` already flipped client-side, so skip the server re-render for an optimistic update. Do **not** `unset($this->rows)` — that would force the re-render you just avoided. The toggle action persists; the row reflects on the next natural render.
2. **`authorize('[permissionKey]_update')`** — same gate as edit.
3. **Tenant guard (`dashboard` only):** `abort_if($row->company_id !== auth('admin')->user()?->company_id, 403);` — defense-in-depth behind the `BelongsToCompany` global scope (the bound model is already company-scoped, so this is belt-and-suspenders; omit it under `administration`, which has no tenant column).
4. **`try/catch`** around `$action->execute($row)`: on `hasErrors()` surface `$result->errors[0]` via `alertError()` and `return`; on success `alertSuccess('messages.saved_successfully')`; on `Throwable` `report($throwable)` + `alertError('messages.something_went_wrong')`. **Fully-qualify `\Throwable`** in the SFC `catch` — a `use Throwable;` import fails to compile in the Livewire SFC ("use statement with non-compound name 'Throwable' has no effect").

Apply the same `authorize` + tenant `abort_if` + (optional) `try/catch` shape to `destroy()`. `dashboard` modules check `isSuccessful()`; `administration` modules check `hasErrors()` — match the guard.

**`@island` lazy loading is the stub default** (matches payment-cycles/packages) — strip it to a plain `@foreach` only for a deliberately lean table (countries style). **Filter dropdown** for boolean/enum/relationship columns is still opt-in — add when warranted (`packages`/`modules`). See `views-guide.md` → "Optional table enhancements". `filters` and `resetFilters()` already exist on `BaseTableComponent`.

### Index layout variants

Not every index is a paginated table. Two shapes exist:

1. **Standard table** (DEFAULT — countries, payment-cycles, employees, packages): extends `BaseTableComponent`, `#[Computed] rows(): LengthAwarePaginator`, search box, perPage footer, `x-table-actions`. This is what `⚡table.blade.stub` produces.
2. **Card grid** (bespoke — `roles`): extends plain `Component` (NOT `BaseTableComponent`), a `#[Computed]` returning a full `Collection` (no pagination/search), rows rendered as `col-md-6 col-xl-4` cards inside `@island(name: '[modules]-list', lazy: true)` with a card-shaped `@placeholder`, per-card kebab dropdown for edit/delete. Use when the entity is a small fixed set better shown as cards (roles, with a `users_count` badge).

Default to the table. Only emit a card grid when the user asks for it or the set is inherently small/visual — and treat it as bespoke (the stub does not generate it).

---

## 5. Action recipes

**Simple + relationship sync (Role):**
```php
$role = Role::create($data->toArray());
$role->syncPermissions($data->permissions);
return new ActionResult(data: $role);
```

**fill + file + relationship (Employee):**
```php
$employee = new Employee;
$employee->fill($data->toArray());
if ($data->image instanceof UploadedFile) {
    $employee->image = $data->image->store('admins', 'public');
}
$employee->save();
$employee->syncRoles([$data->roleId]);
return new ActionResult(data: $employee);
```

**translatable + assigns + file + dedupe (Country):**
```php
$country = new Country;
$country->fill($data->translations);
$country->code = $data->code;
// ... assign remaining columns
if ($data->flag instanceof UploadedFile) {
    $country->flag = $data->flag->store('countries', 'public');
}
$country->save();
return new ActionResult(data: $country);
```

Update mirrors create but receives `($row, $data)`, replaces uploaded files (`Storage::disk('public')->delete(...)`), and re-runs syncs.

---

## 6. Action-set variations (`--only`)

Not every module is full CRUD. Match the model's intent and pass `--only`:

| Module | Actions | Permissions seeded | Notes |
|--------|---------|--------------------|-------|
| countries, roles, employees, packages | index, create, edit, delete | create, show, update, delete | full CRUD |
| modules | index, edit | show, update | edit-only — no create/delete routes or permissions |
| push-notifications | index, create | (custom: `notifications` → `push`) | create-only — no edit/delete |

So: generate routes, sidebar `@can`, permission seeder entries, and view actions **only** for the requested operations. An edit-only module has no "new" top button and no create route; a create-only module has no edit/delete row actions.

**Pruning the table stub for `--only`** (the stub ships full CRUD; strip per the guide comments in `⚡table.blade.stub`):
- `create` absent → delete the `topButtons` slot.
- `delete` absent → delete the `destroy()` method and the delete row block (`@canany([...update, ...delete])` then collapses to `@can('[permissionKey]_update')`).

**Runtime-safety note:** even if you forget to prune, the `@can`/`@canany` gates + missing permissions mean the create button and delete action stay hidden and `destroy()` is unreachable (no route) — the crud still works. Prune only for an **exact** lean file like `modules`.

**Create-only is NOT runtime-safe — you MUST prune the form.** Unlike the gated table bits, the form SFC's `Update[Module]Action` import + `save(..., $update)` param are a hard compile dependency. If `edit`/`update` is not requested, the Update action class is never generated, so the unpruned form **fatals**. For create-only: drop the `Update` import, drop `?[Module] $row`, make `save(Create[Module]Action $create)` call `$create->execute($dto)` directly, authorize `'[permissionKey]_create'`, and finish with `$this->form->reset()` + redirect (see `push-notifications`). The stub carries `// guide:` markers on exactly these lines.

**`push-notifications` is bespoke, not a clean scaffold target.** It has **no `PushNotification` model** — it's a feature over `ScheduledDispatch` + a handler service, the form maps to `ScheduledDispatchData`, its permission is the custom `notifications_push` (group `notifications`, verb `push` — NOT `pushNotifications_*`), and the index row action is `cancel(id)` (a status update), not `destroy`. When the resource name has no matching model, or it is service-backed, **do not auto-scaffold** — build it by hand. Use it only as the reference for the create-only *form shape*.

**Read-only / derived fields:** a field whose value is fixed by an enum and not user-edited (e.g. `Module.name`, cast `ModuleEnum::class`, "derived and read-only") is **display-only** — render `$row->name->label()` in the table, and do NOT generate an editable select or a Form property/rule for it. Only `active` + the price matrix are editable on `modules`.

---

## 7. Naming recap

| Token | Rule | Examples |
|-------|------|----------|
| `[Module]` | PascalCase singular | `Country`, `PaymentCycle`, `Employee` |
| `[Modules]` | PascalCase plural (Actions namespace) | `Countries`, `PaymentCycles` |
| `[modules]` | kebab plural (view dir, route prefix, component) | `countries`, `payment-cycles` |
| `[permissionKey]` | `lcfirst([Modules])` (permission group, `@lang` key) | `countries`, `paymentCycles` |
| `[snake_module]` / `[snake_modules]` | snake singular/plural (tables, translation FK) | `payment_cycle` / `payment_cycles` |
| DataObject namespace | singular `App\DataObjects\[Module]` | `App\DataObjects\PaymentCycle` |
| Form namespace | `App\Livewire\Forms\[Namespace]` (guard) | `Administration` / `Dashboard` |
| `[Namespace]` / `[component_namespace]` | guard's PascalCase / lowercase | `Administration`/`administration`, `Dashboard`/`dashboard` |

---

## 8. Company-scoped guard (`dashboard`)

The `dashboard` guard is the **company-scoped twin** of `administration`. Structure is the SAME administration SFC + Action + DataObject pattern; only the guard wiring and tenant handling differ. Reference module: **`dashboard/categories`** (`resources/views/dashboard/categories/⚡index.blade.php` + `⚡form.blade.php`, `App\Livewire\Forms\Dashboard\CategoryForm`, `App\DataObjects\Category\CategoryData`, `App\Actions\Categories\*`).

### Deltas vs administration

| aspect | administration | dashboard |
|---|---|---|
| auth guard | `employee` | `admin` |
| route file | `routes/administration.php` | `routes/web.php` (inside `['prefix'=>'dashboard','as'=>'dashboard.']`) |
| route middleware group | `auth:employee`, `logAs:employee` | `auth:admin`, `logAs:admin`, `subscription.active`, `team.context` |
| component namespace | `administration::[modules].index` | `dashboard::[modules].index` |
| view dir | `resources/views/administration/[modules]/` | `resources/views/dashboard/[modules]/` |
| layout | `layouts::administration.auth-layout` (`::`) | `layouts.dashboard.auth-layout` (`.` — plain blade path) |
| home route | `administration.home` | `dashboard.home` |
| Form namespace | `App\Livewire\Forms\Administration` | `App\Livewire\Forms\Dashboard` |
| permissions seeder | `AdministrationPermissionsSeeder` (guard `employee`, role `root`) | `PermissionsSeeder` (guard `admin`, role `owner`) |
| index base | extends `App\Livewire\BaseTableComponent` | **same** shared `App\Livewire\BaseTableComponent` (standard for both guards). Early cruds like `categories` predate it and inline `Component`+`WithPagination`+`search`/`perPage` — new ones use the shared base. |
| tenant | none | **`BelongsToCompany` trait** (see below) |

### Tenant handling — the trait does the scoping

`BelongsToCompany` adds a **global scope** (`where(company_id, auth('admin')->user()->company_id)`) and **auto-sets `company_id` on `creating`** — both keyed on `auth('admin')`. So:

- **Index `rows()` queries need NO manual `where('company_id', …)`** — the global scope filters automatically. Read it like any administration query.
- The reference cruds still **thread `companyId` explicitly** as belt-and-suspenders: DataObject has `public ?int $companyId = null;`, the Form's `toDto()` passes `'companyId' => auth('admin')->user()?->company_id`, and the action sets `if ($data->companyId !== null) { $model->company_id = $data->companyId; }`. Reproduce this for consistency, but know the trait already covers create.
- Never emit the old "manual tenant scope" `auth()->user()->company_id` filter in queries — that double-scopes; the trait owns it.

### New patterns first seen on `dashboard` (apply to either guard where relevant)

1. **`HasPageMetadata` form trait** — instead of static `<x-slot:breadcrumbs>`, the form component uses `use HasPageMetadata;` then in `mount()`: `$this->pageTitle = trans(...); $this->addBreadcrumb(label, route)->addBreadcrumb(...)->addBreadcrumb(current);` and the blade loops `@foreach($this->breadcrumbs as $crumb) <x-breadcrumb-item :route=... :routeParams=...> ... @if(!$loop->last) <x-breadcrumb-separator/> @endif @endforeach`. Dynamic breadcrumbs/title; use when titles vary (edit vs new). Static slots are still fine.
2. **`$result->isSuccessful()`** — dashboard checks success via `isSuccessful()` (positive form) rather than `hasErrors()`. Both exist on `ActionResult`; pick one consistently — dashboard convention is `isSuccessful()`, administration is `hasErrors()`.
3. **Excel export** — data-entry tables add a `<x-export-excel-btn wire:click.prevent="export()"/>` in the `card-toolbar` and an `export()` method that builds an `ExportedFile`, dispatches `new [Modules]Export($file)->store(...)->chain([new UpdateExportFile($file)])`, and `alertSuccess('messages.export_started')`. Generate only when an `App\Exports\[Modules]Export` exists / the user asks.
4. **Form `setRow()` + `translations` (plural) key + model-named bound property** — `CategoryForm` hydrates via a `setRow($model)` method (called from `mount()`) and stores translations under the `translations` key (administration uses `translation` + inline mount copy). The form SFC also names the bound model by **type** (`public ?Category $category`, `mount()` checks `$this->category`) rather than administration's generic `$row`. Either is acceptable; **match siblings in the target guard** (dashboard → `setRow` + `translations` + typed property; administration → `translation` + `$row`).
5. Search input uses `wire:model.live.debounce.400ms` and pagination `links('vendor.pagination.bootstrap-5')` on dashboard.

### Generating a dashboard crud

Same flow as administration with `--guard=dashboard`: resolve guard config → run the tenant check (it's a *company* model, expected here — proceed, no warning needed when `--guard=dashboard`) → classify fields → emit DataObject (+ `?int $companyId = null`), Form (`App\Livewire\Forms\Dashboard`, thread `companyId`), Actions (set `company_id` from DTO), SFC views under `resources/views/dashboard/[modules]/`, routes in the `web.php` dashboard group, permissions in `PermissionsSeeder` (guard `admin`), sidebar under `layouts/dashboard`.

### Dashboard substitution map (apply to the administration-literal stubs)

The stubs are written for `administration` (the default). For `--guard=dashboard`, copy the stub then apply:

| in stub (administration) | replace with (dashboard) |
|---|---|
| `layouts::administration.auth-layout` | `layouts.dashboard.auth-layout` |
| `administration::[modules]` (component ref) | `dashboard::[modules]` |
| `route('administration.…')` / `administration.home` | `route('dashboard.…')` / `dashboard.home` |
| `App\Livewire\Forms\Administration` | `App\Livewire\Forms\Dashboard` |
| `\App\Livewire\BaseTableComponent` (index) | **unchanged** — same shared base for both guards (no swap needed) |
| `$result->hasErrors()` (`if hasErrors → error/return`) | `$result->isSuccessful()` (`if isSuccessful → success/return`) — optional but the dashboard convention |
| (none) | DataObject gets `public ?int $companyId = null;`; Form `toDto()` adds `'companyId' => auth('admin')->user()?->company_id`; Action adds `if ($data->companyId !== null) { $model->company_id = $data->companyId; }` |
| permission gate `employee` | `admin` (seeder + nothing else — `@can`/`permission:` keys are guard-agnostic strings) |

Everything else (table markup, `x-table-actions`, `@island` default, breadcrumb slots, footer, field rendering, archetypes) is **identical** across both guards.
