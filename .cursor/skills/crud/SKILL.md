---
name: crud
description: Generate complete CRUD scaffolding for a Laravel model with Livewire views or API endpoints
argument-hint: [guard] [path/module] [--guard=administration|dashboard] [--translatable] [--only=index,create] [--mode=web,api] [--version=V1]
---

# CRUD Generator Skill

**Command:** `/crud [namespace] [path/module] [options]`

---

## IMPORTANT: Read Supporting Files First

Before generating any code, you MUST read all supporting files in this skill directory:

### Configuration
- **[config.json](config.json)** - Guards, stub paths, output paths, available actions

### Generation Guides
- **[patterns.md](patterns.md)** - Pattern catalog distilled from ALL administration modules (field archetypes, mount/save/index/action recipes, action-set variations). Read this FIRST to scaffold any model the way administration does.
- **[dto-guide.md](dto-guide.md)** - DTO structure, property types, translations
- **[actions-guide.md](actions-guide.md)** - Create/Update/Delete action patterns
- **[form-guide.md](form-guide.md)** - Livewire form properties, validation, toDto()
- **[views-guide.md](views-guide.md)** - Table columns, form fields, filters by type
- **[api-guide.md](api-guide.md)** - Resources, collections, controllers, requests

**Read these files to understand:**
1. How to map field types to PHP types and HTML inputs
2. Guard configurations (namespaces, routes, tenant scoping)
3. Stub file locations and output paths
4. Validation rules per field type
5. Translatable field handling

---

## Arguments & Options

Parse the command: `$ARGUMENTS`

### Required Arguments
- `$0` = `[guard]` - The guard: `administration` (default, global) or `dashboard` (company-scoped). Also accepted via `--guard=`.
- `$1` = `[InputPath]` - The module path (e.g., `countries`, `payment-cycles`)

### Optional Flags (parse from remaining arguments)
| Flag | Default | Description |
|------|---------|-------------|
| `--guard={guard}` | `$0` or `administration` | `administration` or `dashboard` |
| `--translatable` | false | Enable Spatie Translatable support |
| `--only={actions}` | all | Comma-separated list of actions to generate |
| `--mode={modes}` | web | Comma-separated generation modes: `web`, `api`, or `web,api` for both |
| `--version={v}` | V1 | API version (applies to API generation only, ignored if mode is `web` only) |

---

## Phase 0: Parse Input & Load Configuration

### 0.1 Read All Skill Files

**MUST READ these files before proceeding:**

```
Read: .claude/skills/crud/config.json
Read: .claude/skills/crud/patterns.md
Read: .claude/skills/crud/dto-guide.md
Read: .claude/skills/crud/actions-guide.md
Read: .claude/skills/crud/form-guide.md (if mode includes web)
Read: .claude/skills/crud/views-guide.md (if mode includes web)
Read: .claude/skills/crud/api-guide.md (if mode includes api)
```

From `config.json` extract:
- `guards.[guard]` - namespace, route file, layout, middleware, tenant scope
- `stubs.shared` - DTO and action stub paths (SOURCE for shared files)
- `stubs.web` - web-specific stub paths (SOURCE for web files, if mode includes web)
- `stubs.api` - api-specific stub paths (SOURCE for api files, if mode includes api)
- `output_paths.shared` - DTO and action destinations (DESTINATION for shared files)
- `output_paths.web` - web-specific destinations (DESTINATION for web files, if mode includes web)
- `output_paths.api` - api-specific destinations (DESTINATION for api files, if mode includes api)
- `actions.web` - available web actions (if mode includes web)
- `actions.api` - available api actions (if mode includes api)

**All file generation must use paths from config.json - never hardcode paths.**

### 0.2 Parse Command Arguments

```
INPUT:  /crud dashboard payment-cycles --translatable --only=index,create,edit
              ───────── ───────────── ─────────────── ────────────────────────
              $0=[guard]   $1=[InputPath]   [flags...]
```

