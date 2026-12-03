<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, int $order): View
    {
        $order = $request->user()
            ->orders()
            ->with('items.product')
            ->findOrFail($order);

        return view('orders.show', compact('order'));
    }
}