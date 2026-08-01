<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (! in_array(Auth::user()->role, ['staff', 'admin'], true)) {
            abort(403);
        }

        $payload = $request->all();

        if ($request->has('sale_items')) {
            $request->validate([
                'sale_items' => ['required', 'array', 'min:1'],
                'sale_items.*.product_id' => ['required', 'exists:products,id'],
                'sale_items.*.quantity' => ['required', 'integer', 'min:1'],
                'notes' => ['nullable', 'string'],
            ]);

            $saleItems = $request->input('sale_items');
            $notes = $request->input('notes') ?: 'POS sale';
        } else {
            $request->validate([
                'product_id' => ['required', 'exists:products,id'],
                'quantity' => ['required', 'integer', 'min:1'],
                'notes' => ['nullable', 'string'],
            ]);

            $saleItems = [
                [
                    'product_id' => $request->input('product_id'),
                    'quantity' => $request->input('quantity'),
                ],
            ];
            $notes = $request->input('notes') ?: 'Customer purchase';
        }

        foreach ($saleItems as $item) {
            $product = Product::findOrFail($item['product_id']);
            $quantity = (int) $item['quantity'];

            if ($product->quantity < $quantity) {
                return back()->withErrors(['quantity' => "Not enough stock available for {$product->name}."]);
            }

            $product->quantity -= $quantity;
            $product->updated_by = Auth::id();
            $product->save();

            InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'stock_out',
                'quantity' => $quantity,
                'notes' => $notes,
                'created_by' => Auth::id(),
            ]);
        }

        return redirect()->route('staff.pos')->with('success', 'Sale recorded successfully.');
    }
}