| Variable | Rule | Example |
|---|---|---|
| `[namespace]` | $0 = guard, lowercase | `administration` / `dashboard` |
| `[Namespace]` | PascalCase of `[namespace]` | `Restaurant` |
| `[InputPath]` | $1, full path as-is | `payment-cycles` |
| `[modules]` | Last segment of `[InputPath]`, lowercase | `payment-cycles` |
| `[ParentPath]` | Everything before last segment, or empty | `` |
| `[Module]` | PascalCase singular of `[modules]` | `PaymentCycle` |
| `[Modules]` | PascalCase plural of `[modules]` | `PaymentCycles` |
| `[module]` | Lowercase singular of `[modules]` | `paymentcycle` |
| `[snake_module]` | snake_case singular | `payment_cycle` |
| `[snake_modules]` | snake_case plural | `payment_cycles` |
| `[kebab_modules]` | kebab-case plural | `payment-cycles` |
| `[permissionKey]` | camelCase plural (`lcfirst([Modules])`) - permission group + `@lang` key | `paymentCycles` |
| `[Data]` | `[Module]Data` - the Spatie laravel-data object class | `PaymentCycleData` |

**Component / view directory** uses `[modules]` (kebab plural). Routes and Livewire component references use `administration::[modules].index` and `administration::[modules].form`, which resolve to `resources/views/administration/[modules]/⚡index.blade.php` and `⚡form.blade.php`.

### 0.3 Resolve Guard Config

From the config.json, load the guard configuration. **Two guards exist:**
- **`administration`** (default) — global resources, guard `employee`, no tenant scope.
- **`dashboard`** (`--guard=dashboard`) — company-scoped resources, guard `admin`, tenant via `BelongsToCompany`. See [patterns.md](patterns.md) §8.

If `--guard` is omitted, use `administration`. Extract from the chosen guard: `[guard]`, `[Namespace]` (PascalCase, e.g. `Administration`/`Dashboard`), `[component_namespace]` (`administration`/`dashboard`), `[layout]`, `[sidebar_pattern]`, `[route_file]`, `[base_table_component]` (`App\Livewire\BaseTableComponent`, shared by both guards), `[home_route]`, `[auth_guard]` (`employee`/`admin`), `[route_middleware_group]`, `[tenant_scope]`, `[permissions_seeder]`.

**Token resolution** (drive paths from the guard, never hardcode `Administration`):
- Form → `app/Livewire/Forms/[Namespace]/[Module]Form.php`
- Views → `resources/views/[component_namespace]/[InputPath]/`
- Component ref → `[component_namespace]::[modules].index|form`
- Layout/home-route/permissions-seeder/sidebar → from guard config.

**Tenant scope:**
- `administration`: `tenant_scope.enabled = false` — skip every tenant step.
- `dashboard`: `tenant_scope.enabled = true`, handled by the `BelongsToCompany` trait (auto global-scope + auto `company_id` on create via `auth('admin')`). Do NOT emit manual `where('company_id', …)` in queries. DO thread `companyId` through the DataObject (`?int $companyId = null`), Form `toDto()` (`'companyId' => auth('admin')->user()?->company_id`), and Action (`if ($data->companyId !== null) { $model->company_id = $data->companyId; }`). See patterns.md §8.

Both guards share the standard index base `App\Livewire\BaseTableComponent`. `dashboard` differs in success check (`$result->isSuccessful()` vs `hasErrors()`), optional `HasPageMetadata` dynamic breadcrumbs, and optional Excel `export()` — all detailed in patterns.md §8. (Some early dashboard cruds, e.g. `categories`, predate the shared base and inline `Component`+`WithPagination`+`search`/`perPage`; new ones use `BaseTableComponent`.)

### 0.4 Determine Generation Mode

```
Parse --mode flag (default: "web")
modes = split --mode value by comma -> ["web"] or ["api"] or ["web", "api"]

generate_web = "web" in modes
generate_api = "api" in modes

IF generate_api:
    [Version] = --version value OR "V1"
```

