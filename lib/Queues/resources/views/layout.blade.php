<!DOCTYPE html>
@php
  $dir =  in_array(app()->getLocale(),['ar','he']) ? 'rtl' : 'ltr';
@endphp
<html dir="{{$dir}}" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', config('app.name', 'Laravel'))</title>
  <link data-navigate-once rel="stylesheet" href="{{asset('app-queues/bootstrap-icons/bootstrap-icons.css')}}">
  <!-- Bootstrap CSS -->
  @if($dir === 'rtl')
    <link data-navigate-once href="{{ asset('app-queues/css/bootstrap.rtl.min.css') }}" rel="stylesheet">
  @else
    <link data-navigate-once href="{{ asset('app-queues/css/bootstrap.min.css') }}" rel="stylesheet">
  @endif
  <link data-navigate-once href="{{ asset('app-queues/css/sweetalert2.css') }}" rel="stylesheet">
  <link data-navigate-once href="{{ asset('app-queues/css/sweatalert2-theme.css') }}" rel="stylesheet">
  <link data-navigate-once href="{{ asset('app-queues/css/custom-theme.css') }}" rel="stylesheet">

  @livewireStyles
  @stack('styles')
</head>
<body>
<!-- Header -->
<header class="text-white shadow-sm">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ url('/') }}">
        {{ config('app.name', 'Laravel') }}
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a wire:navigate
               @class(['nav-link', 'active' => \Illuminate\Support\Facades\Route::currentRouteNamed('app-queues.index')])
               href="{{route('app-queues.index')}}">{{ __('app-queues::queue.dashboard') }}</a>
          </li>
          <li class="nav-item">
            <a
              wire:navigate
              @class(['nav-link', 'active' => \Illuminate\Support\Facades\Route::currentRouteNamed('app-queues.pending.index')])
              href="{{route('app-queues.pending.index')}}">{{ __('app-queues::queue.pending') }}</a>
          </li>
          <li class="nav-item">
            <a
              wire:navigate
              @class(['nav-link', 'active' => \Illuminate\Support\Facades\Route::currentRouteNamed('app-queues.running.index')])
              href="{{route('app-queues.running.index')}}">{{ __('app-queues::queue.running') }}</a>
          </li>
          <li class="nav-item">
            <a
              wire:navigate
              @class(['nav-link', 'active' => \Illuminate\Support\Facades\Route::currentRouteNamed('app-queues.failed.index')])
              href="{{route('app-queues.failed.index')}}">{{ __('app-queues::queue.failed') }}</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<!-- Main Content -->
<main class="py-4">
  <div class="container-fluid">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    <div class="container">
      {{$slot}}
    </div>
  </div>
</main>

<!-- Footer -->
<footer class="bg-light text-center text-muted py-3 mt-5">
  <div class="container-fluid">
    <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}
      . {{ __('app-queues::queue.all_rights_reserved') }}</p>
  </div>
</footer>
<!-- Bootstrap JS Bundle with Popper -->
<script data-navigate-once src="{{asset('app-queues/js/bootstrap.bundle.min.js')}}" wire:navigate></script>
<script data-navigate-once src="{{asset('app-queues/js/sweetalert2.min.js')}}" wire:navigate></script>
@livewireScripts
<script data-navigate-once>
  document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
      mode: '{{request()->cookie('theme','system')}}',
      value: '{{request()->cookie('theme_value','dark')}}',
      init() {
        Alpine.effect(() => {
          this._updateTheme()
        })
      },
      _updateTheme() {
        if (this.mode === 'system') {
          this.value = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        } else {
          this.value = this.mode;
        }
        console.log('Theme updated to:', this.value);
        // set cookie for theme mode
        document.cookie = `theme=${this.mode}; path=/; max-age=31536000; SameSite=Lax; Secure`;
        document.cookie = `theme_value=${this.value}; path=/; max-age=31536000; SameSite=Lax; Secure`;

        document.documentElement.setAttribute("data-kt-theme-mode-switching", "true");

        // Set mode to the target document.documentElement
        document.documentElement.setAttribute("data-bs-theme-mode", this.mode);
        document.documentElement.setAttribute("data-bs-theme", this.value);
        setTimeout(function () {
          document.documentElement.removeAttribute("data-kt-theme-mode-switching");
        }, 300);
      }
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
          if (!this.$refs.dropdownBtn.contains(event.target) && !this.$refs.menu.contains(event.target)) {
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
<script data-navigate-once>
  document.addEventListener('livewire:initialized', () => {
    window.Livewire.on('alert', function (data) {
      new Swal({
        title: data.title ?? '',
        text: data.message,
        timer: 2000,
        icon: data.type || data.icon,
        confirmButtonText: '@lang('dashboard.yes')',
        showCancelButton: false,
        showCloseButton: true,
      })
    })
    window.Livewire.on('redirect', function ($data) {
      setTimeout(function () {
        window.location.href = $data.route;
      }, $data.after)
    })

  })
</script>
<script data-navigate-once>
  document.addEventListener('livewire:init', function () {
    window.Livewire.directive('confirm-click', ({el, directive, component, cleanup}) => {
      let [message, callback] = directive.expression.split('|')
      let onClick = async e => {
        e.preventDefault()
        e.stopImmediatePropagation()
        new Swal({
          text: message,
          icon: "warning",
          cancelButtonText: "@lang('dashboard.cancel')",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: '@lang('dashboard.yes')',
        }).then((result) => {
          if (result.isConfirmed) {
            let [method, args] = callback.split('(')
            args = (args || '').replace(')', '').replace("'", '').replace("'", '').split(',').map(x => x.trim())
            // .filter(x => x)
            component.$wire.call(method.trim(), ...args)
          }
        })
      }

      el.addEventListener('click', onClick, {capture: true})

      // Register any cleanup code inside `cleanup()` in the case
      // where a Livewire component is removed from the DOM while
      // the page is still active.
      cleanup(() => {
        el.removeEventListener('click', onClick)
      })
    })


  })
</script>

@stack('scripts')
</body>
</html>
