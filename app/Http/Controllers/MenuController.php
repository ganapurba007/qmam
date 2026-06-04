<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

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
        $tableNumber = Session::get('tableNumber');
        return view('customer.checkout', compact('cart', 'tableNumber'));
    }
}