**Mode combinations:**
- `--mode=web` (default) - Generate Livewire views and web routes only (`--version` ignored)
- `--mode=api` - Generate API resources, controllers, and routes only
- `--mode=web,api` or `--mode=api,web` - Generate both web and API (`--version` applies to API only)

### 0.5 Determine Actions to Generate

```
IF --only flag is present:
    actions = parse comma-separated values from --only
ELSE:
    IF generate_web AND generate_api:
        web_actions = all web actions from config.json (index, create, edit, delete)
        api_actions = all api actions from config.json (index, show, store, update, destroy)
    ELSE IF generate_web:
        web_actions = all web actions from config.json
    ELSE IF generate_api:
        api_actions = all api actions from config.json
```

**Note:** When using `--mode=web,api`, the `--only` flag applies to both modes. Actions are mapped appropriately (e.g., `create` for web, `store` for API).

### 0.6 Analyze the Model (MUST DO BEFORE ANY FILE GENERATION)

Read `app/Models/[Module].php` and extract. **This app declares fillable/hidden via PHP attributes, not properties** — look for both forms:

| Property | What to Look For |
|---|---|
| `fillable_fields` | The `#[Fillable([...])]` attribute (preferred in this app) OR a `$fillable` array |
| `hidden_fields` | The `#[Hidden([...])]` attribute OR `$hidden` (e.g. `password`, `remember_token`) — never render in tables |
| `casts` | The `casts(): array` method (preferred) OR `$casts` property |
| `is_translatable` | Model uses the `Astrotomic\Translatable\Translatable` trait (OR `--translatable` flag) |
| `translated_attributes` | The `protected array $translatedAttributes` values (if translatable) — these are NOT in `casts` |
| `relationships` | Relationship methods (`belongsTo`, `belongsToMany`, `hasMany`, `morphMany`, …) |
| `foreign_keys` | Fillable fields ending with `_id` that have a matching `belongsTo` |
| `enum_casts` | Cast values that are a `BackedEnum::class` (e.g. `'status' => AdminStatusEnum::class`) |
| `has_file_uploads` | A fillable path column (e.g. `flag`, `image`) that is **not** cast and has a `*Url` `Attribute` accessor (`flagUrl`, `imageUrl`) + `Storage` usage — files are never declared in `casts` |
| `guide_comments` | All `/*guide for ...*/` comment blocks |

### Cast → archetype → type map (from real administration models)

| Model cast | archetype | DataObject type | Form type / default |
|---|---|---|---|
| `'boolean'` | boolean | `bool` | `bool` (`true`/`false`) |
| `'integer'` | number | `int` | `int` (`0`/`1`) |
| `'decimal:N'` / `'float'` / `'double'` | number | `float` | `float`/`string` (`0`) |
| `'hashed'` | password | `?string` | `string` + `string $..._confirmation` |
| `BackedEnum::class` | enum | `string` (the value) | `string` (default = a valid value, e.g. `'active'`) |
| `'datetime'` / `'date'` / `'immutable_datetime'` | date | `string` | `string` |
| `'array'` / `'json'` / `AsCollection` | json | `array` | `array` (`[]`) |
| (no cast) `$translatedAttributes` member | translatable | `array $translations` | `array $translation` per locale |
| (no cast) path col + `*Url` accessor | file | `?UploadedFile` | `?UploadedFile` (component `WithFileUploads`) |
| (no cast) `*_id` + `belongsTo` | relationship-single | `int` | `array` (`['id'=>..,'label'=>..]`) |
| `belongsToMany` source | relationship-many | `int[]` | `array` (`[id => true]`) |
| (no cast) plain column | text | `string` | `string` (`''`) |

Enum-cast columns are typed `string` in the DataObject and Form (store the enum **value**, validate with `in:`), matching `EmployeeData::$status`. See [patterns.md](patterns.md) §1 for the full per-archetype recipe.

