@php
    use App\Support\Locales;
    use Livewire\Livewire;
    $locale = app()->getLocale();
    $direction = Locales::direction();
    $prefix = Livewire::getUriPrefix();

    $themeMode = in_array(request()->cookie('theme'), ['light', 'dark', 'system'], true)
        ? request()->cookie('theme')
        : 'system';
    $themeValue = in_array(request()->cookie('theme_value'), ['light', 'dark'], true)
        ? request()->cookie('theme_value')
        : 'dark';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $direction }}" style="direction: {{ $direction }};"
    data-bs-theme-mode="{{ $themeMode }}"
    data-bs-theme="{{ $themeValue }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="uriPrefix" content="{{ $prefix }}" data-uri-prefix="{{ $prefix }}">
    <base href="{{ url('/') }}" />
    <title>{{ $title ?? config('app.name') }}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <meta property="og:locale" content="{{ $locale }}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ config('app.name') }}-{{ $title ?? '' }}" />
    <meta property="og:url" content="https://www.tqniait.com" />
    <meta property="og:site_name" content="{{ config('app.name') }} by Tqnia it" />

    <link data-navigate-once rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <link data-navigate-once rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    @if ($locale === 'ar')
        <link data-navigate-once rel="preconnect" href="https://fonts.googleapis.com" />
        <link data-navigate-once rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link data-navigate-once rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" />
    @endif
    @stack('page-styles')
    <link data-navigate-once rel="stylesheet" href="{{ asset('bootstrap/plugins/global/plugins.bundle.css') }}" />

    @if ($direction === 'rtl')
        <link data-navigate-once rel="stylesheet" href="{{ asset('bootstrap/css/style.bundle.rtl.css') }}" />
    @else
        <link data-navigate-once rel="stylesheet" href="{{ asset('bootstrap/css/style.bundle.css') }}" />
    @endif
    <link data-navigate-once rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />
    <style>
        html[dir='rtl'] .select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after {
            right: auto !important;
            left: 1.25em !important;
        }

        html[dir='rtl'] .select2-container--bootstrap5 .select2-selection--multiple .select2-selection__rendered .select2-selection__choice .select2-selection__choice__remove {
            left: 0.5em !important;
        }

        html[dir='rtl'] .select2-container--bootstrap5 .select2-selection__clear {
            left: 3rem !important;
            right: auto !important;
        }
    </style>
    <link data-navigate-once rel="stylesheet" href="{{ asset('assets/css/admin-auth-menu.css') }}">
    <link data-navigate-once rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}">
    <style>
        div:where(.swal2-container) div:where(.swal2-validation-message) {
            background-color: transparent !important;
            color: var(--bs-danger) !important;
        }
    </style>
    @stack('css')
    @livewireStyles

</head>


