<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_column($cart, 'subtotal'));
        
        return view('front.cart', compact('cart', 'total'));
    }
    
    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'name' => 'required|string',
            'price' => 'required|integer',
            'variant_id' => 'nullable|integer',
            'variant_name' => 'nullable|string',
            'image' => 'nullable|string'
        ]);
        
        $key = 'p' . $data['product_id'];
        if ($request->variant_id) {
            $key .= '_v' . $request->variant_id;
        }
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += 1;
            $cart[$key]['subtotal'] = $cart[$key]['quantity'] * $cart[$key]['price'];
        } else {
            $cart[$key] = [
                'product_id' => $data['product_id'],
                'variant_id' => $request->variant_id,
                'name' => $data['name'],
                'variant_name' => $request->variant_name ?? '',
                'price' => $data['price'],
                'image' => $data['image'] ?? 'no-image.png',
                'quantity' => 1,
                'subtotal' => $data['price'],
            ];
        }
        
        session()->put('cart', $cart);
        
        $cart_count = array_sum(array_column($cart, 'quantity'));
        
        return response()->json([
            'success' => true,
            'cart_count' => $cart_count
        ]);
    }
    
    public function removeFromCart(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$data['id']])) {
            unset($cart[$data['id']]);
            session()->put('cart', $cart);
            
            $cart_count = array_sum(array_column($cart, 'quantity'));
            $cart_total = array_sum(array_column($cart, 'subtotal'));
            
            return response()->json([
                'success' => true,
                'cart_count' => $cart_count,
                'cart_total' => $cart_total,
                'message' => 'Item berhasil dihapus'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus item'
        ]);
    }
    
    public function updateCartQuantity(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$data['id']])) {
            $cart[$data['id']]['quantity'] = $data['quantity'];
            $cart[$data['id']]['subtotal'] = $cart[$data['id']]['price'] * $data['quantity'];
            
            session()->put('cart', $cart);
            
            $cart_count = array_sum(array_column($cart, 'quantity'));
            $cart_total = array_sum(array_column($cart, 'subtotal'));
            
            return response()->json([
                'success' => true,
                'subtotal' => $cart[$data['id']]['subtotal'],
                'cart_count' => $cart_count,
                'cart_total' => $cart_total
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Invalid request'
        ]);
    }
}