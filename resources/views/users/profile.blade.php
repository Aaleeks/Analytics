@extends('layouts.app')

@section('title', 'Mi cuenta - NovaStore')

@section('content')
<div class="mx-auto flex max-w-3xl flex-col gap-8">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Datos de mi cuenta</h1>
        <p class="mt-1 text-sm text-slate-600">Actualiza tu información personal, dirección de envío o contraseña.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nombre completo</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Teléfono</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="postal_code" class="block text-sm font-medium text-slate-700">Código postal</label>
                    <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code', $user->postal_code) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="address" class="block text-sm font-medium text-slate-700">Dirección</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $user->address) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
                <div>
                    <label for="city" class="block text-sm font-medium text-slate-700">Ciudad</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            </div>

            <div class="mt-2 border-t border-slate-200 pt-4">
                <p class="text-sm font-medium text-slate-800">Cambiar contraseña (opcional)</p>
                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Nueva contraseña</label>
                        <input id="password" name="password" type="password" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmar nueva contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="mt-2 flex justify-end">
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-8 shadow-sm">
        <h2 class="text-lg font-bold text-rose-900">Eliminar cuenta</h2>
        <p class="mt-1 text-sm text-rose-700">
            Esta acción eliminará tu cuenta y tu carrito de compra de forma permanente. Confirma tu contraseña actual para continuar.
        </p>

        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
            @csrf
            @method('DELETE')

            <div class="grow">
                <label for="current_password" class="block text-sm font-medium text-rose-900">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" required class="mt-1 w-full rounded-xl border border-rose-300 bg-white px-3.5 py-2 text-sm focus:border-rose-500 focus:outline-none">
            </div>

            <button type="submit" class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700">
                Borrar mi cuenta
            </button>
        </form>
    </div>
</div>
@endsection
