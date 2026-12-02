<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::all();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $users = User::all();
        return view('order.createOrder', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'order_number' => ['required', 'string', 'max:255'],
            'total' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
        ]);

        Order::create($validated);
        return redirect()->route('orders.index');
    }

    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return view('order.showOrder', compact('order'));
    }

    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        $users = User::all();
        return view('order.editOrder', compact('order', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'order_number' => ['required', 'string', 'max:255'],
            'total' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
        ]);

        $order->update($validated);
        return redirect()->route('orders.index');
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        OrderItem::where('order_id', $order->id)->delete();
        $order->delete();
        return redirect()->route('orders.index');
    }
}