**Uncast columns — consult the DB schema.** Casts are often incomplete: e.g. `packages.upgrade_ordering` is an `int` column but is **not** in `casts()`. For any fillable field that is not translatable / file / relationship and has no cast entry, read its real SQL type with the `database-schema` tool (`filter` = table, `include_column_details: true`) and map:

| SQL type | archetype / type |
|---|---|
| `int` / `bigint` / `*int unsigned` | number → `int` |
| `decimal(…)` / `float` / `double` | number → `float` |
| `tinyint(1)` | boolean → `bool` |
| `date` / `datetime` / `timestamp` | date → `string` |
| `json` | json → `array` |
| `varchar` / `text` / `char` | text → `string` |

Column `default` and `nullable` from the schema also seed the Form property default and `nullable`/`required` rule. Do this BEFORE classifying (Phase 0.7) so columns like `upgrade_ordering` are typed `int`, not `string`.

### 0.6.1 Tenant-model guard check (WARN before generating)

**First: is this a `--guard=dashboard` run?** A `BelongsToCompany` model is the *expected* input for the `dashboard` guard — generate normally (the trait handles scoping, thread `companyId` per §8). The check below only fires for the `administration` guard.

The `administration` guard has **no tenant scope**. A *purely* tenant/company model (e.g. `Currency`, which is company-owned) scaffolded under `administration` would silently drop its company scoping and land in the wrong routes/sidebar/permissions. **If a company model is requested under `administration`, suggest `--guard=dashboard` instead.**

But the trait alone is **not decisive** — some shared models carry a tenant trait yet are legitimately administration-managed. **`Role` uses `App\Traits\BelongsToCompany` and is still a real administration module** (its rows are scoped by `guard_name = 'employee'` with a null `team_id`, not by company). So: **warn and ask, do not hard-abort.**

After reading the model, if any tenant signal is present —
- uses `App\Traits\BelongsToCompany` (or a `BelongsTo*Tenant`/company trait);
- has a `company_id` / `team_id` / tenant FK in fillable or schema;
- defines a `company()` / `team()` `belongsTo` —

then check for a counter-signal that it IS administration-managed:
- an existing `administration::[modules].*` route / view / sidebar entry for it;
- queries keyed on `guard_name = 'employee'` rather than `company_id`;
- the user explicitly asked for it under `administration`.

If a counter-signal holds, proceed (treat as global; never emit company scoping). Otherwise pause and ask:

> `[Module]` is tenant-scoped (`[trait/column]`) and has no existing administration routes. The `administration` guard has no tenant scope, so scaffolding here would skip its company scoping. Confirm you want it global under `administration`, or point me at the company/dashboard guard instead.

Only generate once the guard is confirmed.

### 0.7 Classify Each Fillable Field

For each field in `fillable_fields`, assign one archetype. Then look it up in [patterns.md](patterns.md) §1 for the exact DataObject prop, Form prop + rule, `mount()` hydration, view input, and action handling.

```
IF field is in translated_attributes:
    archetype = "translatable"
ELSE IF field is "password":
    archetype = "password"
ELSE IF cast is a file/image path OR model uses uploads for it:
    archetype = "file"
ELSE IF field ends with "_id" AND a belongsTo relationship exists:
    archetype = "relationship-single"
ELSE IF a belongsToMany / many relationship feeds it (e.g. permissions, roles):
    archetype = "relationship-many"
ELSE IF cast is a PHP Enum class OR the column is a fixed value set (in:...):
    archetype = "enum"
ELSE IF cast is "boolean" or "bool":
    archetype = "boolean"
ELSE IF cast is "date" or "datetime":
    archetype = "date"
ELSE IF cast is "decimal" / "float" / "integer" / "int":
    archetype = "number"
ELSE IF cast is "array" or "json":
    archetype = "json"
ELSE:
    archetype = "text"   (add unique rule if the column is unique)
```

