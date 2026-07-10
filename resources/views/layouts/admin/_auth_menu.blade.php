@php
  use App\Support\Locales;
  $auth = auth('admin')->user();
@endphp

<div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
  <!--begin::Menu wrapper-->
  <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
       data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
    <img src="{{ $auth->image_url }}" class="rounded-3" alt="user"/>
  </div>
  <!--begin::User account menu-->
  <div
    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
    data-kt-menu="true">
    <!--begin::Menu item-->
    <div class="menu-item px-3">
      <div class="menu-content d-flex align-items-center px-3">
        <!--begin::Avatar-->
        <div class="symbol symbol-50px me-5">
          <img alt="Logo" src="{{ $auth->image_url }}"/>
        </div>
        <!--end::Avatar-->
        <!--begin::Username-->
        <div class="d-flex flex-column">
          <div class="fw-bold d-flex align-items-center fs-5">{{$auth->name}}
            <span
              class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">{{$auth->getRoleNames()->first()}}</span>
          </div>
          <a href="#" class="fw-semibold text-muted text-hover-primary fs-7">{{$auth->email}}</a>
        </div>
        <!--end::Username-->
      </div>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu separator-->
    <div class="separator my-2"></div>
    <!--end::Menu separator-->
    <!--begin::Menu item-->
    <div class="menu-item px-5">
      <a href="{{route('dashboard.profile')}}" class="menu-link px-5">@lang('My Profile')</a>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu item-->
    <div class="menu-item px-5">
      <a href="{{route('dashboard.activities.my')}}" class="menu-link px-5">@lang('dashboard.my_activities')</a>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu separator-->
    <div class="separator my-2"></div>
    <!--end::Menu separator-->
    <div
      class="menu-item px-5"
      data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
      data-kt-menu-placement="{{$direction = 'rtl' ? 'left-start' : 'right-start'}}"
      data-kt-menu-offset="-15px, 0"
    >
      <a
        href="#"
        class="menu-link px-5">
        <span class="menu-title position-relative">
          @lang('dashboard.language')
          @php
            $currentLang = app()->getLocale();
            $currentLangFlag = asset('bootstrap/media/flags/'.Locales::flag($currentLang));
          @endphp
          <span class="fs-8 rounded bg-light px-3 py-2 position-absolute translate-middle-y top-50 end-0">{{Locales::native()}}
          <img class="w-15px h-15px rounded-1 ms-2" src="{{ $currentLangFlag }}" alt=""/></span>
        </span>
      </a>
      <!--begin::Menu sub-->
      <div class="menu-sub menu-sub-dropdown w-175px py-4">
        <!--begin::Menu item-->
        @foreach(Locales::all() as $localeCode => $properties)
          @php
            $flag = asset('bootstrap/media/flags/' . $properties['flag']);
            $langName = $properties['native'];
          @endphp
          <div class="menu-item px-3">
            <a
              href="{{ Route::localizedSwitcherUrl($localeCode) }}" @class(['menu-link d-flex px-5','active' => $localeCode == $currentLang])>
              <span class="symbol symbol-20px me-4">
                <img class="rounded-1" src="{{$flag}}" alt="{{$langName}}"/>
              </span>
              <span>{{$langName}}</span>
            </a>
          </div>

        @endforeach
      </div>
    </div>
    <div class="menu-item px-5">
      <a href="{{route('dashboard.logout')}}" class="menu-link px-5">@lang('dashboard.logout')</a>
    </div>
  </div>
</div>
