@extends('layouts.app')

@section('title', 'Finalizar compra - NovaStore')

@section('content')
<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Finalizar compra</h1>
        <p class="mt-1 text-sm text-slate-600">Confirma tus datos de envío para generar tu pedido.</p>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('orders.store') }}" class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="shipping_name" class="block text-sm font-medium text-slate-700">Nombre de entrega</label>
                        <input id="shipping_name" name="shipping_name" type="text" value="{{ old('shipping_name', $user->name) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="shipping_email" class="block text-sm font-medium text-slate-700">Email de contacto</label>
                        <input id="shipping_email" name="shipping_email" type="email" value="{{ old('shipping_email', $user->email) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="shipping_phone" class="block text-sm font-medium text-slate-700">Teléfono</label>
                        <input id="shipping_phone" name="shipping_phone" type="text" value="{{ old('shipping_phone', $user->phone) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="shipping_postal_code" class="block text-sm font-medium text-slate-700">Código postal</label>
                        <input id="shipping_postal_code" name="shipping_postal_code" type="text" value="{{ old('shipping_postal_code', $user->postal_code) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="shipping_address" class="block text-sm font-medium text-slate-700">Dirección de envío</label>
                        <input id="shipping_address" name="shipping_address" type="text" value="{{ old('shipping_address', $user->address) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="shipping_city" class="block text-sm font-medium text-slate-700">Ciudad</label>
                        <input id="shipping_city" name="shipping_city" type="text" value="{{ old('shipping_city', $user->city) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700">Notas para el envío (opcional)</label>
                    <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="mt-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    Confirmar compra ({{ number_format($total, 2) }} €)
                </button>
            </form>
        </div>

        <aside class="lg:col-span-1">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Tu pedido</h2>
                <ul class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 text-sm">
                    @foreach ($cartItems as $item)
                        <li class="flex justify-between gap-3">
                            <span class="text-slate-700">{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                            <span class="font-semibold text-slate-900">{{ number_format($item->subtotal(), 2) }} €</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex justify-between border-t border-slate-200 pt-4 text-base font-bold text-slate-900">
                    <span>Total</span>
                    <span>{{ number_format($total, 2) }} €</span>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