**Also detect:**
- A **nested price/grid matrix** relation (like `packages`/`modules` `prices`): do NOT auto-scaffold it — scaffold the simple fields and leave a TODO (patterns.md §1, last row).
- The **action set**: full CRUD vs edit-only (e.g. `modules`) vs create-only (e.g. `push-notifications`). Pass the right `--only` and only emit routes/sidebar/permissions/view-actions for those operations (patterns.md §6).

---

## SHARED PHASES (Both Web and API modes)

### Phase 1: Generate DataObject (Shared)

**Only if create/store or edit/update in actions**

| Source (from config.json) | Destination (from config.json) |
|---|---|
| `stubs.shared.dto` | `output_paths.shared.dto` |

Generate a `[Module]Data` object (Spatie `laravel-data`) under `App\DataObjects\[Module]\` based on the Field Classification Map. See [dto-guide.md](dto-guide.md) for structure.

### Phase 2: Generate Actions (Shared)

Actions are **reusable across the entire system** - web, API, console, jobs.

| Action | Source (from config.json) | Destination (from config.json) |
|---|---|---|
| `create`/`store` | `stubs.shared.actions.create` | `output_paths.shared.actions.create` |
| `edit`/`update` | `stubs.shared.actions.update` | `output_paths.shared.actions.update` |
| `delete`/`destroy` | `stubs.shared.actions.delete` | `output_paths.shared.actions.delete` |

See [actions-guide.md](actions-guide.md) for detailed generation rules.

### Phase 2.1: Generate Action Unit Tests (Shared)

Generate unit tests for each action. **DO NOT run the tests.**

| Action | Destination (from config.json) |
|---|---|
| `create`/`store` | `output_paths.shared.tests.create` |
| `edit`/`update` | `output_paths.shared.tests.update` |
| `delete`/`destroy` | `output_paths.shared.tests.delete` |

See [actions-guide.md](actions-guide.md) for test templates.

---

## WEB MODE PHASES (when generate_web is true)

### Phase 3: Generate Livewire Form

**Only if "create" or "edit" in actions**

| Source (from config.json) | Destination (from config.json) |
|---|---|
| `stubs.web.form` | `output_paths.web.form` |

See [form-guide.md](form-guide.md) for property and method generation.

### Phase 4: Generate Views

**Based on actions list (sources from config.json `stubs.web.views`):**
- `index` -> Source: `stubs.web.views.table` -> Destination: `output_paths.web.views` + `⚡index.blade.php`
- `create` or `edit` -> Source: `stubs.web.views.form` -> Destination: `output_paths.web.views` + `⚡form.blade.php`

Both are Livewire v4 single-file components (SFC): the `<?php new ... class extends ... { } ?>` block sits at the top of the same `.blade.php` file, followed by the markup. The index component extends the **standard table base `App\Livewire\BaseTableComponent`** (shared by both guards — it provides `search`, `perPage`, `filters`, pagination reset, `WithPagination`, and `InteractWithNotifications`; never re-declare those). The form component extends `Livewire\Component` and uses `App\Traits\Livewire\InteractWithNotifications`.

See [views-guide.md](views-guide.md) for field rendering rules.

### Phase 5: Register Routes

Append the group **inside** the guard's `[route_middleware_group]` group in `[route_file]` (use the stub from `stubs.web.route`; component refs use `[component_namespace]::`). For `administration` → `routes/administration.php` under `['auth:employee','logAs:employee']`. For `dashboard` → the `['prefix'=>'dashboard','as'=>'dashboard.']` block in `routes/web.php` under `['auth:admin','logAs:admin','subscription.active','team.context']`. Each route is permission-gated via `permission:[permissionKey]_*`:

```php
// [Modules]
Route::group(['prefix' => '[modules]', 'as' => '[modules].'], static function (): void {
    // Only include routes for requested actions:
    Route::livewire('/', '[component_namespace]::[modules].index')->name('index')->middleware('permission:[permissionKey]_show');
    Route::livewire('create', '[component_namespace]::[modules].form')->name('create')->middleware('permission:[permissionKey]_create');
    Route::livewire('{row}/edit', '[component_namespace]::[modules].form')->name('edit')->middleware('permission:[permissionKey]_update');
});
```

### Phase 6: Add Sidebar Link

**Only if "index" in actions**

Use stub from `stubs.web.sidebar` in config.json. Append to the sidebar file found via glob pattern from `guards.[guard].sidebar_pattern` (administration → `layouts/administration/_sidebbar*`; dashboard → `layouts/dashboard/_sidebbar*`). Component/route refs use `[component_namespace]` / `[home_route]`.

### Phase 7: Add Permissions to Seeder

Add a new entry to the `$permissions` array in the guard's `[permissions_seeder]` (administration → `AdministrationPermissionsSeeder.php`, `guard_name => 'employee'`, role `root`; dashboard → `PermissionsSeeder.php`, `guard_name => 'admin'`, role `owner`). The key is `[permissionKey]`; the values are the requested actions mapped to permission verbs (`create`, `show`, `update`, `delete`).

```php
'[permissionKey]' => [
    'create',
    'show',
    'update',
    'delete',
],
```

### Phase 8: Add Translations

Scan generated files for `@lang('dashboard.XXX')` and add to locale files.

---

## API MODE PHASES (when generate_api is true)

**Note:** DTO and Actions are generated in shared phases above.

### Phase 3: Generate API Resource & Collection

| Source (from config.json) | Destination (from config.json) |
|---|---|
| `stubs.api.resource` | `output_paths.api.resource` |
| `stubs.api.collection` | `output_paths.api.collection` |

### Phase 4: Generate Form Requests

**Based on actions (sources from config.json `stubs.api.requests`):**
- `store` -> Source: `stubs.api.requests.store` -> Destination: `output_paths.api.requests` + `Store[Module]Request.php`
- `update` -> Source: `stubs.api.requests.update` -> Destination: `output_paths.api.requests` + `Update[Module]Request.php`

### Phase 6: Generate Controller

| Source (from config.json) | Destination (from config.json) |
|---|---|
| `stubs.api.controller` | `output_paths.api.controller` |

Only include methods for requested actions. Controller uses shared Actions.

### Phase 7: Register API Routes

Append to the API route file (use stub from `stubs.api.route` in config.json):

```php
// Full resource:
Route::apiResource('[kebab_modules]', [Module]Controller::class);

