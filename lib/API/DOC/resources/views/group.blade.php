<?php

use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('api-docs::layouts.app')]
class extends Component {
    use InteractWithNotifications;

    public string $version;

    public string $group;

    public function mount(string $version, string $group): void
    {
        $this->version = $version;
        $this->group = $group;

        $groupPath = resource_path(sprintf('docs/api/%s/%s', $version, $group));

        abort_unless(\Illuminate\Support\Facades\File::isDirectory($groupPath), 404);
    }

    /**
     * @return array<int, array<array-key, mixed>>
     */
    #[Computed]
    public function endpoints(): array
    {
        $routesFile = resource_path(sprintf('docs/api/%s/%s/routes.json', $this->version, $this->group));

        if (!\Illuminate\Support\Facades\File::exists($routesFile)) {
            return [];
        }

        $decoded = json_decode(\Illuminate\Support\Facades\File::get($routesFile), true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, is_array(...)));
    }

    #[Computed]
    public function groupTitle(): string
    {
        return ucwords(str_replace(['-', '_'], ' ', $this->group));
    }

    #[Computed]
    public function versionNumber(): string
    {
        return str_replace('v', '', $this->version);
    }

    public function getMethodColor(string $method): string
    {
        return match (strtoupper($method)) {
            'GET' => 'success',
            'POST' => 'primary',
            'PUT', 'PATCH' => 'warning',
            'DELETE' => 'danger',
            default => 'secondary',
        };
    }

    public function generateSampleFromSchema(mixed $schema): mixed
    {
        if (is_string($schema)) {
            return $this->generateSampleValue($schema);
        }

        if (!is_array($schema)) {
            return $schema;
        }

        $result = [];
        foreach ($schema as $key => $value) {
            $result[$key] = $this->generateSampleFromSchema($value);
        }

        return $result;
    }

    private function generateSampleValue(string $type): mixed
    {
        // Handle empty type
        if ($type === '' || $type === '0') {
            return null;
        }

        // Handle complex array types like "array<{...}>"
        if (str_starts_with($type, 'array<')) {
            return [['id' => 1, 'name' => 'string']];
        }

        return match (true) {
            $type === 'boolean' => true,
            $type === 'integer' => 1,
            $type === 'float', $type === 'double', $type === 'number' => 1.5,
            str_ends_with($type, '[]') => [$this->generateSampleValue(rtrim($type, '[]'))],
            $type === 'array' => [],
            $type === 'object' => new stdClass(),
            $type === 'null' => null,
            $type === 'date' => '2024-01-15',
            $type === 'datetime' => '2024-01-15T10:30:00Z',
            $type === 'email' => 'user@example.com',
            $type === 'url' => 'https://example.com',
            $type === 'uuid' => '550e8400-e29b-41d4-a716-446655440000',
            default => 'string',
        };
    }

    public function getTypeColor(string $type): string
    {
        return match (true) {
            $type === 'boolean' => 'info',
            in_array($type, ['integer', 'float', 'number'], true) => 'warning',
            str_ends_with($type, '[]') || $type === 'array' || str_starts_with($type, 'array<') => 'success',
            $type === 'object' => 'primary',
            $type === 'null' || ($type === '' || $type === '0') => 'secondary',
            default => 'dark',
        };
    }

    public function getTypeLabel(string $type): string
    {
        if ($type === '' || $type === '0') {
            return 'null';
        }

        if (str_starts_with($type, 'array<')) {
            return 'array<object>';
        }

        return $type;
    }
};
?>

