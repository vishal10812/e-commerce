<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $cart->load(['items.product.category', 'items.product.primaryImage']);

        $subtotal = $cart->items->sum(
            fn (CartItem $item): float => (float) $item->unit_price * $item->quantity,
        );

        return view('customer.cart', [
            'cart' => $cart,
            'subtotal' => $subtotal,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($product->status !== 'active' || $product->stock < 1) {
            abort(404);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} units are available.",
            ]);
        }

        $cart = $request->user()->cart()->firstOrCreate();
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($newQuantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock} units are available.",
                ]);
            }

            $cartItem->update([
                'quantity' => $newQuantity,
                'unit_price' => $product->price,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ]);
        }

        return back()->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->ensureOwnedByCustomer($request->user()->id, $cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $validated['quantity'];
        $product = $cartItem->product;

        if ($product->status !== 'active' || $quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} units are available.",
            ]);
        }

        $cartItem->update([
            'quantity' => $quantity,
            'unit_price' => $product->price,
        ]);

        return back()->with('success', 'Cart quantity updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->ensureOwnedByCustomer($request->user()->id, $cartItem);
        $cartItem->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    private function ensureOwnedByCustomer(int $userId, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');

        if ($cartItem->cart?->user_id !== $userId) {
            abort(404);
        }
    }
}
