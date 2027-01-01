<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-svh flex-col bg-[#0d2343] font-arena text-white antialiased">
        <header dir="ltr" class="flex h-[74px] items-center justify-between border-b-[6px] border-[#ffd03f] bg-white px-4 text-black sm:px-7">
            <a href="{{ route('home') }}" class="flex items-center gap-4 sm:gap-6">
                <img src="{{ asset('images/youcode-logo.png') }}" alt="YouCode" class="h-12 w-24 object-cover">
                <span class="font-arena-display text-[34px] leading-none font-extrabold">Arena</span>
            </a>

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
        </header>

        <main class="{{ $mainClass ?? 'flex flex-1 flex-col items-center justify-center px-4 py-10 text-center' }}">
            {{ $slot }}
        </main>

        @fluxScripts
    </body>
</html>
