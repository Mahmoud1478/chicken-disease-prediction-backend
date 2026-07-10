@props([
    'name' => 'timezone',
    'id' => null,
    'placeholder' => null,
    'disabled' => false,
])

@php
    $id = $id ?? $name;
    $placeholder = $placeholder ?? __('dashboard.choose');
@endphp

<div
    x-data="{
        open: false,
        search: '',
        selected: @entangle($attributes->wire('model')),
        timezones: [],

        init() {
            this.timezones = this.getTimezones();

        },

        getTimezones() {
            return [
                { group: 'UTC', zones: [
                    { value: 'UTC', label: 'UTC (Coordinated Universal Time)', offset: '+00:00' },
                ]},
                { group: 'Africa', zones: [
                    { value: 'Africa/Cairo', label: 'Cairo', offset: '+02:00' },
                    { value: 'Africa/Casablanca', label: 'Casablanca', offset: '+01:00' },
                    { value: 'Africa/Johannesburg', label: 'Johannesburg', offset: '+02:00' },
                    { value: 'Africa/Lagos', label: 'Lagos', offset: '+01:00' },
                    { value: 'Africa/Nairobi', label: 'Nairobi', offset: '+03:00' },
                ]},
                { group: 'America', zones: [
                    { value: 'America/Anchorage', label: 'Anchorage', offset: '-09:00' },
                    { value: 'America/Chicago', label: 'Chicago', offset: '-06:00' },
                    { value: 'America/Denver', label: 'Denver', offset: '-07:00' },
                    { value: 'America/Los_Angeles', label: 'Los Angeles', offset: '-08:00' },
                    { value: 'America/New_York', label: 'New York', offset: '-05:00' },
                    { value: 'America/Phoenix', label: 'Phoenix', offset: '-07:00' },
                    { value: 'America/Sao_Paulo', label: 'São Paulo', offset: '-03:00' },
                    { value: 'America/Toronto', label: 'Toronto', offset: '-05:00' },
                    { value: 'America/Vancouver', label: 'Vancouver', offset: '-08:00' },
                ]},
                { group: 'Asia', zones: [
                    { value: 'Asia/Bangkok', label: 'Bangkok', offset: '+07:00' },
                    { value: 'Asia/Dubai', label: 'Dubai', offset: '+04:00' },
                    { value: 'Asia/Hong_Kong', label: 'Hong Kong', offset: '+08:00' },
                    { value: 'Asia/Jakarta', label: 'Jakarta', offset: '+07:00' },
                    { value: 'Asia/Jerusalem', label: 'Jerusalem', offset: '+02:00' },
                    { value: 'Asia/Kolkata', label: 'Kolkata', offset: '+05:30' },
                    { value: 'Asia/Kuwait', label: 'Kuwait', offset: '+03:00' },
                    { value: 'Asia/Manila', label: 'Manila', offset: '+08:00' },
                    { value: 'Asia/Riyadh', label: 'Riyadh', offset: '+03:00' },
                    { value: 'Asia/Seoul', label: 'Seoul', offset: '+09:00' },
                    { value: 'Asia/Shanghai', label: 'Shanghai', offset: '+08:00' },
                    { value: 'Asia/Singapore', label: 'Singapore', offset: '+08:00' },
                    { value: 'Asia/Tokyo', label: 'Tokyo', offset: '+09:00' },
                ]},
                { group: 'Australia', zones: [
                    { value: 'Australia/Brisbane', label: 'Brisbane', offset: '+10:00' },
                    { value: 'Australia/Melbourne', label: 'Melbourne', offset: '+11:00' },
                    { value: 'Australia/Perth', label: 'Perth', offset: '+08:00' },
                    { value: 'Australia/Sydney', label: 'Sydney', offset: '+11:00' },
                ]},
                { group: 'Europe', zones: [
                    { value: 'Europe/Amsterdam', label: 'Amsterdam', offset: '+01:00' },
                    { value: 'Europe/Berlin', label: 'Berlin', offset: '+01:00' },
                    { value: 'Europe/Brussels', label: 'Brussels', offset: '+01:00' },
                    { value: 'Europe/Dublin', label: 'Dublin', offset: '+00:00' },
                    { value: 'Europe/Istanbul', label: 'Istanbul', offset: '+03:00' },
                    { value: 'Europe/London', label: 'London', offset: '+00:00' },
                    { value: 'Europe/Madrid', label: 'Madrid', offset: '+01:00' },
                    { value: 'Europe/Moscow', label: 'Moscow', offset: '+03:00' },
                    { value: 'Europe/Paris', label: 'Paris', offset: '+01:00' },
                    { value: 'Europe/Rome', label: 'Rome', offset: '+01:00' },
                    { value: 'Europe/Zurich', label: 'Zurich', offset: '+01:00' },
                ]},
                { group: 'Pacific', zones: [
                    { value: 'Pacific/Auckland', label: 'Auckland', offset: '+13:00' },
                    { value: 'Pacific/Fiji', label: 'Fiji', offset: '+12:00' },
                    { value: 'Pacific/Honolulu', label: 'Honolulu', offset: '-10:00' },
                ]},
            ];
        },

        get filteredTimezones() {
            if (!this.search) return this.timezones;

            const term = this.search.toLowerCase();
            return this.timezones.map(group => ({
                ...group,
                zones: group.zones.filter(tz =>
                    tz.label.toLowerCase().includes(term) ||
                    tz.value.toLowerCase().includes(term) ||
                    tz.offset.includes(term) ||
                    group.group.toLowerCase().includes(term)
                )
            })).filter(group => group.zones.length > 0);
        },

        get selectedLabel() {
            if (!this.selected) return null;
            for (const group of this.timezones) {
                const zone = group.zones.find(z => z.value === this.selected);
                if (zone) return `${zone.label} (${zone.offset})`;
            }
            return this.selected;
        },

        selectTimezone(value) {
            this.selected = value;
            this.open = false;
            this.search = '';
        },

        clear() {
            this.selected = null;
            this.search = '';
        },

        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() => this.$refs.searchInput.focus());
            }
        }
    }"
    @click.away="open = false"
    @keydown.escape.window="open = false"
    class="dropdown w-100 position-relative"
