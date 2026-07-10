<?php

use App\Support\Locales;
use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component {
    use InteractWithNotifications;

    #[Rule(['required', 'email'])]
    public ?string $email = null;
    #[Rule(['required', 'string', 'min:6'])]
    public ?string $password = null;

    public bool $remember = true;

    public function login(): void
    {
        $this->validate();

        if (auth('admin')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $auth = auth('admin')->user();
            $this->alertSuccess(__('auth.login_successful'));
            $this->redirectIntended(route('admin.dashboard'));
        } else {
            $this->alertError(__('auth.failed'));
        }
    }
};
?>

<div class="d-flex flex-column flex-lg-row flex-column-fluid">
    <!--begin::Aside-->
    <div class="d-flex flex-lg-row-fluid position-relative overflow-hidden">
        <!--begin::Background Gradient-->
        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); opacity: 0.05;"></div>

        <!--begin::Content-->
        <div class="d-flex flex-center flex-column pb-0 pb-lg-10 p-5 p-lg-10 w-100 position-relative">
            <!--begin::Logo Container-->
            <div class="logo-elegant-container mb-8 position-relative" style="animation: fadeInUp 0.8s ease-out;">

                <!--begin::Decorative Frame-->
                <div class="decorative-frame position-relative d-inline-block p-8">
                    <!--begin::Corner Decorations-->
                    <div class="corner-decoration corner-tl"></div>
                    <div class="corner-decoration corner-tr"></div>
                    <div class="corner-decoration corner-bl"></div>
                    <div class="corner-decoration corner-br"></div>

                    <!--begin::Logo Image-->
                    <div class="logo-wrapper position-relative">
                        <img class="theme-light-show logo-image" src="{{ asset('logo.png') }}" alt="logo"
                            style="max-width: 280px; height: auto; filter: drop-shadow(0 10px 30px rgba(0,0,0,0.1));" />
                        <img class="theme-dark-show logo-image" src="{{ asset('logo.png') }}" alt="logo"
                            style="max-width: 280px; height: auto; filter: drop-shadow(0 10px 30px rgba(255,255,255,0.1));" />
                    </div>
                    <!--end::Logo Image-->
                </div>
                <!--end::Decorative Frame-->
            </div>
            <!--end::Logo Container-->

            <!--begin::Text-->
            <div class="login-aside-text text-center px-5 px-lg-10" style="animation: fadeInUp 0.8s ease-out 0.2s backwards;">
                <div class="text-gray-700 fs-5 fw-semibold lh-lg" style="max-width: 500px;">
                    @lang('dashboard.login_paragraph')
                </div>
            </div>
            <!--end::Text-->
        </div>
        <!--end::Content-->
    </div>
    <!--begin::Aside-->
    <!--begin::Body-->
    <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-5 p-md-10 p-lg-12">
        <!--begin::Wrapper-->
        <div class="bg-body d-flex flex-column flex-center rounded-4 w-100 w-md-600px p-5 p-md-10">
            <!--begin::Content-->
            <div class="d-flex flex-center flex-column align-items-stretch h-lg-100 w-md-400px">
                <!--begin::Wrapper-->
                <div class="d-flex flex-center flex-column flex-column-fluid pb-15 pb-lg-20">
                    <!--begin::Form-->
                    <form class="form w-100" wire:submit.prevent="login()">
                        <div class="text-center mb-11">
                            <h1 class="text-gray-900 fw-bolder mb-3">@lang('dashboard.login')</h1>
                        </div>
                        <div class="fv-row mb-8">
                            <input type="email" placeholder="@lang('dashboard.email')" name="email" autocomplete="off"
                                wire:model="email" @class([
                                    'form-control bg-transparent',
                                    'border-danger' => $errors->has('email'),
                                ]) />
                            @error('email')
                                <p class="text-danger pt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="fv-row mb-3">

                            <input type="password" placeholder="@lang('dashboard.password')" name="password" autocomplete="off"
                                wire:model="password" @class([
                                    'form-control bg-transparent',
                                    'border-danger' => $errors->has('email'),
                                ]) />
                            @error('password')
                                <p class="text-danger pt-1">{{ $message }}</p>
                            @enderror

                        </div>
                        <div class="d-grid mb-10">
                            <x-livewire-submit-btn type="submit" class="btn btn-primary">
                                @lang('dashboard.login')
                            </x-livewire-submit-btn>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Wrapper-->
                <!--begin::Footer-->
                <div class="d-flex flex-stack">
                    <!--begin::Languages-->
                    <div class="me-10">
                        <!--begin::Toggle-->
                        @php
                            $currentLang = app()->getLocale();
                            $currentLangFlag = asset('bootstrap/media/flags/'.Locales::flag($currentLang));
                        @endphp
                        <button class="btn btn-flex btn-link btn-color-gray-700 btn-active-color-primary rotate fs-base"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start"
                            data-kt-menu-offset="0px, 0px">
                            <img data-kt-element="current-lang-flag" class="w-20px h-20px rounded me-3"
                                src="{{ $currentLangFlag }}" alt="" />
                            <span data-kt-element="current-lang-name"
                                class="me-1">{{ Locales::native() }}</span>
                            <i class="ki-duotone ki-down fs-5 text-muted rotate-180 m-0"></i>
                        </button>
                        <!--end::Toggle-->
                        <!--begin::Menu-->
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-4 fs-7"
                            data-kt-menu="true" id="kt_auth_lang_menu">
                            @if (Route::current()?->getName())
                                @foreach (Locales::all() as $localeCode => $properties)
                                    @php
                                        $flag = asset('bootstrap/media/flags/' . $properties['flag']);
                                        $langName = $properties['native'];
                                    @endphp
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <a href="{{ Route::localizedSwitcherUrl($localeCode) }}"
                                            class="menu-link d-flex px-5" data-kt-lang="{{ $langName }}">
                                            <span class="symbol symbol-20px me-4">
                                                <img data-kt-element="lang-flag" class="rounded-1" src="{{ $flag }}"
                                                    alt="{{ $langName }}" />
                                            </span>
                                            <span data-kt-element="lang-name">{{ $langName }}</span>
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <!--end::Menu-->
                    </div>
                    <!--end::Languages-->

                    <!--begin::Theme switcher-->
                    @include('layouts.admin._theme_switcher')
                    <!--end::Theme switcher-->
                </div>
                <!--end::Footer-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Body-->
