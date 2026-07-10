<div class="dropdown  w-100" x-data="{
    open: false,
    loading: false,
    currentPage: 1,
    hasMore: true,
    selected: @entangle('value').live,
    $default: @entangle('default').live,
    $__parent: @entangle('parent').live,
    options: [],
    term: '',
    termDebounce: null,
    first: false,
    init() {
        this.$watch('term', () => {
            if (this.termDebounce) {
                clearTimeout(this.termDebounce);
            }
            this.termDebounce = setTimeout(() => {
                this.fetch();
            }, 300);
        });

        this.$watch('$__parent', (value) => {
            this.options = [];
            this.clear();
            this.first = false;
        });
        @if($attributes->has('onchange') ?? false)
            this.$watch('selected', (value) => {
                const func = {{ $attributes->get('onchange') }};
                if (func && typeof func === 'function') {
                    func(value);
                }
            });
        @endif
    },
    toggle() {
        this.open = !this.open;
        if (this.open) {
            this.term = '';
            if (!this.first) {
                this.fetch()
                this.first = true;
            }
            this.$nextTick(() => {
                this.$refs.search.focus();
            });
        }
    },
    select(option) {
        this.selected = option;
        this.open = false;
    },
    clear() {
        this.selected = this.$default;
        this.open = false;
        this.term = '';
        @if($attributes->has('onclear') ?? false)
        const func = {{ $attributes->get('onclear') }};
        if (func && typeof func === 'function') {
            func();
        }
        @endif
    },
    isSelected(option) {
        return this.selected && this.selected.id === option.id;
    },
    async fetch() {
        this.options = [];
        this.loading = true;
        const res = await $wire.rows(this.term);
        this.options = res.data;
        this.hasMore = res.has_more;
        this.currentPage = 1;
        this.$nextTick(() => {
            this.loading = false;
        });
    },
    async loadMore() {
        if (this.loading || !this.hasMore) return;
        if (this.termDebounce) {
            clearTimeout(this.termDebounce);
        }
        this.termDebounce = setTimeout(async () => {
            this.loading = true;
            this.currentPage++;
            const res = await $wire.rows(this.term, this.currentPage);
            this.options = [...this.options, ...res.data];
            this.hasMore = res.has_more;
            this.$nextTick(() => {
                this.loading = false;
            });
        }, 500);
    },
    clear() {
        this.selected = this.$default;
        this.open = false;
        this.term = '';
    }

}" @click.away="open = false">
    <button @click="toggle" :class="{ 'active': open }" type="button"
        class="form-select form-select-solid text-start position-relative" data-toggle="dropdown" aria-haspopup="true"
        aria-expanded="false" x-text="selected?.label || $default?.label || '@lang('dashboard.choose')'">
        {{ $value['label'] ?? ($default['label'] ?? trans('dashboard.choose')) }}
    </button>
    <a @click.prevent="clear()" class="position-absolute  end-0 z-index-3" x-show="selected?.id" x-cloak
        style="
      width: 25px; height: 25px; line-height: 25px; text-align: center;
      top: 50%; transform: translateY(-50%);
      border-radius: 50%;
      background-color: var(--bs-body-bg);
      margin-inline-end: 2.5em;
      cursor: pointer;
     ">
        <i class="fa-solid fa-xmark text-danger"></i>
    </a>
    <div class="dropdown-menu w-100 p-2 shadow" :class="{ show: open }" aria-labelledby="dropdownMenuButton">
        <div class="dropdown-item">
            <input x-ref="search" x-model="term" type="search" class="form-control form-control-solid"
                placeholder="@lang('dashboard.search')...">
        </div>
        <ul class="p-0" style="max-height: 300px; overflow-y: auto;"
            @scroll.intersect="$event.target.scrollTop + $event.target.clientHeight >= ($event.target.scrollHeight - 50) ? loadMore() : null">
            <template x-for="(item, index) in options">
                {{-- <template x-if="!isSelected(item)"> --}}
                <li class="dropdown-item" :class="{ 'active': isSelected(item) }" :key="item?.id">
                    <button type="button" class="btn p-0 w-100 text-start" @click.prevent="select(item)"
                        x-html="item?.html || item?.label" :class="{ 'text-primary': isSelected(item) }">
                    </button>
                </li>
                {{-- </template> --}}
            </template>
        </ul>
        <div class="text-center w-100 dropdown-item" x-cloak x-show="!loading && !options.length" x-transition>
            <span class="text-muted">
                @lang('dashboard.no_results')
            </span>
        </div>
        <div class="text-center w-100 dropdown-item" x-cloak x-show="loading" x-transition>
            <span class="text-muted">
                <i class="fa fa-spinner fa-spin"></i>
                @lang('dashboard.login') ...
            </span>
        </div>

    </div>
</div>
@assets
    <script defer data-navigate-once src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
@endassets
