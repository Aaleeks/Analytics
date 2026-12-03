@extends('layouts.app')

@section('title', 'Catálogo de productos - NovaStore')

@section('content')
<div class="flex flex-col gap-8">
    <section class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 px-6 py-8 text-white shadow-sm sm:px-10">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-500/20 px-3 py-1 text-xs font-semibold text-amber-300 ring-1 ring-amber-400/30">
                    Catálogo Online
                </span>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Explora nuestros productos</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-300">
                    Filtra por categoría, marca, rango de precio o disponibilidad. Cada paso queda registrado en nuestro sistema de analíticas.
                </p>
            </div>
            <div class="text-sm text-slate-300">
                Mostrando <span class="font-semibold text-white">{{ $products->total() }}</span> productos
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
        <aside class="lg:col-span-1">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Buscador y filtros</h2>
                    <a href="{{ route('products.index') }}" class="text-xs font-medium text-amber-600 hover:text-amber-700">
                        Limpiar
                    </a>
                </div>

                <div>
                    <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Buscar</label>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        value="{{ $filters['search'] }}"
                        placeholder="Nombre, marca, SKU..."
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Categoría</label>
                    <select id="category" name="category" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug || $filters['category'] === (string) $category->id)>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="brand" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Marca</label>
                    <select id="brand" name="brand" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Todas las marcas</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}" @selected($filters['brand'] === $brand)>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="min_price" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Precio mín.</label>
                        <input id="min_price" name="min_price" type="number" step="0.01" min="0" value="{{ $filters['min_price'] }}" placeholder="0" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="max_price" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Precio máx.</label>
                        <input id="max_price" name="max_price" type="number" step="0.01" min="0" value="{{ $filters['max_price'] }}" placeholder="999" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="sort" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Ordenar por</label>
                    <select id="sort" name="sort" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Destacados</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Precio: menor a mayor</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Precio: mayor a menor</option>
                        <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Nombre: A - Z</option>
                    </select>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock']) class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                    <span>Solo productos en stock</span>
                </label>

                <button type="submit" class="mt-1 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Aplicar filtros
                </button>
            </form>
        </aside>

        <div class="lg:col-span-3">
            @if ($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <h3 class="text-lg font-semibold text-slate-900">No encontramos productos</h3>
                    <p class="mt-1 text-sm text-slate-600">Prueba cambiando tus filtros o limpiando la búsqueda.</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">
                        Ver todo el catálogo
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3] bg-slate-100">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                        <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                @endif

                                @if ($product->is_featured)
                                    <span class="absolute top-3 left-3 rounded-full bg-amber-500 px-2.5 py-1 text-xs font-semibold text-white shadow-sm">
                                        Destacado
                                    </span>
                                @endif
                            </a>

                            <div class="flex grow flex-col p-5">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                                    <span class="font-medium text-amber-700">{{ $product->category?->name ?? 'General' }}</span>
                                    <span>{{ $product->brand ?? $product->sku }}</span>
                                </div>

                                <h3 class="mt-2 text-base font-bold text-slate-900">
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-amber-600">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <p class="mt-1.5 line-clamp-2 text-sm text-slate-600">
                                    {{ $product->description }}
                                </p>

                                <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100">
                                    <div>
                                        <p class="text-lg font-bold text-slate-900">{{ number_format((float) $product->price, 2) }} €</p>
                                        <p class="text-xs {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ $product->stock > 0 ? "{$product->stock} en stock" : 'Agotado' }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('products.show', $product) }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Ver
                                        </a>
                                        @auth
                                            @if ($product->stock > 0)
                                                <form method="POST" action="{{ route('cart.store') }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="rounded-xl bg-amber-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                                                        + Carrito
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
