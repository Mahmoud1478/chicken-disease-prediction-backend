<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ App\Support\Locales::direction() }}"
    class="h-full antialiased" x-data="{
          theme: localStorage.getItem('theme') || 'system',
          darkMode: false,
          updateTheme() {
              if (this.theme === 'dark' || (this.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                  this.darkMode = true;
                  document.documentElement.classList.add('dark');
              } else {
                  this.darkMode = false;
                  document.documentElement.classList.remove('dark');
              }
          }
      }" x-init="$watch('theme', val => { localStorage.setItem('theme', val); updateTheme(); }); updateTheme();">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance

</head>

<body class="font-sans text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100 bg-zinc-50">

    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <header
            class="sticky top-0 z-40 w-full backdrop-blur flex-none transition-colors duration-500 lg:z-50 lg:border-b lg:border-zinc-900/10 dark:border-zinc-50/[0.06] bg-white/95 supports-backdrop-blur:bg-white/60 dark:bg-zinc-900/75">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a wire:navigate href="{{ route('restaurant.menu.home') }}"
                            class="font-bold text-xl tracking-tight">
                            {{ config('app.name') }}
                        </a>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-4">
                        <!-- Language Switcher -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center gap-1 text-sm font-medium hover:text-zinc-600 dark:hover:text-zinc-300">
                                {{ App\Support\Locales::native() }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute end-0 mt-2 w-32 bg-white dark:bg-zinc-800 rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 focus:outline-none"
                                style="display: none;">
                                @foreach(App\Support\Locales::all() as $localeCode => $properties)
                                    <a href="{{ Route::localizedSwitcherUrl($localeCode) }}"
                                        wire:navigate
                                        class="block px-4 py-2 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700">
                                        {{ $properties['native'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Theme Switcher -->
                        <button @click="theme = darkMode ? 'light' : 'dark'"
                            class="text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                            <span x-show="!darkMode">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                                    </path>
                                </svg>
                            </span>
                            <span x-show="darkMode" style="display: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </span>
                        </button>

                        <!-- Cart Link -->
                        <a wire:navigate href="{{ route('restaurant.menu.cart') }}"
                            class="relative text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            @if(count(session('cart', [])) > 0)
                                <span
                                    class="absolute -top-1 -end-1 bg-red-500 text-white rounded-full text-xs w-4 h-4 flex items-center justify-center">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-zinc-900 border-t border-zinc-200 dark:border-zinc-800">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('website.footer_copyright') }}
                </p>
            </div>
        </footer>
    </div>
</body>

@include('livewire-utils.notification')
@include('livewire-utils.directives')

@livewireScripts
@fluxScripts

</html>