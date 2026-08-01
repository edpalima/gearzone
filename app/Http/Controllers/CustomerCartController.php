<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CustomerCartController extends Controller
{
    public function index(): Response
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->map(function (CartItem $cartItem) {
                return [
                    'product' => $cartItem->product,
                    'quantity' => $cartItem->quantity,
                    'line_total' => $cartItem->product->selling_price * $cartItem->quantity,
                ];
            })
            ->all();

        return Inertia::render('Customer/Cart/Index', [
            'items' => $items,
            'total' => collect($items)->sum('line_total'),
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');

        $cartItem = CartItem::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $productId,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + $quantity;
        $cartItem->save();

        return back()->with('success', 'Item added to cart.');
    }

    public function remove(Request $request, $productId)
    {
        CartItem::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
