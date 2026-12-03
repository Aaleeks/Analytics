<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticKey;
use App\Models\Cart;
use App\Models\Product;
use App\Services\AnalyticRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = Cart::query()
            ->whereBelongsTo($request->user())
            ->with('product.category')
            ->latest('id')
            ->get();

        $total = $cartItems->sum(fn (Cart $item): float => $item->subtotal());

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    public function store(Request $request, AnalyticRecorder $analytics): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::query()->active()->findOrFail((int) $validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $existingItem = Cart::query()
            ->whereBelongsTo($request->user())
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($existingItem?->quantity ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'No hay suficiente stock disponible para la cantidad solicitada.',
            ]);
        }

        if ($existingItem !== null) {
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::query()->create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $newQuantity,
            ]);
        }

        $analytics->record(
            key: AnalyticKey::ProductAddedToCart,
            product: $product,
            user: $request->user(),
            metadata: [
                'added_quantity' => $quantity,
                'cart_quantity' => $newQuantity,
                'unit_price' => (float) $product->price,
            ],
            request: $request,
        );

        return back()->with('success', "«{$product->name}» añadido al carrito.");
    }

    public function update(Request $request, Cart $cart, AnalyticRecorder $analytics): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = $cart->product;
        $quantity = (int) $validated['quantity'];

        if ($product === null || ! $product->is_active || $quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'La cantidad supera el stock disponible.',
            ]);
        }

        $previousQuantity = $cart->quantity;
        $cart->update(['quantity' => $quantity]);

        $analytics->record(
            key: AnalyticKey::ProductCartUpdated,
            product: $product,
            user: $request->user(),
            metadata: [
                'previous_quantity' => $previousQuantity,
                'new_quantity' => $quantity,
                'unit_price' => (float) $product->price,
            ],
            request: $request,
        );

        return redirect()->route('cart.index')->with('success', 'Cantidad actualizada.');
    }

    public function destroy(Request $request, Cart $cart, AnalyticRecorder $analytics): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);

        $product = $cart->product;
        $removedQuantity = $cart->quantity;

        $cart->delete();

        $analytics->record(
            key: AnalyticKey::ProductRemovedFromCart,
            product: $product,
            user: $request->user(),
            metadata: [
                'removed_quantity' => $removedQuantity,
            ],
            request: $request,
        );

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }
}
