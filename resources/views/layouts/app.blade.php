<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Tienda Analytics'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-slate-900">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </span>
                    <span>NovaStore</span>
                </a>

                <nav class="hidden items-center gap-4 text-sm font-medium text-slate-600 md:flex">
                    <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-1.5 transition hover:bg-slate-100 hover:text-slate-900">
                        Catálogo
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-1.5 transition hover:bg-slate-100 hover:text-slate-900">
                            Mis pedidos
                        </a>
                        <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-1.5 transition hover:bg-slate-100 hover:text-slate-900">
                            Mi cuenta
                        </a>
                        @if (auth()->user()->is_admin)
                            <a href="{{ url('/admin') }}" class="rounded-lg bg-amber-50 px-3 py-1.5 text-amber-800 ring-1 ring-amber-200 transition hover:bg-amber-100">
                                Panel Admin
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-medium text-slate-700 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50">
                        <svg class="h-4 w-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Carrito</span>
                        <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-amber-500 px-1.5 py-0.5 text-xs font-semibold text-white">
                            {{ $navCartCount }}
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-200 px-3.5 py-2 font-medium text-slate-700 transition hover:bg-slate-100">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 font-medium text-slate-700 transition hover:bg-slate-100">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-slate-900 px-4 py-2 font-medium text-white shadow-sm transition hover:bg-slate-800">
                        Crear cuenta
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl grow px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
                {{ session('warning') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold">Por favor revisa los siguientes errores:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            NovaStore &middot; Tienda online con analíticas de conversión y panel Filament
        </div>
    </footer>
</body>
</html>
