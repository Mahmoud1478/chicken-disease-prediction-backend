# API Generation Guide

## Source & Destination (from config.json)

| Component | Source (config key) | Destination (config key) |
|-----------|---------------------|--------------------------|
| Resource | `stubs.api.resource` | `output_paths.api.resource` |
| Collection | `stubs.api.collection` | `output_paths.api.collection` |
| Controller | `stubs.api.controller` | `output_paths.api.controller` |
| Store Request | `stubs.api.requests.store` | `output_paths.api.requests` + `Store[Module]Request.php` |
| Update Request | `stubs.api.requests.update` | `output_paths.api.requests` + `Update[Module]Request.php` |
| Route | `stubs.api.route` | Append to API route file |

**Read paths from config.json - never hardcode.**

---

## Tenant Scope

- **`administration` guard:** no tenant scope — generate plain queries.
- **`dashboard` guard:** tenant is handled by the `BelongsToCompany` trait (global scope + auto `company_id` on create, keyed on `auth('admin')`). Do **NOT** add manual `where('company_id', …)` to controller queries — the global scope already filters. Never expose `company_id` from the request; the trait sets it on create. (Same model-driven scoping the web cruds rely on — see patterns.md §8.)

---

## API Resource

```php
<?php

namespace App\Http\Resources\[Version];

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class [Module]Resource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // For each field in fillable (excluding tenant column):
            'field' => $this->field,

            // For relationships:
            'relation' => new RelatedResource($this->whenLoaded('relation')),

            // For enum fields:
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],

            // For translatable fields (if is_translatable):
            'name' => $this->name,  // Current locale
            'translations' => $this->when(
                $request->boolean('with_translations'),
                fn () => $this->translations->mapWithKeys(fn ($t) => [
                    $t->locale => [
                        'name' => $t->name,
                        'description' => $t->description,
                    ],
                ])
            ),

            // Standard timestamps:
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
```

## API Collection

```php
<?php

namespace App\Http\Resources\[Version];

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class [Module]Collection extends ResourceCollection
{
    public $collects = [Module]Resource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }

    public function paginationInformation($request, $paginated, $default): array
    {
        return [
            'meta' => [
                'current_page' => $paginated['current_page'],
                'last_page' => $paginated['last_page'],
                'per_page' => $paginated['per_page'],
                'total' => $paginated['total'],
            ],
            'links' => [
                'first' => $paginated['first_page_url'],
                'last' => $paginated['last_page_url'],
                'prev' => $paginated['prev_page_url'],
                'next' => $paginated['next_page_url'],
            ],
        ];
    }
}
```

---

## Form Requests

Form requests include `@OA\Schema` annotations to define the OpenAPI schemas referenced by the controller's Swagger documentation.

### Store[Module]Request.php

```php
<?php

namespace App\Http\Requests\Api\[Version]\[Modules];

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * @OA\Schema(
 *     schema="Store[Module]Request",
 *     type="object",
 *     required={"name", "category_id"},
 *     @OA\Property(property="name", type="string", minLength=3, maxLength=255, example="Sample Name", description="The name of the [module]"),
 *     @OA\Property(property="description", type="string", nullable=true, example="Optional description", description="Description"),
 *     @OA\Property(property="is_active", type="boolean", example=true, description="Whether the [module] is active"),
 *     @OA\Property(property="category_id", type="integer", example=1, description="Category ID"),
 *     @OA\Property(property="status", type="string", enum={"pending", "active", "completed"}, example="pending", description="Status")
 * )
 */
class Store[Module]Request extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Or add policy check
    }

    public function rules(): array
    {
        return [
            // For each required field:
            'field' => ['required', 'string', 'min:3', 'max:255'],

            // For optional fields:
            'is_active' => ['boolean'],

            // For relationships:
            'category_id' => ['required', 'exists:categories,id'],

            // For translatable (if is_translatable):
            'translations' => ['required', 'array'],
            'translations.*.name' => ['required', 'string', 'min:3', 'max:255'],
        ];
    }
}
```

### Update[Module]Request.php