>
    <button
        type="button"
        @click="toggle"
        :class="{ 'active': open }"
        class="form-select form-select-solid text-start position-relative"
        @disabled($disabled)
    >
        <span x-text="selectedLabel || '{{ $placeholder }}'"></span>
    </button>

    <a
        @click.prevent="clear()"
        class="position-absolute end-0 z-index-3"
        x-show="selected"
        x-cloak
        style="
            width: 25px;
            height: 25px;
            line-height: 25px;
            text-align: center;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            background-color: var(--bs-body-bg);
            margin-inline-end: 2.5em;
            cursor: pointer;
        "
    >
        <i class="fa-solid fa-xmark text-danger"></i>
    </a>

    <div
        class="dropdown-menu w-100 p-2 shadow"
        :class="{ 'show': open }"
        style="min-width: 300px;"
    >
        <div class="dropdown-item p-0 mb-2">
            <input
                x-ref="searchInput"
                x-model="search"
                type="search"
                class="form-control form-control-solid"
                placeholder="@lang('dashboard.search')..."
            >
        </div>

        <ul class="list-unstyled m-0 p-0" style="max-height: 300px; overflow-y: auto;">
            <template x-for="group in filteredTimezones" :key="group.group">
                <li>
                    <div class="dropdown-header fw-bold text-primary small py-1 px-2" x-text="group.group"></div>
                    <template x-for="tz in group.zones" :key="tz.value">
                        <button
                            type="button"
                            class="dropdown-item d-flex justify-content-between align-items-center py-2"
                            :class="{ 'active bg-light-primary': selected === tz.value }"
                            @click="selectTimezone(tz.value)"
                        >
                            <span x-text="tz.label"></span>
                            <span class="badge badge-light-secondary" x-text="tz.offset"></span>
                        </button>
                    </template>
                </li>
            </template>
        </ul>

        <div
            class="text-center py-3 text-muted"
            x-show="filteredTimezones.length === 0"
            x-cloak
        >
            @lang('dashboard.no_results')
        </div>
    </div>
</div>
