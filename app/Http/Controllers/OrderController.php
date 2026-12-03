<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticKey;
use App\Enums\ShippingStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Cart;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\AnalyticRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->whereBelongsTo($request->user())
            ->with('items.product')
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request, AnalyticRecorder $analytics): View|RedirectResponse
    {
        $cartItems = Cart::query()
            ->whereBelongsTo($request->user())
            ->with('product.category')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('warning', 'Tu carrito está vacío.');
        }

        foreach ($cartItems as $item) {
            if ($item->product !== null) {
                $analytics->record(
                    key: AnalyticKey::CheckoutStarted,
                    product: $item->product,
                    user: $request->user(),
                    metadata: [
                        'quantity' => $item->quantity,
                        'unit_price' => (float) $item->product->price,
                    ],
                    request: $request,
                );
            }
        }

        $total = $cartItems->sum(fn (Cart $item): float => $item->subtotal());

        return view('orders.create', [
            'cartItems' => $cartItems,
            'total' => $total,
            'user' => $request->user(),
        ]);
    }

    public function store(StoreOrderRequest $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $user = $request->user();

        try {
            $order = DB::transaction(function () use ($request, $user): Order {
                $cartItems = Cart::query()
                    ->whereBelongsTo($user)
                    ->with('product')
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException('No se puede completar la compra con el carrito vacío.');
                }

                $products = Product::query()
                    ->whereIn('id', $cartItems->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalAmount = 0.0;

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);

                    if ($product === null || ! $product->is_active) {
                        throw new RuntimeException('Uno de los productos del carrito ya no está disponible.');
                    }

                    if ($product->stock < $item->quantity) {
                        throw new RuntimeException("Stock insuficiente para «{$product->name}».");
                    }

                    $totalAmount += (float) $product->price * $item->quantity;
                }

                $order = Order::query()->create([
                    'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                    'user_id' => $user->id,
                    'shipping_status' => ShippingStatus::Pending,
                    'total_amount' => round($totalAmount, 2),
                    ...$request->validated(),
                ]);

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);
                    $subtotal = round((float) $product->price * $item->quantity, 2);

                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'unit_price' => $product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $item->quantity);
                }

                Cart::query()->whereBelongsTo($user)->delete();

                return $order->load('items.product');
            });
        } catch (RuntimeException $e) {
            ExceptionRecord::record($e, ['stage' => 'checkout']);

            return redirect()->route('cart.index')->withErrors([
                'checkout' => $e->getMessage(),
            ]);
        }

        $analytics->record(
            key: AnalyticKey::OrderCreated,
            order: $order,
            user: $user,
            metadata: [
                'order_number' => $order->order_number,
                'total_amount' => (float) $order->total_amount,
                'items_count' => $order->items->sum('quantity'),
            ],
            request: $request,
        );

        foreach ($order->items as $item) {
            $analytics->record(
                key: AnalyticKey::ProductPurchased,
                product: $item->product,
                order: $order,
                user: $user,
                metadata: [
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'subtotal' => (float) $item->subtotal,
                ],
                request: $request,
            );
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pedido {$order->order_number} realizado con éxito.");
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('items.product');

        return view('orders.show', [
            'order' => $order,
        ]);
    }
}