```php
<?php

namespace App\Http\Requests\Api\[Version]\[Modules];

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * @OA\Schema(
 *     schema="Update[Module]Request",
 *     type="object",
 *     @OA\Property(property="name", type="string", minLength=3, maxLength=255, example="Updated Name", description="The name of the [module]"),
 *     @OA\Property(property="description", type="string", nullable=true, example="Updated description", description="Description"),
 *     @OA\Property(property="is_active", type="boolean", example=true, description="Whether the [module] is active"),
 *     @OA\Property(property="category_id", type="integer", example=1, description="Category ID"),
 *     @OA\Property(property="status", type="string", enum={"pending", "active", "completed"}, example="active", description="Status")
 * )
 */
class Update[Module]Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Same as store, but often 'sometimes' instead of 'required'
            'field' => ['sometimes', 'string', 'min:3', 'max:255'],
            'is_active' => ['boolean'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'translations' => ['sometimes', 'array'],
            'translations.*.name' => ['required_with:translations', 'string', 'min:3', 'max:255'],
        ];
    }
}
```

### OpenAPI Schema Property Types

| Field Type | OpenAPI Type | Additional Attributes |
|------------|--------------|----------------------|
| string | `type="string"` | `minLength`, `maxLength` |
| integer | `type="integer"` | `minimum`, `maximum` |
| boolean | `type="boolean"` | |
| enum | `type="string"` | `enum={"val1", "val2"}` |
| date | `type="string"` | `format="date"` |
| datetime | `type="string"` | `format="date-time"` |
| email | `type="string"` | `format="email"` |
| uuid | `type="string"` | `format="uuid"` |
| nullable | any | `nullable=true` |
| foreign key | `type="integer"` | description with relation |

---

## Controller

Uses `HasApiResponse` trait for consistent API responses, DB transactions with try-catch, and **OpenAPI/Swagger PHPDoc annotations** for API documentation.

### Swagger Annotations per Method

| Method | Annotation | Path |
|--------|-----------|------|
| `index` | `@OA\Get` | `/api/[version]/[kebab_modules]` |
| `store` | `@OA\Post` | `/api/[version]/[kebab_modules]` |
| `show` | `@OA\Get` | `/api/[version]/[kebab_modules]/{[module]}` |
| `update` | `@OA\Put` | `/api/[version]/[kebab_modules]/{[module]}` |
| `destroy` | `@OA\Delete` | `/api/[version]/[kebab_modules]/{[module]}` |

### Full Controller Example