// Or partial:
Route::apiResource('[kebab_modules]', [Module]Controller::class)
    ->only(['index', 'show', 'store']);
```

---

## Phase 9: Format & Verify (All Modes)

1. Run `vendor/bin/pint --dirty` to format all changed files.
2. Verify no `[placeholder]` tokens remain in any file.
3. Display file manifest of all created/modified files.

---

## Critical Rules

1. **Execution order**: Follow phases sequentially. Never skip.
2. **No content loss**: Never omit stub content. Add code, never remove.
3. **Guide comments**: Execute `/*guide for ...*/` instructions, then delete them.
4. **Model is truth**: All types/casts/relationships come from reading the Model.
5. **Existing patterns**: Read sibling files before generating to match style.
6. **Tenant scoping**: Guard-dependent.
   - `administration`: no tenant scope — never add a tenant column/DTO prop/query filter. Run the Phase 0.6.1 guard check first: a `BelongsToCompany`/`company_id`/`team_id` model triggers a warning (not abort) — proceed if it has administration routes / `guard_name='employee'` queries (like `Role`), else suggest `--guard=dashboard`.
   - `dashboard`: tenant via the `BelongsToCompany` trait — do NOT write manual `where('company_id')` (the global scope handles it); DO thread `companyId` through the DataObject (`?int $companyId = null`), Form `toDto()` (`auth('admin')->user()?->company_id`), and Action (`if ($data->companyId !== null) …`). See patterns.md §8.
7. **Action + DataObject pattern** (matches the administration module exactly):
   - DataObjects are `final` classes under `App\DataObjects\[Module]\` named `[Module]Data`, extend `Spatie\LaravelData\Data`, use constructor property promotion, and are built via `[Module]Data::from([...])`.
   - Forms (`App\Livewire\Forms\[Namespace]\[Module]Form` extending `Livewire\Form`, e.g. `…\Administration\…` or `…\Dashboard\…`) expose `rules(): array` and `toDto(): [Module]Data`.
   - Actions are `final` classes under `App\Actions\[Modules]\` with the `Action` suffix, extend `App\Actions\Contracts\Action`, expose an `execute(...)` method (NOT `handle()`), run logic via `$this->run(function () use (...) { ... })`, and return `App\Actions\ActionResult` (`new ActionResult(data: $row)` / `new ActionResult` for delete).
   - Callers inject actions as method parameters and check `$result->hasErrors()`, reading the message via `$result->errors[0]` and the model via `$result->data`.
   - Components authorize with `$this->authorize('[permissionKey]_create|update|delete')`, surface errors with `alertError()`, and finish with `alertSuccess()` / `redirectWithSuccess(route('administration.[modules].index'), trans('messages.saved_successfully'))` from the `InteractWithNotifications` trait.
8. **Config-driven paths**: ALL stub sources and output destinations MUST be read from `config.json` (`stubs.*` and `output_paths.*`). Never hardcode file paths.
9. **Action filtering**: Only generate files for requested actions via `--only`.
10. **Mode handling**: When `--mode=web,api`, execute BOTH web and API phases. Shared phases (DTO, Actions) run once; mode-specific phases run for each included mode.

---

## Examples

```bash
# Full administration CRUD (default guard=administration, mode=web)
/crud administration countries

