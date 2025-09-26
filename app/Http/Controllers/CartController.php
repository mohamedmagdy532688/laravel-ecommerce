<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Cart;
use App\Models\product;

class CartController extends Controller
{
    public function cart()
    {


        $cartproducts = Cart::with('product')->where('user_id', auth()->id())->get();


        return view('products.cart', compact('cartproducts'));
    }
    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)->first();

        if ($cartItem) {
            $cartItem->delete();
        }
        return redirect()->route('cart.index')->with('success', 'تم حذف المنتج من السلة');
    }
}
