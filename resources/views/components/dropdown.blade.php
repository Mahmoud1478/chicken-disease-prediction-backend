@props(['align' => app()->getLocale() == 'ar' ? 'left' : 'right', 'width' => 'w-125px', 'contentClasses' => 'py-4'])

@php
    switch ($align) {
        case 'left':
            $alignmentClasses = 'start-0';
            break;
        case 'top':
            $alignmentClasses = 'origin-top';
            break;
        case 'right':
        default:
            $alignmentClasses = 'end-0';
            break;
    }

@endphp

<div class="position-relative" x-data="{
    open: false,
    toggle() {
        if (this.open) {
            return this.close()
        }

        this.open = true
        this.$nextTick(() => {
            this.updatePosition()
        })
    },
    close(focusAfter) {
        if (!this.open) return

        this.open = false

        focusAfter && focusAfter.focus()
    },
    updatePosition() {
        const button = this.$refs.button;
        const dropdown = this.$refs.panel;
        const rect = button.getBoundingClientRect();

        // Reset styles
        dropdown.style.top = '';
        dropdown.style.left = '';
        dropdown.style.right = '';

        // Position vertically
        dropdown.style.top = (rect.bottom + 15) + 'px';

        // Desired horizontal position based on alignment
        let left = '{{ $align }}' === 'left'
            ? rect.left
            : (rect.right - dropdown.offsetWidth);

        // Clamp within the viewport so the panel never spills off-screen
        const margin = 8;
        const maxLeft = window.innerWidth - dropdown.offsetWidth - margin;
        left = Math.max(margin, Math.min(left, maxLeft));

        dropdown.style.left = left + 'px';
    }
}" @click.outside="close($refs.button)"
    @close.stop="close($refs.button)" @scroll.window="open = false" @resize.window="open = false">
    <div x-ref="button" @click="toggle()">
        {{ $trigger }}
    </div>

    <template x-teleport="body">
        <div x-ref="panel" x-show="open"
            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 {{ $width }} position-fixed"
            :class="{ 'show': open }" style="z-index: 99999; overflow: visible;" @click="open = false">
            <div class="{{ $contentClasses }}">
                {{ $content }}
            </div>
        </div>
    </template>
</div>