@push('page-styles')
    <style>
        /* ===== RESPONSE COLUMN ===== */
        .response-column {
            background-color: var(--bs-gray-100);
        }

        /* ===== CODE BLOCK - LIGHT MODE ===== */
        .code-block {
            border: 1px solid var(--bs-gray-300);
        }

        .code-block-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-bottom: 1px solid #334155;
        }

        .code-block-body {
            background-color: #0f172a;
        }

        .code-block-footer {
            background-color: #0f172a;
            border-top: 1px solid #334155;
        }

        .code-label {
            color: #94a3b8;
        }

        .code-meta {
            color: #64748b;
        }

        .code-line {
            line-height: 1.5;
            padding: 0 8px;
            margin: 0 -8px;
        }

        .code-line:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }

        .code-line-number {
            color: #475569;
            opacity: 0.6;
        }

        .code-gradient {
            background: linear-gradient(to top, #0f172a 0%, #0f172a 30%, transparent 100%);
        }

        /* ===== JSON SYNTAX HIGHLIGHTING ===== */
        .json-key {
            color: #7dd3fc;
            font-weight: 500;
        }

        .json-string {
            color: #86efac;
        }

        .json-number {
            color: #fcd34d;
        }

        .json-boolean-true {
            color: #a78bfa;
            font-weight: 500;
        }

        .json-boolean-false {
            color: #fb7185;
            font-weight: 500;
        }

        .json-null {
            color: #94a3b8;
            font-style: italic;
        }

        .json-bracket {
            color: #e2e8f0;
        }

        .json-punctuation {
            color: #64748b;
        }

        /* ===== SCHEMA CONTAINER - LIGHT MODE ===== */
        .schema-container {
            background-color: #ffffff;
            border: 1px solid var(--bs-gray-300);
        }

        .schema-header {
            background-color: var(--bs-gray-100);
            border-bottom: 1px solid var(--bs-gray-200);
        }

        .schema-body {
            background-color: #ffffff;
        }

        .schema-field-border {
            border-bottom: 1px solid var(--bs-gray-200);
        }

        .schema-field-row {
            transition: background-color 0.15s ease;
        }

        .schema-field-row:hover {
            background-color: var(--bs-gray-50);
        }

        .schema-field-name {
            color: #0d6efd;
        }

        .schema-nested {
            background-color: var(--bs-gray-50);
            border-top: 1px solid var(--bs-gray-200);
        }

        .schema-expand-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== EMPTY STATE - LIGHT MODE ===== */
        .empty-state {
            background-color: var(--bs-gray-100);
            border: 2px dashed var(--bs-gray-300);
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: var(--bs-gray-200);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== DARK MODE OVERRIDES ===== */
        [data-bs-theme="dark"] .response-column {
            background-color: var(--bs-gray-900);
        }

        /* Code Block - Dark Mode */
        [data-bs-theme="dark"] .code-block {
            border-color: var(--bs-gray-700);
        }

        [data-bs-theme="dark"] .code-block-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #0d0d1a 100%);
            border-bottom-color: #2d2d44;
        }

        [data-bs-theme="dark"] .code-block-body {
            background-color: #0d0d1a;
        }

        [data-bs-theme="dark"] .code-block-footer {
            background-color: #0d0d1a;
            border-top-color: #2d2d44;
        }

        [data-bs-theme="dark"] .code-label {
            color: #a0a0b8;
        }

        [data-bs-theme="dark"] .code-meta {
            color: #6b6b80;
        }

        [data-bs-theme="dark"] .code-line:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        [data-bs-theme="dark"] .code-line-number {
            color: #4a4a5e;
        }

        [data-bs-theme="dark"] .code-gradient {
            background: linear-gradient(to top, #0d0d1a 0%, #0d0d1a 30%, transparent 100%);
        }

        /* JSON Syntax - Dark Mode */
        [data-bs-theme="dark"] .json-key {
            color: #67e8f9;
        }

        [data-bs-theme="dark"] .json-string {
            color: #6ee7b7;
        }

        [data-bs-theme="dark"] .json-number {
            color: #fde047;
        }

        [data-bs-theme="dark"] .json-boolean-true {
            color: #c4b5fd;
        }

        [data-bs-theme="dark"] .json-boolean-false {
            color: #fda4af;
        }

        [data-bs-theme="dark"] .json-null {
            color: #a1a1aa;
        }

        [data-bs-theme="dark"] .json-bracket {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .json-punctuation {
            color: #71717a;
        }

        /* Schema Container - Dark Mode */
        [data-bs-theme="dark"] .schema-container {
            background-color: var(--bs-gray-900);
            border-color: var(--bs-gray-700);
        }

        [data-bs-theme="dark"] .schema-header {
            background-color: var(--bs-gray-800);
            border-bottom-color: var(--bs-gray-700);
        }

        [data-bs-theme="dark"] .schema-body {
            background-color: var(--bs-gray-900);
        }

        [data-bs-theme="dark"] .schema-field-border {
            border-bottom-color: var(--bs-gray-700);
        }

        [data-bs-theme="dark"] .schema-field-row:hover {
            background-color: var(--bs-gray-800);
        }

        [data-bs-theme="dark"] .schema-field-name {
            color: #6ea8fe;
        }

        [data-bs-theme="dark"] .schema-nested {
            background-color: var(--bs-gray-800);
            border-top-color: var(--bs-gray-700);
        }

        /* Empty State - Dark Mode */
        [data-bs-theme="dark"] .empty-state {
            background-color: var(--bs-gray-800);
            border-color: var(--bs-gray-600);
        }

        [data-bs-theme="dark"] .empty-state-icon {
            background-color: var(--bs-gray-700);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .schema-field {
            animation: fadeIn 0.2s ease-out;
        }
    </style>
@endpush

<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">
            <!--begin::Header-->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-10">
                <div>
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 mb-2">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('api-docs.home') }}" class="text-muted text-hover-primary" wire:navigate>
                                <i class="ki-duotone ki-home fs-6 text-muted me-1"></i>
                                {{ __('api-docs.api_docs') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('api-docs.version', $version) }}" class="text-muted text-hover-primary" wire:navigate>
                                {{ $version }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-gray-900">{{ $this->groupTitle }}</li>
                    </ul>
                    <!--end::Breadcrumb-->

                    <h1 class="fs-2hx fw-bold text-gray-900 mb-2">{{ $this->groupTitle }}</h1>
                    <p class="text-gray-600 fs-5 fw-semibold mb-0">
                        {{ trans_choice('api-docs.endpoints_available', count($this->endpoints), ['count' => count($this->endpoints)]) }}
                    </p>
                </div>

                <div class="mt-4 mt-md-0">
                    <a href="{{ route('api-docs.version', $version) }}" class="btn btn-light-primary btn-sm" wire:navigate>
                        <i class="ki-duotone ki-arrow-left fs-4 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        {{ __('api-docs.back_to_groups') }}
                    </a>
                </div>
            </div>
            <!--end::Header-->

            @island
            @placeholder
            <div class="d-flex flex-column gap-5">
                @for($i = 0; $i < 3; $i++)
                    <div class="card">
                        <div class="card-body p-6">
                            <div class="d-flex align-items-center gap-4">
                                <div class="skeleton rounded" style="width: 60px; height: 28px;"></div>
                                <div class="skeleton rounded" style="width: 200px; height: 20px;"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
            @endplaceholder

            @forelse($this->endpoints as $index => $endpoint)
                @php
                    $methods = $endpoint['methods'] ?? [];
                    $primaryMethod = collect($methods)->first(fn($m) => !in_array(strtoupper($m), ['HEAD', 'OPTIONS'])) ?? ($methods[0] ?? 'GET');
                    $methodColor = $this->getMethodColor($primaryMethod);
                @endphp

                    <!--begin::Endpoint Card-->
                <div
                    x-data="{ open: false }"
                    class="card mb-5 border border-gray-300"
                    :class="open && 'border-{{ $methodColor }}'"
                >
                    <!--begin::Card Header-->
                    <div
                        class="card-header min-h-auto py-5 px-6 cursor-pointer"
                        @click="open = !open"
                    >
                        <div class="d-flex align-items-center flex-wrap gap-3 w-100">
                            <!--begin::Method Badges-->
                            <div class="d-flex gap-2">
                                @foreach($methods as $method)
                                    @if(!in_array(strtoupper($method), ['HEAD', 'OPTIONS']))
                                        <span
                                            class="badge badge-{{ $this->getMethodColor($method) }} fs-7 fw-bold px-3 py-2">
                                            {{ strtoupper($method) }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                            <!--end::Method Badges-->

                            <!--begin::URL-->
                            <code class="fs-6 fw-semibold text-gray-800 flex-grow-1">
                                /{{ $endpoint['url'] ?? '' }}
                            </code>
                            <!--end::URL-->

                            <!--begin::Toggle Icon-->
                            <i
                                class="ki-duotone fs-2 text-gray-500"
                                :class="open ? 'ki-minus-square' : 'ki-plus-square'"
                            >
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                            <!--end::Toggle Icon-->
                        </div>
                    </div>
                    <!--end::Card Header-->

                    <!--begin::Card Body-->
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        x-cloak
                        class="card-body border-top p-0"
                    >
                        <div class="row g-0">
                            <!--begin::Left Column - Request-->
                            <div class="col-lg-6 border-end">
                                <!--begin::Description-->
                                @if(!empty($endpoint['description']))
                                    <div class="p-6 border-bottom">
                                        <h5 class="fw-bold text-gray-800 mb-4">
                                            <i class="ki-duotone ki-information-3 fs-4 me-2 text-gray-600">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            {{ __('api-docs.description') }}
                                        </h5>
                                        <p class="text-gray-700 mb-0">{{ $endpoint['description'] }}</p>
                                    </div>
                                @endif
                                <!--end::Description-->

                                <!--begin::Headers-->
                                @if(!empty($endpoint['headers']))
                                    <div class="p-6 border-bottom">
                                        <h5 class="fw-bold text-gray-800 mb-4">
                                            <i class="ki-duotone ki-document fs-4 me-2 text-gray-600">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            {{ __('api-docs.headers') }}
                                        </h5>
                                        <div class="table-responsive">
                                            <table class="table table-row-bordered table-row-gray-300 gy-3 mb-0">
                                                <thead>
                                                <tr class="fw-semibold text-gray-600 fs-7">
                                                    <th class="ps-0">{{ __('api-docs.name') }}</th>
                                                    <th>{{ __('api-docs.value') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($endpoint['headers'] as $headerName => $headerValue)
                                                    <tr>
                                                        <td class="ps-0">
                                                            <code class="text-primary">{{ $headerName }}</code>
                                                        </td>
                                                        <td>
                                                            @if(is_array($headerValue))
                                                                <code class="text-gray-700">{{ implode(' | ', $headerValue) }}</code>
                                                            @else
                                                                <code class="text-gray-700">{{ $headerValue }}</code>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                                <!--end::Headers-->

                                <!--begin::Parameters-->
                                @if(!empty($endpoint['query']))
                                    <div class="p-6 border-bottom">
                                        <h5 class="fw-bold text-gray-800 mb-4">
                                            <i class="ki-duotone ki-setting-3 fs-4 me-2 text-gray-600">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i>
                                            {{ __('api-docs.query_parameters') }}
                                        </h5>
                                        <div class="table-responsive">
                                            <table class="table table-row-bordered table-row-gray-300 gy-3 mb-0">
                                                <thead>
                                                <tr class="fw-semibold text-gray-600 fs-7">
                                                    <th class="ps-0">{{ __('api-docs.name') }}</th>
                                                    <th>{{ __('api-docs.type') }}</th>
                                                    <th>{{ __('api-docs.rules') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($endpoint['query'] as $paramName => $paramConfig)
                                                    <tr>
                                                        <td class="ps-0">
                                                            <code
                                                                class="text-primary fw-semibold">{{ $paramName }}</code>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge badge-light-info fs-8">{{ $paramConfig['type'] ?? 'string' }}</span>
                                                        </td>
                                                        <td>
                                                            @if(!empty($paramConfig['rules']))
                                                                @foreach($paramConfig['rules'] as $rule)
                                                                    <span
                                                                        class="badge badge-light fs-8 text-gray-600 me-1">{{ $rule }}</span>
                                                                @endforeach
                                                            @else
                                                                <span class="text-gray-400">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                                <!--end::Parameters-->

                                <!--begin::Body-->
                                @if(!empty($endpoint['body']))
                                    <div class="p-6">
                                        <h5 class="fw-bold text-gray-800 mb-4">
                                            <i class="ki-duotone ki-code fs-4 me-2 text-gray-600">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                            </i>
                                            {{ __('api-docs.request_body') }}
                                        </h5>
                                        <div class="table-responsive">
                                            <table class="table table-row-bordered table-row-gray-300 gy-3 mb-0">
                                                <thead>
                                                <tr class="fw-semibold text-gray-600 fs-7">
                                                    <th class="ps-0">{{ __('api-docs.field') }}</th>
                                                    <th>{{ __('api-docs.type') }}</th>
                                                    <th>{{ __('api-docs.rules') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($endpoint['body'] as $fieldName => $fieldConfig)
                                                    @php
                                                        $isRequired = in_array('required', $fieldConfig['rules'] ?? []);
                                                    @endphp
                                                    <tr>
                                                        <td class="ps-0">
                                                            <code class="text-primary fw-semibold">{{ $fieldName }}</code>
                                                            @if($isRequired)
                                                                <span class="text-danger ms-1" title="{{ __('api-docs.required') }}">*</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge badge-light-info fs-8">{{ $fieldConfig['type'] ?? 'string' }}</span>
                                                        </td>
                                                        <td>
                                                            @if(!empty($fieldConfig['rules']))
                                                                <div class="d-flex flex-wrap gap-1">
                                                                    @foreach($fieldConfig['rules'] as $rule)
                                                                        @php
                                                                            $ruleColor = match(true) {
                                                                                $rule === 'required' => 'danger',
                                                                                str_starts_with($rule, 'min:') || str_starts_with($rule, 'max:') => 'warning',
                                                                                $rule === 'email' || $rule === 'url' => 'info',
                                                                                str_starts_with($rule, 'in:') => 'primary',
                                                                                default => 'secondary',
                                                                            };
                                                                        @endphp
                                                                        <span
                                                                            class="badge badge-light-{{ $ruleColor }} fs-8">{{ $rule }}</span>
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                <span class="text-gray-400">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                                <!--end::Body-->
                            </div>
                            <!--end::Left Column-->

                            <!--begin::Right Column - Response-->
                            <div class="col-lg-6 response-column">
                                <div class="p-6">
                                    @if(!empty($endpoint['response']))
                                        @php
                                            $sampleResponse = $this->generateSampleFromSchema($endpoint['response']);
                                            $jsonResponse = json_encode($sampleResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                                            $lineCount = substr_count($jsonResponse, "\n") + 1;
                                        @endphp
                                        <div
                                            x-data="{ activeTab: 'example', expanded: {{ $lineCount <= 25 ? 'true' : 'false' }}, copied: false }">
                                            <!--begin::Header with Tabs-->
                                            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <h5 class="fw-bold text-gray-800 mb-0">
                                                        <i class="ki-duotone ki-exit-right fs-4 me-2 text-gray-600">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        {{ __('api-docs.response') }}
                                                    </h5>
                                                    <span class="badge badge-light-success fs-8 fw-semibold">
                                                        <i class="ki-duotone ki-check-circle fs-7 me-1">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        200 {{ __('api-docs.ok') }}
                                                    </span>
                                                </div>
                                                <!--begin::View Toggle-->
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button" class="btn btn-sm px-4" :class="activeTab === 'example' ? 'btn-primary' : 'btn-light-primary'" @click="activeTab = 'example'">
                                                        <i class="ki-duotone ki-code fs-6 me-1">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                            <span class="path4"></span>
                                                        </i>
                                                        {{ __('api-docs.preview') }}
                                                    </button>
                                                    <button type="button" class="btn btn-sm px-4" :class="activeTab === 'schema' ? 'btn-primary' : 'btn-light-primary'" @click="activeTab = 'schema'">
                                                        <i class="ki-duotone ki-abstract-26 fs-6 me-1">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        {{ __('api-docs.schema') }}
                                                    </button>
                                                </div>
                                                <!--end::View Toggle-->
                                            </div>
                                            <!--end::Header with Tabs-->

                                            <!--begin::Example Tab-->
                                            <div x-show="activeTab === 'example'"
                                                 x-transition:enter="transition ease-out duration-150"
                                                 x-transition:enter-start="opacity-0"
                                                 x-transition:enter-end="opacity-100">
                                                <div class="code-block rounded-3 overflow-hidden shadow-sm">
                                                    <!--begin::Code Header-->
                                                    <div
                                                        class="d-flex align-items-center justify-content-between code-block-header px-4 py-3">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="d-flex gap-2">
                                                                <span class="rounded-circle bg-danger"
                                                                      style="width: 12px; height: 12px; opacity: 0.8;"></span>
                                                                <span class="rounded-circle bg-warning"
                                                                      style="width: 12px; height: 12px; opacity: 0.8;"></span>
                                                                <span class="rounded-circle bg-success"
                                                                      style="width: 12px; height: 12px; opacity: 0.8;"></span>
                                                            </div>
                                                            <span
                                                                class="code-label fs-8 fw-semibold text-uppercase ms-2">response.json</span>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span
                                                                class="code-meta fs-8 me-2">{{ $lineCount }} lines</span>
                                                            @if($lineCount > 25)
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-sm btn-icon btn-color-gray-500 btn-active-color-primary"
                                                                    @click="expanded = !expanded"
                                                                    :title="expanded ? 'Collapse' : 'Expand'"
                                                                >
                                                                    <i class="ki-duotone fs-3"
                                                                       :class="expanded ? 'ki-arrow-up' : 'ki-arrow-down'">
                                                                        <span class="path1"></span>
                                                                        <span class="path2"></span>
                                                                    </i>
                                                                </button>
                                                            @endif
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-icon btn-color-gray-500 btn-active-color-primary"
                                                                @click="navigator.clipboard.writeText($refs.code{{ $index }}.textContent).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                                                                :title="copied ? 'Copied!' : 'Copy to clipboard'"
                                                            >
                                                                <i class="ki-duotone fs-3"
                                                                   :class="copied ? 'ki-check-circle text-success' : 'ki-copy'">
                                                                    <span class="path1"></span>
                                                                    <span class="path2"></span>
                                                                </i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <!--end::Code Header-->

                                                    <!--begin::Code Block-->
                                                    <div class="position-relative overflow-hidden" :style="!expanded ? 'max-height: 350px' : ''">
                                                        <pre class="code-block-body m-0 p-0 overflow-x-auto"><code x-ref="code{{ $index }}" class="language-json d-block p-3" style="line-height: 1.5; font-family: 'JetBrains Mono', 'Fira Code', monospace; font-size: 12px;">@foreach(explode("\n", $jsonResponse) as $lineNum => $line)<span class="code-line d-block"><span class="code-line-number user-select-none me-3" style="display: inline-block; width: 2em; text-align: right; opacity: 0.5;">{{ $lineNum + 1 }}</span>{!! preg_replace_callback('/(\"[^\"]+\")(\s*:\s*)|(\"[^\"]*\")|(-?\d+\.?\d*)|(\btrue\b)|(\bfalse\b)|(\bnull\b)|([\[\]{}])|(:)|(,)/u', function($matches) { if (!empty($matches[1])) { return '<span class="json-key">' . e($matches[1]) . '</span><span class="json-punctuation">' . $matches[2] . '</span>'; } elseif (!empty($matches[3])) { return '<span class="json-string">' . e($matches[3]) . '</span>'; } elseif (!empty($matches[4])) { return '<span class="json-number">' . e($matches[4]) . '</span>'; } elseif (!empty($matches[5])) { return '<span class="json-boolean-true">true</span>'; } elseif (!empty($matches[6])) { return '<span class="json-boolean-false">false</span>'; } elseif (!empty($matches[7])) { return '<span class="json-null">null</span>'; } elseif (!empty($matches[8])) { return '<span class="json-bracket">' . e($matches[8]) . '</span>'; } return '<span class="json-punctuation">' . e($matches[0]) . '</span>'; }, e($line)) !!}</span>
@endforeach</code></pre>

                                                        <!--begin::Gradient Overlay-->
                                                        @if($lineCount > 25)
                                                            <div
                                                                x-show="!expanded"
                                                                x-transition
                                                                class="position-absolute bottom-0 start-0 end-0 h-100px code-gradient"
                                                            ></div>
                                                        @endif
                                                        <!--end::Gradient Overlay-->
                                                    </div>
                                                    <!--end::Code Block-->

                                                    <!--begin::Expand Button-->
                                                    @if($lineCount > 25)
                                                        <div
                                                            x-show="!expanded"
                                                            x-transition
                                                            class="text-center code-block-footer py-3"
                                                        >
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-light-primary"
                                                                @click="expanded = true"
                                                            >
                                                                <i class="ki-duotone ki-arrow-down fs-5 me-1">
                                                                    <span class="path1"></span>
                                                                    <span class="path2"></span>
                                                                </i>
                                                                {{ __('api-docs.show_all_lines', ['count' => $lineCount]) }}
                                                            </button>
                                                        </div>
                                                    @endif
                                                    <!--end::Expand Button-->
                                                </div>
                                            </div>
                                            <!--end::Example Tab-->

                                            <!--begin::Schema Tab-->
                                            <div x-show="activeTab === 'schema'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-cloak>
                                                <div class="schema-container rounded-3 overflow-hidden shadow-sm">
                                                    <!--begin::Schema Header-->
                                                    <div class="schema-header d-flex align-items-center justify-content-between px-4 py-3">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="ki-duotone ki-abstract-26 fs-4 text-primary">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                            <span class="fw-semibold text-gray-800">{{ __('api-docs.response_schema') }}</span>
                                                        </div>
                                                        <span class="badge badge-light-primary fs-8">{{ count($endpoint['response']) }} {{ trans_choice('api-docs.fields', count($endpoint['response'])) }}</span>
                                                    </div>
                                                    <!--end::Schema Header-->

                                                    <!--begin::Schema Body-->
                                                    <div class="schema-body">
                                                        @foreach($endpoint['response'] as $fieldName => $fieldType)
                                                            @include('api-docs::partials.schema-field-new', [
                                                                'name' => $fieldName,
                                                                'type' => $fieldType,
                                                                'depth' => 0,
                                                                'isLast' => $loop->last
                                                            ])
                                                        @endforeach
                                                    </div>
                                                    <!--end::Schema Body-->
                                                </div>
                                            </div>
                                            <!--end::Schema Tab-->
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <h5 class="fw-bold text-gray-800 mb-0">
                                                <i class="ki-duotone ki-exit-right fs-4 me-2 text-gray-600">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                {{ __('api-docs.response') }}
                                            </h5>
                                        </div>
                                        <div class="empty-state rounded-3 p-10 text-center">
                                            <div class="empty-state-icon mb-4">
                                                <i class="ki-duotone ki-document fs-4x text-gray-400">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </div>
                                            <h4 class="text-gray-700 fw-semibold mb-2">{{ __('api-docs.no_response_schema') }}</h4>
                                            <p class="text-gray-500 fs-7 mb-0">{{ __('api-docs.no_response_schema_message') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <!--end::Right Column-->
                        </div>
                    </div>
                    <!--end::Card Body-->
                </div>
                <!--end::Endpoint Card-->
            @empty
                <!--begin::Empty State-->
                <div class="card">
                    <div class="card-body p-0">
                        <div class="card-px text-center py-20 my-10">
                            <h2 class="fs-2x fw-bold mb-10">{{ __('api-docs.no_endpoints_found') }}</h2>
                            <p class="text-gray-500 fs-4 fw-semibold mb-10">
                                {{ __('api-docs.no_endpoints_message') }}<br>
                                {{ __('api-docs.add_endpoints_hint') }}
                            </p>
                            <a href="{{ route('api-docs.version', $version) }}" class="btn btn-primary" wire:navigate>
                                {{ __('api-docs.back_to_groups') }}
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::Empty State-->
            @endforelse
            @endisland
        </div>
    </div>
    <!--end::Content-->
</div>
