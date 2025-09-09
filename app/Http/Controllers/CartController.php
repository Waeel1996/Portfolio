<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {


        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $cartItems->sum('subtotal');

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {


        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if product is in stock
        if (!$product->isInStock($request->quantity)) {
            return back()->with('error', 'Not enough stock available');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            // Update existing cart item
            $newQuantity = $cartItem->quantity + $request->quantity;
            if (!$product->isInStock($newQuantity)) {
                return back()->with('error', 'Not enough stock available');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return back()->with('success', 'Product added to cart successfully');
    }

    public function update(Request $request, $id)
    {


        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())
            ->findOrFail($id);

        $product = $cartItem->product;

        if (!$product->isInStock($request->quantity)) {
            return back()->with('error', 'Not enough stock available');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated successfully');
    }

    public function remove($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login']);
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->findOrFail($id);

        $cartItem->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Product removed from cart!']);
        }

        return back()->with('success', 'Product removed from cart!');
    }

    public function clear()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login']);
        }

        CartItem::where('user_id', Auth::id())->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cart cleared successfully!']);
        }

        return back()->with('success', 'Cart cleared successfully!');
    }

}
