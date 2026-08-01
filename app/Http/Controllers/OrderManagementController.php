<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! in_array($user->role, ['admin', 'staff'], true)) {
            abort(403);
        }

        $orders = Order::with(['user', 'items.product'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'statuses' => [
                'pending',
                'processing',
                'completed',
                'cancelled',
            ],
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $user = $request->user();

        if (! in_array($user->role, ['admin', 'staff'], true)) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('orders.index')->with('success', 'Order status updated.');
    }
}
