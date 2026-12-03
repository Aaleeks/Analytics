@extends('layouts.app')

@section('title', 'Crear cuenta - NovaStore')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Crear cuenta</h1>
        <p class="mt-1 text-sm text-slate-600">Regístrate para guardar tu carrito y realizar pedidos con seguimiento.</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 flex flex-col gap-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nombre completo</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Contraseña</label>
                    <input id="password" name="password" type="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Teléfono (opcional)</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="postal_code" class="block text-sm font-medium text-slate-700">Código postal (opcional)</label>
                    <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="address" class="block text-sm font-medium text-slate-700">Dirección (opcional)</label>
                    <input id="address" name="address" type="text" value="{{ old('address') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">Ciudad (opcional)</label>
                    <input id="city" name="city" type="text" value="{{ old('city') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <button type="submit" class="mt-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                Crear cuenta
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-semibold text-amber-600 hover:text-amber-700">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection
