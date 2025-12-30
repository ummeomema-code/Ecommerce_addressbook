<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function shop()
    {
        // Eager load 'category' relation to avoid N+1 query problem
        $products = Product::with('category')->get();
    
        return view('user.shop', compact('products'));
    }
    
    public function about(){
        return view("user.about");
    }


    public function addToCart(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,p_id',
        'quantity' => 'required|integer|min:1',
    ]);

    $productId = $request->product_id;
    $quantity = $request->quantity;

    $userId = Auth::id();
    if (!$userId) {
        if ($request->ajax()) {
            return response()->json(['error' => 'Please login to add products to cart.'], 401);
        }
        return redirect()->route('shop')->with('error', 'Please login to add products to cart.');
    }

    $cartItem = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

    if ($cartItem) {
        $cartItem->quantity += $quantity;
        $cartItem->save();
    } else {
        Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    // کارٹ کاؤنٹ حاصل کریں
    $cartCount = Cart::where('user_id', $userId)->count();

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
            'cartCount' => $cartCount,
        ]);
    }

    return redirect()->route('shop')->with('success', 'Product added to cart!');
}

public function cartCount()
{
    $userId = Auth::id();
    if (!$userId) {
        return response()->json(['cartCount' => 0]);
    }

    $cartCount = Cart::where('user_id', $userId)->count();

    return response()->json(['cartCount' => $cartCount]);
}
public function viewCart()
{
    $userId = Auth::id();

    if (!$userId) {
        return redirect()->route('shop')->with('error', 'Please login to view your cart.');
    }

    // Join cart and product tables
    $cartItems = Cart::join('products', 'cart.product_id', '=', 'products.p_id')
        ->where('cart.user_id', $userId)
        ->select(
            'cart.*',
            'products.p_name',
            'products.p_price',
            'products.p_image'
        )
        ->get();

    return view('user.viewcart', compact('cartItems'));
}

public function checkout()
{
    $userId = Auth::id();

    if (!$userId) {
        return redirect()->route('shop')->with('error', 'Please login to proceed to checkout.');
    }

    $cartItems = Cart::join('products', 'cart.product_id', '=', 'products.p_id')
        ->where('cart.user_id', $userId)
        ->select(
            'cart.*',
            'products.p_name',
            'products.p_price',
            'products.p_image'
        )
        ->get();

    // ✅ Fix: Allow showing checkout if order was just placed
    if ($cartItems->isEmpty() && !session('success')) {
        return redirect()->route('viewcart')->with('error', 'Your cart is empty.');
    }

    $grandTotal = 0;
    foreach ($cartItems as $item) {
        $grandTotal += $item->p_price * $item->quantity;
    }

    return view('user.checkout', compact('cartItems', 'grandTotal'));
}



public function placeOrder(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string',
        'address' => 'required|string',
        'phone' => 'required|string',
        'total' => 'required|numeric',
    ]);

    $userId = Auth::id();

    // Fetch cart items
    $cartItems = Cart::where('user_id', $userId)->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('viewcart')->with('error', 'Cart is empty.');
    }

    // Create order
    $order = Order::create([
        'user_id' => $userId,
        'customer_name' => $request->customer_name,
        'address' => $request->address,
        'phone' => $request->phone,
        'total' => $request->total,
    ]);

    // Create order items
    foreach ($cartItems as $item) {
        $product = Product::find($item->product_id);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'price' => $product->p_price,
        ]);
    }

    // Clear cart
    Cart::where('user_id', $userId)->delete();

    // ✅ Redirect to checkout with success message
    return redirect()->route('checkout')->with('success', 'Order placed successfully! Your order ID is #' . $order->id);
}



}
