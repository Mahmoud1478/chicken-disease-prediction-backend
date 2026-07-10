@php
    $locale = app()->getLocale();
    $direction = $locale === 'ar' ? 'rtl' : 'ltr';
@endphp
<!DOCTYPE html>
<html lang="{{$locale}}" dir="{{$direction}}" style="direction: {{$direction}};">

<head>
    <base href="{{url('/')}}" />
    <title>{{ $title ?? config('app.name') }}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="{{$locale}}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{config('app.name')}}" />
    <meta property="og:url" content="https://www.tqniait.com" />
    <meta property="og:site_name" content="{{config('app.name')}} by Tqnia it" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link data-navigate-once rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <!--begin::Fonts(mandatory for all pages)-->
    <link data-navigate-once rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used for this page only)-->
    @stack('page-styles')
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link data-navigate-once href="{{ asset('bootstrap/plugins/global/plugins.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    @if($direction === 'rtl')
        <link data-navigate-once href="{{ asset('bootstrap/css/style.bundle.rtl.css') }}" rel="stylesheet"
            type="text/css" />
    @else
        <link data-navigate-once href="{{ asset('bootstrap/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    @endif
    <style data-navigate-once>
        body {
            background-image: url('{{asset('/bootstrap/media/auth/bg10.jpeg')}}');
        }

        [data-bs-theme="dark"] body {
            background-image: url('{{asset('bootstrap/media/auth/bg10-dark.jpeg')}}');
        }
    </style>
    @livewireStyles
    <!--end::Global Stylesheets Bundle-->
    <script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">

    <div class="d-flex flex-column flex-root p-5" id="kt_app_root">
        {{$slot}}
    </div>

    @include('livewire-utils.notification')
    @include('livewire-utils.directives')


    <!--begin::Javascript-->
    {{--
    <script>var hostUrl = "{{ asset('bootstrap/') }}";</script>--}}
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script data-navigate-once src="{{ asset('bootstrap/plugins/global/plugins.bundle.js') }}"></script>
    <script data-navigate-once src="{{ asset('bootstrap/js/scripts.bundle.js') }}"></script>
    {{--
    <script>$.fn.select2.defaults.set("dir", '{{$direction}}');</script>--}}
    <!--end::Global Javascript Bundle-->
    <!--begin::Vendors Javascript(used for this page only)-->

    @livewireScripts
    @livewireScriptConfig
    @stack('page-js')
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>
