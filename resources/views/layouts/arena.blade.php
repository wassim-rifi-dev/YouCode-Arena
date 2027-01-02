<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-svh flex-col bg-[#0d2343] font-arena text-white antialiased {{ $bodyClass ?? '' }}">
        <header dir="ltr" class="flex min-h-[74px] flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b-[6px] border-[#ffd03f] bg-white px-4 py-1 text-black sm:px-7">
            <a href="{{ route('home') }}" class="flex items-center gap-4 sm:gap-6">
                <img src="{{ asset('images/youcode-logo.png') }}" alt="YouCode" class="h-12 w-24 object-cover">
                <span class="font-arena-display text-[34px] leading-none font-extrabold">Arena</span>
            </a>

            {{ $header ?? '' }}

            <div class="flex items-center gap-2">
            <nav class="flex gap-1">
                @foreach (['ar' => 'ع', 'en' => 'EN', 'fr' => 'FR'] as $locale => $label)
                    <a
                        href="{{ route('locale.update', $locale) }}"
                        lang="{{ $locale }}"
                        @class([
                            'flex size-11 items-center justify-center border-2 border-black text-[15px] font-bold',
                            'bg-[#1e68a8] text-white' => app()->getLocale() === $locale,
                            'bg-white hover:bg-zinc-100' => app()->getLocale() !== $locale,
                        ])
                        @if (app()->getLocale() === $locale) aria-current="true" @endif
                    >{{ $label }}</a>
                @endforeach
            </nav>

                @auth
                    @if (request()->routeIs('dashboard'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="h-11 cursor-pointer border-2 border-black px-3 text-[15px] font-bold hover:bg-zinc-100">{{ __('Log out') }}</button>
                        </form>
                    @endif
                @endauth
            </div>
        </header>

        <main class="{{ $mainClass ?? 'flex flex-1 flex-col items-center justify-center px-4 py-10 text-center' }}">
            {{ $slot }}
        </main>

        @fluxScripts
    </body>
</html>
