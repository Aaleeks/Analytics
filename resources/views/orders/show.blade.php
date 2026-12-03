@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' - NovaStore')

@section('content')
@php
    $steps = [
        \App\Enums\ShippingStatus::Pending->value => 'Pendiente',
        \App\Enums\ShippingStatus::Processing->value => 'En preparación',
        \App\Enums\ShippingStatus::Shipped->value => 'Enviado',
        \App\Enums\ShippingStatus::Delivered->value => 'Entregado',
    ];
    $keys = array_keys($steps);
    $currentIndex = array_search($order->shipping_status->value, $keys, true);
@endphp

<div class="flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-amber-600 hover:text-amber-700">&larr; Volver a mis pedidos</a>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Pedido {{ $order->order_number }}</h1>
            <p class="text-sm text-slate-600">Fecha de compra: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <span class="rounded-full bg-amber-100 px-4 py-1.5 text-sm font-semibold text-amber-900">
            Estado: {{ $order->shipping_status->getLabel() }}
        </span>
    </div>

    @if ($order->shipping_status !== \App\Enums\ShippingStatus::Cancelled)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Seguimiento del envío</h2>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($steps as $value => $label)
                    @php
                        $stepIndex = array_search($value, $keys, true);
                        $isReached = $currentIndex !== false && $stepIndex <= $currentIndex;
                    @endphp
                    <div class="rounded-xl border px-4 py-3 {{ $isReached ? 'border-emerald-300 bg-emerald-50 text-emerald-900' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
                        <p class="text-xs font-bold">{{ $loop->iteration }}. {{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-lg font-bold text-slate-900">Productos comprados</h2>

            <div class="mt-4 divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <div class="flex items-center justify-between py-4">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                            <p class="text-xs text-slate-500">
                                SKU: {{ $item->product_sku ?? 'N/D' }} &middot; {{ $item->quantity }} &times; {{ number_format((float) $item->unit_price, 2) }} €
                            </p>
                        </div>
                        <span class="font-bold text-slate-900">{{ number_format((float) $item->subtotal, 2) }} €</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex justify-between border-t border-slate-200 pt-4 text-lg font-bold text-slate-900">
                <span>Total pagado</span>
                <span>{{ number_format((float) $order->total_amount, 2) }} €</span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Datos de envío</h2>
            <dl class="mt-4 flex flex-col gap-2 text-sm text-slate-700">
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Destinatario</dt>
                    <dd>{{ $order->shipping_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Email</dt>
                    <dd>{{ $order->shipping_email }}</dd>
                </div>
                @if ($order->shipping_phone)
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-400">Teléfono</dt>
                        <dd>{{ $order->shipping_phone }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-400">Dirección</dt>
                    <dd>{{ $order->shipping_address }}, {{ $order->shipping_postal_code }} {{ $order->shipping_city }}</dd>
                </div>
                @if ($order->notes)
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-400">Notas</dt>
                        <dd>{{ $order->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection
