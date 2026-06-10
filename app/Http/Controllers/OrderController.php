<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Order_item;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role->role_name == 'admin' || $user->role->role_name == 'cashier') {
            $orders = Order::all()->sortByDesc('created_by');
        } else {
            $orders = Order::where('status', 'settlement')->get()->sortByDesc('created_by');
        }

        return view('admin.order.index', compact('orders'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $order = Order::find($id);
        $order_items = Order_item::where('order_id', $order->id)->get();

        return view('admin.order.show', compact('order', 'order_items'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function settlement(string $id)
    {
        $order = Order::find($id);
        $order->status = 'settlement';
        $order->save();
        return redirect()->route('orders.index')->with('success', 'Order settlement successfully');
    }
    public function cooked(string $id)
    {
        $order = Order::find($id);
        $order->status = 'cooked';
        $order->save();
        return redirect()->route('orders.index')->with('success', 'Order is ready to serve.');
    }
}
