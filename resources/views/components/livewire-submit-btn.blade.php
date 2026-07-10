<button wire:loading.attr="disabled"
    @if ($attributes->has('wire:click')) wire:click="{{ $attributes->get('wire:click') }}" @endif
    {{ $attributes->merge(['class' => 'btn btn-primary', 'type' => 'submit']) }}>
    <span wire:loading.remove class="indicator-label"
        @if ($attributes->has('wire:target')) wire:target="{{ $attributes->get('wire:target') }}" @endif>
        @if ($slot->isEmpty())
            @lang('dashboard.save')
        @else
            {{ $slot }}
        @endif
    </span>

    <span wire:loading class=""
        @if ($attributes->has('wire:target')) wire:target="{{ $attributes->get('wire:target') }}" @endif>
        @isset($loading)
            {{ $loading }}
        @else
            @lang('dashboard.please_wait')
            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            @endif
        </span>

    </button>
