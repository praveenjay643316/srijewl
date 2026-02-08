<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Storage;


class CartController extends Controller
{
    public function addToCart(Request $request)
{
    // Validate the request
    $request->validate([
        'product_id' => 'required|exists:products,id', // Ensure the product exists
    ]);

    // Get the authenticated user
    $user = auth()->user();

    // Check if the product already exists in the user's cart
    $cartItem = Cart::where('user_id', $user->id)
        ->where('product_id', $request->product_id)
        ->first();

    if ($cartItem) {
        // If the product exists in the cart, increment the quantity by one
        $cartItem->quantity += 1;
        $cartItem->save();
    } else {
        // If the product doesn't exist, create a new cart item with quantity 1
        Cart::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'quantity' => 1,
        ]);
    }

    return response()->json([
        'message' => 'Product added to cart successfully!',
        'cart_item' => $cartItem ?? Cart::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->first(), // Return the updated or newly created cart item
    ], 200);
}

public function viewCart()
{
    // Get the authenticated user
    $user = auth()->user();

    // Retrieve the cart items for the user, including product and its type
    $cartItems = Cart::with(['product.type'])->where('user_id', $user->id)->get();

    // Transform the cart items to include full image URL and type details
    $cartItems = $cartItems->map(function ($cartItem) {
        if ($cartItem->product) {
            // Ensure correct URL generation for images
            $cartItem->product->image = $cartItem->product->image 
                ? url($cartItem->product->image) 
                : null;

            // Include type details
            $cartItem->product->type_name = $cartItem->product->type 
                ? $cartItem->product->type->name 
                : null;
        }
        return $cartItem;
    });

    // Calculate the total price
    $totalPrice = $cartItems->sum(function ($cartItem) {
        return $cartItem->product->price * $cartItem->quantity;
    });

    $totalQuantity = $cartItems->sum('quantity');

    return response()->json([
        'data' => $cartItems,
        'total_price' => $totalPrice,
        'total_quantity' => $totalQuantity,
    ], 200);
}


    public function removeFromCart($id)
{
    // Get the authenticated user
    $user = auth()->user();

    // Find the cart item and ensure it belongs to the authenticated user
    $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);

    if ($cartItem->quantity > 1) {
        // If the quantity is greater than 1, decrement the quantity by 1
        $cartItem->quantity -= 1;
        $cartItem->save();
    } else {
        // If the quantity is 1, delete the cart item
        $cartItem->delete();
    }

    return response()->json([
        'message' => 'Product quantity updated successfully!',
    ], 200);
}

    public function clearCart()
    {
        // Get the authenticated user
        $user = auth()->user();

        // Delete all items from the user's cart
        Cart::where('user_id', $user->id)->delete();

        return response()->json([
            'message' => 'Cart cleared successfully!',
        ], 200);
    }
    public function incrementQuantity(Request $request, $id)
    {
        // Get the authenticated user
        $user = auth()->user();

        // Find the cart item and ensure it belongs to the authenticated user
        $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);

        // Increment the quantity
        $cartItem->quantity += 1;
        $cartItem->save();

        return response()->json([
            'message' => 'Product quantity incremented successfully!',
            'cart_item' => $cartItem,
        ], 200);
    }
    public function decrementQuantity(Request $request, $id)
    {
        // Get the authenticated user
        $user = auth()->user();

        // Find the cart item and ensure it belongs to the authenticated user
        $cartItem = Cart::where('user_id', $user->id)->findOrFail($id);

        // Decrement the quantity
        if ($cartItem->quantity > 1) {
            $cartItem->quantity -= 1;
            $cartItem->save();

            return response()->json([
                'message' => 'Product quantity decremented successfully!',
                'cart_item' => $cartItem,
            ], 200);
        } else {
            // If the quantity is 1 and user tries to decrement, remove the item
            $cartItem->delete();

            return response()->json([
                'message' => 'Product removed from cart as quantity reached zero.',
            ], 200);
        }
    }


}
