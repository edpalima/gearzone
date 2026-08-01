<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CustomerCheckoutController extends Controller
{
    public function show(): Response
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

        return Inertia::render('Customer/Checkout/Index', [
            'items' => $items,
            'total' => collect($items)->sum('line_total'),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        foreach ($cartItems as $cartItem) {
            if ($cartItem->product->quantity < $cartItem->quantity) {
                throw ValidationException::withMessages([
                    'cart' => ['Not enough stock for ' . $cartItem->product->name . '.'],
                ]);
            }
        }

        DB::transaction(function () use ($cartItems) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_amount' => $cartItems->sum(fn (CartItem $cartItem) => $cartItem->product->selling_price * $cartItem->quantity),
            ]);

            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                $quantity = $cartItem->quantity;

                $product->quantity -= $quantity;
                $product->updated_by = Auth::id();
                $product->save();

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'type' => 'stock_out',
                    'quantity' => $quantity,
                    'notes' => 'Customer checkout',
                    'created_by' => Auth::id(),
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->selling_price,
                    'quantity' => $quantity,
                    'total_price' => $product->selling_price * $quantity,
                ]);
            }

            CartItem::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('customer.orders');
    }
}
