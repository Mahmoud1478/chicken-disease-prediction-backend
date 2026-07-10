@props(['items' => []])

@foreach ($items as $index => $item)
    @php
        $isLast = $index === array_key_last($items);
        $label = is_array($item) ? ($item['label'] ?? '') : $item;
        $href = is_array($item) ? ($item['href'] ?? null) : null;
    @endphp
    <li class="breadcrumb-item text-muted">
        @if ($href && !$isLast)
            <a wire:navigate href="{{ $href }}" class="text-muted text-hover-primary">{{ $label }}</a>
        @else
            {{ $label }}
        @endif
    </li>
    @if (!$isLast)
        <li class="breadcrumb-item">
            <span class="bullet bg-gray-500 w-5px h-2px"></span>
        </li>
    @endif
@endforeach
