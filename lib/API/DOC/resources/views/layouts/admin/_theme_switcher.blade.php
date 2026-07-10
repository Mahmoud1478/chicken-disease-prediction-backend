
<div class="app-navbar-item ms-1 ms-md-4">
    <x-dropdown width="w-150px"
        contentClasses="py-4 menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold fs-base">
        <x-slot name="trigger">
            <button
                class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px">
                <i class="ki-duotone ki-night-day theme-light-show fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                    <span class="path5"></span>
                    <span class="path6"></span>
                    <span class="path7"></span>
                    <span class="path8"></span>
                    <span class="path9"></span>
                    <span class="path10"></span>
                </i>
                <i class="ki-duotone ki-moon theme-dark-show fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </button>
        </x-slot>

        <x-slot name="content">
            <!-- Light Mode -->
            <x-dropdown-link @click.prevent="$store.theme.mode = 'light'"
                x-bind:class="{ 'active': $store.theme.mode === 'light' }">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-night-day fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                        <span class="path5"></span>
                        <span class="path6"></span>
                        <span class="path7"></span>
                        <span class="path8"></span>
                        <span class="path9"></span>
                        <span class="path10"></span>
                    </i>
                </span>
                <span class="menu-title">@lang('dashboard.light_mode')</span>
            </x-dropdown-link>

            <!-- Dark Mode -->
            <x-dropdown-link href="#" @click.prevent="$store.theme.mode = 'dark'"
                x-bind:class="{ 'active': $store.theme.mode === 'dark' }">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-moon fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </span>
                <span class="menu-title">@lang('dashboard.dark_mode')</span>
            </x-dropdown-link>

            <!-- System Mode -->
            <x-dropdown-link href="#" @click.prevent="$store.theme.mode = 'system'"
                x-bind:class="{ 'active': $store.theme.mode === 'system' }">
                <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-duotone ki-screen fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                    </i>
                </span>
                <span class="menu-title">@lang('dashboard.system')</span>
            </x-dropdown-link>
        </x-slot>
    </x-dropdown>
</div>
