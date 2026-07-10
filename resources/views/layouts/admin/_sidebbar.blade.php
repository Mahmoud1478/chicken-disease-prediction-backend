<div id="kt_app_sidebar" class="app-sidebar flex-column">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <!--begin::Logo image-->
        <a data-navigate-once wire:navigate href="{{ route('admin.dashboard') }}" style="max-width: 100% ;height: 100px">
            <img alt="Logo" src="{{ asset('storage/' . settings()->get('general')?->get('light_logo')) }}" class="app-sidebar-logo-default img-fluid"/>
            <img alt="Logo" src="{{ asset('storage/' . settings()->get('general')?->get('dark_logo')) }}" class="app-sidebar-logo-minimize img-fluid"/>
        </a>

        <!--end::Sidebar toggle-->
    </div>
    <!--end::Logo-->
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
            <!--begin::Scroll wrapper-->
            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3"
                 x-data="{
                     init() {
                         this.setHeight();
                         window.addEventListener('resize', () => this.setHeight());

                         const position = localStorage.getItem('kt_sidebar_scroll');
                         if (position) {
                             this.$nextTick(() => { this.$el.scrollTop = position; });
                         }

                         this.$el.addEventListener('scroll', () => {
                             localStorage.setItem('kt_sidebar_scroll', this.$el.scrollTop);
                         });
                     },
                     setHeight() {
                         let height = window.innerHeight;

                         document.querySelectorAll('#kt_app_sidebar_logo, #kt_app_sidebar_footer').forEach(el => {
                             height -= el.offsetHeight;
                         });

                         const styles = window.getComputedStyle(this.$el);
                         const margin = parseFloat(styles.marginTop) + parseFloat(styles.marginBottom);

                         this.$el.style.height = (height - margin - 5) + 'px';
                     }
                 }">
                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
                     data-kt-menu="true" data-kt-menu-expand="false">

                    <div class="menu-item">
                        <a wire:navigate @class([
                            'menu-link',
                            'active' => Route::currentRouteNamed('admin.dashboard'),
                        ]) class="menu-link" href="{{ route('admin.dashboard') }}">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-element-11 fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                    <span class="path4"></span>
                                </i>
                            </span>
                            <span class="menu-title">@lang('dashboard.home')</span>
                        </a>
                    </div>
                    @canany(['list admins', 'list roles'])
                        <div class="menu-item pt-5">
                            <div class="menu-content">
                                <span
                                    class="menu-heading fw-bold text-uppercase fs-7">@lang('dashboard.administration')</span>
                            </div>
                        </div>
                        @can('list admins')
                            <div class="menu-item">
                                <a wire:navigate @class([
                                    'menu-link',
                                    'active' => Route::currentRouteNamed('admin.admins.*'),
                                ]) class="menu-link" href="{{ route('admin.admins.index') }}">
                                    <span class="menu-icon">
                                        <i class="ki-duotone ki-security-user fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </span>
                                    <span class="menu-title">@lang('dashboard.admins')</span>
                                </a>
                            </div>
                        @endcan
                        @can('list roles')
                            <div class="menu-item">
                                <a wire:navigate @class([
                                    'menu-link',
                                    'active' => Route::currentRouteNamed('admin.roles.*'),
                                ]) class="menu-link" href="{{ route('admin.roles.index') }}">
                                    <span class="menu-icon">
                                        <i class="ki-duotone ki-security-check fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                    </span>
                                    <span class="menu-title">@lang('dashboard.roles')</span>
                                </a>
                            </div>
                        @endcan
{{--                        @can('list pages')--}}
{{--                            <div class="menu-item">--}}
{{--                                <a wire:navigate @class([--}}
{{--                                    'menu-link',--}}
{{--                                    'active' => Route::currentRouteNamed('admin.pages.*'),--}}
{{--                                ]) class="menu-link" href="{{ route('admin.pages.index') }}">--}}
{{--                                    <span class="menu-icon">--}}
{{--                                        <i class="ki-duotone ki-document fs-2">--}}
{{--                                            <span class="path1"></span>--}}
{{--                                            <span class="path2"></span>--}}
{{--                                        </i>--}}
{{--                                    </span>--}}
{{--                                    <span class="menu-title">@lang('dashboard.pages')</span>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        @endcan--}}
                    @endcanany
                    @canany([ 'list users'])
                        <div class="menu-item pt-5">
                            <div class="menu-content">
                                <span
                                    class="menu-heading fw-bold text-uppercase fs-7">@lang('dashboard.members')</span>
                            </div>
                        </div>
                        @can('list users')
                            <div class="menu-item">
                                <a wire:navigate @class([
                                'menu-link',
                                'active' => Route::currentRouteNamed('admin.users.*'),
                            ]) class="menu-link" href="{{ route('admin.users.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-people fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                    </i>
                                </span>
                                    <span class="menu-title">@lang('dashboard.users')</span>
                                </a>
                            </div>
                        @endcan
                    @endcanany
                    <div class="menu-item pt-5">
                        <div class="menu-content">
                                <span
                                    class="menu-heading fw-bold text-uppercase fs-7">@lang('dashboard.settings.title')</span>
                        </div>
                    </div>
                    @foreach(array_keys(config('settings')) as $tab)
                        <div class="menu-item">
                            <a wire:navigate @class([
                            'menu-link',
                            'active' => request()->routeIs('admin.settings.index') && request()->route('tab') === $tab,
                        ]) class="menu-link"
                               href="{{ route('admin.settings.index', ['tab' => $tab]) }}">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-gear fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </span>
                                <span class="menu-title">@lang('dashboard.settings.'.$tab)</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<!--begin::Sidebar overlay-->
<div id="kt_app_sidebar_overlay" class="drawer-overlay d-lg-none" style="display: none;"></div>
<!--end::Sidebar overlay-->