# Company-scoped (dashboard) CRUD — BelongsToCompany model, guard=admin
/crud dashboard categories --guard=dashboard

# Translatable model, specific actions
/crud administration payment-cycles --translatable --only=index,create,edit

# Edit-only module (no create/delete)
/crud administration modules --only=index,edit

# Dashboard create-only
/crud dashboard announcements --guard=dashboard --only=index,create

# API endpoints only with version
/crud administration orders --mode=api --version=V2

# Both web and API
/crud administration products --mode=web,api
```

---

## Skill File Structure

```
.claude/skills/crud/
├── SKILL.md              # This file - main workflow
├── config.json           # Guards, paths, actions configuration (SOURCE OF TRUTH)
├── patterns.md           # Pattern catalog from ALL administration modules (READ FIRST)
├── dto-guide.md          # DTO generation rules
├── actions-guide.md      # Action class patterns
├── form-guide.md         # Livewire form generation
├── views-guide.md        # Blade view templates
├── api-guide.md          # API resource/controller generation
└── stubs/                # All stub templates
    ├── [Module]Data.stub
    ├── [Module]Form.stub
    ├── route.stub
    ├── sidebar.stub
    ├── actions/[Modules]/
    │   ├── Create[Module]Action.stub
    │   ├── Update[Module]Action.stub
    │   └── Delete[Module]Action.stub
    ├── [modules]/
    │   ├── ⚡table.blade.stub
    │   └── ⚡form.blade.stub
    └── api/
        ├── [Module]Resource.stub
        ├── [Module]Collection.stub
        ├── [Module]Controller.stub
        ├── route.stub
        └── requests/
            ├── Store[Module]Request.stub
            └── Update[Module]Request.stub
```

### Stub & Output Paths (Defined in config.json)

All stub sources and output destinations are defined in `config.json`:

- `config.stubs.shared` - DTO and action stub paths
- `config.stubs.web` - Livewire form, views, route, sidebar stubs
- `config.stubs.api` - API resource, collection, controller, request stubs
- `config.output_paths.shared` - DTO and action destinations
- `config.output_paths.web` - Form and view destinations
- `config.output_paths.api` - API resource, controller, request destinations

**IMPORTANT:** Never hardcode stub or output paths. Always read them from config.json.
