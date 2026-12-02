<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderitemController extends Controller
{
    public function index()
    {
        $orderItems = OrderItem::all();
        return view('orderitem.index', compact('orderItems'));
    }

    public function create()
    {
        $orders = Order::all();
        $products = Product::all();
        return view('orderitem.createOrderitem', compact('orders', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'product_id' => ['required', 'exists:products,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $orderItem = OrderItem::create($validated);
        $this->recalculateOrderTotal((int) $orderItem->order_id);

        return redirect()->route('ordersitem.index');
    }

    public function show(string $id)
    {
        $orderItem = OrderItem::findOrFail($id);
        return view('orderitem.showOrderitem', compact('orderItem'));
    }

    public function edit(string $id)
    {
        $orderItem = OrderItem::findOrFail($id);
        $orders = Order::all();
        $products = Product::all();
        return view('orderitem.editOrderitem', compact('orderItem', 'orders', 'products'));
    }

    public function update(Request $request, string $id)
    {
        $orderItem = OrderItem::findOrFail($id);
        $oldOrderId = (int) $orderItem->order_id;

        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'product_id' => ['required', 'exists:products,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $orderItem->update($validated);
        $this->recalculateOrderTotal($oldOrderId);
        $this->recalculateOrderTotal((int) $orderItem->order_id);

        return redirect()->route('ordersitem.index');
    }

    public function destroy(string $id)
    {
        $orderItem = OrderItem::findOrFail($id);
        $orderId = (int) $orderItem->order_id;
        $orderItem->delete();
        $this->recalculateOrderTotal($orderId);

        return redirect()->route('ordersitem.index');
    }

    private function recalculateOrderTotal(int $orderId): void
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->total = OrderItem::where('order_id', $orderId)->sum('subtotal');
            $order->save();
        }
    }
}