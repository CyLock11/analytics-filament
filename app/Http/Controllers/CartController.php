<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Analytic;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->user()
            ->cart()
            ->with('items.product.category')
            ->first();

        $total = $cart?->items->sum(
            fn(CartItem $item) => (float) $item->product->price * $item->quantity
        ) ?? 0;

        Analytic::track('cart_viewed', properties: [
            'item_count' => $cart?->items->sum('quantity') ?? 0,
        ]);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('category', fn($query) => $query->where('is_active', true))
            ->firstOrFail();

        $cart = $request->user()->cart()->firstOrCreate([]);
        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQuantity = ($item?->quantity ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'quantity' => "Solo quedan {$product->stock} unidades disponibles.",
            ])->withInput();
        }

        $cartItem = $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $newQuantity],
        );

        Analytic::track('product_added_to_cart', $product, properties: [
            'quantity_added' => $data['quantity'],
            'cart_quantity' => $cartItem->quantity,
        ]);

        return redirect()
            ->route('cart.index')
            ->with('status', 'Producto añadido al carrito.');
    }

    public function update(Request $request, int $cartItemId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = CartItem::query()
            ->whereKey($cartItemId)
            ->whereHas('cart', fn($query) => $query->where('user_id', $request->user()->id))
            ->with('product')
            ->firstOrFail();

        if (! $item->product->is_active || $data['quantity'] > $item->product->stock) {
            return back()->withErrors([
                'quantity' => 'El producto no está disponible en esa cantidad.',
            ]);
        }

        $item->update(['quantity' => $data['quantity']]);

        return redirect()
            ->route('cart.index')
            ->with('status', 'Carrito actualizado.');
    }

    public function remove(Request $request, int $cartItemId): RedirectResponse
    {
        $item = CartItem::query()
            ->whereKey($cartItemId)
            ->whereHas('cart', fn($query) => $query->where('user_id', $request->user()->id))
            ->firstOrFail();

        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('status', 'Producto eliminado del carrito.');
    }
}
