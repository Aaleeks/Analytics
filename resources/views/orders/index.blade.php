@extends('layouts.app')

@section('title', 'Mis pedidos - NovaStore')

@section('content')
<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Mis pedidos</h1>
        <p class="mt-1 text-sm text-slate-600">Consulta el historial de tus compras y el estado de envío de cada pedido.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <h2 class="text-lg font-semibold text-slate-900">Aún no has realizado ningún pedido</h2>
            <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                Explorar catálogo
            </a>
        </div>
    @else
        <div class="flex flex-col gap-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-amber-300 hover:shadow-md sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-sm font-bold text-slate-900">{{ $order->order_number }}</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                {{ $order->shipping_status->getLabel() }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Realizado el {{ $order->created_at->format('d/m/Y H:i') }} &middot; {{ $order->items->sum('quantity') }} artículos
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-lg font-bold text-slate-900">{{ number_format((float) $order->total_amount, 2) }} €</span>
                        <span class="text-sm font-semibold text-amber-600">Ver detalle &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
