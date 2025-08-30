<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class OrderController extends Controller
{
    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $totalPrice = $product->price * $quantity;

        Order::create([
            'product_id' => $product->id,
            'phone' => $request->phone,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address' => $request->address,
            'appartement' => $request->appartement,
            'postal_code' => $request->postal_code,
            'city' => $request->city,
            'color' => $request->color,
            'size' => $request->size,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment ?? 'cash',
        ]);

        return redirect()->route('thankyou')
            ->with('success', 'Commande passée avec succès !');
    }
    public function storePanier(Request $request)
    {
        $items = Cart::getContent();

        foreach ($items as $item) {
            $totalPrice = $item->price * $item->quantity;

            Order::create([
                'product_id' => $item->id,
                'phone' => $request->phone,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'address' => $request->address,
                'appartement' => $request->appartement,
                'postal_code' => $request->postal_code,
                'city' => $request->city,
                'color' => $item->attributes->color ?? null,
                'size' => $item->attributes->size ?? null,
                'quantity' => $item->quantity,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment ?? 'cash',
            ]);
        }

        // Vider le panier après la commande
        Cart::clear();

        return redirect()->route('thankyou')
            ->with('success', 'Commande passée avec succès !');
    }
}