<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">

    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <!--begin::Page-->
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!--begin::Header-->
            <div id="kt_app_header" class="app-header" data-kt-sticky="true"
                data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize"
                data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
                <!--begin::Header container-->
                <div class="app-container container-fluid d-flex align-items-stretch justify-content-between"
                    id="kt_app_header_container">
                    <!--begin::Sidebar mobile toggle-->
                    <div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
                        <div class="btn btn-icon btn-active-color-primary w-35px h-35px"
                            id="kt_app_sidebar_mobile_toggle">
                            <i class="ki-duotone ki-abstract-14 fs-2 fs-md-1">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                    </div>
                    <!--end::Sidebar mobile toggle-->
                    <!--begin::Mobile logo-->
                    <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                        <a href="{{ route('admin.dashboard') }}" class="d-lg-none">
                            <img alt="Logo" src="{{ asset('logo.png') }}" class="h-30px" />
                        </a>
                    </div>
                    <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1"
                        id="kt_app_header_wrapper">

                        <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true"
                            data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}"
                            data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end"
                            data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true"
                            data-kt-swapper-mode="{default: 'append', lg: 'prepend'}"
                            data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                        </div>

                        <div class="app-navbar flex-shrink-0">

                            {{-- @include('administration.metronic8.layout._notifications') --}}
                            @include('layouts.admin._theme_switcher')
                            <livewire:admin.auth-menu />

                        </div>
                        <!--end::Navbar-->
                    </div>
                    <!--end::Header wrapper-->
                </div>
                <!--end::Header container-->
            </div>
            <!--end::Header-->
            <!--begin::Wrapper-->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <!--begin::Sidebar-->
                @include('layouts.admin._sidebbar')
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack flex-wrap gap-3">
                                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                                    <h1
                                        class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                                        {{ $pageTitle ?? '' }}
                                    </h1>
                                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                        {{ $breadcrumb ?? '' }}
                                    </ul>
                                </div>
                                <div class="d-flex align-items-center gap-2 gap-lg-3">
                                        {{ $topButtons ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                    @include('layouts.admin._footer')
                    <!--end::Footer-->
                </div>
                <!--end:::Main-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>


    <script data-navigate-once src="{{ asset('bootstrap/plugins/global/plugins.bundle.js') }}"></script>
    <script data-navigate-once src="{{ asset('bootstrap/js/scripts.bundle.js') }}"></script>
    <script data-navigate-once src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    @include('livewire-utils.notification')
    @include('livewire-utils.directives')
    <script data-navigate-once>
        $.fn.select2.defaults.set("dir", '{{ $direction }}');
    </script>
    <script data-navigate-once>
        function initMobileSidebar() {
            const sidebar = document.getElementById('kt_app_sidebar');
            const toggle = document.getElementById('kt_app_sidebar_mobile_toggle');
            const overlay = document.getElementById('kt_app_sidebar_overlay');
            const menuWrapper = document.getElementById('kt_app_sidebar_menu_wrapper');
            if (!sidebar || !toggle || !overlay || !menuWrapper) {
                return;
            }

            if (toggle.dataset.sidebarBound) {
                return;
            }
            toggle.dataset.sidebarBound = 'true';

            const store = Alpine.store('sidebar');

            Alpine.effect(() => {
                const isMobile = store.isMobile;
                const open = store.open;

                sidebar.classList.toggle('drawer', isMobile);
                sidebar.classList.toggle('drawer-start', isMobile);
                sidebar.classList.toggle('drawer-on', isMobile && open);
                sidebar.style.zIndex = isMobile ? '110' : '';
                overlay.style.zIndex = '109';
                overlay.style.display = isMobile && open ? 'block' : 'none';
                document.body.setAttribute('data-kt-drawer', isMobile && open ? 'on' : 'off');
            });

            toggle.addEventListener('click', () => store.toggle());
            overlay.addEventListener('click', () => store.close());
            menuWrapper.addEventListener('click', () => {
                if (store.isMobile) {
                    store.close();
                }
            });
        }

        document.addEventListener('livewire:navigated', initMobileSidebar);

        document.addEventListener('alpine:init', () => {
            Alpine.store('sidebar', {
                open: false,
                isMobile: window.innerWidth < 992,
                init() {
                    window.addEventListener('resize', () => {
                        this.isMobile = window.innerWidth < 992;
                        if (!this.isMobile) {
                            this.open = false;
                        }
                    });
                },
                toggle() {
                    this.open = !this.open;
                },
                close() {
                    this.open = false;
                },
            });
            initMobileSidebar();
            Alpine.store('theme', {
                mode: {!! json_encode($themeMode, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                value: {!! json_encode($themeValue, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!},
                init() {
                    Alpine.effect(() => {
                        this._updateTheme()
                    })
                },
                _updateTheme() {
                    if (this.mode === 'system') {
                        this.value = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                            'light';
                    } else {
                        this.value = this.mode;
                    }
                    // set cookie for theme mode
                    document.cookie = `theme=${this.mode}; path=/; max-age=31536000; SameSite=Lax; Secure`;
                    document.cookie =
                        `theme_value=${this.value}; path=/; max-age=31536000; SameSite=Lax; Secure`;

                    document.documentElement.setAttribute("data-kt-theme-mode-switching", "true");

                    // Set mode to the target document.documentElement
                    document.documentElement.setAttribute("data-bs-theme-mode", this.mode);
                    document.documentElement.setAttribute("data-bs-theme", this.value);
                    setTimeout(function () {
                        document.documentElement.removeAttribute("data-kt-theme-mode-switching");
                    }, 300);
                }
            });
            Alpine.store('notifications', {
                count: 0,
                items: [],
                personal_unreadCount: 0,
                personal_items: [],
                init() {

                },
                setItems(items) {
                    this.items = items;
                    this.updateUnreadCount();
                },

                setPersonalItems(notifications) {
                    this.personal_items = notifications;
                    this.updatePersonalUnreadCount();
                },

                getItems() {
                    return this.items;
                },
                getPersonalItems() {
                    return this.personal_items;
                },
                add(item) {
                    this.items = [
                        item,
                        ...this.items,
                    ]
                    this.updateUnreadCount();
                },
                addPersonalNotification(notification) {
                    this.personal_items = [
                        notification,
                        ...this.personal_items,
                    ]
                    this.updatePersonalUnreadCount();
                },
                remove(item) {
                    this.items = this.items.filter(i => i !== item);
                    this.updateUnreadCount();
                },
                clear() {
                    this.items = [];
                    this.updateUnreadCount();
                },
                markAllAsRead() {
                    this.items = this.items.map(i => {
                        i.read_at = new Date().toISOString();
                        return i;
                    });
                    this.updateUnreadCount();
                },
                markAsRead(item) {
                    this.items = this.items.map(i => {
                        if (i === item) {
                            i.read_at = new Date().toISOString();
                        }
                        return i;
                    });
                    this.updateUnreadCount();
                },
                toast({
                    icon = 'info',
                    title,
                    body
                } = {}) {
                    const op = {
                        rtl: {{ Locales::direction() === 'rtl' ? 'true' : 'false' }},
                        position: "{{ Locales::direction() === 'rtl' ? 'top-left' : 'top-right' }}",
                        autoClose: 5000,
                        hideProgressBar: false,
                        closeOnClick: true,
                        pauseOnHover: true,
                        draggable: true,
                        progress: true,
                    }
                    toastr[icon](body, title, op);
                },
                swal({
                    icon = 'info',
                    title,
                    body
                } = {}) {
                    Swal.fire({
                        title: title,
                        text: body,
                        icon: icon,
                        confirmButtonText: '@lang('dashboard.ok')'
                    });
                },
                hasAnyUnread() {
                    return this.count > 0;
                },
                updateUnreadCount() {
                    this.count = this.items.filter(i => !i.read_at).length;
                },
                updatePersonalUnreadCount() {
                    this.personal_unreadCount = this.personal_items.filter(i => !i.read_at).length;
                },
                makeOnline(user) { },
                makeOffline(user) { },
                async loadCompanyNotifications() { },
                async loadPersonalNotifications() { },
                getPersonalIcon(notification) {
                    switch (notification.icon) {
                        case 'info':
                            return 'ki-duotone ki-information fs-2 text-info';
                        case 'success':
                            return 'ki-duotone ki-check fs-2 text-success';
                        case 'warning':
                            return 'ki-duotone ki-exclamation fs-2 text-warning';
                        case 'error':
                            return 'ki-duotone ki-cross fs-2 text-danger';
                        default:
                            return 'ki-duotone ki-bell fs-2 text-primary';
                    }
                },
                confirmAction(callback, message = '{{ trans('dashboard.are_you_sure') }}') {
                    new Swal({
                        text: message,
                        icon: "warning",
                        cancelButtonText: "@lang('dashboard.cancel')",
                        showCancelButton: true,
                        confirmButtonText: '@lang('dashboard.yes')',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (callback && typeof callback == 'function') {
                                callback();
                            }
                        }
                    })
                },
            });


            Alpine.data('cardActions', () => ({
                toggleFn: null,
                closeFn: null,
                menuFn: null,
                init() {
                    this.toggleFn = (event) => {
                        this.toggleDropdown(event);
                    };
                    this.closeFn = (event) => {
                        if (!this.$refs.dropdownBtn.contains(event.target) && !this.$refs.menu
                            .contains(event.target)) {
                            this.closeDropdown(event);
                        }
                    };
                    this.menuFn = (event) => {
                        event.stopPropagation();
                    };
                    window.addEventListener('mousedown', this.closeFn);
                    this.$refs.dropdownBtn.addEventListener('click', this.toggleFn);
                    this.$refs.menu.addEventListener('click', this.menuFn)
                },
                destroy() {
                    window.removeEventListener('mousedown', this.closeFn);
                    this.$refs.dropdownBtn.removeEventListener('click', this.toggleFn);
                    this.$refs.menu.removeEventListener('click', this.menuFn);
                },
                toggleDropdown(event) {
                    event.preventDefault();
                    event.stopPropagation();

                    const menu = this.$refs.menu;
                    if (menu.classList.contains('show')) {
                        menu.classList.remove('show');
                    } else {
                        menu.classList.add('show');
                    }
                },
                closeDropdown(event) {
                    const menu = this.$refs.menu;
                    if (menu.classList.contains('show')) {
                        menu.classList.remove('show');
                    }
                }
            }));

            Alpine.data('tableAction', () => ({
                open: false,
                toggle() {
                    this.open = !this.open;
                },
                close() {
                    this.open = false;
                },
                isOpen() {
                    return this.open;
                },
                show() {
                    this.open = true;
                }
            }))

        });
    </script>
    @livewireScripts
    @livewireScriptConfig

    @stack('page-js')
</body>

</html>