</div>
<style>
    /* Elegant Logo Styling */
    .logo-elegant-container {
        perspective: 1000px;
    }

    .decorative-frame {
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 2px solid rgba(102, 126, 234, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .theme-dark-show~.decorative-frame,
    [data-bs-theme="dark"] .decorative-frame {
        background: rgba(30, 30, 40, 0.5);
        border-color: rgba(118, 75, 162, 0.3);
    }

    .decorative-frame:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
        border-color: rgba(102, 126, 234, 0.4);
    }

    /* Corner Decorations */
    .corner-decoration {
        position: absolute;
        width: 40px;
        height: 40px;
        border: 3px solid;
        border-image: linear-gradient(135deg, #667eea, #764ba2) 1;
    }

    .corner-tl {
        top: -2px;
        left: -2px;
        border-right: none;
        border-bottom: none;
        border-top-left-radius: 8px;
    }

    .corner-tr {
        top: -2px;
        right: -2px;
        border-left: none;
        border-bottom: none;
        border-top-right-radius: 8px;
    }

    .corner-bl {
        bottom: -2px;
        left: -2px;
        border-right: none;
        border-top: none;
        border-bottom-left-radius: 8px;
    }

    .corner-br {
        bottom: -2px;
        right: -2px;
        border-left: none;
        border-top: none;
        border-bottom-right-radius: 8px;
    }

    /* Logo Image Styling */
    .logo-wrapper {
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .decorative-frame:hover .logo-wrapper {
        transform: scale(1.05);
    }

    .logo-image {
        display: block;
        transition: filter 0.3s ease;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.8;
        }
    }

    /* Responsive Design */
    @media (max-width: 991.98px) {
        .decorative-frame {
            padding: 2rem !important;
        }

        .logo-image {
            max-width: 200px !important;
        }

        .corner-decoration {
            width: 30px;
            height: 30px;
        }
    }

    @media (max-width: 575.98px) {
        .decorative-frame {
            padding: 1.5rem !important;
        }

        .logo-image {
            max-width: 140px !important;
        }

        .corner-decoration {
            width: 25px;
            height: 25px;
            border-width: 2px;
        }

        /* Hide marketing paragraph on tiny screens to keep the form above the fold */
        .login-aside-text {
            display: none;
        }

        /* Trim the aside so the form isn't pushed far down */
        .logo-elegant-container {
            margin-bottom: 1rem !important;
        }
    }

    /* Disable the lift-on-hover transform on touch devices (avoids sticky hover) */
    @media (hover: none) {
        .decorative-frame:hover {
            transform: none;
            box-shadow: none;
        }

        .decorative-frame:hover .logo-wrapper {
            transform: none;
        }
    }
</style>
