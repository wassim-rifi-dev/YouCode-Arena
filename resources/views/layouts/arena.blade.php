<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-svh flex-col bg-[#0d2343] font-arena text-white antialiased {{ $bodyClass ?? '' }}">
        <header dir="ltr" class="flex min-h-[74px] flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b-[6px] border-[#ffd03f] bg-white px-4 py-1 text-black sm:px-7">
            <a href="{{ route('home') }}" class="flex items-center gap-4 sm:gap-6">
                <img src="{{ asset('images/arena-logo.png') }}" alt="" class="size-14 object-contain">
                <span class="font-arena-display text-[34px] leading-none font-extrabold">Arena</span>
            </a>

            {{ $header ?? '' }}

            <div class="flex items-center gap-2">
                @auth
                    <details name="header-menu" class="relative" onkeydown="if (event.key === 'Escape') this.open = false">
                        <summary
                            class="flex size-12 cursor-pointer list-none items-center justify-center overflow-hidden rounded-full border-2 border-black bg-[#1e68a8] text-lg font-bold text-white focus-visible:outline-4 focus-visible:outline-[#ffd03f] [&::-webkit-details-marker]:hidden"
                            aria-label="{{ __('Account menu') }}"
                        >
                            @if (auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="" class="size-full object-cover">
                            @else
                                <span aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            @endif
                        </summary>

                        <div class="absolute end-0 top-full z-20 mt-2 w-56 border-2 border-black bg-white text-black shadow-lg" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                            <p class="truncate border-b-2 border-black px-4 py-2 font-bold">{{ auth()->user()->name }}</p>

                            <a href="{{ route('profile.edit') }}" class="flex min-h-11 items-center px-4 hover:bg-zinc-100">{{ __('Profile') }}</a>
                            <a href="{{ route('appearance.edit') }}" class="flex min-h-11 items-center px-4 hover:bg-zinc-100">{{ __('Settings') }}</a>

                            @can('admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center px-4 hover:bg-zinc-100">{{ __('Administration') }}</a>
                            @endcan

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-[#dbe3ec]">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full cursor-pointer items-center px-4 font-semibold text-red-700 hover:bg-red-50">{{ __('Log out') }}</button>
                            </form>
                        </div>
                    </details>
                @endauth
            </div>
        </header>

        <main class="{{ $mainClass ?? 'flex flex-1 flex-col items-center justify-center px-4 py-10 text-center' }}">
            {{ $slot }}
        </main>

        <script>
            // Close the header menus on a click outside of them.
            document.addEventListener('click', (event) => {
                document.querySelectorAll('details[name="header-menu"][open]').forEach((menu) => menu.open = menu.contains(event.target));
            });
        </script>

        @fluxScripts
    </body>
</html>
