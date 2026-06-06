<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use App\Models\Order_item;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $tableNumber = $request->query('table');
        if ($tableNumber) {
            Session()->put('table', $tableNumber);
        }
        $categories = Category::all();
        $items = Item::where('is_active', 1)->orderBy('name', 'asc')->get();
        return view('customer.menu', compact('tableNumber', 'items', 'categories'));
    }

    public function cart()
    {
        $carts = Session::get('cart');
        return view('customer.cart', compact('carts'));
    }

    public function addToCart(Request $request)
    {
        $menuId = $request->id;
        $menu = Item::find($menuId);
        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu item not found'
            ], 404);
        }

        $cart = Session::get('cart', []);
        if (isset($cart[$menuId])) {
            $cart[$menuId]['qty']++;
        } else {
            $cart[$menuId] = [
                'id'    => $menu->id,
                'name'  => $menu->name,
                'price' => $menu->price,
                'image' => $menu->img,
                'qty'   => 1,
            ];
        }

        Session::put('cart', $cart);
        $cartCount = collect($cart)->sum('qty');
        return $this->cartResponse(
            'Item successfully added'
        );
        return response()->json([
            'success'    => true,
            'message'    => 'Added to cart',
            'cart_count' => $cartCount,
            'qty'        => $cart[$menuId]['qty'],
            'item_id'    => $menuId
        ]);
    }

    public function updateCart(Request $request)
    {
        $cartId = $request->id;
        $qty = (int) $request->qty;
        $cart = Session::get('cart', []);
        if (!isset($cart[$cartId])) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ]);
        }

        $cart[$cartId]['qty'] = $qty;
        Session::put('cart', $cart);
        $cartTotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        $cartCount = collect($cart)->sum('qty');
        return $this->cartResponse(
            'Item successfully updated'
        );

        return response()->json([
            'success' => true,
            'message' => 'Quantity successfully updated',
            'cart_total' => $cartTotal,
            'cart_count' => $cartCount
        ]);
    }
    public function remove(Request $request)
    {
        $cartId = $request->id;
        $cart = Session::get('cart', []);
        if (!isset($cart[$cartId])) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ]);
        }

        unset($cart[$cartId]);
        Session::put('cart', $cart);
        $cartTotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });
        $cartCount = collect($cart)->sum('qty');
        return $this->cartResponse(
            'Item successfully removed'
        );
        return response()->json([
            'success' => true,
            'message' => 'Item successfully removed',
            'cart_total' => $cartTotal,
            'cart_count' => $cartCount
        ]);
    }

    private function cartResponse($message)
    {
        $cart = Session::get('cart', []);
        return response()->json([
            'success' => true,
            'message' => $message,
            'cart_count' => collect($cart)->sum('qty'),
            'cart_total' => collect($cart)->sum(function ($item) {
                return $item['price'] * $item['qty'];
            })
        ]);
    }

    public function checkout()
    {
        $cart = Session::get('cart');
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Cart is empty');
        }
        $tableNumber = Session::get('table');
        return view('customer.checkout', compact('cart', 'tableNumber'));
    }

    public function storeOrder(Request $request)
    {
        $cart = Session::get('cart');
        $tableNumber = Session::get('table');
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Cart is empty');
        }

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
        ]);
        // dd($validator);

        if ($validator->fails()) {
            return redirect()->route('checkout')
                ->withErrors($validator);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['qty'];

            $itemDetails[] = [
                'id' => $item['id'],
                'price' => (int) $item['price']  + ($item['price'] * 0.10),
                'quantity' => $item['qty'],
                'name' => substr($item['name'], 0, 50),
            ];
        }

        $user = User::firstOrCreate([
            'fullname' => $request->input('fullname'),
            'phone' => $request->input('phone'),
            'role_id' => 4,
        ]);
        // dd($user);

        $order = Order::create([
            'order_code' => 'ORD-' . $tableNumber . '-' . time(),
            'user_id' => $user->id,
            'subtotal' => $totalAmount,
            'tax' => $totalAmount * 0.10,
            'grand_total' => $totalAmount + ($totalAmount * 0.10),
            'status' => 'pending',
            'table_number' => $tableNumber,
            'payment_method' => $request->payment_method,
            'text' => $request->text,
        ]);

        // dd($order);


        foreach ($cart as $itemId => $item) {
            Order_item::create([
                'order_id' => $order->id,
                'item_id' => $item['id'],
                'price' => $item['price'] * $item['qty'],
                'quantity' => $item['qty'],
                'tax' => $item['price'] * 0.10,
                'total_price' => $item['price'] * $item['qty'] + ($item['price'] * $item['qty'] * 0.10),
            ]);
        }

        Session::forget('cart');
        return redirect()->route('checkout.success', ['orderId' => $order->order_code])->with('success', 'Order placed successfully');
    }

    public function checkoutSuccess($orderId)
    {
        $order = Order::where('order_code', $orderId)->first();
        if (!$order) {
            return redirect()->route('menu')->with('error', 'Order not found');
        }
        $orderItems = Order_item::where('order_id', $order->id)->get();

        if ($order->payment_method == 'transfer') {
            $order->status = 'settlemnt';
            $order->save();
        }

        return view('customer.checkout_success', compact('order', 'orderItems'));
    }
}
