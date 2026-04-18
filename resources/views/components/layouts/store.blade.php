<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name', 'FoodHub') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 text-stone-100">
        @php($cartCount = collect(session('cart', []))->sum('quantity'))

        <div class="relative min-h-screen">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,rgba(251,146,60,0.24),transparent_30%),linear-gradient(180deg,#120f0d_0%,#1c1917_45%,#0c0a09_100%)]"></div>

            <header class="border-b border-white/10 bg-stone-950/80 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-500 font-black text-stone-950">FH</div>
                        <div>
                            <p class="text-lg font-black tracking-[0.2em] text-orange-300">FOODHUB</p>
                            <p class="text-xs uppercase tracking-[0.4em] text-stone-400">Fresh comfort delivered</p>
                        </div>
                    </a>

                    <nav class="hidden items-center gap-6 text-sm font-medium text-stone-300 md:flex">
                        <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                        <a href="{{ route('menu.index') }}" class="hover:text-white">Menu</a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="hover:text-white">My Orders</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Admin</a>
                            @endif
                        @endauth
                        <a href="{{ route('cart.index') }}" class="rounded-full border border-orange-400/50 px-4 py-2 text-orange-200 hover:border-orange-300 hover:text-white">
                            Cart ({{ $cartCount }})
                        </a>
                    </nav>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="hidden text-sm text-stone-300 hover:text-white sm:inline">Hi, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="rounded-full border border-white/15 px-4 py-2 text-sm font-semibold text-stone-200 hover:border-white/30 hover:text-white">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-stone-300 hover:text-white">Login</a>
                            <a href="{{ route('register') }}" class="rounded-full bg-orange-500 px-4 py-2 text-sm font-bold text-stone-950 hover:bg-orange-400">Sign Up</a>
                        @endauth
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-200">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <main>
                {{ $slot }}
            </main>

            <footer class="mt-16 border-t border-white/10 bg-stone-950/70">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm text-stone-400 sm:px-6 lg:px-8 md:flex-row md:items-center md:justify-between">
                    <p>Sample accounts: <span class="text-stone-200">admin@foodhub.test</span> / <span class="text-stone-200">customer@foodhub.test</span> password: <span class="text-stone-200">password</span></p>
                </div>
            </footer>
        </div>
    </body>
</html>
