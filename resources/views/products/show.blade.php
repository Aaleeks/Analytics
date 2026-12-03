@extends('layouts.app')

@section('title', $product->name . ' - NovaStore')

@section('content')
<div class="flex flex-col gap-10">
    <nav class="flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('products.index') }}" class="hover:text-slate-900">Catálogo</a>
        <span>/</span>
        @if ($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-slate-900">
                {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="font-medium text-slate-900">{{ $product->name }}</span>
    </nav>

    <section class="grid grid-cols-1 gap-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:grid-cols-2 lg:p-10">
        <div class="aspect-square overflow-hidden rounded-2xl bg-slate-100">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                    <svg class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                        {{ $product->category?->name ?? 'General' }}
                    </span>
                    @if ($product->brand)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                            {{ $product->brand }}
                        </span>
                    @endif
                    <span class="text-xs text-slate-400">SKU: {{ $product->sku }}</span>
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ $product->name }}</h1>

                <div class="mt-4 flex items-baseline gap-4">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format((float) $product->price, 2) }} €</span>
                    @if ($product->stock > 0)
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                            Disponible ({{ $product->stock }} uds.)
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-rose-200">
                            Agotado
                        </span>
                    @endif
                </div>

                <div class="mt-6 border-t border-slate-200 pt-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Descripción</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $product->description }}</p>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-6">
                @auth
                    @if ($product->stock > 0)
                        <form method="POST" action="{{ route('cart.store') }}" class="flex flex-wrap items-end gap-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label for="quantity" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Cantidad</label>
                                <input
                                    id="quantity"
                                    name="quantity"
                                    type="number"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    value="1"
                                    class="mt-1.5 w-24 rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <button type="submit" class="grow rounded-xl bg-amber-500 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
                                Añadir al carrito
                            </button>
                        </form>
                    @else
                        <button type="button" disabled class="w-full cursor-not-allowed rounded-xl bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-500">
                            Sin stock disponible
                        </button>
                    @endif
                @else
                    <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        <a href="{{ route('login') }}" class="font-semibold text-amber-600 hover:text-amber-700">Inicia sesión</a>
                        o
                        <a href="{{ route('register') }}" class="font-semibold text-amber-600 hover:text-amber-700">crea una cuenta</a>
                        para añadir este producto a tu carrito.
                    </div>
                @endauth
            </div>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section>
            <h2 class="text-xl font-bold text-slate-900">Productos relacionados</h2>
            <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $related)
                    <a href="{{ route('products.show', $related) }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                        <p class="text-xs font-medium text-amber-700">{{ $related->category?->name }}</p>
                        <h3 class="mt-1 font-semibold text-slate-900">{{ $related->name }}</h3>
                        <p class="mt-2 text-base font-bold text-slate-900">{{ number_format((float) $related->price, 2) }} €</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
