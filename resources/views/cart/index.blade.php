@extends('layouts.app')

@section('title', 'Mi carrito - NovaStore')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Carrito de compra</h1>
            <p class="mt-1 text-sm text-slate-600">Revisa los productos seleccionados antes de finalizar tu pedido.</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
            Seguir comprando &rarr;
        </a>
    </div>

    @if ($cartItems->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <h2 class="text-lg font-semibold text-slate-900">Tu carrito está vacío</h2>
            <p class="mt-1 text-sm text-slate-600">Explora nuestro catálogo y añade los productos que te interesen.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                Ir al catálogo
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="flex flex-col gap-4 lg:col-span-2">
                @foreach ($cartItems as $item)
                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-medium text-amber-700">{{ $item->product->category?->name ?? 'General' }}</p>
                            <a href="{{ route('products.show', $item->product) }}" class="mt-0.5 block text-base font-bold text-slate-900 hover:text-amber-600">
                                {{ $item->product->name }}
                            </a>
                            <p class="mt-1 text-sm text-slate-600">
                                Precio unitario: <span class="font-semibold">{{ number_format((float) $item->product->price, 2) }} €</span>
                                &middot; Stock: {{ $item->product->stock }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input
                                    name="quantity"
                                    type="number"
                                    min="1"
                                    max="{{ max(1, $item->product->stock) }}"
                                    value="{{ $item->quantity }}"
                                    class="w-20 rounded-xl border border-slate-300 px-3 py-1.5 text-sm font-medium focus:border-amber-500 focus:outline-none"
                                >
                                <button type="submit" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    Actualizar
                                </button>
                            </form>

                            <span class="min-w-20 text-right text-base font-bold text-slate-900">
                                {{ number_format($item->subtotal(), 2) }} €
                            </span>

                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="lg:col-span-1">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Resumen del carrito</h2>

                    <dl class="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <dt>Unidades</dt>
                            <dd class="font-medium text-slate-900">{{ $cartItems->sum('quantity') }}</dd>
                        </div>
                        <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t border-slate-100">
                            <dt>Total</dt>
                            <dd>{{ number_format($total, 2) }} €</dd>
                        </div>
                    </dl>

                    <a href="{{ route('orders.create') }}" class="mt-6 block w-full rounded-xl bg-amber-500 px-5 py-3 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
                        Tramitar pedido
                    </a>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