```php
<?php

namespace App\Http\Controllers\Api\[Version];

use App\Actions\[Modules]\Create[Module]Action;
use App\Actions\[Modules]\Delete[Module]Action;
use App\Actions\[Modules]\Update[Module]Action;
use App\DataObjects\[Module]\[Module]Data;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\[Version]\[Modules]\Store[Module]Request;
use App\Http\Requests\Api\[Version]\[Modules]\Update[Module]Request;
use App\Http\Resources\[Version]\[Module]Collection;
use App\Http\Resources\[Version]\[Module]Resource;
use App\Models\[Module];
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MMAE\ApiResponse\Traits\HasApiResponse;

class [Module]Controller extends Controller
{
    use HasApiResponse;

    /**
     * @OA\Get(
     *     path="/api/[version]/[kebab_modules]",
     *     summary="List all [modules]",
     *     tags={"[Modules]"},
     *     @OA\Parameter(name="page", in="query", required=false, @OA\Schema(type="integer")),
     *     @OA\Parameter(name="per_page", in="query", required=false, @OA\Schema(type="integer", default=15)),
     *     @OA\Parameter(name="sort_by", in="query", required=false, @OA\Schema(type="string", default="id")),
     *     @OA\Parameter(name="sort_dir", in="query", required=false, @OA\Schema(type="string", enum={"asc", "desc"}, default="desc")),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        return $this->successResponse(new [Module]Collection(
            [Module]::query()
                // ->with(['relation'])
                // If tenant_scope.enabled:
                // dashboard guard: no manual company_id filter — the BelongsToCompany global scope handles it
                ->when($request->search, fn ($q, $search) =>
                    $q->where('name', 'like', "%{$search}%")
                )
                ->when($request->filled('status'), fn ($q) =>
                    $q->where('status', $request->status)
                )
                ->orderBy($request->get('sort_by', 'id'), $request->get('sort_dir', 'desc'))
                ->paginate($request->get('per_page', 15))
        ));
    }

    /**
     * @OA\Post(
     *     path="/api/[version]/[kebab_modules]",
     *     summary="Create a new [module]",
     *     tags={"[Modules]"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Store[Module]Request")
     *     ),
     *     @OA\Response(response=201, description="[Module] created successfully"),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Store[Module]Request $request, Create[Module]Action $action): JsonResponse
    {
        try {
            $dto = [Module]Data::from($request->validated());

            $result = $action->execute($dto);

            if ($result->hasErrors()) {
                return $this->failedMessageResponse($result->errors[0]);
            }

            return $this->successResponse(new [Module]Resource($result->data), 201);
        } catch (\Throwable $e) {
            report($e);
            return $this->failedMessageResponse(__('messages.something_went_wrong'));
        }
    }

    /**
     * @OA\Get(
     *     path="/api/[version]/[kebab_modules]/{[module]}",
     *     summary="Get a specific [module]",
     *     tags={"[Modules]"},
     *     @OA\Parameter(name="[module]", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=404, description="[Module] not found"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function show([Module] $[module]): JsonResponse
    {
        // $[module]->load(['relation']);

        return $this->successResponse(new [Module]Resource($[module]));
    }

    /**
     * @OA\Put(
     *     path="/api/[version]/[kebab_modules]/{[module]}",
     *     summary="Update a [module]",
     *     tags={"[Modules]"},
     *     @OA\Parameter(name="[module]", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Update[Module]Request")
     *     ),
     *     @OA\Response(response=200, description="[Module] updated successfully"),
     *     @OA\Response(response=404, description="[Module] not found"),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function update(
        Update[Module]Request $request,
        [Module] $[module],
        Update[Module]Action $action
    ): JsonResponse {
        try {
            $dto = [Module]Data::from([
                ...$[module]->toArray(),
                ...$request->validated(),
            ]);

            $result = $action->execute($[module], $dto);

            if ($result->hasErrors()) {
                return $this->failedMessageResponse($result->errors[0]);
            }

            return $this->successResponse(new [Module]Resource($result->data));
        } catch (\Throwable $e) {
            report($e);
            return $this->failedMessageResponse(__('messages.something_went_wrong'));
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/[version]/[kebab_modules]/{[module]}",
     *     summary="Delete a [module]",
     *     tags={"[Modules]"},
     *     @OA\Parameter(name="[module]", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="[Module] deleted successfully"),
     *     @OA\Response(response=404, description="[Module] not found"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function destroy([Module] $[module], Delete[Module]Action $action): JsonResponse
    {
        try {
            $result = $action->execute($[module]);

            if ($result->hasErrors()) {
                return $this->failedMessageResponse($result->errors[0]);
            }

            return $this->successResponse(null, 204);
        } catch (\Throwable $e) {
            report($e);
            return $this->failedMessageResponse(__('messages.something_went_wrong'));
        }
    }
}
```

### Response Methods

| Method | Usage |
|--------|-------|
| `$this->successResponse($data, $status = 200)` | Success with data |
| `$this->failedMessageResponse($message)` | Error response |

---

## Route Registration

Append to the API route file (path determined by project structure):

**Full resource:**
```php
Route::apiResource('[kebab_modules]', [Module]Controller::class);
```

**Partial resource (based on --only flag):**
```php
Route::apiResource('[kebab_modules]', [Module]Controller::class)
    ->only(['index', 'show', 'store']);
```

**With middleware:**
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('[kebab_modules]', [Module]Controller::class);
});
```

---

## Naming Conventions

| Component | Naming | Example |
|---|---|---|
| Resource | `[Module]Resource` | `CouponResource` |
| Collection | `[Module]Collection` | `CouponCollection` |
| Controller | `[Module]Controller` | `CouponController` |
| Store Request | `Store[Module]Request` | `StoreCouponRequest` |
| Update Request | `Update[Module]Request` | `UpdateCouponRequest` |
| Route prefix | kebab-case plural | `coupons` |
| Route parameter | singular | `{coupon}` |
