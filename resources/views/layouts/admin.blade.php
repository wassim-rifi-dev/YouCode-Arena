<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        @include('partials.head')
    </head>
    <body class="flex min-h-svh flex-col bg-[#eef1f6] font-arena text-[#0d2343] antialiased md:flex-row">
        <aside class="flex shrink-0 flex-col gap-6 border-b-[6px] border-[#ffd03f] bg-[#0d2343] p-4 text-white md:sticky md:top-0 md:h-svh md:w-64 md:self-start md:overflow-y-auto md:border-e-[6px] md:border-b-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex size-14 items-center justify-center bg-white">
                    <img src="{{ asset('images/arena-logo.png') }}" alt="" class="size-12 object-contain">
                </span>
                <span class="font-arena-display text-3xl leading-none font-extrabold">Arena</span>
            </a>

            <nav class="flex gap-1 md:flex-col">
                @foreach (['admin.dashboard' => __('Dashboard'), 'admin.users' => __('Users'), 'admin.questions' => __('Questions')] as $route => $label)
                    <a
                        href="{{ route($route) }}"
                        @class([
                            'flex min-h-11 items-center px-4 text-lg font-semibold focus-visible:outline-4 focus-visible:outline-[#ffd03f]',
                            'bg-[#1e68a8]' => request()->routeIs($route),
                            'hover:bg-white/10' => ! request()->routeIs($route),
                        ])
                        @if (request()->routeIs($route)) aria-current="page" @endif
                    >{{ $label }}</a>
                @endforeach
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="md:mt-auto">
                @csrf
                <button type="submit" class="min-h-11 w-full cursor-pointer border-2 border-white/40 px-4 font-semibold hover:bg-white/10">
                    {{ __('Log out') }}
                </button>
            </form>
        </aside>

        <main class="min-w-0 flex-1 p-4 sm:p-8">
            <h1 class="font-arena-display text-4xl leading-none font-extrabold sm:text-5xl">{{ $title }}</h1>

            <div class="mt-6 flex flex-col gap-6">
                {{ $slot }}
            </div>
        </main>

        @fluxScripts
    </body>
</html>
