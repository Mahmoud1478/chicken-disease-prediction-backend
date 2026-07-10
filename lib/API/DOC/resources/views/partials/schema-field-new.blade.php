@php
    $isObject = is_array($type);
    $isComplexArray = is_string($type) && str_starts_with($type, 'array<');
    $isSimpleArray = is_string($type) && str_ends_with($type, '[]');
    $isEmpty = is_string($type) && empty(trim($type));

    $displayType = match (true) {
        $isEmpty => 'null',
        $isComplexArray => 'array<object>',
        $isSimpleArray => rtrim($type, '[]') . '[]',
        $isObject => 'object',
        default => $type,
    };

    $typeColor = match (true) {
        $isObject => 'primary',
        $isComplexArray || $isSimpleArray => 'success',
        $type === 'boolean' => 'info',
        $type === 'integer' || $type === 'float' || $type === 'number' => 'warning',
        $isEmpty || $type === 'null' => 'secondary',
        default => 'dark',
    };

    $typeIcon = match (true) {
        $isObject => 'ki-abstract-26',
        $isComplexArray || $isSimpleArray => 'ki-abstract-41',
        $type === 'boolean' => 'ki-toggle-on',
        $type === 'integer' || $type === 'float' || $type === 'number' => 'ki-graph-up',
        $type === 'string' => 'ki-text-align-left',
        $isEmpty || $type === 'null' => 'ki-minus',
        default => 'ki-category',
    };

    $paddingLeft = $depth * 1.25;
    $fieldClass = 'schema-field' . (!$isLast ? ' schema-field-border' : '');
    $rowClass = 'schema-field-row d-flex align-items-center gap-3 px-4 py-3' . ($isObject ? ' cursor-pointer' : '');
@endphp

@if($isObject)
<div x-data="{ expanded: {{ $depth < 2 ? 'true' : 'false' }} }" class="{{ $fieldClass }}">
    <div class="{{ $rowClass }}" style="padding-left: {{ $paddingLeft + 1 }}rem !important;" @click="expanded = !expanded">
        <div class="schema-expand-icon">
            <i class="ki-duotone fs-5" :class="expanded ? 'ki-minus-square text-primary' : 'ki-plus-square text-gray-500'">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
            </i>
        </div>

        <div class="schema-field-name-wrapper flex-grow-1 d-flex align-items-center gap-2 min-w-0">
            <code class="schema-field-name fs-7 fw-semibold text-truncate">{{ $name }}</code>
            <span class="badge badge-light-{{ $typeColor }} fs-9 fw-semibold d-flex align-items-center gap-1">
                <i class="ki-duotone {{ $typeIcon }} fs-8">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                {{ $displayType }}
            </span>
            <span class="text-gray-500 fs-9" x-text="expanded ? '' : '{ ... }'"></span>
        </div>

        <div class="schema-field-meta text-end d-none d-md-block">
            <span class="badge badge-light fs-9 text-gray-600">{{ count($type) }} {{ trans_choice('api-docs.fields', count($type)) }}</span>
        </div>
    </div>

    <div x-show="expanded" x-collapse class="schema-nested">
        @foreach($type as $childName => $childType)
            @include('api-docs::partials.schema-field-new', [
                'name' => $childName,
                'type' => $childType,
                'depth' => $depth + 1,
                'isLast' => $loop->last
            ])
        @endforeach
    </div>
</div>
@else
<div class="{{ $fieldClass }}">
    <div class="{{ $rowClass }}" style="padding-left: {{ $paddingLeft + 1 }}rem !important;">
        <div style="width: 20px;"></div>

        <div class="schema-field-name-wrapper flex-grow-1 d-flex align-items-center gap-2 min-w-0">
            <code class="schema-field-name fs-7 fw-semibold text-truncate">{{ $name }}</code>
            <span class="badge badge-light-{{ $typeColor }} fs-9 fw-semibold d-flex align-items-center gap-1">
                <i class="ki-duotone {{ $typeIcon }} fs-8">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                {{ $displayType }}
            </span>
            @if($isComplexArray)
                <span class="text-gray-500 fs-9">[ ... ]</span>
            @endif
        </div>
    </div>
</div>
@endif
