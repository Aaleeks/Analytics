@extends('layouts.app')

@section('title', 'Iniciar sesión - NovaStore')

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Iniciar sesión</h1>
        <p class="mt-1 text-sm text-slate-600">Accede a tu cuenta para gestionar tus compras y carrito.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Contraseña</label>
                <input id="password" name="password" type="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                <span>Recordar sesión</span>
            </label>

            <button type="submit" class="mt-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                Entrar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="font-semibold text-amber-600 hover:text-amber-700">Regístrate aquí</a>
        </p>
    </div>
</div>
@endsection
