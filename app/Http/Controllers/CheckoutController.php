<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\Analytic;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $cart = $request->user()
            ->cart()
            ->with('items.product')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Añade algún producto antes de continuar.']);
        }

        foreach ($cart->items as $item) {
            Analytic::track('checkout_started', $item->product, properties: [
                'quantity' => $item->quantity,
            ]);
        }

        return view('checkout.create', compact('cart'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:100'],
        ]);

        $order = DB::transaction(function () use ($request, $data): Order {
            $cart = $request->user()->cart()->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Tu carrito está vacío.',
                ]);
            }

            $items = $cart->items()->lockForUpdate()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Tu carrito está vacío.',
                ]);
            }

            $products = [];
            $totalInCents = 0;

            foreach ($items as $item) {
                $product = Product::query()
                    ->lockForUpdate()
                    ->find($item->product_id);

                if (
                    ! $product ||
                    ! $product->is_active ||
                    ! $product->category()->where('is_active', true)->exists()
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Uno de los productos ya no está disponible.',
                    ]);
                }

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "No hay suficiente stock de {$product->name}.",
                    ]);
                }

                $products[$item->id] = $product;
                $unitPriceInCents = (int) round((float) $product->price * 100);
                $totalInCents += $unitPriceInCents * $item->quantity;
            }

            $order = $request->user()->orders()->create([
                ...$data,
                'shipping_status' => 'pending',
                'total' => number_format($totalInCents / 100, 2, '.', ''),
            ]);

            foreach ($items as $item) {
                $product = $products[$item->id];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => number_format((float) $product->price, 2, '.', ''),
                ]);

                $product->decrement('stock', $item->quantity);

                Analytic::track('product_purchased', $product, $order, properties: [
                    'quantity' => $item->quantity,
                    'unit_price' => number_format((float) $product->price, 2, '.', ''),
                ]);
            }

            Analytic::track('order_placed', order: $order, properties: [
                'item_count' => $items->sum('quantity'),
                'total' => $order->total,
            ]);

            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Pedido creado correctamente.');
    }
}
