<?php

use App\Livewire\Actions\Logout;
use App\Models\Admin;
use App\Support\Locales;
use Livewire\Component;

new class extends Component
{
    public Admin $auth;

    public function mount(): void
    {
        $this->auth = auth('admin')->user();
    }

    public function logout()
    {
        return app(Logout::class)('admin', route('admin.login'));
    }


}; ?>

<div class="ms-1 ms-md-4 position-relative admin-auth-menu-container" id="custom_admin_auth_menu_toggle"
     x-data="{ open: false }" wire:ignore>

    <!--begin::Menu wrapper-->
    <div class="admin-auth-symbol" @click="open = !open">
        <img src="{{ $auth->image_url }}" alt="user" />
    </div>

    <!--begin::User account menu-->
    <div class="admin-auth-dropdown" x-show="open" @click.outside="open = false"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95"
         style="display: none;"> <!-- x-show will toggle display -->

        <!--begin::Menu item-->
        <div class="admin-auth-item">
            <div class="admin-auth-content">
                <!--begin::Avatar-->
                <div class="admin-auth-avatar">
                    <img alt="Logo" src="{{ $auth->image_url }}" />
                </div>
                <!--end::Avatar-->
                <!--begin::Username-->
                <div class="admin-auth-username">
                    <div class="admin-auth-name">{{ $auth->name }}
                        <span class="admin-auth-badge">{{ $auth->getRoleNames()->first() }}</span>
                    </div>
                    <a href="#" class="admin-auth-email">{{ $auth->email }}</a>
                </div>
                <!--end::Username-->
            </div>
        </div>
        <!--end::Menu item-->

        <!--begin::Menu separator-->
        <div class="admin-auth-separator"></div>
        <!--end::Menu separator-->

        <!--begin::Menu item-->
        <div class="admin-auth-item">
            <a wire:navigate href="{{ route('admin.profile') }}" class="admin-auth-link">@lang('dashboard.profile')</a>
        </div>
        <!--end::Menu item-->

        <!--begin::Menu separator-->
        <div class="admin-auth-separator"></div>
        <!--end::Menu separator-->

        <div class="admin-auth-item position-relative" x-data="{ langOpen: false }">
            <a href="#" class="admin-auth-link" @click.prevent="langOpen = !langOpen">
                <span class="position-relative w-100">
                    @lang('dashboard.language')
                    @php
                        $currentLang = app()->getLocale();
                        $currentLangFlag = asset('bootstrap/media/flags/'.Locales::flag($currentLang));
                    @endphp
                    <span
                        class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0 d-flex align-items-center">
                        {{ Locales::native() }}
                        <img class="w-15px h-15px rounded-1 ms-2" src="{{ $currentLangFlag }}" alt="" />
                    </span>
                </span>
            </a>

            <!--begin::Menu sub-->
            <div class="admin-auth-lang-dropdown" x-show="langOpen" @click.outside="langOpen = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translateY(10px)" x-transition:enter-end="opacity-100 translateY(0)"
                 x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 translateY(0)"
                 x-transition:leave-end="opacity-0 translateY(10px)" style="display: none;">

                <!--begin::Menu item-->
                @foreach (Locales::all() as $localeCode => $properties)
                    @php
                        $flag = asset('bootstrap/media/flags/'.$properties['flag']);
                        $langName = $properties['native'];
                        $isActive = $localeCode === $currentLang;
                    @endphp
                    <div class="admin-auth-item">
                        <a href="{{ Route::localizedSwitcherUrl($localeCode) }}"
                           class="admin-auth-link {{ $isActive ? 'admin-auth-link-active' : '' }}">
                            <span class="symbol symbol-20px me-4">
                                <img class="rounded-1" style="width: 20px;" src="{{ $flag }}" alt="{{ $langName }}" />
                            </span>
                            <span>{{ $langName }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-auth-item">
            <a href="#" class="admin-auth-link" wire:click.prevent="logout()">@lang('dashboard.logout')</a>
        </div>
    </div>
</div>
